<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CustomerRequest;
use App\Models\Core\StoreMember;
use App\Models\Transaction\Customer;
use App\Services\Transaction\CustomerService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected CustomerService $customerService
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();

        $data = $this->customerService->index(
            $current->store,
            $request
        );

        // Untuk tombol Edit — dicek sekali di server, dipakai di Blade
        $data['canManageCustomer'] = $this->canManageCustomer($current);

        return view('customer.index', $data);
    }

    public function show(Request $request, Customer $customer)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $customer->store_id === (string) $current->store_id,
            404
        );

        $customer->loadSum([
            'orders as total_spent' => fn($q) => $q->where('is_active', true),
        ], 'total');

        $customer->loadCount([
            'orders as total_transactions' => fn($q) => $q->where('is_active', true),
        ]);

        // Load relasi yang dipakai drawer
        $customer->load([
            'orders' => fn($q) => $q->latest()->limit(3),
        ]);

        $view = view('customer.partials._detail', [
            'customer' => $customer,
            'canManageCustomer' => $this->canManageCustomer($current),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('customer.show', [
            'customer' => $customer,
            'canManageCustomer' => $this->canManageCustomer($current),
        ]);
    }

    public function edit(Request $request, Customer $customer)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $customer->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->canManageCustomer($current),
            403,
            'Anda tidak berhak mengubah data pelanggan.'
        );

        $view = view('customer.partials._form', compact('customer'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('customer.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $customer->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->canManageCustomer($current),
            403,
            'Anda tidak berhak mengubah data pelanggan.'
        );

        $result = $this->customerService->update(
            $customer,
            $request->validated()
        );

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    /* ------------------------------------------------------------------ */
    /* Guard                                                               */
    /* ------------------------------------------------------------------ */

    private function canManageCustomer(StoreMember $member): bool
    {
        // Owner / manager selalu boleh
        if (in_array($member->role, ['owner', 'manager'], true)) {
            return true;
        }

        // Cashier butuh permission 'customer.manage'
        return $member->permissions()
            ->where('action_name', 'customer.manage')
            ->exists();
    }
}
