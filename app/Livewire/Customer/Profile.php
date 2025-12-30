<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\InstitutionalWork;
use App\Models\EmployeeInstitutionalWork;

class Profile extends Component
{
    use WithFileUploads;

    public $user;
    public $name;
    public $number;
    public $email;
    public $phone;
    public $avatar;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;
    public $selectedInstitutionalWorks = [];
    public $institutionalWorks;
    
    public $showPasswordModal = false;
    public $showInstitutionalWorksModal = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'number' => 'required|numeric|unique:users,number,' . $this->user->id,
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:2048',
        ];
    }

    protected function passwordRules()
    {
        return [
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ];
    }

    public function mount()
    {
        $this->user = Auth::user();
        // dd(auth()->user()->institutionalWorks);

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->number = $this->user->number;
        $this->phone = $this->user->phone;
        
        $this->loadInstitutionalWorks();
        $this->loadSelectedWorks();
    }

    public function loadInstitutionalWorks()
    {
        $this->institutionalWorks = get_take_InstitutionalWork();
    }

    public function loadSelectedWorks()
    {
        $this->selectedInstitutionalWorks = EmployeeInstitutionalWork::where('user_id', $this->user->id)
            ->pluck('institutional_work_id')
            ->toArray();
    }

    public function updateProfile()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'number' => $this->number,
            'phone' => $this->phone,
        ];

        if ($this->avatar) {
            $avatarPath = $this->avatar->store('avatars', 'public');
            $data['avatar'] = $avatarPath;
        }

        $this->user->update($data);

        session()->flash('message', translate_inc('profile_updated_successfully'));
        
        $this->user = $this->user->fresh();
    }

    public function openPasswordModal()
    {
        $this->showPasswordModal = true;
        $this->resetPasswordFields();
    }

    public function closePasswordModal()
    {
        $this->showPasswordModal = false;
        $this->resetPasswordFields();
    }

    public function updatePassword()
    {
        $this->validate($this->passwordRules());

        if (!Hash::check($this->current_password, $this->user->password)) {
            $this->addError('current_password', translate_inc('current_password_incorrect'));
            return;
        }

        $this->user->update([
            'password' => Hash::make($this->new_password)
        ]);

        session()->flash('message', translate_inc('password_updated_successfully'));
        $this->closePasswordModal();
    }

    public function openInstitutionalWorksModal()
    {
        $this->showInstitutionalWorksModal = true;
        $this->loadSelectedWorks();
    }

    public function closeInstitutionalWorksModal()
    {
        $this->showInstitutionalWorksModal = false;
    }

    public function updateInstitutionalWorks()
    {
        // Delete existing relationships
        EmployeeInstitutionalWork::where('user_id', $this->user->id)->delete();

        // Create new relationships
        if (!empty($this->selectedInstitutionalWorks)) {
            foreach ($this->selectedInstitutionalWorks as $workId) {
                EmployeeInstitutionalWork::create([
                    'user_id' => $this->user->id,
                    'institutional_work_id' => $workId,
                ]);
            }
        }

        session()->flash('message', translate_inc('institutional_works_updated_successfully'));
        $this->closeInstitutionalWorksModal();
        
        // Reload user to refresh relationships
        $this->user = $this->user->fresh();
    }

    private function resetPasswordFields()
    {
        $this->current_password = '';
        $this->new_password = '';
        $this->new_password_confirmation = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.customer.profile')
                ->layout('components.layouts.customer');
    }
}