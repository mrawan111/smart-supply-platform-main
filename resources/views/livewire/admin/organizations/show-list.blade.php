<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
        <div class=" space-y-4 sm:space-y-6">
{{-- max-w-7xl mx-auto --}}
            <!-- Header Section -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 shadow-2xl">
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
                            <div class="h-16 w-16 sm:h-20 sm:w-20 lg:h-24 lg:w-24 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-4xl sm:text-5xl lg:text-6xl shadow-2xl">
                                🏢
                            </div>
                            <div>
                                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-1 tracking-tight">
                                    {{ localize($organization->name) }}

                                       (  {{   $organization->organization_number??'' }}) 
                                </h1>
                                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                    <span class="px-3 py-1 rounded-lg text-xs sm:text-sm font-bold
                                        @if($organization->status === 'approved') bg-green-500/30 text-green-100
                                        @elseif($organization->status === 'pending') bg-yellow-500/30 text-yellow-100
                                        @else bg-red-500/30 text-red-100 @endif">
                                        {{ ucfirst($organization->status) }}
                                    </span>
                                    <span class="px-3 py-1 rounded-lg text-xs sm:text-sm font-bold bg-white/20 text-white">
                                        {{ ucfirst($organization->type) }}
                                    </span>
                                    <span class="text-white/60 text-xs sm:text-sm">
                                        {{ translate_inc('Member since') }}: {{ $organization->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                <!-- Total Branches -->
                <div class="bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-white/20 hover:bg-white/15 transition-all cursor-pointer"
                     wire:click="setActiveTab('branches')">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-blue-500/20 flex items-center justify-center text-lg sm:text-xl">
                            🏢
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white/60 text-xs">{{ translate_inc('Branches') }}</div>
                            <div class="text-white font-black text-xl sm:text-2xl">{{ $totalBranches }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-green-400">{{ $activeBranches }} {{ translate_inc('active') }}</span>
                        <span class="text-white/40">•</span>
                        <span class="text-gray-400">{{ $inactiveBranches }} {{ translate_inc('inactive') }}</span>
                    </div>
                </div>

                <!-- Total Users -->
                <div class="bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-white/20 hover:bg-white/15 transition-all cursor-pointer"
                     wire:click="setActiveTab('users')">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-purple-500/20 flex items-center justify-center text-lg sm:text-xl">
                            👥
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white/60 text-xs">{{ translate_inc('Users') }}</div>
                            <div class="text-white font-black text-xl sm:text-2xl">{{ $totalUsers }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-green-400">{{ $activeUsers }} {{ translate_inc('active') }}</span>
                    </div>
                </div>

                <!-- Products -->
                <div class="bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-white/20 hover:bg-white/15 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-pink-500/20 flex items-center justify-center text-lg sm:text-xl">
                            📦
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white/60 text-xs">{{ translate_inc('Products') }}</div>
                            <div class="text-white font-black text-xl sm:text-2xl">{{ $totalProducts }}</div>
                        </div>
                    </div>
                </div>

                <!-- Reviews -->
                <div class="bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-white/20 hover:bg-white/15 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-yellow-500/20 flex items-center justify-center text-lg sm:text-xl">
                            ⭐
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white/60 text-xs">{{ translate_inc('Reviews') }}</div>
                            <div class="text-white font-black text-xl sm:text-2xl">{{ $totalReviews }}</div>
                        </div>
                    </div>
                    <div class="text-xs text-yellow-400">
                        {{ number_format($averageRating, 1) }}/5.0 {{ translate_inc('rating') }}
                    </div>
                </div>

                <!-- Policies -->
                <div class="bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-white/20 hover:bg-white/15 transition-all cursor-pointer"
                     wire:click="setActiveTab('policies')">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-green-500/20 flex items-center justify-center text-lg sm:text-xl">
                            📋
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white/60 text-xs">{{ translate_inc('Policies') }}</div>
                            <div class="text-white font-black text-xl sm:text-2xl">{{ $totalPolicies }}</div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="bg-white/10 backdrop-blur-2xl rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-white/20 hover:bg-white/15 transition-all cursor-pointer"
                     wire:click="setActiveTab('social')">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-cyan-500/20 flex items-center justify-center text-lg sm:text-xl">
                            🌐
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-white/60 text-xs">{{ translate_inc('Social Media') }}</div>
                            <div class="text-white font-black text-xl sm:text-2xl">{{ $socialMediaCount }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden">
                <div class="flex overflow-x-auto scrollbar-hide">
                    <button wire:click="setActiveTab('overview')" 
                        class="flex-1 min-w-max px-4 sm:px-6 py-3 sm:py-4 font-bold text-sm sm:text-base transition-all
                        {{ $activeTab === 'overview' ? 'bg-white/20 text-white border-b-4 border-blue-400' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                        {{ translate_inc('Overview') }}
                    </button>
                    <button wire:click="setActiveTab('branches')" 
                        class="flex-1 min-w-max px-4 sm:px-6 py-3 sm:py-4 font-bold text-sm sm:text-base transition-all
                        {{ $activeTab === 'branches' ? 'bg-white/20 text-white border-b-4 border-blue-400' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                        {{ translate_inc('Branches') }} ({{ $totalBranches }})
                    </button>
                    <button wire:click="setActiveTab('users')" 
                        class="flex-1 min-w-max px-4 sm:px-6 py-3 sm:py-4 font-bold text-sm sm:text-base transition-all
                        {{ $activeTab === 'users' ? 'bg-white/20 text-white border-b-4 border-blue-400' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                        {{ translate_inc('Users') }} ({{ $totalUsers }})
                    </button>
                    <button wire:click="setActiveTab('policies')" 
                        class="flex-1 min-w-max px-4 sm:px-6 py-3 sm:py-4 font-bold text-sm sm:text-base transition-all
                        {{ $activeTab === 'policies' ? 'bg-white/20 text-white border-b-4 border-blue-400' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                        {{ translate_inc('Policies') }} ({{ $totalPolicies }})
                    </button>
                    <button wire:click="setActiveTab('social')" 
                        class="flex-1 min-w-max px-4 sm:px-6 py-3 sm:py-4 font-bold text-sm sm:text-base transition-all
                        {{ $activeTab === 'social' ? 'bg-white/20 text-white border-b-4 border-blue-400' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                        {{ translate_inc('Social Media') }} ({{ $socialMediaCount }})
                    </button>
                </div>
            </div>

            <!-- Loading Indicator -->
            <div wire:loading class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/20">
                    <div class="flex items-center gap-3">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white"></div>
                        <span class="text-white font-bold">{{ translate_inc('Loading...') }}</span>
                    </div>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="space-y-4 sm:space-y-6">

                <!-- Overview Tab -->
                @if($activeTab === 'overview')
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                    <!-- Basic Information -->
                    <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-white/20">
                        <h3 class="text-white font-black text-xl sm:text-2xl mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ translate_inc('Basic Information') }}
                        </h3>
                        <div class="space-y-4">
                            @if($organization->description)
                            <div>
                                <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Description') }}</div>
                                <div class="text-white/90 text-sm leading-relaxed">{{ localize($organization->description) }}</div>
                            </div>
                            @endif
                            @if($organization->email)
                            <div>
                                <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Email') }}</div>
                                <div class="flex items-center gap-2 text-white font-medium">
                                    <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <a href="mailto:{{ $organization->email }}" class="hover:text-blue-300 transition-colors">
                                        {{ $organization->email }}
                                    </a>
                                </div>
                            </div>
                            @endif
                            @if($organization->phone)
                            <div>
                                <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Phone') }}</div>
                                <div class="flex items-center gap-2 text-white font-medium">
                                    <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <a href="tel:{{ $organization->phone }}" class="hover:text-blue-300 transition-colors">
                                        {{ $organization->phone }}
                                    </a>
                                </div>
                            </div>
                            @endif
                            @if($organization->address)
                            <div>
                                <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Address') }}</div>
                                <div class="flex items-start gap-2 text-white font-medium">
                                    <svg class="w-4 h-4 text-white/60 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    </svg>
                                    {{ $organization->address }}
                                </div>
                            </div>
                            @endif
                            @if($organization->tax_number)
                            <div>
                                <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Tax Number') }}</div>
                                <div class="text-white font-medium">{{ $organization->tax_number }}</div>
                            </div>
                            @endif
                            @if($organization->website)
                            <div>
                                <div class="text-white/60 text-xs uppercase tracking-wider mb-1">{{ translate_inc('Website') }}</div>
                                <div class="flex items-center gap-2 text-white font-medium">
                                    <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                    </svg>
                                    <a href="{{ $organization->website }}" target="_blank" class="hover:text-blue-300 transition-colors">
                                        {{ $organization->website }}
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Owner Information -->
                    @if($organization->owner)
                    <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-white/20">
                        <h3 class="text-white font-black text-xl sm:text-2xl mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ translate_inc('Owner Information') }}
                        </h3>
                        <div class="flex items-center gap-4 mb-4">
                            @if($organization->owner->avatar)
                                <img src="{{ url_storage($organization->owner->avatar) }}" 
                                     alt="{{ $organization->owner->name }}"
                                     class="h-16 w-16 rounded-2xl object-cover">
                            @else
                                <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-2xl">
                                    {{ substr($organization->owner->name ?? 'U', 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-1">
                                <div class="text-white font-bold text-lg">{{ $organization->owner->name }}</div>
                                <div class="text-white/60 text-sm">{{ $organization->owner->email }}</div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            @if($organization->owner->phone)
                            <div class="flex items-center gap-2 text-white/80 text-sm">
                                <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                {{ $organization->owner->phone }}
                            </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-lg text-xs font-bold
                                    @if($organization->owner->status === 'active') bg-green-500/20 text-green-300
                                    @else bg-gray-500/20 text-gray-300 @endif">
                                    {{ ucfirst($organization->owner->status) }}
                                </span>
                                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-blue-500/20 text-blue-300">
                                    {{ ucfirst($organization->owner->role) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Branches Tab -->
                @if($activeTab === 'branches')
                <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-white/20">
                        <h3 class="text-white font-black text-xl sm:text-2xl flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            {{ translate_inc('Branches List') }}
                        </h3>
                    </div>
                    <div class="divide-y divide-white/10">
                        @forelse($organization->branches as $branch)
                        <div class="p-4 sm:p-6 hover:bg-white/5 transition-colors">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <h4 class="text-white font-bold text-base">{{ localize($branch->name) }} ({{ $branch->branche_number??'' }})</h4>
                                        <span class="px-2 py-1 rounded text-xs font-bold
                                            @if($branch->status === 'active') bg-green-500/20 text-green-300
                                            @else bg-gray-500/20 text-gray-300 @endif">
                                            {{ ucfirst($branch->status) }}
                                        </span>
                                    </div>
                                    <div class="space-y-1">
                                        @if($branch->city)
                                        <div class="flex items-center gap-2 text-white/60 text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            </svg>
                                            {{ $branch->city }}{{ $branch->state ? ', ' . $branch->state : '' }}
                                        </div>
                                        @endif
                                        @if($branch->phone)
                                        <div class="flex items-center gap-2 text-white/60 text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            {{ $branch->phone }}
                                        </div>
                                        @endif
                                        @if($branch->manager)
                                        <div class="flex items-center gap-2 text-white/60 text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            {{ $branch->manager->name }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <div class="text-white/40 text-lg">{{ translate_inc('No branches found') }}</div>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endif

                <!-- Users Tab -->
                @if($activeTab === 'users')
                <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-white/20">
                        <h3 class="text-white font-black text-xl sm:text-2xl flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            {{ translate_inc('Users List') }}
                        </h3>
                    </div>
                    <div class="divide-y divide-white/10">
                        @forelse($organization->organizationUsers as $orgUser)
                        <div class="p-4 sm:p-6 hover:bg-white/5 transition-colors">
                            <div class="flex items-center gap-4">
                                @if($orgUser->user->avatar)
                                    <img src="{{ url_storage($orgUser->user->avatar) }}" 
                                         alt="{{ $orgUser->user->name }}"
                                         class="h-12 w-12 rounded-xl object-cover flex-shrink-0">
                                @else
                                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                                        {{ substr($orgUser->user->name ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <h4 class="text-white font-bold">{{ $orgUser->user->name }} ({{ $orgUser->user->number  }})</h4>
                                        <span class="px-2 py-1 rounded text-xs font-bold
                                            @if($orgUser->user->role === 'admin') bg-red-500/20 text-red-300
                                            @elseif($orgUser->user->role === 'owner') bg-purple-500/20 text-purple-300
                                            @elseif($orgUser->user->role === 'manager') bg-blue-500/20 text-blue-300
                                            @else bg-gray-500/20 text-gray-300 @endif">
                                            {{ ucfirst($orgUser->user->role) }}
                                        </span>
                                        <span class="px-2 py-1 rounded text-xs font-bold
                                            @if($orgUser->status === 'active') bg-green-500/20 text-green-300
                                            @elseif($orgUser->status === 'pending') bg-yellow-500/20 text-yellow-300
                                            @else bg-gray-500/20 text-gray-300 @endif">
                                            {{ ucfirst($orgUser->status) }}
                                        </span>
                                    </div>
                                    <div class="text-white/60 text-sm">{{ $orgUser->user->email }}</div>
                                    @if($orgUser->branch)
                                    <div class="text-white/60 text-xs mt-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        {{ translate_inc('Branch') }}: {{ localize($orgUser->branch->name) }} ({{ $orgUser->branch->branche_number }})
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <div class="text-white/40 text-lg">{{ translate_inc('No users found') }}</div>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endif

                <!-- Policies Tab -->
                @if($activeTab === 'policies')
                <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-white/20">
                        <h3 class="text-white font-black text-xl sm:text-2xl flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            {{ translate_inc('Policies List') }}
                        </h3>
                    </div>
                    <div class="divide-y divide-white/10">
                        @forelse($organization->policies as $policy)
                        <div class="p-4 sm:p-6 hover:bg-white/5 transition-colors">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <h4 class="text-white font-bold text-base mb-2">{{ localize($policy->title) }}</h4>
                                    @if($policy->content)
                                    <p class="text-white/60 text-sm mb-3 leading-relaxed">{{ Str::limit(localize($policy->content), 200) }}</p>
                                    @endif
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-blue-500/20 text-blue-300">
                                            {{ ucfirst($policy->type) }}
                                        </span>
                                        @if($policy->is_active)
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-green-500/20 text-green-300">
                                            {{ translate_inc('Active') }}
                                        </span>
                                        @else
                                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-gray-500/20 text-gray-300">
                                            {{ translate_inc('Inactive') }}
                                        </span>
                                        @endif
                                        @if($policy->effective_date)
                                        <span class="text-white/40 text-xs">
                                            {{ translate_inc('Effective') }}: {{ $policy->effective_date->format('M d, Y') }}
                                        </span>
                                        @endif
                                        <span class="text-white/40 text-xs">
                                            {{ $policy->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <div class="text-white/40 text-lg">{{ translate_inc('No policies found') }}</div>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endif

                <!-- Social Media Tab -->
                @if($activeTab === 'social')
                <div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/20 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-white/20">
                        <h3 class="text-white font-black text-xl sm:text-2xl flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                            {{ translate_inc('Social Media Links') }}
                        </h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 p-4 sm:p-6">
                        @forelse($organization->socialMedia as $social)
                        <a href="{{ $social->url }}" target="_blank" 
                            class="flex items-center gap-3 p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/10 transition-all group">
                            <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center flex-shrink-0">
                                @switch($social->platform)
                                    @case('facebook')
                                        <span class="text-2xl">📘</span>
                                        @break
                                    @case('twitter')
                                        <span class="text-2xl">🐦</span>
                                        @break
                                    @case('instagram')
                                        <span class="text-2xl">📷</span>
                                        @break
                                    @case('linkedin')
                                        <span class="text-2xl">💼</span>
                                        @break
                                    @case('youtube')
                                        <span class="text-2xl">🎥</span>
                                        @break
                                    @case('tiktok')
                                        <span class="text-2xl">🎵</span>
                                        @break
                                    @case('snapchat')
                                        <span class="text-2xl">👻</span>
                                        @break
                                    @case('whatsapp')
                                        <span class="text-2xl">💬</span>
                                        @break
                                    @default
                                        <span class="text-2xl">🌐</span>
                                @endswitch
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-white font-bold capitalize mb-1">{{ $social->platform }}</div>
                                <div class="text-white/60 text-sm truncate group-hover:text-blue-300 transition-colors">
                                    {{ Str::limit($social->url, 30) }}
                                </div>
                                @if($social->followers_count)
                                <div class="text-white/40 text-xs mt-1">
                                    {{ number_format($social->followers_count) }} {{ translate_inc('followers') }}
                                </div>
                                @endif
                            </div>
                            <svg class="w-5 h-5 text-white/40 group-hover:text-white group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                        @empty
                        <div class="col-span-full p-8 text-center">
                            <div class="text-6xl mb-4">🌐</div>
                            <div class="text-white/40 text-lg font-bold mb-2">{{ translate_inc('No social media links found') }}</div>
                            <div class="text-white/30 text-sm">{{ translate_inc('Add social media links to connect with customers') }}</div>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endif

            </div>

        </div>
    </main>
</div>