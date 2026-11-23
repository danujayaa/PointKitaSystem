<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | STORE
            |--------------------------------------------------------------------------
            */
            'name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],

            'tax_enabled' => ['nullable', 'boolean'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],

            'service_enabled' => ['nullable', 'boolean'],
            'service_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],

            'show_tax_on_receipt' => ['nullable', 'boolean'],
            'show_service_on_receipt' => ['nullable', 'boolean'],
            'show_logo_on_receipt' => ['nullable', 'boolean'],
            'show_address_on_receipt' => ['nullable', 'boolean'],
            'show_cashier_on_receipt' => ['nullable', 'boolean'],
            'uses_table'          => ['nullable', 'boolean'],
            'uses_kitchen'        => ['nullable', 'boolean'],
            'uses_modifier'       => ['nullable', 'boolean'],
            'uses_variant'        => ['nullable', 'boolean'],
            'uses_purchase_order' => ['nullable', 'boolean'],
            'digital_receipt_enabled' => ['nullable', 'boolean'],

            'timezone' => ['nullable', 'string', 'max:100'],
            'currency' => ['nullable', 'string', 'max:10'],
            'business_date_cutoff' => ['nullable', 'date_format:H:i'],
            'receipt_prefix'       => ['nullable', 'string', 'max:10'],
            'order_prefix'         => ['nullable', 'string', 'max:10'],
            'receipt_footer' => ['nullable', 'string', 'max:1000'],
            'logo_url' => ['nullable', 'string', 'max:255'],

            'payment_changes' => ['nullable', 'string'],

            /*
            |--------------------------------------------------------------------------
            | PROFILE
            |--------------------------------------------------------------------------
            */
            'full_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'profile_email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore(auth()->id()),
            ],

            'profile_phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'remove_profile_photo' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | PASSWORD
            |--------------------------------------------------------------------------
            */
            'old_password' => [
                'nullable',
                'string',
            ],

            'new_password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'new_password_confirmation' => [
                'nullable',
                'string',
            ],

            'old_pin' => [
                'nullable',
                'string',
                'regex:/^[0-9]{6}$/',
            ],

            'new_pin' => [
                'nullable',
                'string',
                'regex:/^[0-9]{6}$/',
            ],

            'new_pin_confirmation' => [
                'nullable',
                'same:new_pin',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'profile_email.email' =>
            'Format email tidak valid.',

            'profile_email.unique' =>
            'Email sudah digunakan oleh pengguna lain.',

            'profile_photo.image' =>
            'File harus berupa gambar.',

            'profile_photo.mimes' =>
            'Foto harus berformat JPG, JPEG, atau PNG.',

            'profile_photo.max' =>
            'Ukuran foto maksimal 2 MB.',

            'new_password.min' =>
            'Password baru minimal 8 karakter.',

            'new_password.confirmed' =>
            'Konfirmasi password baru tidak sama.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Log::warning('SettingRequest validation failed', [
            'errors' => $validator->errors()->toArray(),
            'input'  => $this->except(['old_password', 'new_password', 'new_password_confirmation', 'old_pin', 'new_pin', 'new_pin_confirmation']),
        ]);

        parent::failedValidation($validator);
    }
}
