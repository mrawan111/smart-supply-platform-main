<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\ContactUs as ContactUsModel;
use Illuminate\Support\Facades\RateLimiter;

class ContactUs extends Component
{
    public $full_name;
    public $email;
    public $mobile_number;
    public $subject = '';
    public $message;

    protected function rules()
    {
        return [
            'full_name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'mobile_number' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    protected function messages()
    {
        return [
            'full_name.required' => translate_inc('full_name_required'),
            'full_name.min' => translate_inc('full_name_min'),
            'email.required' => translate_inc('email_required'),
            'email.email' => translate_inc('email_invalid'),
            'mobile_number.max' => translate_inc('mobile_number_max'),
            'subject.required' => translate_inc('subject_required'),
            'message.required' => translate_inc('message_required'),
            'message.min' => translate_inc('message_min'),
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit()
    {
        // Rate limiting: 3 submissions per hour per IP
        $key = 'contact-form:' . request()->ip();
        
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            
            session()->flash('error', translate_inc('rate_limit_exceeded') . ' ' . ceil($seconds / 60) . ' ' . translate_inc('minutes'));
            return;
        }

        $this->validate();

        try {
            // Create contact submission
            ContactUsModel::create([
                'full_name' => $this->full_name,
                'email' => $this->email,
                'mobile_number' => $this->mobile_number,
                'subject' => $this->subject,
                'message' => $this->message,
                'ip_address' => request()->ip(),
                'browser_info' => request()->userAgent(),
                'is_read' => false,
                'status' => 'new',
            ]);

            // Increment rate limiter
            RateLimiter::hit($key, 3600); // 1 hour

            // Success message
            session()->flash('success', translate_inc('message_sent_successfully'));

            // Reset form
            $this->reset(['full_name', 'email', 'mobile_number', 'subject', 'message']);

            // Optional: Send notification email to admin
            // Mail::to(config('mail.admin_email'))->send(new ContactFormSubmitted($contactData));

        } catch (\Exception $e) {
            // dd($e->getMessage());
            session()->flash('error', translate_inc('message_send_failed'));
            \Log::error('Contact form error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.front.contact-us');
    }
}