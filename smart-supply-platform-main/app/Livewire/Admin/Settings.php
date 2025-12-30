<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\FullSettings as Setting;
use Illuminate\Support\Facades\Storage;

class Settings extends Component
{
    use WithFileUploads;

    public $activeTab = 'branding';
    
    // Branding & Logos
    public $favicon, $logo, $home_logo, $dark_logo, $mobile_logo;
    public $favicon_preview, $logo_preview, $home_logo_preview, $dark_logo_preview, $mobile_logo_preview;
    
    // Contact Information
    public $contact_email, $support_email, $sales_email;
    public $phone_number, $second_phone_number;
    public $whatsapp, $second_whatsapp;
    public $address;
    public $branch_addresses = [];
    
    // Banking & Payments
    public $bank_name, $bank_account, $iban, $swift_code, $payment_email;
    public $paypal_client_id, $paypal_secret;
    public $stripe_public_key, $stripe_secret_key;
    
    // Social Media Links
    public $facebook_url, $twitter_url, $instagram_url, $linkedin_url;
    public $youtube_url, $tiktok_url, $snapchat_url, $whatsapp_url;
    public $telegram_url, $pinterest_url, $reddit_url, $github_url;
    public $behance_url, $dribbble_url;
    
    // SEO & Meta
    public $site_name_ar, $site_name_en;
    public $sub_site_name_ar, $sub_site_name_en;
    public $site_description_ar, $site_description_en;
    public $meta_title_ar, $meta_title_en;
    public $meta_description_ar, $meta_description_en;
    public $meta_keywords_ar, $meta_keywords_en;
    public $meta_image, $meta_image_preview;
    public $google_site_verification, $bing_site_verification;
    
    // Analytics & Tracking
    public $google_analytics_id, $facebook_pixel_id, $tiktok_pixel_id;
    public $custom_header_scripts, $custom_footer_scripts;
    
    // Business Information
    public $business_hours = [];
    public $vat = 0, $charge = 0;
    public $revenue_account_id = 0, $tax_id = 0;
    public $currency = 'EGP';
    public $supported_currencies = [];
    
    // Localization
    public $available_languages = ['en', 'ar'];
    public $default_language = 'en';
    public $timezone = 'Africa/Cairo';
    
    // UI & Theme Settings
    public $theme_color = '#0d6efd';
    public $secondary_color;
    public $dark_mode_enabled = false;
    
    // Notifications
    public $smtp_host, $smtp_port, $smtp_username, $smtp_password;
    public $smtp_encryption, $from_email, $from_name;
    public $sms_gateway, $sms_api_key, $sms_sender_id;
    
    // Other Settings
    public $link;
    public $maintenance_mode = false;
    public $maintenance_message;
    public $enable_cookie_consent = true;
    
    public $setting;

    public function mount()
    {
        $this->setting = Setting::first();
        
        if ($this->setting) {
            $this->loadSettings();
        } else {
            $this->initializeDefaults();
        }
    }

