<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $search;
    protected $filter_payment_method;
    protected $filter_organization;
    protected $filter_date_from;
    protected $filter_date_to;

    public function __construct(
        $search = '',
        $filter_payment_method = '',
        $filter_organization = '',
        $filter_date_from = '',
        $filter_date_to = ''
    ) {
        $this->search = $search;
        $this->filter_payment_method = $filter_payment_method;
        $this->filter_organization = $filter_organization;
        $this->filter_date_from = $filter_date_from;
        $this->filter_date_to = $filter_date_to;
    }

    public function query()
    {
        return Payment::query()
            ->with(['invoice', 'organization', 'paymentIntegration', 'creator'])
            ->when($this->search, function($query) {
                $query->where('payment_number', 'like', '%' . $this->search . '%')
                    ->orWhere('reference_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('invoice', function($q) {
                        $q->where('invoice_number', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('organization', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filter_payment_method, fn($query) => $query->where('payment_method', $this->filter_payment_method))
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_date_from, fn($query) => $query->whereDate('payment_date', '>=', $this->filter_date_from))
            ->when($this->filter_date_to, fn($query) => $query->whereDate('payment_date', '<=', $this->filter_date_to))
            ->orderBy('payment_date', 'desc');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Payment Number',
            'Invoice Number',
            'Organization',
            'Payment Method',
            'Payment Integration',
            'Amount',
            'Payment Date',
            'Reference Number',
            'Created By',
            'Notes',
            'Created At',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->id,
            $payment->payment_number ?? 'N/A',
            $payment->invoice ? $payment->invoice->invoice_number : 'N/A',
            $payment->organization ? $this->localizeValue($payment->organization->name) : 'N/A',
            $payment->payment_method ?? 'N/A',
            $payment->paymentIntegration ? $this->localizeValue($payment->paymentIntegration->name) : 'N/A',
            number_format($payment->amount, 2),
            $payment->payment_date ? $payment->payment_date->format('Y-m-d H:i:s') : 'N/A',
            $payment->reference_number ?? 'N/A',
            $payment->creator ? $payment->creator->name : 'N/A',
            $payment->notes ?? 'N/A',
            $payment->created_at ? $payment->created_at->format('Y-m-d H:i:s') : 'N/A',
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
}