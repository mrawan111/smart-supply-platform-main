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
         Schema::create('wallet_transactions', function (Blueprint $table) {
     $table->id();
        $table->enum('status', ['approved', 'pending', 'cancelled'])->default('pending');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->decimal('amount', 10, 2); // + for deposit, - for deduction
$table->enum('type', [
    'deposit',       // User adds money (manual or payment gateway)
    'withdrawal',    // User takes money out (cash out / bank transfer)
    'purchase',      // Buying a course/product
    'refund',        // Money refunded back to user
    'bonus',         // Promotional bonus or gift
    'penalty',       // Deduction for violation or fee
    'transfer_in',   // Received from another user
    'transfer_out',  // Sent to another user
    'adjustment',    // Admin manual adjustment
    'other',     
])->default('other');



   // Comprehensive list of supported payment types
            $table->enum('info', [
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


        $table->string('description')->nullable();




            // Relationship to user's payment method
            $table->foreignId('user_payment_method_id')
                ->nullable()
                ->constrained('user_payment_methods')
                ->nullOnDelete();


            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
