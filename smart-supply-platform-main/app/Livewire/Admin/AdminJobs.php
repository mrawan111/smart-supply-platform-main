<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\JobOffer;
use App\Models\JobCategory;
use App\Models\Organization;
use App\Models\OrganizationBranche as OrganizationBranch;
use App\Models\JobApplication;
use Illuminate\Support\Str;

class AdminJobs extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $filter_category = '';
    public $filter_type = '';
    public $filter_status = '';
    public $filter_organization = '';
    public $filter_branch = '';

    // Modal
    public $showModal = false;
    public $isEdit = false;
    public $jobId;

    // Form Fields
    public $organization_id;
    public $branch_id;
    public $job_category_id;
    public $title_ar = '';
    public $title_en = '';
    public $description_ar = '';
    public $description_en = '';
    public $requirements_ar = [];
    public $requirements_en = [];
    public $new_requirement_ar = '';
    public $new_requirement_en = '';
    public $location_ar = '';
    public $location_en = '';
    public $type = 'full_time';
    public $salary_min;
    public $salary_max;
    public $deadline;
    public $is_active = true;

    // View Details Modal
    public $showDetailsModal = false;
    public $selectedJob;
    public $applicationStats = [];

    protected $rules = [
        'organization_id' => 'required|exists:organizations,id',
        'branch_id' => 'nullable|exists:organization_branches,id',
        'job_category_id' => 'required|exists:job_categories,id',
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

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterOrganization()
    {
        $this->resetPage();
        $this->filter_branch = ''; // Reset branch when organization changes
    }

    public function updatingFilterBranch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'jobId',
            'organization_id',
            'branch_id',
            'job_category_id',
            'title_ar',
            'title_en',
            'description_ar',
            'description_en',
            'requirements_ar',
            'requirements_en',
            'new_requirement_ar',
            'new_requirement_en',
            'location_ar',
            'location_en',
            'type',
            'salary_min',
            'salary_max',
            'deadline',
            'is_active',
        ]);
        $this->resetValidation();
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

        JobOffer::create([
            'organization_id' => $this->organization_id,
            'branch_id' => $this->branch_id,
            'job_category_id' => $this->job_category_id,
            'title' => json_encode([
                'ar' => $this->title_ar,
                'en' => $this->title_en,
            ]),
            'description' => json_encode([
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ]),
            'requirements' => json_encode([
                'ar' => $this->requirements_ar,
                'en' => $this->requirements_en,
            ]),
            'location' => json_encode([
                'ar' => $this->location_ar,
                'en' => $this->location_en,
            ]),
            'type' => $this->type,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'deadline' => $this->deadline,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', translate_inc('job_created_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $job = JobOffer::findOrFail($id);
        
        $this->jobId = $job->id;
        $this->organization_id = $job->organization_id;
        $this->branch_id = $job->branch_id;
        $this->job_category_id = $job->job_category_id;
        
        $title = is_string($job->title) ? json_decode($job->title, true) : $job->title;
        $this->title_ar = $title['ar'] ?? '';
        $this->title_en = $title['en'] ?? '';
        
        $description = is_string($job->description) ? json_decode($job->description, true) : $job->description;
        $this->description_ar = $description['ar'] ?? '';
        $this->description_en = $description['en'] ?? '';
        
        $requirements = is_string($job->requirements) ? json_decode($job->requirements, true) : $job->requirements;
        $this->requirements_ar = $requirements['ar'] ?? [];
        $this->requirements_en = $requirements['en'] ?? [];
        
        $location = is_string($job->location) ? json_decode($job->location, true) : $job->location;
        $this->location_ar = $location['ar'] ?? '';
        $this->location_en = $location['en'] ?? '';
        
        $this->type = $job->type;
        $this->salary_min = $job->salary_min;
        $this->salary_max = $job->salary_max;
        $this->deadline = $job->deadline ? $job->deadline->format('Y-m-d') : null;
        $this->is_active = $job->is_active;
        
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();

        $job = JobOffer::findOrFail($this->jobId);
        
        $job->update([
            'organization_id' => $this->organization_id,
            'branch_id' => $this->branch_id,
            'job_category_id' => $this->job_category_id,
            'title' => json_encode([
                'ar' => $this->title_ar,
                'en' => $this->title_en,
            ]),
            'description' => json_encode([
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ]),
            'requirements' => json_encode([
                'ar' => $this->requirements_ar,
                'en' => $this->requirements_en,
            ]),
            'location' => json_encode([
                'ar' => $this->location_ar,
                'en' => $this->location_en,
            ]),
            'type' => $this->type,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'deadline' => $this->deadline,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', translate_inc('job_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        JobOffer::findOrFail($id)->delete();
        session()->flash('message', translate_inc('job_deleted_successfully'));
    }

    public function toggleStatus($id)
    {
        $job = JobOffer::findOrFail($id);
        $job->update(['is_active' => !$job->is_active]);
        
        session()->flash('message', translate_inc('status_updated_successfully'));
    }

    public function viewDetails($id)
    {
        $this->selectedJob = JobOffer::with(['jobCategory', 'organization', 'branch', 'applications'])
            ->findOrFail($id);
        
        // Calculate application statistics
        $this->applicationStats = [
            'total' => $this->selectedJob->applications->count(),
            'pending' => $this->selectedJob->applications->where('status', 'pending')->count(),
            'reviewing' => $this->selectedJob->applications->where('status', 'reviewing')->count(),
            'shortlisted' => $this->selectedJob->applications->where('status', 'shortlisted')->count(),
            'interview' => $this->selectedJob->applications->where('status', 'interview')->count(),
            'accepted' => $this->selectedJob->applications->where('status', 'accepted')->count(),
            'rejected' => $this->selectedJob->applications->where('status', 'rejected')->count(),
        ];
        
        $this->showDetailsModal = true;
    }

    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->selectedJob = null;
        $this->applicationStats = [];
    }

    public function render()
    {
        $query = JobOffer::with(['jobCategory', 'organization', 'branch'])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhereHas('organization', function ($q) {
                            $q->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->filter_category, fn($q) => $q->where('job_category_id', $this->filter_category))
            ->when($this->filter_type, fn($q) => $q->where('type', $this->filter_type))
            ->when($this->filter_status !== '', fn($q) => $q->where('is_active', $this->filter_status))
            ->when($this->filter_organization, fn($q) => $q->where('organization_id', $this->filter_organization))
            ->when($this->filter_branch, fn($q) => $q->where('branch_id', $this->filter_branch))
            ->latest();

        return view('livewire.admin.admin-jobs', [
            'jobs' => $query->paginate(10),
            'categories' => JobCategory::all(),
            'organizations' => Organization::all(),
            'branches' => $this->organization_id 
                ? OrganizationBranch::where('organization_id', $this->organization_id)->get()
                : ($this->filter_organization 
                    ? OrganizationBranch::where('organization_id', $this->filter_organization)->get()
                    : collect()),
            'allBranches' => OrganizationBranch::all(),
        ])->layout('components.layouts.admin');
    }
}