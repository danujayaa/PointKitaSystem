
<div
    id="guideModalOverlay"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-gray-950/50 p-3 backdrop-blur-sm sm:p-6"
    onclick="closeGuideModal()"
>
    <div
        class="my-auto flex max-h-[calc(100vh-1.5rem)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-2xl sm:max-h-[calc(100vh-3rem)]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
        onclick="event.stopPropagation()"
    >
        {{-- MODAL HEADER --}}
        <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 3h10l4 4v14H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                        <path d="M14 3v5h5M8 12h8M8 16h6"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 id="modalTitle" class="font-semibold text-ink-main">
                        Tambah Panduan
                    </h2>
                    <p class="mt-0.5 text-xs text-ink-muted">
                        Isi informasi panduan yang akan ditampilkan.
                    </p>
                </div>
            </div>

            <button
                type="button"
                onclick="closeGuideModal()"
                title="Tutup"
                aria-label="Tutup modal"
                class="ml-3 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-200"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        {{-- FORM --}}
        <form
            id="guideForm"
            method="POST"
            enctype="multipart/form-data"
            class="flex min-h-0 flex-1 flex-col"
            onclick="event.stopPropagation()"
        >
            @csrf

            <input type="hidden" name="_method" id="guideFormMethod" value="POST">

            {{-- Nilai jenis dikirim oleh select field_type di bawah. --}}
            <input type="hidden" id="guideType" value="article">

            <div class="min-h-0 flex-1 space-y-5 overflow-y-auto px-5 py-5 sm:px-6">

                {{-- JENIS PANDUAN --}}
                <div class="space-y-1.5">
                    <label for="field_type" class="block text-sm font-medium text-ink-main">
                        Jenis Panduan <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="type"
                        id="field_type"
                        required
                        onchange="changeGuideType()"
                        class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-100"
                    >
                        <option value="article">Artikel</option>
                        <option value="video">Video Tutorial</option>
                    </select>

                    @error('type')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- JUDUL --}}
                <div class="space-y-1.5">
                    <label for="field_title" class="block text-sm font-medium text-ink-main">
                        Judul <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="field_title"
                        value="{{ old('title') }}"
                        required
                        maxlength="255"
                        placeholder="Masukkan judul panduan"
                        class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('title') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                    >

                    @error('title')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ARTICLE FIELDS --}}
                <div id="articleFields" class="space-y-1.5">
                    <label for="field_content" class="block text-sm font-medium text-ink-main">
                        Isi Artikel <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        name="content"
                        id="field_content"
                        rows="8"
                        placeholder="Tulis isi panduan secara lengkap..."
                        class="w-full resize-y rounded-xl border border-surface-border bg-surface-card px-3.5 py-3 text-sm leading-6 text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('content') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                    >{{ old('content') }}</textarea>

                    @error('content')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- VIDEO FIELDS --}}
                <div id="videoFields" class="hidden space-y-5">

                    {{-- KATEGORI --}}
                    <div class="space-y-1.5">
                        <label for="field_category" class="block text-sm font-medium text-ink-main">
                            Kategori
                        </label>

                        <input
                            type="text"
                            name="category"
                            id="field_category"
                            value="{{ old('category') }}"
                            placeholder="Contoh: Kasir, Produk, Laporan"
                            class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('category') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                        >

                        @error('category')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- URL VIDEO --}}
                    <div class="space-y-1.5">
                        <label for="field_video_url" class="block text-sm font-medium text-ink-main">
                            URL Video <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="url"
                            name="video_url"
                            id="field_video_url"
                            value="{{ old('video_url') }}"
                            placeholder="https://www.youtube.com/..."
                            class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('video_url') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                        >

                        @error('video_url')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- DURASI DAN NOMOR URUT --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="field_duration" class="block text-sm font-medium text-ink-main">
                                Durasi (detik)
                            </label>

                            <input
                                type="number"
                                name="duration"
                                id="field_duration"
                                min="0"
                                value="{{ old('duration', 0) }}"
                                placeholder="0"
                                class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('duration') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                            >

                            @error('duration')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="field_sort_order" class="block text-sm font-medium text-ink-main">
                                Nomor Urut
                            </label>

                            <input
                                type="number"
                                name="sort_order"
                                id="field_sort_order"
                                min="0"
                                value="{{ old('sort_order', 0) }}"
                                class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-100 @error('sort_order') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                            >

                            @error('sort_order')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- THUMBNAIL --}}
                    <div class="space-y-1.5">
                        <label for="field_thumbnail" class="block text-sm font-medium text-ink-main">
                            Thumbnail
                        </label>

                        <input
                            type="file"
                            name="thumbnail"
                            id="field_thumbnail"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full cursor-pointer rounded-xl border border-surface-border bg-surface-card text-sm text-ink-muted file:mr-4 file:border-0 file:border-r file:border-surface-border file:bg-surface-ivory file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-ink-main hover:file:bg-brand-50 @error('thumbnail') border-red-400 @enderror"
                        >

                        <p class="text-xs leading-5 text-ink-subtle">
                            Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                        </p>

                        @error('thumbnail')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- MODAL FOOTER --}}
            <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-card px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                <button
                    type="button"
                    onclick="closeGuideModal()"
                    class="inline-flex items-center justify-center rounded-xl border border-surface-border px-4 py-2.5 text-sm font-medium text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-200"
                >
                    Batal
                </button>

                <button
                    type="button"
                    id="btnGuideSimpan"
                    onclick="submitGuideForm()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-800 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 3h12l4 4v14H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                        <path d="M17 21v-8H7v8M7 3v5h9"/>
                    </svg>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function closeGuideModal() {
        const overlay = document.getElementById('guideModalOverlay');
        if (!overlay) return;

        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    }

    function clearFormErrors(form) {
        if (!form) return;

        form.querySelectorAll('.js-field-error').forEach(element => {
            element.remove();
        });

        form.querySelectorAll('.is-error').forEach(element => {
            element.classList.remove('is-error');
        });

        form.querySelectorAll('[aria-invalid="true"]').forEach(element => {
            element.removeAttribute('aria-invalid');
        });
    }

    function showFieldError(input, message) {
        if (!input) return;

        input.classList.add('is-error');
        input.setAttribute('aria-invalid', 'true');

        const group = input.closest('.space-y-1\\.5') || input.parentElement;
        if (!group) return;

        let error = group.querySelector('.js-field-error');

        if (!error) {
            error = document.createElement('p');
            error.className = 'js-field-error text-xs text-red-600';
            input.insertAdjacentElement('afterend', error);
        }

        error.textContent = message;
    }

    function validateGuideForm() {
        const form = document.getElementById('guideForm');
        if (!form) return false;

        clearFormErrors(form);

        let valid = true;
        const type = document.getElementById('field_type').value;
        const title = document.getElementById('field_title');

        if (!title.value.trim()) {
            showFieldError(title, 'Judul wajib diisi.');
            valid = false;
        }

        if (type === 'article') {
            const content = document.getElementById('field_content');

            if (!content.value.trim()) {
                showFieldError(content, 'Isi artikel wajib diisi.');
                valid = false;
            }
        } else {
            const videoUrl = document.getElementById('field_video_url');

            if (!videoUrl.value.trim()) {
                showFieldError(videoUrl, 'URL video wajib diisi.');
                valid = false;
            } else if (!videoUrl.checkValidity()) {
                showFieldError(videoUrl, 'Masukkan URL video yang valid.');
                valid = false;
            }
        }

        if (!valid) {
            form.querySelector('[aria-invalid="true"]')?.focus();
        }

        return valid;
    }

    function submitGuideForm() {
        const form = document.getElementById('guideForm');
        const button = document.getElementById('btnGuideSimpan');

        if (!form || !button || !validateGuideForm()) return;

        if (!form.reportValidity()) return;

        button.disabled = true;
        button.querySelector('span').textContent = 'Menyimpan...';

        form.submit();
    }
</script>
