<?php

namespace App\Livewire\Employee;

use App\Models\JobCategory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class JobsCat extends Component
{
    use WithPagination;

    // Properties
    public $category_id;
    public $name_ar;
    public $name_en;
    public $description_ar;
    public $description_en;
    public $slug;
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        $rules = [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
        ];

        if ($this->isEdit) {
            $rules['slug'] = 'nullable|string|unique:job_categories,slug,' . $this->category_id;
        } else {
            $rules['slug'] = 'nullable|string|unique:job_categories,slug';
        }

        return $rules;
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
        $this->slug = '';
    }

    public function store()
    {
        $this->validate();

        JobCategory::create([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'slug' => $this->slug ?: Str::slug($this->name_en),
        ]);

        session()->flash('message', 'تم إضافة التصنيف بنجاح');
        $this->closeModal();
    }

    public function edit($id)
    {
        $category = JobCategory::findOrFail($id);
        
        $this->category_id = $category->id;
        $name = is_string($category->name) ? json_decode($category->name, true) : $category->name;
        $description = is_string($category->description) ? json_decode($category->description, true) : $category->description;
        
        $this->name_ar = $name['ar'] ?? '';
        $this->name_en = $name['en'] ?? '';
        $this->description_ar = $description['ar'] ?? '';
        $this->description_en = $description['en'] ?? '';
        $this->slug = $category->slug;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $category = JobCategory::findOrFail($this->category_id);
        
        $category->update([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'slug' => $this->slug ?: Str::slug($this->name_en),
        ]);

        session()->flash('message', 'تم تحديث التصنيف بنجاح');
        $this->closeModal();
    }

    public function delete($id)
    {
        JobCategory::findOrFail($id)->delete();
        session()->flash('message', 'تم حذف التصنيف بنجاح');
    }

    public function render()
    {
        $categories = JobCategory::when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name->en', 'like', '%' . $this->search . '%')
                      ->orWhere('slug', 'like', '%' . $this->search . '%');
                });
            })
            ->withCount('jobOffers')
            ->latest()
            ->paginate(10);

        return view('livewire.employee.jobs-cat', [
            'categories' => $categories,
        ])->layout('components.layouts.employee');
    }
}