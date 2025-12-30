<div>
    <div>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-6 sm:py-8 lg:py-12 px-3 sm:px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            {{-- Header Section --}}
            <div class="mb-8 lg:mb-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl shadow-lg mb-4 sm:mb-6 transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 mb-2 sm:mb-3 tracking-tight">{{ translate_inc('import_data') }}</h1>
                <p class="text-base sm:text-lg lg:text-xl text-gray-600 font-medium px-4">{{ translate_inc('import_products_description') }}</p>
                
                {{-- Language & Warehouse Selectors --}}
                <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-4 px-4">
                    {{-- Language Selector --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 bg-white rounded-xl shadow-lg px-4 sm:px-6 py-4 border border-gray-200 hover:shadow-xl transition-shadow duration-300 w-full sm:w-auto">
                        <label for="lang" class="text-sm font-bold text-gray-700 flex items-center gap-2 justify-center sm:justify-start">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                            <span class="whitespace-nowrap">{{ translate_inc('choose_base_language') }}</span>
                        </label>
                        <select wire:model="lang" id="lang" class="w-full sm:w-auto px-4 py-2.5 bg-gradient-to-br from-gray-50 to-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 cursor-pointer hover:border-blue-400">
                            <option value="0">{{ translate_inc('select') }}</option>
                            <option value="ar">{{ translate_inc('arabic') }} (AR)</option>
                            <option value="en">{{ translate_inc('english') }} (EN)</option>
                        </select>
                    </div>

                    {{-- Warehouse Selector --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 bg-white rounded-xl shadow-lg px-4 sm:px-6 py-4 border border-gray-200 hover:shadow-xl transition-shadow duration-300 w-full sm:w-auto">
                        <label for="warehouse_id" class="text-sm font-bold text-gray-700 flex items-center gap-2 justify-center sm:justify-start">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="whitespace-nowrap">{{ translate_inc('warehouses') }}</span>
                        </label>
                        <select wire:model="warehouse_id" id="warehouse_id" class="w-full sm:w-auto px-4 py-2.5 bg-gradient-to-br from-gray-50 to-white border-2 border-gray-300 rounded-lg font-semibold text-gray-700 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 cursor-pointer hover:border-blue-400">
                            <option value="0">{{ translate_inc('select') }}</option>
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
                <div class="relative bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
                    </div>
                    <div class="relative flex items-center justify-between max-w-4xl mx-auto">
                        {{-- Step 1 --}}
                        <div class="flex flex-col items-center flex-1 relative z-10">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white rounded-full blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-300 {{ $step >= 1 ? 'animate-pulse' : '' }}"></div>
                                <div class="relative rounded-full h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 flex items-center justify-center border-3 sm:border-4 transition-all duration-500 transform hover:scale-110 {{ $step >= 1 ? 'border-white bg-white text-blue-600 shadow-2xl scale-110' : 'border-blue-300 bg-blue-500/20 text-white' }}">
                                    @if($step > 1)
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <span class="text-xl sm:text-2xl font-black">1</span>
                                    @endif
                                </div>
                            </div>
                            <span class="mt-2 sm:mt-4 text-xs sm:text-sm font-bold text-white drop-shadow-lg text-center">{{ translate_inc('upload_file') }}</span>
                        </div>

                        {{-- Connector Line 1 --}}
                        <div class="flex-1 h-1 sm:h-1.5 mx-2 sm:mx-4 lg:mx-6 rounded-full transition-all duration-500 relative overflow-hidden {{ $step >= 2 ? 'bg-white shadow-lg' : 'bg-blue-400/50' }}">
                            @if($step >= 2)
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent animate-shimmer"></div>
                            @endif
                        </div>

                        {{-- Step 2 --}}
                        <div class="flex flex-col items-center flex-1 relative z-10">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white rounded-full blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-300 {{ $step >= 2 ? 'animate-pulse' : '' }}"></div>
                                <div class="relative rounded-full h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 flex items-center justify-center border-3 sm:border-4 transition-all duration-500 transform hover:scale-110 {{ $step >= 2 ? 'border-white bg-white text-blue-600 shadow-2xl scale-110' : 'border-blue-300 bg-blue-500/20 text-white' }}">
                                    @if($step > 2)
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <span class="text-xl sm:text-2xl font-black">2</span>
                                    @endif
                                </div>
                            </div>
                            <span class="mt-2 sm:mt-4 text-xs sm:text-sm font-bold text-white drop-shadow-lg text-center">{{ translate_inc('map_columns') }}</span>
                        </div>

                        {{-- Connector Line 2 --}}
                        <div class="flex-1 h-1 sm:h-1.5 mx-2 sm:mx-4 lg:mx-6 rounded-full transition-all duration-500 relative overflow-hidden {{ $step >= 3 ? 'bg-white shadow-lg' : 'bg-blue-400/50' }}">
                            @if($step >= 3)
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent animate-shimmer"></div>
                            @endif
                        </div>

                        {{-- Step 3 --}}
                        <div class="flex flex-col items-center flex-1 relative z-10">
                            <div class="relative group">
                                <div class="absolute inset-0 bg-white rounded-full blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-300 {{ $step >= 3 ? 'animate-pulse' : '' }}"></div>
                                <div class="relative rounded-full h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 flex items-center justify-center border-3 sm:border-4 transition-all duration-500 transform hover:scale-110 {{ $step >= 3 ? 'border-white bg-white text-blue-600 shadow-2xl scale-110' : 'border-blue-300 bg-blue-500/20 text-white' }}">
                                    <span class="text-xl sm:text-2xl font-black">3</span>
                                </div>
                            </div>
                            <span class="mt-2 sm:mt-4 text-xs sm:text-sm font-bold text-white drop-shadow-lg text-center">{{ translate_inc('preview_import') }}</span>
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
                                <h3 class="font-black text-green-900 mb-1 text-base sm:text-lg">{{ translate_inc('success') }}!</h3>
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
                                <h3 class="font-black text-red-900 mb-1 text-base sm:text-lg">{{ translate_inc('error') }}!</h3>
                                <p class="text-sm sm:text-base text-red-800 font-medium break-words">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Step 1: Upload File --}}
                    @if ($step === 1)
                        <div class="max-w-3xl mx-auto">
                            <div class="relative border-3 sm:border-4 border-dashed border-gray-300 rounded-2xl sm:rounded-3xl p-8 sm:p-12 lg:p-16 text-center hover:border-blue-500 transition-all duration-300 bg-gradient-to-br from-gray-50 via-white to-blue-50 group cursor-pointer">
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-indigo-500/5 rounded-2xl sm:rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <div class="relative">
                                    <div class="mx-auto h-20 w-20 sm:h-28 sm:w-28 lg:h-32 lg:w-32 text-gray-400 group-hover:text-blue-600 transition-all duration-300 transform group-hover:scale-110">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 48 48" class="w-full h-full drop-shadow-lg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"/>
                                        </svg>
                                    </div>
                                    
                                    <div class="mt-6 sm:mt-8">
                                        <label for="file-upload" class="cursor-pointer">
                                            <span class="mt-2 block text-xl sm:text-2xl lg:text-3xl font-black text-gray-900 group-hover:text-blue-600 transition-colors duration-300">
                                                {{ translate_inc('choose_excel_csv_file') }}
                                            </span>
                                            <input id="file-upload" wire:model="file" type="file" class="sr-only" accept=".csv,.xlsx,.xls">
                                        </label>
                                        <p class="mt-3 sm:mt-4 text-sm sm:text-base text-gray-600 font-medium px-4">
                                            <span class="font-bold text-gray-800">CSV, XLS, XLSX</span> - {{ translate_inc('max_size_10mb') }}
                                        </p>
                                    </div>

                                    @error('file')
                                        <div class="mt-4 sm:mt-6 text-sm text-red-700 bg-red-100 rounded-xl p-3 sm:p-4 border-2 border-red-300 font-semibold">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div wire:loading wire:target="file" class="mt-6 sm:mt-8">
                                        <div class="flex justify-center items-center gap-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-blue-300 shadow-lg">
                                            <svg class="animate-spin h-6 w-6 sm:h-8 sm:w-8 text-blue-600 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="text-base sm:text-lg font-black text-blue-800">{{ translate_inc('processing_file') }}...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Feature Cards --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mt-8 sm:mt-12">
                                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 sm:p-4 inline-block mb-3 sm:mb-4">
                                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs sm:text-sm font-black text-white">{{ translate_inc('multiple_formats') }}</p>
                                </div>
                                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 sm:p-4 inline-block mb-3 sm:mb-4">
                                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs sm:text-sm font-black text-white">{{ translate_inc('fast_secure') }}</p>
                                </div>
                                <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl sm:rounded-2xl p-5 sm:p-6 text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 sm:p-4 inline-block mb-3 sm:mb-4">
                                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs sm:text-sm font-black text-white">{{ translate_inc('preview_before_import') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Step 2: Map Columns --}}
                    @if ($step === 2)
                        <div>
                            <div class="text-center mb-8 sm:mb-10">
                                <div class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl sm:rounded-2xl mb-3 sm:mb-4 shadow-lg">
                                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl sm:text-3xl font-black text-gray-900 mb-2 sm:mb-3">{{ translate_inc('map_columns') }}</h3>
                                <p class="text-base sm:text-lg text-gray-600 font-medium px-4">{{ translate_inc('match_file_columns_description') }}</p>
                            </div>

                            <div class="max-w-4xl mx-auto space-y-4 sm:space-y-5 mb-8 sm:mb-10">
                                @foreach ($targetColumns as $key => $label)
                                    <div class="bg-gradient-to-r from-white to-blue-50/30 rounded-xl sm:rounded-2xl p-4 sm:p-6 border-2 border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-5">
                                            <div class="flex-shrink-0 hidden sm:block">
                                                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg transform hover:rotate-12 transition-transform duration-300">
                                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            <label class="flex-shrink-0 w-full sm:w-40 font-black text-gray-900 text-base sm:text-lg">{{ $label }}</label>
                                            <div class="flex-shrink-0 hidden sm:block">
                                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                                </svg>
                                            </div>
                                            <select wire:model="columnMapping.{{ $key }}" class="flex-1 w-full border-2 border-gray-300 rounded-lg sm:rounded-xl px-4 py-3 sm:px-5 sm:py-4 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200 bg-white font-bold text-gray-700 cursor-pointer hover:border-blue-400 shadow-sm text-sm sm:text-base">
                                                <option value="">-- {{ translate_inc('select_column') }} --</option>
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
                                <div class="mt-8 sm:mt-10">
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-t-xl sm:rounded-t-2xl p-4 sm:p-5 border-2 border-blue-600">
                                        <h4 class="text-lg sm:text-xl font-black text-white flex items-center justify-center sm:justify-start gap-2 sm:gap-3">
                                            <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span class="text-center sm:text-left">{{ translate_inc('data_preview') }} ({{ translate_inc('first_5_rows') }})</span>
                                        </h4>
                                    </div>
                                    <div class="overflow-x-auto rounded-b-xl sm:rounded-b-2xl border-2 border-blue-600 border-t-0 shadow-xl">
                                        <table class="min-w-full divide-y divide-gray-300">
                                            <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                                <tr>
                                                    @foreach ($headers as $header)
                                                        <th class="px-4 py-3 sm:px-6 sm:py-4 text-right text-xs font-black text-gray-800 uppercase tracking-wider whitespace-nowrap">
                                                            {{ $header }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach (array_slice($rows, 0, 5) as $index => $row)
                                                    <tr class="hover:bg-blue-50 transition-colors duration-150 {{ $index % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                        @foreach ($row as $cell)
                                                            <td class="px-4 py-3 sm:px-6 sm:py-4 text-xs sm:text-sm text-gray-900 font-medium whitespace-nowrap">{{ $cell }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 mt-8 sm:mt-10 pt-6 sm:pt-8 border-t-2 border-gray-200">
                                <button wire:click="back" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 hover:shadow-lg transition-all duration-200 flex items-center justify-center transform hover:-translate-x-1">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    {{ translate_inc('back') }}
                                </button>
                                <button wire:click="preview" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-black hover:from-blue-700 hover:to-indigo-700 shadow-lg hover:shadow-2xl transition-all duration-200 flex items-center justify-center transform hover:translate-x-1">
                                    {{ translate_inc('next_preview') }}
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- Step 3: Preview & Import --}}
                    @if ($step === 3)
                        <div>
                            <div class="text-center mb-8 sm:mb-10">
                                <div class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl sm:rounded-2xl mb-3 sm:mb-4 shadow-lg">
                                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl sm:text-3xl font-black text-gray-900 mb-2 sm:mb-3">{{ translate_inc('preview_mapped_data') }}</h3>
                                <p class="text-base sm:text-lg text-gray-600 font-medium px-4">{{ translate_inc('review_import_description') }}</p>
                            </div>

                            <div class="rounded-xl sm:rounded-2xl border-2 border-gray-300 overflow-hidden shadow-2xl mb-6 sm:mb-8">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gradient-to-r from-green-500 to-emerald-600">
                                            <tr>
                                                @foreach ($targetColumns as $key => $label)
                                                    @if (isset($columnMapping[$key]))
                                                        <th class="px-4 py-4 sm:px-6 sm:py-5 text-right text-xs sm:text-sm font-black text-white uppercase tracking-wider whitespace-nowrap">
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
                                                            <td class="px-4 py-4 sm:px-6 sm:py-5 text-xs sm:text-sm text-gray-900 font-bold whitespace-nowrap">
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

                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-400 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-8 sm:mb-10 shadow-lg">
                                <div class="flex items-start gap-3 sm:gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-amber-500 flex items-center justify-center">
                                            <svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-black text-amber-900 mb-2 text-base sm:text-lg">{{ translate_inc('important_note') }}</p>
                                        <p class="text-sm sm:text-base text-amber-800 font-medium leading-relaxed">
                                            {{ translate_inc('preview_note_first') }} <span class="font-black">5 {{ translate_inc('rows') }}</span> {{ translate_inc('preview_note_second') }} <span class="font-black">{{ translate_inc('all_data') }} ({{ count($rows) }} {{ translate_inc('row') }})</span> {{ translate_inc('preview_note_third') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 pt-6 sm:pt-8 border-t-2 border-gray-200">
                                <button wire:click="back" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 hover:shadow-lg transition-all duration-200 flex items-center justify-center transform hover:-translate-x-1">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    {{ translate_inc('back') }}
                                </button>
                                <button wire:click="import" class="w-full sm:w-auto px-8 sm:px-10 py-3 sm:py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-black hover:from-green-700 hover:to-emerald-700 shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center justify-center text-base sm:text-lg transform hover:scale-105">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    {{ translate_inc('import_data_button') }}
                                </button>
                            </div>

                            <div wire:loading wire:target="import" class="mt-6 sm:mt-8">
                                <div class="flex justify-center items-center gap-3 sm:gap-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl sm:rounded-2xl p-6 sm:p-8 border-2 border-blue-300 shadow-xl">
                                    <svg class="animate-spin h-8 w-8 sm:h-10 sm:w-10 text-blue-600 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-lg sm:text-xl font-black text-blue-800">{{ translate_inc('importing_data') }}...</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Footer Info --}}
            <div class="mt-6 sm:mt-8 text-center px-4">
                <p class="text-xs sm:text-sm text-gray-500 font-medium">
                    {{ translate_inc('footer_info') }}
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

    /* Smooth scrolling for mobile */
    @media (max-width: 640px) {
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
    }

    /* Better touch targets for mobile */
    @media (max-width: 640px) {
        button, select, label[for] {
            min-height: 44px;
        }
    }
    </style>
</div>
</div>