<section id="s-profil" class="hidden space-y-6">
    <div>
        <h2 class="text-base font-bold text-ink-main sm:text-lg">Profil Saya</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">Informasi akun pribadi.</p>
    </div>

    {{-- Foto Profil --}}
    <div class="flex flex-col gap-4 rounded-xl border border-surface-border p-4 sm:flex-row sm:items-center">
        <div id="profilePreviewWrapper"
            class="relative flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full border border-surface-border bg-surface-container">
            @if ($profile?->profile_url)
                <img src="{{ asset('storage/' . $profile->profile_url) }}" id="profilePreview" alt="Foto profil"
                    class="h-full w-full object-cover">

                <span id="profileInitial" class="hidden text-xl font-bold text-ink-muted">
                    {{ collect(explode(' ', $profile?->name ?? 'User'))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                </span>
            @else
                <span id="profileInitial" class="text-xl font-bold text-ink-muted">
                    {{ collect(explode(' ', $profile?->name ?? 'User'))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                </span>
                <img id="profilePreview" alt="Preview foto profil" class="hidden h-full w-full object-cover">
            @endif

            <button type="button" id="profileCameraBtn" onclick="document.getElementById('profileInput').click()"
                aria-label="Tambah foto profil"
                class="{{ $profile?->profile_url ? 'hidden' : 'flex' }} absolute bottom-0 right-0 h-8 w-8 items-center justify-center rounded-full bg-brand-800 text-white shadow transition hover:bg-brand-900">
                <span class="material-symbols-outlined text-lg">photo_camera</span>
            </button>
        </div>

        <div class="min-w-0 flex-1">
            <h3 class="text-sm font-semibold text-ink-main">Foto Profil</h3>
            <p class="mt-1 text-xs leading-5 text-ink-muted">Gunakan foto JPG, JPEG, atau PNG. Maksimal 2 MB.</p>

            <input type="file" name="profile_photo" id="profileInput" accept="image/jpeg,image/png,image/jpg"
                class="hidden">
            <input type="hidden" name="remove_profile_photo" id="removeProfilePhoto" value="0">

            <div class="mt-3 flex flex-wrap gap-2">
                <button type="button" id="changeProfileBtn" onclick="document.getElementById('profileInput').click()"
                    class="{{ $profile?->profile_url ? '' : 'hidden' }} inline-flex min-h-9 items-center gap-2 rounded-lg border border-surface-border px-3 py-2 text-xs font-semibold text-ink-main transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-base">upload</span>
                    Ubah Foto
                </button>

                <button type="button" id="removeProfileBtn" onclick="removeProfile()"
                    class="{{ $profile?->profile_url ? '' : 'hidden' }} inline-flex min-h-9 items-center gap-2 rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                    <span class="material-symbols-outlined text-base">delete</span>
                    Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- Informasi Profil --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="fullName" class="mb-2 block text-sm font-semibold text-ink-main">Nama Lengkap</label>
            <input id="fullName" type="text" name="full_name" value="{{ old('full_name', $profile?->name ?? '') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
        </div>

        <div>
            <label for="profileRole" class="mb-2 block text-sm font-semibold text-ink-main">Role</label>
            <input id="profileRole" type="text"
                value="{{ match ($userRole) {
                    'owner' => 'Pemilik Usaha',
                    'cashier' => 'Kasir',
                    'superadmin' => 'Superadmin',
                    default => ucfirst($userRole ?? ''),
                } }}"
                disabled
                class="w-full rounded-lg border border-surface-border bg-surface-container px-3.5 py-3 text-sm text-ink-muted outline-none">
        </div>

        @if ($canManageStore)
            <div>
                <label for="profileEmail" class="mb-2 block text-sm font-semibold text-ink-main">Email</label>
                <input id="profileEmail" type="email" name="profile_email"
                    value="{{ old('profile_email', $profile?->email ?? '') }}"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </div>
        @endif

        <div>
            <label for="profilePhone" class="mb-2 block text-sm font-semibold text-ink-main">No. HP</label>
            <input id="profilePhone" type="text" name="profile_phone"
                value="{{ old('profile_phone', $profile?->phone ?? '') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
        </div>
    </div>


    @if ($userRole === 'cashier')
        {{-- UBAH PIN KASIR --}}
        <div class="border-t border-surface-border pt-6">
            <h3 class="text-sm font-bold text-ink-main">Ubah PIN</h3>
            <p class="mt-1 text-xs leading-5 text-ink-muted">
                Gunakan PIN untuk mengakses aktivitas kasir. Masukkan PIN lama sebelum menggantinya.
            </p>
        </div>

        <div>
            <label for="old_pin" class="mb-2 block text-sm font-semibold text-ink-main">
                PIN Lama
            </label>
            <input id="old_pin" type="password" name="old_pin" inputmode="numeric" pattern="[0-9]*" maxlength="6"
                autocomplete="current-password" placeholder="Masukkan PIN lama"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100 sm:max-w-sm">
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="new_pin" class="mb-2 block text-sm font-semibold text-ink-main">
                    PIN Baru
                </label>
                <input id="new_pin" type="password" name="new_pin" inputmode="numeric" pattern="[0-9]*" maxlength="6"
                    autocomplete="new-password" placeholder="Masukkan PIN baru"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <p class="mt-1.5 text-xs text-ink-muted">Gunakan 6 digit angka.</p>
            </div>

            <div>
                <label for="new_pin_confirmation" class="mb-2 block text-sm font-semibold text-ink-main">
                    Konfirmasi PIN Baru
                </label>
                <input id="new_pin_confirmation" type="password" name="new_pin_confirmation" inputmode="numeric"
                    pattern="[0-9]*" maxlength="6" autocomplete="new-password" placeholder="Ulangi PIN baru"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </div>
        </div>
    @else
        {{-- UBAH KATA SANDI OWNER / SUPERADMIN --}}
        <div class="border-t border-surface-border pt-6">
            <h3 class="text-sm font-bold text-ink-main">Ubah Kata Sandi</h3>
            <p class="mt-1 text-xs text-ink-muted">
                Kosongkan jika tidak ingin mengubah kata sandi.
            </p>
        </div>

        <div>
            <label for="oldPassword" class="mb-2 block text-sm font-semibold text-ink-main">
                Kata Sandi Lama
            </label>
            <input id="oldPassword" type="password" name="old_password" autocomplete="current-password"
                placeholder="Masukkan kata sandi lama"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="newPassword" class="mb-2 block text-sm font-semibold text-ink-main">
                    Kata Sandi Baru
                </label>
                <input id="newPassword" type="password" name="new_password" autocomplete="new-password"
                    placeholder="Masukkan kata sandi baru"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="newPasswordConfirmation" class="mb-2 block text-sm font-semibold text-ink-main">
                    Konfirmasi Kata Sandi
                </label>
                <input id="newPasswordConfirmation" type="password" name="new_password_confirmation"
                    autocomplete="new-password" placeholder="Ulangi kata sandi baru"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </div>
        </div>
    @endif
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('profileInput');
        const preview = document.getElementById('profilePreview');
        const initial = document.getElementById('profileInitial');
        const removeInput = document.getElementById('removeProfilePhoto');
        const removeButton = document.getElementById('removeProfileBtn');
        const cameraButton = document.getElementById('profileCameraBtn');
        const changeButton = document.getElementById('changeProfileBtn');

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

        window.removeProfile = function() {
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

        ['old_pin', 'new_pin', 'new_pin_confirmation'].forEach(id => {
            const input = document.getElementById(id);

            if (!input) return;

            input.addEventListener('input', function() {
                const sanitized = this.value.replace(/\D/g, '').slice(0, 6);

                if (this.value !== sanitized) {
                    this.value = sanitized;
                }
            });
        });
    });
</script>
