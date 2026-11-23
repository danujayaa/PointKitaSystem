<?php

namespace App\Exports;

use App\Models\Transaction\OrderRefund;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RefundExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return OrderRefund::query()
            ->whereHas('order', fn($q) => $q->where('store_id', $this->storeId))
            ->with(['order:id,order_number', 'orderItem:id,product_name,quantity', 'approvedBy:id,name'])
            ->when($this->request->filled('q'), fn($q) => $q
                ->whereHas('order', fn($w) => $w->where('order_number', 'like', '%' . trim($this->request->q) . '%')))
            ->when($this->request->filled('status'), fn($q) => $q
                ->where('status', $this->request->status))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('created_at', $this->request->date))
            ->latest('created_at');
    }

    public function headings(): array
    {
        return [
            'Tanggal Refund',
            'No. Pesanan',
            'Item',
            'Jumlah',
            'Metode',
            'Status',
            'Disetujui Oleh',
            'Catatan',
        ];
    }

    public function map($refund): array
    {
        return [
            $refund->created_at?->format('Y-m-d H:i'),
            $refund->order?->order_number ?? '-',
            $refund->orderItem?->product_name ?? '-',
            (float) $refund->amount,
            $refund->method_code ?? '-',
            $refund->status,
            $refund->approvedBy?->name ?? '-',
            $refund->notes ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
