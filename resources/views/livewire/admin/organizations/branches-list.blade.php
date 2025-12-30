<div>
<main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
<div>
 {{-- class="max-w-7xl mx-auto space-y-4 sm:space-y-8" --}}
<!-- Header with Back Button -->
<div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 lg:p-12 shadow-2xl">
<div class="absolute inset-0 bg-black/20"></div>
<div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
<div class="relative z-10">
<!-- Back Button -->
<a  wire:navigate  href="/admin/organization/{{  $organization->id }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white mb-4 transition-colors">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
    </svg>
    <span class="text-sm sm:text-base">{{ translate_inc('back_to_organizations') }}</span>

  (  {{  localize($organization->name) }}) 
 
</a>

<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
<div class="flex items-center gap-3 sm:gap-6">
<div class="h-12 w-12 sm:h-16 sm:w-16 lg:h-20 lg:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-3xl sm:text-4xl lg:text-5xl shadow-2xl">
    🏢
</div>
<div>
    <h1 class="text-2xl sm:text-3xl lg:text-5xl font-black text-white mb-1 sm:mb-2 tracking-tight">
        {{ translate_inc('organization_branches') }}
    </h1>
    <p class="text-blue-100 text-sm sm:text-lg lg:text-xl font-medium">
        {{ $organization->name['ar'] ?? $organization->name['en'] }}
         (  {{   $organization->organization_number??'' }}) 
    </p>
</div>
</div>
<button wire:click="openCreateModal" 
class="w-full sm:w-auto group relative px-4 sm:px-6 lg:px-8 py-3 bg-white text-blue-600 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300">
<span class="relative z-10 flex items-center justify-center gap-2">
    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    {{ translate_inc('add_branch') }}
</span>
</button>
</div>
</div>
</div>

<!-- Success Message -->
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

<!-- Filters -->
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl p-3 sm:p-6 border border-white/20">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
<!-- Search -->
<div>
<div class="relative">
<input type="text" wire:model.live.debounce.300ms="search" 
    placeholder="{{ translate_inc('search_branches') }}..." 
    class="w-full px-4 sm:px-6 py-3 sm:py-4 pl-10 sm:pl-14 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base placeholder-white/60 focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all">
<svg class="absolute left-3 sm:left-5 top-1/2 transform -translate-y-1/2 w-5 h-5 sm:w-6 sm:h-6 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
</svg>
</div>
</div>

<!-- Status Filter -->
<div>
<select wire:model.live="statusFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
<option value="all">{{ translate_inc('all_status') }}</option>
<option value="active">{{ translate_inc('active') }}</option>
<option value="inactive">{{ translate_inc('inactive') }}</option>
</select>
</div>

<!-- City Filter -->
<div>
<select wire:model.live="cityFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
<option value="all">{{ translate_inc('all_cities') }}</option>
@foreach($availableCities as $cityName)
    <option value="{{ $cityName }}">{{ $cityName }}</option>
@endforeach
</select>
</div>
</div>
</div>

<!-- Branches Table/Cards -->
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-white/20">
<!-- Desktop Table View -->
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
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('branch_name') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('location') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('contact') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('manager') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('status') }}</th>
    <th class="px-6 py-5 text-right text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('actions') }}</th>
