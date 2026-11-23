<?php

namespace App\Exports;

use App\Models\Retail\GoodsReceipt;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GoodReceiptExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return GoodsReceipt::query()
            ->where('store_id', $this->storeId)
            ->with(['supplier:id,name', 'purchaseOrder:id,po_number', 'receiver:id,name'])
            ->withCount('items')
            ->when($this->request->filled('q'), fn($q) => $q
                ->where(fn($w) => $w
                    ->where('receipt_number', 'like', '%' . trim($this->request->q) . '%')
                    ->orWhereHas('supplier', fn($s) => $s->where('name', 'like', '%' . trim($this->request->q) . '%'))
                ))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('received_date', $this->request->date))
            ->latest('received_date');
    }

    public function headings(): array
    {
        return [
            'No. Terima',
            'Tanggal Terima',
            'Supplier',
            'No. PO',
            'Jumlah Item',
            'Diterima Oleh',
            'Catatan',
        ];
    }

    public function map($gr): array
    {
        return [
            $gr->receipt_number,
            $gr->received_date?->format('Y-m-d'),
            $gr->supplier?->name ?? '-',
            $gr->purchaseOrder?->po_number ?? '-',
            (int) $gr->items_count,
            $gr->receiver?->name ?? '-',
            $gr->notes ?? '-',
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