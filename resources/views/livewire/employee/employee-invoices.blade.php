<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-6 sm:py-8 lg:py-12 px-3 sm:px-4 lg:px-8">
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="mb-6 sm:mb-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl sm:rounded-2xl shadow-lg flex items-center justify-center transform hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 tracking-tight">{{ translate_inc('invoices') }}</h1>
                        <p class="text-sm sm:text-base text-gray-600 font-medium mt-1">{{ translate_inc('manage_invoices') }}</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <button wire:click="openCreateModal" class="px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg sm:rounded-xl font-bold hover:from-blue-700 hover:to-indigo-700 shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>{{ translate_inc('create_invoice') }}</span>
                    </button>
                    
                    {{-- <button wire:click="exportInvoices" class="px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg sm:rounded-xl font-bold hover:from-green-700 hover:to-emerald-700 shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>{{ translate_inc('export') }}</span>
                    </button> --}}
                </div>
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
        <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            {{-- Total Invoices --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('total_invoices') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-gray-900">{{ number_format($stats['total']) }}</p>
            </div>

            {{-- Unpaid --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-red-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('unpaid') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-red-600">{{ number_format($stats['unpaid']) }}</p>
            </div>

            {{-- Partial --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-amber-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-amber-500 to-yellow-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('partial') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-amber-600">{{ number_format($stats['partial']) }}</p>
            </div>

            {{-- Paid --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-green-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('paid') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-green-600">{{ number_format($stats['paid']) }}</p>
            </div>

            {{-- Overdue --}}
            <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-orange-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-600 mb-1">{{ translate_inc('overdue') }}</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-black text-orange-600">{{ number_format($stats['overdue']) }}</p>
            </div>
        </div>

        {{-- Amount Statistics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <div class="bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl sm:rounded-2xl p-6 shadow-xl">
                <div class="flex items-center gap-4 mb-2">
                    <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-blue-100">{{ translate_inc('total_amount') }}</p>
                        <p class="text-2xl sm:text-3xl font-black text-white">{{ number_format($stats['total_amount'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-600 to-emerald-600 rounded-xl sm:rounded-2xl p-6 shadow-xl">
                <div class="flex items-center gap-4 mb-2">
                    <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-green-100">{{ translate_inc('paid_amount') }}</p>
                        <p class="text-2xl sm:text-3xl font-black text-white">{{ number_format($stats['paid_amount'], 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border-2 border-gray-200 p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Search --}}
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="{{ translate_inc('search_invoices') }}"
                        class="w-full pl-10 pr-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 font-medium"
                    >
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                {{-- Status Filter --}}
                <select 
                    wire:model.live="statusFilter" 
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 font-bold cursor-pointer"
                >
                    <option value="all">{{ translate_inc('all_statuses') }}</option>
                    <option value="unpaid">{{ translate_inc('unpaid') }}</option>
                    <option value="partial">{{ translate_inc('partial') }}</option>
                    <option value="paid">{{ translate_inc('paid') }}</option>
                </select>

                {{-- Date From --}}
                <input 
                    type="date" 
                    wire:model.live="dateFrom" 
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 font-medium"
                >

                {{-- Date To --}}
                <input 
                    type="date" 
                    wire:model.live="dateTo" 
                    class="w-full px-4 py-2.5 sm:py-3 border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 font-medium"
                >
            </div>
        </div>

        {{-- Invoices Table --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl overflow-hidden border-2 border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                        <tr>
                            <th wire:click="sortByColumn('invoice_number')" class="px-4 py-4 text-left text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider cursor-pointer hover:bg-gray-300 transition-colors whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    {{ translate_inc('invoice_number') }}
                                    @if($sortBy === 'invoice_number')
                                        <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>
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
                            <th class="px-4 py-4 text-right text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">{{ translate_inc('paid_amount') }}</th>
                            <th wire:click="sortByColumn('status')" class="px-4 py-4 text-center text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider cursor-pointer hover:bg-gray-300 transition-colors whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    {{ translate_inc('status') }}
                                    @if($sortBy === 'status')
                                        <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                            <th wire:click="sortByColumn('created_at')" class="px-4 py-4 text-center text-xs sm:text-sm font-black text-gray-800 uppercase tracking-wider cursor-pointer hover:bg-gray-300 transition-colors whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    {{ translate_inc('date') }}
                                    @if($sortBy === 'created_at')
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
                        @forelse($invoices as $invoice)
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-black text-blue-600">#{{ $invoice->invoice_number }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <div>
                                        
                                        <div class="text-sm font-bold text-gray-900">{{ $invoice->order?->user?->name ?? translate_inc('n_a') }} </div>
                                        <div class="text-xs text-gray-500">{{ $invoice->order?->user?->email ?? '' }}</div>
                                        <div class="text-xs text-gray-500"> ({{ $invoice->order?->user?->number??'' }})</div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right">
                                    <span class="text-sm font-black text-gray-900">${{ number_format($invoice->amount, 2) }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right">
                                    <span class="text-sm font-bold text-green-600">${{ number_format($invoice->paid_amount, 2) }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-center">
                                    @php
                                        $statusColors = [
                                            'unpaid' => 'bg-red-100 text-red-800 border-red-300',
                                            'partial' => 'bg-amber-100 text-amber-800 border-amber-300',
                                            'paid' => 'bg-green-100 text-green-800 border-green-300',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black border-2 {{ $statusColors[$invoice->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ translate_inc($invoice->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-center">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-sm font-medium text-gray-900">{{ $invoice->created_at->format('Y-m-d') }}</span>
                                        @if($invoice->due_date && $invoice->status !== 'paid')
                                            <span class="text-xs {{ $invoice->due_date < now() ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                                                Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') }}</span>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-2">
                        <button 
                            wire:click="viewInvoice({{ $invoice->id }})"
                            class="p-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-200 group"
                            title="{{ translate_inc('view') }}"
                        >
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>

                        @if($invoice->status !== 'paid')
                            <button 
                                wire:click="openPaymentModal({{ $invoice->id }})"
                                class="p-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors duration-200 group"
                                title="{{ translate_inc('record_payment') }}"
                            >
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </button>
                        @endif

                        @if($invoice->paid_amount == 0)
                            <button 
                                wire:click="deleteInvoice({{ $invoice->id }})"
                                wire:confirm="{{ translate_inc('are_you_sure_delete_invoice') }}"
                                class="p-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200 group"
                                title="{{ translate_inc('delete') }}"
                            >
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center gap-4">
                                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-lg font-bold text-gray-900 mb-1">{{ translate_inc('no_invoices_found') }}</p>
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
                {{ $invoices->links() }}
            </div>
        </div>
    </div>

    {{-- Create Invoice Modal --}}
    @if($showCreateModal)
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 flex justify-between items-center rounded-t-2xl">
                    <h3 class="text-xl font-black text-white">{{ translate_inc('create_new_invoice') }}</h3>
                    <button wire:click="closeCreateModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Customer Selection --}}
                    {{-- <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('select_customer') }}</label>
                        <select wire:model.live="customerId" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-medium">
                            <option value="">{{ translate_inc('choose_customer') }}</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                            @endforeach
                        </select>
                        @error('customerId') <span class="text-red-600 text-sm font-medium">{{ $message }}</span> @enderror
                    </div> --}}

                    {{-- Order Selection --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('select_order') }}</label>
                        {{-- @if(!$customerId) disabled @endif --}}
                        <select wire:model.live="orderId" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-medium" >
                            <option value="">{{ translate_inc('choose_order') }}</option>
                            @foreach($all_orders as $order)
                                <option value="{{ $order->id }}">
                                    #{{ $order->order_number }} - {{ localize($order->product?->product_name) ?? 'N/A' }} ({{ $order->quantity }} × ${{ number_format($order->price, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('orderId') <span class="text-red-600 text-sm font-medium">{{ $message }}</span> @enderror
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('amount') }}</label>
                        <input type="number" step="0.01" wire:model="amount" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-medium" placeholder="0.00">
                        @error('amount') <span class="text-red-600 text-sm font-medium">{{ $message }}</span> @enderror
                    </div>

                    {{-- Due Date --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('due_date') }} ({{ translate_inc('optional') }})</label>
                        <input type="date" wire:model="dueDate" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-medium">
                        @error('dueDate') <span class="text-red-600 text-sm font-medium">{{ $message }}</span> @enderror
                    </div>

                    {{-- Details --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('details') }} ({{ translate_inc('optional') }})</label>
                        <textarea wire:model="details" rows="3" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-medium" placeholder="{{ translate_inc('add_invoice_notes') }}"></textarea>
                        @error('details') <span class="text-red-600 text-sm font-medium">{{ $message }}</span> @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3 pt-4">
                        <button wire:click="createInvoice" class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:from-blue-700 hover:to-indigo-700 shadow-lg transition-all">
                            {{ translate_inc('create_invoice') }}
                        </button>
                        <button wire:click="closeCreateModal" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- View Invoice Modal --}}
    <!-- Payment Modal - UPDATED -->
    @if($showPaymentModal && $selectedInvoice)
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4 flex justify-between items-center rounded-t-2xl">
                    <h3 class="text-xl font-black text-white">{{ translate_inc('record_payment') }}</h3>
                    <button wire:click="closePaymentModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Invoice Info -->
                    <div class="bg-gray-50 rounded-xl p-4 border-2 border-gray-200">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-bold text-gray-600">{{ translate_inc('invoice') }}</span>
                            <span class="text-sm font-black text-gray-900">#{{ $selectedInvoice->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-bold text-gray-600">{{ translate_inc('total_amount') }}</span>
                            <span class="text-sm font-black text-gray-900">${{ number_format($selectedInvoice->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-bold text-gray-600">{{ translate_inc('already_paid') }}</span>
                            <span class="text-sm font-black text-green-600">${{ number_format($selectedInvoice->paid_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t-2 border-gray-300">
                            <span class="text-sm font-black text-gray-700">{{ translate_inc('remaining') }}</span>
                            <span class="text-lg font-black text-red-600">${{ number_format($selectedInvoice->amount - $selectedInvoice->paid_amount, 2) }}</span>
                        </div>
                    </div>

                    <!-- Payment Amount -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('payment_amount') }} *</label>
                        <input 
                            type="number" 
                            step="0.01" 
                            wire:model="paymentAmount" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 text-lg font-bold" 
                            placeholder="0.00"
                        >
                        @error('paymentAmount') <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Date -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('payment_date') }} *</label>
                        <input 
                            type="date" 
                            wire:model="paymentDate" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 font-medium"
                        >
                        @error('paymentDate') <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>

                  

                    <!-- Payment Method (Manual) -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('payment_method') }} ({{ translate_inc('optional') }})</label>
                        <select 
                            wire:model="paymentMethod" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 font-medium"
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
                        @error('paymentMethod') <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Reference Number -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('reference_number') }} ({{ translate_inc('optional') }})</label>
                        <input 
                            type="text" 
                            wire:model="referenceNumber" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 font-medium" 
                            placeholder="{{ translate_inc('transaction_id_or_reference') }}"
                        >
                        @error('referenceNumber') <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Notes -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ translate_inc('notes') }} ({{ translate_inc('optional') }})</label>
                        <textarea 
                            wire:model="paymentNotes" 
                            rows="3" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 font-medium" 
                            placeholder="{{ translate_inc('add_payment_notes') }}"
                        ></textarea>
                        @error('paymentNotes') <span class="text-red-600 text-sm font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-4">
                        <button 
                            wire:click="recordPayment" 
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-bold hover:from-green-700 hover:to-emerald-700 shadow-lg transition-all"
                        >
                            {{ translate_inc('confirm_payment') }}
                        </button>
                        <button 
                            wire:click="closePaymentModal" 
                            class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors"
                        >
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- View Invoice Modal - UPDATED to show payments -->
    @if($showInvoiceModal && $selectedInvoice)
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 flex justify-between items-center rounded-t-2xl z-10">
                    <h3 class="text-xl font-black text-white">{{ translate_inc('invoice_details') }}</h3>
                    <button wire:click="closeInvoiceModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Invoice Header -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border-2 border-blue-200">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-sm font-bold text-gray-600 mb-1">{{ translate_inc('invoice_number') }}</p>
                                <p class="text-2xl font-black text-blue-600">#{{ $selectedInvoice->invoice_number }}</p>
                            </div>
                            <div class="text-right">
                                @php
                                    $statusColors = [
                                        'unpaid' => 'bg-red-100 text-red-800 border-red-300',
                                        'partial' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'paid' => 'bg-green-100 text-green-800 border-green-300',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-black border-2 {{ $statusColors[$selectedInvoice->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ translate_inc($selectedInvoice->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs font-bold text-gray-600">{{ translate_inc('date') }}</p>
                                <p class="text-sm font-bold text-gray-900">{{ $selectedInvoice->created_at->format('F d, Y') }}</p>
                            </div>
                            @if($selectedInvoice->due_date)
                                <div>
                                    <p class="text-xs font-bold text-gray-600">{{ translate_inc('due_date') }}</p>
                                    <p class="text-sm font-bold {{ $selectedInvoice->due_date < now() && $selectedInvoice->status !== 'paid' ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ \Carbon\Carbon::parse($selectedInvoice->due_date)->format('F d, Y') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Payment History - NEW -->
                    @if($selectedInvoice->payments && $selectedInvoice->payments->count() > 0)
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border-2 border-green-200">
                            <h4 class="text-sm font-black text-gray-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                {{ translate_inc('payment_history') }} ({{ $selectedInvoice->payments->count() }})
                            </h4>
                            <div class="space-y-3">
                                @foreach($selectedInvoice->payments as $payment)
                                    <div class="bg-white rounded-lg p-4 border border-green-200">
                                        <div class="flex justify-between items-start mb-2">
                                            <div class="flex-1">
                                                <p class="text-sm font-black text-gray-900">#{{ $payment->payment_number }}</p>
                                                <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') }}</p>
                                            </div>
                                            <p class="text-lg font-black text-green-600">${{ number_format($payment->amount, 2) }}</p>
                                        </div>
                                        @if($payment->payment_method)
                                            <div class="flex gap-2 flex-wrap mt-2">
                                              
                                                @if($payment->payment_method)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-800">
                                                        {{ translate_inc($payment->payment_method) }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                        @if($payment->reference_number)
                                            <p class="text-xs text-gray-600 mt-2">Ref: {{ $payment->reference_number }}</p>
                                        @endif
                                        @if($payment->notes)
                                            <p class="text-xs text-gray-600 mt-2 italic">{{ $payment->notes }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Customer Info, Order Details, Amount Summary remain the same... -->
                    
                    <!-- Actions -->
                    <div class="flex gap-3 pt-4">
                        @if($selectedInvoice->status !== 'paid')
                            <button wire:click="openPaymentModal({{ $selectedInvoice->id }})" class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-bold hover:from-green-700 hover:to-emerald-700 shadow-lg transition-all">
                                {{ translate_inc('record_payment') }}
                            </button>
                        @endif
                        <button wire:click="closeInvoiceModal" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">
                            {{ translate_inc('close') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>