</tr>
</thead>
<tbody class="divide-y divide-white/10">
@forelse($branches as $branch)
<tr class="hover:bg-white/5 transition-colors">
    <td class="px-6 py-5">
        <span class="text-white font-bold">#{{ $branch->id }}</span>
    </td>
    <td class="px-6 py-5">
        <div>
            <div class="text-white font-bold">{{ localize($branch->name) ?? ''}}   ({{ $branch->branche_number??'' }})</div>
            @if($branch->description)
            <div class="text-white/60 text-sm line-clamp-1">{{ $branch->description['ar'] ?? $branch->description['en'] }}</div>
            @endif
        </div>
    </td>
    <td class="px-6 py-5">
        <div class="space-y-1">
            @if($branch->city)
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                </svg>
                {{ $branch->city }}{{ $branch->state ? ', ' . $branch->state : '' }}
            </div>
            @endif
        </div>
    </td>
    <td class="px-6 py-5">
        <div class="space-y-1">
            @if($branch->phone)
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                {{ $branch->phone }}
            </div>
            @endif
            @if($branch->email)
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                {{ $branch->email }}
            </div>
            @endif
        </div>
    </td>
    <td class="px-6 py-5">
        @if($branch->manager)
            <div class="text-white font-medium">{{ $branch->manager->name ?? '' }}</div>
        @else
            <span class="text-white/40">-</span>
        @endif
    </td>
    <td class="px-6 py-5">
        <select wire:change="changeStatus({{ $branch->id }}, $event.target.value)" 
            class="px-3 py-2 rounded-lg text-sm font-bold border-2 transition-all
            @if($branch->status === 'active') bg-green-500/20 text-green-300 border-green-500/30
            @else bg-gray-500/20 text-gray-300 border-gray-500/30 @endif">
            <option value="active" {{ $branch->status === 'active' ? 'selected' : '' }}>{{ translate_inc('active') }}</option>
            <option value="inactive" {{ $branch->status === 'inactive' ? 'selected' : '' }}>{{ translate_inc('inactive') }}</option>
        </select>
    </td>
    <td class="px-6 py-5">
        <div class="flex items-center justify-end gap-2">
            <button wire:click="openViewModal({{ $branch->id }})" 
                class="p-3 bg-green-500/20 hover:bg-green-500/30 text-green-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </button>
            <button wire:click="openEditModal({{ $branch->id }})" 
                class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </button>
            <button wire:click="openDeleteModal({{ $branch->id }})" 
                class="p-3 bg-red-500/20 hover:bg-red-500/30 text-red-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="px-6 py-16 text-center">
        <div class="flex flex-col items-center gap-4">
            <div class="h-24 w-24 rounded-full bg-white/5 flex items-center justify-center text-6xl">🏢</div>
            <p class="text-white/60 text-xl font-medium">{{ translate_inc('no_branches_found') }}</p>
        </div>
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- Mobile Card View -->
<div class="lg:hidden divide-y divide-white/10">
@forelse($branches as $branch)
<div class="p-4 hover:bg-white/5 transition-colors">
    <div class="flex items-start justify-between gap-3 mb-3">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-white/60 text-xs font-bold">#{{ $branch->id }}</span>
                <select wire:change="changeStatus({{ $branch->id }}, $event.target.value)" 
                    class="px-2 py-1 rounded-lg text-xs font-bold border-2 transition-all
                    @if($branch->status === 'active') bg-green-500/20 text-green-300 border-green-500/30
                    @else bg-gray-500/20 text-gray-300 border-gray-500/30 @endif">
                    <option value="active" {{ $branch->status === 'active' ? 'selected' : '' }}>{{ translate_inc('active') }}</option>
                    <option value="inactive" {{ $branch->status === 'inactive' ? 'selected' : '' }}>{{ translate_inc('inactive') }}</option>
                </select>
            </div>
            <h3 class="text-white font-bold text-base">{{ localize($branch->name) ??'' }}</h3>
            
        </div>
    </div>

    <div class="space-y-2 mb-3">
        @if($branch->city)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            </svg>
            {{ $branch->city }}{{ $branch->state ? ', ' . $branch->state : '' }}
        </div>
        @endif
        @if($branch->phone)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
            {{ $branch->phone }}
        </div>
        @endif
        @if($branch->manager)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            {{ $branch->manager->name  ??  '' }}
        </div>
        @endif
    </div>

    <div class="flex items-center gap-2">
        <button wire:click="openViewModal({{ $branch->id }})" 
            class="flex-1 px-3 py-2 bg-green-500/20 hover:bg-green-500/30 text-green-300 rounded-lg transition-all text-center text-sm font-medium">
            {{ translate_inc('view') }}
        </button>
        <button wire:click="openEditModal({{ $branch->id }})" 
            class="p-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
        </button>
        <button wire:click="openDeleteModal({{ $branch->id }})" 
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
        <div class="h-16 w-16 sm:h-24 sm:w-24 rounded-full bg-white/5 flex items-center justify-center text-4xl sm:text-6xl">🏢</div>
        <p class="text-white/60 text-base sm:text-xl font-medium">{{ translate_inc('no_branches_found') }}</p>
    </div>
</div>
@endforelse
</div>

<!-- Pagination -->
<div class="px-3 sm:px-6 py-4 sm:py-5 bg-white/5 border-t border-white/20">
{{ $branches->links() }}
</div>
</div>
</div>
</main>

@include('livewire.admin.organizations.partials.branch-create-edit-modal')
@include('livewire.admin.organizations.partials.branch-view-modal')
@include('livewire.admin.organizations.partials.branch-delete-modal')

</div>