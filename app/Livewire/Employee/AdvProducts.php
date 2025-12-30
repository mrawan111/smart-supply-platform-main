<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class AdvProducts extends Component
{
    // استخدام خاصية رفع الملفات
    use WithFileUploads;

    // متغيرات الملف والبيانات
    public $file;
    public $headers = [];
    public $rows = [];
    public $columnMapping = [];
    public $step = 1; // الخطوة 1: رفع، الخطوة 2: ربط الأعمدة، الخطوة 3: معاينة
    // public  $title = "استيراد البيانات" ;
    // تعريف الأعمدة المستهدفة للمنتجات
    public $targetColumns = [
        'name' => 'الاسم',
        'price' => 'السعر',
        'discount' => 'الخصم',
        'quantity' => 'الكمية',
        'sku' => 'رمز المنتج',
        'unique_number' => 'الرقم الفريد'
    ];

    // عند تحديث الملف
    public function updatedFile()
    {
        // التحقق من صحة الملف
        $this->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:10240', // الحد الأقصى 10 ميجابايت
        ]);

        $this->processFile();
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
        // استخدام مكتبة PhpSpreadsheet (تثبيت عبر: composer require phpoffice/phpspreadsheet)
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
        // محاولة الربط التلقائي للأعمدة بناءً على أسماء متشابهة
        foreach ($this->headers as $index => $header) {
            $headerLower = strtolower(trim($header));
            
            foreach (array_keys($this->targetColumns) as $targetColumn) {
                if (str_contains($headerLower, $targetColumn) || 
                    str_contains($targetColumn, $headerLower)) {
                    $this->columnMapping[$targetColumn] = $index;
                    break;
                }
            }
        }
    }

    // عرض المعاينة
    public function preview()
    {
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
            // استخدام البيانات المحملة مسبقاً من $this->rows
            $data = [];
            
            foreach ($this->rows as $row) {
                $data[] = $this->mapRowData($row);
            }

            // dd($data);

            // إدراج البيانات في قاعدة البيانات
            // مثال: YourModel::insert($data);
            // أو استخدام الإدراج الجماعي، أو المعالجة على دفعات
            
            session()->flash('success', 'تم استيراد البيانات بنجاح! إجمالي السجلات: ' . count($data));
            $this->resetImport();
            
        } catch (\Exception $e) {
            session()->flash('error', 'خطأ في استيراد البيانات: ' . $e->getMessage());
        }
    }

    // ربط بيانات الصف بالأعمدة المستهدفة
    private function mapRowData($row)
    {
        $mapped = [];
        
        foreach ($this->columnMapping as $targetColumn => $sourceIndex) {
            $mapped[$targetColumn] = $row[$sourceIndex] ?? null;
        }
        
        return $mapped;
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
        return view('livewire.employee.adv-products')
        ->layout('components.layouts.employee');
    }
}