<?php

namespace App\Livewire\Employee;

use App\Models\JobOffer;
use App\Models\JobCategory;
use App\Models\OrganizationBranche;
use Livewire\Component;
use Livewire\WithPagination;

class Jobs extends Component
{
    use WithPagination;

    // Properties
    public $job_id;
    public $job_category_id;
    public $branch_id;
    public $title_ar;
    public $title_en;
    public $description_ar;
    public $description_en;
    public $requirements_ar = [];
    public $requirements_en = [];
    public $location_ar;
    public $location_en;
    public $type = 'full_time';
    public $salary_min;
    public $salary_max;
    public $deadline;
    public $is_active = true;
    
    // New requirement fields for dynamic addition
    public $new_requirement_ar = '';
    public $new_requirement_en = '';
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';
    public $filter_category = '';
    public $filter_type = '';
    public $filter_status = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'job_category_id' => 'required|exists:job_categories,id',
            'branch_id' => 'nullable|exists:organization_branches,id',
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'location_ar' => 'nullable|string|max:255',
            'location_en' => 'nullable|string|max:255',
            'type' => 'required|in:full_time,part_time,remote,contract',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'deadline' => 'nullable|date|after:today',
            'is_active' => 'boolean',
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
        $this->job_id = null;
        $this->job_category_id = null;
        $this->branch_id = null;
        $this->title_ar = '';
        $this->title_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->requirements_ar = [];
        $this->requirements_en = [];
        $this->location_ar = '';
        $this->location_en = '';
        $this->type = 'full_time';
        $this->salary_min = null;
        $this->salary_max = null;
        $this->deadline = null;
        $this->is_active = true;
        $this->new_requirement_ar = '';
        $this->new_requirement_en = '';
    }

    public function addRequirement()
    {
        if (!empty($this->new_requirement_ar)) {
            $this->requirements_ar[] = $this->new_requirement_ar;
            $this->new_requirement_ar = '';
        }
        
        if (!empty($this->new_requirement_en)) {
            $this->requirements_en[] = $this->new_requirement_en;
            $this->new_requirement_en = '';
        }
    }

    public function removeRequirement($index, $lang)
    {
        if ($lang === 'ar') {
            unset($this->requirements_ar[$index]);
            $this->requirements_ar = array_values($this->requirements_ar);
        } else {
            unset($this->requirements_en[$index]);
            $this->requirements_en = array_values($this->requirements_en);
        }
    }

    public function store()
    {
        $this->validate();

        $organizationId = get_user_organization()->organization_id;

        JobOffer::create([
            'organization_id' => $organizationId,
            'branch_id' => $this->branch_id,
            'job_category_id' => $this->job_category_id,
            'title' => [
                'ar' => $this->title_ar,
                'en' => $this->title_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'requirements' => [
                'ar' => $this->requirements_ar,
                'en' => $this->requirements_en,
            ],
            'location' => [
                'ar' => $this->location_ar,
                'en' => $this->location_en,
            ],
            'type' => $this->type,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'deadline' => $this->deadline,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', 'تم إضافة الوظيفة بنجاح');
        $this->closeModal();
    }

    public function edit($id)
    {
        $job = JobOffer::findOrFail($id);
        
        $this->job_id = $job->id;
        $this->job_category_id = $job->job_category_id;
        $this->branch_id = $job->branch_id;
        
        $title = is_string($job->title) ? json_decode($job->title, true) : $job->title;
        $description = is_string($job->description) ? json_decode($job->description, true) : $job->description;
        $requirements = is_string($job->requirements) ? json_decode($job->requirements, true) : $job->requirements;
        $location = is_string($job->location) ? json_decode($job->location, true) : $job->location;
        
        $this->title_ar = $title['ar'] ?? '';
        $this->title_en = $title['en'] ?? '';
        $this->description_ar = $description['ar'] ?? '';
        $this->description_en = $description['en'] ?? '';
        $this->requirements_ar = $requirements['ar'] ?? [];
        $this->requirements_en = $requirements['en'] ?? [];
        $this->location_ar = $location['ar'] ?? '';
        $this->location_en = $location['en'] ?? '';
        
        $this->type = $job->type;
        $this->salary_min = $job->salary_min;
        $this->salary_max = $job->salary_max;
        $this->deadline = $job->deadline?->format('Y-m-d');
        $this->is_active = $job->is_active;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $job = JobOffer::findOrFail($this->job_id);
        
        $job->update([
            'branch_id' => $this->branch_id,
            'job_category_id' => $this->job_category_id,
            'title' => [
                'ar' => $this->title_ar,
                'en' => $this->title_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'requirements' => [
                'ar' => $this->requirements_ar,
                'en' => $this->requirements_en,
            ],
            'location' => [
                'ar' => $this->location_ar,
                'en' => $this->location_en,
            ],
            'type' => $this->type,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'deadline' => $this->deadline,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', 'تم تحديث الوظيفة بنجاح');
        $this->closeModal();
    }

    public function delete($id)
    {
        JobOffer::findOrFail($id)->delete();
        session()->flash('message', 'تم حذف الوظيفة بنجاح');
    }

    public function toggleStatus($id)
    {
        $job = JobOffer::findOrFail($id);
        $job->update(['is_active' => !$job->is_active]);
        session()->flash('message', 'تم تحديث حالة الوظيفة بنجاح');
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $jobs = JobOffer::where('organization_id', $organizationId)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('title->en', 'like', '%' . $this->search . '%')
                      ->orWhere('location->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('location->en', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter_category, function($query) {
                $query->where('job_category_id', $this->filter_category);
            })
            ->when($this->filter_type, function($query) {
                $query->where('type', $this->filter_type);
            })
            ->when($this->filter_status !== '', function($query) {
                $query->where('is_active', $this->filter_status);
            })
            ->with(['jobCategory', 'branch'])
            ->latest()
            ->paginate(10);

        $categories = JobCategory::all();
        $branches = OrganizationBranche::where('organization_id', $organizationId)->get();

        return view('livewire.employee.jobs', [
            'jobs' => $jobs,
            'categories' => $categories,
            'branches' => $branches,
        ])->layout('components.layouts.employee');
    }
}