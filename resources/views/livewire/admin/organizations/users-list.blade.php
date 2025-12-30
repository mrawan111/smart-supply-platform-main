<div>
<main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
<div class="">
{{-- max-w-7xl mx-auto space-y-4 sm:space-y-8 --}}
<!-- Header with Back Button -->
<div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 lg:p-12 shadow-2xl">
<div class="absolute inset-0 bg-black/20"></div>
<div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
<div class="relative z-10">
<!-- Back Button -->
<a href="/admin/organization"  wire:navigate   class="inline-flex items-center gap-2 text-white/80 hover:text-white mb-4 transition-colors">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
</svg>
<span class="text-sm sm:text-base">{{ translate_inc('back_to_organizations') }}</span>
</a>

<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
<div class="flex items-center gap-3 sm:gap-6">
<div class="h-12 w-12 sm:h-16 sm:w-16 lg:h-20 lg:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-3xl sm:text-4xl lg:text-5xl shadow-2xl">
    👥
</div>
<div>
    <h1 class="text-2xl sm:text-3xl lg:text-5xl font-black text-white mb-1 sm:mb-2 tracking-tight">
        {{ translate_inc('organization_users') }}
    </h1>
    <p class="text-blue-100 text-sm sm:text-lg lg:text-xl font-medium">
        {{ $organization->name['ar'] ?? $organization->name['en'] }} ( {{ $organization->organization_number ??'' }})
    </p>
</div>
</div>
<button wire:click="openCreateModal" 
class="w-full sm:w-auto group relative px-4 sm:px-6 lg:px-8 py-3 bg-white text-blue-600 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300">
<span class="relative z-10 flex items-center justify-center gap-2">
    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    {{ translate_inc('add_user') }}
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
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
<!-- Search -->
<div class="sm:col-span-2 lg:col-span-1">
<div class="relative">
<input type="text" wire:model.live.debounce.300ms="search" 
    placeholder="{{ translate_inc('search_users') }}..." 
    class="w-full px-4 sm:px-6 py-3 sm:py-4 pl-10 sm:pl-14 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base placeholder-white/60 focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all">
<svg class="absolute left-3 sm:left-5 top-1/2 transform -translate-y-1/2 w-5 h-5 sm:w-6 sm:h-6 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
</svg>
</div>
</div>

<!-- Role Filter -->
<div>
<select wire:model.live="roleFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
<option value="all">{{ translate_inc('all_roles') }}</option>
<option value="admin">{{ translate_inc('admin') }}</option>
<option value="owner">{{ translate_inc('owner') }}</option>
<option value="manager">{{ translate_inc('manager') }}</option>
<option value="employee">{{ translate_inc('employee') }}</option>
<option value="vendor">{{ translate_inc('vendor') }}</option>
<option value="customer">{{ translate_inc('customer') }}</option>
</select>
</div>

<!-- User Status Filter -->
<div>
<select wire:model.live="statusFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
<option value="all">{{ translate_inc('all_status') }}</option>
<option value="active">{{ translate_inc('active') }}</option>
<option value="inactive">{{ translate_inc('inactive') }}</option>
<option value="suspended">{{ translate_inc('suspended') }}</option>
<option value="pending">{{ translate_inc('pending') }}</option>
</select>
</div>

<!-- Member Status Filter -->
<div>
<select wire:model.live="memberStatusFilter" 
class="w-full px-3 sm:px-6 py-3 sm:py-4 bg-white/10 border-2 border-white/20 rounded-xl sm:rounded-2xl text-white text-sm sm:text-base focus:outline-none focus:border-blue-400 transition-all">
<option value="all">{{ translate_inc('member_status') }}</option>
<option value="active">{{ translate_inc('active') }}</option>
<option value="inactive">{{ translate_inc('inactive') }}</option>
<option value="pending">{{ translate_inc('pending') }}</option>
</select>
</div>
</div>
</div>

<!-- Users Table/Cards -->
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
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('user') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('role') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('contact') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('branch') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('user_status') }}</th>
    <th class="px-6 py-5 text-left text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('member_status') }}</th>
    <th class="px-6 py-5 text-right text-white font-bold text-sm uppercase tracking-wider">{{ translate_inc('actions') }}</th>
</tr>
</thead>
<tbody class="divide-y divide-white/10">
@forelse($users as $user)
@php
    $orgUser = $user->organizationUsers->first();
