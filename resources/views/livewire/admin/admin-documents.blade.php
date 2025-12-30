<div class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('documents_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_all_organization_documents') }}</p>
            </div>
            <div class="text-6xl">📁</div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-indigo-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-indigo-500/30">
            <div class="text-4xl font-bold text-indigo-300 mb-2">{{ $statistics['total'] }}</div>
            <div class="text-indigo-200 font-semibold">{{ translate_inc('total_documents') }}</div>
        </div>
        <div class="bg-yellow-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-yellow-500/30">
            <div class="text-4xl font-bold text-yellow-300 mb-2">{{ $statistics['pending'] }}</div>
            <div class="text-yellow-200 font-semibold">{{ translate_inc('pending') }}</div>
        </div>
        <div class="bg-green-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-green-500/30">
            <div class="text-4xl font-bold text-green-300 mb-2">{{ $statistics['verified'] }}</div>
            <div class="text-green-200 font-semibold">{{ translate_inc('verified') }}</div>
        </div>
        <div class="bg-red-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-red-500/30">
            <div class="text-4xl font-bold text-red-300 mb-2">{{ $statistics['rejected'] }}</div>
            <div class="text-red-200 font-semibold">{{ translate_inc('rejected') }}</div>
        </div>
        <div class="bg-orange-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-orange-500/30">
            <div class="text-4xl font-bold text-orange-300 mb-2">{{ $statistics['expiring_soon'] }}</div>
            <div class="text-orange-200 font-semibold">{{ translate_inc('expiring_soon') }}</div>
        </div>
        <div class="bg-pink-500/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl text-center border border-pink-500/30">
            <div class="text-4xl font-bold text-pink-300 mb-2">{{ $statistics['expired'] }}</div>
            <div class="text-pink-200 font-semibold">{{ translate_inc('expired') }}</div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-6 gap-4 mb-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_in_documents') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Organization Filter -->
            <div>
                <select wire:model.live="filterOrganization" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_organizations') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Type Filter -->
            <div>
                <select wire:model.live="filterType" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_types') }}</option>
                    @foreach($this->documentTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select wire:model.live="filterStatus" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_status') }}</option>
                    <option value="pending">{{ translate_inc('pending') }}</option>
                    <option value="verified">{{ translate_inc('verified') }}</option>
                    <option value="rejected">{{ translate_inc('rejected') }}</option>
                </select>
            </div>

            <!-- Expiring Filter -->
            <div>
                <label class="flex items-center justify-center h-full bg-slate-700/50 border border-slate-600 rounded-xl px-4 py-3 cursor-pointer hover:bg-slate-700/70 transition">
                    <input type="checkbox" wire:model.live="filterExpiring" class="mr-2 w-5 h-5">
                    <span class="text-white font-semibold">{{ translate_inc('expiring_soon') }}</span>
                </label>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <button wire:click="openModal" 
                class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ translate_inc('add_new_document') }}
            </button>
        </div>

        <!-- Messages -->
        @if (session()->has('message'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mt-4 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('message') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mt-4 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Documents List -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($documents as $document)
            @php
                $meta = is_array($document->meta) ? $document->meta : json_decode($document->meta, true);
                $orgName = is_string($document->organization->name) ? json_decode($document->organization->name, true) : $document->organization->name;
                $statusColors = [
                    'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500',
                    'verified' => 'bg-green-500/20 text-green-300 border-green-500',
                    'rejected' => 'bg-red-500/20 text-red-300 border-red-500',
                ];
            @endphp

            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                <!-- Document Icon and Status -->
                <div class="flex items-start justify-between mb-4">
                    <div class="w-16 h-16 bg-slate-700 rounded-xl flex items-center justify-center text-4xl flex-shrink-0">
                        {{ $document->file_icon }}
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-medium border {{ $statusColors[$document->status] }}">
                        {{ translate_inc($document->status) }}
                    </span>
                </div>

                <!-- Document Info -->
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-white mb-2">
                        {{ $this->documentTypes[$document->type] ?? $document->type }}
                    </h3>
                    <p class="text-cyan-400 text-sm mb-1">🏢 {{ localize($orgName) }}</p>
                    
                    @if(!empty($meta['document_number']))
                        <p class="text-slate-400 text-sm">📄 {{ $meta['document_number'] }}</p>
                    @endif
                </div>

                <!-- Meta Information -->
                <div class="space-y-2 text-sm mb-4">
                    @if(!empty($meta['issue_date']))
                        <div class="flex items-center gap-2 text-gray-300">
                            <span>📅</span>
                            <span>{{ translate_inc('issued') }}: {{ $meta['issue_date'] }}</span>
                        </div>
                    @endif
                    
                    @if(!empty($meta['expiry_date']))
                        <div class="flex items-center gap-2 {{ $document->is_expired ? 'text-red-400' : 'text-gray-300' }}">
                            <span>⏰</span>
                            <span>{{ translate_inc('expires') }}: {{ $meta['expiry_date'] }}</span>
                            @if($document->is_expired)
                                <span class="bg-red-500/20 text-red-300 px-2 py-0.5 rounded text-xs">{{ translate_inc('expired') }}</span>
                            @elseif($document->days_until_expiry !== null && $document->days_until_expiry <= 30)
                                <span class="bg-yellow-500/20 text-yellow-300 px-2 py-0.5 rounded text-xs">
                                    {{ $document->days_until_expiry }}{{ translate_inc('d') }}
                                </span>
                            @endif
                        </div>
                    @endif
                    
                    @if(!empty($meta['issuing_authority']))
                        <div class="flex items-center gap-2 text-gray-300">
                            <span>🏛️</span>
                            <span class="truncate">{{ $meta['issuing_authority'] }}</span>
                        </div>
                    @endif
                    
                    <div class="flex items-center gap-2 text-gray-300">
                        <span>💾</span>
                        <span>{{ $document->formatted_file_size }}</span>
                    </div>
                </div>

                <!-- Rejection Reason -->
                @if($document->status === 'rejected' && !empty($meta['rejection_reason']))
                    <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-3 mb-4">
                        <p class="text-red-300 text-sm">
                            <strong>❌ {{ translate_inc('rejection_reason') }}:</strong><br>
                            {{ $meta['rejection_reason'] }}
                        </p>
                    </div>
                @endif

                <!-- Quick Actions -->
                @if($document->status === 'pending')
                    <div class="flex gap-2 mb-4">
                        <button wire:click="quickUpdateStatus({{ $document->id }}, 'verified')" 
                            class="flex-1 bg-green-500/20 hover:bg-green-500/30 text-green-300 px-3 py-2 rounded-lg text-sm transition duration-300">
                            ✅ {{ translate_inc('verify') }}
                        </button>
                        <button wire:click="openStatusModal({{ $document->id }})" 
                            class="flex-1 bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-2 rounded-lg text-sm transition duration-300">
                            ❌ {{ translate_inc('reject') }}
                        </button>
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex flex-wrap gap-2">
                    <button wire:click="openViewModal({{ $document->id }})" 
                        class="flex-1 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-3 py-2 rounded-lg transition duration-300 flex items-center justify-center gap-1 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ translate_inc('view') }}
                    </button>

                    <button wire:click="downloadDocument({{ $document->id }})" 
                        class="flex-1 bg-green-500/20 hover:bg-green-500/30 text-green-300 px-3 py-2 rounded-lg transition duration-300 flex items-center justify-center gap-1 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        {{ translate_inc('download') }}
                    </button>

                    <button wire:click="edit({{ $document->id }})" 
                        class="flex-1 bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-3 py-2 rounded-lg transition duration-300 flex items-center justify-center gap-1 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        {{ translate_inc('edit') }}
                    </button>

                    <button wire:click="delete({{ $document->id }})" 
                        wire:confirm="{{ translate_inc('confirm_delete_document') }}"
                        class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-2 rounded-lg transition duration-300 flex items-center justify-center gap-1 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">📁</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_documents') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $documents->links() }}
    </div>

    <!-- Add/Edit Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_document') : translate_inc('add_new_document') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Organization -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('organization') }} *</label>
                        <select wire:model="organization_id" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select_organization') }}</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ localize($org->name) }}</option>
                            @endforeach
                        </select>
                        @error('organization_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Document Type -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('document_type') }} *</label>
                        <select wire:model="type" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('choose_document_type') }}</option>
                            @foreach($this->documentTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- File Upload -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">
                            {{ translate_inc('file') }} {{ !$isEdit ? '*' : '(' . translate_inc('optional_keep_current_file') . ')' }}
                        </label>
                        <input wire:model="file" type="file" 
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xlsx,.xls"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <p class="text-gray-400 text-xs mt-1">{{ translate_inc('supported_formats_max_size') }}</p>
                        @error('file') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        
                        @if($isEdit && $existing_file_path)
                            <div class="mt-2 text-gray-300 text-sm">
                                {{ translate_inc('current_file') }}: {{ basename($existing_file_path) }}
                            </div>
                        @endif
                    </div>

                    <!-- Document Number -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('document_number') }}</label>
                        <input wire:model="document_number" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('document_number') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('issue_date') }}</label>
                            <input wire:model="issue_date" type="date" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('issue_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('expiry_date') }}</label>
                            <input wire:model="expiry_date" type="date" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('expiry_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Issuing Authority -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('issuing_authority') }}</label>
                        <input wire:model="issuing_authority" type="text" 
                            placeholder="{{ translate_inc('issuing_authority_example') }}"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('issuing_authority') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }} *</label>
                        <select wire:model="status" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="pending">{{ translate_inc('pending') }}</option>
                            <option value="verified">{{ translate_inc('verified') }}</option>
                            <option value="rejected">{{ translate_inc('rejected') }}</option>
                        </select>
                        @error('status') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('notes') }}</label>
                        <textarea wire:model="notes" rows="3"
                            placeholder="{{ translate_inc('add_notes_details') }}"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        @error('notes') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- View Document Modal -->
    @if($showViewModal && $viewDocument)
        @php
            $meta = is_array($viewDocument->meta) ? $viewDocument->meta : json_decode($viewDocument->meta, true);
            $extension = $meta['file_extension'] ?? '';
            $orgName = is_string($viewDocument->organization->name) ? json_decode($viewDocument->organization->name, true) : $viewDocument->organization->name;
        @endphp
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-5xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('view_document') }}</h3>
                    <button wire:click="closeViewModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Document Preview -->
                <div class="bg-slate-700/50 rounded-2xl p-6 mb-6">
                    @if(in_array($extension, ['jpg', 'jpeg', 'png']))
                        <img src="{{ url_storage($viewDocument->file_path) }}" alt="Document" class="w-full rounded-xl">
                    @elseif($extension === 'pdf')
                        <iframe src="{{ url_storage($viewDocument->file_path) }}" class="w-full h-[500px] rounded-xl"></iframe>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">{{ $viewDocument->file_icon }}</div>
                            <p class="text-gray-300">{{ translate_inc('cannot_preview_file_type') }}</p>
                            <button wire:click="downloadDocument({{ $viewDocument->id }})" 
                                class="mt-4 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl transition">
                                {{ translate_inc('download_file') }}
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Document Details -->
                <div class="grid grid-cols-2 gap-4 text-white mb-6">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('organization') }}</p>
                        <p class="font-semibold">{{ localize($orgName) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('document_type') }}</p>
                        <p class="font-semibold">{{ $this->documentTypes[$viewDocument->type] ?? $viewDocument->type }}</p>
                    </div>
                    @if(!empty($meta['document_number']))
                        <div>
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('document_number') }}</p>
                            <p class="font-semibold">{{ $meta['document_number'] }}</p>
                        </div>
                    @endif
                    @if(!empty($meta['issue_date']))
                        <div>
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('issue_date') }}</p>
                            <p class="font-semibold">{{ $meta['issue_date'] }}</p>
                        </div>
                    @endif
                    @if(!empty($meta['expiry_date']))
                        <div>
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('expiry_date') }}</p>
                            <p class="font-semibold">{{ $meta['expiry_date'] }}</p>
                        </div>
                    @endif
                    @if(!empty($meta['issuing_authority']))
                        <div>
                            <p class="text-gray-400 text-sm mb-1">{{ translate_inc('issuing_authority') }}</p>
                            <p class="font-semibold">{{ $meta['issuing_authority'] }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('status') }}</p>
                        <p class="font-semibold">
                            @php
                                $statusColors = [
                                    'pending' => 'text-yellow-300',
                                    'verified' => 'text-green-300',
                                    'rejected' => 'text-red-300',
                                ];
                            @endphp
                            <span class="{{ $statusColors[$viewDocument->status] }}">
                                {{ translate_inc($viewDocument->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('file_size') }}</p>
                        <p class="font-semibold">{{ $viewDocument->formatted_file_size }}</p>
                    </div>
                </div>

                <!-- Notes -->
                @if(!empty($meta['notes']))
                    <div class="bg-slate-700/50 rounded-2xl p-4 mb-6">
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('notes') }}</p>
                        <p class="text-white">{{ $meta['notes'] }}</p>
                    </div>
                @endif

                <!-- Rejection Reason -->
                @if($viewDocument->status === 'rejected' && !empty($meta['rejection_reason']))
                    <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-4 mb-6">
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('rejection_reason') }}</p>
                        <p class="text-red-300">{{ $meta['rejection_reason'] }}</p>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    @if($viewDocument->status === 'pending')
                        <button wire:click="quickUpdateStatus({{ $viewDocument->id }}, 'verified'); closeViewModal()" 
                            class="flex-1 bg-green-500/20 hover:bg-green-500/30 text-green-300 font-bold py-3 px-6 rounded-xl transition duration-300">
                            ✅ {{ translate_inc('verify') }}
                        </button>
                        <button wire:click="openStatusModal({{ $viewDocument->id }}); closeViewModal()" 
                            class="flex-1 bg-red-500/20 hover:bg-red-500/30 text-red-300 font-bold py-3 px-6 rounded-xl transition duration-300">
                            ❌ {{ translate_inc('reject') }}
                        </button>
                    @endif
                    <button wire:click="downloadDocument({{ $viewDocument->id }})" 
                        class="flex-1 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 font-bold py-3 px-6 rounded-xl transition duration-300">
                        📥 {{ translate_inc('download') }}
                    </button>
                    <button wire:click="closeViewModal" 
                        class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                        {{ translate_inc('close') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Status Update Modal (with Rejection Reason) -->
    @if($showStatusModal && $statusDocument)
        @php
            $orgName = is_string($statusDocument->organization->name) ? json_decode($statusDocument->organization->name, true) : $statusDocument->organization->name;
        @endphp
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('update_document_status') }}</h3>
                    <button wire:click="closeStatusModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Document Info -->
                <div class="bg-slate-700/50 rounded-2xl p-4 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="text-5xl">{{ $statusDocument->file_icon }}</div>
                        <div>
                            <h4 class="text-xl font-bold text-white">{{ $this->documentTypes[$statusDocument->type] ?? $statusDocument->type }}</h4>
                            <p class="text-cyan-400">{{ localize($orgName) }}</p>
                        </div>
                    </div>
                </div>

                <form wire:submit.prevent="updateDocumentStatus">
                    <!-- Status Selection -->
                    <div class="mb-6">
                        <label class="block text-white mb-3 font-semibold text-lg">{{ translate_inc('status') }} *</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="flex flex-col items-center bg-yellow-500/20 hover:bg-yellow-500/30 border-2 border-yellow-500/50 rounded-xl p-4 cursor-pointer transition {{ $status === 'pending' ? 'ring-2 ring-yellow-400' : '' }}">
                                <input type="radio" wire:model="status" value="pending" class="mb-2 w-5 h-5">
                                <span class="text-yellow-300 font-semibold text-center">⏳<br>{{ translate_inc('pending') }}</span>
                            </label>
                            <label class="flex flex-col items-center bg-green-500/20 hover:bg-green-500/30 border-2 border-green-500/50 rounded-xl p-4 cursor-pointer transition {{ $status === 'verified' ? 'ring-2 ring-green-400' : '' }}">
                                <input type="radio" wire:model="status" value="verified" class="mb-2 w-5 h-5">
                                <span class="text-green-300 font-semibold text-center">✅<br>{{ translate_inc('verified') }}</span>
                            </label>
                            <label class="flex flex-col items-center bg-red-500/20 hover:bg-red-500/30 border-2 border-red-500/50 rounded-xl p-4 cursor-pointer transition {{ $status === 'rejected' ? 'ring-2 ring-red-400' : '' }}">
                                <input type="radio" wire:model="status" value="rejected" class="mb-2 w-5 h-5">
                                <span class="text-red-300 font-semibold text-center">❌<br>{{ translate_inc('rejected') }}</span>
                            </label>
                        </div>
                        @error('status') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Rejection Reason (shown only when rejected is selected) -->
                    @if($status === 'rejected')
                        <div class="mb-6">
                            <label class="block text-white mb-2 font-semibold text-lg">{{ translate_inc('rejection_reason') }} *</label>
                            <textarea wire:model="rejection_reason" rows="5"
                                placeholder="{{ translate_inc('explain_why_document_rejected') }}"
                                class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                            @error('rejection_reason') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                        </div>
                    @endif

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