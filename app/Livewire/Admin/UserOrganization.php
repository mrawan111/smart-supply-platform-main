<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\UserOrganizationNumber;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;

class UserOrganization extends Component
{
    public $userOrganizations;
    public $organizations;
    public $selectedOrganizationFilter = '';
    public $selectedStatusFilter = '';
    public $searchTerm = '';
    
    // Add Modal
    public $showAddModal = false;
    public $selectedUserId;
    public $selectedOrganizationId;
    public $requestedNumber;
    
    // Edit Modal
    public $showEditModal = false;
    public $editingId;
    public $editingNumber;
    public $editingOrganizationId;
    
    // Approve/Reject Modal
    public $showStatusModal = false;
    public $statusId;
    public $newStatus;
    public $rejectionReason;

    protected $rules = [
        'selectedUserId' => 'required|exists:users,id',
        'selectedOrganizationId' => 'required|exists:organizations,id',
        'requestedNumber' => 'required|string|max:255',
    ];

    protected $messages = [
        'selectedUserId.required' => 'يرجى اختيار مستخدم',
        'selectedUserId.exists' => 'المستخدم المختار غير موجود',
        'selectedOrganizationId.required' => 'يرجى اختيار منظمة',
        'selectedOrganizationId.exists' => 'المنظمة المختارة غير موجودة',
        'requestedNumber.required' => 'يرجى إدخال رقم التكويد',
        'requestedNumber.max' => 'رقم التكويد يجب أن لا يتجاوز 255 حرف',
    ];

    public function mount()
    {
        $this->loadOrganizations();
        $this->loadData();
    }

    public function loadOrganizations()
    {
        $this->organizations = Organization::orderBy('name')->get();
    }