@endphp
<tr class="hover:bg-white/5 transition-colors">
    <td class="px-6 py-5">
        <span class="text-white font-bold">#{{ $user->id }}</span>
    </td>
    <td class="px-6 py-5">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                {{ substr($user->name ?? ''?? 'U', 0, 1) }}
            </div>
            <div>
                <div class="text-white font-bold">{{ $user->name ?? ''}}</div>
                <div class="text-white/60 text-sm">{{ $user->email }}</div>
            </div>
        </div>
    </td>
    <td class="px-6 py-5">
        <span class="px-3 py-1 rounded-lg text-sm font-bold
            @if($user->role === 'admin') bg-red-500/20 text-red-300
            @elseif($user->role === 'owner') bg-purple-500/20 text-purple-300
            @elseif($user->role === 'manager') bg-blue-500/20 text-blue-300
            @else bg-gray-500/20 text-gray-300 @endif">
            {{ translate_inc($user->role) }}
        </span>
    </td>
    <td class="px-6 py-5">
        <div class="space-y-1">
            @if($user->phone)
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                {{ $user->phone }}
            </div>
            @endif
            @if($user->whatsapp)
            <div class="flex items-center gap-2 text-green-300 text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                {{ $user->whatsapp }}
            </div>
            @endif
        </div>
    </td>
    <td class="px-6 py-5">
        @if($orgUser && $orgUser->branch)
            <div class="text-white font-medium">{{ localize($orgUser->branch->name) ??'' }}  ({{ $orgUser->branch?->branche_number }})</div>
        @else
            <span class="text-white/40">-</span>
        @endif
    </td>
    <td class="px-6 py-5">
        <span class="px-3 py-1 rounded-lg text-sm font-bold
            @if($user->status === 'active') bg-green-500/20 text-green-300
            @elseif($user->status === 'pending') bg-yellow-500/20 text-yellow-300
            @elseif($user->status === 'inactive') bg-gray-500/20 text-gray-300
            @else bg-red-500/20 text-red-300 @endif">
            {{ translate_inc($user->status) }}
        </span>
    </td>
    <td class="px-6 py-5">
        @if($orgUser)
        <select wire:change="changeMemberStatus({{ $user->id }}, $event.target.value)" 
            class="px-3 py-2 rounded-lg text-sm font-bold border-2 transition-all
            @if($orgUser->status === 'active') bg-green-500/20 text-green-300 border-green-500/30
            @elseif($orgUser->status === 'pending') bg-yellow-500/20 text-yellow-300 border-yellow-500/30
            @else bg-gray-500/20 text-gray-300 border-gray-500/30 @endif">
            <option value="active" {{ $orgUser->status === 'active' ? 'selected' : '' }}>{{ translate_inc('active') }}</option>
            <option value="inactive" {{ $orgUser->status === 'inactive' ? 'selected' : '' }}>{{ translate_inc('inactive') }}</option>
            <option value="pending" {{ $orgUser->status === 'pending' ? 'selected' : '' }}>{{ translate_inc('pending') }}</option>
        </select>
        @endif
    </td>
    <td class="px-6 py-5">
        <div class="flex items-center justify-end gap-2">
            <button wire:click="openViewModal({{ $user->id }})" 
                class="p-3 bg-green-500/20 hover:bg-green-500/30 text-green-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </button>
            <button wire:click="openEditModal({{ $user->id }})" 
                class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-xl transition-all transform hover:scale-110">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </button>
            <button wire:click="openDeleteModal({{ $user->id }})" 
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
    <td colspan="8" class="px-6 py-16 text-center">
        <div class="flex flex-col items-center gap-4">
            <div class="h-24 w-24 rounded-full bg-white/5 flex items-center justify-center text-6xl">👤</div>
            <p class="text-white/60 text-xl font-medium">{{ translate_inc('no_users_found') }}</p>
        </div>
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- Mobile Card View -->
<div class="lg:hidden divide-y divide-white/10">
@forelse($users as $user)
@php
    $orgUser = $user->organizationUsers->first();
