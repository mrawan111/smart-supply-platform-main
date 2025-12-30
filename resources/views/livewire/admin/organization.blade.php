<div>
<main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
<div class="">
{{-- max-w-7xl mx-auto space-y-4 sm:space-y-8 --}}
<!-- Stunning Header - Responsive -->
<div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 lg:p-12 shadow-2xl">
<div class="absolute inset-0 bg-black/20"></div>
<div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
<div class="relative z-10">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
<div class="flex items-center gap-3 sm:gap-6">
<div class="h-12 w-12 sm:h-16 sm:w-16 lg:h-20 lg:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-3xl sm:text-4xl lg:text-5xl shadow-2xl transform hover:scale-110 transition-transform duration-300">
🏢
</div>
<div>
<h1 class="text-2xl sm:text-3xl lg:text-5xl font-black text-white mb-1 sm:mb-2 tracking-tight">{{ translate_inc('organizations') }}</h1>
<p class="text-blue-100 text-sm sm:text-lg lg:text-xl font-medium">{{ translate_inc('manage_all_organizations_in_system') }}</p>
</div>
</div>
<button wire:click="openCreateModal" 
class="w-full sm:w-auto group relative px-4 sm:px-6 lg:px-8 py-3 sm:py-3 lg:py-4 bg-white text-blue-600 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 overflow-hidden">
<span class="relative z-10 flex items-center justify-center gap-2 sm:gap-3">
<svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
</svg>
{{ translate_inc('add_new') }}
</span>
<div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-500 opacity-0 group-hover:opacity-10 transition-opacity"></div>
</button>
</div>
</div>
<div class="absolute top-0 right-0 w-32 h-32 sm:w-64 sm:h-64 bg-white/10 rounded-full blur-3xl"></div>
<div class="absolute bottom-0 left-0 w-48 h-48 sm:w-96 sm:h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
</div>

<!-- Success Message - Responsive -->
@if (session()->has('success'))
<div class="bg-gradient-to-r from-green-500 to-emerald-600 border-l-4 border-green-300 rounded-xl sm:rounded-2xl p-3 sm:p-5 shadow-2xl animate-fade-in">
<div class="flex items-center gap-3 sm:gap-4">
<div class="h-10 w-10 sm:h-12 sm:w-12 rounded-lg sm:rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
<svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
</svg>
</div>
<p class="text-white font-bold text-sm sm:text-lg">{{ session('success') }}</p>
</div>
</div>
@endif

<!-- Filters & Search - Responsive -->
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl p-3 sm:p-6 border border-white/20">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
<!-- Search -->
<div class="sm:col-span-2">
<div class="relative">
<input type="text" wire:model.live.debounce.300ms="search" 
placeholder="{{ translate_inc('search_organizations') }}..." 
class="w-full px-4 sm:px-6 py-3 sm:py-4 pl-10 sm:pl-14 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base placeholder-white/60 focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all duration-300">
<svg class="absolute left-3 sm:left-5 top-1/2 transform -translate-y-1/2 w-5 h-5 sm:w-6 sm:h-6 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
</svg>
</div>
</div>

<!-- Status Filter -->
<div>
<select wire:model.live="statusFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all duration-300">
<option value="all">{{ translate_inc('all_status') }}</option>
<option value="pending">{{ translate_inc('pending') }}</option>
<option value="approved">{{ translate_inc('approved') }}</option>
<option value="rejected">{{ translate_inc('rejected') }}</option>
</select>
</div>

<!-- Type Filter -->
<div>
<select wire:model.live="typeFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all duration-300">
<option value="all">{{ translate_inc('all_types') }}</option>
<option value="supplier">{{ translate_inc('supplier') }}</option>
<option value="company">{{ translate_inc('company') }}</option>
<option value="agency">{{ translate_inc('agency') }}</option>
</select>
</div>
</div>
</div>

<!-- Organizations Table/Cards - Responsive -->
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-white/20">
<!-- Desktop Table View - Hidden on Mobile -->
<div class="hidden lg:block overflow-x-auto">
<table class="w-full">
<thead class="bg-white/5 border-b border-white/20">
<tr>
<th class="px-6 py-5 text-left">
    <button wire:click="sortBy('id')" class="flex items-center gap-2 text-white font-bold text-sm uppercase tracking-wider hover:text-blue-300 transition-colors">
        {{ translate_inc('id') }}
        @if($sortField === 'id')
            <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        @endif
    </button>
</th>
<th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('name') }}</th>
<th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('type') }}</th>
<th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('contact') }}</th>
<th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('owner') }}</th>
<th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('status') }}</th>
<th class="px-6 py-5 text-left">
    <button wire:click="sortBy('created_at')" class="flex items-center gap-2 text-white font-bold text-sm uppercase tracking-wider hover:text-blue-300 transition-colors">
        {{ translate_inc('created') }}
        @if($sortField === 'created_at')
            <svg class="w-4 h-4 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        @endif
    </button>
