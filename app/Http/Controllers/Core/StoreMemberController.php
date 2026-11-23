<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\EmployeeRequest;
use App\Models\Core\Page;
use App\Models\Core\Permission;
use App\Models\Core\StoreMember;
use App\Services\Store\EmployeeService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreMemberController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected EmployeeService $service
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();

        $data = $this->service->index($current->store, $request);

        $data['canManageEmployee'] = $this->hasPermission($current, 'employee.manage');

        return view('employee.index', $data);
    }

    public function show(Request $request, StoreMember $employee)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $employee->store_id === (string) $current->store_id,
            404
        );

        // Relasi dasar
        $employee->load([
            'user',
            'store.businessType',
            'pages' => fn($q) => $q->orderBy('sort_order'),
            'permissions',
        ]);

        // Statistik transaksi (kalau relasi orders ada di StoreMember)
        $employee->loadCount([
            'orders as total_transactions',
            'orders as monthly_transactions' => fn($q) => $q->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year),
            'orders as today_transactions' => fn($q) => $q->whereDate('created_at', today()),
        ]);

        $employee->loadSum([
            'orders as total_revenue' => fn($q) => $q->where('order_status', 'completed'),
        ], 'total');

        // Transaksi terbaru
        $employee->load([
            'orders' => fn($q) => $q->latest()->limit(5),
        ]);

        $data = [
            'employee'          => $employee,
            'canManageEmployee' => $this->hasPermission($current, 'employee.manage'),
        ];

        $view = view('employee.partials._detail', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('employee.show', $data);
    }

    public function form(Request $request, ?StoreMember $employee = null)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            $this->hasPermission($current, 'employee.manage'),
            403,
            'Anda tidak berhak mengelola karyawan.'
        );

        if ($employee) {
            abort_unless(
                (string) $employee->store_id === (string) $current->store_id,
                404
            );

            abort_if(
                $employee->role === 'owner',
                403,
                'Akun owner tidak dapat diubah melalui pengelolaan karyawan.'
            );

            $employee->load(['user', 'pages', 'permissions']);
        }

        $data = [
            'employee'           => $employee,
            'pages'              => $this->pagesForForm(),
            'permissionByPageId' => $this->permissionByPageId(),
            'can_change_role'    => $this->canChangeRole($current),
            'default_role'       => 'cashier',
        ];

        $view = view('employee.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('employee.form-page', $data);
    }

    public function store(EmployeeRequest $request)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            $this->hasPermission($current, 'employee.manage'),
            403,
            'Anda tidak berhak menambah karyawan.'
        );

        $requestedRole = $request->input('role', 'cashier');

        // Hanya owner yang boleh menetapkan role manager
        if ($requestedRole === 'manager' && !$this->isOwner($current)) {
            abort(403, 'Hanya owner yang dapat menetapkan role manager.');
        }

        $result = $this->service->store($current->store_id, $request->validated());

        return back()->with(
            $result['created'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function update(EmployeeRequest $request, StoreMember $employee)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $employee->store_id === (string) $current->store_id,
            404
        );

        abort_if(
            $employee->role === 'owner',
            403,
            'Akun owner tidak dapat diubah melalui pengelolaan karyawan.'
        );

        abort_unless(
            $this->hasPermission($current, 'employee.manage'),
            403,
            'Anda tidak berhak mengubah karyawan.'
        );

        $canChangeRole = $this->canChangeRole($current);

        $result = $this->service->update(
            $employee,
            $request->validated(),
            $canChangeRole
        );

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function destroy(StoreMember $employee)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $employee->store_id === (string) $current->store_id,
            404
        );

        abort_if(
            $employee->role === 'owner',
            403,
            'Akun owner tidak dapat diubah melalui pengelolaan karyawan.'
        );

        abort_unless(
            $this->hasPermission($current, 'employee.manage'),
            403,
            'Anda tidak berhak menonaktifkan karyawan.'
        );

        $result = $this->service->deactivate($employee);

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function activate(StoreMember $employee)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $employee->store_id === (string) $current->store_id,
            404
        );

        abort_if(
            $employee->role === 'owner',
            403,
            'Akun owner tidak dapat diubah melalui pengelolaan karyawan.'
        );

        abort_unless(
            $this->hasPermission($current, 'employee.manage'),
            403,
            'Anda tidak berhak mengaktifkan karyawan.'
        );

        $result = $this->service->activate($employee);

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    /* --------------------------------------------------------------------- */
    /* Helpers                                                               */
    /* --------------------------------------------------------------------- */

    /**
     * Hanya owner yang bisa ubah role.
     */
    private function canChangeRole(StoreMember $current): bool
    {
        return $this->isOwner($current);
    }

    private function isOwner(StoreMember $current): bool
    {
        return $current->role === 'owner';
    }

    private function pagesForForm(): array
    {
        return Page::query()
            ->whereNull('parent_id')
            ->where('panel', 'user')
            ->where('is_active', true)
            ->where('is_ready', true)
            ->with([
                'children' => fn($q) => $q
                    ->where('is_active', true)
                    ->where('is_ready', true)
                    ->orderBy('sort_order')
            ])
            ->orderBy('sort_order')
            ->get(['id', 'name', 'route_name', 'sort_order'])
            ->toArray();
    }

    private function permissionByPageId(): array
    {
        $permissions = Permission::query()
            ->where('is_active', true)
            ->with([
                'pages' => fn($q) => $q
                    ->where('panel', 'user')
                    ->where('is_active', true)
                    ->where('is_ready', true)
            ])
            ->orderBy('label')
            ->get(['id', 'action_name', 'label']);

        $grouped = [];

        foreach ($permissions as $perm) {
            foreach ($perm->pages as $page) {
                $grouped[$page->id][] = [
                    'action' => $perm->action_name,
                    'label'  => $perm->label,
                ];
            }
        }

        return $grouped;
    }
}
