<div>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-purple-50 to-pink-50 py-6 sm:py-8 lg:py-12 px-3 sm:px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            {{-- Header Section --}}
            <div class="mb-8 lg:mb-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl shadow-lg mb-4 sm:mb-6 transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 mb-2 sm:mb-3 tracking-tight">استيراد المنتجات من API</h1>
                <p class="text-base sm:text-lg lg:text-xl text-gray-600 font-medium px-4">قم بجلب واستيراد المنتجات من أي رابط API خارجي</p>
                
                {{-- Language & Warehouse Selectors --}}
                <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-4 px-4">
                    {{-- Language Selector --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 bg-white rounded-xl shadow-lg px-4 sm:px-6 py-4 border border-gray-200 hover:shadow-xl transition-shadow duration-300 w-full sm:w-auto">
                        <label for="lang" class="text-sm font-bold text-gray-700 flex items-center gap-2 justify-center sm:justify-start">
                            <svg class="w-5 h-5 text-purple-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                            <span class="whitespace-nowrap">اللغة الأساسية</span>
                        </label>
                        <select wire:model="lang" id="lang" class="w-full sm:w-auto px-4 py-2.5 bg-gradient-to-br from-gray-50 to-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 cursor-pointer hover:border-purple-400">
                            <option value="0">اختر</option>
                            <option value="ar">العربية (AR)</option>
                            <option value="en">الإنجليزية (EN)</option>
                        </select>
                    </div>

                    {{-- Warehouse Selector --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 bg-white rounded-xl shadow-lg px-4 sm:px-6 py-4 border border-gray-200 hover:shadow-xl transition-shadow duration-300 w-full sm:w-auto">
                        <label for="warehouse_id" class="text-sm font-bold text-gray-700 flex items-center gap-2 justify-center sm:justify-start">
                            <svg class="w-5 h-5 text-purple-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="whitespace-nowrap">المستودع</span>
                        </label>
                        <select wire:model="warehouse_id" id="warehouse_id" class="w-full sm:w-auto px-4 py-2.5 bg-gradient-to-br from-gray-50 to-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 cursor-pointer hover:border-purple-400">
                            <option value="0">اختر المستودع</option>
                            @foreach (get_all_warehouses() as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Main Card --}}
            <div class="bg-white rounded-2xl lg:rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                {{-- Progress Steps --}}
                <div class="relative bg-gradient-to-r from-purple-600 via-pink-600 to-rose-600 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
                    </div>
                    <div class="relative flex items-center justify-between max-w-4xl mx-auto">
                        {{-- Step 1 --}}
                        <div class="flex flex-col items-center flex-1 relative z-10">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white rounded-full blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-300 {{ $step >= 1 ? 'animate-pulse' : '' }}"></div>
                                <div class="relative rounded-full h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 flex items-center justify-center border-3 sm:border-4 transition-all duration-500 transform hover:scale-110 {{ $step >= 1 ? 'border-white bg-white text-purple-600 shadow-2xl scale-110' : 'border-purple-300 bg-purple-500/20 text-white' }}">
                                    @if($step > 1)
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <span class="text-xl sm:text-2xl font-black">1</span>
                                    @endif
                                </div>
                            </div>
                            <span class="mt-2 sm:mt-4 text-xs sm:text-sm font-bold text-white drop-shadow-lg text-center">إعداد API</span>
                        </div>

                        {{-- Connector Line 1 --}}
                        <div class="flex-1 h-1 sm:h-1.5 mx-2 sm:mx-4 lg:mx-6 rounded-full transition-all duration-500 relative overflow-hidden {{ $step >= 2 ? 'bg-white shadow-lg' : 'bg-purple-400/50' }}">
                            @if($step >= 2)
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent animate-shimmer"></div>
                            @endif
                        </div>

                        {{-- Step 2 --}}
                        <div class="flex flex-col items-center flex-1 relative z-10">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white rounded-full blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-300 {{ $step >= 2 ? 'animate-pulse' : '' }}"></div>
                                <div class="relative rounded-full h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 flex items-center justify-center border-3 sm:border-4 transition-all duration-500 transform hover:scale-110 {{ $step >= 2 ? 'border-white bg-white text-purple-600 shadow-2xl scale-110' : 'border-purple-300 bg-purple-500/20 text-white' }}">
                                    @if($step > 2)
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <span class="text-xl sm:text-2xl font-black">2</span>
                                    @endif
                                </div>
                            </div>
                            <span class="mt-2 sm:mt-4 text-xs sm:text-sm font-bold text-white drop-shadow-lg text-center">ربط الحقول</span>
                        </div>

                        {{-- Connector Line 2 --}}
                        <div class="flex-1 h-1 sm:h-1.5 mx-2 sm:mx-4 lg:mx-6 rounded-full transition-all duration-500 relative overflow-hidden {{ $step >= 3 ? 'bg-white shadow-lg' : 'bg-purple-400/50' }}">
                            @if($step >= 3)
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent animate-shimmer"></div>
                            @endif
                        </div>

                        {{-- Step 3 --}}
                        <div class="flex flex-col items-center flex-1 relative z-10">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white rounded-full blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-300 {{ $step >= 3 ? 'animate-pulse' : '' }}"></div>
                                <div class="relative rounded-full h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 flex items-center justify-center border-3 sm:border-4 transition-all duration-500 transform hover:scale-110 {{ $step >= 3 ? 'border-white bg-white text-purple-600 shadow-2xl scale-110' : 'border-purple-300 bg-purple-500/20 text-white' }}">
                                    <span class="text-xl sm:text-2xl font-black">3</span>
                                </div>
                            </div>
                            <span class="mt-2 sm:mt-4 text-xs sm:text-sm font-bold text-white drop-shadow-lg text-center">معاينة واستيراد</span>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6 lg:p-12">
                    {{-- Flash Messages --}}
                    @if (session()->has('success'))
                        <div class="mb-6 sm:mb-8 rounded-xl sm:rounded-2xl bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 p-4 sm:p-6 flex items-start gap-3 sm:gap-4 shadow-lg animate-fade-in">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-green-500 flex items-center justify-center">
                                    <svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-black text-green-900 mb-1 text-base sm:text-lg">نجاح!</h3>
                                <p class="text-sm sm:text-base text-green-800 font-medium break-words">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="mb-6 sm:mb-8 rounded-xl sm:rounded-2xl bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 p-4 sm:p-6 flex items-start gap-3 sm:gap-4 shadow-lg animate-fade-in">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-red-500 flex items-center justify-center">
                                    <svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-black text-red-900 mb-1 text-base sm:text-lg">خطأ!</h3>
                                <p class="text-sm sm:text-base text-red-800 font-medium break-words">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Step 1: API Configuration --}}
                    @if ($step === 1)
                        <div class="max-w-4xl mx-auto space-y-6">
                            {{-- API URL --}}
                            <div class="bg-gradient-to-r from-white to-purple-50/30 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300">
                                <label class="block text-lg font-black text-gray-900 mb-3">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                        </svg>
                                        رابط API *
                                    </span>
                                </label>
                                <input wire:model="api_url" type="url" placeholder="https://api.example.com/products" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 font-medium">
                                @error('api_url') <span class="text-red-600 text-sm font-semibold mt-2 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- API Method --}}
                            <div class="bg-gradient-to-r from-white to-purple-50/30 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300">
                                <label class="block text-lg font-black text-gray-900 mb-3">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        طريقة الطلب *
                                    </span>
                                </label>
                                <select wire:model="api_method" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 font-bold cursor-pointer">
                                    <option value="GET">GET</option>
                                    <option value="POST">POST</option>
                                </select>
                            </div>

                            {{-- API Headers (Optional) --}}
                            <div class="bg-gradient-to-r from-white to-purple-50/30 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300">
                                <label class="block text-lg font-black text-gray-900 mb-3">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        Headers (اختياري)
                                    </span>
                                </label>
                                <textarea wire:model="api_headers" rows="4" placeholder="Authorization: Bearer token&#10;Content-Type: application/json" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 font-mono text-sm"></textarea>
                                <p class="text-sm text-gray-600 mt-2">كل سطر يحتوي على Header واحد بصيغة: Key: Value</p>
                            </div>

                            {{-- API Body (for POST) --}}
                            @if($api_method === 'POST')
                                <div class="bg-gradient-to-r from-white to-purple-50/30 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300">
                                    <label class="block text-lg font-black text-gray-900 mb-3">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Request Body (JSON)
                                        </span>
                                    </label>
                                    <textarea wire:model="api_body" rows="6" placeholder='{"key": "value"}' class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 font-mono text-sm"></textarea>
                                </div>
                            @endif

                            {{-- Data Path (Optional) --}}
                            <div class="bg-gradient-to-r from-white to-purple-50/30 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300">
                                <label class="block text-lg font-black text-gray-900 mb-3">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                        </svg>
                                        مسار البيانات (اختياري)
                                    </span>
                                </label>
                                <input wire:model="data_path" type="text" placeholder="data.products أو products أو items" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 font-medium">
                                <p class="text-sm text-gray-600 mt-2">اتركه فارغاً للكشف التلقائي. استخدم النقطة (.) للمستويات المتداخلة</p>
                            </div>

                            {{-- Fetch Button --}}
                            <div class="flex justify-end pt-6">
                                <button wire:click="fetchData" wire:loading.attr="disabled" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-black hover:from-purple-700 hover:to-pink-700 shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center gap-3 transform hover:scale-105">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    جلب البيانات
                                </button>
                            </div>

                            <div wire:loading wire:target="fetchData" class="mt-6">
                                <div class="flex justify-center items-center gap-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 border-2 border-purple-300 shadow-lg">
                                    <svg class="animate-spin h-8 w-8 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-lg font-black text-purple-800">جاري جلب البيانات...</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Step 2: Field Mapping --}}
                    @if ($step === 2)
                        <div>
                            <div class="text-center mb-8">
                                <h3 class="text-2xl sm:text-3xl font-black text-gray-900 mb-2">ربط الحقول</h3>
                                <p class="text-base sm:text-lg text-gray-600 font-medium">تم العثور على {{ count($products) }} منتج</p>
                            </div>

                            <div class="max-w-4xl mx-auto space-y-5 mb-8">
                                @foreach ($targetFields as $key => $label)
                                    <div class="bg-gradient-to-r from-white to-purple-50/30 rounded-xl p-6 border-2 border-gray-200 hover:border-purple-400 hover:shadow-xl transition-all duration-300">
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                                            <label class="flex-shrink-0 w-full sm:w-40 font-black text-gray-900 text-lg">{{ $label }}</label>
                                            <div class="flex-shrink-0 hidden sm:block">
                                                <svg class="w-6 h-6 text-purple-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                                </svg>
                                            </div>
                                            <select wire:model="fieldMapping.{{ $key }}" class="flex-1 border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-200 bg-white font-bold text-gray-700 cursor-pointer">
                                                <option value="">-- اختر الحقل --</option>
                                                @foreach ($this->getAvailableFields() as $field)
                                                    <option value="{{ $field }}">{{ $field }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Preview Table --}}
                            @if (count($products) > 0)
                                <div class="mt-10">
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-t-2xl p-5 border-2 border-purple-600">
                                        <h4 class="text-xl font-black text-white flex items-center gap-3">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            معاينة البيانات (أول 5 منتجات)
                                        </h4>
                                    </div>
                                    <div class="overflow-x-auto rounded-b-2xl border-2 border-purple-600 border-t-0 shadow-xl">
                                        <table class="min-w-full divide-y divide-gray-300">
                                            <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                                <tr>
                                                    @foreach ($this->getAvailableFields() as $field)
                                                        <th class="px-6 py-4 text-right text-xs font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">
                                                            {{ $field }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach (array_slice($products, 0, 5) as $index => $product)
                                                    <tr class="hover:bg-purple-50 transition-colors duration-150 {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                        @foreach ($this->getAvailableFields() as $field)
                                                            <td class="px-6 py-4 text-sm text-gray-900 font-medium whitespace-nowrap">{{ $product[$field] ?? '' }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 mt-10 pt-8 border-t-2 border-gray-200">
                                <button wire:click="back" class="w-full sm:w-auto px-8 py-4 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 hover:shadow-lg transition-all duration-200 flex items-center justify-center transform hover:-translate-x-1">
                                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    رجوع
                                </button>
                                <button wire:click="preview" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-black hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-2xl transition-all duration-200 flex items-center justify-center transform hover:translate-x-1">
                                    التالي: معاينة
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- Step 3: Preview & Import --}}
                    @if ($step === 3)
                        <div>
                            <div class="text-center mb-10">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl mb-4 shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-3xl font-black text-gray-900 mb-3">معاينة البيانات المربوطة</h3>
                                <p class="text-lg text-gray-600 font-medium">راجع البيانات قبل الاستيراد</p>
                            </div>

                            <div class="rounded-2xl border-2 border-gray-300 overflow-hidden shadow-2xl mb-8">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gradient-to-r from-green-500 to-emerald-600">
                                            <tr>
                                                @foreach ($targetFields as $key => $label)
                                                    @if (!empty($fieldMapping[$key]))
                                                        <th class="px-6 py-5 text-right text-sm font-black text-white uppercase tracking-wider whitespace-nowrap">
                                                            {{ $label }}
                                                        </th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach (array_slice($products, 0, 5) as $index => $product)
                                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                    @foreach ($targetFields as $key => $label)
                                                        @if (!empty($fieldMapping[$key]))
                                                            <td class="px-6 py-5 text-sm text-gray-900 font-bold whitespace-nowrap">
                                                                {{ $product[$fieldMapping[$key]] ?? '' }}
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-400 rounded-2xl p-6 mb-10 shadow-lg">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 rounded-full bg-amber-500 flex items-center justify-center">
                                            <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-black text-amber-900 mb-2 text-lg">ملاحظة هامة</p>
                                        <p class="text-base text-amber-800 font-medium leading-relaxed">
                                            هذا عرض لأول <span class="font-black">5 منتجات</span> فقط. عند الضغط على "استيراد البيانات"، سيتم استيراد <span class="font-black">جميع المنتجات ({{ count($products) }} منتج)</span> إلى المستودع المحدد.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 pt-8 border-t-2 border-gray-200">
                                <button wire:click="back" class="w-full sm:w-auto px-8 py-4 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 hover:shadow-lg transition-all duration-200 flex items-center justify-center transform hover:-translate-x-1">
                                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    رجوع
                                </button>
                                <button wire:click="import" class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-black hover:from-green-700 hover:to-emerald-700 shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center justify-center text-lg transform hover:scale-105">
                                    <svg class="w-7 h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    استيراد البيانات
                                </button>
                            </div>

                            <div wire:loading wire:target="import" class="mt-8">
                                <div class="flex justify-center items-center gap-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 border-2 border-blue-300 shadow-xl">
                                    <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xl font-black text-blue-800">جاري استيراد البيانات...</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Footer Info --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500 font-medium">
                    قم بجلب واستيراد المنتجات من أي API خارجي بسهولة وأمان
                </p>
            </div>
        </div>
    </div>

    <style>
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .animate-shimmer {
        animation: shimmer 2s infinite;
    }

    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.5s ease-out;
    }

    @media (max-width: 640px) {
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 640px) {
        button, select, input, textarea {
            min-height: 44px;
        }
    }
    </style>
</div>