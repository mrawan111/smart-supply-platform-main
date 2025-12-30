<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-6 sm:py-8 lg:py-12 px-3 sm:px-4 lg:px-8">
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="mb-6 sm:mb-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-green-600 to-emerald-600 rounded-xl sm:rounded-2xl shadow-lg flex items-center justify-center transform hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 tracking-tight">{{ translate_inc('payments') }}</h1>
                        <p class="text-sm sm:text-base text-gray-600 font-medium mt-1">{{ translate_inc('manage_payment_records') }}</p>
                    </div>
                </div>
                
                {{-- <button wire:click="exportPayments" class="px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg sm:rounded-xl font-bold hover:from-green-700 hover:to-emerald-700 shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>{{ translate_inc('export') }}</span>
                </button> --}}
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session()->has('success'))
            <div class="mb-6 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 p-4 flex items-start gap-3 shadow-lg animate-fade-in">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-green-500 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm sm:text-base text-green-800 font-bold">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 rounded-xl bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 p-4 flex items-start gap-3 shadow-lg animate-fade-in">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-500 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm sm:text-base text-red-800 font-bold">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
            {{-- Total Payments --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-green-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('total_payments') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-gray-900">{{ number_format($stats['total_payments']) }}</p>
            </div>

            {{-- Total Amount --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('total_amount') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-blue-600">${{ number_format($stats['total_amount'], 2) }}</p>
            </div>

            {{-- Today's Payments --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-amber-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-amber-500 to-yellow-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('today') }}</h3>
                <p class="text-lg sm:text-xl lg:text-2xl font-black text-amber-600">
                    {{ number_format($stats['today_payments']) }} / ${{ number_format($stats['today_amount'], 2) }}
                </p>
            </div>

            {{-- This Month --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('this_month') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-purple-600">${{ number_format($stats['this_month_amount'], 2) }}</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border-2 border-gray-200 p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                {{-- Search --}}
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="{{ translate_inc('search_payments') }}"
                        class="w-full pl-10 pr-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all duration-200 font-medium"
                    >
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                {{-- Payment Method Filter --}}
                <select 
                    wire:model.live="paymentMethodFilter" 
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all duration-200 font-bold cursor-pointer"
                >
                                      <option value="">{{ translate_inc('select_method') }}</option>

                        <option value="cash">{{ translate_inc('cash') }}</option>
                        <option value="bank_transfer">{{ translate_inc('bank_transfer') }}</option>
                        <option value="credit_card">{{ translate_inc('credit_card') }}</option>
                        <option value="debit_card">{{ translate_inc('debit_card') }}</option>
                        <option value="paypal">{{ translate_inc('paypal') }}</option>
                        <option value="apple_pay">{{ translate_inc('apple_pay') }}</option>
                        <option value="google_pay">{{ translate_inc('google_pay') }}</option>
                        <option value="vodafone_cash">{{ translate_inc('vodafone_cash') }}</option>
                        <option value="instapay">{{ translate_inc('instapay') }}</option>
                        <option value="western_union">{{ translate_inc('western_union') }}</option>
                        <option value="check">{{ translate_inc('check') }}</option>
                        <option value="wire_transfer">{{ translate_inc('wire_transfer') }}</option>
                        <option value="crypto">{{ translate_inc('crypto') }}</option>
                        <option value="other">{{ translate_inc('other') }}</option>
                </select>

                {{-- Invoice Filter --}}
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="invoiceFilter" 
                    placeholder="{{ translate_inc('filter_by_invoice') }}"
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all duration-200 font-medium"
                >

                {{-- Date From --}}
                <input 
                    type="date" 
                    wire:model.live="dateFrom" 
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all duration-200 font-medium"
                >

                {{-- Date To --}}
                <input 
                    type="date" 
                    wire:model.live="dateTo" 
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all duration-200 font-medium"
                >
            </div>
        </div>

        {{-- Payments Table --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl overflow-hidden border-2 border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                        <tr>
                            <th wire:click="sortByColumn('payment_number')" class="px-4 py-4 text-left text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider cursor-pointer hover:bg-gray-300 transition-colors whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    {{ translate_inc('payment_number') }}
                                    @if($sortBy === 'payment_number')
                                        <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-4 text-left text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">{{ translate_inc('invoice') }}</th>
                            <th class="px-4 py-4 text-left text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">{{ translate_inc('customer') }}</th>
                            <th wire:click="sortByColumn('amount')" class="px-4 py-4 text-right text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider cursor-pointer hover:bg-gray-300 transition-colors whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    {{ translate_inc('amount') }}
                                    @if($sortBy === 'amount')
                                        <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-4 text-center text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">{{ translate_inc('method') }}</th>
                            <th wire:click="sortByColumn('payment_date')" class="px-4 py-4 text-center text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider cursor-pointer hover:bg-gray-300 transition-colors whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    {{ translate_inc('date') }}
                                    @if($sortBy === 'payment_date')
                                        <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-4 text-center text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">{{ translate_inc('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-green-50 transition-colors duration-150">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-black text-green-600">#{{ $payment->payment_number }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-blue-600">#{{ $payment->invoice->invoice_number }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $payment->invoice->order->user->name ?? translate_inc('n_a') }}</div>
                                        <div class="text-xs text-gray-500">{{ $payment->invoice->order->user->email ?? '' }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right">
                                    <span class="text-sm font-black text-green-600">${{ number_format($payment->amount, 2) }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-center">
                                    <div class="flex flex-col gap-1 items-center">
                                         
                                        @if($payment->payment_method)
                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-800">
                                                {{ translate_inc($payment->payment_method) }}
                                            </span>
                                        @endif
                                        @if(!$payment->payment_method)
                                            <span class="text-xs text-gray-400">{{ translate_inc('n_a') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm font-medium text-gray-900">{{ $payment->payment_date ? $payment->payment_date->format('Y-m-d') : 'N/A' }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <button 
                                            wire:click="viewPayment({{ $payment->id }})"
                                            class="p-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-200 group"
                                            title="{{ translate_inc('view') }}"
                                        >
                                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>

                                        <button 
                                            wire:click="openEditModal({{ $payment->id }})"
                                            class="p-2 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition-colors duration-200 group"
                                            title="{{ translate_inc('edit') }}"
                                        >
                                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>

                                        <button 
                                            wire:click="deletePayment({{ $payment->id }})"
                                            wire:confirm="{{ translate_inc('are_you_sure_delete_payment') }}"
                                            class="p-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200 group"
                                            title="{{ translate_inc('delete') }}"
                                        >
                                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center gap-4">
                                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-lg font-bold text-gray-900 mb-1">{{ translate_inc('no_payments_found') }}</p>
                                            <p class="text-sm text-gray-500">{{ translate_inc('try_adjusting_filters') }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="bg-gray-50 px-4 py-4 border-t-2 border-gray-200">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
{{-- View Payment Modal --}}
@if($showPaymentModal && $selectedPayment)
    <div class="fixed inset-0 z-50 overflow-y-auto" x-data="{ show: @entangle('showPaymentModal') }">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            {{-- Background overlay --}}
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="closePaymentModal"></div>

            {{-- Modal panel --}}
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white">{{ translate_inc('payment_details') }}</h3>
                                <p class="text-green-100 text-sm font-medium">#{{ $selectedPayment->payment_number }}</p>
                            </div>
                        </div>
                        <button wire:click="closePaymentModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Content --}}
                <div class="px-6 py-6 space-y-6">
                    {{-- Payment Info Card --}}
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border-2 border-green-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm font-bold text-gray-600 mb-1">{{ translate_inc('amount') }}</p>
                                <p class="text-3xl font-black text-green-600">${{ number_format($selectedPayment->amount, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-600 mb-1">{{ translate_inc('payment_date') }}</p>
                                <p class="text-lg font-bold text-gray-900">{{ $selectedPayment->payment_date ? $selectedPayment->payment_date->format('F d, Y') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Invoice & Customer Info --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                            <h4 class="text-sm font-black text-gray-600 uppercase mb-3">{{ translate_inc('invoice_information') }}</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">{{ translate_inc('invoice_number') }}</p>
                                    <p class="text-base font-bold text-blue-600">#{{ $selectedPayment->invoice->invoice_number }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">{{ translate_inc('invoice_amount') }}</p>
                                    <p class="text-base font-bold text-gray-900">${{ number_format($selectedPayment->invoice->amount, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">{{ translate_inc('invoice_status') }}</p>
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold
                                        @if($selectedPayment->invoice->status === 'paid') bg-green-100 text-green-800
                                        @elseif($selectedPayment->invoice->status === 'partial') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ translate_inc($selectedPayment->invoice->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                            <h4 class="text-sm font-black text-gray-600 uppercase mb-3">{{ translate_inc('customer_information') }}</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">{{ translate_inc('customer_name') }}</p>
                                    <p class="text-base font-bold text-gray-900">{{ $selectedPayment->invoice->order->user->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">{{ translate_inc('email') }}</p>
                                    <p class="text-sm text-gray-700">{{ $selectedPayment->invoice->order->user->email ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">{{ translate_inc('product') }}</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $selectedPayment->invoice->order?->product?->product_name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Payment Method & Reference --}}
                    <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                        <h4 class="text-sm font-black text-gray-600 uppercase mb-3">{{ translate_inc('payment_method_details') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">{{ translate_inc('payment_method') }}</p>
                                <p class="text-base font-bold text-gray-900">
                                    {{ $selectedPayment->payment_method ? translate_inc($selectedPayment->payment_method) : 'N/A' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">{{ translate_inc('reference_number') }}</p>
                                <p class="text-base font-bold text-gray-900">{{ $selectedPayment->reference_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Notes --}}
                    @if($selectedPayment->notes)
                    <div class="bg-amber-50 rounded-xl p-5 border-2 border-amber-200">
                        <h4 class="text-sm font-black text-amber-800 uppercase mb-2">{{ translate_inc('notes') }}</h4>
                        <p class="text-sm text-gray-700">{{ $selectedPayment->notes }}</p>
                    </div>
                    @endif

                    {{-- Created By --}}
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between text-xs text-gray-600">
                            <span>{{ translate_inc('created_by') }}: <strong>{{ $selectedPayment->creator->name ?? 'System' }}</strong></span>
                            <span>{{ $selectedPayment->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Footer Actions --}}
                <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row gap-3 justify-between">
                    <button wire:click="openEditModal({{ $selectedPayment->id }})" class="px-6 py-3 bg-amber-600 text-white rounded-xl font-bold hover:bg-amber-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        {{ translate_inc('edit_payment') }}
                    </button>
                    <button wire:click="closePaymentModal" class="px-6 py-3 bg-gray-600 text-white rounded-xl font-bold hover:bg-gray-700 transition-colors">
                        {{ translate_inc('close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Edit Payment Modal --}}
@if($showEditModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            {{-- Background overlay --}}
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="closeEditModal"></div>

            {{-- Modal panel --}}
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-amber-600 to-orange-600 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white">{{ translate_inc('edit_payment') }}</h3>
                                <p class="text-amber-100 text-sm font-medium">{{ translate_inc('update_payment_information') }}</p>
                            </div>
                        </div>
                        <button wire:click="closeEditModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Form Content --}}
                <form wire:submit.prevent="updatePayment">
                    <div class="px-6 py-6 space-y-5">
                        {{-- Amount --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('amount') }} *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-lg">$</span>
                                <input type="number" step="0.01" wire:model="editPaymentAmount" 
                                    class="w-full pl-10 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all font-medium"
                                    placeholder="0.00" required>
                            </div>
                            @error('editPaymentAmount') <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                        </div>

                        {{-- Payment Date --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('payment_date') }} *</label>
                            <input type="date" wire:model="editPaymentDate" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all font-medium"
                                required>
                            @error('editPaymentDate') <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                        </div>

                        {{-- Payment Method --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('payment_method') }}</label>
                            <select wire:model="editPaymentMethod" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all font-medium cursor-pointer">
                                <option value="">{{ translate_inc('select_method') }}</option>
                                <option value="cash">{{ translate_inc('cash') }}</option>
                                <option value="bank_transfer">{{ translate_inc('bank_transfer') }}</option>
                                <option value="credit_card">{{ translate_inc('credit_card') }}</option>
                                <option value="debit_card">{{ translate_inc('debit_card') }}</option>
                                <option value="paypal">{{ translate_inc('paypal') }}</option>
                                <option value="apple_pay">{{ translate_inc('apple_pay') }}</option>
                                <option value="google_pay">{{ translate_inc('google_pay') }}</option>
                                <option value="vodafone_cash">{{ translate_inc('vodafone_cash') }}</option>
                                <option value="instapay">{{ translate_inc('instapay') }}</option>
                                <option value="western_union">{{ translate_inc('western_union') }}</option>
                                <option value="check">{{ translate_inc('check') }}</option>
                                <option value="wire_transfer">{{ translate_inc('wire_transfer') }}</option>
                                <option value="crypto">{{ translate_inc('crypto') }}</option>
                                <option value="other">{{ translate_inc('other') }}</option>
                            </select>
                            @error('editPaymentMethod') <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                        </div>

                        {{-- Reference Number --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('reference_number') }}</label>
                            <input type="text" wire:model="editReferenceNumber" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all font-medium"
                                placeholder="{{ translate_inc('enter_reference_number') }}">
                            @error('editReferenceNumber') <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('notes') }}</label>
                            <textarea wire:model="editPaymentNotes" rows="3"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all font-medium resize-none"
                                placeholder="{{ translate_inc('enter_payment_notes') }}"></textarea>
                            @error('editPaymentNotes') <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Footer Actions --}}
                    <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row gap-3 justify-end">
                        <button type="button" wire:click="closeEditModal" 
                            class="px-6 py-3 bg-gray-600 text-white rounded-xl font-bold hover:bg-gray-700 transition-colors">
                            {{ translate_inc('cancel') }}
                        </button>
                        <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-xl font-bold hover:from-amber-700 hover:to-orange-700 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ translate_inc('update_payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
</div>