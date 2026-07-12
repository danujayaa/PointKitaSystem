<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ── Store info ──
            'name'                    => ['nullable', 'string', 'max:120'],
            'business_type'           => ['nullable', 'string', 'max:60'],
            'address'                 => ['nullable', 'string', 'max:500'],
            'phone'                   => ['nullable', 'string', 'max:20'],
            'email'                   => ['nullable', 'email', 'max:120'],
            'website'                 => ['nullable', 'string', 'max:255'],
            'logo'                    => ['nullable', 'image', 'max:2048'],

            // ── Pajak & biaya ──
            'tax_enabled'             => ['nullable', 'boolean'],
            'tax_rate'                => ['nullable', 'numeric', 'min:0', 'max:100'],
            'show_tax_on_receipt'     => ['nullable', 'boolean'],
            'service_enabled'         => ['nullable', 'boolean'],
            'service_rate'            => ['nullable', 'numeric', 'min:0', 'max:100'],
            'show_service_on_receipt' => ['nullable', 'boolean'],

            // ── Struk ──
            'receipt_footer'          => ['nullable', 'string', 'max:300'],

            // ── Payment methods ──
            'payment_changes'         => ['nullable', 'string',],

            // ── Profile ──
            'full_name'               => ['nullable', 'string', 'max:120'],
            'profile_photo'           => ['nullable', 'image', 'max:2048'],
            'profile_email'           => ['nullable', 'email', 'max:120'],
            'profile_phone'           => ['nullable', 'string', 'max:20'],

            // ── Password ──
            'old_password'            => ['nullable', 'string'],
            'new_password'            => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email'            => 'Format email toko tidak valid.',
            'profile_email.email'    => 'Format email profil tidak valid.',
            'tax_rate.max'           => 'Pajak maksimal 100%.',
            'new_password.min'       => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'logo.image'             => 'Logo harus berupa gambar.',
            'logo.max'               => 'Ukuran logo maksimal 2MB.',
        ];
    }

    // Konversi checkbox boolean sebelum validasi
    protected function prepareForValidation(): void
    {
        $this->merge([
            'tax_enabled'             => $this->boolean('tax_enabled'),
            'service_enabled'         => $this->boolean('service_enabled'),
            'show_tax_on_receipt'     => $this->boolean('show_tax_on_receipt'),
            'show_service_on_receipt' => $this->boolean('show_service_on_receipt'),
        ]);
    }
}
