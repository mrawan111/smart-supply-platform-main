<?php

namespace App\Livewire\Employee;

use App\Models\InstitutionalWork;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class EmployeeInstitutional extends Component
{
    use WithPagination, WithFileUploads;

    public $work_id;
    public $title_ar, $title_en;
    public $description_ar, $description_en;
    public $parent_id;
    public $pricing_type = 'free';
    public $is_active = true;
    public $icon;
    public $existing_icon;
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'parent_id' => 'nullable|exists:institutional_works,id',
            'pricing_type' => 'required|in:free,paid,subscription',
            'is_active' => 'required|boolean',
            'icon' => $this->isEdit ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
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
        $this->work_id = null;
        $this->title_ar = '';
        $this->title_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->parent_id = null;
        $this->pricing_type = 'free';
        $this->is_active = true;
        $this->icon = null;
        $this->existing_icon = null;
    }

    public function store()
    {
        $this->validate();

        $data = [
            'title' => ['ar' => $this->title_ar, 'en' => $this->title_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'parent_id' => $this->parent_id,
            'pricing_type' => $this->pricing_type,
            'is_active' => $this->is_active,
        ];

        // Handle icon upload
        if ($this->icon) {
            $data['icon'] = $this->icon->store('institutional-works', 'public');
        }

        InstitutionalWork::create($data);

        session()->flash('message', translate_inc('work_added_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $work = InstitutionalWork::findOrFail($id);
        
        $this->work_id = $work->id;
        $this->title_ar = $work->title['ar'] ?? '';
        $this->title_en = $work->title['en'] ?? '';
        $this->description_ar = $work->description['ar'] ?? '';
        $this->description_en = $work->description['en'] ?? '';
        $this->parent_id = $work->parent_id;
        $this->pricing_type = $work->pricing_type;
        $this->is_active = $work->is_active;
        $this->existing_icon = $work->icon;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $work = InstitutionalWork::findOrFail($this->work_id);
        
        $data = [
            'title' => ['ar' => $this->title_ar, 'en' => $this->title_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'parent_id' => $this->parent_id,
            'pricing_type' => $this->pricing_type,
            'is_active' => $this->is_active,
        ];

        // Handle icon upload
        if ($this->icon) {
            // Delete old icon
            if ($work->icon) {
                Storage::disk('public')->delete($work->icon);
            }
            $data['icon'] = $this->icon->store('institutional-works', 'public');
        }

        $work->update($data);

        session()->flash('message', translate_inc('work_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        $work = InstitutionalWork::findOrFail($id);
        
        // Delete icon if exists
        if ($work->icon) {
            Storage::disk('public')->delete($work->icon);
        }
        
        $work->delete();
        session()->flash('message', translate_inc('work_deleted_successfully'));
    }

    public function render()
    {
        $works = InstitutionalWork::with('parent')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('title->en', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        $parentWorks = InstitutionalWork::whereNull('parent_id')->get();
        
        return view('livewire.employee.employee-institutional', [
            'works' => $works,
            'parentWorks' => $parentWorks,
        ])->layout('components.layouts.employee');
    }
}