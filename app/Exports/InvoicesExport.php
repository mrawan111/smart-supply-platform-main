<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InvoicesExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $search;
    protected $filter_status;
    protected $filter_organization;
    protected $filter_branch;
    protected $filter_date_from;
    protected $filter_date_to;

    public function __construct(
        $search = '',
        $filter_status = '',
        $filter_organization = '',
        $filter_branch = '',
        $filter_date_from = '',
        $filter_date_to = ''
    ) {
        $this->search = $search;
        $this->filter_status = $filter_status;
        $this->filter_organization = $filter_organization;
        $this->filter_branch = $filter_branch;
        $this->filter_date_from = $filter_date_from;
        $this->filter_date_to = $filter_date_to;
    }

    public function query()
    {
        return Invoice::query()
            ->with(['order', 'organization', 'branch'])
            ->when($this->search, function($query) {
                $query->where('invoice_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('organization', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filter_status, fn($query) => $query->where('status', $this->filter_status))
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_branch, fn($query) => $query->where('branch_id', $this->filter_branch))
            ->when($this->filter_date_from, fn($query) => $query->whereDate('created_at', '>=', $this->filter_date_from))
            ->when($this->filter_date_to, fn($query) => $query->whereDate('created_at', '<=', $this->filter_date_to))
            ->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Invoice Number',
            'Order ID',
            'Organization',
            'Branch',
            'Status',
            'Total Amount',
            'Paid Amount',
            'Remaining Amount',
            'Due Date',
            'Created At',
            'Updated At',
        ];
    }

    public function map($invoice): array
    {
        return [
            $invoice->id,
            $invoice->invoice_number,
            $invoice->order_id ?? 'N/A',
            $invoice->organization ? $this->localizeValue($invoice->organization->name) : 'N/A',
            $invoice->branch ? $this->localizeValue($invoice->branch->name) : 'N/A',
            $this->getStatusLabel($invoice->status),
            number_format($invoice->amount, 2),
            number_format($invoice->paid_amount, 2),
            number_format($invoice->amount - $invoice->paid_amount, 2),
            $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'N/A',
            $invoice->created_at ? $invoice->created_at->format('Y-m-d H:i:s') : 'N/A',
            $invoice->updated_at ? $invoice->updated_at->format('Y-m-d H:i:s') : 'N/A',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true],
            ],
        ];
    }

    private function localizeValue($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return $decoded[app()->getLocale()] ?? $decoded['en'] ?? implode(', ', $decoded);
            }
        }
        return $value;
    }

    private function getStatusLabel($status)
    {
        $labels = [
            'unpaid' => 'Unpaid',
            'partial' => 'Partially Paid',
            'paid' => 'Paid',
        ];
        return $labels[$status] ?? $status;
    }
}