<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                @if($job)
                    <div class="flex items-center gap-4 mb-3">
                        <a href="{{ route('employee.jobs') }}" class="text-white/80 hover:text-white transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </a>
                        <h1 class="text-4xl font-bold text-white">{{ translate_inc('applications_for') }}: {{ localize($job->title) }}</h1>
                    </div>
                @else
                    <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('job_applications') }}</h1>
                    <p class="text-xl text-white/90">{{ translate_inc('manage_applications') }}</p>
                @endif
            </div>
            <div class="text-6xl">📋</div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 shadow-lg">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6 shadow-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm mb-1">{{ translate_inc('total_applications') }}</p>
                    <p class="text-4xl font-bold text-white">{{ $stats['total'] }}</p>
                </div>
                <div class="text-5xl">📊</div>
            </div>
        </div>

        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm mb-1">{{ translate_inc('pending') }}</p>
                    <p class="text-4xl font-bold text-yellow-400">{{ $stats['pending'] }}</p>
                </div>
                <div class="text-5xl">⏳</div>
            </div>
        </div>

        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm mb-1">{{ translate_inc('shortlisted') }}</p>
                    <p class="text-4xl font-bold text-purple-400">{{ $stats['shortlisted'] }}</p>
                </div>
                <div class="text-5xl">⭐</div>
            </div>
        </div>

        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm mb-1">{{ translate_inc('accepted') }}</p>
                    <p class="text-4xl font-bold text-green-400">{{ $stats['accepted'] }}</p>
                </div>
                <div class="text-5xl">✅</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search') }}" 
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
                    <option value="withdrawn">{{ translate_inc('withdrawn') }}</option>
                </select>
            </div>

            <!-- Experience Filter -->
            <div>
                <select wire:model.live="filter_experience" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_experience') }}</option>
                    <option value="entry">{{ translate_inc('entry_level') }} (0-2 {{ translate_inc('years') }})</option>
                    <option value="mid">{{ translate_inc('mid_level') }} (3-5 {{ translate_inc('years') }})</option>
                    <option value="senior">{{ translate_inc('senior_level') }} (6+ {{ translate_inc('years') }})</option>
                </select>
            </div>

            <!-- Export Button -->
            <div>
                <button wire:click="exportApplications" 
                    class="w-full bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    {{ translate_inc('export') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Applications List -->
    <div class="space-y-4">
        @forelse($applications as $application)
            @php
                $statusColors = [
                    'pending' => 'yellow',
                    'reviewing' => 'blue',
                    'shortlisted' => 'purple',
                    'interview' => 'indigo',
                    'accepted' => 'green',
                    'rejected' => 'red',
                    'withdrawn' => 'orange',
                ];
                $color = $statusColors[$application->status] ?? 'gray';
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                <div class="flex items-start justify-between">
                    <!-- Applicant Info -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center text-2xl">
                                👤
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-white">{{ $application->full_name }}</h3>
                                <p class="text-slate-400">{{ $application->email }}</p>
                            </div>
                            <span class="bg-{{ $color }}-500/20 text-{{ $color }}-300 px-4 py-2 rounded-full text-sm font-medium">
                                {{ translate_inc($application->status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-3">
                            <!-- Job Title -->
                            @if(!$job)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('job') }}</p>
                                    <p class="text-white font-semibold">{{ localize($application->jobOffer->title) }}</p>
                                </div>
                            @endif

                            <!-- Phone -->
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('phone') }}</p>
                                <p class="text-white font-semibold">{{ $application->phone }}</p>
                            </div>

                            <!-- Experience -->
                            @if($application->years_of_experience)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('experience') }}</p>
                                    <p class="text-white font-semibold">{{ $application->years_of_experience }} {{ translate_inc('years') }}</p>
                                </div>
                            @endif

                            <!-- Current Job -->
                            @if($application->current_job_title)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('current_position') }}</p>
                                    <p class="text-white font-semibold">{{ $application->current_job_title }}</p>
                                </div>
                            @endif

                            <!-- Expected Salary -->
                            @if($application->expected_salary)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('expected_salary') }}</p>
                                    <p class="text-white font-semibold">{{ number_format($application->expected_salary) }}</p>
                                </div>
                            @endif

                            <!-- Education -->
                            @if($application->education_level)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('education') }}</p>
                                    <p class="text-white font-semibold">{{ $application->education_level }}</p>
                                </div>
                            @endif

                            <!-- City -->
                            @if($application->city)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('location') }}</p>
                                    <p class="text-white font-semibold">{{ $application->city }}</p>
                                </div>
                            @endif

                            <!-- Applied Date -->
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('applied_date') }}</p>
                                <p class="text-white font-semibold">{{ $application->created_at->format('Y-m-d') }}</p>
                            </div>
                        </div>

                        <!-- Skills -->
                        @if($application->skills && count($application->skills) > 0)
                            <div class="mb-3">
                                <p class="text-slate-400 text-sm mb-2">{{ translate_inc('skills') }}:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($application->skills as $skill)
                                        <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Languages -->
                        @if($application->languages && count($application->languages) > 0)
                            <div>
                                <p class="text-slate-400 text-sm mb-2">{{ translate_inc('languages') }}:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($application->languages as $lang)
                                        <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm">
                                            {{ $lang['language'] }} - {{ ucfirst($lang['level']) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-2 ml-4">
                        <button wire:click="viewApplication({{ $application->id }})" 
                            class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                        
                        @if($application->cv_path)
                            <button wire:click="downloadCV({{ $application->id }})" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </button>
                        @endif
                        
                        <button wire:click="deleteApplication({{ $application->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete') }}"
                            class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">📋</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_applications') }}</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    </div>

    <!-- Application Details Modal -->
    @if($showDetailsModal && $selectedApplication)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-5xl w-full shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('application_details') }}</h3>
                    <button wire:click="closeDetailsModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <!-- Job Info -->
                    <div class="bg-slate-700/30 rounded-2xl p-6">
                        <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('job_information') }}</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('job_title') }}</p>
                                <p class="text-white font-semibold text-lg">{{ localize($selectedApplication->jobOffer->title) }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('category') }}</p>
                                <p class="text-white font-semibold">{{ localize($selectedApplication->jobOffer->jobCategory->name) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="bg-slate-700/30 rounded-2xl p-6">
                        <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('personal_info') }}</h4>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('full_name') }}</p>
                                <p class="text-white font-semibold">{{ $selectedApplication->full_name }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('email') }}</p>
                                <p class="text-white font-semibold">{{ $selectedApplication->email }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('phone') }}</p>
                                <p class="text-white font-semibold">{{ $selectedApplication->phone }}</p>
                            </div>
                            @if($selectedApplication->national_id)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('national_id') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->national_id }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->date_of_birth)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('date_of_birth') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->date_of_birth->format('Y-m-d') }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->gender)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('gender') }}</p>
                                    <p class="text-white font-semibold">{{ translate_inc($selectedApplication->gender) }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->city)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('city') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->city }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->address)
                                <div class="col-span-2">
                                    <p class="text-slate-400 text-sm">{{ translate_inc('address') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->address }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Professional Information -->
                    <div class="bg-slate-700/30 rounded-2xl p-6">
                        <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('professional_info') }}</h4>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @if($selectedApplication->years_of_experience)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('years_of_experience') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->years_of_experience }} {{ translate_inc('years') }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->current_job_title)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('current_job_title') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->current_job_title }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->current_company)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('current_company') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->current_company }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->expected_salary)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('expected_salary') }}</p>
                                    <p class="text-white font-semibold">{{ number_format($selectedApplication->expected_salary) }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->education_level)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('education_level') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->education_level }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->major)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('major') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->major }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Skills & Languages -->
                    @if(($selectedApplication->skills && count($selectedApplication->skills) > 0) || ($selectedApplication->languages && count($selectedApplication->languages) > 0))
                        <div class="bg-slate-700/30 rounded-2xl p-6">
                            <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('skills_languages') }}</h4>
                            
                            @if($selectedApplication->skills && count($selectedApplication->skills) > 0)
                                <div class="mb-4">
                                    <p class="text-slate-400 text-sm mb-2">{{ translate_inc('skills') }}:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($selectedApplication->skills as $skill)
                                            <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($selectedApplication->languages && count($selectedApplication->languages) > 0)
                                <div>
                                    <p class="text-slate-400 text-sm mb-2">{{ translate_inc('languages') }}:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($selectedApplication->languages as $lang)
                                            <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm">
                                                {{ $lang['language'] }} - {{ ucfirst($lang['level']) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Cover Letter -->
                    @if($selectedApplication->cover_letter)
                        <div class="bg-slate-700/30 rounded-2xl p-6">
                            <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('cover_letter') }}</h4>
                            <p class="text-slate-200 whitespace-pre-line">{{ $selectedApplication->cover_letter }}</p>
                        </div>
                    @endif

                    <!-- Availability & Additional Info -->
                    <div class="bg-slate-700/30 rounded-2xl p-6">
                        <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('additional_info') }}</h4>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @if($selectedApplication->available_from)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('available_from') }}</p>
                                    <p class="text-white font-semibold">{{ $selectedApplication->available_from->format('Y-m-d') }}</p>
                                </div>
                            @endif
                            @if($selectedApplication->notice_period)
                                <div>
                                    <p class="text-slate-400 text-sm">{{ translate_inc('notice_period') }}</p>
                                    <p class="text-white font-semibold">{{ translate_inc($selectedApplication->notice_period) }}</p>
                                </div>
                            @endif
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('driving_license') }}</p>
                                <p class="text-white font-semibold">{{ $selectedApplication->has_driving_license ? '✅ ' . translate_inc('yes') : '❌ ' . translate_inc('no') }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('own_car') }}</p>
                                <p class="text-white font-semibold">{{ $selectedApplication->has_own_car ? '✅ ' . translate_inc('yes') : '❌ ' . translate_inc('no') }}</p>
                            </div>
                            <div>
                                <p class="text-slate-400 text-sm">{{ translate_inc('willing_to_relocate') }}</p>
                                <p class="text-white font-semibold">{{ $selectedApplication->willing_to_relocate ? '✅ ' . translate_inc('yes') : '❌ ' . translate_inc('no') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Update Form -->
                    <div class="bg-slate-700/30 rounded-2xl p-6">
                        <h4 class="text-xl font-bold text-purple-400 mb-4">{{ translate_inc('update_status') }}</h4>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-white mb-2">{{ translate_inc('status') }}</label>
                                <select wire:model="new_status"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <option value="pending">{{ translate_inc('pending') }}</option>
                                    <option value="reviewing">{{ translate_inc('reviewing') }}</option>
                                    <option value="shortlisted">{{ translate_inc('shortlisted') }}</option>
                                    <option value="interview">{{ translate_inc('interview') }}</option>
                                    <option value="accepted">{{ translate_inc('accepted') }}</option>
                                    <option value="rejected">{{ translate_inc('rejected') }}</option>
                                    <option value="withdrawn">{{ translate_inc('withdrawn') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-white mb-2">{{ translate_inc('admin_notes') }}</label>
                                <textarea wire:model="admin_notes" rows="4"
                                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                    placeholder="{{ translate_inc('add_notes') }}"></textarea>
                            </div>

                            <div class="flex gap-3">
                                <button wire:click="updateApplicationStatus" 
                                    class="flex-1 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                                    {{ translate_inc('update_status') }}
                                </button>
                                <button wire:click="closeDetailsModal" 
                                    class="flex-1 bg-slate-600 hover:bg-slate-700 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                    {{ translate_inc('cancel') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>