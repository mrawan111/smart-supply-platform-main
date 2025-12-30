<?php

namespace App\Livewire\Employee;

use App\Models\Product;
use App\Models\ProductChildern;
use App\Models\{Warehouses as Warehouse, Stock};
use App\Models\Category;
use App\Models\Brand;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class VendorProducts extends Component
{
    use WithPagination;

    // Search and filters
    public $search = '';
    public $selectedCategory = '';
    public $selectedBrand = '';
    public $showAvailableOnly = false;

    // Modal states
    public $showAddModal = false;
    public $showBulkAddModal = false;
    
    // Single product add
    public $selectedProduct;
    public $customName_ar = '';
    public $customName_en = '';
    public $customPrice = 0;
    public $discount = 0;
    public $customSku = '';
    public $customUnit = '';
    public $status = 'active';
    
    // Warehouse & Stock - NOW SUPPORTS MULTIPLE WAREHOUSES
    public $selectedWarehouses = []; // Changed to array
    public $warehouseStocks = []; // Store quantity, min_threshold, negotiation per warehouse

    // Bulk selection
    public $selectedProducts = [];
    public $bulkPriceAdjustment = 0;
    public $bulkDiscountAdjustment = 0;
    public $adjustmentType = 'percentage';
    public $bulkWarehouses = []; // Changed to array
    public $bulkWarehouseStocks = []; // Store stock info per warehouse

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'customPrice' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'customName_ar' => 'nullable|string|max:255',
            'customName_en' => 'nullable|string|max:255',
            'customSku' => 'nullable|string|max:255',
            'customUnit' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'selectedWarehouses' => 'required|array|min:1',
            'selectedWarehouses.*' => 'exists:warehouses,id',
            'warehouseStocks.*.quantity' => 'required|integer|min:0',
            'warehouseStocks.*.min_threshold' => 'required|integer|min:0',
            'warehouseStocks.*.negotiation' => 'nullable|integer|min:0',
        ];
    }

    public function openAddModal($productId)
    {
        $this->resetFields();
        $this->selectedProduct = Product::with(['category', 'brand'])->findOrFail($productId);
        
        $names = is_array($this->selectedProduct->name) 
            ? $this->selectedProduct->name 
            : json_decode($this->selectedProduct->name, true);
        
        $this->customName_ar = $names['ar'] ?? '';
        $this->customName_en = $names['en'] ?? '';
        $this->customPrice = $this->selectedProduct->price;
        $this->customSku = $this->selectedProduct->sku;
        $this->customUnit = $this->selectedProduct->unit;
        
        $this->showAddModal = true;
    }

    public function closeAddModal()
    {
        $this->showAddModal = false;
        $this->resetFields();
    }

    public function openBulkAddModal()
    {
        if (empty($this->selectedProducts)) {
            session()->flash('error', 'الرجاء اختيار منتج واحد على الأقل');
            return;
        }
        $this->showBulkAddModal = true;
    }

    public function closeBulkAddModal()
    {
        $this->showBulkAddModal = false;
        $this->bulkPriceAdjustment = 0;
        $this->bulkDiscountAdjustment = 0;
        $this->bulkWarehouses = [];
        $this->bulkWarehouseStocks = [];
    }

    public function resetFields()
    {
        $this->selectedProduct = null;
        $this->customName_ar = '';
        $this->customName_en = '';
        $this->customPrice = 0;
        $this->discount = 0;
        $this->customSku = '';
        $this->customUnit = '';
        $this->status = 'active';
        $this->selectedWarehouses = [];
        $this->warehouseStocks = [];
    }

    // Toggle warehouse selection
    public function toggleWarehouse($warehouseId)
    {
        if (in_array($warehouseId, $this->selectedWarehouses)) {
            // Remove warehouse
            $this->selectedWarehouses = array_values(array_diff($this->selectedWarehouses, [$warehouseId]));
            unset($this->warehouseStocks[$warehouseId]);
        } else {
            // Add warehouse with default values
            $this->selectedWarehouses[] = $warehouseId;
            $this->warehouseStocks[$warehouseId] = [
                'quantity' => 0,
                'min_threshold' => 1,
                'negotiation' => 0,
            ];
        }
    }

    // Toggle bulk warehouse selection
    public function toggleBulkWarehouse($warehouseId)
    {
        if (in_array($warehouseId, $this->bulkWarehouses)) {
            $this->bulkWarehouses = array_values(array_diff($this->bulkWarehouses, [$warehouseId]));
            unset($this->bulkWarehouseStocks[$warehouseId]);
        } else {
            $this->bulkWarehouses[] = $warehouseId;
            $this->bulkWarehouseStocks[$warehouseId] = [
                'quantity' => 0,
                'min_threshold' => 1,
                'negotiation' => 0,
            ];
        }
    }

    public function addProductToInventory()
    {
        $this->validate();

        $organizationId = get_user_organization()->organization_id;

        // Check if product already exists for this vendor
        $exists = ProductChildern::where('organization_id', $organizationId)
            ->where('product_id', $this->selectedProduct->id)
            ->exists();

        if ($exists) {
            session()->flash('error', 'هذا المنتج موجود بالفعل في مخزونك');
            return;
        }

        DB::beginTransaction();
        try {
            // Create ProductChildern (once)
            $productChild = ProductChildern::create([
                'organization_id' => $organizationId,
                'product_id' => $this->selectedProduct->id,
                'name' => [
                    'ar' => $this->customName_ar ?: $this->selectedProduct->name['ar'],
                    'en' => $this->customName_en ?: $this->selectedProduct->name['en']
                ],
                'price' => $this->customPrice,
                'discount' => $this->discount ?? 0,
                'sku' => $this->customSku ?: $this->selectedProduct->sku,
                'unit' => $this->customUnit ?: $this->selectedProduct->unit,
                'status' => $this->status,
                'image' => $this->selectedProduct->image,
            ]);

            // Create Stock entries for each selected warehouse
            foreach ($this->selectedWarehouses as $warehouseId) {
                $stockData = $this->warehouseStocks[$warehouseId];
                
                Stock::create([
                    'product_id' => $this->selectedProduct->id,
                    'product_childern_id' => $productChild->id,
                    'warehouse_id' => $warehouseId,
                    'quantity' => $stockData['quantity'],
                    'min_threshold' => $stockData['min_threshold'],
                    'negotiation' => $stockData['negotiation'] ?? 0,
                ]);
            }

            DB::commit();
            
            $warehouseCount = count($this->selectedWarehouses);
            session()->flash('message', "تم إضافة المنتج بنجاح إلى {$warehouseCount} مخزن");
            $this->closeAddModal();
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function bulkAddProducts()
    {
        if (empty($this->selectedProducts)) {
            session()->flash('error', 'الرجاء اختيار منتج واحد على الأقل');
            return;
        }

        if (empty($this->bulkWarehouses)) {
            session()->flash('error', 'الرجاء اختيار مخزن واحد على الأقل');
            return;
        }

        $organizationId = get_user_organization()->organization_id;

        DB::beginTransaction();
        try {
            $successCount = 0;
            $skippedCount = 0;

            foreach ($this->selectedProducts as $productId) {
                $exists = ProductChildern::where('organization_id', $organizationId)
                    ->where('product_id', $productId)
                    ->exists();

                if ($exists) {
                    $skippedCount++;
                    continue;
                }

                $product = Product::find($productId);
                if (!$product) continue;

                // Calculate adjusted price
                $adjustedPrice = $product->price;
                if ($this->bulkPriceAdjustment != 0) {
                    if ($this->adjustmentType === 'percentage') {
                        $adjustedPrice = $product->price * (1 + ($this->bulkPriceAdjustment / 100));
                    } else {
                        $adjustedPrice = $product->price + $this->bulkPriceAdjustment;
                    }
                }

                // Calculate discount
                $discount = 0;
                if ($this->bulkDiscountAdjustment != 0) {
                    if ($this->adjustmentType === 'percentage') {
                        $discount = $adjustedPrice * ($this->bulkDiscountAdjustment / 100);
                    } else {
                        $discount = $this->bulkDiscountAdjustment;
                    }
                }

                $productChild = ProductChildern::create([
                    'organization_id' => $organizationId,
                    'product_id' => $productId,
                    'name' => $product->name,
                    'price' => max(0, $adjustedPrice),
                    'discount' => max(0, $discount),
                    'sku' => $product->sku,
                    'unit' => $product->unit,
                    'image' => $product->image,
                    'status' => 'active',
                ]);

                // Create Stock entries for each selected warehouse
                foreach ($this->bulkWarehouses as $warehouseId) {
                    $stockData = $this->bulkWarehouseStocks[$warehouseId];
                    
                    Stock::create([
                        'product_id' => $productId,
                        'product_childern_id' => $productChild->id,
                        'warehouse_id' => $warehouseId,
                        'quantity' => $stockData['quantity'] ?? 0,
                        'min_threshold' => $stockData['min_threshold'] ?? 1,
                        'negotiation' => $stockData['negotiation'] ?? 0,
                    ]);
                }

                $successCount++;
            }

            DB::commit();

            $warehouseCount = count($this->bulkWarehouses);
            $message = "تم إضافة {$successCount} منتج بنجاح إلى {$warehouseCount} مخزن";
            if ($skippedCount > 0) {
                $message .= " (تم تجاهل {$skippedCount} منتج موجود مسبقاً)";
            }
            
            session()->flash('message', $message);
            $this->selectedProducts = [];
            $this->closeBulkAddModal();
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function toggleProduct($productId)
    {
        if (in_array($productId, $this->selectedProducts)) {
            $this->selectedProducts = array_diff($this->selectedProducts, [$productId]);
        } else {
            $this->selectedProducts[] = $productId;
        }
    }

    public function selectAll()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $products = Product::query()
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedCategory, function($query) {
                $query->where('category_id', $this->selectedCategory);
            })
            ->when($this->selectedBrand, function($query) {
                $query->where('brand_id', $this->selectedBrand);
            })
            ->when($this->showAvailableOnly, function($query) use ($organizationId) {
                $query->whereNotIn('id', function($subQuery) use ($organizationId) {
                    $subQuery->select('product_id')
                        ->from('product_childerns')
                        ->where('organization_id', $organizationId);
                });
            })
            ->pluck('id')
            ->toArray();

        $this->selectedProducts = array_unique(array_merge($this->selectedProducts, $products));
    }

    public function deselectAll()
    {
        $this->selectedProducts = [];
    }

    public function isProductInInventory($productId)
    {
        $organizationId = get_user_organization()->organization_id;
        
        return ProductChildern::where('organization_id', $organizationId)
            ->where('product_id', $productId)
            ->exists();
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;

        $availableProducts = Product::with(['category', 'brand'])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedCategory, function($query) {
                $query->where('category_id', $this->selectedCategory);
            })
            ->when($this->selectedBrand, function($query) {
                $query->where('brand_id', $this->selectedBrand);
            })
            ->when($this->showAvailableOnly, function($query) use ($organizationId) {
                $query->whereNotIn('id', function($subQuery) use ($organizationId) {
                    $subQuery->select('product_id')
                        ->from('product_childerns')
                        ->where('organization_id', $organizationId);
                });
            })
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        $categories = Category::where('status', 'active')->get();
        $brands = Brand::where('status', 'active')->get();
        $warehouses = Warehouse::where('organization_id', $organizationId)->get();
 
        return view('livewire.employee.vendor-products', [
            'availableProducts' => $availableProducts,
            'categories' => $categories,
            'brands' => $brands,
            'warehouses' => $warehouses,
        ])->layout('components.layouts.employee');
    }
}