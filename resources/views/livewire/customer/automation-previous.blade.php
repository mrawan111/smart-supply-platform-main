<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
        <div class="max-w-7xl mx-auto">
            
            <!-- Flash Messages Component -->
            <x-flash-messages />
            
            <!-- Navigation Bar Component -->
            <x-navigation-bar 
                :currentRoute="'customer.automation-request.previous'"
                :showAutomationHistory="true"
            />
            
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-white mb-6 text-center">
                    📊 {{ translate_inc('automation_history') }}
                </h1>
                
                <!-- Statistics Cards -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach($this->getStatisticsCards() as $card)
                    <div class="{{ $card['bgColor'] }} backdrop-blur-lg rounded-xl p-4 border {{ $card['borderColor'] }}">
                        <div class="{{ $card['textColor'] }} text-sm mb-1">{{ $card['label'] }}</div>
                        <div class="text-3xl font-bold {{ $card['valueColor'] }}">{{ $card['value'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Filters Section -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 mb-6">
                <div class="grid md:grid-cols-4 gap-4">
                    <!-- Search Input -->
                    <div class="md:col-span-2">
                        <div class="relative">
                            <input type="text" 
                                   wire:model.live.debounce.500ms="searchTerm"
                                   placeholder="{{ translate_inc('search_products') }}..." 
                                   class="w-full px-4 py-3 pl-10 bg-white/10 border border-white/20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <svg class="w-5 h-5 absolute left-3 top-3.5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Status Filter -->
                    <div>
                        <select wire:model.live="statusFilter" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            @foreach($this->getStatusOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Type Filter -->
                    <div>
                        <select wire:model.live="typeFilter" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            @foreach($this->getTypeOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- Sort Options -->
                <div class="mt-4 flex items-center gap-3">
                    <span class="text-blue-200 text-sm">{{ translate_inc('sort_by') }}:</span>
                    <div class="flex gap-2">
                        @foreach($this->getSortOptions() as $value => $label)
                        <button wire:click="$set('sortBy', '{{ $value }}')" 
                                class="px-3 py-1.5 rounded-lg text-sm transition-colors {{ $sortBy === $value ? 'bg-pink-500 text-white' : 'bg-white/10 text-blue-200 hover:bg-white/20' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Alerts List -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                @if($this->alerts->count() > 0)
                <div class="space-y-4">
                    @foreach($this->alerts as $alert)
                    <x-alert-card :alert="$alert" />
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-6">
                    {{ $this->alerts->links() }}
                </div>
                @else
                <!-- Empty State -->
                <x-empty-state 
                    :icon="'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'"
                    :title="translate_inc('no_automation_alerts_found')"
                    :description="translate_inc('create_your_first_automation')"
                    :actionText="translate_inc('create_automation')"
                    :actionRoute="route('customer.automation-request')"
                />
                @endif
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    @if($showDetailsModal && $selectedAlert)
    <x-alert-details-modal 
        :alert="$selectedAlert"
        :show="$showDetailsModal"
        wire:click="closeDetailsModal"
    />
    @endif

    <!-- JavaScript -->
    @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            // Auto-dismiss flash messages
            setTimeout(() => {
                const flashMessages = document.querySelectorAll('.animate-fade-in');
                flashMessages.forEach(msg => {
                    msg.style.transition = 'opacity 0.5s ease-out';
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 500);
                });
            }, 5000);
        });
    </script>
    @endpush

    <!-- Styles -->
    @push('styles')
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
        
        /* Smooth transitions for filter changes */
        .filter-transition {
            transition: all 0.3s ease;
        }
    </style>
    @endpush
</div>