<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Models\Store\StoreMember;
use App\Models\Store\StorePaymentMethod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $storeMember = StoreMember::with([
            'store',
            'user',
            'store.businessType'
        ])
            ->where('user_id', Auth::id())
            ->first();

        $store = $storeMember?->store;

        $paymentMethods = collect();

        if ($store) {

            $paymentMethods = StorePaymentMethod::with(
                'paymentMethod'
            )
                ->where(
                    'store_id',
                    $store->id
                )
                ->orderBy('created_at')
                ->get();
        }

        return view('setting.index', [
            'storeMember'     => $storeMember,
            'store'           => $store,
            'profile'         => $storeMember?->user,
            'paymentMethods'  => $paymentMethods,
        ]);
    }

    public function update(SettingRequest $request)
    {

        $storeMember = StoreMember::with([
            'store',
            'user'
        ])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $store = $storeMember->store;
        $profile = $storeMember->user;

        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | STORE LOGO
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('logo')) {

            if (
                $store?->logo_url &&
                Storage::disk('public')->exists($store->logo_url)
            ) {
                Storage::disk('public')->delete($store->logo_url);
            }

            $validated['logo_url'] = $request
                ->file('logo')
                ->store('stores/logo', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE STORE
        |--------------------------------------------------------------------------
        */
        if ($store) {

            $store->update([
                'name' => $validated['name'] ?? $store->name,
                'address' => $validated['address'] ?? $store->address,
                'phone' => $validated['phone'] ?? $store->phone,
                'email' => $validated['email'] ?? $store->email,
                'website' => $validated['website'] ?? $store->website,

                'tax_enabled' => $request->boolean('tax_enabled'),
                'service_enabled' => $request->boolean('service_enabled'),
                'show_tax_on_receipt' => $request->boolean('show_tax_on_receipt'),
                'show_service_on_receipt' => $request->boolean('show_service_on_receipt'),
                'tax_rate' => $validated['tax_rate'] ?? $store->tax_rate,
                'service_rate' => $validated['service_rate'] ?? $store->service_rate,

                'timezone' => $validated['timezone'] ?? $store->timezone,
                'currency' => $validated['currency'] ?? $store->currency,

                'receipt_footer' => $validated['receipt_footer'] ?? $store->receipt_footer,

                'logo_url' => $validated['logo_url'] ?? $store->logo_url,
            ]);

            $changes = json_decode(
                $request->payment_changes,
                true
            ) ?? [];

            foreach ($changes as $methodId => $isActive) {

                StorePaymentMethod::where(
                    'id',
                    $methodId
                )
                    ->where(
                        'store_id',
                        $store->id
                    )
                    ->update([
                        'is_active' => $isActive
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PROFILE PHOTO
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('profile_photo')) {

            if (
                $profile?->profile_url &&
                Storage::disk('public')->exists($profile->profile_url)
            ) {
                Storage::disk('public')->delete($profile->profile_url);
            }

            $validated['profile_url'] = $request
                ->file('profile_photo')
                ->store('profiles/photo', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PROFILE
        |--------------------------------------------------------------------------
        */
        if ($profile) {

            $profile->update([
                'name' => $validated['full_name'] ?: $profile->name,
                'email' => $validated['profile_email'] ?: $profile->email,
                'phone' => $validated['profile_phone'] ?: $profile->phone,
                'profile_url' => $validated['profile_url'] ?? $profile->profile_url,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD
        |--------------------------------------------------------------------------
        */
        if (
            !empty($validated['old_password']) &&
            !empty($validated['new_password'])
        ) {

            if (!Hash::check(
                $validated['old_password'],
                $profile->password
            )) {
                return back()->withErrors([
                    'old_password' => 'Password lama salah.'
                ]);
            }

            $profile->update([
                'password' => Hash::make(
                    $validated['new_password']
                )
            ]);
        }



        return redirect()
            ->route('setting.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