    protected function loadSettings()
    {
        // Branding
        $this->favicon_preview = $this->setting->favicon;
        $this->logo_preview = $this->setting->logo;
        $this->home_logo_preview = $this->setting->home_logo;
        $this->dark_logo_preview = $this->setting->dark_logo;
        $this->mobile_logo_preview = $this->setting->mobile_logo;
        
        // Contact
        $this->contact_email = $this->setting->contact_email;
        $this->support_email = $this->setting->support_email;
        $this->sales_email = $this->setting->sales_email;
        $this->phone_number = $this->setting->phone_number;
        $this->second_phone_number = $this->setting->second_phone_number;
        $this->whatsapp = $this->setting->whatsapp;
        $this->second_whatsapp = $this->setting->second_whatsapp;
        $this->address = $this->setting->address;
        
        // Ensure branch_addresses is always an array
        $branchAddresses = $this->setting->branch_addresses;
        if (is_string($branchAddresses)) {
            $branchAddresses = json_decode($branchAddresses, true);
        }
        $this->branch_addresses = is_array($branchAddresses) ? $branchAddresses : [];
        
        // Banking
        $this->bank_name = $this->setting->bank_name;
        $this->bank_account = $this->setting->bank_account;
        $this->iban = $this->setting->iban;
        $this->swift_code = $this->setting->swift_code;
        $this->payment_email = $this->setting->payment_email;
        $this->paypal_client_id = $this->setting->paypal_client_id;
        $this->paypal_secret = $this->setting->paypal_secret;
        $this->stripe_public_key = $this->setting->stripe_public_key;
        $this->stripe_secret_key = $this->setting->stripe_secret_key;
        
        // Social Media
        $this->facebook_url = $this->setting->facebook_url;
        $this->twitter_url = $this->setting->twitter_url;
        $this->instagram_url = $this->setting->instagram_url;
        $this->linkedin_url = $this->setting->linkedin_url;
        $this->youtube_url = $this->setting->youtube_url;
        $this->tiktok_url = $this->setting->tiktok_url;
        $this->snapchat_url = $this->setting->snapchat_url;
        $this->whatsapp_url = $this->setting->whatsapp_url;
        $this->telegram_url = $this->setting->telegram_url;
        $this->pinterest_url = $this->setting->pinterest_url;
        $this->reddit_url = $this->setting->reddit_url;
        $this->github_url = $this->setting->github_url;
        $this->behance_url = $this->setting->behance_url;
        $this->dribbble_url = $this->setting->dribbble_url;
        
        // SEO - FIXED: Properly decode JSON for each field
        $site_names = json_decode($this->setting->site_name, true);
        $this->site_name_ar = $site_names['ar'] ?? '';
        $this->site_name_en = $site_names['en'] ?? '';
        
        // FIXED: Changed from site_name to sub_site_name
        $sub_site_names = json_decode($this->setting->sub_site_name, true);
        $this->sub_site_name_ar = $sub_site_names['ar'] ?? '';
        $this->sub_site_name_en = $sub_site_names['en'] ?? '';
 
        $site_description = json_decode($this->setting->site_description, true);
        $this->site_description_ar = $site_description['ar'] ?? '';
        $this->site_description_en = $site_description['en'] ?? '';
        
        $meta_title = json_decode($this->setting->meta_title, true);
        $this->meta_title_ar = $meta_title['ar'] ?? '';
        $this->meta_title_en = $meta_title['en'] ?? '';
        
        $meta_description = json_decode($this->setting->meta_description, true);
        $this->meta_description_ar = $meta_description['ar'] ?? '';
        $this->meta_description_en = $meta_description['en'] ?? '';
        
        $meta_keywords = json_decode($this->setting->meta_keywords, true);
        $this->meta_keywords_ar = $meta_keywords['ar'] ?? '';
        $this->meta_keywords_en = $meta_keywords['en'] ?? '';
        
        $this->meta_image_preview = $this->setting->meta_image;
        $this->google_site_verification = $this->setting->google_site_verification;
        $this->bing_site_verification = $this->setting->bing_site_verification;
        
        // Analytics
        $this->google_analytics_id = $this->setting->google_analytics_id;
        $this->facebook_pixel_id = $this->setting->facebook_pixel_id;
        $this->tiktok_pixel_id = $this->setting->tiktok_pixel_id;
        $this->custom_header_scripts = $this->setting->custom_header_scripts;
        $this->custom_footer_scripts = $this->setting->custom_footer_scripts;
        
        // Business
        $businessHours = $this->setting->business_hours;
        if (is_string($businessHours)) {
            $businessHours = json_decode($businessHours, true);
        }
        $this->business_hours = is_array($businessHours) ? $businessHours : [];
        
        $this->vat = $this->setting->vat;
        $this->charge = $this->setting->charge;
        $this->revenue_account_id = $this->setting->revenue_account_id;
        $this->tax_id = $this->setting->tax_id;
        $this->currency = $this->setting->currency;
        
        $supportedCurrencies = $this->setting->supported_currencies;
        if (is_string($supportedCurrencies)) {
            $supportedCurrencies = json_decode($supportedCurrencies, true);
        }
        $this->supported_currencies = is_array($supportedCurrencies) ? $supportedCurrencies : [];
        
        // Localization
        $availableLanguages = $this->setting->available_languages;
        if (is_string($availableLanguages)) {
            $availableLanguages = json_decode($availableLanguages, true);
        }
        $this->available_languages = is_array($availableLanguages) ? $availableLanguages : ['en', 'ar'];
        $this->default_language = $this->setting->default_language;
        $this->timezone = $this->setting->timezone;
        
        // Theme
        $this->theme_color = $this->setting->theme_color;
        $this->secondary_color = $this->setting->secondary_color;
        $this->dark_mode_enabled = $this->setting->dark_mode_enabled;
        
        // Notifications
        $this->smtp_host = $this->setting->smtp_host;
        $this->smtp_port = $this->setting->smtp_port;
        $this->smtp_username = $this->setting->smtp_username;
        $this->smtp_password = $this->setting->smtp_password;
        $this->smtp_encryption = $this->setting->smtp_encryption;
        $this->from_email = $this->setting->from_email;
        $this->from_name = $this->setting->from_name;
        $this->sms_gateway = $this->setting->sms_gateway;
        $this->sms_api_key = $this->setting->sms_api_key;
        $this->sms_sender_id = $this->setting->sms_sender_id;
        
        // Other
        $this->link = $this->setting->link;
        $this->maintenance_mode = $this->setting->maintenance_mode;
        $this->maintenance_message = $this->setting->maintenance_message;
        $this->enable_cookie_consent = $this->setting->enable_cookie_consent;
    }

