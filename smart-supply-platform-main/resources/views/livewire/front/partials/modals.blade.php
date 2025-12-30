<div>

    <!-- Login Modal -->
@if($showLoginModal)
<div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-end sm:items-center justify-center z-50 p-0 sm:p-4 animate-fadeIn" wire:click="closeModals">
    <div wire:click.stop class="bg-white rounded-t-3xl sm:rounded-3xl w-full sm:max-w-md shadow-2xl relative overflow-hidden animate-slideUp sm:animate-scaleIn">
        
        <!-- Close Button -->
        <button wire:click="closeModals" class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Scrollable Content -->
        <div class="max-h-[90vh] sm:max-h-[85vh] overflow-y-auto custom-scrollbar">
            <div class="p-6 sm:p-8 lg:p-10">
                
                <!-- Drag Indicator (Mobile Only) -->
                <div class="sm:hidden w-12 h-1 bg-gray-300 rounded-full mx-auto mb-6"></div>

                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="relative inline-block mb-4">
                        <div class="h-16 w-16 sm:h-20 sm:w-20 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl sm:rounded-3xl flex items-center justify-center shadow-xl transform hover:scale-105 transition-transform">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full border-4 border-white"></div>
                    </div>
                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">تسجيل الدخول</h3>
                    <p class="text-gray-500 text-sm sm:text-base">مرحباً بعودتك إلى المنصة</p>
                </div>

                <!-- Login Form -->
                <form wire:submit.prevent="login" class="space-y-5">
                    
                    <!-- Email Input -->
                    <div class="group">
                        <label class="block text-sm font-bold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">البريد الإلكتروني</label>
                        <div class="relative">
                            <input type="email" 
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                   placeholder="example@email.com"
                                   required>
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="group">
                        <label class="block text-sm font-bold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">كلمة المرور</label>
                        <div class="relative">
                            <input type="password" 
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                                   placeholder="••••••••"
                                   required>
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" class="w-4 h-4 sm:w-5 sm:h-5 rounded-lg border-2 border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-200 transition-all">
                            <span class="text-gray-600 group-hover:text-gray-900 transition-colors">تذكرني</span>
                        </label>
                        <a href="#" class="text-indigo-600 font-bold hover:text-indigo-700 hover:underline transition-all">نسيت كلمة المرور؟</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full px-6 py-3.5 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:scale-[1.02] active:scale-[0.98] text-base sm:text-lg relative overflow-hidden group">
                        <span class="relative z-10">تسجيل الدخول</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6 sm:my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t-2 border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500 font-medium">أو</span>
                    </div>
                </div>

                <!-- Register Link -->
                <div class="text-center">
                    <p class="text-gray-600 text-sm sm:text-base">
                        ليس لديك حساب؟
                        <button wire:click="openRegisterModal" 
                                class="text-indigo-600 font-bold hover:text-indigo-700 hover:underline transition-all">
                            إنشاء حساب جديد
                        </button>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Register Modal -->
