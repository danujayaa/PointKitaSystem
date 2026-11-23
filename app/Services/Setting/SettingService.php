<?php

namespace App\Services\Setting;

use App\Http\Requests\Setting\SettingRequest;
use App\Models\Transaction\ListPaymentMethod;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\StorePaymentMethod;
use App\Models\Transaction\StoreQrisSetting;
use App\Services\Store\StoreQrisService;
use App\Support\StoragePath;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SettingService
{
    public function __construct(
        protected StoreQrisService $qrisService
    ) {}

    public function getPaymentMethods(?Store $store)
    {
        if (!$store) return collect();

        $methods = ListPaymentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $activeIds = StorePaymentMethod::where('store_id', $store->id)
            ->where('is_active', true)
            ->pluck('list_payment_method_id')
            ->toArray();

        return $methods->map(function ($method) use ($activeIds) {
            $method->store_is_active = in_array($method->id, $activeIds);
            return $method;
        });
    }

    public function update(StoreMember $storeMember, SettingRequest $request): void
    {
        $validated = $request->validated();

        $store   = $storeMember->store;
        $profile = $storeMember->user;

        $newQrisPath = null;
        $oldQrisPathToDelete = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $storeMember,
                $store,
                $profile,
                &$newQrisPath,
                &$oldQrisPathToDelete
            ) {
                /*
                |--------------------------------------------------------------------------
                | STORE — hanya owner / superadmin
                |--------------------------------------------------------------------------
                | PENTING: role ada di store_members, BUKAN di users.
                */
                $isOwnerOrSuperadmin = $profile?->is_superadmin === true
                    || in_array($storeMember->role, ['owner', 'manager'], true);

                $businessType = $store->businessType;

                if ($store && $isOwnerOrSuperadmin) {

                    Log::info('Capability debug', [
                        'business_type_slug' => $businessType?->slug,
                        'business_type_uses_kitchen' => $businessType?->uses_kitchen,
                        'request_uses_kitchen' => $request->input('uses_kitchen'),
                        'request_boolean_uses_kitchen' => $request->boolean('uses_kitchen'),
                        'resolved_uses_kitchen' => $this->resolveCapability($request, 'uses_kitchen', $businessType?->uses_kitchen),
                    ]);
                    $store->update([
                        'name'      => $validated['name']    ?? $store->name,
                        'address'   => $validated['address'] ?? $store->address,
                        'phone'     => $validated['phone']   ?? $store->phone,
                        'email'     => $validated['email']   ?? $store->email,
                        'logo_url'  => $validated['logo_url'] ?? $store->logo_url,

                        'tax_enabled'             => $request->boolean('tax_enabled'),
                        'service_enabled'         => $request->boolean('service_enabled'),
                        'show_tax_on_receipt'     => $request->boolean('show_tax_on_receipt'),
                        'show_service_on_receipt' => $request->boolean('show_service_on_receipt'),
                        'show_logo_on_receipt'    => $request->boolean('show_logo_on_receipt'),
                        'show_address_on_receipt' => $request->boolean('show_address_on_receipt'),
                        'show_cashier_on_receipt' => $request->boolean('show_cashier_on_receipt'),
                        'digital_receipt_enabled' => $request->boolean('digital_receipt_enabled'),

                        'tax_rate'     => $validated['tax_rate']     ?? $store->tax_rate,
                        'service_rate' => $validated['service_rate'] ?? $store->service_rate,
                        'timezone'     => $validated['timezone']     ?? $store->timezone,
                        'currency'     => $validated['currency']     ?? $store->currency,
                        'receipt_prefix'      => $validated['receipt_prefix']       ?? $store->receipt_prefix,
                        'order_prefix'        => $validated['order_prefix']         ?? $store->order_prefix,
                        'business_date_cutoff' => $validated['business_date_cutoff'] ?? $store->business_date_cutoff,
                        'receipt_footer' => $validated['receipt_footer'] ?? $store->receipt_footer,

                        'uses_table'          => $this->resolveCapability($request, 'uses_table',          $businessType?->uses_table),
                        'uses_kitchen'        => $this->resolveCapability($request, 'uses_kitchen',        $businessType?->uses_kitchen),
                        'uses_modifier'       => $this->resolveCapability($request, 'uses_modifier',       $businessType?->uses_modifier),
                        'uses_variant'        => $this->resolveCapability($request, 'uses_variant',        $businessType?->uses_variant),
                        'uses_purchase_order' => $this->resolveCapability($request, 'uses_purchase_order', $businessType?->uses_purchase_order),
                    ]);

                    /* ---------------------------------------------------------
                     * Payment methods
                     * --------------------------------------------------------- */
                    if (!empty($validated['payment_changes'])) {
                        $changes = json_decode($validated['payment_changes'], true);

                        if (is_array($changes)) {
                            foreach ($changes as $methodId => $isActive) {
                                StorePaymentMethod::updateOrCreate(
                                    [
                                        'store_id'               => $store->id,
                                        'list_payment_method_id' => $methodId,
                                    ],
                                    ['is_active' => (bool) $isActive]
                                );

                                $paymentMethod = ListPaymentMethod::find($methodId);

                                if ($paymentMethod && $paymentMethod->code === 'qris') {
                                    StoreQrisSetting::updateOrCreate(
                                        ['store_id' => $store->id],
                                        ['is_active' => (bool) $isActive]
                                    );
                                }
                            }
                        }
                    }

                    /* ---------------------------------------------------------
                     * QRIS upload — DELEGASI ke StoreQrisService
                     * --------------------------------------------------------- */
                    if ($request->hasFile('qris_image')) {
                        $setting = $this->qrisService->saveFromImage(
                            $store,
                            $request->file('qris_image')
                        );

                        $newQrisPath = $setting->image_path;
                    } elseif ($request->boolean('remove_qris_image')) {
                        // Hapus image_path + qris_payload sekaligus
                        $this->qrisService->remove($store);
                    }
                }

                /* -------------------------------------------------------------
                 * PROFILE
                 * ------------------------------------------------------------- */
                if (!$profile) return;

                if (array_key_exists('full_name', $validated)) {
                    $profile->name = $validated['full_name'];
                }

                if (
                    $profile->is_superadmin
                    && array_key_exists('profile_email', $validated)
                ) {
                    $profile->email = $validated['profile_email'];
                }

                // Email owner boleh diubah — cek role via store_members
                if (
                    !$profile->is_superadmin
                    && $storeMember->role === 'owner'
                    && array_key_exists('profile_email', $validated)
                ) {
                    $profile->email = $validated['profile_email'];
                }

                if (array_key_exists('profile_phone', $validated)) {
                    $profile->phone = $validated['profile_phone'];
                }

                /* -------------------------------------------------------------
                 * Hapus foto profil
                 * ------------------------------------------------------------- */
                if ($request->boolean('remove_profile_photo') && $profile->profile_url) {
                    if (Storage::disk('public')->exists($profile->profile_url)) {
                        Storage::disk('public')->delete($profile->profile_url);
                    }
                    $profile->profile_url = null;
                }

                /* -------------------------------------------------------------
                 * Upload foto baru
                 * ------------------------------------------------------------- */
                if ($request->hasFile('profile_photo')) {
                    if ($profile->profile_url && Storage::disk('public')->exists($profile->profile_url)) {
                        Storage::disk('public')->delete($profile->profile_url);
                    }

                    $file = $request->file('profile_photo');

                    $profile->profile_url = $file->storeAs(
                        StoragePath::category($store, 'profiles/photo', false),
                        StoragePath::filename($profile->name . '-profile', $file->extension()),
                        'public'
                    );
                }

                /* -------------------------------------------------------------
                 * Password — owner / superadmin
                 * ------------------------------------------------------------- */
                $canChangePassword =
                    $profile->is_superadmin === true
                    || $storeMember->role === 'owner';

                if ($canChangePassword) {
                    $oldPassword = $validated['old_password'] ?? null;
                    $newPassword = $validated['new_password'] ?? null;

                    if ($oldPassword || $newPassword) {
                        if (!$oldPassword) {
                            throw ValidationException::withMessages([
                                'old_password' => 'Password lama wajib diisi.',
                            ]);
                        }

                        if (!$newPassword) {
                            throw ValidationException::withMessages([
                                'new_password' => 'Password baru wajib diisi.',
                            ]);
                        }

                        if (!Hash::check($oldPassword, $profile->password)) {
                            throw ValidationException::withMessages([
                                'old_password' => 'Password lama salah.',
                            ]);
                        }

                        $profile->password = Hash::make($newPassword);
                    }
                }

                /* -------------------------------------------------------------
                 * PIN — kasir
                 * ------------------------------------------------------------- */
                if ($storeMember->role === 'cashier') {
                    $oldPin = $validated['old_pin'] ?? null;
                    $newPin = $validated['new_pin'] ?? null;

                    if ($oldPin || $newPin) {
                        if ($storeMember->pin) {
                            if (!$oldPin) {
                                throw ValidationException::withMessages([
                                    'old_pin' => 'PIN lama wajib diisi.',
                                ]);
                            }
                            if (!Hash::check($oldPin, $storeMember->pin)) {
                                throw ValidationException::withMessages([
                                    'old_pin' => 'PIN lama salah.',
                                ]);
                            }
                        }

                        if (!$newPin) {
                            throw ValidationException::withMessages([
                                'new_pin' => 'PIN baru wajib diisi.',
                            ]);
                        }

                        if (!preg_match('/^[0-9]{6}$/', $newPin)) {
                            throw ValidationException::withMessages([
                                'new_pin' => 'PIN baru harus 6 digit angka.',
                            ]);
                        }

                        if ($newPin !== ($validated['new_pin_confirmation'] ?? null)) {
                            throw ValidationException::withMessages([
                                'new_pin_confirmation' => 'Konfirmasi PIN tidak cocok.',
                            ]);
                        }

                        $storeMember->pin = Hash::make($newPin);
                        $storeMember->save();
                    }
                }

                $profile->save();
            });

            if ($oldQrisPathToDelete) {
                Storage::disk('public')->delete($oldQrisPathToDelete);
            }
        } catch (\Throwable $e) {
            if ($newQrisPath) {
                Storage::disk('public')->delete($newQrisPath);
            }
            throw $e;
        }
    }

    /**
     * Return null  = ikut business type
     * Return false = owner mematikan (override)
     * Tidak bisa return true — karena fitur tidak boleh dinyalakan
     * kalau business type = false.
     */
    private function resolveCapability($request, string $key, ?bool $businessTypeDefault): ?bool
    {
        if (! $businessTypeDefault) {
            return null;
        }

        $value = $request->input($key);

        if (is_array($value)) {
            return in_array('1', $value, true) ? null : false;
        }

        if ($value === '0') {
            return false;
        }

        if ($value === '1') {
            return null;
        }

        return null;
    }
}