</th>
<th class="px-6 py-5 text-right text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('actions') }}</th>
</tr>
</thead>
<tbody class="divide-y divide-white/10">
@forelse($organizations as $organization)
<tr class="hover:bg-white/5 transition-colors duration-200">
    <td class="px-6 py-5">
        <span class="text-white font-bold">#{{ $organization->id }}</span>
    </td>
    <td class="px-6 py-5">
        <div>
            <div class="text-white font-bold text-lg">{{ $organization->name['ar'] ?? $organization->name['en'] }}</div>
            <div class="text-white/60 text-sm">{{ $organization->name['en'] ?? '' }}</div>
            <b>({{  $organization->organization_number??'' }})</b>
        </div>
    </td>
    <td class="px-6 py-5">
        <span class="px-4 py-2 rounded-xl text-sm font-bold
            @if($organization->type === 'supplier') bg-blue-500/20 text-blue-300
            @elseif($organization->type === 'company') bg-purple-500/20 text-purple-300
            @else bg-pink-500/20 text-pink-300 @endif">
            {{ translate_inc($organization->type) }}
        </span>
    </td>
    <td class="px-6 py-5">
        <div class="space-y-1">
            @if($organization->email)
                <div class="flex items-center gap-2 text-white/80 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    {{ $organization->email }}
                </div>
            @endif
            @if($organization->phone)
                <div class="flex items-center gap-2 text-white/80 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    {{ $organization->phone }}
                </div>
            @endif
        </div>
    </td>
    <td class="px-6 py-5">
        @if($organization->owner)
            <div class="text-white font-medium">{{ $organization->owner->name }}</div>
        @else
            <span class="text-white/40">-</span>
        @endif
    </td>
    <td class="px-6 py-5">
        <div class="flex items-center gap-2">
            <select wire:change="changeStatus({{ $organization->id }}, $event.target.value)" 
                class="px-4 py-2 rounded-xl text-sm font-bold border-2 transition-all
                @if($organization->status === 'approved') bg-green-500/20 text-green-300 border-green-500/30
                @elseif($organization->status === 'pending') bg-yellow-500/20 text-yellow-300 border-yellow-500/30
                @else bg-red-500/20 text-red-300 border-red-500/30 @endif">
                <option value="pending" {{ $organization->status === 'pending' ? 'selected' : '' }}>{{ translate_inc('pending') }}</option>
                <option value="approved" {{ $organization->status === 'approved' ? 'selected' : '' }}>{{ translate_inc('approved') }}</option>
                <option value="rejected" {{ $organization->status === 'rejected' ? 'selected' : '' }}>{{ translate_inc('rejected') }}</option>
            </select>
        </div>
    </td>
    <td class="px-6 py-5">
        <div class="text-white/60 text-sm">{{ $organization->created_at->format('Y-m-d') }}</div>
    </td>
    <td class="px-6 py-5">
        <div class="flex items-center justify-end gap-2">
            <a  wire:navigate  href="/admin/organization/{{ $organization->id }}/users" title="{{ translate_inc('users') }}"
