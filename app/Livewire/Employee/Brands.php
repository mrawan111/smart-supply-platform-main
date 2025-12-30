<?php

namespace App\Livewire\Employee;

use App\Models\Brand;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class Brands extends Component
{
    use WithPagination, WithFileUploads;

    public $brand_id;
    public $name_ar, $name_en;
    public $description_ar, $description_en;
    public $image;
    public $existing_image;
    public $status = 'active';
    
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
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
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
        $this->brand_id = null;
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->image = null;
        $this->existing_image = null;
        $this->status = 'active';
    }

    public function store()
    {
        $this->validate();

        $data = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'status' => $this->status,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('brands', 'public');
        }

        Brand::create($data);

        session()->flash('message', 'تم إضافة العلامة التجارية بنجاح');
        $this->closeModal();
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        
        $names = is_array($brand->name) ? $brand->name : json_decode($brand->name, true);
        $descriptions = is_array($brand->description) ? $brand->description : json_decode($brand->description, true);
        
        $this->brand_id = $brand->id;
        $this->name_ar = $names['ar'] ?? '';
        $this->name_en = $names['en'] ?? '';
        $this->description_ar = $descriptions['ar'] ?? '';
        $this->description_en = $descriptions['en'] ?? '';
        $this->existing_image = $brand->image;
        $this->status = $brand->status;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $brand = Brand::findOrFail($this->brand_id);
        
        $data = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'status' => $this->status,
        ];

        if ($this->image) {
            // Delete old image
            if ($brand->image) {
                \Storage::disk('public')->delete($brand->image);
            }
            $data['image'] = $this->image->store('brands', 'public');
        }

        $brand->update($data);

        session()->flash('message', 'تم تحديث العلامة التجارية بنجاح');
        $this->closeModal();
    }

    public function delete($id)
    {
        $brand = Brand::findOrFail($id);
        
        // Delete image
        if ($brand->image) {
            \Storage::disk('public')->delete($brand->image);
        }
        
        $brand->delete();
        session()->flash('message', 'تم حذف العلامة التجارية بنجاح');
    }

    public function render()
    {
        $brands = Brand::when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(12);
        
        return view('livewire.employee.brands', [
            'brands' => $brands,
        ])->layout('components.layouts.admin');
    }
}