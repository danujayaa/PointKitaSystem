<?php

namespace App\Exports;

use App\Models\Inventory\StockMutation;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockMutationExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return StockMutation::query()
            ->where('store_id', $this->storeId)
            ->with(['inventoryItem.unit', 'createdBy:id,name'])
            ->when($this->request->filled('type'), fn($q) => $q
                ->where('type', $this->request->type))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('created_at', $this->request->date))
            ->when($this->request->filled('q'), fn($q) => $q
                ->whereHas('inventoryItem', fn($w) => $w->where('name', 'like', '%' . trim($this->request->q) . '%')))
            ->latest('created_at');
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Item',
            'Tipe',
            'Qty',
            'Satuan',
            'Stok Sebelum',
            'Stok Sesudah',
            'Reason',
            'Referensi',
            'Catatan',
            'Dibuat Oleh',
        ];
    }

    public function map($mutation): array
    {
        $reference = '-';
        if ($mutation->source_type && $mutation->source_id) {
            $reference = class_basename($mutation->source_type) . ': ' . $mutation->source_id;
        }

        return [
            $mutation->created_at?->format('Y-m-d H:i'),
            $mutation->inventoryItem?->name ?? '-',
            $mutation->type,
            (float) $mutation->quantity,
            $mutation->inventoryItem?->unit?->name ?? '-',
            (float) $mutation->stock_before,
            (float) $mutation->stock_after,
            $mutation->reason_code ?? '-',
            $reference,
            $mutation->notes ?? '-',
            $mutation->createdBy?->name ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '#,##0.###',
            'F' => '#,##0.###',
            'G' => '#,##0.###',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