class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-xl transition-all transform hover:scale-110">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/>
<circle cx="9" cy="7" r="4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
d="M23 20v-2a4 4 0 00-3-3.87"/>
<circle cx="17" cy="7" r="3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</a>
<a  wire:navigate  href="/admin/organization/{{ $organization->id }}/branches"  title="{{ translate_inc('branches') }}"
class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-xl transition-all transform hover:scale-110">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
d="M6 3v6a3 3 0 003 3h6a3 3 0 013 3v6M6 3h3M6 3H3m15 18h3m0 0v-3m0 3l-3-3"/>
</svg>
</a>

    <a   wire:navigate  href="/admin/organization/{{ $organization->id }}"  class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-xl transition-all transform hover:scale-110">
            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            </svg>
            {{-- {{ translate_inc('view') }} --}}
            </a>

            <button wire:click="openEditModal({{ $organization->id }})" 
                class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </button>
          @if ($organization->main == 0)
              
            <button wire:click="openDeleteModal({{ $organization->id }})" 
                class="p-3 bg-red-500/20 hover:bg-red-500/30 text-red-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
          @endif


        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="px-6 py-16 text-center">
        <div class="flex flex-col items-center gap-4">
            <div class="h-24 w-24 rounded-full bg-white/5 flex items-center justify-center text-6xl">
                📭
            </div>
            <p class="text-white/60 text-xl font-medium">{{ translate_inc('no_organizations_found') }}</p>
        </div>
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- Mobile/Tablet Card View - Visible on Small Screens -->
<div class="lg:hidden divide-y divide-white/10">
@forelse($organizations as $organization)
<div class="p-4 hover:bg-white/5 transition-colors">
    <!-- Header Row -->
    <div class="flex items-start justify-between mb-3">
        <div class="flex-1">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-white/60 text-xs font-bold">#{{ $organization->id }}</span>
                <span class="px-2 py-1 rounded-lg text-xs font-bold
                    @if($organization->type === 'supplier') bg-blue-500/20 text-blue-300
                    @elseif($organization->type === 'company') bg-purple-500/20 text-purple-300
                    @else bg-pink-500/20 text-pink-300 @endif">
                    {{ translate_inc($organization->type) }}
                </span>
            </div>
            <h3 class="text-white font-bold text-base mb-1">{{ $organization->name['ar'] ?? $organization->name['en'] }}</h3>
            @if($organization->name['en'])
            <p class="text-white/60 text-sm">{{ $organization->name['en'] }}</p>
            @endif
        </div>
    </div>

    <!-- Info Grid -->
    <div class="space-y-2 mb-3">
        @if($organization->email)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <span class="truncate">{{ $organization->email }}</span>
        </div>
        @endif
        @if($organization->phone)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
            {{ $organization->phone }}
        </div>
        @endif
        @if($organization->owner)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            {{ $organization->owner->name }}
        </div>
        @endif
        <div class="flex items-center gap-2 text-white/60 text-xs">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            {{ $organization->created_at->format('Y-m-d') }}
        </div>
    </div>

    <!-- Status Select -->
    <div class="mb-3">
        <select wire:change="changeStatus({{ $organization->id }}, $event.target.value)" 
            class="w-full px-3 py-2 rounded-lg text-sm font-bold border-2 transition-all
            @if($organization->status === 'approved') bg-green-500/20 text-green-300 border-green-500/30
            @elseif($organization->status === 'pending') bg-yellow-500/20 text-yellow-300 border-yellow-500/30
            @else bg-red-500/20 text-red-300 border-red-500/30 @endif">
            <option value="pending" {{ $organization->status === 'pending' ? 'selected' : '' }}>{{ translate_inc('pending') }}</option>
            <option value="approved" {{ $organization->status === 'approved' ? 'selected' : '' }}>{{ translate_inc('approved') }}</option>
            <option value="rejected" {{ $organization->status === 'rejected' ? 'selected' : '' }}>{{ translate_inc('rejected') }}</option>
        </select>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center gap-2 flex-wrap">
        <a   wire:navigate  href="/admin/organization/{{ $organization->id }}/users" 
            class="flex-1 min-w-[80px] px-3 py-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-all text-center text-sm font-medium">
            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>
            {{ translate_inc('users') }}
        </a>
        <a   wire:navigate  href="/admin/organization/{{ $organization->id }}/branches" 
            class="flex-1 min-w-[80px] px-3 py-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-all text-center text-sm font-medium">
            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 3v6a3 3 0 003 3h6a3 3 0 013 3v6"/>
            </svg>
            {{ translate_inc('branches') }}
        </a>

            <a   wire:navigate  href="/admin/organization/{{ $organization->id }}" 
            class="flex-1 min-w-[80px] px-3 py-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-all text-center text-sm font-medium">
            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            </svg>
            {{ translate_inc('view') }}
            </a>


        <button wire:click="openEditModal({{ $organization->id }})" 
            class="p-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
        </button>
        <button wire:click="openDeleteModal({{ $organization->id }})" 
            class="p-2 bg-red-500/20 hover:bg-red-500/30 text-red-300 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>
    </div>
</div>
@empty
<div class="p-8 text-center">
    <div class="flex flex-col items-center gap-3">
        <div class="h-16 w-16 sm:h-24 sm:w-24 rounded-full bg-white/5 flex items-center justify-center text-4xl sm:text-6xl">
            📭
        </div>
        <p class="text-white/60 text-base sm:text-xl font-medium">{{ translate_inc('no_organizations_found') }}</p>
    </div>
</div>
@endforelse
</div>

<!-- Pagination -->
<div class="px-3 sm:px-6 py-4 sm:py-5 bg-white/5 border-t border-white/20">
{{ $organizations->links() }}
</div>
</div>
</div>
</main>

<!-- Create/Edit Modal - Responsive -->
@if($showCreateModal || $showEditModal)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 text-center sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-4xl border-2 border-white/20 max-h-[90vh] flex flex-col">
<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 sm:px-8 py-4 sm:py-6 flex-shrink-0">
<div class="flex items-center justify-between">
<h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-white">
{{ $showCreateModal ? translate_inc('create_new_organization') : translate_inc('edit_organization') }}
</h3>
<button wire:click="closeModals" class="text-white/80 hover:text-white transition-colors">
<svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
</svg>
</button>
</div>
</div>

