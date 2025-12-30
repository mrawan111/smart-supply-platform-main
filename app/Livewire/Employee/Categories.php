<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class Categories extends Component
{
    use WithPagination, WithFileUploads;

    public $category_id;
    public $name_ar, $name_en;
    public $description_ar, $description_en;
    public $parent_id;
    public $status = 'active';
    public $image;
    public $existing_image;
    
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
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:active,inactive',
            'image' => $this->isEdit ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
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
        $this->category_id = null;
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->parent_id = null;
        $this->status = 'active';
        $this->image = null;
        $this->existing_image = null;
    }

    public function store()
    {
        $this->validate();

        $data = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'parent_id' => $this->parent_id,
            'status' => $this->status,
        ];

        // Handle image upload
        if ($this->image) {
            $data['image'] = $this->image->store('categories', 'public');
        }

        Category::create($data);

        session()->flash('message', translate_inc('category_added_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        
        $this->category_id = $category->id;
        $this->name_ar = $category->name['ar'] ?? '';
        $this->name_en = $category->name['en'] ?? '';
        $this->description_ar = $category->description['ar'] ?? '';
        $this->description_en = $category->description['en'] ?? '';
        $this->parent_id = $category->parent_id;
        $this->status = $category->status;
        $this->existing_image = $category->image;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $category = Category::findOrFail($this->category_id);
        
        $data = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'parent_id' => $this->parent_id,
            'status' => $this->status,
        ];

        // Handle image upload
        if ($this->image) {
            // Delete old image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $this->image->store('categories', 'public');
        }

        $category->update($data);

        session()->flash('message', translate_inc('category_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        
        // Delete image if exists
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        
        $category->delete();
        session()->flash('message', translate_inc('category_deleted_successfully'));
    }

    public function render()
    {
        $categories = Category::with('parent')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name->en', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        $parentCategories = Category::whereNull('parent_id')->get();
        
        return view('livewire.employee.categories', [
            'categories' => $categories,
            'parentCategories' => $parentCategories,
        ])->layout('components.layouts.admin');
    }
}