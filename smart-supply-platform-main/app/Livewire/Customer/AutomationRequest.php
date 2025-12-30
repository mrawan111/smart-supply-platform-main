<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use App\Models\{ProductView, ProductAlert};
use Illuminate\Support\Facades\{Auth, DB, Log};
use PhpOffice\PhpSpreadsheet\IOFactory;

class AutomationRequest extends Component
{
    use WithFileUploads;

    // Search and filters
    public $searchTerm = '';
    public $useLocation = false;
    public $userLatitude = null;
    public $userLongitude = null;
    public $maxDistance = 50;
    
    // Automation cart
    public $automationCart = [];
    
    // Alert inputs per product
    public $alertPrices = [];
    public $alertDiscounts = [];
    public $alertQuantities = [];
    
    // Alert type
    public $alertType = 'buy';
    
    // Import functionality
    public $importFile;
    public $importStep = 1;
    public $importHeaders = [];
    public $importRows = [];
    public $importColumnMapping = [];
    public $importMode = false;
    
    // Target columns for import
    public $importTargetColumns = [
        'product_name' => 'Product Name / اسم المنتج',
        'sku' => 'SKU / رمز المنتج',
        'barcode' => 'Barcode / الباركود',
        'alert_price' => 'Alert Price / سعر التنبيه',
        'alert_discount' => 'Alert Discount (%) / خصم التنبيه',
        'quantity' => 'Quantity / الكمية',
    ];
    
    protected $listeners = ['locationReceived' => 'setUserLocation'];
    
    public function mount()
    {
        $this->automationCart = [];
    }
    
    public function updatedUseLocation($value)
    {
        if ($value && !$this->userLatitude) {
            $this->dispatch('requestLocation');
        }
    }
    
    public function setUserLocation($latitude, $longitude)
    {
        $this->userLatitude = floatval($latitude);
        $this->userLongitude = floatval($longitude);
    }
    
    // ==================== IMPORT FUNCTIONALITY ====================
    
    public function toggleImportMode()
    {
        $this->importMode = !$this->importMode;
        
        if (!$this->importMode) {
            $this->resetImport();
        }
    }
    
    public function updatedImportFile()
    {
        $this->validate([
            'importFile' => 'required|mimes:csv,xlsx,xls|max:10240',
        ]);

        $this->processImportFile();
    }
    
    private function processImportFile()
    {
        try {
            $path = $this->importFile->getRealPath();
            $extension = $this->importFile->getClientOriginalExtension();

            if ($extension === 'csv') {
                $this->parseCSV($path);
            } else {
                $this->parseExcel($path);
            }

            $this->importStep = 2;
            session()->flash('message', translate_inc('file_processed_successfully'));
            
        } catch (\Exception $e) {
            Log::error('Import file processing error: ' . $e->getMessage());
            session()->flash('error', translate_inc('error_processing_file'));
        }
    }
    
    private function parseCSV($path)
    {
        $file = fopen($path, 'r');
        
        $this->importHeaders = fgetcsv($file);
        
        $this->importRows = [];
        while (($row = fgetcsv($file)) !== false) {
            if (!empty(array_filter($row))) {
                $this->importRows[] = $row;
            }
        }
        
        fclose($file);
        
        $this->autoMatchImportColumns();
    }
    
    private function parseExcel($path)
    {
        $spreadsheet = IOFactory::load($path);
        $worksheet = $spreadsheet->getActiveSheet();
        
        $this->importHeaders = [];
        foreach ($worksheet->getRowIterator(1, 1) as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            foreach ($cellIterator as $cell) {
                $this->importHeaders[] = $cell->getValue();
            }
        }
        
        $this->importRows = [];
        foreach ($worksheet->getRowIterator(2) as $row) {
            $rowData = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            
            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }
            
            if (!empty(array_filter($rowData))) {
                $this->importRows[] = $rowData;
            }
        }
        
