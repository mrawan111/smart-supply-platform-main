<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">إضافة طلب جديد</h1>
            <p class="text-gray-600 mt-2">رفع المنتجات من ملف Excel أو CSV</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center {{ $currentStep === 'upload' ? 'text-blue-600' : 'text-gray-400' }}">
                    <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold">1</div>
                    <span class="mr-2">رفع الملف</span>
                </div>
                <div class="flex-1 h-1 mx-4 {{ in_array($currentStep, ['mapping', 'review', 'complete']) ? 'bg-blue-600' : 'bg-gray-300' }}"></div>
                
                <div class="flex items-center {{ $currentStep === 'mapping' ? 'text-blue-600' : 'text-gray-400' }}">
                    <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold">2</div>
                    <span class="mr-2">ربط الأعمدة</span>
                </div>
                <div class="flex-1 h-1 mx-4 {{ in_array($currentStep, ['review', 'complete']) ? 'bg-blue-600' : 'bg-gray-300' }}"></div>
                
                <div class="flex items-center {{ $currentStep === 'review' ? 'text-blue-600' : 'text-gray-400' }}">
                    <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold">3</div>
                    <span class="mr-2">المراجعة</span>
                </div>
                <div class="flex-1 h-1 mx-4 {{ $currentStep === 'complete' ? 'bg-blue-600' : 'bg-gray-300' }}"></div>
                
                <div class="flex items-center {{ $currentStep === 'complete' ? 'text-blue-600' : 'text-gray-400' }}">
                    <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold">✓</div>
                    <span class="mr-2">اكتمل</span>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- Step 1: Upload File -->
        @if($currentStep === 'upload')
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-semibold mb-6">اختر ملف للرفع</h2>

            <!-- File Type Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">نوع الملف</label>
                <div class="flex gap-4">
                    <button 
                        wire:click="$set('uploadType', 'excel')"
                        class="flex-1 p-4 border-2 rounded-lg transition {{ $uploadType === 'excel' ? 'border-blue-500 bg-blue-50' : 'border-gray-300 hover:border-gray-400' }}">
                        <svg class="w-12 h-12 mx-auto mb-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                        </svg>
                        <span class="font-semibold">Excel</span>
                        <p class="text-xs text-gray-500 mt-1">XLSX, XLS</p>
                    </button>
                    
                    <button 
                        wire:click="$set('uploadType', 'csv')"
                        class="flex-1 p-4 border-2 rounded-lg transition {{ $uploadType === 'csv' ? 'border-blue-500 bg-blue-50' : 'border-gray-300 hover:border-gray-400' }}">
                        <svg class="w-12 h-12 mx-auto mb-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L13 1.586A2 2 0 0011.586 1H9z"/>
                        </svg>
                        <span class="font-semibold">CSV</span>
                        <p class="text-xs text-gray-500 mt-1">CSV, TXT</p>
                    </button>
                </div>
            </div>

            <!-- File Upload Area -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">رفع الملف</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-12 text-center hover:border-blue-400 transition">
                    <input 
                        type="file" 
                        wire:model="file" 
                        accept="{{ $uploadType === 'excel' ? '.xlsx,.xls' : '.csv,.txt' }}"
                        id="fileUpload"
                        class="hidden">
                    
                    <label for="fileUpload" class="cursor-pointer">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <span class="text-lg text-gray-700 font-medium">انقر لاختيار الملف</span>
                        <p class="text-sm text-gray-500 mt-2">
                            الحد الأقصى: 10 ميجابايت
                        </p>
                    </label>
                </div>

                @if($file)
                    <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-medium text-green-800">{{ $file->getClientOriginalName() }}</p>
                                <p class="text-sm text-green-600">{{ number_format($file->getSize() / 1024, 2) }} KB</p>
                            </div>
                        </div>
                        <button wire:click="$set('file', null)" class="text-red-500 hover:text-red-700">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @error('file')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Process Button -->
            <button 
                wire:click="processFile"
                wire:loading.attr="disabled"
                @if(!$file) disabled @endif
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove wire:target="processFile">التالي: ربط الأعمدة</span>
                <span wire:loading wire:target="processFile">جاري المعالجة...</span>
            </button>
        </div>
        @endif

        <!-- Step 2: Column Mapping -->
        @if($currentStep === 'mapping')
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-semibold mb-6">ربط أعمدة البيانات</h2>
            <p class="text-gray-600 mb-6">حدد العمود المناسب لكل حقل</p>

            <!-- Column Mapping Form -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <!-- Product Name (Required) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="text-red-500">*</span> اسم المنتج
                    </label>
                    <select wire:model="columnMapping.name" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">-- اختر العمود --</option>
                        @foreach($availableColumns as $col)
                            <option value="{{ $col }}">{{ $col }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">السعر</label>
                    <select wire:model="columnMapping.price" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">-- اختر العمود --</option>
                        @foreach($availableColumns as $col)
                            <option value="{{ $col }}">{{ $col }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Discount -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">الخصم</label>
                    <select wire:model="columnMapping.discount" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">-- اختر العمود --</option>
                        @foreach($availableColumns as $col)
                            <option value="{{ $col }}">{{ $col }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">الكمية</label>
                    <select wire:model="columnMapping.quantity" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">-- اختر العمود --</option>
                        @foreach($availableColumns as $col)
                            <option value="{{ $col }}">{{ $col }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">رمز المنتج (SKU)</label>
                    <select wire:model="columnMapping.sku" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">-- اختر العمود --</option>
                        @foreach($availableColumns as $col)
                            <option value="{{ $col }}">{{ $col }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Data Preview -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4">معاينة البيانات (أول 5 صفوف)</h3>
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @foreach($availableColumns as $col)
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach(array_slice($uploadedData, 0, 5) as $row)
                                <tr>
                                    @foreach($availableColumns as $col)
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $row[$col] ?? '-' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button 
                    wire:click="$set('currentStep', 'upload')"
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    رجوع
                </button>
                <button 
                    wire:click="confirmMapping"
                    wire:loading.attr="disabled"
                    @if(empty($columnMapping['name'])) disabled @endif
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg disabled:opacity-50">
                    <span wire:loading.remove wire:target="confirmMapping">التالي: مطابقة المنتجات</span>
                    <span wire:loading wire:target="confirmMapping">جاري المطابقة...</span>
                </button>
            </div>
        </div>
        @endif

        <!-- Step 3: Review Matches -->
        @if($currentStep === 'review')
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-semibold mb-6">مراجعة المطابقات</h2>

            <!-- Statistics -->
            <div class="grid grid-cols-3 gap-4 mb-8">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-sm text-gray-600">منتجات مطابقة</p>
                    <p class="text-3xl font-bold text-green-700">{{ count($matchedProducts) }}</p>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-sm text-gray-600">منتجات جديدة</p>
                    <p class="text-3xl font-bold text-yellow-700">{{ count($unmatchedProducts) }}</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-gray-600">إجمالي</p>
                    <p class="text-3xl font-bold text-blue-700">{{ count($matchedProducts) + count($unmatchedProducts) }}</p>
                </div>
            </div>

            <!-- Settings -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <label class="flex items-center">
                    <input type="checkbox" wire:model="updateExistingPrices" class="mr-2">
                    <span class="text-sm font-medium">تحديث أسعار المنتجات المطابقة تلقائياً</span>
                </label>
            </div>

            <!-- Matched Products -->
            @if(count($matchedProducts) > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 text-green-700">✓ منتجات مطابقة</h3>
                <div class="space-y-4">
                    @foreach($matchedProducts as $match)
                        <div class="border border-green-200 rounded-lg p-4 bg-green-50">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="font-semibold text-gray-900">{{ $match['uploaded']['name'] }}</span>
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-200 text-green-800">
                                            مطابق {{ $match['confidence'] }}%
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-600">الملف:</span>
                                            <span class="font-medium">{{ number_format($match['uploaded']['price'] ?? 0, 2) }} ج.م</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600">الموجود:</span>
                                            <span class="font-medium">{{ number_format($match['existing']->price, 2) }} ج.م</span>
                                        </div>
                                    </div>
                                    @if($match['will_update'])
                                        <div class="mt-2 text-sm text-orange-600">
                                            ⚠ سيتم تحديث السعر
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Unmatched Products -->
            @if(count($unmatchedProducts) > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4 text-yellow-700">➕ منتجات جديدة (سيتم إضافتها)</h3>
                <div class="space-y-4">
                    @foreach($unmatchedProducts as $product)
                        <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                            <div class="font-semibold text-gray-900 mb-2">{{ $product['name'] }}</div>
                            <div class="grid grid-cols-3 gap-4 text-sm">
                                @if(isset($product['price']))
                                    <div>
                                        <span class="text-gray-600">السعر:</span>
                                        <span class="font-medium">{{ number_format($product['price'], 2) }} ج.م</span>
                                    </div>
                                @endif
                                @if(isset($product['discount']))
                                    <div>
                                        <span class="text-gray-600">الخصم:</span>
                                        <span class="font-medium">{{ $product['discount'] }}%</span>
                                    </div>
                                @endif
                                @if(isset($product['quantity']))
                                    <div>
                                        <span class="text-gray-600">الكمية:</span>
                                        <span class="font-medium">{{ $product['quantity'] }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="flex gap-4">
                <button 
                    wire:click="$set('currentStep', 'mapping')"
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    رجوع
                </button>
                <button 
                    wire:click="saveProducts"
                    wire:loading.attr="disabled"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg">
                    <span wire:loading.remove wire:target="saveProducts">
                        حفظ ({{ count($matchedProducts) + count($unmatchedProducts) }} منتج)
                    </span>
                    <span wire:loading wire:target="saveProducts">جاري الحفظ...</span>
                </button>
            </div>
        </div>
        @endif

        <!-- Step 4: Complete -->
        @if($currentStep === 'complete')
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <svg class="w-20 h-20 mx-auto text-green-500 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">تم الحفظ بنجاح!</h2>
            <p class="text-gray-600 mb-6">تمت معالجة جميع المنتجات وحفظها</p>
            <button 
                wire:click="reset"
                class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                إضافة طلب جديد
            </button>
        </div>
        @endif
    </div>
</div>