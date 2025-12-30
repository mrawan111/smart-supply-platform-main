<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        {{-- Header --}}
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">استيراد البيانات</h1>
            <p class="text-gray-600">استيراد المنتجات من ملفات Excel أو CSV</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            {{-- Progress Steps --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                <div class="flex items-center justify-between max-w-3xl mx-auto">
                    {{-- Step 1 --}}
                    <div class="flex flex-col items-center flex-1">
                        <div class="relative">
                            <div class="rounded-full h-14 w-14 flex items-center justify-center border-4 transition-all duration-300 {{ $step >= 1 ? 'border-white bg-white text-blue-600 shadow-lg' : 'border-blue-300 bg-transparent text-white' }}">
                                @if($step > 1)
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <span class="text-xl font-bold">1</span>
                                @endif
                            </div>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-white">رفع الملف</span>
                    </div>

                    {{-- Connector Line 1 --}}
                    <div class="flex-1 h-1 mx-4 rounded-full transition-all duration-300 {{ $step >= 2 ? 'bg-white' : 'bg-blue-400' }}"></div>

                    {{-- Step 2 --}}
                    <div class="flex flex-col items-center flex-1">
                        <div class="relative">
                            <div class="rounded-full h-14 w-14 flex items-center justify-center border-4 transition-all duration-300 {{ $step >= 2 ? 'border-white bg-white text-blue-600 shadow-lg' : 'border-blue-300 bg-transparent text-white' }}">
                                @if($step > 2)
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <span class="text-xl font-bold">2</span>
                                @endif
                            </div>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-white">ربط الأعمدة</span>
                    </div>

                    {{-- Connector Line 2 --}}
                    <div class="flex-1 h-1 mx-4 rounded-full transition-all duration-300 {{ $step >= 3 ? 'bg-white' : 'bg-blue-400' }}"></div>

                    {{-- Step 3 --}}
                    <div class="flex flex-col items-center flex-1">
                        <div class="relative">
                            <div class="rounded-full h-14 w-14 flex items-center justify-center border-4 transition-all duration-300 {{ $step >= 3 ? 'border-white bg-white text-blue-600 shadow-lg' : 'border-blue-300 bg-transparent text-white' }}">
                                <span class="text-xl font-bold">3</span>
                            </div>
                        </div>
                        <span class="mt-3 text-sm font-semibold text-white">المعاينة والاستيراد</span>
                    </div>
                </div>
            </div>

            <div class="p-8">
                {{-- Flash Messages --}}
                @if (session()->has('success'))
                    <div class="mb-6 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 p-5 flex items-start animate-fade-in">
                        <svg class="w-6 h-6 text-green-600 mt-0.5 ml-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h3 class="font-bold text-green-900 mb-1">نجح!</h3>
                            <p class="text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-6 rounded-xl bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 p-5 flex items-start animate-fade-in">
                        <svg class="w-6 h-6 text-red-600 mt-0.5 ml-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h3 class="font-bold text-red-900 mb-1">خطأ!</h3>
                            <p class="text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Step 1: Upload File --}}
                @if ($step === 1)
                    <div class="max-w-2xl mx-auto">
                        <div class="relative border-3 border-dashed border-gray-300 rounded-2xl p-12 text-center hover:border-blue-400 transition-all duration-300 bg-gradient-to-br from-gray-50 to-white group">
                            <div class="absolute inset-0 bg-blue-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <div class="relative">
                                <div class="mx-auto h-24 w-24 text-gray-400 group-hover:text-blue-500 transition-colors duration-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 48 48" class="w-full h-full">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"/>
                                    </svg>
                                </div>
                                
                                <div class="mt-6">
                                    <label for="file-upload" class="cursor-pointer">
                                        <span class="mt-2 block text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300">
                                            اختر ملف Excel أو CSV
                                        </span>
                                        <input id="file-upload" wire:model="file" type="file" class="sr-only" accept=".csv,.xlsx,.xls">
                                    </label>
                                    <p class="mt-3 text-sm text-gray-500">
                                        <span class="font-semibold">CSV, XLS, XLSX</span> - الحد الأقصى 10 ميجابايت
                                    </p>
                                </div>

                                @error('file')
                                    <div class="mt-4 text-sm text-red-600 bg-red-50 rounded-lg p-3 border border-red-200">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div wire:loading wire:target="file" class="mt-6">
                                    <div class="flex justify-center items-center bg-blue-50 rounded-lg p-4 border border-blue-200">
                                        <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="mr-3 text-base font-medium text-blue-800">جاري معالجة الملف...</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Info Cards --}}
                        <div class="grid grid-cols-3 gap-4 mt-8">
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 text-center border border-blue-100">
                                <svg class="w-8 h-8 mx-auto text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-xs font-semibold text-blue-900">ملفات متعددة</p>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4 text-center border border-green-100">
                                <svg class="w-8 h-8 mx-auto text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <p class="text-xs font-semibold text-green-900">سريع وآمن</p>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-4 text-center border border-purple-100">
                                <svg class="w-8 h-8 mx-auto text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <p class="text-xs font-semibold text-purple-900">معاينة قبل الاستيراد</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Step 2: Map Columns --}}
                @if ($step === 2)
                    <div>
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">ربط الأعمدة</h3>
                            <p class="text-gray-600">طابق أعمدة ملفك مع حقول قاعدة البيانات</p>
                        </div>

                        <div class="max-w-3xl mx-auto space-y-4 mb-8">
                            @foreach ($targetColumns as $key => $label)
                                <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-all duration-300">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <div class="flex-shrink-0">
                                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <label class="flex-shrink-0 w-32 font-bold text-gray-900">{{ $label }}</label>
                                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                        <select wire:model="columnMapping.{{ $key }}" class="flex-1 border-2 border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white font-medium">
                                            <option value="">-- اختر العمود --</option>
                                            @foreach ($headers as $index => $header)
                                                <option value="{{ $index }}">{{ $header }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Preview Table --}}
                        @if (count($rows) > 0)
                            <div class="mt-8">
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-xl p-4 border-2 border-blue-200 border-b-0">
                                    <h4 class="text-lg font-bold text-blue-900 flex items-center">
                                        <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        معاينة البيانات (أول 5 صفوف)
                                    </h4>
                                </div>
                                <div class="overflow-x-auto rounded-b-xl border-2 border-blue-200 border-t-0">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                            <tr>
                                                @foreach ($headers as $header)
                                                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                                                        {{ $header }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach (array_slice($rows, 0, 5) as $row)
                                                <tr class="hover:bg-blue-50 transition-colors duration-150">
                                                    @foreach ($row as $cell)
                                                        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $cell }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-between items-center mt-8 pt-6 border-t-2 border-gray-200">
                            <button wire:click="back" class="px-8 py-3 border-2 border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 flex items-center">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                رجوع
                            </button>
                            <button wire:click="preview" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-indigo-700 shadow-lg hover:shadow-xl transition-all duration-200 flex items-center">
                                التالي: المعاينة
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Step 3: Preview & Import --}}
                @if ($step === 3)
                    <div>
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">معاينة البيانات المربوطة</h3>
                            <p class="text-gray-600">راجع كيف سيتم استيراد بياناتك</p>
                        </div>

                        <div class="rounded-xl border-2 border-gray-200 overflow-hidden shadow-lg mb-6">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gradient-to-r from-green-600 to-emerald-600">
                                        <tr>
                                            @foreach ($targetColumns as $key => $label)
                                                @if (isset($columnMapping[$key]))
                                                    <th class="px-6 py-4 text-right text-sm font-bold text-white uppercase tracking-wider">
                                                        {{ $label }}
                                                    </th>
                                                @endif
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach (array_slice($rows, 0, 5) as $index => $row)
                                            <tr class="hover:bg-green-50 transition-colors duration-150 {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                @foreach ($targetColumns as $key => $label)
                                                    @if (isset($columnMapping[$key]))
                                                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">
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

                        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-300 rounded-xl p-6 mb-8">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-amber-600 mt-0.5 ml-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <p class="font-bold text-amber-900 mb-1">ملاحظة هامة</p>
                                    <p class="text-sm text-amber-800">
                                        هذه معاينة لأول <span class="font-bold">5 صفوف</span> فقط. سيتم استيراد <span class="font-bold">جميع البيانات ({{ count($rows) }} صف)</span> عند النقر على زر الاستيراد.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-6 border-t-2 border-gray-200">
                            <button wire:click="back" class="px-8 py-3 border-2 border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 flex items-center">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                رجوع
                            </button>
                            <button wire:click="import" class="px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-bold hover:from-green-700 hover:to-emerald-700 shadow-lg hover:shadow-xl transition-all duration-200 flex items-center text-lg">
                                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                استيراد البيانات
                            </button>
                        </div>

                        <div wire:loading wire:target="import" class="mt-6">
                            <div class="flex justify-center items-center bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border-2 border-blue-200">
                                <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="mr-4 text-lg font-bold text-blue-800">جاري استيراد البيانات...</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>