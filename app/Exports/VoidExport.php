<?php

namespace App\Exports;

use App\Models\Transaction\OrderVoid;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VoidExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return OrderVoid::query()
            ->whereHas('order', fn($q) => $q->where('store_id', $this->storeId))
            ->with(['order:id,order_number,total,created_at', 'voidedBy:id,name'])
            ->when($this->request->filled('q'), fn($q) => $q
                ->whereHas('order', fn($w) => $w->where('order_number', 'like', '%' . trim($this->request->q) . '%')))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('created_at', $this->request->date))
            ->latest('created_at');
    }

    public function headings(): array
    {
        return [
            'Tanggal Void',
            'No. Pesanan',
            'Tanggal Order',
            'Total Order',
            'Refunded Amount',
            'Alasan',
            'Dibatalkan Oleh',
        ];
    }

    public function map($void): array
    {
        return [
            $void->created_at?->format('Y-m-d H:i'),
            $void->order?->order_number ?? '-',
            $void->order?->created_at?->format('Y-m-d H:i') ?? '-',
            (float) ($void->order?->total ?? 0),
            (float) $void->refunded_amount,
            $void->reason ?? '-',
            $void->voidedBy?->name ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
