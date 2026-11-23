<section id="s-bayar" class="hidden space-y-6">
    <div>
        <h2 class="text-base font-bold text-ink-main sm:text-lg">Metode Pembayaran</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">
            Pilih metode yang tersedia di kasir Anda.
        </p>
    </div>

    <input type="hidden" id="paymentChanges" name="payment_changes" value="{}">

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($paymentMethods as $method)
            <button type="button"
                class="method-card group relative rounded-xl border p-4 text-left transition
                    {{ $method->store_is_active
                        ? 'active border-brand-600 bg-brand-50 ring-1 ring-brand-200'
                        : 'border-surface-border bg-surface-card hover:border-brand-300 hover:bg-surface-container' }}"
                data-method-card onclick="toggleMethod(this)">
                <input type="checkbox" hidden data-id="{{ $method->id }}" data-code="{{ $method->code }}"
                    data-initial="{{ $method->store_is_active ? '1' : '0' }}"
                    {{ $method->store_is_active ? 'checked' : '' }}>

                <div class="flex items-start justify-between gap-3">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-lg
                        {{ $method->store_is_active ? 'bg-brand-800 text-white' : 'bg-surface-container text-ink-muted' }}">
                        @switch($method->code)
                            @case('cash')
                                <span class="material-symbols-outlined">payments</span>
                            @break

                            @case('qris')
                                <span class="material-symbols-outlined">qr_code_2</span>
                            @break

                            @case('transfer')
                                <span class="material-symbols-outlined">account_balance</span>
                            @break

                            @case('card')
                                <span class="material-symbols-outlined">credit_card</span>
                            @break

                            @case('ewallet')
                                <span class="material-symbols-outlined">account_balance_wallet</span>
                            @break

                            @default
                                <span class="material-symbols-outlined">payments</span>
                        @endswitch
                    </span>

                    <span data-method-check
                        class="flex h-5 w-5 items-center justify-center rounded-full border
                        {{ $method->store_is_active ? 'border-brand-800 bg-brand-800 text-white' : 'border-surface-border text-transparent' }}">
                        @if ($method->store_is_active)
                            <span class="material-symbols-outlined text-sm">check</span>
                        @endif
                    </span>
                </div>

                <p class="mt-4 text-sm font-bold text-ink-main">{{ $method->name }}</p>
                <p class="mt-1 text-xs text-ink-muted">
                    {{ ucfirst(str_replace('_', ' ', $method->code)) }}
                </p>
            </button>
        @endforeach
    </div>

    {{-- Upload QRIS --}}
    <div id="qrisUploadPanel"
        class="{{ $paymentMethods->contains(fn($method) => $method->code === 'qris' && $method->store_is_active) ? '' : 'hidden' }} overflow-hidden rounded-xl border border-surface-border">

        <div class="flex items-start justify-between gap-4 border-b border-surface-border p-4 sm:p-5">
            <div>
                <h3 class="text-sm font-bold text-ink-main">Gambar QRIS</h3>
                <p class="mt-1 text-xs leading-5 text-ink-muted">
                    Unggah QRIS statis milik toko untuk ditampilkan saat checkout.
                </p>
            </div>
            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-800">QRIS</span>
        </div>

        <div class="grid grid-cols-1 gap-5 p-4 sm:p-5 md:grid-cols-[180px_minmax(0,1fr)]">
            <div id="qrisPreviewBox"
                class="flex min-h-44 items-center justify-center overflow-hidden rounded-xl border border-dashed border-surface-border bg-surface-container p-3">
                <div id="qrisEmpty"
                    class="{{ $qrisSetting?->image_path ? 'hidden' : 'flex' }} flex-col items-center gap-2 text-center text-ink-muted">
                    <span class="material-symbols-outlined text-4xl">qr_code_2</span>
                    <span class="text-xs">Belum ada gambar QRIS</span>
                </div>

                <img src="{{ $qrisSetting?->image_path ? asset('storage/' . $qrisSetting->image_path) : '' }}"
                    id="qrisPreview" alt="Preview QRIS toko"
                    class="{{ $qrisSetting?->image_path ? '' : 'hidden' }} max-h-56 w-full object-contain">
            </div>

            <div class="min-w-0">
                <h4 id="qrisUploadTitle" class="text-sm font-semibold text-ink-main">
                    {{ $qrisSetting?->image_path ? 'QRIS sudah diunggah' : 'Unggah QRIS toko Anda' }}
                </h4>

                <p class="mt-1 text-xs leading-5 text-ink-muted">
                    Gunakan gambar asli dari GoPay Merchant atau aplikasi merchant lainnya.
                    Pastikan kode QR terlihat jelas dan dapat dipindai.
                </p>

                <input type="file" name="qris_image" id="qrisImageInput" accept="image/png,image/jpeg,image/webp"
                    class="hidden">

                <input type="hidden" name="remove_qris_image" id="removeQrisImage" value="0">

                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button" id="uploadQrisBtn"
                        onclick="document.getElementById('qrisImageInput').click()"
                        class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-900">
                        <span class="material-symbols-outlined text-base">upload</span>
                        {{ $qrisSetting?->image_path ? 'Ganti Gambar' : 'Pilih Gambar' }}
                    </button>

                    <button type="button" id="removeQrisBtn" onclick="removeQrisImage()"
                        class="{{ $qrisSetting?->image_path ? '' : 'hidden' }} inline-flex min-h-10 items-center gap-2 rounded-lg border border-red-200 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                        <span class="material-symbols-outlined text-base">delete</span>
                        Hapus
                    </button>
                </div>

                <p class="mt-3 text-xs text-ink-muted">
                    Format PNG, JPG, JPEG, atau WEBP. Maksimal 2 MB.
                </p>
                <p id="qrisFileName" class="mt-1 break-all text-xs font-medium text-ink-main"></p>
            </div>
        </div>
    </div>
