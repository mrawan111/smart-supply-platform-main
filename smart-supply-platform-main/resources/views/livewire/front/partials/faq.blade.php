@php
$faqSection = get_highlight_section_by_key('faq');
@endphp
@if (!empty($faqSection))
<section  dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"   id="faq" class="py-20 px-4 lg:px-8 bg-white">
<div class="container mx-auto">
    <div class="text-center mb-16">
        <div class="inline-block px-4 py-2 bg-indigo-100 rounded-full mb-4">
            <span class="text-indigo-600 font-bold text-sm">❓   {{ localize($faqSection->subtitle)??'' }}</span>
        </div>
        <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
            {{ localize($faqSection->title)??'' }}
            {{-- <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">طرحها</span> --}}
        </h2>
    </div>

    <div class="max-w-3xl mx-auto space-y-4">
        @foreach ($faqSection->sec_items('other')->get() as $key => $item)

        <!-- FAQ Item 1 -->
        <div class="bg-white rounded-2xl border-2 border-gray-100 overflow-hidden">
            <button wire:click="toggleFaq({{ $key }})" class="w-full px-8 py-6 flex items-center justify-between hover:bg-gray-50 transition-all">
                <span class="text-lg font-bold text-gray-900 text-right">  {{ localize($item->title)??'' }}        </span>
                <svg class="w-6 h-6 text-indigo-600 transition-transform {{ $openFaq === 1 ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </button>
            @if($openFaq === $key)
            <div class="px-8 py-6 bg-gray-50 border-t-2 border-gray-100">
                <p class="text-gray-600 leading-relaxed">
{!! localize($item->description)??'' !!}    
                </p>
            </div>
            @endif
        </div>

            @endforeach


    </div>
</div>
</section>
@endif