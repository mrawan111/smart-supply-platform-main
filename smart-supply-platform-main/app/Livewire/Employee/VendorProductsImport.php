<?php
namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\ProductChildern;
use App\Models\Stock;
use App\Models\Warehouses as Warehouse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class VendorProductsImport extends Component
{
    use WithFileUploads;

    public $file;
    public $organizationId;
    public $step = 1;
    public $excelProducts = [];
    public $selectedModel = 'llama-8b';
    public $minSimilarityScore = 0.85;
    public $isMatching = false;
    public $isImporting = false;
    public $importResults = ['success' => [], 'errors' => []];
    
    // Warehouse selection
    public $selectedWarehouseId;
    public $warehouses = [];
    public $defaultStock = 0;

    protected $rules = [
        'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        'minSimilarityScore' => 'required|numeric|min:0|max:1',
        'selectedWarehouseId' => 'required|exists:warehouses,id',
        'defaultStock' => 'nullable|integer|min:0',
    ];

    public function mount()
    {
        $this->organizationId = get_user_organization()->organization_id;
        
        // Load warehouses for this organization
        $this->warehouses = Warehouse::where('organization_id', $this->organizationId)
            ->orderBy('name')
            ->get();
            
        // Set default warehouse if exists
        if ($this->warehouses->isNotEmpty()) {
            $this->selectedWarehouseId = $this->warehouses->first()->id;
        }
    }

    public function updatedFile()
    {
        $this->validate(['file' => 'required|mimes:xlsx,xls,csv|max:10240']);
    }

    public function processFile()
    {
        set_time_limit(300);
        ini_set('memory_limit', '512M');

        $this->validate();
        
        try {
            $this->isMatching = true;
            
            $filePath = $this->file->getRealPath();
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            $filtered = array_filter($rows, function($row) {
                return isset($row['A']) && trim($row['A']) !== '';
            });
            $filtered = array_values($filtered);
            array_shift($filtered); // Remove header row
            
            $this->excelProducts = [];
            
            foreach ($filtered as $index => $row) {
                // Extract stock quantity from column C (NEW POSITION)
                $stockQty = isset($row['C']) ? (int)$this->parseNumeric($row['C']) : null;
                
                // If stock quantity is not provided or is 0, use default
                if ($stockQty === null || $stockQty === 0) {
                    $stockQty = $this->defaultStock;
                }
                
                $excelProduct = [
                    'row_index' => $index,
                    'name_en' => trim($row['A'] ?? ''),
                    'name_ar' => trim($row['B'] ?? ''),
                    'name' => trim($row['B'] ?? '') ?: trim($row['A'] ?? ''),
                    'stock_quantity' => $stockQty,
                    'pharmacology' => trim($row['D'] ?? ''),
                    'price' => $this->parseNumeric($row['E'] ?? 0),
                    'sku' => !empty($row['F']) ? trim($row['F']) : null,
                    'scientific_name' => trim($row['G'] ?? ''),
                    'manufacturer' => trim($row['H'] ?? ''),
                ];
                
                $match = $this->findProductMatch($excelProduct);
                $excelProduct['match'] = $match;
                $excelProduct['selected'] = $match['found'];
                
                $this->excelProducts[] = $excelProduct;
            }
            
            $this->step = 2;
            $this->isMatching = false;
            
        } catch (\Exception $e) {
            $this->isMatching = false;
            session()->flash('error', 'خطأ في معالجة الملف: ' . $e->getMessage());
            Log::error('File Processing Error: ' . $e->getMessage());
        }
    }

    protected function findProductMatch($excelProduct)
    {
        // Step 1: Try SKU match first
        if (!empty($excelProduct['sku'])) {
            $product = Product::where('organization_id', $this->organizationId)
                ->where('sku', $excelProduct['sku'])
                ->first();
                
            if ($product) {
                return [
                    'found' => true,
                    'product_id' => $product->id,
                    'product_name_ar' => $product->name['ar'] ?? '',
                    'product_name_en' => $product->name['en'] ?? '',
                    'match_type' => 'SKU Match',
                    'similarity_score' => 1.0,
                    'reason' => 'تطابق مباشر بالـ SKU'
                ];
            }
        }

        // Step 2: Try exact name match
        $product = Product::where('organization_id', $this->organizationId)
            ->where(function($query) use ($excelProduct) {
                $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.ar')) = ?", [$excelProduct['name']])
                      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.en')) = ?", [$excelProduct['name']]);
            })
            ->first();
            
        if ($product) {
            return [
                'found' => true,
                'product_id' => $product->id,
                'product_name_ar' => $product->name['ar'] ?? '',
                'product_name_en' => $product->name['en'] ?? '',
                'match_type' => 'Exact Name Match',
                'similarity_score' => 1.0,
                'reason' => 'تطابق مباشر بالاسم'
            ];
        }

        // Step 3: Try AI matching
        $aiMatch = $this->matchProductWithAI($excelProduct);
        
        if ($aiMatch['matched_product_id'] && $aiMatch['similarity_score'] >= $this->minSimilarityScore) {
            $product = Product::find($aiMatch['matched_product_id']);
            
            if ($product) {
                return [
                    'found' => true,
                    'product_id' => $product->id,
                    'product_name_ar' => $product->name['ar'] ?? '',
                    'product_name_en' => $product->name['en'] ?? '',
                    'match_type' => 'AI Match',
                    'similarity_score' => $aiMatch['similarity_score'],
                    'reason' => $aiMatch['reason']
                ];
            }
        }

        return [
            'found' => false,
            'product_id' => null,
            'product_name_ar' => '',
            'product_name_en' => '',
            'match_type' => 'No Match',
            'similarity_score' => $aiMatch['similarity_score'] ?? 0,
            'reason' => 'لم يتم العثور على منتج مطابق'
        ];
    }

    protected function matchProductWithAI($excelProduct)
    {
        $dbProducts = Product::where('organization_id', $this->organizationId)
            ->select('id', 'name', 'sku', 'scientific_name', 'pharmacology', 'manufacturing_companies')
            ->limit(50)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name_ar' => $p->name['ar'] ?? '',
                    'name_en' => $p->name['en'] ?? '',
                    'sku' => $p->sku,
                    'scientific_name' => $p->scientific_name,
                    'pharmacology' => $p->pharmacology,
                    'manufacturer' => $p->manufacturing_companies,
                ];
            })
            ->toArray();

        if (empty($dbProducts)) {
            return [
                'matched_product_id' => null,
                'similarity_score' => 0,
                'reason' => 'لا توجد منتجات في قاعدة البيانات'
            ];
        }

        $apiKey = env('GROQ_API_KEY');
        
        if (empty($apiKey)) {
            return [
                'matched_product_id' => null,
                'similarity_score' => 0,
                'reason' => 'مفتاح API غير متوفر'
            ];
        }
        
        $model = $this->selectedModel === 'llama-70b' 
            ? 'llama-3.1-70b-versatile' 
            : 'llama-3.1-8b-instant';

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
            ])
            ->timeout(30)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a pharmaceutical product matching AI. Find the BEST matching product by comparing name, scientific name, pharmacology, and manufacturer.
                        
                        Return ONLY valid JSON:
                        {
                            \"matched_product_id\": number or null,
                            \"similarity_score\": 0.0-1.0,
                            \"reason\": \"brief explanation in Arabic\"
                        }"
                    ],
                    [
                        'role' => 'user',
                        'content' => json_encode([
                            'product_name' => $excelProduct['name'],
                            'scientific_name' => $excelProduct['scientific_name'],
                            'pharmacology' => $excelProduct['pharmacology'],
                            'manufacturer' => $excelProduct['manufacturer'],
                            'database_products' => $dbProducts,
                        ])
                    ]
                ],
                'max_tokens' => 500,
                'temperature' => 0.1,
            ]);

            $data = $response->json();
            
            if (isset($data['choices'][0]['message']['content'])) {
                $content = $data['choices'][0]['message']['content'];
                $content = preg_replace('/```json\s*|\s*```/', '', $content);
                $result = json_decode($content, true);
                
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $result;
                }
            }

            return [
                'matched_product_id' => null,
                'similarity_score' => 0,
                'reason' => 'فشل تحليل استجابة AI'
            ];

        } catch (\Exception $e) {
            Log::error('AI Matching Error: ' . $e->getMessage());
            return [
                'matched_product_id' => null,
                'similarity_score' => 0,
                'reason' => 'خطأ في طلب AI: ' . $e->getMessage()
            ];
        }
    }

    public function toggleProduct($index)
    {
        $this->excelProducts[$index]['selected'] = !$this->excelProducts[$index]['selected'];
    }

    public function selectAll()
    {
        foreach ($this->excelProducts as $index => $product) {
            if ($product['match']['found']) {
                $this->excelProducts[$index]['selected'] = true;
            }
        }
    }

    public function deselectAll()
    {
        foreach ($this->excelProducts as $index => $product) {
            $this->excelProducts[$index]['selected'] = false;
        }
    }

    public function confirmImport()
    {
        set_time_limit(300);
        ini_set('memory_limit', '512M');

        $this->validate([
            'selectedWarehouseId' => 'required|exists:warehouses,id',
        ]);

        $this->isImporting = true;
        $this->importResults = ['success' => [], 'errors' => []];

        try {
            DB::beginTransaction();

            foreach ($this->excelProducts as $excelProduct) {
                if (!$excelProduct['selected'] || !$excelProduct['match']['found']) {
                    continue;
                }

                try {
                    $parentProduct = Product::find($excelProduct['match']['product_id']);
                    
                    if (!$parentProduct) {
                        $this->importResults['errors'][] = "المنتج الأب غير موجود: {$excelProduct['name']}";
                        continue;
                    }

                    $childProduct = null;
                    $action = '';

                    // Check if child with same SKU exists
                    if (!empty($excelProduct['sku'])) {
                        $childProduct = ProductChildern::where('product_id', $parentProduct->id)
                            ->where('sku', $excelProduct['sku'])
                            ->first();

                        if ($childProduct) {
                            // Update existing child
                            $childProduct->update([
                                'price' => floatval($excelProduct['price']),
                                'discount' => 0,
                            ]);

                            $action = 'تم تحديث';
                        }
                    }

                    // Create new child product if not found
                    if (!$childProduct) {
                        $childName = [
                            'ar' => $excelProduct['name_ar'] ?: ($parentProduct->name['ar'] ?? ''),
                            'en' => $excelProduct['name_en'] ?: ($parentProduct->name['en'] ?? ''),
                        ];

                        $childProduct = ProductChildern::create([
                            'organization_id' => $this->organizationId,
                            'product_id' => $parentProduct->id,
                            'name' => $childName,
                            'sku' => $excelProduct['sku'] ?? $parentProduct->sku,
                            'price' => floatval($excelProduct['price']) ?: $parentProduct->price,
                            'discount' => 0,
                            'unit' => $parentProduct->unit,
                            'image' => $parentProduct->image,
                            'status' => 'active',
                            'is_feature' => 0,
                        ]);

                        $action = 'تم إضافة';
                    }

                    // Create or Update Stock Entry
                    $this->createOrUpdateStock(
                        $parentProduct->id,
                        $childProduct->id,
                        $excelProduct['stock_quantity']
                    );

                    $this->importResults['success'][] = "{$action}: {$excelProduct['name']} → {$parentProduct->name['ar']} (مخزون: {$excelProduct['stock_quantity']})";

                } catch (\Exception $e) {
                    $this->importResults['errors'][] = "خطأ في {$excelProduct['name']}: {$e->getMessage()}";
                    Log::error("Import error: " . $e->getMessage());
                }
            }

            DB::commit();

            $this->step = 3;
            $this->isImporting = false;
            
            $this->dispatch('import-completed', [
                'success' => count($this->importResults['success']),
                'errors' => count($this->importResults['errors'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->isImporting = false;
            session()->flash('error', 'خطأ في الاستيراد: ' . $e->getMessage());
            Log::error('Import Transaction Error: ' . $e->getMessage());
        }
    }

    /**
     * Create or update stock for a product child
     */
    protected function createOrUpdateStock($productId, $productChildrenId, $quantity)
    {
        try {
            $stock = Stock::updateOrCreate(
                [
                    'product_id' => $productId,
                    'product_childern_id' => $productChildrenId,
                    'warehouse_id' => $this->selectedWarehouseId,
                ],
                [
                    'organization_id' => $this->organizationId,
                    'quantity' => $quantity,
                    'min_threshold' => 1,
                    'negotiation' => 0,
                ]
            );

            return $stock;

        } catch (\Exception $e) {
            Log::error("Stock Creation Error: " . $e->getMessage(), [
                'product_id' => $productId,
                'product_childern_id' => $productChildrenId,
                'warehouse_id' => $this->selectedWarehouseId,
            ]);
            throw $e;
        }
    }

    public function resetImport()
    {
        $this->file = null;
        $this->step = 1;
        $this->excelProducts = [];
        $this->importResults = ['success' => [], 'errors' => []];
        $this->isMatching = false;
        $this->isImporting = false;
    }

    public function removeFile()
    {
        $this->file = null;
    }

    protected function parseNumeric($value)
    {
        $cleaned = preg_replace('/[^0-9.]/', '', $value);
        return floatval($cleaned);
    }

    public function render()
    {
        return view('livewire.employee.vendor-products-import')
            ->layout('components.layouts.employee');
    }
}