    public function loadData()
    {
        $query = UserOrganizationNumber::with(['organization', 'user']);

        // Filter by organization
        if ($this->selectedOrganizationFilter) {
            $query->where('organization_id', $this->selectedOrganizationFilter);
        }

        // Filter by status
        if ($this->selectedStatusFilter) {
            $query->where('status', $this->selectedStatusFilter);
        }

        // Search by user name, email, or number
        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('number', 'like', '%' . $this->searchTerm . '%')
                  ->orWhereHas('user', function($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->searchTerm . '%')
                                ->orWhere('email', 'like', '%' . $this->searchTerm . '%');
                  });
            });
        }

        $userOrgs = $query->latest()->get();

        $this->userOrganizations = $userOrgs->map(function ($userOrg) {
            return [
                'id' => $userOrg->id,
                'user_id' => $userOrg->user_id,
                'user_name' => $userOrg->user?->name,
                'user_email' => $userOrg->user?->email,
                'organization_id' => $userOrg->organization_id,
                'organization_name' => $userOrg->organization?->name,
                'number' => $userOrg->number,
                'status' => $userOrg->status,
                'reason_for_rejected' => $userOrg->reason_for_rejected,
                'created_at' => $userOrg->created_at->format('Y-m-d H:i'),
                'approved_at' => $userOrg->approved_at ? $userOrg->approved_at->format('Y-m-d H:i') : null,
                'rejected_at' => $userOrg->rejected_at ? $userOrg->rejected_at->format('Y-m-d H:i') : null,
                'pending_at' => $userOrg->pending_at ? $userOrg->pending_at->format('Y-m-d H:i') : null,
            ];
        })->toArray();
    }

    public function updatedSelectedOrganizationFilter()
    {
        $this->loadData();
    }

    public function updatedSelectedStatusFilter()
    {
        $this->loadData();
    }

    public function updatedSearchTerm()
    {
        $this->loadData();
    }

    public function resetFilters()
    {
        $this->selectedOrganizationFilter = '';
        $this->selectedStatusFilter = '';
        $this->searchTerm = '';
        $this->loadData();
    }

    // Add User Organization
    public function openAddModal()
    {
        $this->reset(['selectedUserId', 'selectedOrganizationId', 'requestedNumber']);
        $this->showAddModal = true;
    }

    public function closeAddModal()
    {
        $this->showAddModal = false;
        $this->resetValidation();
    }

    public function addUserOrganization()
    {
        $this->validate();

        // Check if user already exists in this organization
        $exists = UserOrganizationNumber::where('user_id', $this->selectedUserId)
            ->where('organization_id', $this->selectedOrganizationId)
            ->exists();

        if ($exists) {
            session()->flash('error', translate_inc('user_already_exists_in_organization'));
            return;
        }

        UserOrganizationNumber::create([
            'user_id' => $this->selectedUserId,
            'organization_id' => $this->selectedOrganizationId,
            'number' => $this->requestedNumber,
            'status' => 'pending',
            'pending_at' => now(),
        ]);

        $this->closeAddModal();
        $this->loadData();
        session()->flash('message', translate_inc('user_added_successfully'));
    }

    // Edit User Organization
    public function openEditModal($id)
    {
        $userOrg = UserOrganizationNumber::find($id);

        if (!$userOrg) {
            session()->flash('error', translate_inc('record_not_found'));
            return;
        }

        $this->editingId = $userOrg->id;
        $this->editingNumber = $userOrg->number;
        $this->editingOrganizationId = $userOrg->organization_id;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset(['editingId', 'editingNumber', 'editingOrganizationId']);
        $this->resetValidation();
    }

    public function updateUserOrganization()
    {
        $this->validate([
            'editingNumber' => 'required|string|max:255',
            'editingOrganizationId' => 'required|exists:organizations,id',
        ]);

        $userOrg = UserOrganizationNumber::find($this->editingId);

        if (!$userOrg) {
            session()->flash('error', translate_inc('record_not_found'));
            return;
        }

        // Check for duplicate if organization is changed
        if ($userOrg->organization_id != $this->editingOrganizationId) {
            $exists = UserOrganizationNumber::where('user_id', $userOrg->user_id)
                ->where('organization_id', $this->editingOrganizationId)
                ->where('id', '!=', $this->editingId)
                ->exists();

            if ($exists) {
                session()->flash('error', translate_inc('user_already_exists_in_organization'));
                return;
            }
        }

        $userOrg->update([
            'number' => $this->editingNumber,
            'organization_id' => $this->editingOrganizationId,
        ]);

        $this->closeEditModal();
        $this->loadData();
        session()->flash('message', translate_inc('number_updated_successfully'));
    }

    // Delete User Organization
    public function deleteUserOrganization($id)
    {
        $userOrg = UserOrganizationNumber::find($id);

        if (!$userOrg) {
            session()->flash('error', translate_inc('record_not_found'));
            return;
        }

        $userOrg->delete();
        $this->loadData();
        session()->flash('message', translate_inc('record_deleted_successfully'));
    }

    // Approve/Reject User Organization
    public function openStatusModal($id, $status)
    {
        $this->statusId = $id;
        $this->newStatus = $status;
        $this->rejectionReason = '';
        $this->showStatusModal = true;
    }

    public function closeStatusModal()
    {
        $this->showStatusModal = false;
        $this->reset(['statusId', 'newStatus', 'rejectionReason']);
    }

    public function updateStatus()
    {
        if ($this->newStatus === 'rejected' && empty($this->rejectionReason)) {
            session()->flash('error', translate_inc('rejection_reason_required'));
            return;
        }

        $userOrg = UserOrganizationNumber::find($this->statusId);

        if (!$userOrg) {
            session()->flash('error', translate_inc('record_not_found'));
            return;
        }

        $updateData = [
            'status' => $this->newStatus,
        ];

        if ($this->newStatus === 'approval') {
            $updateData['approved_at'] = now();
            $updateData['rejected_at'] = null;
            $updateData['reason_for_rejected'] = null;
        } elseif ($this->newStatus === 'rejected') {
            $updateData['rejected_at'] = now();
            $updateData['approved_at'] = null;
            $updateData['reason_for_rejected'] = $this->rejectionReason;
        } elseif ($this->newStatus === 'pending') {
            $updateData['pending_at'] = now();
            $updateData['approved_at'] = null;
            $updateData['rejected_at'] = null;
            $updateData['reason_for_rejected'] = null;
        }

        $userOrg->update($updateData);

        $this->closeStatusModal();
        $this->loadData();
        session()->flash('message', translate_inc('status_updated_successfully'));
    }

    // Get all users for dropdown
    public function getAllUsers()
    {
        return User::orderBy('name')->get();
    }

    // Get statistics
    public function getStatistics()
    {
        $total = UserOrganizationNumber::count();
        $pending = UserOrganizationNumber::where('status', 'pending')->count();
        $approved = UserOrganizationNumber::where('status', 'approval')->count();
        $rejected = UserOrganizationNumber::where('status', 'rejected')->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
        ];
    }

    public function render()
    {
        $allUsers = $this->getAllUsers();
        $statistics = $this->getStatistics();
        
        return view('livewire.admin.user-organization', [
            'allUsers' => $allUsers,
            'statistics' => $statistics,
        ])->layout('components.layouts.admin');
    }
}