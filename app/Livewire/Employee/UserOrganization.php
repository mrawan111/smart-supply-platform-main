<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use App\Models\UserOrganizationNumber;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserOrganization extends Component
{
    public $userOrganizations;
    public $organizationId;
    public $organizationInfo;
    
    // Add Modal
    public $showAddModal = false;
    public $selectedUserId;
    public $requestedNumber;
    
    // Edit Modal
    public $showEditModal = false;
    public $editingId;
    public $editingNumber;
    
    // Approve/Reject Modal
    public $showStatusModal = false;
    public $statusId;
    public $newStatus;
    public $rejectionReason;

    protected $rules = [
        'selectedUserId' => 'required|exists:users,id',
        'requestedNumber' => 'required|string|max:255',
    ];

    protected $messages = [
        'selectedUserId.required' => 'يرجى اختيار مستخدم',
        'selectedUserId.exists' => 'المستخدم المختار غير موجود',
        'requestedNumber.required' => 'يرجى إدخال رقم التكويد',
        'requestedNumber.max' => 'رقم التكويد يجب أن لا يتجاوز 255 حرف',
    ];

    public function mount()
    {
        $this->organizationId = get_user_organization()->organization_id;
        $this->organizationInfo = get_user_organization()->organization;
        $this->loadData();
    }

    public function loadData()
    {
        $userOrgs = UserOrganizationNumber::with(['organization', 'user'])
            ->where('organization_id', $this->organizationId)
            ->latest()
            ->get();

        $this->userOrganizations = $userOrgs->map(function ($userOrg) {
            return [
                'id' => $userOrg->id,
                'user_id' => $userOrg->user_id,
                'user_name' => $userOrg->user?->name,
                'user_email' => $userOrg->user?->email,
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

    // Add User Organization
    public function openAddModal()
    {
        $this->reset(['selectedUserId', 'requestedNumber']);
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
            ->where('organization_id', $this->organizationId)
            ->exists();

        if ($exists) {
            session()->flash('error', translate_inc('user_already_exists_in_organization'));
            return;
        }

        UserOrganizationNumber::create([
            'user_id' => $this->selectedUserId,
            'organization_id' => $this->organizationId,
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
        $userOrg = UserOrganizationNumber::where('id', $id)
            ->where('organization_id', $this->organizationId)
            ->first();

        if (!$userOrg) {
            session()->flash('error', translate_inc('record_not_found'));
            return;
        }

        $this->editingId = $userOrg->id;
        $this->editingNumber = $userOrg->number;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset(['editingId', 'editingNumber']);
        $this->resetValidation();
    }

    public function updateUserOrganization()
    {
        $this->validate([
            'editingNumber' => 'required|string|max:255',
        ]);

        $userOrg = UserOrganizationNumber::where('id', $this->editingId)
            ->where('organization_id', $this->organizationId)
            ->first();

        if (!$userOrg) {
            session()->flash('error', translate_inc('record_not_found'));
            return;
        }

        $userOrg->update([
            'number' => $this->editingNumber,
        ]);

        $this->closeEditModal();
        $this->loadData();
        session()->flash('message', translate_inc('number_updated_successfully'));
    }

    // Delete User Organization
    public function deleteUserOrganization($id)
    {
        $userOrg = UserOrganizationNumber::where('id', $id)
            ->where('organization_id', $this->organizationId)
            ->first();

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

        $userOrg = UserOrganizationNumber::where('id', $this->statusId)
            ->where('organization_id', $this->organizationId)
            ->first();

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

    // Get available users (not already in organization)
    public function getAvailableUsers()
    {
        $existingUserIds = UserOrganizationNumber::where('organization_id', $this->organizationId)
            ->pluck('user_id')
            ->toArray();

        return User::whereNotIn('id', $existingUserIds)
            ->where('id', '!=', Auth::id()) // Exclude current user if needed
            ->get();
    }

    public function render()
    {
        $availableUsers = $this->getAvailableUsers();
        
        return view('livewire.employee.user-organization', [
            'availableUsers' => $availableUsers
        ])->layout('components.layouts.employee');
    }
    }