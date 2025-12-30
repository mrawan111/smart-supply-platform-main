<div class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('documents_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('upload_manage_organization_documents') }}</p>
            </div>
            <div class="text-6xl">📁</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Left Panel - Controls & Filters -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Add Document Button -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
                <button wire:click="openModal" 
                    class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-2xl transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ translate_inc('add_new_document') }}
                </button>
            </div>

            <!-- Search & Filters -->
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    {{ translate_inc('search_and_filter') }}
                </h3>
                
                <!-- Search -->
                <div class="mb-4">
                    <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_in_documents') }}" 
                        class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <!-- Filter by Type -->
                <div class="mb-4">
                    <label class="block text-white mb-2 text-sm font-semibold">{{ translate_inc('document_type') }}</label>
                    <select wire:model.live="filterType" 
                        class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">{{ translate_inc('all') }}</option>
                        @foreach($this->documentTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter by Status -->
                <div>
                    <label class="block text-white mb-2 text-sm font-semibold">{{ translate_inc('status') }}</label>
                    <select  wire:model.live="filterStatus" 
                        class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">{{ translate_inc('all') }}</option>
                        <option value="pending">{{ translate_inc('pending') }}</option>
                        <option value="verified">{{ translate_inc('verified') }}</option>
                        <option value="rejected">{{ translate_inc('rejected') }}</option>
                    </select>
                </div>
            </div>

            <!-- Messages -->
            @if (session()->has('message'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Right Panel - Documents List -->
        <div class="lg:col-span-3 space-y-4">
            @forelse($documents as $document)
                @php
                    $meta = is_array($document->meta) ? $document->meta : json_decode($document->meta, true);
                    $statusColors = [
                        'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500',
                        'verified' => 'bg-green-500/20 text-green-300 border-green-500',
                        'rejected' => 'bg-red-500/20 text-red-300 border-red-500',
                    ];
                    $statusText = [
                        'pending' => translate_inc('pending'),
                        'verified' => translate_inc('verified'),
                        'rejected' => translate_inc('rejected'),
                    ];
                @endphp

                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex gap-6">
                        <!-- Document Icon -->
                        <div class="flex-shrink-0">
                            <div class="w-24 h-24 bg-slate-700 rounded-xl flex items-center justify-center text-5xl">
                                {{ $document->file_icon }}
                            </div>
                        </div>

                        <!-- Document Info -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h3 class="text-2xl font-bold text-white mb-1">
                                        {{ $this->documentTypes[$document->type] ?? $document->type }}
                                    </h3>
                                    @if(!empty($meta['document_number']))
                                        <p class="text-slate-400 text-sm">{{ translate_inc('document_number') }}: {{ $meta['document_number'] }}</p>
                                    @endif
                                    @if(!empty($meta['original_name']))
                                        <p class="text-slate-400 text-xs">{{ $meta['original_name'] }}</p>
                                    @endif
                                </div>
                                
                                <!-- Status Badge -->
                                <span class="px-4 py-2 rounded-full text-sm font-medium border {{ $statusColors[$document->status] }}">
                                    {{ $statusText[$document->status] }}
                                </span>
                            </div>

                            <!-- Meta Information -->
                            <div class="grid grid-cols-2 gap-3 text-sm mb-4">
                                @if(!empty($meta['issue_date']))
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>📅</span>
                                        <span>{{ translate_inc('issue_date') }}: {{ $meta['issue_date'] }}</span>
                                    </div>
                                @endif
                                @if(!empty($meta['expiry_date']))
                                    <div class="flex items-center gap-2 {{ $document->is_expired ? 'text-red-400' : 'text-gray-300' }}">
                                        <span>⏰</span>
                                        <span>{{ translate_inc('expiry_date') }}: {{ $meta['expiry_date'] }}</span>
                                        @if($document->is_expired)
                                            <span class="bg-red-500/20 text-red-300 px-2 py-1 rounded text-xs">{{ translate_inc('expired') }}</span>
                                        @elseif($document->days_until_expiry !== null && $document->days_until_expiry <= 30)
                                            <span class="bg-yellow-500/20 text-yellow-300 px-2 py-1 rounded text-xs">
                                                {{ $document->days_until_expiry }} {{ translate_inc('days_remaining') }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                                @if(!empty($meta['issuing_authority']))
                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>🏛️</span>
                                        <span>{{ $meta['issuing_authority'] }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center gap-2 text-gray-300">
                                    <span>💾</span>
                                    <span>{{ $document->formatted_file_size }}</span>
                                </div>
                            </div>

                            @if(!empty($meta['notes']))
                                <div class="bg-slate-700/50 rounded-lg p-3 mb-4">
                                    <p class="text-gray-300 text-sm">{{ $meta['notes'] }}</p>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="flex flex-wrap gap-2">
                                <button wire:click="openViewModal({{ $document->id }})" 
                                    class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    {{ translate_inc('view') }}
                                </button>

                                <button wire:click="downloadDocument({{ $document->id }})" 
                                    class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    {{ translate_inc('download') }}
                                </button>

                                <button wire:click="edit({{ $document->id }})" 
                                    class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    {{ translate_inc('edit') }}
                                </button>

                                <!-- Status Actions -->
                                {{-- @if($document->status !== 'verified')
                                    <button wire:click="updateStatus({{ $document->id }}, 'verified')" 
                                        class="bg-green-500/20 hover:bg-green-500/30 text-green-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ translate_inc('verify') }}
                                    </button>
                                @endif --}}

                                {{-- @if($document->status !== 'rejected')
                                    <button wire:click="updateStatus({{ $document->id }}, 'rejected')" 
                                        class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ translate_inc('reject') }}
                                    </button>
                                @endif --}}

                                <button wire:click="delete({{ $document->id }})" 
                                    wire:confirm="{{ translate_inc('confirm_delete_document') }}"
                                    class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-4 py-2 rounded-xl transition duration-300 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    {{ translate_inc('delete') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">📁</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_documents') }}</p>
                    <p class="text-gray-500 text-sm mt-2">{{ translate_inc('add_your_first_document') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $documents->links() }}
            </div>
        </div>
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
                        <select disabled wire:model="status" 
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
        @endphp
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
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
                <div class="grid grid-cols-2 gap-4 text-white">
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
                        <p class="text-gray-400 text-sm mb-1">{{ translate_inc('file_size') }}</p>
                        <p class="font-semibold">{{ $viewDocument->formatted_file_size }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>