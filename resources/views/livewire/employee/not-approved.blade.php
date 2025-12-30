<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('organization_details') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('approval_status') }}</p>
            </div>
            <div class="text-6xl">🏢</div>
        </div>
    </div>

    @if($organization)
        <!-- Status Banner -->
        <div class="mb-6">
            @if($organization->status === 'pending')
                <div class="bg-yellow-500/20 border-2 border-yellow-500 rounded-2xl p-6 backdrop-blur-lg">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">⏳</div>
                        <div>
                            <h3 class="text-2xl font-bold text-yellow-300 mb-1">{{ translate_inc('pending_approval') }}</h3>
                            <p class="text-yellow-100">{{ translate_inc('your_organization_is_under_review') }}</p>
                        </div>
                    </div>
                </div>
            @elseif($organization->status === 'approved')
                <div class="bg-green-500/20 border-2 border-green-500 rounded-2xl p-6 backdrop-blur-lg">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">✅</div>
                        <div>
                            <h3 class="text-2xl font-bold text-green-300 mb-1">{{ translate_inc('approved') }}</h3>
                            <p class="text-green-100">{{ translate_inc('your_organization_has_been_approved') }}</p>
                        </div>
                    </div>
                </div>
            @elseif($organization->status === 'rejected')
                <div class="bg-red-500/20 border-2 border-red-500 rounded-2xl p-6 backdrop-blur-lg">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">❌</div>
                        <div>
                            <h3 class="text-2xl font-bold text-red-300 mb-1">{{ translate_inc('rejected') }}</h3>
                            <p class="text-red-100">{{ translate_inc('your_organization_has_been_rejected') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Organization Details Card -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-2xl">
            <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                <span>🏢</span>
                {{ translate_inc('organization_information') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Organization Name -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('organization_name') }}</label>
                    <p class="text-xl font-semibold text-white">
                        @php
                            $names = localize($organization->name);
                            echo $names  ?? '';
                        @endphp
                    </p>
                </div>

                <!-- Organization Number -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('organization_number') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $organization->organization_number }}</p>
                </div>

                <!-- Type -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('type') }}</label>
                    <p class="text-xl font-semibold text-white capitalize">{{ $organization->type }}</p>
                </div>

                <!-- Email -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('email') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $organization->email }}</p>
                </div>

                <!-- Phone -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('phone') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $organization->phone }}</p>
                </div>

                <!-- Tax Number -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('tax_number') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $organization->tax_number }}</p>
                </div>

                <!-- Description -->
                @if($organization->description)
                <div class="bg-slate-700/30 rounded-xl p-5 md:col-span-2">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('description') }}</label>
                    <p class="text-lg text-white">
                        @php
                            $descriptions = localize($organization->description);
                            echo $descriptions    ?? '';
                        @endphp
                    </p>
                </div>
                @endif

                <!-- Address -->
                @if($organization->address)
                <div class="bg-slate-700/30 rounded-xl p-5 md:col-span-2">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('address') }}</label>
                    <p class="text-lg text-white">{{ $organization->address }}</p>
                </div>
                @endif

                <!-- Created At -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('created_at') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $organization->created_at->format('Y-m-d H:i') }}</p>
                </div>

                <!-- Updated At -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('updated_at') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $organization->updated_at->format('Y-m-d H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- User Details Card -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-2xl mt-6">
            <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                <span>👤</span>
                {{ translate_inc('your_information') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('name') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $user->name }}</p>
                </div>

                <!-- Employee Number -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('employee_number') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $user->number }}</p>
                </div>

                <!-- Email -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('email') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $user->email }}</p>
                </div>

                <!-- Phone -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('phone') }}</label>
                    <p class="text-xl font-semibold text-white">{{ $user->phone }}</p>
                </div>

                <!-- Role -->
                <div class="bg-slate-700/30 rounded-xl p-5">
                    <label class="text-sm text-gray-400 mb-2 block">{{ translate_inc('role') }}</label>
                    <p class="text-xl font-semibold text-white capitalize">{{ $user->role }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        {{-- <div class="mt-6 flex gap-4">
            <a href="{{ route('employee.dashboard') }}" 
                class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                {{ translate_inc('back_to_dashboard') }}
            </a>
            
            @if($organization->status === 'pending')
                <button wire:click="refreshStatus" 
                    class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                    {{ translate_inc('refresh_status') }}
                </button>
            @endif
        </div> --}}

    @else
        <!-- No Organization Found -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-12 shadow-2xl text-center">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ translate_inc('no_organization_found') }}</h3>
            <p class="text-xl text-gray-300">{{ translate_inc('you_are_not_associated_with_any_organization') }}</p>
        </div>
    @endif

</div