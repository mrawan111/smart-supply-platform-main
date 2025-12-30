<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('full_settings', function (Blueprint $table) {
                    $table->id(); // Unique ID

                    /*
                    |--------------------------------------------------------------------------
                    | Branding & Logos
                    |--------------------------------------------------------------------------
                    */
                    $table->string('favicon')->nullable(); 
                    $table->string('logo')->nullable(); 
                    $table->string('home_logo')->nullable(); 
                    $table->string('dark_logo')->nullable(); // Logo for dark mode
                    $table->string('mobile_logo')->nullable(); // Mobile version logo

                    /*
                    |--------------------------------------------------------------------------
                    | Contact Information
                    |--------------------------------------------------------------------------
                    */
                    $table->string('contact_email')->nullable(); 
                    $table->string('support_email')->nullable(); 
                    $table->string('sales_email')->nullable(); 
                    $table->string('phone_number')->nullable(); 
                    $table->string('second_phone_number')->nullable(); 
                    $table->string('whatsapp')->nullable(); 
                    $table->string('second_whatsapp')->nullable(); 
                    $table->string('address')->nullable(); // Headquarters address
                    $table->json('branch_addresses')->nullable(); // For multiple branches

                    /*
                    |--------------------------------------------------------------------------
                    | Banking & Payments
                    |--------------------------------------------------------------------------
                    */
                    $table->string('bank_name')->nullable(); 
                    $table->string('bank_account')->nullable(); 
                    $table->string('iban')->nullable(); 
                    $table->string('swift_code')->nullable(); 
                    $table->string('payment_email')->nullable(); 
                    $table->string('paypal_client_id')->nullable();
                    $table->string('paypal_secret')->nullable();
                    $table->string('stripe_public_key')->nullable();
                    $table->string('stripe_secret_key')->nullable();

                    /*
                    |--------------------------------------------------------------------------
                    | Social Media Links
                    |--------------------------------------------------------------------------
                    */
                    $table->text('facebook_url')->nullable();
                    $table->text('twitter_url')->nullable();
                    $table->text('instagram_url')->nullable();
                    $table->text('linkedin_url')->nullable();
                    $table->text('youtube_url')->nullable();
                    $table->text('tiktok_url')->nullable();
                    $table->text('snapchat_url')->nullable();
                    $table->text('whatsapp_url')->nullable();
                    $table->text('telegram_url')->nullable();
                    $table->text('pinterest_url')->nullable();
                    $table->text('reddit_url')->nullable();
                    $table->text('github_url')->nullable();
                    $table->text('behance_url')->nullable();
                    $table->text('dribbble_url')->nullable();

                    /*
                    |--------------------------------------------------------------------------
                    | SEO & Meta
                    |--------------------------------------------------------------------------
                    */
                    $table->json('site_name')->nullable(); // {"en":"Zencore","ar":"زينكور"}
                    $table->json('sub_site_name')->nullable(); // {"en":"Zencore","ar":"زينكور"}
                    $table->json('site_description')->nullable(); // {"en":"Zencore","ar":"زينكور"}
                    // site_description
                    $table->json('meta_title')->nullable(); 
                    $table->json('meta_description')->nullable(); 
                    $table->json('meta_keywords')->nullable(); 
                    $table->string('meta_image')->nullable(); // OG image
                    $table->string('google_site_verification')->nullable(); 
                    $table->string('bing_site_verification')->nullable(); 

                    /*
                    |--------------------------------------------------------------------------
                    | Analytics & Tracking
                    |--------------------------------------------------------------------------
                    */
                    $table->string('google_analytics_id')->nullable(); 
                    $table->string('facebook_pixel_id')->nullable(); 
                    $table->string('tiktok_pixel_id')->nullable(); 
                    $table->text('custom_header_scripts')->nullable(); // For meta/pixel/scripts
                    $table->text('custom_footer_scripts')->nullable();

                    /*
                    |--------------------------------------------------------------------------
                    | Business Information
                    |--------------------------------------------------------------------------
                    */
                    $table->json('business_hours')->nullable(); 
                    $table->integer('vat')->default(0); 
                    $table->integer('charge')->default(0); 
                    $table->bigInteger('revenue_account_id')->default(0); 
                    $table->bigInteger('tax_id')->default(0); 
                    $table->string('currency')->default('EGP'); 
                    $table->json('supported_currencies')->nullable(); 

                    /*
                    |--------------------------------------------------------------------------
                    | Localization
                    |--------------------------------------------------------------------------
                    */
                    $table->json('available_languages')->nullable(); // ["en","ar","fr"]
                    $table->string('default_language')->default('en'); 
                    $table->string('timezone')->default('Africa/Cairo'); 

                    /*
                    |--------------------------------------------------------------------------
                    | UI & Theme Settings
                    |--------------------------------------------------------------------------
                    */
                    $table->string('theme_color')->default('#0d6efd'); 
                    $table->string('secondary_color')->nullable(); 
                    $table->boolean('dark_mode_enabled')->default(false); 
                    $table->json('homepage_layout')->nullable(); // Flexible homepage structure

                    /*
                    |--------------------------------------------------------------------------
                    | Notifications
                    |--------------------------------------------------------------------------
                    */
                    $table->string('smtp_host')->nullable();
                    $table->string('smtp_port')->nullable();
                    $table->string('smtp_username')->nullable();
                    $table->string('smtp_password')->nullable();
                    $table->string('smtp_encryption')->nullable(); 
                    $table->string('from_email')->nullable();
                    $table->string('from_name')->nullable();

                    $table->string('sms_gateway')->nullable(); 
                    $table->string('sms_api_key')->nullable(); 
                    $table->string('sms_sender_id')->nullable(); 

                    /*
                    |--------------------------------------------------------------------------
                    | Other Settings
                    |--------------------------------------------------------------------------
                    */
                    $table->text('link')->nullable(); 
                    $table->boolean('maintenance_mode')->default(false); 
                    $table->text('maintenance_message')->nullable();
                    $table->boolean('enable_cookie_consent')->default(true); 
                    $table->json('custom_fields')->nullable(); // Flexible extra settings

                    /*
                    |--------------------------------------------------------------------------
                    | Record Management
                    |--------------------------------------------------------------------------
                    */
                    $table->softDeletes(); 
                    $table->timestamps(); 
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('full_settings');
    }
};