@if($showRegisterModal)
<div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-end sm:items-center justify-center z-50 p-0 sm:p-4 animate-fadeIn" wire:click="closeModals">
    <div wire:click.stop class="bg-white rounded-t-3xl sm:rounded-3xl w-full sm:max-w-lg shadow-2xl relative overflow-hidden animate-slideUp sm:animate-scaleIn">
        
        <!-- Close Button -->
        <button wire:click="closeModals" class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Scrollable Content -->
        <div class="max-h-[92vh] sm:max-h-[85vh] overflow-y-auto custom-scrollbar">
            <div class="p-6 sm:p-8 lg:p-10">
                
                <!-- Drag Indicator (Mobile Only) -->
                <div class="sm:hidden w-12 h-1 bg-gray-300 rounded-full mx-auto mb-6"></div>

                <!-- Header -->
                <div class="text-center mb-6 sm:mb-8">
                    <div class="relative inline-block mb-4">
                        <div class="h-16 w-16 sm:h-20 sm:w-20 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl sm:rounded-3xl flex items-center justify-center shadow-xl transform hover:scale-105 transition-transform">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-blue-500 rounded-full border-4 border-white flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">إنشاء حساب جديد</h3>
                    <p class="text-gray-500 text-sm sm:text-base">انضم إلى منصتنا الآن</p>
                </div>

                <!-- Account Type Tabs -->
                <div class="flex gap-2 mb-6 sm:mb-8 p-1 bg-gray-100 rounded-xl sm:rounded-2xl">
                    <button wire:click="setAccountType('client')" 
                            class="flex-1 py-3 sm:py-3.5 font-bold text-sm sm:text-base rounded-lg sm:rounded-xl transition-all {{ $accountType === 'client' ? 'bg-white text-indigo-600 shadow-md' : 'text-gray-600 hover:text-gray-900' }}">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            عميل
                        </span>
                    </button>
                    <button wire:click="setAccountType('seller')" 
                            class="flex-1 py-3 sm:py-3.5 font-bold text-sm sm:text-base rounded-lg sm:rounded-xl transition-all {{ $accountType === 'seller' ? 'bg-white text-indigo-600 shadow-md' : 'text-gray-600 hover:text-gray-900' }}">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            مورد
                        </span>
                    </button>
                </div>

                <!-- Register Form -->
                <form wire:submit.prevent="register" class="space-y-4 sm:space-y-5">
                    
                    <!-- Full Name -->
                    <div class="group">
                        <label class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل</label>
                        <input type="text" 
                               class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                               placeholder="أدخل الاسم الكامل"
                               required>
                    </div>

                    <!-- Email -->
                    <div class="group">
                        <label class="block text-sm font-bold text-gray-700 mb-2">البريد الإلكتروني</label>
                        <input type="email" 
                               class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                               placeholder="example@email.com"
                               required>
                    </div>

                    <!-- Phone -->
                    <div class="group">
                        <label class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                        <input type="tel" 
                               class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                               placeholder="+20 123 456 7890"
                               required>
                    </div>

                    <!-- Password -->
                    <div class="group">
                        <label class="block text-sm font-bold text-gray-700 mb-2">كلمة المرور</label>
                        <input type="password" 
                               class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-gray-50 focus:bg-white" 
                               placeholder="••••••••"
                               required>
                    </div>

                    <!-- Seller-specific Fields -->
                    @if($accountType === 'seller')
                    <div class="space-y-4 sm:space-y-5 p-4 sm:p-5 bg-indigo-50 rounded-xl sm:rounded-2xl border-2 border-indigo-100">
                        <div class="flex items-center gap-2 text-indigo-700 mb-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                            <span class="font-bold text-sm">معلومات المورد</span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">اسم الشركة/المتجر</label>
                            <input type="text" 
                                   class="w-full px-4 py-3 sm:py-3.5 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-sm sm:text-base bg-white" 
                                   placeholder="اسم الشركة"
                                   required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">المستندات المطلوبة</label>
                            <div class="relative">
                                <input type="file" 
                                       class="w-full px-4 py-3 sm:py-3.5 border-2 border-dashed border-gray-300 rounded-xl sm:rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 focus:outline-none transition-all text-xs sm:text-sm bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       required>
                            </div>
                            <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                البطاقة الشخصية أو السجل التجاري (PDF, JPG, PNG)
                            </p>
                        </div>
                    </div>
                    @endif

                    <!-- Terms & Conditions -->
                    <label class="flex items-start gap-3 cursor-pointer group p-3 sm:p-4 rounded-xl hover:bg-gray-50 transition-colors">
                        <input type="checkbox" 
                               class="w-4 h-4 sm:w-5 sm:h-5 mt-0.5 rounded-lg border-2 border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-200 transition-all"
                               required>
                        <span class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                            أوافق على 
                            <a href="#" class="text-indigo-600 font-bold hover:underline">شروط الخدمة</a> 
                            و
                            <a href="#" class="text-indigo-600 font-bold hover:underline">سياسة الخصوصية</a>
                        </span>
                    </label>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full px-6 py-3.5 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:scale-[1.02] active:scale-[0.98] text-base sm:text-lg relative overflow-hidden group">
                        <span class="relative z-10">إنشاء الحساب</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6 sm:my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t-2 border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500 font-medium">أو</span>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="text-center">
                    <p class="text-gray-600 text-sm sm:text-base">
                        هل لديك حساب بالفعل؟
                        <button wire:click="openLoginModal" 
                                class="text-indigo-600 font-bold hover:text-indigo-700 hover:underline transition-all">
                            تسجيل الدخول
                        </button>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Add these animations to your CSS file -->
<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

@keyframes scaleIn {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}

.animate-slideUp {
    animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.animate-scaleIn {
    animation: scaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #c7d2fe;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #a5b4fc;
}
</style>
</div>