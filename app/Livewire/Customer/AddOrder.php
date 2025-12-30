<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\{ProductClient, Product};
use Illuminate\Support\Facades\{DB, Log};
use PhpOffice\PhpSpreadsheet\IOFactory;

class AddOrder extends Component
{
    use WithFileUploads;

    // File upload
    public $file;
    public $uploadType = 'excel'; // excel, csv
    
    // Processing stages
    public $currentStep = 'upload'; // upload, mapping, review, complete
    public $processing = false;
    
    // Data management
    public $uploadedData = [];
    public $columnMapping = [];
    public $availableColumns = [];
    public $matchedProducts = [];
    public $unmatchedProducts = [];
    
    // Settings
    public $updateExistingPrices = true;
    public $minMatchConfidence = 70;

    protected $rules = [
        'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    ];

    /**
     * Process uploaded file
     */
    public function processFile()
    {
        $this->validate();
        $this->processing = true;

        try {
            // Parse file based on type
            $data = $this->uploadType === 'csv' 
                ? $this->parseCsv() 
                : $this->parseExcel();

            if (empty($data)) {
                throw new \Exception('الملف فارغ أو تنسيقه غير صحيح');
            }

            $this->uploadedData = $data;
            $this->availableColumns = array_keys($data[0]);
            $this->autoMapColumns();
            $this->currentStep = 'mapping';
            
        } catch (\Exception $e) {
            session()->flash('error', 'خطأ في معالجة الملف: ' . $e->getMessage());
            Log::error('File processing error: ' . $e->getMessage());
        } finally {
            $this->processing = false;
        }
    }

    /**
     * Parse CSV file
     */
    private function parseCsv()
    {
        $path = $this->file->getRealPath();
        $data = [];

        if (($handle = fopen($path, 'r')) !== false) {
            $header = fgetcsv($handle);
            
            while (($row = fgetcsv($handle)) !== false) {
                if (count($header) === count($row)) {
                    $data[] = array_combine($header, $row);
                }
            }
            fclose($handle);
        }

        return $data;
    }

    /**
     * Parse Excel file
     */
    private function parseExcel()
    {
        $spreadsheet = IOFactory::load($this->file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];
        $header = [];

        foreach ($sheet->getRowIterator() as $index => $row) {
            $rowData = [];
            foreach ($row->getCellIterator() as $cell) {
                $rowData[] = $cell->getValue();
            }

            if ($index === 1) {
                $header = $rowData;
            } else {
                if (count($header) === count($rowData)) {
                    $data[] = array_combine($header, $rowData);
                }
            }
        }

        return $data;
    }

    /**
     * Auto-map columns intelligently
     */
    private function autoMapColumns()
    {
        $mappingPatterns = [
            'name' => ['name', 'product', 'item', 'اسم', 'منتج', 'المنتج'],
            'price' => ['price', 'cost', 'سعر', 'السعر', 'مبلغ'],
            'discount' => ['discount', 'sale', 'خصم', 'تخفيض'],
            'quantity' => ['quantity', 'qty', 'كمية', 'العدد'],
            'sku' => ['sku', 'code', 'كود', 'رمز'],
        ];

        foreach ($this->availableColumns as $column) {
            $columnLower = strtolower(trim($column));
            
            foreach ($mappingPatterns as $field => $patterns) {
                foreach ($patterns as $pattern) {
                    if (str_contains($columnLower, $pattern)) {
                        $this->columnMapping[$field] = $column;
                        break 2;
                    }
                }
            }
        }
    }

    /**
     * Confirm column mapping and start matching
     */
    public function confirmMapping()
    {
        // Validate required columns
        if (empty($this->columnMapping['name'])) {
            session()->flash('error', 'يجب تحديد عمود الاسم على الأقل');
            return;
        }

        $this->processing = true;

        try {
            $this->matchedProducts = [];
            $this->unmatchedProducts = [];

            foreach ($this->uploadedData as $index => $row) {
                $product = $this->extractProductData($row);
                
                if (empty($product['name'])) continue;

                // Find matching product in database
                $match = $this->findProductMatch($product);

                if ($match) {
                    $this->matchedProducts[] = [
                        'uploaded' => $product,
                        'existing' => $match['product'],
                        'confidence' => $match['confidence'],
                        'match_type' => $match['type'],
                        'will_update' => $this->shouldUpdate($product, $match['product']),
                    ];
                } else {
                    $this->unmatchedProducts[] = $product;
                }
            }

            $this->currentStep = 'review';
            
        } catch (\Exception $e) {
            session()->flash('error', 'خطأ في المطابقة: ' . $e->getMessage());
            Log::error('Matching error: ' . $e->getMessage());
        } finally {
            $this->processing = false;
        }
    }

    /**
     * Extract product data from row using column mapping
     */
    private function extractProductData($row)
    {
        $product = [];

        foreach ($this->columnMapping as $field => $column) {
            if (isset($row[$column])) {
                $value = trim($row[$column]);
                
                // Clean numeric values
                if (in_array($field, ['price', 'discount', 'quantity'])) {
                    $value = preg_replace('/[^0-9.]/', '', $value);
                    $value = floatval($value);
                }
                
                $product[$field] = $value;
            }
        }

        return $product;
    }

    /**
     * AI-powered product matching
     * Uses multiple strategies with confidence scoring
     */
    private function findProductMatch($uploadedProduct)
    {
        $name = $uploadedProduct['name'];
        $sku = $uploadedProduct['sku'] ?? null;

        // Strategy 1: Exact SKU match (100% confidence)
        if ($sku) {
            $product = Product::where('sku', $sku)->first();
            if ($product) {
                return [
                    'product' => $product,
                    'confidence' => 100,
                    'type' => 'sku_exact'
                ];
            }
        }

        // Strategy 2: Exact name match (95% confidence)
        $product = Product::where('name', $name)->first();
        if ($product) {
            return [
                'product' => $product,
                'confidence' => 95,
                'type' => 'name_exact'
            ];
        }

        // Strategy 3: Fuzzy name matching (70-90% confidence)
        $candidates = Product::where('name', 'like', '%' . substr($name, 0, 5) . '%')
            ->limit(20)
            ->get();

        $bestMatch = null;
        $bestScore = 0;

        foreach ($candidates as $candidate) {
            $similarity = $this->calculateSimilarity($name, $candidate->name);
            $confidence = $similarity * 100;

            if ($confidence > $bestScore && $confidence >= $this->minMatchConfidence) {
                $bestScore = $confidence;
                $bestMatch = $candidate;
            }
        }

        if ($bestMatch) {
            return [
                'product' => $bestMatch,
                'confidence' => round($bestScore),
                'type' => 'name_fuzzy'
            ];
        }

        return null;
    }

    /**
     * Calculate similarity between two strings
     */
    private function calculateSimilarity($str1, $str2)
    {
        $str1 = mb_strtolower(trim($str1));
        $str2 = mb_strtolower(trim($str2));
        
        similar_text($str1, $str2, $percent);
        
        return $percent / 100;
    }

    /**
     * Determine if product should be updated
     */
    private function shouldUpdate($uploaded, $existing)
    {
        if (!$this->updateExistingPrices) {
            return false;
        }

        $priceChanged = isset($uploaded['price']) && 
                       abs($uploaded['price'] - $existing->price) > 0.01;
        
        return $priceChanged;
    }

    /**
     * Save products to database
     */
    public function saveProducts()
    {
        $this->processing = true;

        try {
            DB::beginTransaction();

            $stats = [
                'added' => 0,
                'updated' => 0,
                'skipped' => 0,
            ];

            // Process matched products
            foreach ($this->matchedProducts as $match) {
                if ($match['will_update']) {
                    $this->updateProduct($match['existing'], $match['uploaded']);
                    $stats['updated']++;
                } else {
                    $stats['skipped']++;
                }
            }

            // Process unmatched products (create new)
            foreach ($this->unmatchedProducts as $product) {
                $this->createProduct($product);
                $stats['added']++;
            }

            DB::commit();

            session()->flash('success', sprintf(
                'تم الحفظ بنجاح! إضافة: %d، تحديث: %d، تخطي: %d',
                $stats['added'],
                $stats['updated'],
                $stats['skipped']
            ));

            $this->currentStep = 'complete';
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'خطأ في الحفظ: ' . $e->getMessage());
            Log::error('Save error: ' . $e->getMessage());
        } finally {
            $this->processing = false;
        }
    }

    /**
     * Update existing product
     */
    private function updateProduct($product, $data)
    {
        $updates = [];

        if (isset($data['price'])) {
            $updates['price'] = $data['price'];
        }

        if (isset($data['discount'])) {
            $updates['discount'] = $data['discount'];
        }

        if (!empty($updates)) {
            $product->update($updates);
        }
    }

    /**
     * Create new product
     */
    private function createProduct($data)
    {
        ProductClient::create([
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'price' => $data['price'] ?? 0,
            'discount' => $data['discount'] ?? null,
            'quantity' => $data['quantity'] ?? 1,
            'sku' => $data['sku'] ?? null,
            'status' => 'pending',
            'by_what' => $this->uploadType,
        ]);
    }

    /**
     * Reset to start new upload
     */
    public function reset(...$properties)
    {
        parent::reset($properties);
        $this->currentStep = 'upload';
        $this->file = null;
    }

    public function render()
    {
        return view('livewire.customer.add-order')
            ->layout('components.layouts.customer');
    }
}