<?php

namespace App\Livewire\Employee;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\OrganizationBranche;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class Products extends Component
{
    use WithPagination, WithFileUploads;

    public $product_id;
    public $name_ar, $name_en;
    public $description_ar, $description_en;
    public $price = 0;
    public $sku;
    public $unit;
    public $image;
    public $existing_image;
    public $status = 'active';
    public $category_id;
    public $brand_id;
    public $branch_id;
    public $product_attributes; // Changed from $attributes to $product_attributes
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sku' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'branch_id' => 'nullable|exists:organization_branches,id',
            'product_attributes' => 'nullable|string', // Changed from 'attributes'
        ];
    }

    public function openModal()
    {
        $this->resetFields();
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
        $this->resetValidation();
    }

    public function resetFields()
    {
        $this->product_id = null;
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->price = 0;
        $this->sku = '';
        $this->unit = '';
        $this->image = null;
        $this->existing_image = null;
        $this->status = 'active';
        $this->category_id = null;
        $this->brand_id = null;
        $this->branch_id = null;
        $this->product_attributes = ''; // Changed from $attributes
    }

    public function store()
    {
        $this->validate();

        $organizationId = auth()->user()->organizations()->first()->id;

        $data = [
            'organization_id' => $organizationId,
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'price' => $this->price,
            'sku' => $this->sku,
            'unit' => $this->unit,
            'status' => $this->status,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'branch_id' => $this->branch_id,
            'attributes' => $this->product_attributes ? json_decode($this->product_attributes, true) : null, // Changed
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        Product::create($data);

        session()->flash('message', 'تم إضافة المنتج بنجاح');
        $this->closeModal();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        $names = is_array($product->name) ? $product->name : json_decode($product->name, true);
        $descriptions = is_array($product->description) ? $product->description : json_decode($product->description, true);
        
        $this->product_id = $product->id;
        $this->name_ar = $names['ar'] ?? '';
        $this->name_en = $names['en'] ?? '';
        $this->description_ar = $descriptions['ar'] ?? '';
        $this->description_en = $descriptions['en'] ?? '';
        $this->price = $product->price;
        $this->sku = $product->sku;
        $this->unit = $product->unit;
        $this->existing_image = $product->image;
        $this->status = $product->status;
        $this->category_id = $product->category_id;
        $this->brand_id = $product->brand_id;
        $this->branch_id = $product->branch_id;
        $this->product_attributes = $product->attributes ? json_encode($product->attributes) : ''; // Changed
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $product = Product::findOrFail($this->product_id);
        
        $data = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'price' => $this->price,
            'sku' => $this->sku,
            'unit' => $this->unit,
            'status' => $this->status,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'branch_id' => $this->branch_id,
            'attributes' => $this->product_attributes ? json_decode($this->product_attributes, true) : null, // Changed
        ];

        if ($this->image) {
            // Delete old image
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $this->image->store('products', 'public');
        }

        $product->update($data);

        session()->flash('message', 'تم تحديث المنتج بنجاح');
        $this->closeModal();
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete image
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        session()->flash('message', 'تم حذف المنتج بنجاح');
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $products = Product::where('organization_id', $organizationId)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->with(['category', 'brand', 'branch'])
            ->latest()
            ->paginate(10);

        $categories = Category::where('status', 'active')->get();
        $brands = Brand::where('status', 'active')->get();
        // $brands = Brand::where('organization_id', $organizationId)->get();
        $branches = OrganizationBranche::where('organization_id', $organizationId)->get();
        
        return view('livewire.employee.products', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'branches' => $branches,
        ])->layout('components.layouts.employee');
    }
}