        $this->autoMatchImportColumns();
    }
    
    private function autoMatchImportColumns()
    {
        $matchPatterns = [
            'product_name' => ['name', 'product', 'اسم', 'منتج'],
            'sku' => ['sku', 'code', 'رمز'],
            'barcode' => ['barcode', 'باركود'],
            'alert_price' => ['price', 'سعر', 'alert price'],
            'alert_discount' => ['discount', 'خصم', '%'],
            'quantity' => ['quantity', 'qty', 'كمية', 'عدد'],
        ];
        
        foreach ($this->importHeaders as $index => $header) {
            $headerLower = strtolower(trim($header));
            
            foreach ($matchPatterns as $targetColumn => $patterns) {
                foreach ($patterns as $pattern) {
                    if (str_contains($headerLower, strtolower($pattern))) {
                        $this->importColumnMapping[$targetColumn] = $index;
                        break 2;
                    }
                }
            }
        }
    }
    
    public function previewImport()
    {
        if (!isset($this->importColumnMapping['product_name']) && 
            !isset($this->importColumnMapping['sku']) && 
            !isset($this->importColumnMapping['barcode'])) {
            session()->flash('error', translate_inc('map_product_identifier'));
            return;
        }

        $this->importStep = 3;
    }
    
    public function processImport()
    {
        try {
            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($this->importRows as $index => $row) {
                try {
                    $mappedData = $this->mapImportRowData($row);
                    
                    if (empty($mappedData['product_name']) && 
                        empty($mappedData['sku']) && 
                        empty($mappedData['barcode'])) {
                        continue;
                    }

                    $product = $this->findProductByImportData($mappedData);
                    
                    if (!$product) {
                        $errorCount++;
                        $identifier = $mappedData['product_name'] ?? $mappedData['sku'] ?? $mappedData['barcode'] ?? 'Unknown';
                        $errors[] = translate_inc('row') . " " . ($index + 2) . ": " . 
                                   translate_inc('product_not_found') . " - " . $identifier;
                        
                        Log::warning('Product not found in import', [
                            'row' => $index + 2,
                            'mapped_data' => $mappedData
                        ]);
                        continue;
                    }

                    $uniqueKey = $product->product_id . '_' . $product->branch_id;
                    
                    if (isset($this->automationCart[$uniqueKey])) {
                        continue;
                    }

                    $realPrice = $product->product_price;
                    if ($product->product_price_discount > 0) {
                        $realPrice = $product->product_price * (1 - ($product->product_price_discount / 100));
                    }

                    $this->automationCart[$uniqueKey] = [
                        'product_id' => $product->product_id,
                        'organization_id' => $product->organization_id ?? null,
                        'branch_id' => $product->branch_id,
                        'name' => localize($product->parent_product_name),
                        'current_price' => round($realPrice, 2),
                        'current_discount' => $product->product_price_discount ?? 0,
                        'alert_price' => isset($mappedData['alert_price']) && $mappedData['alert_price'] !== '' 
                            ? round(floatval($mappedData['alert_price']), 2) : null,
                        'alert_discount' => isset($mappedData['alert_discount']) && $mappedData['alert_discount'] !== '' 
                            ? max(0, min(100, intval($mappedData['alert_discount']))) : null,
                        'quantity' => max(1, intval($mappedData['quantity'] ?? 1)),
                        'stock_quantity' => $product->stock_quantity ?? 0,
                        'product_image' => $product->product_image ?? null
                    ];

                    $successCount++;

                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = translate_inc('row') . " " . ($index + 2) . ": " . $e->getMessage();
                    Log::error('Error processing import row', [
                        'row' => $index + 2,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($successCount > 0) {
                $message = translate_inc('imported_products_success', ['count' => $successCount]);
                if ($errorCount > 0) {
                    $message .= " " . translate_inc('failed_imports', ['count' => $errorCount]);
                }
                session()->flash('success', $message);
            } else {
                session()->flash('error', translate_inc('no_products_imported'));
            }
            
            $this->resetImport();
            $this->importMode = false;
            
        } catch (\Exception $e) {
            Log::error('Import processing error: ' . $e->getMessage());
            session()->flash('error', translate_inc('error_processing_import'));
        }
    }
    
    private function mapImportRowData($row)
    {
        $mapped = [];
        
        foreach ($this->importColumnMapping as $targetColumn => $sourceIndex) {
            $value = $row[$sourceIndex] ?? null;
            
            if ($value !== null) {
                $value = trim($value);
            }
            
            $mapped[$targetColumn] = $value;
        }
        
        return $mapped;
    }
    
    private function findProductByImportData($data)
    {
        if (!empty($data['sku'])) {
            $result = ProductView::where('product_status', 'active')
                ->where('product_sku', $data['sku'])
                ->first();
            if ($result) return $result;
        }

        if (!empty($data['barcode'])) {
            $result = ProductView::where('product_status', 'active')
                ->where('product_barcode', $data['barcode'])
                ->first();
            if ($result) return $result;
        }

        if (!empty($data['product_name'])) {
            $name = trim($data['product_name']);
            
            $result = ProductView::where('product_status', 'active')
                ->where(function($q) use ($name) {
                    $q->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(parent_product_name, "$.en"))) = ?', [strtolower($name)])
                      ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(parent_product_name, "$.ar"))) = ?', [strtolower($name)])
                      ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(product_name, "$.en"))) = ?', [strtolower($name)])
                      ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(product_name, "$.ar"))) = ?', [strtolower($name)]);
                })
                ->first();
            if ($result) return $result;
            
            $result = ProductView::where('product_status', 'active')
                ->where(function($q) use ($name) {
                    $q->where('parent_product_name->en', 'LIKE', "%{$name}%")
                      ->orWhere('parent_product_name->ar', 'LIKE', "%{$name}%")
                      ->orWhere('product_name->en', 'LIKE', "%{$name}%")
                      ->orWhere('product_name->ar', 'LIKE', "%{$name}%");
                })
                ->first();
            if ($result) return $result;
        }

        return null;
    }
    
    public function backImportStep()
    {
        if ($this->importStep > 1) {
            $this->importStep--;
        }
    }
    
    public function resetImport()
    {
        $this->importFile = null;
        $this->importHeaders = [];
        $this->importRows = [];
        $this->importColumnMapping = [];
        $this->importStep = 1;
    }
    
    public function downloadTemplate()
    {
        $headers = [
            ['Product Name', 'SKU', 'Barcode', 'Alert Price', 'Alert Discount (%)', 'Quantity'],
            ['اسم المنتج', 'رمز المنتج', 'الباركود', 'سعر التنبيه', 'خصم التنبيه (%)', 'الكمية'],
            ['Example Product', 'PRD-001', '123456789', '50.00', '10', '5'],
        ];

        $filename = 'automation_import_template_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'r+');
        
        foreach ($headers as $row) {
            fputcsv($handle, $row);
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response()->streamDownload(function() use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
    
    // ==================== MANUAL MODE FUNCTIONALITY ====================
    
    public function addToAutomationCart($uniqueKey)
    {
        try {
            $parts = explode('_', $uniqueKey);
            if (count($parts) !== 2) {
                session()->flash('error', translate_inc('invalid_product_key'));
                return;
            }
            
            $productId = (int) $parts[0];
            $branchId = (int) $parts[1];
            
            if (isset($this->automationCart[$uniqueKey])) {
                session()->flash('error', translate_inc('product_already_in_automation_cart'));
                return;
            }
            
            $product = ProductView::with(['organization', 'branch'])
                ->where('product_id', $productId)
                ->where('branch_id', $branchId)
                ->first();
            
            if (!$product) {
                session()->flash('error', translate_inc('product_not_found'));
                return;
            }
            
            $alertPrice = isset($this->alertPrices[$uniqueKey]) && $this->alertPrices[$uniqueKey] !== '' 
                ? floatval($this->alertPrices[$uniqueKey]) 
                : null;
            
            $alertDiscount = isset($this->alertDiscounts[$uniqueKey]) && $this->alertDiscounts[$uniqueKey] !== '' 
                ? intval($this->alertDiscounts[$uniqueKey]) 
                : null;
            
            $quantity = isset($this->alertQuantities[$uniqueKey]) && $this->alertQuantities[$uniqueKey] !== '' 
                ? intval($this->alertQuantities[$uniqueKey]) 
                : 1;
            
            $quantity = max(1, $quantity);
            
            if ($alertPrice !== null && $alertPrice < 0) {
                session()->flash('error', translate_inc('invalid_alert_price'));
                return;
            }
            
            if ($alertDiscount !== null) {
                $alertDiscount = max(0, min(100, $alertDiscount));
            }
            
            $realPrice = $product->product_price;
            if ($product->product_price_discount > 0) {
                $realPrice = $product->product_price * (1 - ($product->product_price_discount / 100));
            }
            
            $this->automationCart[$uniqueKey] = [
                'product_id' => $productId,
                'organization_id' => $product->organization_id ?? null,
                'branch_id' => $branchId,
                'name' => localize($product->parent_product_name),
                'current_price' => round($realPrice, 2),
                'current_discount' => $product->product_price_discount ?? 0,
                'alert_price' => $alertPrice ? round($alertPrice, 2) : null,
                'alert_discount' => $alertDiscount,
                'quantity' => $quantity,
                'stock_quantity' => $product->stock_quantity ?? 0,
                'product_image' => $product->product_image ?? null
            ];
            
            unset($this->alertPrices[$uniqueKey]);
            unset($this->alertDiscounts[$uniqueKey]);
            unset($this->alertQuantities[$uniqueKey]);
            
            session()->flash('message', translate_inc('product_added_to_automation_cart'));
            
        } catch (\Exception $e) {
            Log::error('Error adding to automation cart: ' . $e->getMessage());
            session()->flash('error', translate_inc('error_adding_product'));
        }
    }
    
    public function removeFromCart($uniqueKey)
    {
        unset($this->automationCart[$uniqueKey]);
        session()->flash('message', translate_inc('product_removed_from_cart'));
    }
    
    public function clearCart()
    {
        $this->reset(['automationCart', 'alertPrices', 'alertDiscounts', 'alertQuantities']);
        session()->flash('message', translate_inc('automation_cart_cleared'));
    }
    
    public function submitAutomationRequests()
    {
        // dd(
        //     $this->automationCart 
        //     );
        if (empty($this->automationCart)) {
            session()->flash('error', translate_inc('please_add_at_least_one_product'));
            return;
        }
        
        DB::beginTransaction();
        try {
            $createdCount = 0;
            
            foreach ($this->automationCart as $item) {
                ProductAlert::create([
                    'user_id' => Auth::id(),
                    'product_id' => $item['product_id'],
                    'organization_id' => $item['organization_id'],
                    'branch_id' => $item['branch_id'],
                    'price' => $item['alert_price'],
                    'discount' => $item['alert_discount'],
                    'quantity' => $item['quantity'],
                    'type' => $this->alertType,
                    'by_what' => 'other',
                    'status' => 'pending',
                    'order_it' => 0,
                    'meta' => [
                        'current_price' => $item['current_price'],
                        'current_discount' => $item['current_discount'],
                        'created_from' => 'automation_request',
                        'created_at' => now()->toDateTimeString()
                    ]
                ]);
                
                $createdCount++;
            }
            
            DB::commit();
            
            $this->reset(['automationCart', 'alertPrices', 'alertDiscounts', 'alertQuantities']);
            
            session()->flash('success', translate_inc('automation_requests_created_successfully', ['count' => $createdCount]));
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting automation requests: ' . $e->getMessage());
            session()->flash('error', translate_inc('error_submitting_automation_requests'));
        }
    }
    
    #[Computed]
    public function products()
    {
        try {
            $query = ProductView::with(['organization', 'branch'])
                ->where('product_status', 'active');
            
            if (!empty($this->automationCart)) {
                $cartProductKeys = array_map(function($key) {
                    return explode('_', $key);
                }, array_keys($this->automationCart));
                
                $query->where(function($q) use ($cartProductKeys) {
                    foreach ($cartProductKeys as $keyParts) {
                        if (count($keyParts) === 2) {
                            $q->where(function($subQ) use ($keyParts) {
                                $subQ->where('product_id', '!=', $keyParts[0])
                                     ->orWhere('branch_id', '!=', $keyParts[1]);
                            });
                        }
                    }
                });
            }
            
            if (!empty($this->searchTerm)) {
                $query->where(function($q) {
                    $searchTerm = $this->searchTerm;
                    $q->where('parent_product_name->en', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('parent_product_name->ar', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_name->ar', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_sku', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_barcode', 'LIKE', "%{$searchTerm}%");
                });
            }

            if ($this->useLocation && $this->userLatitude && $this->userLongitude) {
                $query->selectRaw("
                    *,
                    (6371 * acos(
                        cos(radians(?)) * cos(radians(branch_latitude)) 
                        * cos(radians(branch_longitude) - radians(?)) 
                        + sin(radians(?)) * sin(radians(branch_latitude))
                    )) AS distance
                ", [$this->userLatitude, $this->userLongitude, $this->userLatitude])
                ->having('distance', '<=', $this->maxDistance)
                ->orderBy('distance');
            } else {
                $query->orderBy('parent_product_name');
            }
            
            return $query->take(50)->get();
            
        } catch (\Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return collect([]);
        }
    }
    
    #[Computed]
    public function myAutomationAlerts()
    {
        return ProductAlert::with(['product', 'organization', 'branch'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
    }
    
    #[Computed]
    public function cartCount()
    {
        return count($this->automationCart);
    }
    
    public function render()
    {
        return view('livewire.customer.automation-request')
            ->layout('components.layouts.customer');
    }
}