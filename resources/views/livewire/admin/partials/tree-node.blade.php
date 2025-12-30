@php
    // Prevent infinite loops by tracking visited nodes
    if (in_array($tree->id, $visitedIds)) {
        return;
    }
    $visitedIds[] = $tree->id;
@endphp

<div class="relative" style="padding-left: {{ $level * 40 }}px;">
    <!-- Connection Line for child nodes -->
    @if($level > 0)
        <div class="absolute left-0 top-0 bottom-0 w-0.5 bg-gradient-to-b from-blue-300 via-indigo-300 to-transparent"></div>
        <div class="absolute left-0 top-6 w-8 h-0.5 bg-gradient-to-r from-blue-300 to-transparent"></div>
    @endif

    <!-- Question Card -->
    <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-sm border-2 {{ $tree->is_first ? 'border-yellow-400' : 'border-gray-200' }} p-5 mb-4 hover:shadow-md transition-all group">
        
        <!-- Header with Badges and Actions -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-gray-900 text-white text-xs font-bold rounded-lg">
                    #{{ $tree->id }}
                </span>
                
                @if($tree->is_first)
                    <span class="px-3 py-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-xs font-bold rounded-lg flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        ROOT
                    </span>
                @endif
                
                <span class="px-3 py-1 {{ $tree->type === 'choice' ? 'bg-purple-500' : ($tree->type === 'text' ? 'bg-blue-500' : 'bg-green-500') }} text-white text-xs font-semibold rounded-lg uppercase">
                    {{ $tree->type }}
                </span>
                
                @if($tree->options && $tree->options->count() > 0)
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-semibold rounded-lg">
                        {{ $tree->options->count() }} {{ translate_inc('options') }}
                    </span>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button wire:click="editQuestion({{ $tree->id }})" 
                        class="p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-all"
                        title="{{ translate_inc('edit') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                
                @if($tree->type === 'choice')
                    <button wire:click="addOption({{ $tree->id }})" 
                            class="p-2 bg-green-100 text-green-600 rounded-lg hover:bg-green-200 transition-all"
                            title="{{ translate_inc('add_option') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                @endif
                
                <button wire:click="deleteQuestion({{ $tree->id }})" 
                        class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-all"
                        title="{{ translate_inc('delete') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Question Content -->
        <div class="space-y-3">
            <div class="flex items-start gap-3">
                <span class="flex-shrink-0 px-2 py-1 bg-gray-200 text-gray-700 text-xs font-bold rounded">EN</span>
                <p class="text-gray-900 font-medium leading-relaxed">{{ $tree->question_en }}</p>
            </div>
            
            <div class="flex items-start gap-3">
                <span class="flex-shrink-0 px-2 py-1 bg-gray-200 text-gray-700 text-xs font-bold rounded">AR</span>
                <p class="text-gray-700 leading-relaxed" dir="rtl">{{ $tree->question_ar }}</p>
            </div>
        </div>

        <!-- Options Section for Choice Type -->
        @if($tree->type === 'choice' && $tree->options && $tree->options->count() > 0)
            <div class="mt-5 pt-5 border-t border-gray-200" x-data="{ expanded: true }">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        Response Options ({{ $tree->options->count() }})
                    </h4>
                    
                    @if($tree->options->count() > 3)
                        <button @click="expanded = !expanded" 
                                class="text-xs text-indigo-600 font-semibold hover:text-indigo-700 flex items-center gap-1">
                            <span x-text="expanded ? '{{ translate_inc('show_less') }}' : '{{ translate_inc('show_more') }}'"></span>
                            <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                            </svg>
                        </button>
                    @endif
                </div>

                <div class="space-y-2">
                    @foreach($tree->options as $index => $option)
                        <div x-show="expanded || {{ $index }} < 3"
                             class="bg-white border-2 border-gray-200 rounded-lg p-3 hover:border-indigo-300 hover:bg-indigo-50 transition-all group/option">
                            
                            <div class="flex items-start gap-3">
                                <!-- Option Number -->
                                <div class="flex-shrink-0 w-7 h-7 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-full flex items-center justify-center text-xs font-bold shadow-sm">
                                    {{ $index + 1 }}
                                </div>

                                <!-- Option Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="space-y-1 mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-500 font-semibold">EN:</span>
                                            <span class="text-sm text-gray-900 font-medium">{{ $option->option_en }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-500 font-semibold">AR:</span>
                                            <span class="text-sm text-gray-700" dir="rtl">{{ $option->option_ar }}</span>
                                        </div>
                                    </div>

                                    <!-- Next Question Link -->
                                    @if($option->next_tree_id)
                                        @php
                                            $nextTree = $allTrees->find($option->next_tree_id);
                                        @endphp
                                        @if($nextTree)
                                            <div class="flex items-center gap-2 text-xs">
                                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                                </svg>
                                                <span class="text-green-600 font-semibold">
                                                    Next: #{{ $nextTree->id }} - {{ Str::limit($nextTree->question_en, 35) }}
                                                </span>
                                            </div>
                                        @endif
                                    @else
                                        <div class="flex items-center gap-2 text-xs text-gray-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span class="italic">{{ translate_inc('end_of_flow') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Option Actions -->
                                <div class="flex items-center gap-1 opacity-0 group-hover/option:opacity-100 transition-opacity">
                                    <button wire:click="editOption({{ $option->id }})" 
                                            class="p-1.5 bg-blue-100 text-blue-600 rounded hover:bg-blue-200 transition-all"
                                            title="{{ translate_inc('edit') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="deleteOption({{ $option->id }})" 
                                            class="p-1.5 bg-red-100 text-red-600 rounded hover:bg-red-200 transition-all"
                                            title="{{ translate_inc('delete') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Input Type Info for Text/Number -->
        @if($tree->type === 'text' || $tree->type === 'number')
            <div class="mt-5 pt-5 border-t border-gray-200">
                <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm text-blue-900">
                        User will provide <strong class="font-bold uppercase">{{ $tree->type }}</strong> input
                    </span>
                </div>
            </div>
        @endif
    </div>

    <!-- Render Child Questions (Recursive) -->
    @if($tree->type === 'choice' && $level < 5)
        @foreach($tree->options as $option)
            @if($option->next_tree_id && !in_array($option->next_tree_id, $visitedIds))
                @php
                    $childTree = $allTrees->find($option->next_tree_id);
                @endphp
                @if($childTree)
                    @include('livewire.admin.partials.tree-node', [
                        'tree' => $childTree, 
                        'level' => $level + 1, 
                        'allTrees' => $allTrees,
                        'visitedIds' => $visitedIds
                    ])
                @endif
            @endif
        @endforeach
    @endif
</div>