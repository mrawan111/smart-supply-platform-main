    <div dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" id="home" class="pt-12 sm:pt-20 lg:pt-32 pb-8 sm:pb-16 lg:pb-20 px-3 sm:px-6 lg:px-8">

@php
$about_usSection = get_highlight_section_by_key('about-us');
$corevaluesSection = get_highlight_section_by_key('core-values');
@endphp
 

        <section id="about" class="page-content">
            
            <!-- Hero Section -->
            <div class="text-center mb-12 animate-fade-in-up">
                <div class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-full mb-4">
                    <span class="text-blue-600 font-bold text-sm">

                        {{ localize($about_usSection->subtitle)??'' }}
                    </span>
                </div>
                <h2 class="text-4xl lg:text-6xl font-black text-gray-900 mb-4">
            {{ localize($about_usSection->title)??'' }}
                    {{-- <span class="gradient-text">نحن</span> --}}
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
{!! localize($about_usSection->description)??'' !!}    
                </p>
            </div>


            <!-- Vision & Mission -->
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                                  @foreach ($about_usSection->sec_items('right')->get() as $key => $item)

                <div class="card-hover bg-gradient-to-br from-purple-600 to-pink-600 rounded-3xl p-10 text-white shadow-2xl">
                    <div class="inline-block p-4 bg-white/20 backdrop-blur-lg rounded-2xl mb-6">
                       {!! $item->icon??'' !!}    

                    </div>
                    <h3 class="text-3xl font-black mb-4">
                                    {{ localize($item->title)??'' }}

                    </h3>
                    <p class="text-lg text-white/90 leading-relaxed">
{!! localize($item->description)??'' !!}    
                    </p>
                </div>
                   @endforeach
                  @foreach ($about_usSection->sec_items('left')->get() as $key => $item)

                <div class="card-hover bg-gradient-to-br from-blue-600 to-cyan-600 rounded-3xl p-10 text-white shadow-2xl">
                    <div class="inline-block p-4 bg-white/20 backdrop-blur-lg rounded-2xl mb-6">
                                              {!! $item->icon??'' !!}    

                    </div>
                    <h3 class="text-3xl font-black mb-4">
                                                            {{ localize($item->title)??'' }}


                    </h3>
                    <p class="text-lg text-white/90 leading-relaxed">
{!! localize($item->description)??'' !!}    

    </p>
                </div>
                   @endforeach
            </div>

                  @foreach ($about_usSection->sec_items('center')->get() as $key => $item)
            <!-- Our Story -->
            <div class="card-hover bg-white rounded-3xl p-10 shadow-2xl border-2 border-gray-100 mb-12">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-16 w-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                         {!! $item->icon !!}
                    </div>
                    <h3 class="text-3xl font-black text-gray-900">  
                                    {{ localize($item->title)??'' }}


                    </h3>
                </div>
                <div class="text-gray-600 leading-relaxed space-y-4 text-lg">
                    <p>
{!! localize($item->description)??'' !!}    

                    </p>
                   
                </div>
            </div>
                        @endforeach


                       @if (!empty($corevaluesSection))
                              <!-- Values -->
            <div class="mb-12">
                <div class="text-center mb-10">
                    <h3 class="text-3xl font-black text-gray-900 mb-3">
                                                {{ localize($corevaluesSection->title)??'' }}

                        {{-- قيمنا <span class="gradient-text">الأساسية</span> --}}
                    </h3>
                    <p class="text-gray-600">                                                         {{ localize($corevaluesSection->subtitle)??'' }}
        </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

                                      @foreach ($corevaluesSection->items()->get() as $key => $item)
  <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-2 border-gray-100 text-center">
                        <div class="inline-block p-4 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl mb-4">
                           {!! $item->icon !!}
                        </div>
                        <h4 class="text-xl font-black text-gray-900 mb-2"> 
                                                                            {{ localize($item->title)??'' }}

                        </h4>
                        <p class="text-gray-600 text-sm">      
                                                                        {{ localize($item->description)??'' }}
    
                        </p>
                    </div>
                                       @endforeach   
                    {{-- <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-2 border-gray-100 text-center">
                        <div class="inline-block p-4 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl mb-4">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-black text-gray-900 mb-2">الموثوقية</h4>
                        <p class="text-gray-600 text-sm">نضمن أعلى معايير الجودة والمصداقية</p>
                    </div>

                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-2 border-gray-100 text-center">
                        <div class="inline-block p-4 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl mb-4">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-black text-gray-900 mb-2">السرعة</h4>
                        <p class="text-gray-600 text-sm">نوفر خدمات سريعة وفعالة</p>
                    </div>

                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-2 border-gray-100 text-center">
                        <div class="inline-block p-4 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl mb-4">
                            <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-black text-gray-900 mb-2">الشراكة</h4>
                        <p class="text-gray-600 text-sm">نبني علاقات طويلة الأمد</p>
                    </div>

                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-2 border-gray-100 text-center">
                        <div class="inline-block p-4 bg-gradient-to-br from-orange-100 to-orange-200 rounded-2xl mb-4">
                            <svg class="w-10 h-10 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-black text-gray-900 mb-2">الابتكار</h4>
                        <p class="text-gray-600 text-sm">نستخدم أحدث التقنيات</p>
                    </div> --}}
                </div>
            </div>
            
                       @endif    
         

     
 

            <!-- CTA -->
        <div class="card-hover bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-12 text-white text-center shadow-2xl">
    <svg class="w-20 h-20 mx-auto mb-6 animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
    </svg>

    <h3 class="text-4xl font-black mb-4">
        {{ translate_inc('Join our family') }}
    </h3>

    <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
        {{ translate_inc('Whether you are a supplier looking for new clients or a customer searching for the best suppliers, we are here to serve you.') }}
    </p>

    <div class="flex flex-wrap gap-4 justify-center">
        <a href="/contact-us" wire:navigate  class="px-8 py-4 bg-white text-purple-600 font-black text-lg rounded-xl hover:shadow-2xl transition-all transform hover:scale-105">
            {{ translate_inc('Start Now For Free') }}
        </a>
        <a href="/contact-us" wire:navigate  class="px-8 py-4 bg-purple-800 text-white font-black text-lg rounded-xl hover:bg-purple-900 transition-all">
            {{ translate_inc('Chat with Our Team') }}
        </a>
    </div>
</div>

        </section>
          {{-- Close your eyes. Count to one. That is how long forever feels. --}}
</div>
