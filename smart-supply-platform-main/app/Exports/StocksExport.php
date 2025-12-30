<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StocksExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $search;
    protected $filterWarehouse;
    protected $filterProduct;
    protected $filterOrganization;
    protected $filterLowStock;
    protected $filterOutOfStock;
    protected $filterNegotiable;

    public function __construct(
        $search = null,
        $filterWarehouse = null,
        $filterProduct = null,
        $filterOrganization = null,
        $filterLowStock = false,
        $filterOutOfStock = false,
        $filterNegotiable = false
    ) {
        $this->search = $search;
        $this->filterWarehouse = $filterWarehouse;
        $this->filterProduct = $filterProduct;
        $this->filterOrganization = $filterOrganization;
        $this->filterLowStock = $filterLowStock;
        $this->filterOutOfStock = $filterOutOfStock;
        $this->filterNegotiable = $filterNegotiable;
    }

    public function collection()
    {
        return Stock::with(['product', 'productChildern', 'warehouse', 'organization'])
            ->when($this->search, function($query) {
                $query->whereHas('product', function($q) {
                    $q->where('product_name', 'like', '%' . $this->search . '%')
                      ->orWhere('parent_sku', 'like', '%' . $this->search . '%');
                })->orWhereHas('productChildern', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                })->orWhereHas('warehouse', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('organization', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterWarehouse, fn($query) => $query->where('warehouse_id', $this->filterWarehouse))
            ->when($this->filterProduct, fn($query) => $query->where('product_id', $this->filterProduct))
            ->when($this->filterOrganization, fn($query) => $query->where('organization_id', $this->filterOrganization))
            ->when($this->filterLowStock, fn($query) => $query->lowStock()->where('quantity', '>', 0))
            ->when($this->filterOutOfStock, fn($query) => $query->where('quantity', 0))
            ->when($this->filterNegotiable, fn($query) => $query->where('negotiation', 1))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Organization',
            'Product Name',
            'Product SKU',
            'Variant Name',
            'Variant SKU',
            'Warehouse',
            'Quantity',
            'Min Threshold',
            'Stock Status',
            'Negotiable',
            'Price',
            'Total Value',
            'Created At',
            'Updated At',
        ];
    }

    public function map($stock): array
    {
        $productName = $stock->product ? 
            (is_string($stock->product->product_name) ? 
                json_decode($stock->product->product_name, true) : 
                $stock->product->product_name) : null;
        
        $variantName = $stock->productChildern ? 
            (is_string($stock->productChildern->name) ? 
                json_decode($stock->productChildern->name, true) : 
                $stock->productChildern->name) : null;
        
        $warehouseName = $stock->warehouse ? $stock->warehouse->name : '';
        $organizationName = $stock->organization ? $stock->organization->name : '';
        
        $isLowStock = $stock->quantity <= $stock->min_threshold && $stock->quantity > 0;
        $isOutOfStock = $stock->quantity == 0;
        
        $stockStatus = $isOutOfStock ? 'Out of Stock' : 
                      ($isLowStock ? 'Low Stock' : 'In Stock');
        
        $price = $stock->productChildern ? $stock->productChildern->price : 0;
        $totalValue = $stock->quantity * $price;

        return [
            $stock->id,
            localize($organizationName),
            $productName ? localize($productName) : '-',
            $stock->product ? $stock->product->parent_sku : '-',
            $variantName ? localize($variantName) : '-',
            $stock->productChildern ? $stock->productChildern->sku : '-',
            localize($warehouseName),
            $stock->quantity,
            $stock->min_threshold,
            $stockStatus,
            $stock->negotiation ? 'Yes' : 'No',
            number_format($price, 2),
            number_format($totalValue, 2),
            $stock->created_at->format('Y-m-d H:i:s'),
            $stock->updated_at->format('Y-m-d H:i:s'),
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
}