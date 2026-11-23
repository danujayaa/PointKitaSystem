<?php

namespace App\Http\Controllers\Transaction;

use App\Exports\CashierShiftExport;
use App\Http\Controllers\Controller;
use App\Models\Core\StoreMember;
use App\Models\Transaction\CashierShift;
use App\Services\Transaction\CashierShiftService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class CashierShiftController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected CashierShiftService $shiftService
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        // Guard: hanya owner/manager yang bisa lihat
        abort_unless(
            in_array($current->role, ['owner', 'manager'], true),
            403,
            'Hanya owner/manager yang dapat mengakses riwayat shift.'
        );

        $query = CashierShift::query()
            ->where('store_id', $store->id)
            ->with(['member.user:id,name', 'member:id,user_id,role'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('member_id'), fn($q) => $q->where('store_member_id', $request->input('member_id')))
            ->when($request->filled('date'), function ($q) use ($request) {
                $date = \Carbon\Carbon::parse($request->input('date'));
                $q->whereDate('opened_at', $date);
            })
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = trim($request->input('q'));
                $q->whereHas('member.user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });

        // Metrics
        $metrics = (clone $query)->selectRaw('
            COUNT(*) AS total_shifts,
            COALESCE(SUM(CASE WHEN status = "open" THEN 1 ELSE 0 END), 0) AS open_shifts,
            COALESCE(SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END), 0) AS closed_shifts,
            COALESCE(SUM(difference), 0) AS total_difference
        ')->first();

        $shifts = $query->orderByDesc('opened_at')->paginate(10)->withQueryString();

        // Untuk filter dropdown
        $members = StoreMember::where('store_id', $store->id)
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->with('user:id,name')
            ->orderBy('id')
            ->get(['id', 'user_id', 'role']);

        return view('cashier-shift.index', [
            'shifts'         => $shifts,
            'members'        => $members,
            'totalShifts'    => (int) $metrics->total_shifts,
            'openShifts'     => (int) $metrics->open_shifts,
            'closedShifts'   => (int) $metrics->closed_shifts,
            'totalDifference' => (float) $metrics->total_difference,
            'canManage'      => in_array($current->role, ['owner', 'manager'], true),
        ]);
    }

    public function show(Request $request, CashierShift $shift)
    {
        $current = $this->currentStoreMember();

        abort_unless((string) $shift->store_id === (string) $current->store_id, 404);
        abort_unless(in_array($current->role, ['owner', 'manager'], true), 403);

        $shift->load(['member.user:id,name', 'member:id,user_id,role']);

        $data = [
            'shift'   => $shift,
            'summary' => $this->shiftService->summary($shift),
        ];

        $view = view('cashier-shift.partials._detail', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('cashier-shift.show', $data);
    }

    /**
     * Status shift aktif (JSON) — untuk cek di JS.
     */
    public function active(): JsonResponse
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $shift = $this->shiftService->activeShift($store, $current);

        if (!$shift) {
            return response()->json(['active' => false]);
        }

        return response()->json([
            'active'     => true,
            'shift'      => [
                'id'           => $shift->id,
                'opened_at'    => $shift->opened_at->toIso8601String(),
                'opened_at_human' => $shift->opened_at->translatedFormat('d M Y, H:i'),
                'duration'     => $shift->opened_at->diffForHumans(now(), ['parts' => 2]),
                'starting_cash' => (float) $shift->starting_cash,
            ],
            'summary'    => $this->shiftService->summary($shift),
        ]);
    }

    /**
     * Buka shift baru.
     */
    public function open(Request $request): RedirectResponse
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $data = $request->validate([
            'starting_cash' => ['required', 'numeric', 'min:0'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->shiftService->open(
                $store,
                $current,
                (float) $data['starting_cash'],
                $data['notes'] ?? null
            );

            return back()->with('success', 'Shift berhasil dibuka. Selamat bekerja!');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Tutup shift.
     */
    public function close(Request $request, CashierShift $shift): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $shift->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            (string) $shift->store_member_id === (string) $current->id
                || in_array($current->role, ['owner', 'manager'], true),
            403,
            'Anda tidak berhak menutup shift ini.'
        );

        $data = $request->validate([
            'closing_cash' => ['required', 'numeric', 'min:0'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $result = $this->shiftService->close(
                $shift,
                (float) $data['closing_cash'],
                $data['notes'] ?? null
            );

            return back()->with('success', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            in_array($current->role, ['owner', 'manager'], true),
            403,
            'Hanya owner/manager yang dapat mengekspor riwayat shift.'
        );

        return Excel::download(
            new CashierShiftExport($current->store_id, $request),
            'riwayat-shift-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
