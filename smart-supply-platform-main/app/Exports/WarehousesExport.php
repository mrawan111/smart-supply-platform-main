<?php

namespace App\Exports;

use App\Models\Warehouses;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WarehousesExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $search;
    protected $filter_organization;
    protected $filter_branch;

    public function __construct($search = '', $filter_organization = '', $filter_branch = '')
    {
        $this->search = $search;
        $this->filter_organization = $filter_organization;
        $this->filter_branch = $filter_branch;
    }

    public function query()
    {
        return Warehouses::query()
            ->with(['organization', 'branch', 'stocks'])
            ->withCount('stocks')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('code', 'like', '%' . $this->search . '%')
                    ->orWhere('address', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%')
                    ->orWhereHas('organization', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('branch', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_branch, fn($query) => $query->where('branch_id', $this->filter_branch))
            ->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Warehouse Name',
            'Code',
            'Organization',
            'Branch',
            'Address',
            'Phone',
            'Latitude',
            'Longitude',
            'Total Stocks',
            'Created At',
        ];
    }

    public function map($warehouse): array
    {
        return [
            $warehouse->id,
            $this->localizeValue($warehouse->name),
            $warehouse->code ?? 'N/A',
            $warehouse->organization ? $this->localizeValue($warehouse->organization->name) : 'N/A',
            $warehouse->branch ? $this->localizeValue($warehouse->branch->name) : 'N/A',
            $warehouse->address ?? 'N/A',
            $warehouse->phone ?? 'N/A',
            $warehouse->latitude ?? 'N/A',
            $warehouse->longitude ?? 'N/A',
            $warehouse->stocks_count ?? 0,
            $warehouse->created_at ? $warehouse->created_at->format('Y-m-d H:i:s') : 'N/A',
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