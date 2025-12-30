<div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- ============================================
            HEADER SECTION
        ============================================ --}}
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">
                        استيراد منتجات كمتغيرات
                    </h1>
                    <p class="text-gray-600 text-sm lg:text-base">
                        ارفع ملف Excel، تحقق من التطابق، ثم أضف المنتجات المطابقة كمتغيرات
                    </p>
                </div>
                
                <a href="{{ route('employee.products.download-template') }}" 
                   class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg hover:from-green-700 hover:to-green-800 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    تحميل القالب
                </a>
            </div>
        </div>

        {{-- ============================================
            PROGRESS STEPPER
        ============================================ --}}
        <div class="mb-8">
            <div class="flex items-center justify-center">
                {{-- Step 1: Upload --}}
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full transition-all duration-300 
                        {{ $step >= 1 ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                        @if($step > 1)
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @else
                            <span class="text-lg font-bold">1</span>
                        @endif
                    </div>
                    <span class="mr-3 text-sm font-semibold {{ $step >= 1 ? 'text-blue-600' : 'text-gray-500' }}">
                        رفع الملف
                    </span>
                </div>
                
                <div class="w-20 h-1 mx-2 transition-all duration-300 {{ $step >= 2 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>
                
                {{-- Step 2: Preview --}}
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full transition-all duration-300 
                        {{ $step >= 2 ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                        @if($step > 2)
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @else
                            <span class="text-lg font-bold">2</span>
                        @endif
                    </div>
                    <span class="mr-3 text-sm font-semibold {{ $step >= 2 ? 'text-blue-600' : 'text-gray-500' }}">
                        المعاينة والاختيار
                    </span>
                </div>
                
                <div class="w-20 h-1 mx-2 transition-all duration-300 {{ $step >= 3 ? 'bg-blue-600' : 'bg-gray-300' }}"></div>
                
                {{-- Step 3: Complete --}}
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full transition-all duration-300 
                        {{ $step >= 3 ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                        <span class="text-lg font-bold">3</span>
                    </div>
                    <span class="mr-3 text-sm font-semibold {{ $step >= 3 ? 'text-blue-600' : 'text-gray-500' }}">
                        مكتمل
                    </span>
                </div>
            </div>
        </div>

        {{-- ============================================
            FLASH MESSAGES
        ============================================ --}}
        @if (session()->has('error'))
            <div class="mb-6 bg-red-50 border-r-4 border-red-500 p-4 rounded-lg shadow-sm animate-pulse">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-500 ml-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if (session()->has('info'))
            <div class="mb-6 bg-blue-50 border-r-4 border-blue-500 p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-blue-500 ml-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-blue-800 font-medium">{{ session('info') }}</p>
                </div>
            </div>
        @endif

        {{-- ============================================
            STEP 1: FILE UPLOAD & SETTINGS
        ============================================ --}}
        @if($step === 1)
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-7 h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        إعدادات الاستيراد
                    </h2>
                </div>

                <div class="p-8">
                    {{-- Settings Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        {{-- Warehouse Selection --}}
                        @if(isset($warehouses) && $warehouses->count() > 0)
                            <div>
                                <label for="selectedWarehouseId" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    {{ translate_inc('choose_warehouse') }}
                                </label>
                                <select wire:model="selectedWarehouseId" id="selectedWarehouseId" 
                                    class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedWarehouseId')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        {{-- Default Stock Quantity --}}
                        <div>
                            <label for="defaultStock" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                الكمية الافتراضية للمخزون
                            </label>
                            <input type="number" wire:model="defaultStock" id="defaultStock" min="0" 
                                placeholder="أدخل الكمية الافتراضية (اختياري)"
                                class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-green-500/20 focus:border-green-500 transition-all">
                            <p class="mt-1 text-xs text-gray-500">ستستخدم هذه الكمية للمنتجات التي لا تحتوي على كمية في الملف</p>
                            @error('defaultStock')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Similarity Score --}}
                        <div>
                            <label for="minSimilarityScore" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                نسبة التطابق المطلوبة
                            </label>
                            <input type="number" wire:model="minSimilarityScore" id="minSimilarityScore" 
                                step="0.01" min="0" max="1"
                                class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all">
                            <p class="mt-1 text-xs text-gray-500">من 0.0 إلى 1.0 (يُنصح بـ 0.85 أو أعلى)</p>
                            @error('minSimilarityScore')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- AI Model Selection --}}
                        <div>
                            <label for="selectedModel" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                نموذج AI
                            </label>
                            <select wire:model="selectedModel" id="selectedModel" 
                                class="w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                <option value="llama-8b">Llama 8B (سريع)</option>
                                <option value="llama-70b">Llama 70B (دقيق)</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">نموذج 70B أكثر دقة لكنه أبطأ</p>
                        </div>
                    </div>

                    {{-- File Upload Area --}}
                    <div class="border-3 border-dashed border-gray-300 rounded-2xl p-12 text-center bg-gradient-to-br from-gray-50 to-blue-50 hover:from-blue-50 hover:to-gray-50 transition-all duration-300">
                        @if (!$file)
                            <svg class="mx-auto h-20 w-20 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <label class="cursor-pointer inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-lg font-bold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                اختر ملف Excel
                                <input type="file" wire:model="file" accept=".xlsx,.xls,.csv" class="hidden">
                            </label>
                            <p class="mt-4 text-sm text-gray-600 font-medium">XLSX, XLS أو CSV (حجم أقصى: 10MB)</p>
                        @else
                            <div class="flex items-center justify-center space-x-reverse space-x-6 bg-white p-6 rounded-xl shadow-md">
                                <svg class="h-16 w-16 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                </svg>
                                <div class="text-right flex-1">
                                    <p class="text-lg font-bold text-gray-900">{{ $file->getClientOriginalName() }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ round($file->getSize() / 1024, 2) }} KB</p>
                                </div>
                                <button wire:click="removeFile" type="button" 
                                    class="text-red-600 hover:text-red-800 hover:bg-red-50 p-3 rounded-lg transition-all">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>

                    @error('file')
                        <p class="mt-3 text-sm text-red-600 text-center font-medium">{{ $message }}</p>
                    @enderror

                    {{-- Process Button --}}
                    @if ($file && !$isMatching)
                        <div class="mt-8 flex justify-center">
                            <button wire:click="processFile" type="button" 
                                class="px-10 py-4 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 text-white text-lg font-bold rounded-xl hover:from-blue-700 hover:via-blue-800 hover:to-indigo-800 transition-all shadow-xl hover:shadow-2xl transform hover:scale-105">
                                <svg class="inline-block w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                معالجة الملف والبحث عن التطابقات
                            </button>
                        </div>
                    @endif

                    {{-- Loading State --}}
                    @if($isMatching)
                        <div class="mt-8">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-8 shadow-lg">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="animate-spin h-12 w-12 text-blue-600 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <h3 class="text-xl font-bold text-blue-900 mb-2">جاري المعالجة...</h3>
                                    <p class="text-blue-700 text-center">نقوم بتحليل الملف والبحث عن المنتجات المطابقة باستخدام الذكاء الاصطناعي</p>
                                    <p class="text-sm text-blue-600 mt-4">قد تستغرق هذه العملية عدة دقائق...</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Instructions --}}
                    <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 border-r-4 border-blue-500 p-6 rounded-xl shadow-sm">
                        <h3 class="text-lg font-bold text-blue-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            📋 تنسيق الملف المطلوب
                        </h3>
                        <div class="text-sm text-blue-900 space-y-3">
                            <p class="font-bold">الأعمدة بالترتيب:</p>
                            <div class="bg-white p-4 rounded-lg shadow-sm space-y-2">
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">A</span>
                                    <div><strong>اسم المنتج بالإنجليزي (Name EN)</strong> - اختياري</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">B</span>
                                    <div><strong>اسم المنتج بالعربي (Name AR)</strong> - مطلوب للمطابقة</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">C</span>
                                    <div><strong>الفارماكولوجي (Pharmacology)</strong> - اختياري</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center text-xs font-bold">D</span>
                                    <div><strong>السعر (Price)</strong> - إجباري ⚠️</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center text-xs font-bold">E</span>
                                    <div><strong>SKU</strong> - اختياري (موصى به للتطابق السريع) ✓</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">F</span>
                                    <div><strong>الاسم العلمي (Scientific Name)</strong> - اختياري</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">G</span>
                                    <div><strong>الشركة المصنعة (Manufacturer)</strong> - اختياري</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="flex-shrink-0 w-6 h-6 bg-purple-600 text-white rounded-full flex items-center justify-center text-xs font-bold">H</span>
                                    <div><strong>كمية المخزون (Stock Quantity)</strong> - اختياري (سيتم استخدام الكمية الافتراضية)</div>
                                </div>
                            </div>
                            
                            <div class="mt-4 p-4 bg-white rounded-lg shadow-sm border-2 border-blue-200">
                                <p class="font-bold text-blue-900 mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    💡 خطوات الاستخدام
                                </p>
                                <ol class="list-decimal list-inside space-y-2 text-blue-800">
                                    <li class="font-medium">اضغط على زر "تحميل القالب" في أعلى الصفحة</li>
                                    <li class="font-medium">افتح القالب وأدخل بيانات المنتجات في الأعمدة المحددة</li>
                                    <li class="font-medium">احذف الأمثلة الموجودة في القالب</li>
                                    <li class="font-medium">تأكد من ملء عمود السعر (إجباري)</li>
                                    <li class="font-medium">احفظ الملف وارفعه هنا</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ============================================
            STEP 2: PREVIEW & SELECT PRODUCTS
        ============================================ --}}
        @if($step === 2)
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <svg class="w-7 h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            معاينة واختيار المنتجات
                        </h2>
                        <div class="flex gap-3 flex-wrap">
                            <button wire:click="selectAll" type="button" 
                                class="px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="inline w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                اختيار الكل
                            </button>
                            <button wire:click="deselectAll" type="button" 
                                class="px-5 py-2.5 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="inline w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                إلغاء الكل
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    {{-- Summary Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        {{-- Total Products --}}
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-xl p-6 shadow-md hover:shadow-lg transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-blue-700 font-bold mb-1">إجمالي المنتجات</p>
                                    <p class="text-4xl font-extrabold text-blue-900">{{ count($excelProducts) }}</p>
                                </div>
                                <div class="p-4 bg-blue-200 rounded-full">
                                    <svg class="w-8 h-8 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Matched Products --}}
                        <div class="bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-xl p-6 shadow-md hover:shadow-lg transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-green-700 font-bold mb-1">تم العثور على تطابق</p>
                                    <p class="text-4xl font-extrabold text-green-900">{{ collect($excelProducts)->where('match.found', true)->count() }}</p>
                                </div>
                                <div class="p-4 bg-green-200 rounded-full">
                                    <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Selected for Import --}}
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-200 rounded-xl p-6 shadow-md hover:shadow-lg transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-purple-700 font-bold mb-1">المحدد للاستيراد</p>
                                    <p class="text-4xl font-extrabold text-purple-900">{{ collect($excelProducts)->where('selected', true)->count() }}</p>
                                </div>
                                <div class="p-4 bg-purple-200 rounded-full">
                                    <svg class="w-8 h-8 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Products List --}}
                    <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2 custom-scrollbar">
                        @forelse($excelProducts as $index => $product)
                            <div class="border-2 rounded-xl p-5 transition-all duration-300 hover:shadow-lg
                                {{ $product['match']['found'] 
                                    ? 'bg-gradient-to-r from-green-50 to-emerald-50 border-green-300 hover:border-green-400' 
                                    : 'bg-gradient-to-r from-red-50 to-pink-50 border-red-300 hover:border-red-400' }}">
                                
                                <div class="flex items-start gap-4">
                                    {{-- Checkbox --}}
                                    <div class="flex-shrink-0 pt-1">
                                        @if($product['match']['found'])
                                            <input type="checkbox" 
                                                   wire:click="toggleProduct({{ $index }})"
                                                   {{ $product['selected'] ? 'checked' : '' }}
                                                   class="h-6 w-6 text-blue-600 rounded-lg border-2 border-gray-300 focus:ring-4 focus:ring-blue-500/20 cursor-pointer transition-all">
                                        @else
                                            <div class="h-6 w-6 bg-gray-300 rounded-lg border-2 border-gray-400"></div>
                                        @endif
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex-1 min-w-0">
                                        {{-- Product Name --}}
                                        <h3 class="text-lg font-bold text-gray-900 mb-2 flex items-center gap-2 flex-wrap">
                                            <span>{{ $product['name_ar'] ?: $product['name_en'] ?: $product['name'] }}</span>
                                            @if($product['name_en'] && $product['name_ar'])
                                                <span class="text-sm text-gray-600 font-normal">({{ $product['name_en'] }})</span>
                                            @endif
                                        </h3>
                                        
                                        {{-- Match Status --}}
                                        @if($product['match']['found'])
                                            <div class="flex items-center gap-2 mb-3 p-3 bg-white rounded-lg shadow-sm">
                                                <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <div class="flex-1">
                                                    <p class="text-green-700 font-bold">مطابق مع:</p>
                                                    <p class="text-gray-800">{{ $product['match']['product_name_ar'] ?: $product['match']['product_name_en'] }}</p>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-2 mb-3 p-3 bg-white rounded-lg shadow-sm">
                                                <svg class="w-6 h-6 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-red-700 font-bold">لم يتم العثور على تطابق</span>
                                            </div>
                                        @endif

                                        {{-- Product Details --}}
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm mb-3">
                                            @if(!empty($product['sku']))
                                                <div class="bg-white p-2 rounded-lg">
                                                    <span class="font-bold text-gray-700">SKU:</span>
                                                    <span class="text-gray-900">{{ $product['sku'] }}</span>
                                                </div>
                                            @endif
                                            @if($product['price'] > 0)
                                                <div class="bg-white p-2 rounded-lg">
                                                    <span class="font-bold text-gray-700">السعر:</span>
                                                    <span class="text-green-600 font-bold">{{ number_format($product['price'], 2) }} ج.م</span>
                                                </div>
                                            @endif
                                            @if(!empty($product['stock_quantity']))
                                                <div class="bg-white p-2 rounded-lg">
                                                    <span class="font-bold text-gray-700">الكمية:</span>
                                                    <span class="text-blue-600 font-bold">{{ $product['stock_quantity'] }}</span>
                                                </div>
                                            @endif
                                            @if(!empty($product['scientific_name']))
                                                <div class="bg-white p-2 rounded-lg">
                                                    <span class="font-bold text-gray-700">الاسم العلمي:</span>
                                                    <span class="text-gray-900">{{ $product['scientific_name'] }}</span>
                                                </div>
                                            @endif
                                            @if(!empty($product['pharmacology']))
                                                <div class="bg-white p-2 rounded-lg">
                                                    <span class="font-bold text-gray-700">الفارماكولوجي:</span>
                                                    <span class="text-gray-900">{{ $product['pharmacology'] }}</span>
                                                </div>
                                            @endif
                                            @if(!empty($product['manufacturer']))
                                                <div class="bg-white p-2 rounded-lg">
                                                    <span class="font-bold text-gray-700">الشركة المصنعة:</span>
                                                    <span class="text-gray-900">{{ $product['manufacturer'] }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Match Badges --}}
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="inline-flex items-center px-3 py-1.5 text-xs font-bold rounded-full
                                                {{ $product['match']['match_type'] === 'SKU Match' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 
                                                   ($product['match']['match_type'] === 'Exact Name Match' ? 'bg-green-100 text-green-800 border border-green-200' :
                                                   ($product['match']['match_type'] === 'AI Match' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 
                                                   'bg-gray-100 text-gray-800 border border-gray-200')) }}">
                                                {{ $product['match']['match_type'] }}
                                            </span>
                                            
                                            @if($product['match']['similarity_score'] > 0)
                                                <span class="inline-flex items-center px-3 py-1.5 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                    <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                    دقة: {{ round($product['match']['similarity_score'] * 100) }}%
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Match Reason --}}
                                        <p class="mt-3 text-sm text-gray-700 bg-white p-2 rounded-lg italic">
                                            {{ $product['match']['reason'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-gray-500 font-medium">لا توجد منتجات للعرض</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-8 flex flex-col sm:flex-row justify-between gap-4">
                        <button wire:click="resetImport" type="button" 
                            class="px-8 py-3 bg-gray-600 text-white font-bold rounded-xl hover:bg-gray-700 transition-all shadow-lg hover:shadow-xl">
                            <svg class="inline w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            إلغاء
                        </button>
                        
                        <button wire:click="confirmImport" 
                                type="button"
                                {{ collect($excelProducts)->where('selected', true)->count() === 0 ? 'disabled' : '' }}
                                class="px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-700 text-white font-bold rounded-xl hover:from-green-700 hover:to-emerald-800 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed disabled:from-gray-400 disabled:to-gray-500">
                            <svg class="inline w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            تأكيد الاستيراد ({{ collect($excelProducts)->where('selected', true)->count() }} منتج)
                        </button>
                    </div>

                    {{-- Importing Loading State --}}
                    @if($isImporting)
                        <div class="mt-6">
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 shadow-lg">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="animate-spin h-10 w-10 text-green-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <p class="text-lg font-bold text-green-800">جاري إضافة المنتجات...</p>
                                    <p class="text-sm text-green-700 mt-2">الرجاء عدم إغلاق الصفحة</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif


        <!-- Step 3: Complete -->
        @if($step === 3)
            <div class="bg-white shadow-lg rounded-xl p-8">
                <div class="text-center mb-8">
                    <svg class="mx-auto h-20 w-20 text-green-500 mb-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">تم الاستيراد بنجاح! 🎉</h2>
                    <p class="text-gray-600">تمت إضافة المنتجات كمتغيرات للمنتجات الأساسية</p>
                </div>

                <!-- Success Results -->
                @if(count($importResults['success']) > 0)
                    <div class="bg-green-50 border border-green-300 rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-bold text-green-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            تم بنجاح ({{ count($importResults['success']) }})
                        </h3>
                        <div class="space-y-2 max-h-60 overflow-y-auto">
                            @foreach($importResults['success'] as $success)
                                <p class="text-sm text-green-800 bg-white p-2 rounded">✓ {{ $success }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Error Results -->
                @if(count($importResults['errors']) > 0)
                    <div class="bg-red-50 border border-red-300 rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-bold text-red-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1أخطاء ({{ count($importResults['errors']) }})
                        </h3>
                        <div class="space-y-2 max-h-60 overflow-y-auto">
                            @foreach($importResults['errors'] as $error)
                                <p class="text-sm text-red-800 bg-white p-2 rounded">✗ {{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex justify-center gap-4">
                    <button wire:click="resetImport" type="button" class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow-lg">
                        استيراد ملف جديد
                    </button>
                    <a wire:navigate href="{{ url('/employee/products') }}" class="inline-block px-8 py-3 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition shadow-lg">
                        عرض المنتجات
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Success Sound Notification Script -->
    <script>
        document.addEventListener('livewire:init', () => {
            // Create AudioContext for sound generation
            const playSuccessSound = () => {
                try {
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    
                    // Success sound: Two ascending notes
                    const playNote = (frequency, startTime, duration) => {
                        const oscillator = audioContext.createOscillator();
                        const gainNode = audioContext.createGain();
                        
                        oscillator.connect(gainNode);
                        gainNode.connect(audioContext.destination);
                        
                        oscillator.frequency.value = frequency;
                        oscillator.type = 'sine';
                        
                        gainNode.gain.setValueAtTime(0.3, startTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, startTime + duration);
                        
                        oscillator.start(startTime);
                        oscillator.stop(startTime + duration);
                    };
                    
                    const now = audioContext.currentTime;
                    playNote(523.25, now, 0.15); // C5
                    playNote(659.25, now + 0.15, 0.3); // E5
                } catch (error) {
                    console.log('Audio playback not supported:', error);
                }
            };
            
            // Listen for import completion event
            Livewire.on('import-completed', (event) => {
                const data = event[0] || event;
                
                // Play success sound
                playSuccessSound();
                
                // Show browser notification if permitted
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('اكتمل الاستيراد!', {
                        body: `تم استيراد ${data.success} منتج بنجاح${data.errors > 0 ? ` مع ${data.errors} خطأ` : ''}`,
                        tag: 'import-notification'
                    });
                }
                
                // Request notification permission on first interaction
                if ('Notification' in window && Notification.permission === 'default') {
                    Notification.requestPermission();
                }
            });
        });
    </script>
</div>