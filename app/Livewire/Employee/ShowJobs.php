<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\JobOffer;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\OrganizationBranche;
use Illuminate\Support\Facades\Storage;

class ShowJobs extends Component
{
    use WithFileUploads;
  public $id;
    public $job;
    
    // Filters
    public $search = '';
    public $filter_status = '';
    public $filter_experience = '';
    
    // Modal
    public $showDetailsModal = false;
    public $selectedApplication;
    
    // Status Update
    public $new_status;
    public $admin_notes;

    protected $paginationTheme = 'tailwind';

    public function mount($id = null)
    {
        $this->id = $id;
        if ($id) {
            $this->job = JobOffer::with(['jobCategory', 'branch'])->findOrFail($id);
        }
    }

    public function viewApplication($applicationId)
    {
        $this->selectedApplication = JobApplication::with(['jobOffer', 'user', 'reviewer'])
            ->findOrFail($applicationId);
        $this->new_status = $this->selectedApplication->status;
        $this->admin_notes = $this->selectedApplication->admin_notes;
        $this->showDetailsModal = true;
    }

    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->selectedApplication = null;
        $this->new_status = null;
        $this->admin_notes = null;
    }

    public function updateApplicationStatus()
    {
        $this->validate([
            'new_status' => 'required|in:pending,reviewing,shortlisted,interview,accepted,rejected,withdrawn',
            'admin_notes' => 'nullable|string',
        ]);

        $this->selectedApplication->update([
            'status' => $this->new_status,
            'admin_notes' => $this->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        session()->flash('message', translate_inc('application_updated'));
        $this->closeDetailsModal();
    }

    public function deleteApplication($id)
    {
        JobApplication::findOrFail($id)->delete();
        session()->flash('message', translate_inc('application_deleted'));
    }

    public function downloadCV($applicationId)
    {
        $application = JobApplication::findOrFail($applicationId);
        
        if ($application->cv_path && Storage::disk('public')->exists($application->cv_path)) {
            return Storage::disk('public')->download($application->cv_path);
        }
        
        session()->flash('error', translate_inc('file_not_found'));
    }

    public function exportApplications()
    {
        // You can implement CSV/Excel export here
        session()->flash('message', translate_inc('export_started'));
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $query = JobApplication::query()
            ->whereHas('jobOffer', function($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            });

        // Filter by specific job if provided
        if ($this->id) {
            $query->where('job_offer_id', $this->id);
        }

        // Search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('full_name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%')
                  ->orWhere('current_job_title', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by status
        if ($this->filter_status !== '') {
            $query->where('status', $this->filter_status);
        }

        // Filter by experience
        if ($this->filter_experience !== '') {
            if ($this->filter_experience === 'entry') {
                $query->where('years_of_experience', '<=', 2);
            } elseif ($this->filter_experience === 'mid') {
                $query->whereBetween('years_of_experience', [3, 5]);
            } elseif ($this->filter_experience === 'senior') {
                $query->where('years_of_experience', '>=', 6);
            }
        }

        $applications = $query->with(['jobOffer', 'user'])
            ->latest()
            ->paginate(10);

        // Statistics
        $stats = [
            'total' => JobApplication::whereHas('jobOffer', function($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })->count(),
            'pending' => JobApplication::whereHas('jobOffer', function($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })->where('status', 'pending')->count(),
            'shortlisted' => JobApplication::whereHas('jobOffer', function($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })->where('status', 'shortlisted')->count(),
            'accepted' => JobApplication::whereHas('jobOffer', function($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            })->where('status', 'accepted')->count(),
        ];

        return view('livewire.employee.show-jobs', [
            'applications' => $applications,
            'stats' => $stats,
        ])->layout('components.layouts.employee');
    }

   
}