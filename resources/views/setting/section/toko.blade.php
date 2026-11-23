<section id="s-toko" class="hidden space-y-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold text-ink-main sm:text-lg">Informasi Toko</h2>
            <p class="mt-1 text-sm leading-6 text-ink-muted">
                Data ini akan muncul di struk dan laporan bisnis Anda.
            </p>
        </div>

        @if ($store?->store_code)
            <span
                class="inline-flex w-fit items-center gap-1.5 rounded-full border border-surface-border bg-surface-container px-3 py-1.5 text-xs font-semibold text-ink-main">
                <span class="text-ink-muted">KODE TOKO </span>
                {{ $store->store_code }}
            </span>
        @endif
    </div>

    {{-- Logo Toko --}}
    <div class="flex flex-col gap-4 rounded-xl border border-surface-border p-4 sm:flex-row sm:items-center">
        <div id="logoPreviewWrapper"
            class="relative flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-surface-border bg-surface-container">
            @if ($store?->logo_url)
                <img src="{{ asset('storage/' . $store->logo_url) }}" alt="Logo toko" id="logoPreview"
                    class="h-full w-full object-cover">

                <span id="logoInitial" class="hidden text-xl font-bold text-ink-muted">
                    {{ collect(explode(' ', $store?->name ?? 'Point Kita'))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                </span>
            @else
                <span id="logoInitial" class="text-xl font-bold text-ink-muted">
                    {{ collect(explode(' ', $store?->name ?? 'Point Kita'))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                </span>
                <img id="logoPreview" alt="Preview logo" class="hidden h-full w-full object-cover">
            @endif

            <button type="button" id="logoCameraBtn" onclick="document.getElementById('logoInput').click()"
                aria-label="Tambah logo toko"
                class="{{ $store?->logo_url ? 'hidden' : 'flex' }} absolute bottom-1 right-1 h-8 w-8 items-center justify-center rounded-full bg-brand-800 text-white shadow transition hover:bg-brand-900">
                <span class="material-symbols-outlined text-lg">photo_camera</span>
            </button>
        </div>

        <div class="min-w-0 flex-1">
            <h3 class="text-sm font-semibold text-ink-main">Logo Toko</h3>
            <p class="mt-1 text-xs leading-5 text-ink-muted">
                Gunakan gambar JPG, JPEG, atau PNG. Maksimal 2 MB.
            </p>

            <input type="file" name="logo" id="logoInput" accept="image/jpeg,image/png,image/jpg" class="hidden">
            <input type="hidden" name="remove_logo_photo" id="removeLogoPhoto" value="0">

            <div class="mt-3 flex flex-wrap gap-2">
                <button type="button" id="changeLogoBtn" onclick="document.getElementById('logoInput').click()"
                    class="{{ $store?->logo_url ? '' : 'hidden' }} inline-flex min-h-9 items-center gap-2 rounded-lg border border-surface-border px-3 py-2 text-xs font-semibold text-ink-main transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-base">upload</span>
                    Ubah Logo
                </button>

                <button type="button" id="removeLogoBtn" onclick="removeLogo()"
                    class="{{ $store?->logo_url ? '' : 'hidden' }} inline-flex min-h-9 items-center gap-2 rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                    <span class="material-symbols-outlined text-base">delete</span>
                    Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- Data Toko --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="storeName" class="mb-2 block text-sm font-semibold text-ink-main">Nama Toko</label>
            <input id="storeName" type="text" name="name" value="{{ old('name', $store?->name ?? '') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            <p class="mt-1.5 text-xs text-ink-muted">Nama ini akan tercetak di struk.</p>
        </div>

        <div>
            <label for="businessType" class="mb-2 block text-sm font-semibold text-ink-main">Jenis Usaha</label>
            <input id="businessType" type="text" value="{{ $store?->businessType?->name ?? '' }}" readonly
                class="w-full rounded-lg border border-surface-border bg-surface-container px-3.5 py-3 text-sm text-ink-muted outline-none">
        </div>

        <div class="sm:col-span-2">
            <label for="storeAddress" class="mb-2 block text-sm font-semibold text-ink-main">Alamat Toko</label>
            <textarea id="storeAddress" name="address" rows="3" placeholder="Jl. Contoh No. 1, Kota..."
                class="w-full resize-y rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">{{ old('address', $store?->address ?? '') }}</textarea>
        </div>

        <div>
            <label for="storePhone" class="mb-2 block text-sm font-semibold text-ink-main">No. Telepon</label>
            <input id="storePhone" type="text" name="phone" value="{{ old('phone', $store?->phone ?? '') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
        </div>

        <div>
            <label for="storeEmail" class="mb-2 block text-sm font-semibold text-ink-main">Email Toko</label>
            <input id="storeEmail" type="email" name="email" value="{{ old('email', $store?->email ?? '') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('logoInput');
        const preview = document.getElementById('logoPreview');
        const initial = document.getElementById('logoInitial');
        const removeInput = document.getElementById('removeLogoPhoto');
        const removeButton = document.getElementById('removeLogoBtn');
        const cameraButton = document.getElementById('logoCameraBtn');
        const changeButton = document.getElementById('changeLogoBtn');

        if (!input || !preview) return;

        input.addEventListener('change', function() {
            const file = this.files?.[0];
            if (!file) return;

            if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
                showToast({
                    type: 'error',
                    title: 'Format Gambar Salah',
                    message: 'Format gambar harus PNG, JPG, JPEG, atau WEBP.',
                });
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                showToast({
                    type: 'error',
                    title: 'Ukuran Gambar Terlalu Besar',
                    message: 'Ukuran gambar maksimal 2 MB.',
                });
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = event => {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                initial?.classList.add('hidden');
                cameraButton?.classList.add('hidden');
                changeButton?.classList.remove('hidden');
                removeButton?.classList.remove('hidden');

                if (removeInput) removeInput.value = '0';
                showSave();
            };

            reader.readAsDataURL(file);
        });

        window.removeLogo = function() {
            input.value = '';
            if (removeInput) removeInput.value = '1';

            preview.src = '';
            preview.classList.add('hidden');
            initial?.classList.remove('hidden');
            cameraButton?.classList.remove('hidden');
            changeButton?.classList.add('hidden');
            removeButton?.classList.add('hidden');

            showSave();
        };
    });
</script>
