<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('my_wallet') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_your_balance') }}</p>
            </div>
            <div class="text-6xl">💰</div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Balance Card -->
        <div class="bg-gradient-to-br from-purple-500 to-blue-600 rounded-3xl p-8 shadow-2xl text-white">
            <div class="flex items-center gap-3 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-2xl font-bold">{{ translate_inc('current_balance') }}</h2>
            </div>
            <p class="text-5xl font-bold mb-2">{{ number_format($balance, 2) }}</p>
            <p class="text-white/80">{{ translate_inc('currency') }}</p>
        </div>

        <!-- Deposit Button -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl border border-green-500/30 hover:border-green-500 transition cursor-pointer group" 
            wire:click="$set('showDepositModal', true)">
            <div class="flex flex-col items-center justify-center h-full text-center">
                <div class="bg-green-500/20 p-6 rounded-full mb-4 group-hover:scale-110 transition">
                    <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('deposit_money') }}</h3>
                <p class="text-gray-400">{{ translate_inc('add_funds_to_wallet') }}</p>
            </div>
        </div>

        <!-- Withdrawal Button -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl border border-red-500/30 hover:border-red-500 transition cursor-pointer group" 
            wire:click="$set('showWithdrawalModal', true)">
            <div class="flex flex-col items-center justify-center h-full text-center">
                <div class="bg-red-500/20 p-6 rounded-full mb-4 group-hover:scale-110 transition">
                    <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">{{ translate_inc('withdraw_money') }}</h3>
                <p class="text-gray-400">{{ translate_inc('cash_out_from_wallet') }}</p>
            </div>
        </div>
    </div>

    <!-- Payment Methods Section -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-white flex items-center gap-3">
                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                {{ translate_inc('payment_methods') }}
            </h2>
            <button wire:click="openPaymentMethodModal" 
                class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                {{ translate_inc('add_payment_method') }}
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($paymentMethods as $method)
                <div class="bg-slate-700/50 border {{ $method->is_default ? 'border-green-500' : 'border-slate-600' }} rounded-xl p-6 hover:border-purple-500/50 transition relative">
                    @if($method->is_default)
                        <div class="absolute top-3 right-3">
                            <span class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ translate_inc('default') }}</span>
                        </div>
                    @endif
                    
                    <div class="flex items-start gap-4 mb-4">
                        <div class="text-4xl">{{ $method->icon }}</div>
                        <div class="flex-1">
                            <h3 class="text-white font-semibold text-lg">{{ $method->display_name }}</h3>
                            <p class="text-gray-400 text-sm">{{ ucfirst(str_replace('_', ' ', $method->method_type)) }}</p>
                            @if($method->account_number)
                                <p class="text-gray-500 text-xs mt-1">{{ $method->masked_account_number }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex gap-2">
                        @if(!$method->is_default)
                            <button wire:click="setDefaultPaymentMethod({{ $method->id }})" 
                                class="flex-1 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 font-semibold py-2 px-3 rounded-lg transition text-sm">
                                {{ translate_inc('set_default') }}
                            </button>
                        @endif
                        <button wire:click="openPaymentMethodModal({{ $method->id }})" 
                            class="flex-1 bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 font-semibold py-2 px-3 rounded-lg transition text-sm">
                            {{ translate_inc('edit') }}
                        </button>
                        <button wire:click="deletePaymentMethod({{ $method->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete_payment_method') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 font-semibold py-2 px-3 rounded-lg transition text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    <p class="text-gray-400 text-lg">{{ translate_inc('no_payment_methods_yet') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Transaction History -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-white flex items-center gap-3">
                <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                {{ translate_inc('transaction_history') }}
            </h2>

            <select wire:model.live="selectedFilter" 
                class="bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="all">{{ translate_inc('all_transactions') }}</option>
                <option value="deposit">{{ translate_inc('deposits') }}</option>
                <option value="withdrawal">{{ translate_inc('withdrawals') }}</option>
                <option value="purchase">{{ translate_inc('purchases') }}</option>
                <option value="refund">{{ translate_inc('refunds') }}</option>
                <option value="bonus">{{ translate_inc('bonuses') }}</option>
            </select>
        </div>

        <div class="space-y-4">
            @forelse($transactions as $transaction)
                <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-6 hover:border-purple-500/50 transition cursor-pointer"
                    wire:click="showTransactionDetail({{ $transaction->id }})">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-full {{ $transaction->type_badge }}">
                                @if($transaction->is_positive)
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                @else
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-white font-semibold text-lg">{{ ucfirst($transaction->type) }}</h3>
                                <p class="text-gray-400 text-sm">{{ $transaction->description }}</p>
                                <p class="text-gray-500 text-xs mt-1">
                                    {{ $transaction->created_at->diffForHumans() }} • {{ $transaction->payment_info }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold {{ $transaction->is_positive ? 'text-green-400' : 'text-red-400' }}">
                                {{ $transaction->formatted_amount }}
                            </p>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $transaction->status_badge }} text-white mt-2">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-gray-400 text-lg">{{ translate_inc('no_transactions_yet') }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $transactions->links() }}
        </div>
    </div>

    <!-- Deposit Modal -->
    @if($showDepositModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-md w-full shadow-2xl border border-slate-700">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-white">{{ translate_inc('deposit_money') }}</h2>
                    <button wire:click="$set('showDepositModal', false)" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="deposit">
                    <div class="space-y-4">
                        <div>
                            <label class="text-white font-semibold mb-2 block">{{ translate_inc('amount') }}</label>
                            <input type="number" step="0.01" wire:model="amount" 
                                class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="0.00">
                            @error('amount') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-white font-semibold mb-2 block">{{ translate_inc('payment_method') }}</label>
                            <select wire:model="selectedPaymentMethodId" 
                                class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select_payment_method') }}</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->id }}">{{ $method->provider_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-white font-semibold mb-2 block">{{ translate_inc('description') }} ({{ translate_inc('optional') }})</label>
                            <textarea wire:model="description" rows="3"
                                class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('add_note') }}"></textarea>
                        </div>

                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('submit_deposit_request') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Withdrawal Modal -->
    @if($showWithdrawalModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-md w-full shadow-2xl border border-slate-700">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-white">{{ translate_inc('withdraw_money') }}</h2>
                    <button wire:click="$set('showWithdrawalModal', false)" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-blue-500/20 border border-blue-500 rounded-xl p-4 mb-4">
                    <p class="text-blue-200 text-sm">
                        {{ translate_inc('available_balance') }}: <span class="font-bold">{{ number_format($balance, 2) }}</span>
                    </p>

                    @if (session()->has('message'))
                    <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('message') }}
                    </div>
                    @endif

                    @if (session()->has('error'))
                    <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                    </div>
                    @endif
                </div>

                <form wire:submit.prevent="withdrawal">
                    <div class="space-y-4">
                        <div>
                            <label class="text-white font-semibold mb-2 block">{{ translate_inc('amount') }}</label>
                            <input type="number" step="0.01" wire:model="amount" 
                                class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="0.00">
                            @error('amount') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-white font-semibold mb-2 block">{{ translate_inc('payment_method') }}</label>
                            <select wire:model="selectedPaymentMethodId" 
                                class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select_payment_method') }}</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->id }}">{{ $method->display_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-white font-semibold mb-2 block">{{ translate_inc('description') }} ({{ translate_inc('optional') }})</label>
                            <textarea wire:model="description" rows="3"
                                class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="{{ translate_inc('add_note') }}"></textarea>
                        </div>

                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('submit_withdrawal_request') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Payment Method Modal -->
    @if($showPaymentMethodModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4 overflow-y-auto">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl border border-slate-700 my-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-white">
                        {{ $editingPaymentMethodId ? translate_inc('edit_payment_method') : translate_inc('add_payment_method') }}
                    </h2>
                    <button wire:click="$set('showPaymentMethodModal', false)" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="savePaymentMethod">
                        @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('error') }}
        </div>
    @endif
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('method_type') }}</label>
                                <select wire:model="paymentMethod.method_type" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <option value="wallet">{{ translate_inc('wallet') }}</option>
                                    <option value="card">{{ translate_inc('credit_debit_card') }}</option>
                                    <option value="bank">{{ translate_inc('bank_account') }}</option>
                                    <option value="e_wallet">{{ translate_inc('e_wallet') }}</option>
                                    <option value="paypal">{{ translate_inc('paypal') }}</option>
                                    <option value="stripe">{{ translate_inc('stripe') }}</option>
                                    <option value="apple_pay">{{ translate_inc('apple_pay') }}</option>
                                    <option value="google_pay">{{ translate_inc('google_pay') }}</option>
                                    <option value="stc_pay">{{ translate_inc('stc_pay') }}</option>
                                    <option value="mada">{{ translate_inc('mada') }}</option>
                                    <option value="western_union">{{ translate_inc('western_union') }}</option>
                                    <option value="moneygram">{{ translate_inc('moneygram') }}</option>
                                    <option value="crypto">{{ translate_inc('crypto') }}</option>
                                    <option value="cash">{{ translate_inc('cash') }}</option>
                                    <option value="other">{{ translate_inc('other') }}</option>
                                
                                </select>
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('provider_name') }}</label>
                                <input type="text" wire:model="paymentMethod.provider_name" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="Visa, Mastercard, etc.">
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('account_name') }}</label>
                                <input type="text" wire:model="paymentMethod.account_name" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="{{ translate_inc('account_holder_name') }}">
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('account_number') }}</label>
                                <input type="text" wire:model="paymentMethod.account_number" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="****1234">
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('expiry_date') }}</label>
                                <input type="text" wire:model="paymentMethod.expiry_date" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="MM/YY">
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('swift_code') }}</label>
                                <input type="text" wire:model="paymentMethod.swift_code" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="SWIFT/BIC">
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('iban') }}</label>
                                <input type="text" wire:model="paymentMethod.iban" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="SA0000000000000000000000">
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('currency') }}</label>
                                <select wire:model="paymentMethod.currency" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    {{-- <option value="SAR">SAR - Saudi Riyal</option>
                                    <option value="USD">USD - US Dollar</option>
                                    <option value="EUR">EUR - Euro</option>
                                    <option value="GBP">GBP - British Pound</option>
                                    <option value="AED">AED - UAE Dirham</option> --}}
                                    <option value="EGP">EGP - Egyptian Pound</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('country') }}</label>
                                <input type="text" wire:model="paymentMethod.country" 
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="{{ translate_inc('country_name') }}">
                            </div>

                            <div class="col-span-2">
                                <label class="text-white font-semibold mb-2 block">{{ translate_inc('extra_info') }}</label>
                                <textarea wire:model="paymentMethod.extra_info" rows="3"
                                    class="w-full bg-slate-700 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="{{ translate_inc('additional_notes') }}"></textarea>
                            </div>

                            <div class="col-span-2">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" wire:model="paymentMethod.is_default" 
                                        class="rounded border-slate-500 text-purple-500 focus:ring-purple-500 focus:ring-2">
                                    <span class="text-white font-semibold">{{ translate_inc('set_as_default_payment_method') }}</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $editingPaymentMethodId ? translate_inc('update_payment_method') : translate_inc('add_payment_method') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Transaction Detail Modal -->
    @if($showTransactionDetailModal && $selectedTransaction)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl border border-slate-700">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <div class="p-2 rounded-full {{ $selectedTransaction->type_badge }}">
                            @if($selectedTransaction->is_positive)
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            @else
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            @endif
                        </div>
                        {{ translate_inc('transaction_details') }}
                    </h2>
                    <button wire:click="closeTransactionDetail" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <!-- Amount Display -->
                    <div class="bg-gradient-to-r from-purple-500/20 to-blue-500/20 border border-purple-500/30 rounded-xl p-6 text-center">
                        <p class="text-gray-300 text-sm mb-2">{{ translate_inc('amount') }}</p>
                        <p class="text-5xl font-bold {{ $selectedTransaction->is_positive ? 'text-green-400' : 'text-red-400' }}">
                            {{ $selectedTransaction->formatted_amount }}
                        </p>
                        <p class="text-gray-400 text-sm mt-2">{{ $selectedTransaction->user->wallet ? 'SAR' : translate_inc('currency') }}</p>
                    </div>

                    <!-- Transaction Info Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-700/50 rounded-xl p-4">
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('transaction_id') }}</p>
                            <p class="text-white font-semibold">#{{ $selectedTransaction->id }}</p>
                        </div>

                        <div class="bg-slate-700/50 rounded-xl p-4">
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('type') }}</p>
                            <p class="text-white font-semibold">{{ ucfirst($selectedTransaction->type) }}</p>
                        </div>

                        <div class="bg-slate-700/50 rounded-xl p-4">
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('status') }}</p>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $selectedTransaction->status_badge }} text-white">
                                {{ ucfirst($selectedTransaction->status) }}
                            </span>
                        </div>

                        <div class="bg-slate-700/50 rounded-xl p-4">
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('date') }}</p>
                            <p class="text-white font-semibold">{{ $selectedTransaction->created_at->format('Y-m-d H:i') }}</p>
                        </div>

                        <div class="bg-slate-700/50 rounded-xl p-4 col-span-2">
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('payment_method') }}</p>
                            <p class="text-white font-semibold">{{ $selectedTransaction->payment_info }}</p>
                        </div>

                        @if($selectedTransaction->paymentMethod)
                            <div class="bg-slate-700/50 rounded-xl p-4 col-span-2">
                                <p class="text-gray-400 text-sm mb-2">{{ translate_inc('payment_method_details') }}</p>
                                <div class="space-y-2">
                                    @if($selectedTransaction->paymentMethod->provider_name)
                                        <p class="text-white text-sm">
                                            <span class="text-gray-400">{{ translate_inc('provider') }}:</span> 
                                            {{ $selectedTransaction->paymentMethod->provider_name }}
                                        </p>
                                    @endif
                                    @if($selectedTransaction->paymentMethod->account_name)
                                        <p class="text-white text-sm">
                                            <span class="text-gray-400">{{ translate_inc('account_name') }}:</span> 
                                            {{ $selectedTransaction->paymentMethod->account_name }}
                                        </p>
                                    @endif
                                    @if($selectedTransaction->paymentMethod->account_number)
                                        <p class="text-white text-sm">
                                            <span class="text-gray-400">{{ translate_inc('account_number') }}:</span> 
                                            {{ $selectedTransaction->paymentMethod->masked_account_number }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($selectedTransaction->description)
                            <div class="bg-slate-700/50 rounded-xl p-4 col-span-2">
                                <p class="text-gray-400 text-sm mb-1">{{ translate_inc('description') }}</p>
                                <p class="text-white">{{ $selectedTransaction->description }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Timeline -->
                    <div class="bg-slate-700/50 rounded-xl p-4">
                        <p class="text-gray-400 text-sm mb-3">{{ translate_inc('timeline') }}</p>
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-white font-semibold text-sm">{{ translate_inc('transaction_created') }}</p>
                                    <p class="text-gray-400 text-xs">{{ $selectedTransaction->created_at->format('Y-m-d H:i:s') }}</p>
                                </div>
                            </div>

                            @if($selectedTransaction->status === 'approved')
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-semibold text-sm">{{ translate_inc('transaction_approved') }}</p>
                                        <p class="text-gray-400 text-xs">{{ $selectedTransaction->updated_at->format('Y-m-d H:i:s') }}</p>
                                    </div>
                                </div>
                            @elseif($selectedTransaction->status === 'cancelled')
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-semibold text-sm">{{ translate_inc('transaction_cancelled') }}</p>
                                        <p class="text-gray-400 text-xs">{{ $selectedTransaction->updated_at->format('Y-m-d H:i:s') }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-yellow-500 flex items-center justify-center flex-shrink-0 animate-pulse">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-semibold text-sm">{{ translate_inc('awaiting_approval') }}</p>
                                        <p class="text-gray-400 text-xs">{{ translate_inc('admin_will_review_soon') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <button wire:click="closeTransactionDetail" 
                        class="w-full bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                        {{ translate_inc('close') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>