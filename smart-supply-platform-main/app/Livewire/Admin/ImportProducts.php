<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Stock;

class ImportProducts extends Component
{
    use WithFileUploads;

    // متغيرات الملف والبيانات
    public $file;
    public $warehouse_id = 0;
    public $lang = 'ar';
    public $headers = [];
    public $rows = [];
    public $columnMapping = [];
    public $step = 1;

    // تعريف الأعمدة المستهدفة للمنتجات
    public $targetColumns = [
        'name' => 'الاسم',
        'description' => 'الوصف',
        'scientific_name' => 'الاسم العلمي',
        'pharmacology' => 'الفارماكولوجي',
        'manufacturing_companies' => 'الشركات المنتجة',
        'price' => 'السعر',
        'discount' => 'الخصم',
        'quantity' => 'الكمية',
        'sku' => 'رمز المنتج',
        'unique_number' => 'الرقم الفريد',
        'unit' => 'الوحدة',
        // 'category_id' => 'معرف الفئة',
        // 'brand_id' => 'معرف العلامة التجارية',
        // 'branch_id' => 'معرف الفرع',
        // 'min_threshold' => 'الحد الأدنى للمخزون',
    ];

    // عند تحديث الملف
    public function updatedFile()
    {
        // التحقق من صحة الملف
        $this->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:10240',
        ]);

        $this->processFile();
    }

    // التحقق من المستودع قبل المتابعة
    public function updatedWarehouseId()
    {
        // if ($this->warehouse_id == 0) {
        //     session()->flash('error', 'يرجى اختيار المستودع');
        // }
    }

    // معالجة الملف المرفوع
    public function processFile()
    {
        try {
            $path = $this->file->getRealPath();
            $extension = $this->file->getClientOriginalExtension();

            // معالجة حسب نوع الملف
            if ($extension === 'csv') {
                $this->parseCSV($path);
            } else {
                $this->parseExcel($path);
            }

            // الانتقال للخطوة التالية
            $this->step = 2;
        } catch (\Exception $e) {
            session()->flash('error', 'خطأ في معالجة الملف: ' . $e->getMessage());
        }
    }

    // قراءة ملف CSV
    private function parseCSV($path)
    {
        $file = fopen($path, 'r');
        
        // الحصول على رؤوس الأعمدة
        $this->headers = fgetcsv($file);
        
        // الحصول على جميع الصفوف
        $this->rows = [];
        while (($row = fgetcsv($file)) !== false) {
            $this->rows[] = $row;
        }
        
        fclose($file);
        
        // الربط التلقائي للأعمدة
        $this->autoMatchColumns();
    }

    // قراءة ملف Excel
    private function parseExcel($path)
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        $worksheet = $spreadsheet->getActiveSheet();
        
        // الحصول على رؤوس الأعمدة
        $this->headers = [];
        foreach ($worksheet->getRowIterator(1, 1) as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            foreach ($cellIterator as $cell) {
                $this->headers[] = $cell->getValue();
            }
        }
        
        // الحصول على جميع الصفوف
        $this->rows = [];
        foreach ($worksheet->getRowIterator(2) as $row) {
            $rowData = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            
            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }
            
            $this->rows[] = $rowData;
        }
        
        // الربط التلقائي للأعمدة
        $this->autoMatchColumns();
    }

    // الربط التلقائي للأعمدة بناءً على التشابه في الأسماء
    private function autoMatchColumns()
    {
        foreach ($this->headers as $index => $header) {
            $headerLower = strtolower(trim($header));
            
            foreach (array_keys($this->targetColumns) as $targetColumn) {
                $targetLower = strtolower($targetColumn);
                
                // محاولة المطابقة بالإنجليزية والعربية
                if (str_contains($headerLower, $targetLower) || 
                    str_contains($targetLower, $headerLower) ||
                    $this->matchArabicColumn($headerLower, $targetColumn)) {
                    $this->columnMapping[$targetColumn] = $index;
                    break;
                }
            }
        }
    }

    // مطابقة الأعمدة العربية
    private function matchArabicColumn($header, $targetColumn)
    {
        $arabicMappings = [
            'scientific_name' => ['اسم علمي', 'الاسم العلمي', 'علمي'],
            'pharmacology' => ['فارماكولوجي', 'الفارماكولوجي', 'صيدلة'],
            'manufacturing_companies' => ['شركات منتجة', 'الشركات المنتجة', 'منتج', 'صانع'],
        ];

        if (isset($arabicMappings[$targetColumn])) {
            foreach ($arabicMappings[$targetColumn] as $arabicTerm) {
                if (str_contains($header, $arabicTerm)) {
                    return true;
                }
            }
        }

        return false;
    }

    // عرض المعاينة
    public function preview()
    {
        // التحقق من اختيار اللغة
        if ($this->lang == 0) {
            session()->flash('error', 'يرجى اختيار اللغة الأساسية');
            return;
        }

        // التحقق من وجود عمود الاسم على الأقل
        if (!isset($this->columnMapping['name'])) {
            session()->flash('error', 'يجب ربط عمود الاسم على الأقل');
            return;
        }

        $this->step = 3;
    }

    // الرجوع للخطوة السابقة
    public function back()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    // استيراد البيانات
    public function import()
    {
        try {
            DB::beginTransaction();

            $organizationId = auth()->user()->organizations()->first()->id;
            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($this->rows as $index => $row) {
                try {
                    $mappedData = $this->mapRowData($row);
                    
                    // تخطي الصفوف الفارغة
                    if (empty($mappedData['name'])) {
                        continue;
                    }

                    // تحضير بيانات المنتج
                    $productData = $this->prepareProductData($mappedData, $organizationId);

                    // إنشاء المنتج
                    $product = Product::create($productData);

                    $successCount++;

                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "الصف " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            // رسالة النجاح
            $message = "تم استيراد {$successCount} منتج بنجاح!";
            if ($errorCount > 0) {
                $message .= " فشل استيراد {$errorCount} منتج.";
                if (count($errors) <= 5) {
                    $message .= " الأخطاء: " . implode(', ', $errors);
                }
            }

            session()->flash('success', $message);
            $this->resetImport();
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'خطأ في استيراد البيانات: ' . $e->getMessage());
        }
    }

    // تحضير بيانات المنتج للإدراج
    private function prepareProductData($mappedData, $organizationId)
    {
        // تحديد اللغة الأساسية والثانوية
        $primaryLang = $this->lang; // ar or en
        $secondaryLang = $primaryLang === 'ar' ? 'en' : 'ar';

        // إعداد الاسم بلغتين
        $name = [
            $primaryLang => $mappedData['name'] ?? '',
            $secondaryLang => $mappedData['name'] ?? '', // يمكن ترجمته لاحقاً أو استخدام نفس الاسم
        ];

        // إعداد الوصف بلغتين
        $description = [
            $primaryLang => $mappedData['description'] ?? '',
            $secondaryLang => $mappedData['description'] ?? '',
        ];

        // بيانات المنتج الأساسية
        $data = [
            'organization_id' => $organizationId,
            'name' => $name,
            'description' => $description,
            'scientific_name' => $mappedData['scientific_name'] ?? null,
            'pharmacology' => $mappedData['pharmacology'] ?? null,
            'manufacturing_companies' => $mappedData['manufacturing_companies'] ?? null,
            'price' => $mappedData['price'] ?? 0,
            'sku' => $mappedData['sku'] ?? $this->generateSKU(),
            'unit' => $mappedData['unit'] ?? 'piece',
            'status' => 'active',
            'category_id' => $mappedData['category_id'] ?? null,
            'brand_id' => $mappedData['brand_id'] ?? null,
            'branch_id' => $mappedData['branch_id'] ?? null,
            'attributes' => null,
        ];

        return $data;
    }

    // ربط بيانات الصف بالأعمدة المستهدفة
    private function mapRowData($row)
    {
        $mapped = [];
        
        foreach ($this->columnMapping as $targetColumn => $sourceIndex) {
            $value = $row[$sourceIndex] ?? null;
            
            // تنظيف القيم
            if ($value !== null) {
                $value = trim($value);
            }
            
            $mapped[$targetColumn] = $value;
        }
        
        return $mapped;
    }

    // توليد SKU تلقائياً
    private function generateSKU()
    {
        return 'PRD-' . strtoupper(uniqid());
    }

    // إعادة تعيين عملية الاستيراد
    public function resetImport()
    {
        $this->file = null;
        $this->headers = [];
        $this->rows = [];
        $this->columnMapping = [];
        $this->step = 1;
    }

    // عرض الصفحة
    public function render()
    {
        return view('livewire.admin.import-products')
        ->layout('components.layouts.admin');
    }
}