
@extends('layouts.app')

@section('title', 'Kelola FAQ')

@section('content')
<div class="min-w-0 space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-ink-main">
                Kelola FAQ
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Kelola pertanyaan dan jawaban yang ditampilkan kepada pengguna.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            {{-- Search --}}
            <form method="GET" action="{{ url()->current() }}" class="relative w-full sm:w-72">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>

                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari pertanyaan atau jawaban..."
                    class="w-full rounded-xl border border-surface-border bg-surface-card py-2.5 pl-9 pr-3 text-sm text-ink-main placeholder:text-ink-subtle focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-100"
                >
            </form>

            <button
                type="button"
                onclick="openModalTambah()"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-700 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14"></path>
                    <path d="M5 12h14"></path>
                </svg>
                Tambah FAQ
            </button>
        </div>
    </div>

    {{-- Daftar FAQ --}}
    <section class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">

        <div class="flex items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
            <div>
                <h2 class="text-sm font-semibold text-ink-main">Daftar FAQ</h2>
                <p class="mt-1 text-xs text-ink-muted">
                    Daftar pertanyaan, urutan tampil, dan status publikasi.
                </p>
            </div>

            <span class="rounded-lg bg-surface-ivory px-3 py-1.5 text-xs font-medium text-ink-muted">
                {{ number_format($faqs->total()) }} FAQ
            </span>
        </div>

        @if ($faqs->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-surface-ivory/70 text-xs uppercase tracking-wide text-ink-muted">
                        <tr>
                            <th class="w-16 px-5 py-3.5 font-semibold">No.</th>
                            <th class="px-5 py-3.5 font-semibold">Pertanyaan dan Jawaban</th>
                            <th class="w-24 px-5 py-3.5 font-semibold">Urutan</th>
                            <th class="w-32 px-5 py-3.5 font-semibold">Status</th>
                            <th class="w-28 px-5 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-surface-border">
                        @foreach ($faqs as $faq)
                            <tr class="transition hover:bg-surface-ivory/40">
                                <td class="px-5 py-4 align-top text-ink-muted">
                                    {{ $faqs->firstItem() + $loop->index }}
                                </td>

                                <td class="max-w-2xl px-5 py-4">
                                    <p class="font-medium leading-5 text-ink-main">
                                        {{ $faq->question }}
                                    </p>
                                    <p class="mt-1.5 whitespace-normal break-words text-xs leading-5 text-ink-muted">
                                        {{ \Illuminate\Support\Str::limit($faq->answer, 100) }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <span class="inline-flex min-w-8 items-center justify-center rounded-lg border border-surface-border bg-surface-ivory px-2.5 py-1 text-xs font-medium tabular-nums text-ink-main">
                                        {{ $faq->sort_order }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    @if ($faq->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-brand-700"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-center justify-center gap-1.5">
                                        {{-- Edit --}}
                                        <button
                                            type="button"
                                            title="Edit FAQ"
                                            aria-label="Edit FAQ"
                                            onclick="openModalEdit(@js($faq))"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-200"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor"
                                                 stroke-width="1.7" stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                            </svg>
                                        </button>

                                        @if ($faq->is_active)
                                            {{-- Nonaktifkan --}}
                                            <button
                                                type="button"
                                                title="Nonaktifkan FAQ"
                                                aria-label="Nonaktifkan FAQ"
                                                onclick="deactivateFAQ(@js((string) $faq->id))"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-200"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor"
                                                     stroke-width="1.7" stroke-linecap="round">
                                                    <circle cx="12" cy="12" r="9"></circle>
                                                    <path d="m9 9 6 6m0-6-6 6"></path>
                                                </svg>
                                            </button>
                                        @else
                                            {{-- Aktifkan --}}
                                            <button
                                                type="button"
                                                title="Aktifkan FAQ"
                                                aria-label="Aktifkan FAQ"
                                                onclick="activateFAQ(@js((string) $faq->id))"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-200"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor"
                                                     stroke-width="1.7" stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="9"></circle>
                                                    <path d="m8 12 2.5 2.5L16 9"></path>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- Empty state --}}
            <div class="flex flex-col items-center justify-center px-5 py-16 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"></path>
                        <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.7-2.5 2-2.5 4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>

                <h3 class="mt-4 text-sm font-semibold text-ink-main">
                    {{ request('q') ? 'FAQ Tidak Ditemukan' : 'Belum Ada Data FAQ' }}
                </h3>

                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    {{ request('q')
                        ? 'Tidak ada FAQ yang cocok dengan kata kunci pencarian.'
                        : 'Belum ada FAQ yang terdaftar. Tambahkan FAQ untuk membantu pengguna.' }}
                </p>

                @if (request('q'))
                    <a href="{{ url()->current() }}"
                       class="mt-4 text-sm font-medium text-brand-800 hover:underline">
                        Hapus pencarian
                    </a>
                @endif
            </div>
        @endif

        {{-- Pagination --}}
        <div class="flex flex-col gap-4 border-t border-surface-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="text-xs text-ink-muted">
                Menampilkan
                <span class="font-medium text-ink-main">{{ $faqs->firstItem() ?? 0 }}</span>
                –
                <span class="font-medium text-ink-main">{{ $faqs->lastItem() ?? 0 }}</span>
                dari total
                <span class="font-medium text-ink-main">{{ number_format($faqs->total()) }}</span>
                FAQ
            </p>

            @if ($faqs->lastPage() > 1)
                <nav class="flex items-center justify-end gap-1" aria-label="Pagination FAQ">
                    {{-- Previous --}}
                    @if ($faqs->onFirstPage())
                        <span class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-surface-border text-gray-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path d="m15 18-6-6 6-6"></path>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $faqs->previousPageUrl() }}"
                           aria-label="Halaman sebelumnya"
                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path d="m15 18-6-6 6-6"></path>
                            </svg>
                        </a>
                    @endif

                    {{-- Page numbers --}}
                    @foreach ($faqs->getUrlRange(
                        max(1, $faqs->currentPage() - 2),
                        min($faqs->lastPage(), $faqs->currentPage() + 2)
                    ) as $page => $url)
                        @if ($page == $faqs->currentPage())
                            <span aria-current="page"
                                  class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-brand-700 px-3 text-sm font-medium text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-surface-border px-3 text-sm text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($faqs->hasMorePages())
                        <a href="{{ $faqs->nextPageUrl() }}"
                           aria-label="Halaman berikutnya"
                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path d="m9 18 6-6-6-6"></path>
                            </svg>
                        </a>
                    @else
                        <span class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-surface-border text-gray-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path d="m9 18 6-6-6-6"></path>
                            </svg>
                        </span>
                    @endif
                </nav>
            @endif
        </div>
    </section>