</section>
<script>
    const paymentChanges = {};

    function toggleMethod(card) {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (!checkbox) return;

        checkbox.checked = !checkbox.checked;

        const active = checkbox.checked;
        const check = card.querySelector('[data-method-check]');
        const icon = card.querySelector('.material-symbols-outlined');

        card.classList.toggle('active', active);
        card.classList.toggle('border-brand-600', active);
        card.classList.toggle('bg-brand-50', active);
        card.classList.toggle('ring-1', active);
        card.classList.toggle('ring-brand-200', active);

        card.classList.toggle('border-surface-border', !active);
        card.classList.toggle('bg-surface-card', !active);

        if (check) {
            check.classList.toggle('border-brand-800', active);
            check.classList.toggle('bg-brand-800', active);
            check.classList.toggle('text-white', active);
            check.classList.toggle('border-surface-border', !active);
            check.innerHTML = active ?
                '<span class="material-symbols-outlined text-sm">check</span>' :
                '';
        }

        if (icon) {
            icon.closest('span')?.classList.toggle('bg-brand-800', active);
            icon.closest('span')?.classList.toggle('text-white', active);
            icon.closest('span')?.classList.toggle('bg-surface-container', !active);
            icon.closest('span')?.classList.toggle('text-ink-muted', !active);
        }

        const id = checkbox.dataset.id;
        const initial = checkbox.dataset.initial === '1';

        if (active !== initial) {
            paymentChanges[id] = active;
        } else {
            delete paymentChanges[id];
        }

        const changesInput = document.getElementById('paymentChanges');
        if (changesInput) changesInput.value = JSON.stringify(paymentChanges);

        syncQrisUploadVisibility();
        showSave();
    }

    function syncQrisUploadVisibility() {
        const panel = document.getElementById('qrisUploadPanel');
        const checkbox = document.querySelector('.method-card input[data-code="qris"]');

        if (!panel) return;
        panel.classList.toggle('hidden', !checkbox?.checked);
    }

    document.addEventListener('DOMContentLoaded', syncQrisUploadVisibility);

    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('qrisImageInput');
        const preview = document.getElementById('qrisPreview');
        const empty = document.getElementById('qrisEmpty');
        const fileName = document.getElementById('qrisFileName');
        const uploadButton = document.getElementById('uploadQrisBtn');
        const removeButton = document.getElementById('removeQrisBtn');
        const removeInput = document.getElementById('removeQrisImage');
        const uploadTitle = document.getElementById('qrisUploadTitle');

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
                empty?.classList.add('hidden');
                removeButton?.classList.remove('hidden');

                if (uploadButton) uploadButton.innerHTML =
                    '<span class="material-symbols-outlined text-base">upload</span> Ganti Gambar';

                if (uploadTitle) uploadTitle.textContent = 'QRIS siap disimpan';
                if (fileName) fileName.textContent = file.name;
                if (removeInput) removeInput.value = '0';

                showSave();
            };

            reader.readAsDataURL(file);
        });

        window.removeQrisImage = function() {
            input.value = '';
            if (removeInput) removeInput.value = '1';

            preview.src = '';
            preview.classList.add('hidden');
            empty?.classList.remove('hidden');
            removeButton?.classList.add('hidden');

            if (uploadButton) uploadButton.innerHTML =
                '<span class="material-symbols-outlined text-base">upload</span> Pilih Gambar';

            if (uploadTitle) uploadTitle.textContent = 'Unggah QRIS toko Anda';
            if (fileName) fileName.textContent = '';

            showSave();
        };
    });
</script>