@endphp
<div class="p-4 hover:bg-white/5 transition-colors">
    <div class="flex items-start gap-3 mb-3">
        <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-xl flex-shrink-0">
            {{ substr($user->name ?? ''?? 'U', 0, 1) }}
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-white/60 text-xs font-bold">#{{ $user->id }}</span>
                <span class="px-2 py-1 rounded-lg text-xs font-bold
                    @if($user->role === 'admin') bg-red-500/20 text-red-300
                    @elseif($user->role === 'owner') bg-purple-500/20 text-purple-300
                    @elseif($user->role === 'manager') bg-blue-500/20 text-blue-300
                    @else bg-gray-500/20 text-gray-300 @endif">
                    {{ translate_inc($user->role) }}
                </span>
            </div>
            <h3 class="text-white font-bold text-base truncate">{{ $user->name ?? ''}}</h3>
            <p class="text-white/60 text-sm truncate">{{ $user->email }}</p>
        </div>
    </div>

    <div class="space-y-2 mb-3">
        @if($user->phone)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
            {{ $user->phone }}
        </div>
        @endif
        @if($orgUser && $orgUser->branch)
        <div class="flex items-center gap-2 text-white/80 text-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            {{ localize($orgUser->branch->name) ??'' }}
        </div>
        @endif
    </div>

    <div class="flex items-center gap-2 mb-3">
        <span class="px-3 py-1 rounded-lg text-sm font-bold
            @if($user->status === 'active') bg-green-500/20 text-green-300
            @elseif($user->status === 'pending') bg-yellow-500/20 text-yellow-300
            @elseif($user->status === 'inactive') bg-gray-500/20 text-gray-300
            @else bg-red-500/20 text-red-300 @endif">
            {{ translate_inc($user->status) }}
        </span>
    </div>

    @if($orgUser)
    <div class="mb-3">
        <select wire:change="changeMemberStatus({{ $user->id }}, $event.target.value)" 
            class="w-full px-3 py-2 rounded-lg text-sm font-bold border-2 transition-all
            @if($orgUser->status === 'active') bg-green-500/20 text-green-300 border-green-500/30
            @elseif($orgUser->status === 'pending') bg-yellow-500/20 text-yellow-300 border-yellow-500/30
            @else bg-gray-500/20 text-gray-300 border-gray-500/30 @endif">
            <option value="active" {{ $orgUser->status === 'active' ? 'selected' : '' }}>{{ translate_inc('active') }}</option>
            <option value="inactive" {{ $orgUser->status === 'inactive' ? 'selected' : '' }}>{{ translate_inc('inactive') }}</option>
            <option value="pending" {{ $orgUser->status === 'pending' ? 'selected' : '' }}>{{ translate_inc('pending') }}</option>
        </select>
    </div>
    @endif

    <div class="flex items-center gap-2">
        <button wire:click="openViewModal({{ $user->id }})" 
            class="flex-1 px-3 py-2 bg-green-500/20 hover:bg-green-500/30 text-green-300 rounded-lg transition-all text-center text-sm font-medium">
            <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            {{ translate_inc('view') }}
        </button>
        <button wire:click="openEditModal({{ $user->id }})" 
            class="p-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
        </button>
        <button wire:click="openDeleteModal({{ $user->id }})" 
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
        <div class="h-16 w-16 sm:h-24 sm:w-24 rounded-full bg-white/5 flex items-center justify-center text-4xl sm:text-6xl">👤</div>
        <p class="text-white/60 text-base sm:text-xl font-medium">{{ translate_inc('no_users_found') }}</p>
    </div>
</div>
@endforelse
</div>

<!-- Pagination -->
<div class="px-3 sm:px-6 py-4 sm:py-5 bg-white/5 border-t border-white/20">
{{ $users->links() }}
</div>
</div>
</div>
</main>

<!-- Create/Edit Modal -->
@if($showCreateModal || $showEditModal)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 text-center sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-5xl border-2 border-white/20 max-h-[90vh] flex flex-col">
<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 sm:px-8 py-4 sm:py-6 flex-shrink-0">
<div class="flex items-center justify-between">
<h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-white">
    {{ $showCreateModal ? translate_inc('add_user') : translate_inc('edit_user') }}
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
<div class="px-4 sm:px-8 py-4 sm:py-6 space-y-6">

<!-- Basic Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
    </svg>
    {{ translate_inc('basic_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('name') }} *</label>
        <input type="text" wire:model="name" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('name') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    {{-- <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('name_english') }} *</label>
        <input type="text" wire:model="name_en" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('name_en') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div> --}}
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('email') }} *</label>
        <input type="email" wire:model="email" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('email') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('phone') }}</label>
        <input type="text" wire:model="phone" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('phone') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('password') }} {{ $showCreateModal ? '*' : '' }}</label>
        <input type="password" wire:model="password" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
        @error('password') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('confirm_password') }}</label>
        <input type="password" wire:model="password_confirmation" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('role') }} *</label>
        <select wire:model="role" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="admin">{{ translate_inc('admin') }}</option>
            <option value="owner">{{ translate_inc('owner') }}</option>
            <option value="manager">{{ translate_inc('manager') }}</option>
            <option value="employee">{{ translate_inc('employee') }}</option>
            <option value="vendor">{{ translate_inc('vendor') }}</option>
            <option value="customer">{{ translate_inc('customer') }}</option>
        </select>
        @error('role') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('user_status') }} *</label>
        <select wire:model="status" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="active">{{ translate_inc('active') }}</option>
            <option value="inactive">{{ translate_inc('inactive') }}</option>
            <option value="suspended">{{ translate_inc('suspended') }}</option>
            <option value="pending">{{ translate_inc('pending') }}</option>
        </select>
        @error('status') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