    protected function initializeDefaults()
    {
        $this->vat = 0;
        $this->charge = 0;
        $this->revenue_account_id = 0;
        $this->tax_id = 0;
        $this->currency = 'EGP';
        $this->default_language = 'en';
        $this->timezone = 'Africa/Cairo';
        $this->theme_color = '#0d6efd';
        $this->dark_mode_enabled = false;
        $this->maintenance_mode = false;
        $this->enable_cookie_consent = true;
        $this->available_languages = ['en', 'ar'];
        $this->supported_currencies = [];
        $this->branch_addresses = [];
        $this->business_hours = [];
    }

    public function addBranchAddress()
    {
        $this->branch_addresses[] = ['name' => '', 'address' => ''];
    }

    public function removeBranchAddress($index)
    {
        unset($this->branch_addresses[$index]);
        $this->branch_addresses = array_values($this->branch_addresses);
    }

    public function save()
    {
        $this->validate([
            'site_name_en' => 'required|string|max:255',
            'site_name_ar' => 'required|string|max:255',
            'contact_email' => 'nullable|email',
            'support_email' => 'nullable|email',
            'sales_email' => 'nullable|email',
            'payment_email' => 'nullable|email',
            'from_email' => 'nullable|email',
        ]);

        $data = [
            // Contact
            'contact_email' => $this->contact_email,
            'support_email' => $this->support_email,
            'sales_email' => $this->sales_email,
            'phone_number' => $this->phone_number,
            'second_phone_number' => $this->second_phone_number,
            'whatsapp' => $this->whatsapp,
            'second_whatsapp' => $this->second_whatsapp,
            'address' => $this->address,
            // FIXED: JSON encode arrays
            'branch_addresses' => json_encode($this->branch_addresses),
            
            // Banking
            'bank_name' => $this->bank_name,
            'bank_account' => $this->bank_account,
            'iban' => $this->iban,
            'swift_code' => $this->swift_code,
            'payment_email' => $this->payment_email,
            'paypal_client_id' => $this->paypal_client_id,
            'paypal_secret' => $this->paypal_secret,
            'stripe_public_key' => $this->stripe_public_key,
            'stripe_secret_key' => $this->stripe_secret_key,
            
            // Social Media
            'facebook_url' => $this->facebook_url,
            'twitter_url' => $this->twitter_url,
            'instagram_url' => $this->instagram_url,
            'linkedin_url' => $this->linkedin_url,
            'youtube_url' => $this->youtube_url,
            'tiktok_url' => $this->tiktok_url,
            'snapchat_url' => $this->snapchat_url,
            'whatsapp_url' => $this->whatsapp_url,
            'telegram_url' => $this->telegram_url,
            'pinterest_url' => $this->pinterest_url,
            'reddit_url' => $this->reddit_url,
            'github_url' => $this->github_url,
            'behance_url' => $this->behance_url,
            'dribbble_url' => $this->dribbble_url,
            
            // SEO - FIXED: JSON encode the arrays
            'site_name' => json_encode(['ar' => $this->site_name_ar, 'en' => $this->site_name_en]),
            'sub_site_name' => json_encode(['ar' => $this->sub_site_name_ar, 'en' => $this->sub_site_name_en]),
            'site_description' => json_encode(['ar' => $this->site_description_ar, 'en' => $this->site_description_en]),
            'meta_title' => json_encode(['ar' => $this->meta_title_ar, 'en' => $this->meta_title_en]),
            'meta_description' => json_encode(['ar' => $this->meta_description_ar, 'en' => $this->meta_description_en]),
            'meta_keywords' => json_encode(['ar' => $this->meta_keywords_ar, 'en' => $this->meta_keywords_en]),
            'google_site_verification' => $this->google_site_verification,
            'bing_site_verification' => $this->bing_site_verification,
            
            // Analytics
            'google_analytics_id' => $this->google_analytics_id,
            'facebook_pixel_id' => $this->facebook_pixel_id,
            'tiktok_pixel_id' => $this->tiktok_pixel_id,
            'custom_header_scripts' => $this->custom_header_scripts,
            'custom_footer_scripts' => $this->custom_footer_scripts,
            
            // Business - FIXED: JSON encode arrays
            'business_hours' => json_encode($this->business_hours),
            'vat' => $this->vat,
            'charge' => $this->charge,
            'revenue_account_id' => $this->revenue_account_id,
            'tax_id' => $this->tax_id,
            'currency' => $this->currency,
            'supported_currencies' => json_encode($this->supported_currencies),
            
            // Localization - FIXED: JSON encode arrays
            'available_languages' => json_encode($this->available_languages),
            'default_language' => $this->default_language,
            'timezone' => $this->timezone,
            
            // Theme
            'theme_color' => $this->theme_color,
            'secondary_color' => $this->secondary_color,
            'dark_mode_enabled' => $this->dark_mode_enabled,
            
            // Notifications
            'smtp_host' => $this->smtp_host,
            'smtp_port' => $this->smtp_port,
            'smtp_username' => $this->smtp_username,
            'smtp_password' => $this->smtp_password,
            'smtp_encryption' => $this->smtp_encryption,
            'from_email' => $this->from_email,
            'from_name' => $this->from_name,
            'sms_gateway' => $this->sms_gateway,
            'sms_api_key' => $this->sms_api_key,
            'sms_sender_id' => $this->sms_sender_id,
            
            // Other
            'link' => $this->link,
            'maintenance_mode' => $this->maintenance_mode,
            'maintenance_message' => $this->maintenance_message,
            'enable_cookie_consent' => $this->enable_cookie_consent,
        ];

        // Handle file uploads
        if ($this->favicon && is_object($this->favicon)) {
            if ($this->setting && $this->setting->favicon) {
                Storage::disk('public')->delete($this->setting->favicon);
            }
            $data['favicon'] = $this->favicon->store('settings', 'public');
        }

        if ($this->logo && is_object($this->logo)) {
            if ($this->setting && $this->setting->logo) {
                Storage::disk('public')->delete($this->setting->logo);
            }
            $data['logo'] = $this->logo->store('settings', 'public');
        }

        if ($this->home_logo && is_object($this->home_logo)) {
            if ($this->setting && $this->setting->home_logo) {
                Storage::disk('public')->delete($this->setting->home_logo);
            }
            $data['home_logo'] = $this->home_logo->store('settings', 'public');
        }

        if ($this->dark_logo && is_object($this->dark_logo)) {
            if ($this->setting && $this->setting->dark_logo) {
                Storage::disk('public')->delete($this->setting->dark_logo);
            }
            $data['dark_logo'] = $this->dark_logo->store('settings', 'public');
        }

        if ($this->mobile_logo && is_object($this->mobile_logo)) {
            if ($this->setting && $this->setting->mobile_logo) {
                Storage::disk('public')->delete($this->setting->mobile_logo);
            }
            $data['mobile_logo'] = $this->mobile_logo->store('settings', 'public');
        }

        if ($this->meta_image && is_object($this->meta_image)) {
            if ($this->setting && $this->setting->meta_image) {
                Storage::disk('public')->delete($this->setting->meta_image);
            }
            $data['meta_image'] = $this->meta_image->store('settings', 'public');
        }

        // FIXED: Better error handling
        try {
            if ($this->setting) {
                $this->setting->update($data);
            } else {
                $this->setting = Setting::create($data);
            }

            session()->flash('success', translate_inc('settings_saved_successfully'));
            $this->loadSettings();
        } catch (\Exception $e) {
            session()->flash('error', 'Error saving settings: ' . $e->getMessage());
            \Log::error('Settings save error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.settings')->layout('components.layouts.admin');
    }
}