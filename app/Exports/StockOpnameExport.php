<?php

namespace App\Exports;

use App\Models\Retail\StockOpname;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockOpnameExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(
        protected string $storeId,
        protected Request $request,
    ) {}

    public function query()
    {
        return StockOpname::query()
            ->where('store_id', $this->storeId)
            ->with(['creator:id,name', 'approver:id,name'])
            ->withCount('items')
            ->when($this->request->filled('status'), fn($q) => $q
                ->where('status', $this->request->status))
            ->when($this->request->filled('date'), fn($q) => $q
                ->whereDate('opname_date', $this->request->date))
            ->latest('opname_date');
    }

    public function headings(): array
    {
        return [
            'No. Opname',
            'Tanggal Opname',
            'Status',
            'Jumlah Item',
            'Total Selisih (qty)',
            'Dibuat Oleh',
            'Disetujui Oleh',
            'Catatan',
        ];
    }

    public function map($opname): array
    {
        $totalDiff = $opname->items()->sum('difference');

        return [
            $opname->opname_number,
            $opname->opname_date?->format('Y-m-d'),
            $opname->status,
            (int) $opname->items_count,
            (float) $totalDiff,
            $opname->creator?->name ?? '-',
            $opname->approver?->name ?? '-',
            $opname->notes ?? '-',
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