</div>

{{-- Modal tambah/edit --}}
@include('superadmin.help.faqs.modals.form')

<script>
    const ROUTE_FAQ_STORE = @json(route('superadmin.help.faqs.store'));
    const ROUTE_FAQ_UPDATE_BASE = @json(url('/superadmin/help/faqs'));
    const FAQ_CSRF_TOKEN = @json(csrf_token());

    function openModalTambah() {
        const form = document.getElementById('faqForm');
        if (!form) return;

        form.reset();
        clearFormErrors(form);

        document.getElementById('modalTitle').textContent = 'Tambah FAQ';
        document.getElementById('formMethod').value = 'POST';
        form.action = ROUTE_FAQ_STORE;

        showFAQModal();
    }

    function openModalEdit(faq) {
        if (!faq) return;

        const form = document.getElementById('faqForm');
        if (!form) return;

        form.reset();
        clearFormErrors(form);

        document.getElementById('field_question').value = faq.question ?? '';
        document.getElementById('field_answer').value = faq.answer ?? '';
        document.getElementById('field_sort_order').value = faq.sort_order ?? 0;

        document.getElementById('modalTitle').textContent = 'Edit FAQ';
        document.getElementById('formMethod').value = 'PUT';
        form.action = `${ROUTE_FAQ_UPDATE_BASE}/${encodeURIComponent(faq.id)}`;

        showFAQModal();
    }

    function showFAQModal() {
        const overlay = document.getElementById('modalOverlay');
        if (!overlay) return;

        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        setTimeout(() => {
            document.getElementById('field_question')?.focus();
        }, 50);
    }

    function closeFAQModal() {
        const overlay = document.getElementById('modalOverlay');
        if (!overlay) return;

        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function validateFAQForm() {
        const form = document.getElementById('faqForm');
        if (!form) return false;

        clearFormErrors(form);

        let isValid = true;
        const question = document.getElementById('field_question');
        const answer = document.getElementById('field_answer');
        const sortOrder = document.getElementById('field_sort_order');

        if (!question.value.trim()) {
            showFieldError(question, 'Pertanyaan wajib diisi.');
            isValid = false;
        }

        if (!answer.value.trim()) {
            showFieldError(answer, 'Jawaban wajib diisi.');
            isValid = false;
        }

        if (sortOrder.value !== '' && Number(sortOrder.value) < 0) {
            showFieldError(sortOrder, 'Nomor urut tidak boleh kurang dari 0.');
            isValid = false;
        }

        return isValid;
    }

    function clearFormErrors(form) {
        if (!form) return;

        form.querySelectorAll('.is-error').forEach(element => {
            element.classList.remove('is-error', 'border-red-500', 'ring-red-100');
        });

        form.querySelectorAll('.js-field-error').forEach(element => {
            element.remove();
        });
    }

    function showFieldError(input, message) {
        if (!input) return;

        input.classList.add('is-error', 'border-red-500', 'ring-red-100');

        const formGroup = input.closest('[data-form-group]');
        if (!formGroup) return;

        let errorElement = formGroup.querySelector('.js-field-error');

        if (!errorElement) {
            errorElement = document.createElement('p');
            errorElement.className = 'js-field-error mt-1.5 text-xs text-red-600';
            input.insertAdjacentElement('afterend', errorElement);
        }

        errorElement.textContent = message;
    }

    function submitFAQForm() {
        const form = document.getElementById('faqForm');
        if (!form || !validateFAQForm()) return;

        const button = document.getElementById('btnSimpan');
        if (button) {
            button.disabled = true;
            button.textContent = 'Menyimpan...';
        }

        form.submit();
    }

    function deactivateFAQ(id) {
        if (!id) return;

        openConfirm({
            title: 'Nonaktifkan FAQ',
            message: 'Apakah Anda yakin ingin menonaktifkan FAQ ini?',
            action: () => {
                submitFAQStatus(
                    `${ROUTE_FAQ_UPDATE_BASE}/${encodeURIComponent(id)}`,
                    'DELETE'
                );
            }
        });
    }

    function activateFAQ(id) {
        if (!id) return;

        openConfirm({
            title: 'Aktifkan FAQ',
            message: 'Apakah Anda yakin ingin mengaktifkan kembali FAQ ini?',
            action: () => {
                submitFAQStatus(
                    `${ROUTE_FAQ_UPDATE_BASE}/${encodeURIComponent(id)}/activate`,
                    'PATCH'
                );
            }
        });
    }

    function submitFAQStatus(action, method) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = action;
        form.className = 'hidden';

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = FAQ_CSRF_TOKEN;
        form.appendChild(csrfInput);

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = method;
        form.appendChild(methodInput);

        document.body.appendChild(form);
        form.submit();
    }

    // Tutup modal ketika mengklik area luar modal.
    document.getElementById('modalOverlay')?.addEventListener('click', function (event) {
        if (event.target === this) closeFAQModal();
    });

    // Tutup modal dengan tombol Escape.
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeFAQModal();
    });
</script>
@endsection
