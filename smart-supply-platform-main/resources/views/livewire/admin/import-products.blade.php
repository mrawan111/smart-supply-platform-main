{{-- 
    ========================================
    صفحة استيراد المنتجات
    ========================================
    تسمح هذه الصفحة باستيراد المنتجات من ملفات Excel أو CSV
    الخطوات:
    1. رفع الملف
    2. ربط الأعمدة
    3. معاينة واستيراد البيانات
--}}

<div>
    {{-- الحاوية الرئيسية مع خلفية متدرجة --}}
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            
            {{-- ====================================== --}}
            {{-- العنوان والإعدادات الرئيسية --}}
            {{-- ====================================== --}}
            <div class="mb-12 text-center">
                {{-- أيقونة العنوان --}}
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl shadow-lg mb-6">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                
                {{-- العنوان الرئيسي --}}
                <h1 class="text-5xl font-black text-gray-900 mb-3">{{ translate_inc('import_data') }}</h1>
                <p class="text-xl text-gray-600 font-medium">{{ translate_inc('import_products_description') }}</p>
                
                {{-- قسم اختيار اللغة والمستودع --}}
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    {{-- اختيار اللغة الأساسية --}}
                    <div class="flex items-center gap-3 bg-white rounded-xl shadow-lg px-6 py-4 border border-gray-200">
                        <label for="lang" class="text-sm font-bold text-gray-700 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                            {{ translate_inc('choose_base_language') }}
                        </label>
                        <select wire:model="lang" id="lang" class="px-4 py-2.5 bg-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                            <option value="0">{{ translate_inc('select') }}</option>
                            <option value="ar">{{ translate_inc('arabic') }} (AR)</option>
                            <option value="en">{{ translate_inc('english') }} (EN)</option>
                        </select>
                    </div>

                    {{-- اختيار المستودع (اختياري) --}}
                    @if(isset($warehouses) && $warehouses->count() > 0)
                    <div class="flex items-center gap-3 bg-white rounded-xl shadow-lg px-6 py-4 border border-gray-200">
                        <label for="warehouse" class="text-sm font-bold text-gray-700 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            {{ translate_inc('choose_warehouse') }}
                        </label>
                        <select wire:model="warehouse_id" id="warehouse" class="px-4 py-2.5 bg-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                            <option value="0">{{ translate_inc('select') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ====================================== --}}
            {{-- البطاقة الرئيسية --}}
            {{-- ====================================== --}}
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                
                {{-- ====================================== --}}
                {{-- شريط الخطوات (Progress Bar) --}}
                {{-- ====================================== --}}
                <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 px-8 py-10">
                    <div class="flex items-center justify-between max-w-4xl mx-auto">
                        
                        {{-- الخطوة 1: رفع الملف --}}
                        <div class="flex flex-col items-center flex-1">
                            <div class="rounded-full h-16 w-16 flex items-center justify-center border-4 transition-all duration-500 {{ $step >= 1 ? 'border-white bg-white text-blue-600 shadow-2xl' : 'border-blue-300 bg-blue-500/20 text-white' }}">
                                @if($step > 1)
                                    {{-- علامة صح عند الانتهاء من الخطوة --}}
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <span class="text-2xl font-black">1</span>
                                @endif
                            </div>
                            <span class="mt-4 text-sm font-bold text-white">{{ translate_inc('upload_file') }}</span>
                        </div>

                        {{-- الموصل بين الخطوتين 1 و 2 --}}
                        <div class="flex-1 h-1.5 mx-6 rounded-full transition-all duration-500 {{ $step >= 2 ? 'bg-white' : 'bg-blue-400/50' }}"></div>

                        {{-- الخطوة 2: ربط الأعمدة --}}
                        <div class="flex flex-col items-center flex-1">
                            <div class="rounded-full h-16 w-16 flex items-center justify-center border-4 transition-all duration-500 {{ $step >= 2 ? 'border-white bg-white text-blue-600 shadow-2xl' : 'border-blue-300 bg-blue-500/20 text-white' }}">
                                @if($step > 2)
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <span class="text-2xl font-black">2</span>
                                @endif
                            </div>
                            <span class="mt-4 text-sm font-bold text-white">{{ translate_inc('map_columns') }}</span>
                        </div>

                        {{-- الموصل بين الخطوتين 2 و 3 --}}
                        <div class="flex-1 h-1.5 mx-6 rounded-full transition-all duration-500 {{ $step >= 3 ? 'bg-white' : 'bg-blue-400/50' }}"></div>

                        {{-- الخطوة 3: المعاينة والاستيراد --}}
                        <div class="flex flex-col items-center flex-1">
                            <div class="rounded-full h-16 w-16 flex items-center justify-center border-4 transition-all duration-500 {{ $step >= 3 ? 'border-white bg-white text-blue-600 shadow-2xl' : 'border-blue-300 bg-blue-500/20 text-white' }}">
                                <span class="text-2xl font-black">3</span>
                            </div>
                            <span class="mt-4 text-sm font-bold text-white">{{ translate_inc('preview_import') }}</span>
                        </div>
                    </div>
                </div>

                {{-- ====================================== --}}
                {{-- محتوى الخطوات --}}
                {{-- ====================================== --}}
                <div class="p-12">
                    
                    {{-- ====================================== --}}
                    {{-- رسائل النجاح والأخطاء --}}
                    {{-- ====================================== --}}
                    @if (session()->has('success'))
                        <div class="mb-8 rounded-2xl bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 p-6 flex items-start gap-4 shadow-lg animate-fade-in">
                            <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-green-900 mb-1 text-lg">{{ translate_inc('success') }}!</h3>
                                <p class="text-green-800 font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="mb-8 rounded-2xl bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 p-6 flex items-start gap-4 shadow-lg animate-fade-in">
                            <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-red-900 mb-1 text-lg">{{ translate_inc('error') }}!</h3>
                                <p class="text-red-800 font-medium">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- ====================================== --}}
                    {{-- الخطوة 1: رفع الملف --}}
                    {{-- ====================================== --}}
                    @if ($step === 1)
                        <div class="max-w-3xl mx-auto">
                            {{-- منطقة رفع الملف --}}
                            <div class="border-4 border-dashed border-gray-300 rounded-3xl p-16 text-center hover:border-blue-500 transition-all duration-300 bg-gradient-to-br from-gray-50 to-blue-50 group cursor-pointer">
                                {{-- أيقونة الرفع --}}
                                <div class="mx-auto h-32 w-32 text-gray-400 group-hover:text-blue-600 transition-all duration-300 mb-6">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 48 48" class="w-full h-full">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"/>
                                    </svg>
                                </div>
                                
                                {{-- نص الرفع وحقل الإدخال --}}
                                <label for="file-upload" class="cursor-pointer">
                                    <span class="block text-3xl font-black text-gray-900 group-hover:text-blue-600 mb-4 transition-colors">
                                        {{ translate_inc('choose_excel_csv_file') }}
                                    </span>
                                    <input id="file-upload" wire:model="file" type="file" class="sr-only" accept=".csv,.xlsx,.xls">
                                </label>
                                
                                <p class="text-gray-600 font-medium">
                                    <span class="font-bold text-gray-800">CSV, XLS, XLSX</span> - {{ translate_inc('max_size_10mb') }}
                                </p>

                                {{-- رسالة خطأ التحقق --}}
                                @error('file')
                                    <div class="mt-6 text-sm text-red-700 bg-red-100 rounded-xl p-4 border-2 border-red-300 font-semibold">
                                        {{ $message }}
                                    </div>
                                @enderror

                                {{-- مؤشر التحميل --}}
                                <div wire:loading wire:target="file" class="mt-8">
                                    <div class="flex justify-center items-center gap-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border-2 border-blue-300">
                                        <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-lg font-black text-blue-800">{{ translate_inc('processing_file') }}...</span>
                                    </div>
                                </div>
                            </div>

                            {{-- بطاقات المميزات --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
                                {{-- بطاقة: صيغ متعددة --}}
                                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="bg-white/20 rounded-xl p-4 inline-block mb-4">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-black text-white">{{ translate_inc('multiple_formats') }}</p>
                                </div>
                                
                                {{-- بطاقة: سريع وآمن --}}
                                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="bg-white/20 rounded-xl p-4 inline-block mb-4">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-black text-white">{{ translate_inc('fast_secure') }}</p>
                                </div>
                                
                                {{-- بطاقة: معاينة قبل الاستيراد --}}
                                <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="bg-white/20 rounded-xl p-4 inline-block mb-4">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-black text-white">{{ translate_inc('preview_before_import') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ====================================== --}}
                    {{-- الخطوة 2: ربط الأعمدة --}}
                    {{-- ====================================== --}}
                    @if ($step === 2)
                        <div>
                            {{-- عنوان الخطوة --}}
                            <div class="text-center mb-10">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl mb-4 shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-3xl font-black text-gray-900 mb-3">{{ translate_inc('map_columns') }}</h3>
                                <p class="text-lg text-gray-600 font-medium">{{ translate_inc('match_file_columns_description') }}</p>
                            </div>

                            {{-- قسم ربط الأعمدة --}}
                            <div class="max-w-4xl mx-auto space-y-5 mb-10">
                                @foreach ($targetColumns as $key => $label)
                                    <div class="bg-gradient-to-r from-white to-blue-50/30 rounded-2xl p-6 border-2 border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                                        <div class="flex items-center gap-5">
                                            {{-- أيقونة العمود --}}
                                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg flex-shrink-0">
                                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            
                                            {{-- اسم العمود المستهدف --}}
                                            <label class="w-40 font-black text-gray-900 text-lg flex-shrink-0">{{ $label }}</label>
                                            
                                            {{-- سهم الاتجاه --}}
                                            <svg class="w-6 h-6 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                            
                                            {{-- قائمة اختيار العمود من الملف --}}
                                            <select wire:model="columnMapping.{{ $key }}" 
                                                    class="flex-1 border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 bg-white font-bold text-gray-700 cursor-pointer hover:border-blue-400 transition-all">
                                                <option value="">-- {{ translate_inc('select_column') }} --</option>
                                                @foreach ($headers as $index => $header)
                                                    <option value="{{ $index }}">{{ $header }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- جدول المعاينة --}}
                            @if (count($rows) > 0)
                                <div class="mt-10">
                                    {{-- رأس الجدول --}}
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-t-2xl p-5 border-2 border-blue-600">
                                        <h4 class="text-xl font-black text-white flex items-center gap-3">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            {{ translate_inc('data_preview') }} ({{ translate_inc('first_5_rows') }})
                                        </h4>
                                    </div>
                                    
                                    {{-- محتوى الجدول --}}
                                    <div class="overflow-x-auto rounded-b-2xl border-2 border-blue-600 border-t-0 shadow-xl">
                                        <table class="min-w-full divide-y divide-gray-300">
                                            <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                                <tr>
                                                    @foreach ($headers as $header)
                                                        <th class="px-6 py-4 text-right text-xs font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">
                                                            {{ $header }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach (array_slice($rows, 0, 5) as $index => $row)
                                                    <tr class="hover:bg-blue-50 transition-colors {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                        @foreach ($row as $cell)
                                                            <td class="px-6 py-4 text-sm text-gray-900 font-medium whitespace-nowrap">
                                                                {{ $cell }}
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            {{-- أزرار التنقل --}}
                            <div class="flex justify-between items-center gap-4 mt-10 pt-8 border-t-2 border-gray-200">
                                {{-- زر الرجوع --}}
                                <button wire:click="back" 
                                        class="px-8 py-4 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 hover:shadow-lg transition-all flex items-center">
                                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    {{ translate_inc('back') }}
                                </button>
                                
                                {{-- زر التالي (المعاينة) --}}
                                <button wire:click="preview" 
                                        class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-black hover:from-blue-700 hover:to-indigo-700 shadow-lg hover:shadow-2xl transition-all flex items-center">
                                    {{ translate_inc('next_preview') }}
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- ====================================== --}}
                    {{-- الخطوة 3: المعاينة والاستيراد --}}
                    {{-- ====================================== --}}
                    @if ($step === 3)
                        <div>
                            {{-- عنوان الخطوة --}}
                            <div class="text-center mb-10">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl mb-4 shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-3xl font-black text-gray-900 mb-3">{{ translate_inc('preview_mapped_data') }}</h3>
                                <p class="text-lg text-gray-600 font-medium">{{ translate_inc('review_import_description') }}</p>
                            </div>

                            {{-- جدول البيانات المعاينة --}}
                            <div class="rounded-2xl border-2 border-gray-300 overflow-hidden shadow-2xl mb-8">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gradient-to-r from-green-500 to-emerald-600">
                                            <tr>
                                                @foreach ($targetColumns as $key => $label)
                                                    @if (isset($columnMapping[$key]))
                                                        <th class="px-6 py-5 text-right text-sm font-black text-white uppercase tracking-wider whitespace-nowrap">
                                                            {{ $label }}
                                                        </th>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach (array_slice($rows, 0, 5) as $index => $row)
                                                <tr class="hover:bg-green-50 transition-colors {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                    @foreach ($targetColumns as $key => $label)
                                                        @if (isset($columnMapping[$key]))
                                                            <td class="px-6 py-5 text-sm text-gray-900 font-bold whitespace-nowrap">
                                                                {{ $row[$columnMapping[$key]] ?? '' }}
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- ملاحظة مهمة --}}
                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-400 rounded-2xl p-6 mb-10 shadow-lg">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-full bg-amber-500 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-black text-amber-900 mb-2 text-lg">{{ translate_inc('important_note') }}</p>
                                        <p class="text-amber-800 font-medium leading-relaxed">
                                            {{ translate_inc('preview_note_first') }} <span class="font-black">5 {{ translate_inc('rows') }}</span> {{ translate_inc('preview_note_second') }} <span class="font-black">{{ translate_inc('all_data') }} ({{ count($rows) }} {{ translate_inc('row') }})</span> {{ translate_inc('preview_note_third') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- أزرار التنقل والاستيراد --}}
                            <div class="flex justify-between items-center gap-4 pt-8 border-t-2 border-gray-200">
                                {{-- زر الرجوع --}}
                                <button wire:click="back" 
                                        class="px-8 py-4 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 hover:shadow-lg transition-all flex items-center">
                                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    {{ translate_inc('back') }}
                                </button>
                                
                                {{-- زر الاستيراد --}}
                                <button wire:click="import" 
                                        class="px-10 py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-black hover:from-green-700 hover:to-emerald-700 shadow-xl hover:shadow-2xl transition-all flex items-center text-lg transform hover:scale-105">
                                    <svg class="w-7 h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    {{ translate_inc('import_data_button') }}
                                </button>
                            </div>

                            {{-- مؤشر التحميل أثناء الاستيراد --}}
                            <div wire:loading wire:target="import" class="mt-8">
                                <div class="flex justify-center items-center gap-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 border-2 border-blue-300 shadow-xl">
                                    <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xl font-black text-blue-800">{{ translate_inc('importing_data') }}...</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ====================================== --}}
            {{-- تذييل الصفحة --}}
            {{-- ====================================== --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500 font-medium">
                    {{ translate_inc('footer_info') }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ====================================== --}}
{{-- Animations CSS (يمكن إضافتها في ملف CSS منفصل) --}}
{{-- ====================================== --}}
<style>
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
        animation: fade-in 0.3s ease-out;
    }
</style