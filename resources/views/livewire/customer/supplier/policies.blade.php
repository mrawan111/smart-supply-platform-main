<div>
    <h3 class="text-2xl font-black text-gray-900 mb-6">سياسات المورد</h3>

    @forelse($policies as $policy)
        @php
            $color = $this->getPolicyColor($policy->doc_type);
            $title = is_array($policy->title) ? ($policy->title[app()->getLocale()] ?? $policy->title['ar'] ?? '') : $policy->title;
            $content = is_array($policy->content) ? ($policy->content[app()->getLocale()] ?? $policy->content['ar'] ?? []) : [];
        @endphp

        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-4">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-{{ $color }}-100 rounded-lg flex-shrink-0">
                    @if($policy->icon)
                        {!! $policy->icon !!}
                    @else
                        {!! $this->getPolicyIcon($policy->doc_type) !!}
                    @endif
                </div>
                <div class="flex-1">
                    <h4 class="text-lg font-black text-gray-900 mb-3">{{ $title }}</h4>
                    
                    @if(is_array($content) && count($content) > 0)
                        <ul class="space-y-2 text-gray-700">
                            @foreach($content as $item)
                                <li class="flex items-start gap-2">
                                    <span class="text-purple-600 mt-1">•</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @elseif(is_string($content))
                        <div class="text-gray-700 prose prose-sm max-w-none">
                            {!! nl2br(e($content)) !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 text-center">
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-gray-600">لا توجد سياسات متاحة حالياً</p>
        </div>
    @endforelse
</div>