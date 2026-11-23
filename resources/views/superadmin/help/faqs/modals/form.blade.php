
<div
    id="modalOverlay"
    class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-gray-950/50 p-4 backdrop-blur-[2px]"
>
    <div
        class="my-auto w-full max-w-xl overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-2xl"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >
        {{-- Modal header --}}
        <div class="flex items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"></path>
                        <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.7-2.5 2-2.5 4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 id="modalTitle" class="text-base font-semibold text-ink-main">
                        Tambah FAQ
                    </h2>
                    <p class="mt-0.5 text-xs text-ink-muted">
                        Lengkapi pertanyaan dan jawaban FAQ.
                    </p>
                </div>
            </div>

            <button
                type="button"
                onclick="closeFAQModal()"
                aria-label="Tutup modal"
                class="ml-3 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-200"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round">
                    <path d="m18 6-12 12M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form
            id="faqForm"
            method="POST"
            onsubmit="event.preventDefault(); submitFAQForm();"
        >
            @csrf

            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="max-h-[calc(100dvh-220px)] space-y-5 overflow-y-auto px-5 py-5 sm:px-6">

                {{-- Pertanyaan --}}
                <div data-form-group>
                    <label for="field_question" class="mb-2 block text-sm font-medium text-ink-main">
                        Pertanyaan
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="question"
                        id="field_question"
                        value="{{ old('question') }}"
                        required
                        maxlength="255"
                        placeholder="Contoh: Bagaimana cara mengelola stok?"
                        class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main placeholder:text-ink-subtle transition focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                    >

                    @error('question')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jawaban --}}
                <div data-form-group>
                    <label for="field_answer" class="mb-2 block text-sm font-medium text-ink-main">
                        Jawaban
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        name="answer"
                        id="field_answer"
                        rows="5"
                        required
                        placeholder="Tuliskan jawaban yang jelas dan mudah dipahami..."
                        class="w-full resize-y rounded-xl border border-surface-border bg-surface-card px-3.5 py-3 text-sm leading-6 text-ink-main placeholder:text-ink-subtle transition focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                    >{{ old('answer') }}</textarea>

                    @error('answer')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor urut --}}
                <div data-form-group>
                    <label for="field_sort_order" class="mb-2 block text-sm font-medium text-ink-main">
                        Nomor Urut
                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        id="field_sort_order"
                        value="{{ old('sort_order', 0) }}"
                        min="0"
                        step="1"
                        class="w-full rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm text-ink-main transition focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                    >

                    <p class="mt-1.5 text-xs leading-5 text-ink-muted">
                        Menentukan urutan FAQ saat ditampilkan. Nomor yang lebih kecil ditampilkan lebih dahulu.
                    </p>

                    @error('sort_order')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Modal footer --}}
            <div class="flex flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                <button
                    type="button"
                    onclick="closeFAQModal()"
                    class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-medium text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-gray-200"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    id="btnSimpan"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"></path>
                        <path d="M17 21v-8H7v8M7 3v5h8"></path>
                    </svg>
                    Simpan FAQ
                </button>
            </div>
        </form>
    </div>
</div>
