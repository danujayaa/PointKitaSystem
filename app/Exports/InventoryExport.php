<?php

namespace App\Exports;

use App\Models\Inventory\InventoryItem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventoryExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return InventoryItem::query()
            ->where('store_id', $this->storeId)
            ->where('is_active', true)
            ->with(['category:id,name', 'unit:id,name', 'supplier:id,name'])
            ->when($this->request->filled('q'), fn($q) => $q
                ->where('name', 'like', '%' . trim($this->request->q) . '%'))
            ->when($this->request->filled('category_id'), fn($q) => $q
                ->where('category_id', $this->request->category_id))
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'Nama Item',
            'Kategori',
            'Satuan',
            'Stok',
            'Min. Stok',
            'Harga Beli',
            'Nilai Stok',
            'Status',
            'Supplier',
        ];
    }

    public function map($item): array
    {
        $stock = (float) $item->stock;
        $min   = (float) $item->min_stock;

        $status = $stock <= 0 ? 'Habis' : ($stock <= $min ? 'Menipis' : 'Aman');

        return [
            $item->name,
            $item->category?->name ?? '-',
            $item->unit?->name ?? '-',
            $stock,
            $min,
            (float) $item->cost_price,
            $stock * (float) $item->cost_price,
            $status,
            $item->supplier?->name ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '#,##0.###',
            'E' => '#,##0.###',
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->freezePane('A2');

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '416B27']],
            ],
        ];
    }
}