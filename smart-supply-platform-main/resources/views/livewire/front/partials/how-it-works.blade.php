@php
$how_it_worksSection = get_highlight_section_by_key('how-it-works');
 
@endphp
@if (!empty($how_it_worksSection))
 
<!-- How It Works Section -->
        <section dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"  class="py-20 px-4 lg:px-8 bg-white">
            <div class="container mx-auto">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-2 bg-gradient-to-r from-cyan-100 to-blue-100 rounded-full mb-4">
                        <span class="text-cyan-600 font-bold text-sm">🔄      


                             {{ localize($how_it_worksSection->subtitle)??'' }}
                        </span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
                                                     {{ localize($how_it_worksSection->title)??'' }}

                          
                        {{-- <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600">3 خطوات بسيطة</span> --}}
                    </h2>
                </div>

         @if (!empty($how_it_worksSection->sec_items('center')->get()))

                <div class="grid md:grid-cols-3 gap-8 relative">
                    <!-- Connection Line -->
                    <div class="hidden md:block absolute top-20 right-0 left-0 h-1 bg-gradient-to-r from-cyan-200 via-blue-200 to-indigo-200" style="top: 80px;"></div>

                      @foreach ($how_it_worksSection->sec_items('center')->get() as $key => $item)
                          
                    <!-- Step 1 -->
                    <div class="relative">
                        <div class="text-center">
                            <div class="relative inline-block">
                                <div class="h-32 w-32 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl relative z-10">
                                    <span class="text-5xl font-black text-white">{{ $key + 1 }}</span>
                                </div>
                                <div class="absolute -top-4 -right-4 h-16 w-16 bg-cyan-200 rounded-full opacity-50 animate-ping"></div>
                            </div>
                            <h3 class="text-2xl font-black text-gray-900 mb-3">   
                                                     {{ localize($item->title)??'' }}



                            </h3>
                            <p class="text-gray-600 leading-relaxed">
                                                     {{ localize($item->description)??'' }}
                            </p>
                        </div>
                    </div>
                      @endforeach 

                    {{-- <!-- Step 2 -->
                    <div class="relative">
                        <div class="text-center">
                            <div class="relative inline-block">
                                <div class="h-32 w-32 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl relative z-10">
                                    <span class="text-5xl font-black text-white">2</span>
                                </div>
                                <div class="absolute -top-4 -right-4 h-16 w-16 bg-blue-200 rounded-full opacity-50 animate-ping" style="animation-delay: 0.5s;"></div>
                            </div>
                            <h3 class="text-2xl font-black text-gray-900 mb-3">تصفح وتواصل</h3>
                            <p class="text-gray-600 leading-relaxed">
                                اختر من بين مئات الموردين أو الطلبات وابدأ التواصل المباشر
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative">
                        <div class="text-center">
                            <div class="relative inline-block">
                                <div class="h-32 w-32 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl relative z-10">
                                    <span class="text-5xl font-black text-white">3</span>
                                </div>
                                <div class="absolute -top-4 -right-4 h-16 w-16 bg-indigo-200 rounded-full opacity-50 animate-ping" style="animation-delay: 1s;"></div>
                            </div>
                            <h3 class="text-2xl font-black text-gray-900 mb-3">أتمم الصفقة</h3>
                            <p class="text-gray-600 leading-relaxed">
                                اتفق على التفاصيل وأتمم الصفقة بأمان عبر منصتنا الآمنة
                            </p>
                        </div>
                    </div> --}}
                </div>

                @endif        


            </div>
        </section>
@endif        