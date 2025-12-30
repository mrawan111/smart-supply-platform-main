<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    @php
        $title = is_string($job->title) ? json_decode($job->title, true) : $job->title;
        $orgName = is_string($job->organization->name) ? json_decode($job->organization->name, true) : $job->organization->name;
    @endphp

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('admin.jobs') }}" 
            class="inline-flex items-center gap-2 bg-slate-800/40 hover:bg-slate-700/50 backdrop-blur-lg text-white px-6 py-3 rounded-xl transition duration-300 shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            {{ translate_inc('back_to_jobs') }}
        </a>
    </div>

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-4xl font-bold text-white">{{ localize($title) }}</h1>
                    <span class="bg-white/20 text-white px-4 py-2 rounded-full text-sm font-medium">
                        📨 {{ translate_inc('applications') }}
                    </span>
                </div>
                <p class="text-xl text-white/90 mb-2">🏢 {{ localize($orgName) }}</p>
                @if($job->branch)
                    <p class="text-lg text-white/80">📍 {{ localize($job->branch->name) }}</p>
                @endif
            </div>
            <div class="text-6xl">📋</div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-8">
        <div class="bg-indigo-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-indigo-500/30">
            <div class="text-4xl font-bold text-indigo-300 mb-2">{{ $statusStats['total'] }}</div>
            <div class="text-indigo-200 font-semibold">{{ translate_inc('total') }}</div>
        </div>
        <div class="bg-yellow-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-yellow-500/30">
            <div class="text-4xl font-bold text-yellow-300 mb-2">{{ $statusStats['pending'] }}</div>
            <div class="text-yellow-200 font-semibold">{{ translate_inc('pending') }}</div>
        </div>
        <div class="bg-blue-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-blue-500/30">
            <div class="text-4xl font-bold text-blue-300 mb-2">{{ $statusStats['reviewing'] }}</div>
            <div class="text-blue-200 font-semibold">{{ translate_inc('reviewing') }}</div>
        </div>
        <div class="bg-purple-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-purple-500/30">
            <div class="text-4xl font-bold text-purple-300 mb-2">{{ $statusStats['shortlisted'] }}</div>
            <div class="text-purple-200 font-semibold">{{ translate_inc('shortlisted') }}</div>
        </div>
        <div class="bg-cyan-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-cyan-500/30">
            <div class="text-4xl font-bold text-cyan-300 mb-2">{{ $statusStats['interview'] }}</div>
            <div class="text-cyan-200 font-semibold">{{ translate_inc('interview') }}</div>
        </div>
        <div class="bg-green-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-green-500/30">
            <div class="text-4xl font-bold text-green-300 mb-2">{{ $statusStats['accepted'] }}</div>
            <div class="text-green-200 font-semibold">{{ translate_inc('accepted') }}</div>
        </div>
        <div class="bg-red-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-red-500/30">
            <div class="text-4xl font-bold text-red-300 mb-2">{{ $statusStats['rejected'] }}</div>
            <div class="text-red-200 font-semibold">{{ translate_inc('rejected') }}</div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_applicants') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Status Filter -->
            <div>
                <select wire:model.live="filter_status" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_status') }}</option>
                    <option value="pending">{{ translate_inc('pending') }}</option>
                    <option value="reviewing">{{ translate_inc('reviewing') }}</option>
                    <option value="shortlisted">{{ translate_inc('shortlisted') }}</option>
                    <option value="interview">{{ translate_inc('interview') }}</option>
                    <option value="accepted">{{ translate_inc('accepted') }}</option>
                    <option value="rejected">{{ translate_inc('rejected') }}</option>
                </select>
            </div>

            <!-- Date From -->
            <div>
                <input wire:model.live="filter_date_from" type="date" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Date To -->
            <div>
                <input wire:model.live="filter_date_to" type="date" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <button wire:click="exportApplications" 
                class="bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ translate_inc('export_applications') }}
            </button>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mt-4 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('message') }}
            </div>
        @endif
    </div>

    <!-- Applications List -->
    <div class="space-y-4">
        @forelse($applications as $application)
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                <div class="flex items-start justify-between">
                    <!-- Applicant Info -->
                    <div class="flex-1">
                        <!-- Name and Status -->
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-2xl font-bold text-white">{{ $application->user->name }}</h3>
                            
                            @php
                                $statusColors = [
                                    'pending' => ['bg' => 'bg-yellow-500/20', 'text' => 'text-yellow-300', 'icon' => '⏳'],
                                    'reviewing' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300', 'icon' => '👀'],
                                    'shortlisted' => ['bg' => 'bg-purple-500/20', 'text' => 'text-purple-300', 'icon' => '⭐'],
                                    'interview' => ['bg' => 'bg-cyan-500/20', 'text' => 'text-cyan-300', 'icon' => '🎤'],
                                    'accepted' => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300', 'icon' => '✅'],
                                    'rejected' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300', 'icon' => '❌'],
                                ];
                                $status = $statusColors[$application->status] ?? $statusColors['pending'];
                            @endphp
                            
                            <span class="{{ $status['bg'] }} {{ $status['text'] }} px-3 py-1 rounded-full text-sm font-medium">
                                {{ $status['icon'] }} {{ translate_inc($application->status) }}
                            </span>
                        </div>

                        <!-- Contact Info -->
                        <div class="flex flex-wrap gap-4 mb-3 text-base">
                            <span class="text-cyan-400 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                {{ $application->user->email }}
                            </span>
                            @if($application->user->phone)
                                <span class="text-teal-400 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ $application->user->phone }}
                                </span>
                            @endif
                        </div>

                        <!-- Application Date and CV -->
                        <div class="flex flex-wrap gap-4 mb-3 text-sm">
                            <span class="text-gray-400">
                                📅 {{ translate_inc('applied_on') }}: {{ $application->created_at->format('Y-m-d H:i') }}
                            </span>
                            @if($application->cv_path)
                                <a href="{{ Storage::url($application->cv_path) }}" target="_blank" 
                                    class="text-blue-400 hover:text-blue-300 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ translate_inc('download_cv') }}
                                </a>
                            @endif
                        </div>

                        <!-- Cover Letter Preview -->
                        @if($application->cover_letter)
                            <div class="bg-slate-700/30 rounded-xl p-4 mt-3">
                                <p class="text-slate-300 text-sm line-clamp-2">
                                    <strong>{{ translate_inc('cover_letter') }}:</strong> {{ $application->cover_letter }}
                                </p>
                            </div>
                        @endif

                        <!-- Admin Notes -->
                        @if($application->admin_notes)
                            <div class="bg-orange-500/10 border border-orange-500/30 rounded-xl p-4 mt-3">
                                <p class="text-orange-300 text-sm">
                                    <strong>📝 {{ translate_inc('admin_notes') }}:</strong> {{ $application->admin_notes }}
                                </p>
                            </div>
                        @endif

                        <!-- Quick Status Actions -->
                        <div class="flex flex-wrap gap-2 mt-4">
                            @if($application->status !== 'reviewing')
                                <button wire:click="quickUpdateStatus({{ $application->id }}, 'reviewing')" 
                                    class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-3 py-1 rounded-lg text-sm transition duration-300">
                                    👀 {{ translate_inc('reviewing') }}
                                </button>
                            @endif
                            @if($application->status !== 'shortlisted')
                                <button wire:click="quickUpdateStatus({{ $application->id }}, 'shortlisted')" 
                                    class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-3 py-1 rounded-lg text-sm transition duration-300">
                                    ⭐ {{ translate_inc('shortlisted') }}
                                </button>
                            @endif
                            @if($application->status !== 'interview')
                                <button wire:click="quickUpdateStatus({{ $application->id }}, 'interview')" 
                                    class="bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 px-3 py-1 rounded-lg text-sm transition duration-300">
                                    🎤 {{ translate_inc('interview') }}
                                </button>
                            @endif
                            @if($application->status !== 'accepted')
                                <button wire:click="quickUpdateStatus({{ $application->id }}, 'accepted')" 
                                    class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-3 py-1 rounded-lg text-sm transition duration-300">
                                    ✅ {{ translate_inc('accepted') }}
                                </button>
                            @endif
                            @if($application->status !== 'rejected')
                                <button wire:click="quickUpdateStatus({{ $application->id }}, 'rejected')" 
                                    class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-1 rounded-lg text-sm transition duration-300">
                                    ❌ {{ translate_inc('rejected') }}
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-2 ml-4">
                        <!-- View Details -->
                        <button wire:click="viewDetails({{ $application->id }})" 
                            class="bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            {{ translate_inc('view') }}
                        </button>

                        <!-- Update Status -->
                        <button wire:click="openStatusModal({{ $application->id }})" 
                            class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            {{ translate_inc('update_status') }}
                        </button>

                        <!-- Delete -->
                        <button wire:click="deleteApplication({{ $application->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2 whitespace-nowrap">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            {{ translate_inc('delete') }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_applications_found') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    </div>

    <!-- View Details Modal -->
    @if($showDetailsModal && $selectedApplication)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('application_details') }}</h3>
                    <button wire:click="closeDetailsModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Application Information -->
                <div class="space-y-6">
                    <!-- Applicant Info -->
                    <div class="bg-slate-700/50 rounded-2xl p-6">
                        <h4 class="text-2xl font-bold text-white mb-4">👤 {{ translate_inc('applicant_information') }}</h4>
                        <div class="grid grid-cols-2 gap-4 text-lg">
                            <div><strong class="text-gray-400">{{ translate_inc('name') }}:</strong> <span class="text-white">{{ $selectedApplication->user->name }}</span></div>
                            <div><strong class="text-gray-400">{{ translate_inc('email') }}:</strong> <span class="text-white">{{ $selectedApplication->user->email }}</span></div>
                            @if($selectedApplication->user->phone)
                                <div><strong class="text-gray-400">{{ translate_inc('phone') }}:</strong> <span class="text-white">{{ $selectedApplication->user->phone }}</span></div>
                            @endif
                            @if($selectedApplication->user->date_of_birth)
                                <div><strong class="text-gray-400">{{ translate_inc('date_of_birth') }}:</strong> <span class="text-white">{{ $selectedApplication->user->date_of_birth }}</span></div>
                            @endif
                            @if($selectedApplication->user->address)
                                <div class="col-span-2"><strong class="text-gray-400">{{ translate_inc('address') }}:</strong> <span class="text-white">{{ $selectedApplication->user->address }}</span></div>
                            @endif
                        </div>
                    </div>

                    <!-- Application Details -->
                    <div class="bg-slate-700/50 rounded-2xl p-6">
                        <h4 class="text-2xl font-bold text-white mb-4">📋 {{ translate_inc('application_details') }}</h4>
                        <div class="space-y-3">
                            <div><strong class="text-gray-400">{{ translate_inc('applied_on') }}:</strong> <span class="text-white">{{ $selectedApplication->created_at->format('Y-m-d H:i:s') }}</span></div>
                            <div>
                                <strong class="text-gray-400">{{ translate_inc('status') }}:</strong> 
                                @php
                                    $statusColors = [
                                        'pending' => ['bg' => 'bg-yellow-500/20', 'text' => 'text-yellow-300', 'icon' => '⏳'],
                                        'reviewing' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300', 'icon' => '👀'],
                                        'shortlisted' => ['bg' => 'bg-purple-500/20', 'text' => 'text-purple-300', 'icon' => '⭐'],
                                        'interview' => ['bg' => 'bg-cyan-500/20', 'text' => 'text-cyan-300', 'icon' => '🎤'],
                                        'accepted' => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300', 'icon' => '✅'],
                                        'rejected' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300', 'icon' => '❌'],
                                    ];
                                    $status = $statusColors[$selectedApplication->status] ?? $statusColors['pending'];
                                @endphp
                                <span class="{{ $status['bg'] }} {{ $status['text'] }} px-3 py-1 rounded-full text-sm font-medium inline-block">
                                    {{ $status['icon'] }} {{ translate_inc($selectedApplication->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Cover Letter -->
                    @if($selectedApplication->cover_letter)
                        <div class="bg-slate-700/50 rounded-2xl p-6">
                            <h4 class="text-2xl font-bold text-white mb-4">✉️ {{ translate_inc('cover_letter') }}</h4>
                            <p class="text-slate-300 whitespace-pre-wrap">{{ $selectedApplication->cover_letter }}</p>
                        </div>
                    @endif

                    <!-- Admin Notes -->
                    @if($selectedApplication->admin_notes)
                        <div class="bg-orange-500/10 border border-orange-500/30 rounded-2xl p-6">
                            <h4 class="text-2xl font-bold text-orange-300 mb-4">📝 {{ translate_inc('admin_notes') }}</h4>
                            <p class="text-orange-200 whitespace-pre-wrap">{{ $selectedApplication->admin_notes }}</p>
                        </div>
                    @endif

                    <!-- CV Download -->
                    @if($selectedApplication->cv_path)
                        <div class="bg-blue-500/10 border border-blue-500/30 rounded-2xl p-6">
                            <a href="{{ Storage::url($selectedApplication->cv_path) }}" target="_blank" 
                                class="flex items-center gap-3 text-blue-300 hover:text-blue-200 transition">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="text-xl font-semibold">{{ translate_inc('download_cv') }}</span>
                            </a>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <button wire:click="openStatusModal({{ $selectedApplication->id }}); closeDetailsModal()" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            ✏️ {{ translate_inc('update_status') }}
                        </button>
                        <button wire:click="closeDetailsModal" 
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('close') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Update Status Modal -->
    @if($showStatusModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('update_application_status') }}</h3>
                    <button wire:click="closeStatusModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="updateStatus">
                    <!-- Status Selection -->
                    <div class="mb-6">
                        <label class="block text-white mb-3 font-semibold text-lg">{{ translate_inc('status') }} *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center bg-yellow-500/20 hover:bg-yellow-500/30 border-2 border-yellow-500/50 rounded-xl p-4 cursor-pointer transition {{ $new_status === 'pending' ? 'ring-2 ring-yellow-400' : '' }}">
                                <input type="radio" wire:model="new_status" value="pending" class="mr-3 w-5 h-5">
                                <span class="text-yellow-300 font-semibold">⏳ {{ translate_inc('pending') }}</span>
                            </label>
                            <label class="flex items-center bg-blue-500/20 hover:bg-blue-500/30 border-2 border-blue-500/50 rounded-xl p-4 cursor-pointer transition {{ $new_status === 'reviewing' ? 'ring-2 ring-blue-400' : '' }}">
                                <input type="radio" wire:model="new_status" value="reviewing" class="mr-3 w-5 h-5">
                                <span class="text-blue-300 font-semibold">👀 {{ translate_inc('reviewing') }}</span>
                            </label>
                            <label class="flex items-center bg-purple-500/20 hover:bg-purple-500/30 border-2 border-purple-500/50 rounded-xl p-4 cursor-pointer transition {{ $new_status === 'shortlisted' ? 'ring-2 ring-purple-400' : '' }}">
                                <input type="radio" wire:model="new_status" value="shortlisted" class="mr-3 w-5 h-5">
                                <span class="text-purple-300 font-semibold">⭐ {{ translate_inc('shortlisted') }}</span>
                            </label>
                            <label class="flex items-center bg-cyan-500/20 hover:bg-cyan-500/30 border-2 border-cyan-500/50 rounded-xl p-4 cursor-pointer transition {{ $new_status === 'interview' ? 'ring-2 ring-cyan-400' : '' }}">
                                <input type="radio" wire:model="new_status" value="interview" class="mr-3 w-5 h-5">
                                <span class="text-cyan-300 font-semibold">🎤 {{ translate_inc('interview') }}</span>
                            </label>
                            <label class="flex items-center bg-green-500/20 hover:bg-green-500/30 border-2 border-green-500/50 rounded-xl p-4 cursor-pointer transition {{ $new_status === 'accepted' ? 'ring-2 ring-green-400' : '' }}">
                                <input type="radio" wire:model="new_status" value="accepted" class="mr-3 w-5 h-5">
                                <span class="text-green-300 font-semibold">✅ {{ translate_inc('accepted') }}</span>
                            </label>
                            <label class="flex items-center bg-red-500/20 hover:bg-red-500/30 border-2 border-red-500/50 rounded-xl p-4 cursor-pointer transition {{ $new_status === 'rejected' ? 'ring-2 ring-red-400' : '' }}">
                                <input type="radio" wire:model="new_status" value="rejected" class="mr-3 w-5 h-5">
                                <span class="text-red-300 font-semibold">❌ {{ translate_inc('rejected') }}</span>
                            </label>
                        </div>
                        @error('new_status') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Admin Notes -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold text-lg">{{ translate_inc('admin_notes') }}</label>
                        <textarea wire:model="admin_notes" rows="5"
                            placeholder="{{ translate_inc('add_notes_about_this_application') }}"
                            class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        @error('admin_notes') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            💾 {{ translate_inc('save_changes') }}
                        </button>
                        <button type="button" wire:click="closeStatusModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>