</div>
</div>

<!-- Organization Membership Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
    </svg>
    {{ translate_inc('organization_membership') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('branch') }}</label>
        <select wire:model="branch_id" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="">{{ translate_inc('select_branch') }}</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}">{{ localize($branch->name) ??'' }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('supplier_role') }}</label>
        <select wire:model="supplier_role_id" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="">{{ translate_inc('select_role') }}</option>
            @foreach($supplierRoles as $supplierRole)
                <option value="{{ $supplierRole->id }}">{{ $supplierRole->name ??'' }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('member_status') }} *</label>
        <select wire:model="member_status" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="active">{{ translate_inc('active') }}</option>
            <option value="inactive">{{ translate_inc('inactive') }}</option>
            <option value="pending">{{ translate_inc('pending') }}</option>
        </select>
        @error('member_status') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
    </div>
</div>
</div>

<!-- Personal Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
    </svg>
    {{ translate_inc('personal_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('first_name') }}</label>
        <input type="text" wire:model="first_name" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('last_name') }}</label>
        <input type="text" wire:model="last_name" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('date_of_birth') }}</label>
        <input type="date" wire:model="date_of_birth" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('gender') }}</label>
        <select wire:model="gender" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400 transition-all">
            <option value="">{{ translate_inc('select_gender') }}</option>
            <option value="male">{{ translate_inc('male') }}</option>
            <option value="female">{{ translate_inc('female') }}</option>
            <option value="other">{{ translate_inc('other') }}</option>
        </select>
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('nationality') }}</label>
        <input type="text" wire:model="nationality" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('national_id') }}</label>
        <input type="text" wire:model="national_id" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('passport_number') }}</label>
        <input type="text" wire:model="passport_number" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
</div>
</div>

<!-- Contact Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    {{ translate_inc('contact_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('secondary_email') }}</label>
        <input type="email" wire:model="secondary_email" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('secondary_phone') }}</label>
        <input type="text" wire:model="secondary_phone" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('whatsapp') }}</label>
        <input type="text" wire:model="whatsapp" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('telegram') }}</label>
        <input type="text" wire:model="telegram" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
</div>
</div>

<!-- Address Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
    </svg>
    {{ translate_inc('address_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('address') }}</label>
        <textarea wire:model="address" rows="2"
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all"></textarea>
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('city') }}</label>
        <input type="text" wire:model="city" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('state') }}</label>
        <input type="text" wire:model="state" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('country') }}</label>
        <input type="text" wire:model="country" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('postal_code') }}</label>
        <input type="text" wire:model="postal_code" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
</div>
</div>

<!-- Business Information Section -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    {{ translate_inc('business_information') }}
</h4>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('company_name_arabic') }}</label>
        <input type="text" wire:model="company_name_ar" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('company_name_english') }}</label>
        <input type="text" wire:model="company_name_en" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('business_license') }}</label>
        <input type="text" wire:model="business_license" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
    <div>
        <label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('tax_number') }}</label>
        <input type="text" wire:model="tax_number" 
            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 transition-all">
    </div>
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
{{ $showCreateModal ? translate_inc('add_user') : translate_inc('update_user') }}
</button>
</div>
</form>
</div>
</div>
</div>
@endif

<!-- View User Modal -->
@if($showViewModal && $selectedUser)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-4xl border-2 border-white/20 max-h-[90vh] flex flex-col">
<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 sm:px-8 py-4 sm:py-6 flex-shrink-0">
<div class="flex items-center justify-between">
<div class="flex items-center gap-4">
    <div class="h-16 w-16 rounded-2xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-white font-bold text-2xl">
        {{ substr($selectedUser->name ??'' ?? 'U', 0, 1) }}
    </div>
    <div>
        <h3 class="text-xl sm:text-2xl lg:text-3xl font-black text-white">
            {{ $selectedUser->name ??'' }}
        </h3>
        <p class="text-blue-100 text-sm sm:text-base">{{ $selectedUser->email }}</p>
    </div>
