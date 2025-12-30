@php
$testimonialsSection = get_highlight_section_by_key('testimonials');
 
@endphp
@if (!empty($testimonialsSection))
<!-- Testimonials Section -->
    <section id="testimonials" class="py-20 px-4 lg:px-8 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-2 bg-yellow-100 rounded-full mb-4">
                    <span class="text-yellow-600 font-bold text-sm">⭐ 
                                                     {{ localize($testimonialsSection->subtitle)??'' }}

                                                    </span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
                                                     {{ localize($testimonialsSection->title)??'' }}
                    {{-- <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">عملاؤنا؟</span> --}}
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                                                     {{ localize($testimonialsSection->description)??'' }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                         @if (!empty($testimonialsSection->sec_items()->get()))
                      @foreach ($testimonialsSection->sec_items()->get() as $key => $item)

                <!-- Testimonial 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                    <div class="flex items-center gap-1 mb-4">
                        @for ($i = 0; $i < $item->value; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            
                        @endfor
                        {{-- <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> --}}
                        {{-- <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> --}}
                        {{-- <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> --}}
                        {{-- <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> --}}
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                                                     {{ localize($item->description)??'' }}

                    </p>
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
{{ $item->title ? mb_substr(localize($item->title), 0, 1) : '' }}

                        </div>
                        <div>
                            <p class="font-bold text-gray-900">   
                                                     {{ localize($item->title)??'' }}


                            </p>
                            <p class="text-sm text-gray-600">   
                                                                                 {{ localize($item->subtitle)??'' }}
    
                            </p>
                        </div>
                    </div>
                </div>
                                      @endforeach 
                @endif        


                
            </div>
        </div>
    </section>

    @endif 