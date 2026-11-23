@php
    $isEdit = isset($supplier);
    $action = $isEdit ? route('supplier.update', $supplier->id) : route('supplier.store');
@endphp

<div class="flex min-h-0 flex-1 flex-col">
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="6" width="14" height="10" rx="1" />
                    <path d="M15 9h4l3 3v4h-7V9z" />
                    <circle cx="6" cy="18" r="2" />
                    <circle cx="18" cy="18" r="2" />
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-ink-main">
                    {{ $isEdit ? 'Edit Supplier' : 'Tambah Supplier' }}
                </h2>
                <p class="mt-0.5 text-xs text-ink-muted">Lengkapi informasi supplier.</p>
            </div>
        </div>

        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form data-confirm="{{ $isEdit ? 'Simpan perubahan supplier ini?' : 'Tambahkan supplier ini?' }}"
        method="POST" action="{{ $action }}" class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="supplier_field_name" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Nama Supplier <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" id="supplier_field_name" required maxlength="255"
                    value="{{ old('name', $supplier->name ?? '') }}"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                    placeholder="Contoh: PT Sumber Makmur">
            </div>

            <div>
                <label for="supplier_field_contact_person" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Kontak Person <span class="font-normal text-ink-subtle">(opsional)</span>
                </label>
                <input type="text" name="contact_person" id="supplier_field_contact_person" maxlength="255"
                    value="{{ old('contact_person', $supplier->contact_person ?? '') }}"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                    placeholder="Contoh: Budi">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="supplier_field_phone" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Telepon
                    </label>
                    <input type="text" name="phone" id="supplier_field_phone" maxlength="30"
                        value="{{ old('phone', $supplier->phone ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="08xx">
                </div>

                <div>
                    <label for="supplier_field_email" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Email
                    </label>
                    <input type="email" name="email" id="supplier_field_email" maxlength="255"
                        value="{{ old('email', $supplier->email ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="email@example.com">
                </div>
            </div>

            <div>
                <label for="supplier_field_address" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Alamat
                </label>
                <textarea name="address" id="supplier_field_address" rows="3" maxlength="1000"
                    value="{{ old('address', $supplier->address ?? '') }}"
                    class="w-full resize-y rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                    placeholder="Alamat lengkap supplier"></textarea>
            </div>
        </div>

        <div
            class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-4 py-2 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                Batal
            </button>
            <button type="submit"
                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-800 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-900">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