<!-- Form - Scrollable -->
<form wire:submit.prevent="{{ $showCreateModal ? 'create' : 'update' }}" class="overflow-y-auto flex-1">
<div class="px-4 sm:px-8 py-4 sm:py-6 space-y-4 sm:space-y-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
<!-- Name Arabic -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('name_arabic') }} *</label>
<input type="text" wire:model="name_ar" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
@error('name_ar') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Name English -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('name_english') }} *</label>
<input type="text" wire:model="name_en" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
@error('name_en') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Description Arabic -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('description_arabic') }}</label>
<textarea wire:model="description_ar" rows="3"
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all"></textarea>
@error('description_ar') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Description English -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('description_english') }}</label>
<textarea wire:model="description_en" rows="3"
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all"></textarea>
@error('description_en') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Type -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('type') }} *</label>
<select wire:model="type" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
    <option value="company">{{ translate_inc('company') }}</option>
    <option value="supplier">{{ translate_inc('supplier') }}</option>
    <option value="agency">{{ translate_inc('agency') }}</option>
</select>
@error('type') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Status -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('status') }} *</label>
<select wire:model="status" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
    <option value="pending">{{ translate_inc('pending') }}</option>
    <option value="approved">{{ translate_inc('approved') }}</option>
    <option value="rejected">{{ translate_inc('rejected') }}</option>
</select>
@error('status') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Email -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('email') }}</label>
<input type="email" wire:model="email" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
@error('email') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Phone -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('phone') }}</label>
<input type="text" wire:model="phone" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
@error('phone') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Address -->
<div class="md:col-span-2">
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('address') }}</label>
<input type="text" wire:model="address" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
@error('address') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Tax Number -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('tax_number') }}</label>
<input type="text" wire:model="tax_number" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
@error('tax_number') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>

<!-- Owner -->
<div>
<label class="block text-white font-bold mb-2 text-sm sm:text-base">{{ translate_inc('owner') }}</label>
<select wire:model="owner_id" 
    class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg sm:rounded-xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
    <option value="">{{ translate_inc('select_owner') }}</option>
    @foreach($users as $user)
        <option value="{{ $user->id }}">{{ $user->name }}</option>
    @endforeach
</select>
@error('owner_id') <span class="text-red-400 text-xs sm:text-sm">{{ $message }}</span> @enderror
</div>
</div>
</div>

<!-- Actions -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4 px-4 sm:px-8 py-4 sm:py-6 border-t border-white/20 bg-slate-900/50 flex-shrink-0">
<button type="button" wire:click="closeModals" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all order-2 sm:order-1">
{{ translate_inc('cancel') }}
</button>
<button type="submit" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base shadow-lg transition-all transform hover:scale-105 order-1 sm:order-2">
{{ $showCreateModal ? translate_inc('create_organization') : translate_inc('update_organization') }}
</button>
</div>
</form>
</div>
</div>
</div>
@endif

<!-- Delete Confirmation Modal - Responsive -->
@if($showDeleteModal)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 text-center sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-lg border-2 border-red-500/30">
<div class="px-4 sm:px-8 py-4 sm:py-6">
<div class="flex items-start sm:items-center gap-3 sm:gap-4 mb-4 sm:mb-6">
<div class="h-12 w-12 sm:h-16 sm:w-16 rounded-xl sm:rounded-2xl bg-red-500/20 flex items-center justify-center flex-shrink-0">
<svg class="w-7 h-7 sm:w-10 sm:h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
</svg>
</div>
<div>
<h3 class="text-xl sm:text-2xl font-black text-white">{{ translate_inc('delete_organization') }}</h3>
<p class="text-white/60 text-sm sm:text-base mt-1">{{ translate_inc('action_cannot_be_undone') }}</p>
</div>
</div>

@if($selectedOrganization)
<div class="bg-white/5 rounded-lg sm:rounded-xl p-3 sm:p-4 mb-4 sm:mb-6">
<p class="text-white text-sm sm:text-base">{{ translate_inc('are_you_sure_delete') }} <span class="font-bold">{{ $selectedOrganization->name['ar'] ?? $selectedOrganization->name['en'] }}</span>?</p>
</div>
@endif

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4">
<button wire:click="closeModals" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all order-2 sm:order-1">
{{ translate_inc('cancel') }}
</button>
<button wire:click="delete" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base shadow-lg transition-all transform hover:scale-105 order-1 sm:order-2">
{{ translate_inc('delete_organization') }}
</button>
</div>
</div>
</div>
</div>
</div>
@endif
</div>