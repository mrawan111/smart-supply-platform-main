<?php

namespace App\Livewire\Front;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Models\JobOffer as JobOfferModel;
use App\Models\JobApplication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShowJobOffer extends Component
{
    use WithFileUploads;

    // Job Offer Properties
    public $id;
    public $job_offer;
    public $job_category;
    public $organization;
    public $branch;

    // Modal State
    public $showModal = false;

    // Application Form Fields - Basic Info
    #[Validate('required|string|max:255', message: 'الاسم الكامل مطلوب')]
    public $full_name = '';

    #[Validate('required|email|max:255', message: 'البريد الإلكتروني مطلوب وصالح')]
    public $email = '';

    #[Validate('required|string|max:20', message: 'رقم الهاتف مطلوب')]
    public $phone = '';

    #[Validate('nullable|string|max:50')]
    public $national_id = '';

    #[Validate('nullable|date|before:today', message: 'تاريخ الميلاد يجب أن يكون قبل اليوم')]
    public $date_of_birth = '';

    #[Validate('nullable|in:male,female')]
    public $gender = '';

    #[Validate('nullable|string|max:100')]
    public $city = '';

    #[Validate('nullable|string')]
    public $address = '';

    // Professional Info
    #[Validate('nullable|integer|min:0|max:50', message: 'سنوات الخبرة يجب أن تكون بين 0 و 50')]
    public $years_of_experience = null;

    #[Validate('nullable|string|max:255')]
    public $current_job_title = '';

    #[Validate('nullable|string|max:255')]
    public $current_company = '';

    #[Validate('nullable|numeric|min:0', message: 'الراتب المتوقع يجب أن يكون رقماً موجباً')]
    public $expected_salary = null;

    #[Validate('nullable|string|max:100')]
    public $education_level = '';

    #[Validate('nullable|string|max:255')]
    public $major = '';

    #[Validate('nullable|string|max:2000')]
    public $cover_letter = '';

    // File Uploads
    #[Validate('required|file|mimes:pdf,doc,docx|max:5120', message: 'السيرة الذاتية مطلوبة (PDF, DOC, DOCX - بحد أقصى 5MB)')]
    public $cv;

    #[Validate('nullable|array|max:3')]
    public $attachments = [];

    // Availability
    #[Validate('nullable|date')]
    public $available_from = '';

    #[Validate('nullable|in:immediate,1_week,2_weeks,1_month,2_months,3_months')]
    public $notice_period = '';

    // Additional Fields
    public $skills = [];
    public $languages = [];
    
    #[Validate('boolean')]
    public $has_driving_license = false;

    #[Validate('boolean')]
    public $has_own_car = false;

    #[Validate('boolean')]
    public $willing_to_relocate = false;

    // Computed Properties
    public function getHasAppliedProperty()
    {
        if (!auth()->check()) {
            return false;
        }

        return JobApplication::where('job_offer_id', $this->job_offer->id)
            ->where('user_id', auth()->id())
            ->exists();
    }

    public function getIsApplicationOpenProperty()
    {
        return $this->job_offer->is_active && 
               (!$this->job_offer->deadline || 
                \Carbon\Carbon::parse($this->job_offer->deadline)->isFuture());
    }

    public function getDaysLeftProperty()
    {
        if (!$this->job_offer->deadline) {
            return null;
        }

        $deadline = \Carbon\Carbon::parse($this->job_offer->deadline);
        $daysLeft = $deadline->diffInDays(now());
        
        return $deadline->isFuture() ? $daysLeft : 0;
    }

    public function mount($id)
    {
        $this->id = $id;
        $this->loadJobOffer();
        $this->prefillUserData();
    }

    protected function loadJobOffer()
    {
        $this->job_offer = JobOfferModel::with(['jobCategory', 'organization', 'branch'])
            ->where('is_active', 1)
            ->findOrFail($this->id);

        $this->job_category = $this->job_offer->jobCategory;
        $this->organization = $this->job_offer->organization;
        $this->branch = $this->job_offer->branch;
    }

    protected function prefillUserData()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $this->full_name = $user->name ?? '';
            $this->email = $user->email ?? '';
            $this->phone = $user->phone ?? '';
        }
    }

    public function openModal()
    {
        if (!auth()->check()) {
            notify()->error(translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        if ($this->hasApplied) {
            notify()->info(translate_inc('already_applied_message'));
            return;
        }

        if (!$this->isApplicationOpen) {
            notify()->error(translate_inc('application_closed'));
            return;
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    public function submitApplication()
    {
        // dd('0');
    try {
        // Validate all fields
        $this->validate();


        } catch (\Exception $e) {
            // dd( $e->getMessage());
            DB::rollBack();
            Log::error('Job Application Error: ' . $e->getMessage(), [
             
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            notify()->error(translate_inc('application_submission_failed'));
        }
 

        // Double-check eligibility
        if ($this->hasApplied) {
            notify()->error(translate_inc('already_applied_message'));
            return;
        }
      

        if (!$this->isApplicationOpen) {
            notify()->error(translate_inc('application_closed'));
            return;
        }

      
        DB::beginTransaction();
        
        try {
            // Upload files
            $cvPath = $this->cv->store('applications/cvs', 'public');
            $attachmentsPaths = $this->uploadAttachments();

            // Create application
            $application = JobApplication::create([
                'job_offer_id' => $this->job_offer->id,
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
                'full_name' => $this->full_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'national_id' => $this->national_id,
                'date_of_birth' => $this->date_of_birth,
                'gender' => $this->gender,
                'city' => $this->city,
                'address' => $this->address,
                'years_of_experience' => $this->years_of_experience,
                'current_job_title' => $this->current_job_title,
                'current_company' => $this->current_company,
                'expected_salary' => $this->expected_salary,
                'education_level' => $this->education_level,
                'major' => $this->major,
                'cover_letter' => $this->cover_letter,
                'cv_path' => $cvPath,
                'attachments' => !empty($attachmentsPaths) ? json_encode($attachmentsPaths) : null,
                // 'available_from' => $this->available_from??null,
                // 'notice_period' => $this->notice_period??null,
                'skills' => !empty($this->skills) ? json_encode(array_filter($this->skills)) : null,
                'languages' => !empty($this->languages) ? json_encode(array_filter($this->languages, fn($lang) => !empty($lang['language']))) : null,
                'has_driving_license' => $this->has_driving_license,
                'has_own_car' => $this->has_own_car,
                'willing_to_relocate' => $this->willing_to_relocate,
                'status' => 'pending',
            ]);

            DB::commit();

            // Reset and close
            $this->resetForm();
            $this->showModal = false;

            // Notifications
            notify()->success(translate_inc('application_submitted_successfully'));
            $this->dispatch('application-submitted');

            // Optional: Send notification email to organization
            // $this->sendApplicationNotification($application);

        } catch (\Exception $e) {
                      dd( $e->getMessage());

            DB::rollBack();
            Log::error('Job Application Error: ' . $e->getMessage(), [
                'job_offer_id' => $this->job_offer->id,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            notify()->error(translate_inc('application_submission_failed'));
        }
    }

    protected function uploadAttachments()
    {
        $paths = [];
        
        if (!empty($this->attachments)) {
            foreach ($this->attachments as $attachment) {
                if ($attachment) {
                    $paths[] = $attachment->store('applications/attachments', 'public');
                }
            }
        }
        
        return $paths;
    }

    public function resetForm()
    {
        $this->reset([
            'national_id',
            'date_of_birth',
            'gender',
            'city',
            'address',
            'years_of_experience',
            'current_job_title',
            'current_company',
            'expected_salary',
            'education_level',
            'major',
            'cover_letter',
            'cv',
            'attachments',
            'available_from',
            'notice_period',
            'skills',
            'languages',
            'has_driving_license',
            'has_own_car',
            'willing_to_relocate',
        ]);
        
        $this->resetValidation();
    }

    // Skills Management
    public function addSkill()
    {
        $this->skills[] = '';
    }

    public function removeSkill($index)
    {
        unset($this->skills[$index]);
        $this->skills = array_values($this->skills);
    }

    // Languages Management
    public function addLanguage()
    {
        $this->languages[] = ['language' => '', 'level' => 'basic'];
    }

    public function removeLanguage($index)
    {
        unset($this->languages[$index]);
        $this->languages = array_values($this->languages);
    }

    public function render()
    {
        return view('livewire.front.show-job-offer', [
            'hasApplied' => $this->hasApplied,
            'isApplicationOpen' => $this->isApplicationOpen,
            'daysLeft' => $this->daysLeft,
        ]);
    }
}