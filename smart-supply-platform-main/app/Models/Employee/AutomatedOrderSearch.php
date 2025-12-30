<?php

namespace App\Livewire\Employee;

use App\Models\{Product, ProductAlert, AdvOrder, User};
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\{DB, Log, Cache};
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;

class AutomatedOrderSearch extends Component
{
    use WithFileUploads, WithPagination;

    // Search & Filters
    public $searchTerm = '';
    public $searchResults = [];
    public $selectedProducts = [];
    public $alertType = 'sell';
    public $importMethod = 'other';
    
    // File Upload
    public $uploadedFile;
    public $externalLink = '';
    
    // Order Details
    public $bulkQuantity = 1;
    public $bulkDiscount = 0;
    
    // View States
    public $showResults = false;
    public $showAlerts = false;
    public $processing = false;

    protected $rules = [
        'selectedProducts.*.quantity' => 'required|integer|min:1',
        'selectedProducts.*.discount' => 'nullable|numeric|min:0|max:100',
        'alertType' => 'required|in:sell,buy',
        'importMethod' => 'required|in:excel,csv,outside_link,other',
    ];

    public function mount()
    {
        $this->loadPendingAlerts();
    }

    /**
     * Search Products with Advanced Filtering
     */
    public function searchProducts()
    {
        if (strlen($this->searchTerm) < 2) {
            $this->searchResults = [];
            $this->showResults = false;
            return;
        }

        try {
            $organizationId = get_user_organization()->organization_id;
            
            $this->searchResults = Product::where('organization_id', $organizationId)
                ->where('status', 'active')
                ->where(function($q) {
                    $searchLower = strtolower($this->searchTerm);
                    $q->whereRaw('LOWER(JSON_EXTRACT(name, "$.en")) LIKE ?', ["%{$searchLower}%"])
                      ->orWhereRaw('LOWER(JSON_EXTRACT(name, "$.ar")) LIKE ?', ["%{$searchLower}%"])
                      ->orWhere('sku', 'LIKE', "%{$this->searchTerm}%");
                })
                ->with(['stocks', 'branch'])
                ->limit(20)
                ->get()
                ->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => is_string($product->name) ? json_decode($product->name, true) : $product->name,
                        'sku' => $product->sku,
                        'price' => $product->price,
                        'discount' => $product->discount ?? 0,
                        'image' => $product->image,
                        'stock' => $product->stocks->sum('quantity') ?? 0,
                        'branch_name' => $product->branch ? $product->branch->name : null,
                    ];
                });

            $this->showResults = true;
        } catch (\Exception $e) {
            Log::error('Product Search Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في البحث عن المنتجات');
        }
    }

    /**
     * Add Product to Selection
     */
    public function addProduct($productId)
    {
        try {
            $product = Product::with('stocks')->findOrFail($productId);
            
            if (!isset($this->selectedProducts[$productId])) {
                $productName = is_string($product->name) 
                    ? json_decode($product->name, true) 
                    : $product->name;

                $this->selectedProducts[$productId] = [
                    'id' => $product->id,
                    'name' => $productName,
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'discount' => $product->discount ?? 0,
                    'quantity' => 1,
                    'image' => $product->image,
                    'available_stock' => $product->stocks->sum('quantity') ?? 0,
                ];

                session()->flash('success', 'تمت إضافة المنتج بنجاح');
            } else {
                session()->flash('info', 'المنتج موجود بالفعل في القائمة');
            }
        } catch (\Exception $e) {
            Log::error('Add Product Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في إضافة المنتج');
        }
    }

    /**
     * Remove Product from Selection
     */
    public function removeProduct($productId)
    {
        unset($this->selectedProducts[$productId]);
        session()->flash('success', 'تم حذف المنتج من القائمة');
    }

    /**
     * Update Product Quantity
     */
    public function updateQuantity($productId, $quantity)
    {
        if (isset($this->selectedProducts[$productId])) {
            $this->selectedProducts[$productId]['quantity'] = max(1, intval($quantity));
        }
    }

    /**
     * Update Product Discount
     */
    public function updateDiscount($productId, $discount)
    {
        if (isset($this->selectedProducts[$productId])) {
            $this->selectedProducts[$productId]['discount'] = max(0, floatval($discount));
        }
    }

    /**
     * Import from Excel/CSV
     */
    public function importFromFile()
    {
        $this->validate([
            'uploadedFile' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $this->processing = true;
            
            $path = $this->uploadedFile->getRealPath();
            $spreadsheet = IOFactory::load($path);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Skip header row
            array_shift($rows);

            $imported = 0;
            $organizationId = get_user_organization()->organization_id;

            foreach ($rows as $row) {
                // Expected columns: SKU, Quantity, Discount, Price
                if (empty($row[0])) continue;

                $product = Product::where('organization_id', $organizationId)
                    ->where('sku', $row[0])
                    ->first();

                if ($product) {
                    $this->selectedProducts[$product->id] = [
                        'id' => $product->id,
                        'name' => is_string($product->name) ? json_decode($product->name, true) : $product->name,
                        'sku' => $product->sku,
                        'price' => isset($row[3]) && is_numeric($row[3]) ? floatval($row[3]) : $product->price,
                        'discount' => isset($row[2]) && is_numeric($row[2]) ? floatval($row[2]) : 0,
                        'quantity' => isset($row[1]) && is_numeric($row[1]) ? intval($row[1]) : 1,
                        'image' => $product->image,
                        'available_stock' => $product->stocks->sum('quantity') ?? 0,
                    ];
                    $imported++;
                }
            }

            $this->processing = false;
            session()->flash('success', "تم استيراد {$imported} منتج بنجاح");
        } catch (\Exception $e) {
            $this->processing = false;
            Log::error('File Import Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في استيراد الملف: ' . $e->getMessage());
        }
    }

    /**
     * Import from External Link
     */
    public function importFromLink()
    {
        $this->validate([
            'externalLink' => 'required|url',
        ]);

        try {
            $this->processing = true;

            // Fetch data from external link
            $response = file_get_contents($this->externalLink);
            $data = json_decode($response, true);

            if (!$data || !is_array($data)) {
                throw new \Exception('Invalid data format from external link');
            }

            $imported = 0;
            $organizationId = get_user_organization()->organization_id;

            foreach ($data as $item) {
                if (empty($item['sku'])) continue;

                $product = Product::where('organization_id', $organizationId)
                    ->where('sku', $item['sku'])
                    ->first();

                if ($product) {
                    $this->selectedProducts[$product->id] = [
                        'id' => $product->id,
                        'name' => is_string($product->name) ? json_decode($product->name, true) : $product->name,
                        'sku' => $product->sku,
                        'price' => $item['price'] ?? $product->price,
                        'discount' => $item['discount'] ?? 0,
                        'quantity' => $item['quantity'] ?? 1,
                        'image' => $product->image,
                        'available_stock' => $product->stocks->sum('quantity') ?? 0,
                    ];
                    $imported++;
                }
            }

            $this->processing = false;
            session()->flash('success', "تم استيراد {$imported} منتج من الرابط");
        } catch (\Exception $e) {
            $this->processing = false;
            Log::error('External Link Import Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في استيراد البيانات من الرابط');
        }
    }

    /**
     * Create Product Alerts (Automated Orders)
     */
    public function createAlerts()
    {
        if (empty($this->selectedProducts)) {
            session()->flash('error', 'الرجاء اختيار منتج واحد على الأقل');
            return;
        }

        try {
            DB::beginTransaction();

            $organizationId = get_user_organization()->organization_id;
            $branchId = auth()->user()->branch_id;
            $userId = auth()->id();

            foreach ($this->selectedProducts as $product) {
                ProductAlert::create([
                    'user_id' => $userId,
                    'product_id' => $product['id'],
                    'price' => $product['price'],
                    'quantity' => $product['quantity'],
                    'discount' => $product['discount'],
                    'type' => $this->alertType,
                    'by_what' => $this->importMethod,
                    'status' => 'pending',
                    'order_it' => 0,
                    'organization_id' => $organizationId,
                    'branch_id' => $branchId,
                    'meta' => json_encode([
                        'sku' => $product['sku'],
                        'available_stock' => $product['available_stock'],
                        'created_via' => 'automated_search',
                        'import_method' => $this->importMethod,
                    ])
                ]);
            }

            DB::commit();

            $this->selectedProducts = [];
            $this->loadPendingAlerts();
            
            session()->flash('success', 'تم إنشاء طلبات التنبيهات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Create Alerts Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في إنشاء التنبيهات');
        }
    }

    /**
     * Process Alert to Create Order
     */
    public function processAlert($alertId)
    {
        try {
            DB::beginTransaction();

            $alert = ProductAlert::with('product')->findOrFail($alertId);

            if ($alert->status !== 'pending') {
                throw new \Exception('هذا التنبيه تمت معالجته بالفعل');
            }

            // Create order
            $orderNumber = 'ORD-' . strtoupper(Str::random(10));
            
            $order = AdvOrder::create([
                'order_number' => $orderNumber,
                'organization_id' => $alert->organization_id,
                'branch_id' => $alert->branch_id,
                'user_id' => $alert->user_id,
                'product_id' => $alert->product_id,
                'name' => $alert->product->name,
                'ip' => request()->ip(),
                'price' => $alert->price,
                'discount' => $alert->discount,
                'quantity' => $alert->quantity,
                'original_price' => $alert->product->price,
                'original_discount' => $alert->product->discount ?? 0,
                'rating' => 3,
                'status' => 'pending',
            ]);

            // Update alert status
            $alert->update([
                'status' => 'processed',
                'order_it' => $order->id,
            ]);

            DB::commit();

            $this->loadPendingAlerts();
            session()->flash('success', 'تم إنشاء الطلب بنجاح: ' . $orderNumber);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Process Alert Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في معالجة التنبيه');
        }
    }

    /**
     * Reject Alert
     */
    public function rejectAlert($alertId)
    {
        try {
            $alert = ProductAlert::findOrFail($alertId);
            $alert->update(['status' => 'rejected']);
            
            $this->loadPendingAlerts();
            session()->flash('success', 'تم رفض التنبيه');
        } catch (\Exception $e) {
            Log::error('Reject Alert Error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ في رفض التنبيه');
        }
    }

    /**
     * Load Pending Alerts
     */
    public function loadPendingAlerts()
    {
        try {
            $organizationId = get_user_organization()->organization_id;
            
            $this->showAlerts = ProductAlert::where('organization_id', $organizationId)
                ->where('status', 'pending')
                ->with(['product', 'user'])
                ->latest()
                ->take(10)
                ->get();
        } catch (\Exception $e) {
            Log::error('Load Alerts Error: ' . $e->getMessage());
            $this->showAlerts = collect();
        }
    }

    /**
     * Apply Bulk Actions
     */
    public function applyBulkQuantity()
    {
        foreach ($this->selectedProducts as $id => $product) {
            $this->selectedProducts[$id]['quantity'] = max(1, intval($this->bulkQuantity));
        }
        session()->flash('success', 'تم تطبيق الكمية على جميع المنتجات');
    }

    public function applyBulkDiscount()
    {
        foreach ($this->selectedProducts as $id => $product) {
            $this->selectedProducts[$id]['discount'] = max(0, floatval($this->bulkDiscount));
        }
        session()->flash('success', 'تم تطبيق الخصم على جميع المنتجات');
    }

    /**
     * Calculate Total
     */
    public function calculateTotal()
    {
        $total = 0;
        foreach ($this->selectedProducts as $product) {
            $price = $product['price'] * $product['quantity'];
            $discount = ($price * $product['discount']) / 100;
            $total += $price - $discount;
        }
        return $total;
    }

    /**
     * Render Component
     */
    public function render()
    {
        return view('livewire.employee.automated-order-search', [
            'totalAmount' => $this->calculateTotal(),
        ])->layout('components.layouts.employee');
    }
}