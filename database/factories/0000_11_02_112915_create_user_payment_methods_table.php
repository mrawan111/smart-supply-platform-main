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
        Schema::create('user_payment_methods', function (Blueprint $table) {
            $table->id();
               // Each method belongs to a user
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Comprehensive list of supported payment types
            $table->enum('method_type', [
            'wallet',        // Default internal wallet
            'card',          // Credit/debit cards
            'bank',          // Bank accounts
            'e_wallet',      // Digital wallets (PayPal, Vodafone Cash, etc.)
            'paypal',        // PayPal account
            'stripe',        // Stripe saved card or account
            'apple_pay',     // Apple Pay
            'google_pay',    // Google Pay
            'stc_pay',       // Saudi e-wallet
            'mada',          // Local Saudi card network
            'western_union', // Cash transfer
            'moneygram',     // Cash transfer
            'crypto',        // Cryptocurrency wallet
            'cash',          // Direct cash (manual)
            'other'          // Anything not listed
            ])->default('wallet');

            // General information fields
            $table->string('provider_name')->nullable();   // e.g., Visa, PayPal, Vodafone
            $table->string('account_name')->nullable();    // Cardholder / Account holder name
            $table->string('account_number')->nullable();  // Card number / IBAN / Wallet ID
            $table->string('expiry_date')->nullable();     // For cards
            $table->string('swift_code')->nullable();      // For banks
            $table->string('iban')->nullable();            // For banks
            $table->string('currency')->nullable();        // e.g., USD, SAR, EGP
            $table->boolean('is_default')->default(false); // Default payment method
            $table->string('country')->nullable();         // For region-specific methods
            $table->text('extra_info')->nullable();        // JSON or descriptive text for flexibility

           $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_payment_methods');
    }
};
