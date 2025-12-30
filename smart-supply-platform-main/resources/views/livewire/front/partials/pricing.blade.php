<section id="pricing" class="py-20 px-4 lg:px-8 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <div class="inline-block px-4 py-2 bg-indigo-100 rounded-full mb-4">
                <span class="text-indigo-600 font-bold text-sm">💰 خطط الأسعار</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
                اختر الخطة المناسبة
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">لك</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                خطط مرنة وبأسعار تنافسية تناسب جميع احتياجاتك
            </p>
        </div>

        <!-- Pricing Toggle -->
        <div class="flex justify-center gap-4 mb-12">
            <button wire:click="setBillingCycle('monthly')" class="px-6 py-3 rounded-lg font-bold transition-all {{ $billingCycle === 'monthly' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700' }}">
                شهري
            </button>
            <button wire:click="setBillingCycle('yearly')" class="px-6 py-3 rounded-lg font-bold transition-all {{ $billingCycle === 'yearly' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700' }}">
                سنوي (توفير 20%)
            </button>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Starter Plan -->
            <div class="bg-white rounded-3xl p-8 shadow-lg border-2 border-gray-100 hover:shadow-2xl transition-all">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">الخطة الأساسية</h3>
                    <p class="text-gray-600 text-sm">للبدء والتجربة</p>
                </div>
                <div class="mb-6">
                    <span class="text-4xl font-black text-gray-900">مجاني</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">تصفح الموردين</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">إنشاء حساب</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">طلبات محدودة</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span class="text-gray-400">دعم أولوي</span>
                    </li>
                </ul>
                <button class="w-full px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-all">
                    ابدأ الآن
                </button>
            </div>

            <!-- Professional Plan -->
            <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-3xl p-8 shadow-2xl border-2 border-indigo-500 transform scale-105 relative">
                <div class="absolute -top-4 right-8 bg-yellow-400 text-gray-900 px-4 py-1 rounded-full font-bold text-sm">
                    الأكثر شهرة
                </div>
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-white mb-2">الخطة الاحترافية</h3>
                    <p class="text-indigo-100 text-sm">للشركات الناشئة</p>
                </div>
                <div class="mb-6">
                    <span class="text-4xl font-black text-white">
                        {{ $billingCycle === 'monthly' ? '99' : '950' }}
                    </span>
                    <span class="text-indigo-100 mr-2">
                        {{ $billingCycle === 'monthly' ? 'ريال/شهر' : 'ريال/سنة' }}
                    </span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-white">جميع مميزات الخطة الأساسية</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-white">طلبات غير محدودة</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-white">دعم أولوي</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-white">تحليلات متقدمة</span>
                    </li>
                </ul>
                <button class="w-full px-6 py-3 bg-white text-indigo-600 font-bold rounded-xl hover:bg-gray-100 transition-all">
                    اختر هذه الخطة
                </button>
            </div>

            <!-- Enterprise Plan -->
            <div class="bg-white rounded-3xl p-8 shadow-lg border-2 border-gray-100 hover:shadow-2xl transition-all">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">الخطة المؤسسية</h3>
                    <p class="text-gray-600 text-sm">للشركات الكبرى</p>
                </div>
                <div class="mb-6">
                    <span class="text-4xl font-black text-gray-900">مخصص</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">جميع المميزات</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">دعم مخصص 24/7</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">تكامل مخصص</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">تدريب مجاني</span>
                    </li>
                </ul>
                <button class="w-full px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all">
                    تواصل معنا
                </button>
            </div>
        </div>
    </div>
</section>