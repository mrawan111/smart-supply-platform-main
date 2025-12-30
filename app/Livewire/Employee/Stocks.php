<?php

namespace App\Livewire\Employee;

use App\Models\Stock;
use App\Models\StockMovement;
// use App\Models\Product;
use App\Models\Product as Product;
use App\Models\ProductChildern;
use App\Models\Warehouses as Warehouse;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Stocks extends Component
{
    use WithPagination;

    // Stock properties
    public $stock_id;
    public $product_childern_id;
    public $warehouse_id;
    public $quantity = 0;
    public $min_threshold = 1;
    public $negotiation = 0;
    
    // Stock Movement properties
    public $movement_stock_id;
    public $movement_type = 'in';
    public $movement_quantity = 0;
    public $movement_reference;
    public $movement_notes;
    
    // Transfer properties
    public $transfer_stock_id;
    public $transfer_from_warehouse_id;
    public $transfer_to_warehouse_id;
    public $transfer_quantity = 0;
    public $transfer_reference;
    public $transfer_notes;
    
    // UI State
    public $showStockModal = false;
    public $showMovementModal = false;
    public $showTransferModal = false;
    public $showBulkMovementModal = false;
    public $showBulkTransferModal = false;
    public $isEdit = false;
    
    // Filters
    public $search = '';
    public $filter_warehouse = '';
    public $filter_low_stock = false;
    public $filter_out_of_stock = false;
    public $filter_negotiable = false;
    public $sort_by = 'created_at';
    public $sort_direction = 'desc';
    
    // Bulk operations
    public $selectedStocks = [];
    public $selectAll = false;
    public $bulkMovementType = 'in';
    public $bulkMovementQuantity = 0;
    public $bulkTransferWarehouseId;
    public $bulkTransferQuantity = 0;

    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'search' => ['except' => ''],
        'filter_warehouse' => ['except' => ''],
        'filter_low_stock' => ['except' => false],
        'filter_out_of_stock' => ['except' => false],
        'filter_negotiable' => ['except' => false],
        'sort_by' => ['except' => 'created_at'],
        'sort_direction' => ['except' => 'desc'],
    ];

    protected function stockRules()
    {
        $rules = [
            'product_childern_id' => 'required|exists:product_childerns,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|integer|min:0',
            'min_threshold' => 'required|integer|min:0',
            'negotiation' => 'required|integer|in:0,1',
        ];

        if (!$this->isEdit) {
            $rules['product_childern_id'] .= '|unique:stocks,product_childern_id,NULL,id,warehouse_id,' . $this->warehouse_id . ',deleted_at,NULL';
        }

        return $rules;
    }

    protected function movementRules()
    {
        return [
            'movement_stock_id' => 'required|exists:stocks,id',
            'movement_type' => 'required|in:in,out,adjustment',
            'movement_quantity' => 'required|integer|min:1',
            'movement_reference' => 'nullable|string|max:100',
            'movement_notes' => 'nullable|string|max:500',
        ];
    }

    protected function transferRules()
    {
        return [
            'transfer_stock_id' => 'required|exists:stocks,id',
            'transfer_to_warehouse_id' => 'required|exists:warehouses,id|different:transfer_from_warehouse_id',
            'transfer_quantity' => 'required|integer|min:1',
            'transfer_reference' => 'nullable|string|max:100',
            'transfer_notes' => 'nullable|string|max:500',
        ];
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $organizationId = get_user_organization()->organization_id;
            $this->selectedStocks = $this->getFilteredStocksQuery($organizationId)
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedStocks = [];
        }
    }

    protected function getFilteredStocksQuery($organizationId)
    {
        return Stock::where('stocks.organization_id', $organizationId)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->whereHas('productChildern', function($subQ) {
                        $subQ->where('name->ar', 'like', '%' . $this->search . '%')
                             ->orWhere('name->en', 'like', '%' . $this->search . '%')
                             ->orWhere('sku', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('productChildern.product', function($subQ) {
                        $subQ->where('product_name->ar', 'like', '%' . $this->search . '%')
                             ->orWhere('product_name->en', 'like', '%' . $this->search . '%')
                             ->orWhere('parent_sku', 'like', '%' . $this->search . '%');
                    });
                });
            })
            ->when($this->filter_warehouse, function($query) {
                $query->where('warehouse_id', $this->filter_warehouse);
            })
            ->when($this->filter_low_stock, function($query) {
                $query->whereRaw('quantity <= min_threshold AND quantity > 0');
            })
            ->when($this->filter_out_of_stock, function($query) {
                $query->where('quantity', 0);
            })
            ->when($this->filter_negotiable, function($query) {
                $query->where('negotiation', 1);
            });
    }

    public function sortBy($field)
    {
        if ($this->sort_by === $field) {
            $this->sort_direction = $this->sort_direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort_by = $field;
            $this->sort_direction = 'asc';
        }
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->filter_warehouse = '';
        $this->filter_low_stock = false;
        $this->filter_out_of_stock = false;
        $this->filter_negotiable = false;
        $this->sort_by = 'created_at';
        $this->sort_direction = 'desc';
        $this->resetPage();
    }

    public function toggleNegotiationForSelected($status)
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', 'الرجاء تحديد عناصر أولاً');
            return;
        }

        try {
            $organizationId = get_user_organization()->organization_id;
            $updated = Stock::where('organization_id', $organizationId)
                ->whereIn('id', $this->selectedStocks)
                ->update(['negotiation' => $status]);
            
            $message = $status == 1 
                ? "تم تفعيل التفاوض لـ {$updated} عنصر" 
                : "تم إلغاء التفاوض لـ {$updated} عنصر";
            
            session()->flash('message', $message);
            $this->selectedStocks = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            Log::error('Bulk negotiation error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحديث التفاوض');
        }
    }

    public function updateMinThresholdForSelected($threshold)
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', 'الرجاء تحديد عناصر أولاً');
            return;
        }

        if ($threshold < 0) {
            session()->flash('error', 'الحد الأدنى يجب أن يكون أكبر من أو يساوي صفر');
            return;
        }

        try {
            $organizationId = get_user_organization()->organization_id;
            $updated = Stock::where('organization_id', $organizationId)
                ->whereIn('id', $this->selectedStocks)
                ->update(['min_threshold' => $threshold]);
            
            session()->flash('message', "تم تحديث الحد الأدنى لـ {$updated} عنصر");
            $this->selectedStocks = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            Log::error('Bulk threshold update error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحديث الحد الأدنى');
        }
    }

    public function openBulkMovementModal()
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', 'الرجاء تحديد عناصر أولاً');
            return;
        }
        
        $this->bulkMovementType = 'in';
        $this->bulkMovementQuantity = 0;
        $this->showBulkMovementModal = true;
    }

    public function closeBulkMovementModal()
    {
        $this->showBulkMovementModal = false;
        $this->bulkMovementType = 'in';
        $this->bulkMovementQuantity = 0;
    }

    public function processBulkMovement()
    {
        $this->validate([
            'bulkMovementType' => 'required|in:in,out,adjustment',
            'bulkMovementQuantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;
                $stocks = Stock::where('organization_id', $organizationId)
                    ->whereIn('id', $this->selectedStocks)
                    ->get();
                    
                $successCount = 0;
                $failedCount = 0;

                foreach ($stocks as $stock) {
                    try {
                        if ($this->bulkMovementType === 'out' && $stock->quantity < $this->bulkMovementQuantity) {
                            $failedCount++;
                            continue;
                        }

                        StockMovement::create([
                            'stock_id' => $stock->id,
                            'type' => $this->bulkMovementType,
                            'quantity' => $this->bulkMovementQuantity,
                            'details' => json_encode(['bulk_operation' => true]),
                            'user_id' => auth()->id(),
                        ]);

                        if ($this->bulkMovementType === 'in' || $this->bulkMovementType === 'adjustment') {
                            $stock->increment('quantity', $this->bulkMovementQuantity);
                        } elseif ($this->bulkMovementType === 'out') {
                            $stock->decrement('quantity', $this->bulkMovementQuantity);
                        }

                        $successCount++;
                    } catch (\Exception $e) {
                        $failedCount++;
                        Log::error("Stock movement error for stock {$stock->id}: " . $e->getMessage());
                    }
                }

                if ($successCount > 0) {
                    session()->flash('message', "تم تنفيذ العملية على {$successCount} عنصر بنجاح" . 
                        ($failedCount > 0 ? " وفشل {$failedCount} عنصر" : ""));
                } else {
                    session()->flash('error', 'فشلت العملية على جميع العناصر المحددة');
                }
            });

            $this->selectedStocks = [];
            $this->selectAll = false;
            $this->closeBulkMovementModal();
        } catch (\Exception $e) {
            Log::error('Bulk movement error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تنفيذ العملية الجماعية');
        }
    }

    public function openBulkTransferModal()
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', 'الرجاء تحديد عناصر أولاً');
            return;
        }
        
        $this->bulkTransferWarehouseId = null;
        $this->bulkTransferQuantity = 0;
        $this->showBulkTransferModal = true;
    }

    public function closeBulkTransferModal()
    {
        $this->showBulkTransferModal = false;
        $this->bulkTransferWarehouseId = null;
        $this->bulkTransferQuantity = 0;
    }

    public function processBulkTransfer()
    {
        $this->validate([
            'bulkTransferWarehouseId' => 'required|exists:warehouses,id',
            'bulkTransferQuantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;
                $stocks = Stock::with(['productChildern'])
                    ->where('organization_id', $organizationId)
                    ->whereIn('id', $this->selectedStocks)
                    ->get();
                    
                $successCount = 0;
                $failedCount = 0;

                foreach ($stocks as $stock) {
                    try {
                        if ($stock->warehouse_id == $this->bulkTransferWarehouseId) {
                            $failedCount++;
                            continue;
                        }

                        if ($stock->quantity < $this->bulkTransferQuantity) {
                            $failedCount++;
                            continue;
                        }

                        $stock->decrement('quantity', $this->bulkTransferQuantity);

                        StockMovement::create([
                            'stock_id' => $stock->id,
                            'type' => 'transfer',
                            'quantity' => $this->bulkTransferQuantity,
                            'details' => json_encode([
                                'transfer_type' => 'out',
                                'to_warehouse_id' => $this->bulkTransferWarehouseId,
                                'bulk_operation' => true,
                            ]),
                            'user_id' => auth()->id(),
                        ]);

                        $destinationStock = Stock::firstOrCreate(
                            [
                                'organization_id' => $organizationId,
                                'product_id' => $stock->product_id,
                                'product_childern_id' => $stock->product_childern_id,
                                'warehouse_id' => $this->bulkTransferWarehouseId,
                            ],
                            [
                                'quantity' => 0,
                                'min_threshold' => $stock->min_threshold,
                                'negotiation' => $stock->negotiation,
                            ]
                        );

                        $destinationStock->increment('quantity', $this->bulkTransferQuantity);

                        StockMovement::create([
                            'stock_id' => $destinationStock->id,
                            'type' => 'transfer',
                            'quantity' => $this->bulkTransferQuantity,
                            'details' => json_encode([
                                'transfer_type' => 'in',
                                'from_warehouse_id' => $stock->warehouse_id,
                                'bulk_operation' => true,
                            ]),
                            'user_id' => auth()->id(),
                        ]);

                        $successCount++;
                    } catch (\Exception $e) {
                        $failedCount++;
                        Log::error("Bulk transfer error for stock {$stock->id}: " . $e->getMessage());
                    }
                }

                if ($successCount > 0) {
                    session()->flash('message', "تم نقل {$successCount} عنصر بنجاح" . 
                        ($failedCount > 0 ? " وفشل {$failedCount} عنصر" : ""));
                } else {
                    session()->flash('error', 'فشل نقل جميع العناصر المحددة');
                }
            });

            $this->selectedStocks = [];
            $this->selectAll = false;
            $this->closeBulkTransferModal();
        } catch (\Exception $e) {
            Log::error('Bulk transfer error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء نقل العناصر');
        }
    }

    public function toggleNegotiation($stockId)
    {
        try {
            $organizationId = get_user_organization()->organization_id;
            $stock = Stock::where('organization_id', $organizationId)
                ->findOrFail($stockId);
                
            $stock->update(['negotiation' => !$stock->negotiation]);
            
            $message = $stock->negotiation ? 'تم تفعيل التفاوض' : 'تم إلغاء التفاوض';
            session()->flash('message', $message);
        } catch (\Exception $e) {
            Log::error('Toggle negotiation error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحديث حالة التفاوض');
        }
    }

    public function openStockModal()
    {
        $this->resetStockFields();
        $this->showStockModal = true;
        $this->isEdit = false;
    }

    public function closeStockModal()
    {
        $this->showStockModal = false;
        $this->resetStockFields();
        $this->resetValidation();
    }

    public function resetStockFields()
    {
        $this->stock_id = null;
        $this->product_childern_id = null;
        $this->warehouse_id = null;
        $this->quantity = 0;
        $this->min_threshold = 1;
        $this->negotiation = 0;
    }

    public function storeStock()
    {
        $this->validate($this->stockRules());

        try {
            $organizationId = get_user_organization()->organization_id;
            $productChild = ProductChildern::findOrFail($this->product_childern_id);

            Stock::create([
                'organization_id' => $organizationId,
                'product_id' => $productChild->product_id,
                'product_childern_id' => $this->product_childern_id,
                'warehouse_id' => $this->warehouse_id,
                'quantity' => $this->quantity,
                'min_threshold' => $this->min_threshold,
                'negotiation' => $this->negotiation,
            ]);

            session()->flash('message', 'تم إضافة المخزون بنجاح');
            $this->closeStockModal();
        } catch (\Exception $e) {
            Log::error('Store stock error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء إضافة المخزون: ' . $e->getMessage());
        }
    }

    public function editStock($id)
    {
        try {
            $organizationId = get_user_organization()->organization_id;
            $stock = Stock::where('organization_id', $organizationId)
                ->with('productChildern')
                ->findOrFail($id);
            
            $this->stock_id = $stock->id;
            $this->product_childern_id = $stock->product_childern_id;
            $this->warehouse_id = $stock->warehouse_id;
            $this->quantity = $stock->quantity;
            $this->min_threshold = $stock->min_threshold;
            $this->negotiation = $stock->negotiation;
            
            $this->showStockModal = true;
            $this->isEdit = true;
        } catch (\Exception $e) {
            Log::error('Edit stock error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحميل بيانات المخزون');
        }
    }

    public function updateStock()
    {
        $this->validate([
            'quantity' => 'required|integer|min:0',
            'min_threshold' => 'required|integer|min:0',
            'negotiation' => 'required|integer|in:0,1',
        ]);

        try {
            $organizationId = get_user_organization()->organization_id;
            $stock = Stock::where('organization_id', $organizationId)
                ->findOrFail($this->stock_id);
            
            $stock->update([
                'quantity' => $this->quantity,
                'min_threshold' => $this->min_threshold,
                'negotiation' => $this->negotiation,
            ]);

            session()->flash('message', 'تم تحديث المخزون بنجاح');
            $this->closeStockModal();
        } catch (\Exception $e) {
            Log::error('Update stock error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحديث المخزون');
        }
    }

    public function deleteStock($id)
    {
        try {
            $organizationId = get_user_organization()->organization_id;
            Stock::where('organization_id', $organizationId)
                ->findOrFail($id)
                ->delete();
                
            session()->flash('message', 'تم حذف المخزون بنجاح');
        } catch (\Exception $e) {
            Log::error('Delete stock error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء حذف المخزون');
        }
    }

    public function openMovementModal($stockId)
    {
        $this->resetMovementFields();
        $this->movement_stock_id = $stockId;
        $this->showMovementModal = true;
    }

    public function closeMovementModal()
    {
        $this->showMovementModal = false;
        $this->resetMovementFields();
        $this->resetValidation();
    }

    public function resetMovementFields()
    {
        $this->movement_stock_id = null;
        $this->movement_type = 'in';
        $this->movement_quantity = 0;
        $this->movement_reference = '';
        $this->movement_notes = '';
    }

    public function storeMovement()
    {
        $this->validate($this->movementRules());

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;
                $stock = Stock::where('organization_id', $organizationId)
                    ->findOrFail($this->movement_stock_id);

                StockMovement::create([
                    'stock_id' => $this->movement_stock_id,
                    'type' => $this->movement_type,
                    'quantity' => $this->movement_quantity,
                    'details' => json_encode([
                        'reference' => $this->movement_reference,
                        'notes' => $this->movement_notes,
                    ]),
                    'user_id' => auth()->id(),
                ]);

                if ($this->movement_type === 'in' || $this->movement_type === 'adjustment') {
                    $stock->increment('quantity', $this->movement_quantity);
                } elseif ($this->movement_type === 'out') {
                    if ($stock->quantity < $this->movement_quantity) {
                        throw new \Exception('الكمية المتوفرة غير كافية');
                    }
                    $stock->decrement('quantity', $this->movement_quantity);
                }
            });

            session()->flash('message', 'تم تسجيل حركة المخزون بنجاح');
            $this->closeMovementModal();
        } catch (\Exception $e) {
            Log::error('Store movement error: ' . $e->getMessage());
            session()->flash('error', $e->getMessage() ?: 'حدث خطأ أثناء تسجيل الحركة');
        }
    }

    public function openTransferModal($stockId)
    {
        try {
            $organizationId = get_user_organization()->organization_id;
            $stock = Stock::where('organization_id', $organizationId)
                ->findOrFail($stockId);
                
            $this->resetTransferFields();
            $this->transfer_stock_id = $stockId;
            $this->transfer_from_warehouse_id = $stock->warehouse_id;
            $this->showTransferModal = true;
        } catch (\Exception $e) {
            Log::error('Open transfer modal error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء فتح نافذة النقل');
        }
    }

    public function closeTransferModal()
    {
        $this->showTransferModal = false;
        $this->resetTransferFields();
        $this->resetValidation();
    }

    public function resetTransferFields()
    {
        $this->transfer_stock_id = null;
        $this->transfer_from_warehouse_id = null;
        $this->transfer_to_warehouse_id = null;
        $this->transfer_quantity = 0;
        $this->transfer_reference = '';
        $this->transfer_notes = '';
    }

    public function storeTransfer()
    {
        $this->validate($this->transferRules());

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;
                $sourceStock = Stock::with(['productChildern'])
                    ->where('organization_id', $organizationId)
                    ->findOrFail($this->transfer_stock_id);

                if ($sourceStock->quantity < $this->transfer_quantity) {
                    throw new \Exception('الكمية المتوفرة غير كافية للنقل');
                }

                $sourceStock->decrement('quantity', $this->transfer_quantity);

                StockMovement::create([
                    'stock_id' => $sourceStock->id,
                    'type' => 'transfer',
                    'quantity' => $this->transfer_quantity,
                    'details' => json_encode([
                        'transfer_type' => 'out',
                        'to_warehouse_id' => $this->transfer_to_warehouse_id,
                        'reference' => $this->transfer_reference,
                        'notes' => $this->transfer_notes,
                    ]),
                    'user_id' => auth()->id(),
                ]);

                $destinationStock = Stock::firstOrCreate(
                    [
                        'organization_id' => $organizationId,
                        'product_id' => $sourceStock->product_id,
                        'product_childern_id' => $sourceStock->product_childern_id,
                        'warehouse_id' => $this->transfer_to_warehouse_id,
                    ],
                    [
                        'quantity' => 0,
                        'min_threshold' => $sourceStock->min_threshold,
                        'negotiation' => $sourceStock->negotiation,
                    ]
                );

                $destinationStock->increment('quantity', $this->transfer_quantity);

                StockMovement::create([
                    'stock_id' => $destinationStock->id,
                    'type' => 'transfer',
                    'quantity' => $this->transfer_quantity,
                    'details' => json_encode([
                        'transfer_type' => 'in',
                        'from_warehouse_id' => $sourceStock->warehouse_id,
                        'reference' => $this->transfer_reference,
                        'notes' => $this->transfer_notes,
                    ]),
                    'user_id' => auth()->id(),
                ]);
            });

            session()->flash('message', 'تم نقل المخزون بنجاح');
            $this->closeTransferModal();
        } catch (\Exception $e) {
            Log::error('Store transfer error: ' . $e->getMessage());
            session()->flash('error', $e->getMessage() ?: 'حدث خطأ أثناء نقل المخزون');
        }
    }

    public function exportStocks()
    {
        $organizationId = get_user_organization()->organization_id;
        $stocks = $this->getFilteredStocksQuery($organizationId)
            ->with(['productChildern.product', 'warehouse'])
            ->get();

        $filename = 'stocks_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($stocks) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Product', 'Variant', 'Warehouse', 'Quantity', 'Min Threshold', 'Negotiable', 'Status']);

            foreach ($stocks as $stock) {
                $isLowStock = $stock->quantity <= $stock->min_threshold;
                $status = $stock->quantity == 0 ? 'Out of Stock' : ($isLowStock ? 'Low Stock' : 'In Stock');
                
                $productName = $stock->productChildern && $stock->productChildern->product 
                    ? localize($stock->productChildern->product->product_name ?? '') 
                    : '-';
                $variantName = $stock->productChildern ? localize($stock->productChildern->name) : '-';
                
                fputcsv($file, [
                    $productName,
                    $variantName,
                    localize($stock->warehouse->name ?? ''),
                    $stock->quantity,
                    $stock->min_threshold,
                    $stock->negotiation ? 'Yes' : 'No',
                    $status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

   public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        // dd($organizationId);
        
        $stocks = $this->getFilteredStocksQuery($organizationId)
            ->with(['product', 'productChildern', 'warehouse'])
            ->orderBy($this->sort_by, $this->sort_direction)
            ->paginate(15);

        // Calculate statistics
        $statistics = [
            'total_products' => Stock::where('organization_id', $organizationId)->count(),
            'low_stock_count' => Stock::where('organization_id', $organizationId)->whereRaw('quantity <= min_threshold AND quantity > 0')->count(),
            'out_of_stock_count' => Stock::where('organization_id', $organizationId)->where('quantity', 0)->count(),
            'total_value' => Stock::where('organization_id', $organizationId)->with('product', 'productChildern')->get()->sum(function($stock) {
                $price = $stock->productChildern ? $stock->productChildern->price : $stock->product->price;
                return $stock->quantity * $price;
            }),
        ];

        $products = ProductChildern:: where('organization_id', $organizationId)->get();
            // dd($products);
            // where('organization_id', $organizationId)
            // ->
        $warehouses = Warehouse::where('organization_id', $organizationId)->get();
        
        return view('livewire.employee.stocks', [
            'stocks' => $stocks,
            'products' => $products,
            'warehouses' => $warehouses,
            'statistics' => $statistics,
        ])->layout('components.layouts.employee');
    }
}