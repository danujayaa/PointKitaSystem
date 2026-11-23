<?php

namespace App\Exports;

use App\Models\Transaction\CashierShift;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CashierShiftExport implements FromQuery, WithHeadings, WithMapping, WithColumnFormatting, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return CashierShift::query()
            ->where('store_id', $this->storeId)
            ->with(['member.user:id,name', 'member:id,user_id,role'])
            ->when($this->request->filled('status'), fn($q) => $q
                ->where('status', $this->request->status))
            ->when($this->request->filled('member_id'), fn($q) => $q
                ->where('store_member_id', $this->request->member_id))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('opened_at', $this->request->date))
            ->when($this->request->filled('q'), fn($q) => $q
                ->whereHas('member.user', fn($u) => $u->where('name', 'like', '%' . trim($this->request->q) . '%')))
            ->latest('opened_at');
    }

    public function headings(): array
    {
        return [
            'Kasir',
            'Role',
            'Waktu Buka',
            'Waktu Tutup',
            'Modal Awal',
            'Kas Seharusnya',
            'Kas Aktual',
            'Selisih',
            'Status',
            'Catatan',
        ];
    }

    public function map($shift): array
    {
        $roleLabel = match ($shift->member?->role) {
            'owner'   => 'Pemilik Usaha',
            'manager' => 'Manager',
            'cashier' => 'Kasir',
            default   => ucfirst($shift->member?->role ?? '-'),
        };

        return [
            $shift->member?->user?->name ?? '-',
            $roleLabel,
            $shift->opened_at?->format('Y-m-d H:i'),
            $shift->closed_at?->format('Y-m-d H:i') ?? '-',
            (float) $shift->starting_cash,
            (float) $shift->expected_cash,
            (float) $shift->closing_cash,
            (float) $shift->difference,
            $shift->status,
            $shift->notes ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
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