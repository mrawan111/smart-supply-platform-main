<?php

namespace App\Livewire\Employee;

use App\Models\Product;
use App\Models\ProductChildern;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class VendorProductsList extends Component
{
    use WithPagination, WithFileUploads;

    // Product Children properties
    public $productChild_id;
    public $product_id;
    public $name_ar;
    public $name_en;
    public $price = 0;
    public $discount = 0;
    public $sku;
    public $unit;
    public $image;
    public $existing_image;
    public $status = 'active';
    
    // UI State
    public $showModal = false;
    public $isEdit = false;
    
    // Filters
    public $search = '';
    public $filter_product = '';
    public $filter_status = '';
    public $sort_by = 'created_at';
    public $sort_direction = 'desc';
    
    // Bulk operations
    public $selectedItems = [];
    public $selectAll = false;

    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'search' => ['except' => ''],
        'filter_product' => ['except' => ''],
        'filter_status' => ['except' => ''],
        'sort_by' => ['except' => 'created_at'],
        'sort_direction' => ['except' => 'desc'],
    ];

    protected function rules()
    {
        $rules = [
            'product_id' => 'required|exists:products,id',
            // 'name_ar' => 'required|string|max:255',
            // 'name_en' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:100',
            'unit' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ];

        if ($this->image && !is_string($this->image)) {
            $rules['image'] = 'nullable|image|max:2048';
        }

        // Add unique SKU rule only when creating or SKU changed
        if (!$this->isEdit) {
            $rules['sku'] .= '|unique:product_childerns,sku';
        } elseif ($this->sku) {
            $rules['sku'] .= '|unique:product_childerns,sku,' . $this->productChild_id;
        }

        return $rules;
    }

    protected $messages = [
        'product_id.required' => 'الرجاء اختيار المنتج الرئيسي',
        'name_ar.required' => 'الاسم بالعربية مطلوب',
        'name_en.required' => 'الاسم بالإنجليزية مطلوب',
        'price.required' => 'السعر مطلوب',
        'price.min' => 'السعر يجب أن يكون أكبر من أو يساوي صفر',
        'image.image' => 'الملف يجب أن يكون صورة',
        'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2 ميجابايت',
        'sku.unique' => 'رمز SKU مستخدم مسبقاً',
    ];

    // Toggle select all
    public function updatedSelectAll($value)
    {
        if ($value) {
            $organizationId = get_user_organization()->organization_id;
            $this->selectedItems = $this->getFilteredQuery($organizationId)
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedItems = [];
        }
    }

    // Get filtered query
    protected function getFilteredQuery($organizationId)
    {
        return ProductChildern::where('organization_id', $organizationId)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%')
                      ->orWhereHas('product', function($subQ) {
                          $subQ->where('name->ar', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->filter_product, function($query) {
                $query->where('product_id', $this->filter_product);
            })
            ->when($this->filter_status, function($query) {
                $query->where('status', $this->filter_status);
            });
    }

    // Sort functionality
    public function sortBy($field)
    {
        if ($this->sort_by === $field) {
            $this->sort_direction = $this->sort_direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort_by = $field;
            $this->sort_direction = 'asc';
        }
    }

    // Reset filters
    public function resetFilters()
    {
        $this->search = '';
        $this->filter_product = '';
        $this->filter_status = '';
        $this->sort_by = 'created_at';
        $this->sort_direction = 'desc';
        $this->resetPage();
    }

    // Bulk status update
    public function bulkUpdateStatus($status)
    {
        if (empty($this->selectedItems)) {
            session()->flash('error', 'الرجاء تحديد عناصر أولاً');
            return;
        }

        try {
            $updated = ProductChildern::whereIn('id', $this->selectedItems)
                ->update(['status' => $status]);
            
            $statusText = $status === 'active' ? 'تفعيل' : 'تعطيل';
            session()->flash('message', "تم {$statusText} {$updated} عنصر بنجاح");
            
            $this->selectedItems = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            Log::error('Bulk status update error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحديث الحالة');
        }
    }

    // Bulk delete
    public function bulkDelete()
    {
        if (empty($this->selectedItems)) {
            session()->flash('error', 'الرجاء تحديد عناصر أولاً');
            return;
        }

        try {
            $items = ProductChildern::whereIn('id', $this->selectedItems)->get();
            
            foreach ($items as $item) {
                if ($item->image) {
                    Storage::disk('public')->delete($item->image);
                }
            }
            
            $deleted = ProductChildern::whereIn('id', $this->selectedItems)->delete();
            
            session()->flash('message', "تم حذف {$deleted} عنصر بنجاح");
            
            $this->selectedItems = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            Log::error('Bulk delete error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء الحذف');
        }
    }

    // Open modal
    public function openModal()
    {
        $this->resetFields();
        $this->showModal = true;
        $this->isEdit = false;
    }

    // Close modal
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
        $this->resetValidation();
    }

    // Reset fields
    public function resetFields()
    {
        $this->productChild_id = null;
        $this->product_id = null;
        $this->name_ar = '';
        $this->name_en = '';
        $this->price = 0;
        $this->discount = 0;
        $this->sku = '';
        $this->unit = '';
        $this->image = null;
        $this->existing_image = null;
        $this->status = 'active';
    }

    // Store
    public function store()
    {
        $this->validate();

        try {
            $organizationId = get_user_organization()->organization_id;
            
            $imagePath = null;
            if ($this->image && !is_string($this->image)) {
                $imagePath = $this->image->store('product-children', 'public');
            }
            $product = Product::find($this->product_id);
      
            $p_name_ar = $product->name['ar']??'X';   // "إيبوبروفين 400 ملغ"
            $p_name_en = $product->name['en']??'X';   // "Ibuprofen 400mg"
            ProductChildern::create([
                'organization_id' => $organizationId,
                'product_id' => $this->product_id,
                'name' => json_encode([
                    'ar' => $this->name_ar??$p_name_ar,
                    'en' => $this->name_en??$p_name_en,
                ]),
                'price' => $this->price,
                'discount' => $this->discount ?? 0,
                'sku' => $this->sku,
                'unit' => $this->unit,
                'image' => $imagePath,
                'status' => $this->status,
            ]);

            session()->flash('message', 'تم إضافة المنتج الفرعي بنجاح');
            $this->closeModal();
        } catch (\Exception $e) {
            Log::error('Store product child error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء إضافة المنتج الفرعي');
        }
    }

    // Edit
    public function edit($id)
    {
        try {
            $item = ProductChildern::findOrFail($id);
            
            $this->productChild_id = $item->id;
            $this->product_id = $item->product_id;
            
            $name = is_string($item->name) ? json_decode($item->name, true) : $item->name;
            $this->name_ar = $name['ar'] ?? '';
            $this->name_en = $name['en'] ?? '';
            
            $this->price = $item->price;
            $this->discount = $item->discount;
            $this->sku = $item->sku;
            $this->unit = $item->unit;
            $this->existing_image = $item->image;
            $this->status = $item->status;
            
            $this->showModal = true;
            $this->isEdit = true;
        } catch (\Exception $e) {
            Log::error('Edit product child error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحميل البيانات');
        }
    }

    // Update
    public function update()
    {
        $this->validate();

        try {
            $item = ProductChildern::findOrFail($this->productChild_id);
            
            $imagePath = $item->image;
            if ($this->image && !is_string($this->image)) {
                // Delete old image
                if ($item->image) {
                    Storage::disk('public')->delete($item->image);
                }
                $imagePath = $this->image->store('product-children', 'public');
            }

            $item->update([
                'product_id' => $this->product_id,
                'name' => json_encode([
                    'ar' => $this->name_ar,
                    'en' => $this->name_en,
                ]),
                'price' => $this->price,
                'discount' => $this->discount ?? 0,
                'sku' => $this->sku,
                'unit' => $this->unit,
                'image' => $imagePath,
                'status' => $this->status,
            ]);

            session()->flash('message', 'تم تحديث المنتج الفرعي بنجاح');
            $this->closeModal();
        } catch (\Exception $e) {
            Log::error('Update product child error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تحديث المنتج الفرعي');
        }
    }

    // Delete
    public function delete($id)
    {
        try {
            $item = ProductChildern::findOrFail($id);
            
            // Delete image
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            
            $item->delete();
            
            session()->flash('message', 'تم حذف المنتج الفرعي بنجاح');
        } catch (\Exception $e) {
            Log::error('Delete product child error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء حذف المنتج الفرعي');
        }
    }

    // Toggle status
    public function toggleStatus($id)
    {
        try {
            $item = ProductChildern::findOrFail($id);
            $newStatus = $item->status === 'active' ? 'inactive' : 'active';
            $item->update(['status' => $newStatus]);
            
            $message = $newStatus === 'active' ? 'تم تفعيل المنتج الفرعي' : 'تم تعطيل المنتج الفرعي';
            session()->flash('message', $message);
        } catch (\Exception $e) {
            Log::error('Toggle status error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء تغيير الحالة');
        }
    }

    // Calculate final price
    public function getFinalPrice($price, $discount)
    {
        return $price - $discount;
    }

    // Export to CSV
   public function export()
{
    $organizationId = get_user_organization()->organization_id;
    $items = $this->getFilteredQuery($organizationId)
        ->with('product')
        ->get();

    $filename = 'product-variants_' . date('Y-m-d_His') . '.csv';
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename={$filename}",
    ];

    $callback = function() use ($items) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['Parent Product', 'Variant Name (AR)', 'Variant Name (EN)', 'SKU', 'Price', 'Discount', 'Final Price', 'Unit', 'Status']);

        foreach ($items as $item) {
            $name = is_string($item->name) ? json_decode($item->name, true) : $item->name;
            
            // Handle null product relationship
            $productName = '';
            if ($item->product) {
                $productName = is_string($item->product->name) 
                    ? json_decode($item->product->name, true) 
                    : $item->product->name;
                $productName = $productName['ar'] ?? $productName['en'] ?? 'N/A';
            } else {
                $productName = 'N/A'; // Or 'منتج محذوف' in Arabic
            }
            
            fputcsv($file, [
                $productName,
                $name['ar'] ?? '',
                $name['en'] ?? '',
                $item->sku ?? '',
                $item->price,
                $item->discount,
                $this->getFinalPrice($item->price, $item->discount),
                $item->unit ?? '',
                $item->status === 'active' ? 'Active' : 'Inactive',
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    // Duplicate
    public function duplicate($id)
    {
        try {
            $item = ProductChildern::findOrFail($id);
            $organizationId = get_user_organization()->organization_id;
            
            $name = is_string($item->name) ? json_decode($item->name, true) : $item->name;
            
            // Create copy with incremented SKU
            $newSku = $item->sku ? $item->sku . '-copy' : null;
            
            ProductChildern::create([
                'organization_id' => $organizationId,
                'product_id' => $item->product_id,
                'name' => json_encode([
                    'ar' => ($name['ar'] ?? '') . ' (نسخة)',
                    'en' => ($name['en'] ?? '') . ' (Copy)',
                ]),
                'price' => $item->price,
                'discount' => $item->discount,
                'sku' => $newSku,
                'unit' => $item->unit,
                'image' => $item->image, // Reference same image
                'status' => 'inactive', // Set as inactive by default
            ]);

            session()->flash('message', 'تم نسخ المنتج الفرعي بنجاح');
        } catch (\Exception $e) {
            Log::error('Duplicate product child error: ' . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء نسخ المنتج الفرعي');
        }
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $productChildren = $this->getFilteredQuery($organizationId)
            ->with('product')
            ->orderBy($this->sort_by, $this->sort_direction)
            ->paginate(15);
            // dd( $productChildren);

        // Get parent products for filter and form
        $products = Product::where('status', 'active')
            ->get();

        // Calculate statistics
        $statistics = [
            'total_variants' => ProductChildern::where('organization_id', $organizationId)->count(),
            'active_variants' => ProductChildern::where('organization_id', $organizationId)
                ->where('status', 'active')->count(),
            'inactive_variants' => ProductChildern::where('organization_id', $organizationId)
                ->where('status', 'inactive')->count(),
            'total_value' => ProductChildern::where('organization_id', $organizationId)
                ->sum('price'),
        ];

        return view('livewire.employee.vendor-products-list', [
            'productChildren' => $productChildren,
            'products' => $products,
            'statistics' => $statistics,
        ])->layout('components.layouts.employee');
    }
}