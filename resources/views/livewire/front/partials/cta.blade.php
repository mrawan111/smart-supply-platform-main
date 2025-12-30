@php
$ctajoinSection = get_highlight_section_by_key('cta-join');
 
@endphp
@if (!empty($ctajoinSection))
<!-- cta-join Section -->
    <section class="py-20 px-4 lg:px-8 bg-gradient-to-r from-indigo-600 to-purple-600">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl lg:text-5xl font-black text-white mb-6">
                                                     {{ localize($ctajoinSection->title)??'' }}
            </h2>
            <p class="text-xl text-indigo-100 mb-10 max-w-2xl mx-auto">
                                                     {{ localize($ctajoinSection->description)??'' }}
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                  @if (!empty($ctajoinSection->sec_items()->get()))
                      @foreach ($ctajoinSection->sec_items()->get() as $key => $item)
                      <a href="{{ $item->link }}"  class="px-10 py-5 bg-white text-indigo-600 font-bold rounded-xl shadow-2xl hover:shadow-3xl transition-all transform hover:scale-105 text-lg">
                                                     {{ localize($item->title)??'' }}
                </a>

                {{-- <button @click="showRegisterModal = true" class="px-10 py-5 bg-white text-indigo-600 font-bold rounded-xl shadow-2xl hover:shadow-3xl transition-all transform hover:scale-105 text-lg">
                    ابدأ التسجيل الآن
                </button>
                <button class="px-10 py-5 bg-transparent border-2 border-white text-white font-bold rounded-xl hover:bg-white hover:text-indigo-600 transition-all text-lg">
                    تواصل معنا
                </button> --}}
                            @endforeach 
                @endif        

            </div>
        </div>
    </section>

   @endif 