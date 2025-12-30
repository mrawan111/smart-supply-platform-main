<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExcelTemplateController extends Controller
{
    public function downloadProductsTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        /*
        |--------------------------------------------------------------------------
        | COLUMN WIDTHS
        |--------------------------------------------------------------------------
        */
        $sheet->getColumnDimension('A')->setWidth(35); // English Name
        $sheet->getColumnDimension('B')->setWidth(35); // Arabic Name
        $sheet->getColumnDimension('C')->setWidth(15); // Stock Quantity (New)
        $sheet->getColumnDimension('D')->setWidth(30); // Pharmacology
        $sheet->getColumnDimension('E')->setWidth(15); // Price
        $sheet->getColumnDimension('F')->setWidth(20); // SKU
        $sheet->getColumnDimension('G')->setWidth(30); // Scientific Name
        $sheet->getColumnDimension('H')->setWidth(30); // Manufacturer
        
        /*
        |--------------------------------------------------------------------------
        | HEADERS
        |--------------------------------------------------------------------------
        */
        $headers = [
            'A1' => 'اسم المنتج انجليزي',
            'B1' => 'اسم المنتج عربي',
            'C1' => 'الكمية في المخزون', // NEW COLUMN
            'D1' => 'الفارماكولوجي',
            'E1' => 'السعر',
            'F1' => 'SKU',
            'G1' => 'الاسم العلمي',
            'H1' => 'الشركات المنتجة'
        ];
        
        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        /*
        |--------------------------------------------------------------------------
        | HEADER STYLE
        |--------------------------------------------------------------------------
        */
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2563EB']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];

        $sheet->getStyle('A1:H1')->applyFromArray($headerStyle);
        $sheet->getRowDimension('1')->setRowHeight(25);
        
        /*
        |--------------------------------------------------------------------------
        | SAMPLE DATA (with new stock column)
        |--------------------------------------------------------------------------
        */
        $sampleData = [
            ['Flixonase aqueous 50 mcg/metered spray dose', 'فلكسونيز بخاخ بالأنف', 5, 'ANTI-INFLAMMATORY.GLUCOCORTICOID.BRONCHODILATOR', '133', '6221050000000', 'Fluticasone propionate', 'Glaxo smithkline'],
            ['Lignosol aerosol spray', 'لجنوسول 50مل بخاخ', 4, 'VITAMIN B SUPPLEMENT', '21.75', '', 'Cetrimide+lidocaine', 'Arab center'],
            ['Multisol aerosol spray', 'مالتي سول اسبراى', 3, 'TOPICAL ANTIBACTERIAL', '21.00', '6251150000000', 'Bacitracin+neomycin+polymyxin', 'Arab center'],
            ['Moon herb lact 10 sachets', 'مون هيرب لاكت اكياس', 1, 'LACTAGOGUE', '30.00', '', 'Fenugreek+nigella sativa+fennel+ dill+cumin+caraway+anise fruits', 'Family pharmacia'],
            ['Dermotracin aerosol powder 150 ml', 'ديرموتراسين 150 مل بخاخ', 2, 'TOPICAL-ANTIBIOTIC', '70', '6221510000000', 'Bacitracin+neomycin', 'Mup'],
            ['Candistan 1% aerosol 50 gm', 'كانديستان بخاخ', 2, 'ANTIFUNGALS.IMIDAZOLES', '59', '6221060000000', 'Clotrimazole', 'Arab drug company'],
            ['Bivatracin aerosol powder 150 gm', 'بيفاتراسين سبراى', 3, 'TOPICAL-ANTIBIOTIC', '83', '6224000000000', 'Bacitracin+neomycin', 'Egyptian co. for adv. pharma. (ecap)'],
            ['Bronchostim 12mcg/dose aerosol', 'برونكوستيم بخاخ', 4, 'Anti-Asthmatic.Bronchodilator', '250.00', '', 'Formoterol fumarate', 'T3a pharma'],
            ['4 wet intimate gel', '4 ويت ان تايمت جل', 2, 'TOPICAL LUBRICANT', '40.00', '8698710000000', 'CHAMOMILE,ALLANTOIN,BISABOLOL', 'Turkuaz medical co.'],
            ['Trivatracin aerosol powder', 'ترايفاتراسين بخاخ', 1, 'TOPICAL ANTIBACTERIAL', '37.5', '6222000000000', 'Bacitracin+neomycin+polymyxin', 'Egyptian co. for adv. pharma. (ecap)']
        ];

        $row = 2;
        foreach ($sampleData as $data) {
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        /*
        |--------------------------------------------------------------------------
        | SAMPLE ROW STYLE
        |--------------------------------------------------------------------------
        */
        $dataStyle = [
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ];

        $sheet->getStyle('A2:H11')->applyFromArray($dataStyle);

        for ($i = 2; $i <= 11; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(30);
        }

        /*
        |--------------------------------------------------------------------------
        | INSTRUCTIONS SHEET
        |--------------------------------------------------------------------------
        */
        $instructionsSheet = $spreadsheet->createSheet();
        $instructionsSheet->setTitle('التعليمات');
        $instructionsSheet->getColumnDimension('A')->setWidth(90);

        $instructions = [
            '📋 تعليمات استخدام القالب:',
            '',
            '✅ الأعمدة المطلوبة:',
            '',
            '1. اسم المنتج انجليزي (اختياري)',
            '2. اسم المنتج عربي (إجباري)',
            '3. الكمية في المخزون (اختياري) ← NEW',
            '4. الفارماكولوجي (اختياري)',
            '5. السعر (إجباري)',
            '6. SKU (اختياري ولكن يفضل)',
            '7. الاسم العلمي (اختياري)',
            '8. الشركات المنتجة (اختياري)',
            '',
            '⚠️ ملاحظات هامة:',
            '• يجب إدخال اسم المنتج عربي + السعر على الأقل',
            '• إضافة SKU يحسن دقة التطابق بشكل كبير',
            '• الكمية في المخزون يمكن تركها صفر أو فارغة',
            '',
            '📞 للتواصل: راجع صفحة الدعم الفني'
        ];

        $row = 1;
        foreach ($instructions as $instruction) {
            $instructionsSheet->setCellValue('A' . $row, $instruction);

            if ($row === 1) {
                $instructionsSheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(16);
            } elseif (strpos($instruction, '✅') === 0 || strpos($instruction, '⚠️') === 0) {
                $instructionsSheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(13);
            }

            $instructionsSheet->getRowDimension($row)->setRowHeight(-1);
            $row++;
        }

        $instructionsSheet->getStyle('A1:A' . ($row - 1))->getAlignment()->setWrapText(true);

        /*
        |--------------------------------------------------------------------------
        | EXPORT FILE
        |--------------------------------------------------------------------------
        */
        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $filename = 'products_import_template_' . date('Y-m-d') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
