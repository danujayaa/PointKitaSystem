<?php

namespace App\Exports;

use App\Models\Transaction\Order;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrderExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return Order::query()
            ->where('store_id', $this->storeId)
            ->with(['user:id,name', 'customer:id,name', 'storePaymentMethod.paymentMethod:id,name'])
            ->when($this->request->filled('q'), fn($q) => $q
                ->where('order_number', 'like', '%' . trim($this->request->q) . '%'))
            ->when($this->request->filled('status'), fn($q) => $q
                ->where('order_status', $this->request->status))
            ->when($this->request->filled('payment_status'), fn($q) => $q
                ->where('payment_status', $this->request->payment_status))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('created_at', $this->request->date))
            ->when($this->request->filled('customer_id'), fn($q) => $q
                ->where('customer_id', $this->request->customer_id))
            ->when($this->request->filled('user_id'), fn($q) => $q
                ->where('user_id', $this->request->user_id))
            ->latest('created_at');
    }

    public function headings(): array
    {
        return [
            'No. Pesanan',
            'Tanggal',
            'Kasir',
            'Pelanggan',
            'Tipe Order',
            'Metode Bayar',
            'Subtotal',
            'Pajak',
            'Service',
            'Diskon',
            'Total',
            'Status Order',
            'Status Bayar',
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_number,
            $order->created_at?->format('Y-m-d H:i'),
            $order->user?->name ?? '-',
            $order->customer?->name ?? '-',
            $order->order_type,
            $order->storePaymentMethod?->paymentMethod?->name ?? '-',
            (float) $order->subtotal,
            (float) $order->tax_amount,
            (float) $order->service_amount,
            (float) $order->discount_amount,
            (float) $order->total,
            $order->order_status,
            $order->payment_status,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,   // Subtotal
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,   // Pajak
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,   // Service
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,   // Diskon
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,   // Total
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Pesanan';
    }
}
