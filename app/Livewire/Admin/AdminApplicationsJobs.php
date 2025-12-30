<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\JobApplication;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Storage;

class AdminApplicationsJobs extends Component
{
    use WithPagination;

    public $jobId;
    public $job;

    // Filters
    public $search = '';
    public $filter_status = '';
    public $filter_date_from = '';
    public $filter_date_to = '';

    // View Details Modal
    public $showDetailsModal = false;
    public $selectedApplication;

    // Status Update Modal
    public $showStatusModal = false;
    public $applicationId;
    public $new_status;
    public $admin_notes = '';

    protected $queryString = ['search', 'filter_status'];

    public function mount($id)
    {
        $this->jobId = $id;
        $this->job = JobOffer::with(['jobCategory', 'organization', 'branch'])->findOrFail($id);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }

    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    public function viewDetails($id)
    {
        $this->selectedApplication = JobApplication::with(['user', 'jobOffer.organization'])
            ->findOrFail($id);
        $this->showDetailsModal = true;
    }

    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->selectedApplication = null;
    }

    public function openStatusModal($id)
    {
        $application = JobApplication::findOrFail($id);
        $this->applicationId = $id;
        $this->new_status = $application->status;
        $this->admin_notes = $application->admin_notes ?? '';
        $this->showStatusModal = true;
    }

    public function closeStatusModal()
    {
        $this->showStatusModal = false;
        $this->reset(['applicationId', 'new_status', 'admin_notes']);
    }

    public function updateStatus()
    {
        $this->validate([
            'new_status' => 'required|in:pending,reviewing,shortlisted,interview,accepted,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $application = JobApplication::findOrFail($this->applicationId);
        $application->update([
            'status' => $this->new_status,
            'admin_notes' => $this->admin_notes,
        ]);

        session()->flash('message', translate_inc('status_updated_successfully'));
        $this->closeStatusModal();
    }

    public function quickUpdateStatus($id, $status)
    {
        $application = JobApplication::findOrFail($id);
        $application->update(['status' => $status]);
        
        session()->flash('message', translate_inc('status_updated_successfully'));
    }

    public function deleteApplication($id)
    {
        $application = JobApplication::findOrFail($id);
        
        // Delete CV file if exists
        if ($application->cv_path && Storage::exists($application->cv_path)) {
            Storage::delete($application->cv_path);
        }
        
        $application->delete();
        
        session()->flash('message', translate_inc('application_deleted_successfully'));
    }

    public function exportApplications()
    {
        // You can implement CSV/Excel export here
        session()->flash('message', translate_inc('export_feature_coming_soon'));
    }

    public function getStatusStats()
    {
        $applications = JobApplication::where('job_offer_id', $this->jobId);
        
        return [
            'total' => $applications->count(),
            'pending' => $applications->where('status', 'pending')->count(),
            'reviewing' => $applications->where('status', 'reviewing')->count(),
            'shortlisted' => $applications->where('status', 'shortlisted')->count(),
            'interview' => $applications->where('status', 'interview')->count(),
            'accepted' => $applications->where('status', 'accepted')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];
    }

    public function render()
    {
        $query = JobApplication::with(['user'])
            ->where('job_offer_id', $this->jobId)
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->whereHas('user', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('email', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('cover_letter', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter_status, fn($q) => $q->where('status', $this->filter_status))
            ->when($this->filter_date_from, fn($q) => $q->whereDate('created_at', '>=', $this->filter_date_from))
            ->when($this->filter_date_to, fn($q) => $q->whereDate('created_at', '<=', $this->filter_date_to))
            ->latest();

        return view('livewire.admin.admin-applications-jobs', [
            'applications' => $query->paginate(15),
            'statusStats' => $this->getStatusStats(),
        ])->layout('components.layouts.admin');
    }
}