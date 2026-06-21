<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Store\ListPaymentMethod;
use App\Models\Store\Store;
use App\Models\Store\StoreMember;
use App\Models\Store\StorePaymentMethod;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.registerPage');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {

        DB::transaction(function () use ($request) {

            $listPaymentMethods = ListPaymentMethod::where(
                'is_active',
                true
            )
                ->orderBy('sort_order')
                ->get();

            // USER
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'owner',
            ]);

            // TOKO DEFAULT
            $store = Store::create([
                'owner_id' => $user->id,
                'name' => $request->name . " Store",
            ]);

            // RELASI USER ↔ TOKO
            StoreMember::create([
                'store_id' => $store->id,
                'user_id'  => $user->id,
                'role'     => 'owner',
            ]);

            // RELASI PAYMENTMETHOD ↔ TOKO
            $paymentMethods = ListPaymentMethod::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            foreach ($paymentMethods as $method) {

                StorePaymentMethod::create([
                    'store_id'               => $store->id,
                    'list_payment_method_id' => $method->id,
                    'is_active'              => true,
                ]);
            }
        });

        return redirect()
            ->route('login')
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Akun Berhasil Dibuat! 🎉',
                'message' => 'Silakan login menggunakan akun Anda.',
            ]);
    }
}
