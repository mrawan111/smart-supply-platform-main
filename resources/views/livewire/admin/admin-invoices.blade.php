<div class="p-6">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">{{ translate_inc('Invoices Management') }}</h1>
        <button wire:click="export" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
            <i class="fas fa-file-excel mr-2"></i>{{ translate_inc('Export Excel') }}
        </button>
    </div>

    <!-- Filters -->
    <div class="mb-6 bg-white rounded-lg shadow p-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ translate_inc('Search') }}</label>
                <input type="text" wire:model.live.debounce.300ms="search" 
                    placeholder="{{ translate_inc('Invoice number, organization...') }}"
                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ translate_inc('Status') }}</label>
                <select wire:model.live="filter_status" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">{{ translate_inc('All Statuses') }}</option>
                    <option value="unpaid">{{ translate_inc('Unpaid') }}</option>
                    <option value="partial">{{ translate_inc('Partially Paid') }}</option>
                    <option value="paid">{{ translate_inc('Paid') }}</option>
                </select>
            </div>

            <!-- Organization Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ translate_inc('Organization') }}</label>
                <select wire:model.live="filter_organization" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">{{ translate_inc('All Organizations') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Branch Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ translate_inc('Branch') }}</label>
                <select wire:model.live="filter_branch" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    @if(!$filter_organization) disabled @endif>
                    <option value="">{{ translate_inc('All Branches') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ localize($branch->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Date From -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ translate_inc('From Date') }}</label>
                <input type="date" wire:model.live="filter_date_from" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Date To -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ translate_inc('To Date') }}</label>
                <input type="date" wire:model.live="filter_date_to" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Reset Button -->
            <div class="flex items-end">
                <button wire:click="resetFilters" class="w-full px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                    <i class="fas fa-redo mr-2"></i>{{ translate_inc('Reset Filters') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('ID') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Invoice Number') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Organization') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Branch') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Amount') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Paid') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Remaining') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Due Date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ translate_inc('Created At') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $invoice->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-indigo-600">{{ $invoice->invoice_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $invoice->organization ? localize($invoice->organization?->name) : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $invoice->branch ?  localize($invoice->branch?->name)  :  'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($invoice->status == 'paid')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ translate_inc('Paid') }}</span>
                                @elseif($invoice->status == 'partial')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ translate_inc('Partial') }}</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ translate_inc('Unpaid') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($invoice->amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">{{ number_format($invoice->paid_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">{{ number_format($invoice->amount - $invoice->paid_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $invoice->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>{{ translate_inc('No invoices found') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $invoices->links() }}
        </div>
    </div>
</div>