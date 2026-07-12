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

            // USER
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'owner',
            ]);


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