</div>
<button wire:click="closeModals" class="text-white/80 hover:text-white transition-colors">
    <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
    </svg>
</button>
</div>
</div>

<!-- User Details - Scrollable -->
<div class="overflow-y-auto flex-1 px-4 sm:px-8 py-4 sm:py-6 space-y-4">
@php
    $orgUser = $selectedUser->organizationUsers->first();
@endphp

<!-- Status Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
<div class="bg-white/5 rounded-xl p-4">
    <div class="text-white/60 text-xs uppercase tracking-wider mb-2">{{ translate_inc('role') }}</div>
    <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-lg text-sm font-bold
            @if($selectedUser->role === 'admin') bg-red-500/20 text-red-300
            @elseif($selectedUser->role === 'owner') bg-purple-500/20 text-purple-300
            @elseif($selectedUser->role === 'manager') bg-blue-500/20 text-blue-300
            @else bg-gray-500/20 text-gray-300 @endif">
            {{ translate_inc($selectedUser->role) }}
        </span>
    </div>
</div>
<div class="bg-white/5 rounded-xl p-4">
    <div class="text-white/60 text-xs uppercase tracking-wider mb-2">{{ translate_inc('user_status') }}</div>
    <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-lg text-sm font-bold
            @if($selectedUser->status === 'active') bg-green-500/20 text-green-300
            @elseif($selectedUser->status === 'pending') bg-yellow-500/20 text-yellow-300
            @elseif($selectedUser->status === 'inactive') bg-gray-500/20 text-gray-300
            @else bg-red-500/20 text-red-300 @endif">
            {{ translate_inc($selectedUser->status) }}
        </span>
    </div>
</div>
<div class="bg-white/5 rounded-xl p-4">
    <div class="text-white/60 text-xs uppercase tracking-wider mb-2">{{ translate_inc('member_status') }}</div>
    <div class="flex items-center gap-2">
        @if($orgUser)
        <span class="px-3 py-1 rounded-lg text-sm font-bold
            @if($orgUser->status === 'active') bg-green-500/20 text-green-300
            @elseif($orgUser->status === 'pending') bg-yellow-500/20 text-yellow-300
            @else bg-gray-500/20 text-gray-300 @endif">
            {{ translate_inc($orgUser->status) }}
        </span>
        @else
        <span class="text-white/40">-</span>
        @endif
    </div>
</div>
</div>

<!-- Personal Information -->
@if($selectedUser->first_name || $selectedUser->last_name || $selectedUser->date_of_birth || $selectedUser->gender)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
    </svg>
    {{ translate_inc('personal_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @if($selectedUser->first_name)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('first_name') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->first_name }}</div>
    </div>
    @endif
    @if($selectedUser->last_name)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('last_name') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->last_name }}</div>
    </div>
    @endif
    @if($selectedUser->date_of_birth)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('date_of_birth') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->date_of_birth }}</div>
    </div>
    @endif
    @if($selectedUser->gender)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('gender') }}</div>
        <div class="text-white font-medium">{{ translate_inc($selectedUser->gender) }}</div>
    </div>
    @endif
    @if($selectedUser->nationality)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('nationality') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->nationality }}</div>
    </div>
    @endif
    @if($selectedUser->national_id)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('national_id') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->national_id }}</div>
    </div>
    @endif
    @if($selectedUser->passport_number)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('passport_number') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->passport_number }}</div>
    </div>
    @endif
</div>
</div>
@endif

<!-- Contact Information -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    {{ translate_inc('contact_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('email') }}</div>
        <div class="text-white font-medium break-all">{{ $selectedUser->email }}</div>
    </div>
    @if($selectedUser->phone)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('phone') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->phone }}</div>
    </div>
    @endif
    @if($selectedUser->secondary_email)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('secondary_email') }}</div>
        <div class="text-white font-medium break-all">{{ $selectedUser->secondary_email }}</div>
    </div>
    @endif
    @if($selectedUser->secondary_phone)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('secondary_phone') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->secondary_phone }}</div>
    </div>
    @endif
    @if($selectedUser->whatsapp)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('whatsapp') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->whatsapp }}</div>
    </div>
    @endif
    @if($selectedUser->telegram)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('telegram') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->telegram }}</div>
    </div>
    @endif
</div>
</div>

