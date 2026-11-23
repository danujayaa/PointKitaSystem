<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guard role dilakukan di controller
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],

            // PIN: wajib saat create, opsional saat update (kosong = tidak diubah)
            'pin'   => [$isUpdate ? 'nullable' : 'required', 'digits:6'],

            // Role hanya dikirim oleh owner; divalidasi ulang di controller
            'role'  => ['nullable', Rule::in(['manager', 'cashier'])],

            'employee_code' => ['nullable', 'string', 'max:50'],
            'job_title'     => ['nullable', 'string', 'max:100'],
            'can_login_pos' => ['nullable', 'boolean'],

            'page_ids'   => ['array'],
            'page_ids.*' => ['uuid', 'exists:pages,id'],

            // Permissions (action sensitif)
            'permissions'   => ['array'],
            'permissions.*' => ['string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'pin.required' => 'PIN wajib diisi saat menambah karyawan.',
            'pin.digits'   => 'PIN harus terdiri dari 6 digit angka.',
        ];
    }
}