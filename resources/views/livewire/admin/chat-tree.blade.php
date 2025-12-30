<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        {{ translate_inc('chat_tree_management') }}
                    </h1>
                    <p class="text-gray-600">{{ translate_inc('manage_conversation_flow') }}</p>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Stats -->
                    <div class="flex items-center gap-4 px-4 py-2 bg-blue-50 rounded-lg">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $trees->count() }}</div>
                            <div class="text-xs text-blue-600">{{ translate_inc('questions') }}</div>
                        </div>
                        <div class="w-px h-8 bg-blue-200"></div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-indigo-600">{{ $trees->sum(fn($t) => $t->options->count()) }}</div>
                            <div class="text-xs text-indigo-600">{{ translate_inc('options') }}</div>
                        </div>
                    </div>
                    
                    <!-- Add Root Button -->
                    <button wire:click="addRootQuestion" 
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold shadow-md hover:shadow-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>{{ translate_inc('add_root_question') }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('message'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl shadow-sm flex items-center gap-3 animate-pulse">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('message') }}</span>
            </div>
        @endif

        <!-- Tree Visualization -->
        @if($rootTrees->count() > 0)
            <div class="space-y-6">
                @foreach($rootTrees as $rootTree)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-3 border-b border-gray-200">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span class="font-semibold text-gray-900">{{ translate_inc('root') }} - Question #{{ $rootTree->id }}</span>
                            </div>
                        </div>
                        <div class="p-6">
                            @include('livewire.admin.partials.tree-node', ['tree' => $rootTree, 'level' => 0, 'allTrees' => $trees, 'visitedIds' => []])
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12">
                <div class="text-center max-w-md mx-auto">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ translate_inc('no_questions_yet') }}</h3>
                    <p class="text-gray-600 mb-6">{{ translate_inc('start_building_chat_tree') }}</p>
                    <button wire:click="addRootQuestion" 
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold shadow-md hover:shadow-lg transition-all">
                        {{ translate_inc('create_first_question') }}
                    </button>
                </div>
            </div>
        @endif

        <!-- All Questions List -->
        @if($trees->count() > 0)
            <div x-data="{ showAll: false }" class="mt-8">
                <button @click="showAll = !showAll" 
                        class="w-full bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-4 hover:bg-gray-50 transition-all flex items-center justify-between group">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <span class="font-semibold text-gray-900">{{ translate_inc('view_all_questions') }}</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">{{ $trees->count() }}</span>
                    </div>
                    <svg x-show="!showAll" class="w-5 h-5 text-gray-400 group-hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                    <svg x-show="showAll" class="w-5 h-5 text-gray-400 group-hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                    </svg>
                </button>
                
                <div x-show="showAll" x-collapse class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($trees as $tree)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 hover:shadow-md transition-all group">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-lg">
                                        #{{ $tree->id }}
                                    </span>
                                    <span class="px-2 py-1 {{ $tree->type === 'choice' ? 'bg-purple-100 text-purple-700' : ($tree->type === 'text' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }} text-xs font-semibold rounded-lg uppercase">
                                        {{ $tree->type }}
                                    </span>
                                    @if($tree->is_first)
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-lg">
                                            ⭐ Root
                                        </span>
                                    @endif
                                </div>
                                <button wire:click="editQuestion({{ $tree->id }})" 
                                        class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-sm text-gray-900 font-medium mb-1">{{ Str::limit($tree->question_en, 60) }}</p>
                            <p class="text-xs text-gray-600 mb-3" dir="rtl">{{ Str::limit($tree->question_ar, 60) }}</p>
                            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                <span class="text-xs text-gray-500">
                                    {{ $tree->options->count() }} {{ translate_inc('options') }}
                                </span>
                                <button wire:click="deleteQuestion({{ $tree->id }})" 
                                        class="text-xs text-red-600 hover:text-red-700 font-medium">
                                    {{ translate_inc('delete') }}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

    <!-- Question Modal -->
    @if($showQuestionModal)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" wire:click.self="closeQuestionModal">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-5">
                    <h2 class="text-2xl font-bold">
                        {{ $editingTreeId ? translate_inc('edit_question') : translate_inc('add_new_question') }}
                    </h2>
                </div>
                
                <form wire:submit.prevent="saveQuestion" class="p-6 space-y-5 overflow-y-auto max-h-[calc(90vh-140px)]">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('question_english') }}
                        </label>
                        <textarea wire:model="question_en" 
                                  rows="3"
                                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all resize-none"
                                  placeholder="Enter question in English..."></textarea>
                        @error('question_en') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('question_arabic') }}
                        </label>
                        <textarea wire:model="question_ar" 
                                  rows="3"
                                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all resize-none"
                                  dir="rtl"
                                  placeholder="أدخل السؤال بالعربية..."></textarea>
                        @error('question_ar') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('type') }}
                        </label>
                        <select wire:model="type" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                            <option value="choice">{{ translate_inc('choice') }} - Multiple options</option>
                            <option value="text">{{ translate_inc('text') }} - Text input</option>
                            <option value="number">{{ translate_inc('number') }} - Number input</option>
                        </select>
                        @error('type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-yellow-50 rounded-xl border border-yellow-200">
                        <input type="checkbox" wire:model="is_first" id="is_first"
                               class="w-5 h-5 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                        <label for="is_first" class="text-sm font-semibold text-gray-700 cursor-pointer">
                            {{ translate_inc('root_question') }} (Starting point)
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" wire:click="closeQuestionModal"
                                class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-all">
                            {{ translate_inc('cancel') }}
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                            {{ translate_inc('save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Option Modal -->
    @if($showOptionModal)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" wire:click.self="closeOptionModal">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-5">
                    <h2 class="text-2xl font-bold">
                        {{ $editingOptionId ? translate_inc('edit_option') : translate_inc('add_new_option') }}
                    </h2>
                </div>
                
                <form wire:submit.prevent="saveOption" class="p-6 space-y-5 overflow-y-auto max-h-[calc(90vh-140px)]">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('option_english') }}
                        </label>
                        <input type="text" wire:model="option_en" 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all"
                               placeholder="Enter option in English...">
                        @error('option_en') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('option_arabic') }}
                        </label>
                        <input type="text" wire:model="option_ar" 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all"
                               dir="rtl"
                               placeholder="أدخل الخيار بالعربية...">
                        @error('option_ar') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('next_question') }}
                        </label>
                        <select wire:model="next_tree_id" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                            <option value="">{{ translate_inc('select_question') }} (Optional)</option>
                            @foreach($trees as $tree)
                                <option value="{{ $tree->id }}">#{{ $tree->id }} - {{ $tree->question_en }}</option>
                            @endforeach
                        </select>
                        @error('next_tree_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="p-4 bg-green-50 rounded-xl border border-green-200">
                        <button type="button" wire:click="createNewQuestionForOption"
                                class="w-full px-4 py-3 bg-green-600 text-white rounded-xl font-semibold hover:bg-green-700 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>{{ translate_inc('create_new_question') }}</span>
                        </button>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" wire:click="closeOptionModal"
                                class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-all">
                            {{ translate_inc('cancel') }}
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                            {{ translate_inc('save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ translate_inc('confirm_deletion') }}</h3>
                    <p class="text-gray-600 mb-6">{{ translate_inc('delete_warning') }}</p>
                    
                    <div class="flex justify-center gap-3">
                        <button wire:click="showDeleteModal = false"
                                class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-all">
                            {{ translate_inc('cancel') }}
                        </button>
                        <button wire:click="confirmDelete"
                                class="px-6 py-2.5 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-all">
                            {{ translate_inc('delete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.directive('collapse', (el, { expression }, { effect, evaluateLater }) => {
            let duration = 300;
            let isOpen = false;
            let getOpen = evaluateLater(expression);

            effect(() => {
                getOpen(value => {
                    if (isOpen === value) return;
                    isOpen = value;
                    
                    if (value) {
                        el.style.height = 'auto';
                        let height = el.offsetHeight + 'px';
                        el.style.height = '0px';
                        el.style.overflow = 'hidden';
                        el.style.transition = `height ${duration}ms ease`;
                        
                        setTimeout(() => {
                            el.style.height = height;
                        }, 10);
                        
                        setTimeout(() => {
                            el.style.overflow = 'visible';
                            el.style.height = 'auto';
                        }, duration);
                    } else {
                        el.style.height = el.offsetHeight + 'px';
                        el.style.overflow = 'hidden';
                        el.style.transition = `height ${duration}ms ease`;
                        
                        setTimeout(() => {
                            el.style.height = '0px';
                        }, 10);
                    }
                });
            });
        });
    });
</script>
@endpush