<!-- Organization Information -->
@if($orgUser)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
    </svg>
    {{ translate_inc('organization_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @if($orgUser->branch)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('branch') }}</div>
        <div class="text-white font-medium">{{ localize($orgUser->branch->name) ??'' }}</div>
    </div>
    @endif
    @if($orgUser->supplierRole)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('supplier_role') }}</div>
        <div class="text-white font-medium">{{ $orgUser->supplierRole->name ?? '' }}</div>
    </div>
    @endif
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('joined_at') }}</div>
        <div class="text-white font-medium">{{ $orgUser->created_at->format('Y-m-d H:i') }}</div>
    </div>
</div>
</div>
@endif

<!-- Address Information -->
@if($selectedUser->address || $selectedUser->city || $selectedUser->country)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
    </svg>
    {{ translate_inc('address_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @if($selectedUser->address)
    <div class="sm:col-span-2">
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('address') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->address }}</div>
    </div>
    @endif
    @if($selectedUser->city)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('city') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->city }}</div>
    </div>
    @endif
    @if($selectedUser->state)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('state') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->state }}</div>
    </div>
    @endif
    @if($selectedUser->country)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('country') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->country }}</div>
    </div>
    @endif
    @if($selectedUser->postal_code)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('postal_code') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->postal_code }}</div>
    </div>
    @endif
</div>
</div>
@endif

<!-- Business Information -->
@if($selectedUser->company_name || $selectedUser->business_license || $selectedUser->tax_number)
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>
    {{ translate_inc('business_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @if($selectedUser->company_name)
    <div class="sm:col-span-2">
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('company_name') }}</div>
        <div class="text-white font-medium">
            {{ $selectedUser->company_name['ar'] ?? '' }}
            @if($selectedUser->company_name['ar'] && $selectedUser->company_name['en'])
            <span class="text-white/60"> / </span>
            @endif
            {{ $selectedUser->company_name['en'] ?? '' }}
        </div>
    </div>
    @endif
    @if($selectedUser->business_license)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('business_license') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->business_license }}</div>
    </div>
    @endif
    @if($selectedUser->tax_number)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('tax_number') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->tax_number }}</div>
    </div>
    @endif
</div>
</div>
@endif

<!-- Account Information -->
<div class="bg-white/5 rounded-xl p-4 sm:p-6">
<h4 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    {{ translate_inc('account_information') }}
</h4>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('user_id') }}</div>
        <div class="text-white font-medium">#{{ $selectedUser->id }}</div>
    </div>
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('created_at') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->created_at->format('Y-m-d H:i') }}</div>
    </div>
    @if($selectedUser->last_login)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('last_login') }}</div>
        <div class="text-white font-medium">{{ $selectedUser->last_login->format('Y-m-d H:i') }}</div>
    </div>
    @endif
    @if($selectedUser->email_verified_at)
    <div>
        <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('email_verified') }}</div>
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-green-400 font-medium">{{ translate_inc('verified') }}</span>
        </div>
    </div>
    @endif
</div>
</div>

</div>

<!-- Footer Actions -->
<div class="flex items-center justify-end gap-3 px-4 sm:px-8 py-4 border-t border-white/20 bg-slate-900/50 flex-shrink-0">
<button wire:click="closeModals" 
class="px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all">
{{ translate_inc('close') }}
</button>
</div>
</div>
</div>
</div>
@endif

<!-- Delete Confirmation Modal -->
@if($showDeleteModal && $selectedUser)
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
    <h3 class="text-xl sm:text-2xl font-black text-white">{{ translate_inc('remove_user') }}</h3>
    <p class="text-white/60 text-sm sm:text-base mt-1">{{ translate_inc('action_cannot_be_undone') }}</p>
</div>
</div>

<div class="bg-white/5 rounded-lg sm:rounded-xl p-3 sm:p-4 mb-4 sm:mb-6">
<p class="text-white text-sm sm:text-base">
    {{ translate_inc('remove_user_from_organization') }} 
    <span class="font-bold">{{ $selectedUser->name ??'' }}</span>
    {{ translate_inc('from') }} 
    <span class="font-bold">{{ $organization->name['ar'] ?? $organization->name['en'] }}</span>?
</p>
</div>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4">
<button wire:click="closeModals" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all order-2 sm:order-1">
{{ translate_inc('cancel') }}
</button>
<button wire:click="delete" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base shadow-lg transition-all transform hover:scale-105 order-1 sm:order-2">
{{ translate_inc('remove_user') }}
</button>
</div>
</div>
</div>
</div>
</div>
@endif
</div>