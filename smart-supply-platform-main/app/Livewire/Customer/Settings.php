<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\InstitutionalWork;
use App\Models\EmployeeInstitutionalWork;

class Settings extends Component
{
    public $user;
    public $currentTab = 'institutional_works';
    
    // Institutional Works
    public $selectedInstitutionalWorks = [];
    public $institutionalWorks;
    
    // Notification Settings
    public $email_notifications = true;
    public $sms_notifications = false;
    public $marketing_emails = false;
    
    // Privacy Settings
    public $profile_visibility = 'public';
    public $show_email = true;
    public $show_phone = false;
    
    // Language & Locale
    public $language = 'ar';
    public $timezone = 'Asia/Riyadh';

    public function mount()
    {
        $this->user = Auth::user();
        $this->loadInstitutionalWorks();
        $this->loadSelectedWorks();
        $this->loadUserSettings();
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

    public function loadUserSettings()
    {
        $settings = $this->user->settings ?? [];
        
        $this->email_notifications = $settings['email_notifications'] ?? true;
        $this->sms_notifications = $settings['sms_notifications'] ?? false;
        $this->marketing_emails = $settings['marketing_emails'] ?? false;
        
        $this->profile_visibility = $settings['profile_visibility'] ?? 'public';
        $this->show_email = $settings['show_email'] ?? true;
        $this->show_phone = $settings['show_phone'] ?? false;
        
        $this->language = $settings['language'] ?? 'ar';
        $this->timezone = $settings['timezone'] ?? 'Asia/Riyadh';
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
        $this->user = $this->user->fresh();
    }

    public function updateNotificationSettings()
    {
        $settings = $this->user->settings ?? [];
        
        $settings['email_notifications'] = $this->email_notifications;
        $settings['sms_notifications'] = $this->sms_notifications;
        $settings['marketing_emails'] = $this->marketing_emails;
        
        $this->user->update(['settings' => $settings]);
        
        session()->flash('message', translate_inc('notification_settings_updated'));
    }

    public function updatePrivacySettings()
    {
        $settings = $this->user->settings ?? [];
        
        $settings['profile_visibility'] = $this->profile_visibility;
        $settings['show_email'] = $this->show_email;
        $settings['show_phone'] = $this->show_phone;
        
        $this->user->update(['settings' => $settings]);
        
        session()->flash('message', translate_inc('privacy_settings_updated'));
    }

    public function updateLanguageSettings()
    {
        $settings = $this->user->settings ?? [];
        
        $settings['language'] = $this->language;
        $settings['timezone'] = $this->timezone;
        
        $this->user->update(['settings' => $settings]);
        
        session()->flash('message', translate_inc('language_settings_updated'));
    }

    public function deleteAccount()
    {
        // Add additional security check here
        $this->user->delete();
        Auth::logout();
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.customer.settings')
                ->layout('components.layouts.customer');
    }
}