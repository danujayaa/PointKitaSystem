<?php

namespace App\Exports;

use App\Models\Retail\PurchaseOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PurchaseOrderExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return PurchaseOrder::query()
            ->where('store_id', $this->storeId)
            ->with(['supplier:id,name', 'creator:id,name'])
            ->withCount('items')
            ->when($this->request->filled('q'), fn($q) => $q
                ->where(fn($w) => $w
                    ->where('po_number', 'like', '%' . trim($this->request->q) . '%')
                    ->orWhereHas('supplier', fn($s) => $s->where('name', 'like', '%' . trim($this->request->q) . '%'))
                ))
            ->when($this->request->filled('status'), fn($q) => $q
                ->where('status', $this->request->status))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('order_date', $this->request->date))
            ->latest('order_date');
    }

    public function headings(): array
    {
        return [
            'No. PO',
            'Tanggal Pesan',
            'Estimasi Datang',
            'Supplier',
            'Jumlah Item',
            'Subtotal',
            'Pajak',
            'Total',
            'Status',
            'Dibuat Oleh',
        ];
    }

    public function map($po): array
    {
        return [
            $po->po_number,
            $po->order_date?->format('Y-m-d'),
            $po->expected_delivery_date?->format('Y-m-d') ?? '-',
            $po->supplier?->name ?? '-',
            (int) $po->items_count,
            (float) $po->subtotal,
            (float) $po->tax_amount,
            (float) $po->total_amount,
            $po->status,
            $po->creator?->name ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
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