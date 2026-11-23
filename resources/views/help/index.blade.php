@extends('layouts.app')

@section('title', 'Bantuan')

@section('content')
    <main class="min-w-0 space-y-6 pb-8">

        {{-- HERO --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#224229] px-6 py-10 text-white sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full bg-white/5"></div>
            <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-[#5A8A3A]/30 blur-2xl">
            </div>

            <div class="relative mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-medium text-green-50">
                    <span class="h-2 w-2 rounded-full bg-green-300"></span>
                    Pusat Bantuan PointKita
                </span>

                <h2 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                    Halo, ada yang bisa kami bantu?
                </h2>

                <p class="mx-auto mt-4 max-w-xl text-sm leading-6 text-green-50/80 sm:text-base">
                    Temukan panduan, jawaban, dan solusi untuk membantu Anda mengelola bisnis dengan PointKita.
                </p>

                <form action="{{ route('help.index') }}" method="GET"
                    class="mx-auto mt-8 flex max-w-2xl items-center gap-3 rounded-2xl bg-white p-2 shadow-lg">
                    <svg class="ml-2 h-5 w-5 shrink-0 text-stone-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                        <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                    </svg>

                    <input type="search" name="q" value="{{ $search ?? request('q') }}"
                        placeholder="Cari panduan atau pertanyaan..."
                        class="min-w-0 flex-1 border-0 bg-transparent py-2 text-sm text-stone-800 outline-none ring-0 placeholder:text-stone-400 focus:ring-0">

                    <button type="submit"
                        class="shrink-0 rounded-xl bg-[#5A8A3A] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#416B27]">
                        Cari
                    </button>
                </form>
            </div>
        </section>

        {{-- AKSES CEPAT --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <a href="#faq-section"
                class="group flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-[#5A8A3A]/40 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#416B27]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                        <path stroke-linecap="round" stroke-width="1.8"
                            d="M9.6 9a2.5 2.5 0 0 1 4.8 1c0 1.7-2.4 2-2.4 3.5M12 17h.01" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-stone-800">FAQ</span>
                    <span class="mt-1 block text-sm text-stone-500">Jawaban pertanyaan umum</span>
                </span>
                <span class="text-stone-400 transition group-hover:translate-x-1 group-hover:text-[#416B27]">→</span>
            </a>

            <a href="#video-section"
                class="group flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-[#5A8A3A]/40 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <rect x="3" y="5" width="18" height="14" rx="3" stroke-width="1.8" />
                        <path stroke-linejoin="round" stroke-width="1.8" d="m10 9 5 3-5 3z" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-stone-800">Video Tutorial</span>
                    <span class="mt-1 block text-sm text-stone-500">Pelajari langkah demi langkah</span>
                </span>
                <span class="text-stone-400 transition group-hover:translate-x-1 group-hover:text-[#416B27]">→</span>
            </a>

            <button type="button" onclick="openHelpChat()"
                class="group flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-5 text-left transition hover:-translate-y-0.5 hover:border-[#5A8A3A]/40 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 10h8M8 14h5m-8 6 1.5-4A8 8 0 1 1 19 18.5L15 20z" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-stone-800">Chat Assistant</span>
                    <span class="mt-1 block text-sm text-stone-500">Dapatkan bantuan langsung</span>
                </span>
                <span class="text-stone-400 transition group-hover:translate-x-1 group-hover:text-[#416B27]">→</span>
            </button>
        </section>

        {{-- FAQ --}}
        <section id="faq-section" class="scroll-mt-6">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#5A8A3A]">Pusat Informasi</p>
                    <h2 class="mt-2 text-2xl font-bold text-stone-800">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mt-2 text-sm text-stone-500">Temukan jawaban untuk pertanyaan seputar penggunaan PointKita.
                    </p>
                </div>

                @if ($faqs->count() > 5)
                    <button type="button" onclick="showAllFaq()"
                        class="text-sm font-semibold text-[#416B27] hover:text-[#224229]">
                        Lihat semua →
                    </button>
                @endif
            </div>

            @if ($faqs->isNotEmpty())
                <div id="faqList"
                    class="divide-y divide-stone-100 overflow-hidden rounded-2xl border border-stone-200 bg-white">
                    @foreach ($faqs as $index => $faq)
                        <article
                            class="faq-item {{ $index === 0 ? 'faq-open' : '' }} {{ $index >= 5 ? 'hidden faq-extra' : '' }}">
                            <button type="button"
                                class="faq-q flex w-full items-center justify-between gap-4 px-5 py-5 text-left transition hover:bg-stone-50 sm:px-6"
                                data-search="{{ strtolower($faq->question) }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" onclick="toggleFaq(this)">
                                <span class="flex items-start gap-3">
                                    <span
                                        class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-green-50 text-xs font-bold text-[#416B27]">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="faq-q-text text-sm font-semibold leading-6 text-stone-800 sm:text-base">
                                        {{ $faq->question }}
                                    </span>
                                </span>

                                <svg class="faq-chevron h-5 w-5 shrink-0 text-stone-400 transition-transform duration-200"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div
                                class="faq-a {{ $index === 0 ? '' : 'hidden' }} px-5 pb-5 pl-14 text-sm leading-7 text-stone-600 sm:px-6 sm:pl-[4.25rem]">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-12 text-center">
                    <p class="font-medium text-stone-700">Belum ada pertanyaan tersedia.</p>
                    <p class="mt-2 text-sm text-stone-500">Silakan gunakan Chat Assistant untuk mendapatkan bantuan.</p>
                </div>
            @endif
        </section>

        {{-- ARTIKEL --}}
        @if ($articles->isNotEmpty())
            <section id="article-section" class="scroll-mt-6">
                <div class="mb-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#5A8A3A]">Bacaan Pilihan</p>
                    <h2 class="mt-2 text-2xl font-bold text-stone-800">Panduan Pengguna</h2>
                    <p class="mt-2 text-sm text-stone-500">Pelajari fitur PointKita lebih mendalam melalui artikel panduan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($articles as $article)
                        <button type="button"
                            onclick="openArticleModal('{{ route('help.article.show', $article->slug) }}')"
                            class="group flex h-full flex-col rounded-2xl border border-stone-200 bg-white p-5 text-left transition hover:-translate-y-0.5 hover:border-[#5A8A3A]/40 hover:shadow-md">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-[#416B27]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M6 3.75h8l4 4v12.5H6z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M14 3.75v4h4M9 12h6M9 16h6" />
                                </svg>
                            </span>

                            <span
                                class="mt-4 block text-base font-semibold leading-6 text-stone-800 transition group-hover:text-[#416B27]">
                                {{ $article->title }}
                            </span>

                            <span class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-stone-500">
                                {{ $article->excerpt }}
                            </span>

                            <span
                                class="mt-5 flex w-full items-center justify-between border-t border-stone-100 pt-4 text-xs text-stone-400">
                                <span id="article-views-{{ $article->id }}">{{ number_format($article->views) }} kali
                                    dibaca</span>
                                <span class="font-semibold text-[#416B27] transition group-hover:translate-x-1">Baca
                                    artikel →</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- VIDEO TUTORIAL --}}
        <section id="video-section" class="scroll-mt-6">
            <div class="mb-5">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#5A8A3A]">Belajar Visual</p>
                <h2 class="mt-2 text-2xl font-bold text-stone-800">Video Tutorial</h2>
                <p class="mt-2 text-sm text-stone-500">Ikuti panduan visual untuk memahami fitur PointKita.</p>
            </div>

            @if ($videos->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($videos as $video)
                        <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer"
                            class="group overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="relative aspect-video overflow-hidden bg-stone-100">
                                @if ($video->thumbnail)
                                    <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div
                                        class="flex h-full w-full items-center justify-center bg-gradient-to-br from-green-50 to-stone-100">
                                        <svg class="h-12 w-12 text-[#5A8A3A]" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <rect x="3" y="5" width="18" height="14" rx="3"
                                                stroke-width="1.5" />
                                            <path stroke-linejoin="round" stroke-width="1.5" d="m10 9 5 3-5 3z" />
                                        </svg>
                                    </div>
                                @endif

                                <span
                                    class="absolute inset-0 flex items-center justify-center bg-black/10 transition group-hover:bg-black/20">
                                    <span
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-[#416B27] shadow-lg transition group-hover:scale-110">
                                        <svg class="ml-0.5 h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5.5v13l10-6.5z" />
                                        </svg>
                                    </span>
                                </span>

                                <span
                                    class="absolute bottom-3 right-3 rounded-md bg-black/75 px-2 py-1 text-xs font-medium text-white">
                                    {{ floor($video->duration / 60) }}:{{ str_pad($video->duration % 60, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <div class="p-5">
                                <span
                                    class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-[#416B27]">
                                    {{ $video->category }}
                                </span>
                                <h3 class="mt-3 font-semibold leading-6 text-stone-800 group-hover:text-[#416B27]">
                                    {{ $video->title }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-12 text-center">
                    <p class="font-medium text-stone-700">Belum ada video tutorial.</p>
                    <p class="mt-2 text-sm text-stone-500">Video panduan akan tersedia di sini.</p>
                </div>
            @endif
        </section>

        {{-- VERSI APLIKASI --}}
        <footer
            class="flex flex-col gap-3 rounded-2xl border border-stone-200 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-semibold text-stone-800">PointKita</span>
                <span class="hidden h-4 w-px bg-stone-200 sm:block"></span>
                <span class="text-sm text-stone-500">v2.4.1</span>
                <span class="text-sm text-stone-400">•</span>
                <span class="text-sm text-stone-500">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
            <span
                class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-[#416B27]">
                <span class="h-2 w-2 rounded-full bg-green-600"></span>
                Terbaru
            </span>
        </footer>
    </main>

    {{-- MODAL DETAIL ARTIKEL --}}
    <div id="articleModalOverlay"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-stone-950/50 p-3 backdrop-blur-sm sm:p-6"
        onclick="closeArticleModal(event)">
        <div class="article-modal flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
            role="dialog" aria-modal="true" aria-labelledby="articleModalTitle">
            <header class="flex items-start justify-between gap-4 border-b border-stone-100 px-5 py-4 sm:px-7">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#5A8A3A]">Panduan Pengguna</p>
                    <h2 id="articleModalTitle" class="mt-1 text-lg font-bold text-stone-800 sm:text-xl">Memuat artikel...
                    </h2>
                </div>
                <button type="button" onclick="closeArticleModal()" aria-label="Tutup artikel"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-stone-500 transition hover:bg-stone-100 hover:text-stone-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </header>

            <div id="articleModalBody"
                class="min-h-40 flex-1 overflow-y-auto px-5 py-6 text-sm leading-7 text-stone-600 sm:px-7">
                <div class="flex items-center justify-center gap-3 py-10 text-stone-500">
                    <span class="h-5 w-5 animate-spin rounded-full border-2 border-stone-200 border-t-[#5A8A3A]"></span>
                    Memuat artikel...
                </div>
            </div>

            <footer class="flex items-center justify-between gap-4 border-t border-stone-100 px-5 py-4 sm:px-7">
                <span id="articleModalViews" class="text-xs text-stone-400"></span>
                <button type="button" onclick="closeArticleModal()"
                    class="rounded-xl bg-[#224229] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#416B27]">
                    Tutup
                </button>
            </footer>
        </div>
    </div>

    {{-- CHAT ASSISTANT --}}
    <div id="helpChatWidget" class="fixed bottom-5 right-5 z-[90] flex flex-col items-end sm:bottom-6 sm:right-6">
        <section id="helpChatPanel"
            class="mb-3 hidden w-[calc(100vw-2.5rem)] max-w-[380px] overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl sm:w-[380px]">
            <header class="flex items-center justify-between gap-3 bg-[#224229] px-4 py-4 text-white">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 3v2m0 14v2M5 12H3m18 0h-2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42M8 10h8M8 14h5" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-semibold">PointKita Assistant</h3>
                        <p class="mt-0.5 flex items-center gap-1.5 text-xs text-green-100">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-300"></span>
                            Siap membantu Anda
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeHelpChat()" aria-label="Tutup chat"
                    class="rounded-lg p-2 text-white/80 transition hover:bg-white/10 hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </header>

            <div id="helpChatBody" class="flex max-h-[50vh] min-h-64 flex-col gap-4 overflow-y-auto bg-[#FAF9F5] p-4">
                <div class="chat-message chat-message-bot flex items-start gap-2.5">
                    <span
                        class="chat-avatar flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-green-100 text-sm text-[#416B27]">P</span>
                    <div
                        class="chat-bubble max-w-[85%] rounded-2xl rounded-tl-sm border border-stone-100 bg-white px-3.5 py-3 text-sm leading-6 text-stone-700 shadow-sm">
                        Halo! Saya PointKita Assistant. Ada yang bisa saya bantu?
                    </div>
                </div>

                <div class="chat-quick-actions flex flex-col items-start gap-2 pl-10">
                    <button type="button" onclick="sendQuickQuestion('Bagaimana cara menambahkan produk?')"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-left text-xs text-stone-600 transition hover:border-[#5A8A3A] hover:text-[#416B27]">
                        Bagaimana cara menambahkan produk?
                    </button>
                    <button type="button" onclick="sendQuickQuestion('Bagaimana cara melakukan transaksi di kasir?')"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-left text-xs text-stone-600 transition hover:border-[#5A8A3A] hover:text-[#416B27]">
                        Bagaimana cara transaksi di kasir?
                    </button>
                    <button type="button" onclick="sendQuickQuestion('Bagaimana cara mengatur stok inventory?')"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-left text-xs text-stone-600 transition hover:border-[#5A8A3A] hover:text-[#416B27]">
                        Bagaimana cara mengatur stok?
                    </button>
                </div>
            </div>

            <form id="helpChatForm" onsubmit="sendHelpChat(event)" class="border-t border-stone-100 bg-white p-3">
                <div
                    class="flex items-end gap-2 rounded-xl border border-stone-200 bg-stone-50 p-1.5 focus-within:border-[#5A8A3A]">
                    <textarea id="helpChatInput" rows="1" maxlength="2000" placeholder="Tulis pertanyaan Anda..."
                        class="max-h-28 min-h-10 flex-1 resize-none border-0 bg-transparent px-2 py-2 text-sm text-stone-700 outline-none ring-0 placeholder:text-stone-400 focus:ring-0"></textarea>
                    <button id="helpChatSend" type="submit" aria-label="Kirim pesan"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#5A8A3A] text-white transition hover:bg-[#416B27] disabled:cursor-not-allowed disabled:opacity-50">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="m22 2-7 20-4-9-9-4zM22 2 11 13" />
                        </svg>
                    </button>
                </div>
                <p class="mt-2 text-center text-[10px] text-stone-400">Pastikan informasi penting tetap Anda verifikasi.
                </p>
            </form>
        </section>

        <button id="helpChatBubble" type="button" onclick="toggleHelpChat()"
            class="group flex items-center gap-3 rounded-full bg-[#224229] py-3 pl-4 pr-3 text-white shadow-lg transition hover:bg-[#416B27] hover:shadow-xl">
            <span class="text-sm font-semibold">Butuh bantuan?</span>
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15">
                <svg class="help-chat-bubble-icon h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M8 10h8M8 14h5m-8 6 1.5-4A8 8 0 1 1 19 18.5L15 20z" />
                </svg>
            </span>
        </button>
    </div>
@endsection

@push('scripts')
    <script>
        // FAQ accordion
        function toggleFaq(button) {
            const item = button.closest('.faq-item');
            const answer = item.querySelector('.faq-a');
            const isOpen = !answer.classList.contains('hidden');

            document.querySelectorAll('.faq-item').forEach((faq) => {
                faq.querySelector('.faq-a')?.classList.add('hidden');
                faq.querySelector('.faq-q')?.setAttribute('aria-expanded', 'false');
                faq.querySelector('.faq-item');
                faq.classList.remove('faq-open');
            });

            if (!isOpen) {
                answer.classList.remove('hidden');
                button.setAttribute('aria-expanded', 'true');
                item.classList.add('faq-open');
            }
        }

        function showAllFaq() {
            document.querySelectorAll('.faq-extra').forEach((item) => {
                item.classList.remove('hidden');
            });

            const button = document.querySelector('[onclick="showAllFaq()"]');
            if (button) button.remove();
        }

        // Modal artikel
        let articleController = null;

        async function openArticleModal(url) {
            const overlay = document.getElementById('articleModalOverlay');
            const title = document.getElementById('articleModalTitle');
            const body = document.getElementById('articleModalBody');
            const views = document.getElementById('articleModalViews');

            articleController?.abort();
            articleController = new AbortController();

            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.body.classList.add('overflow-hidden');

            title.textContent = 'Memuat artikel...';
            views.textContent = '';
            body.className = 'min-h-40 flex-1 overflow-y-auto px-5 py-6 text-sm leading-7 text-stone-600 sm:px-7';
            body.innerHTML = `
            <div class="flex items-center justify-center gap-3 py-10 text-stone-500">
                <span class="h-5 w-5 animate-spin rounded-full border-2 border-stone-200 border-t-[#5A8A3A]"></span>
                Memuat artikel...
            </div>
        `;

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: articleController.signal
                });

                if (!response.ok) throw new Error('Artikel tidak dapat dimuat.');

                const result = await response.json();
                if (!result.success || !result.article) {
                    throw new Error('Data artikel tidak ditemukan.');
                }

                const article = result.article;
                title.textContent = article.title ?? 'Panduan Pengguna';

                // Gunakan textContent, bukan innerHTML, untuk konten dari server.
                body.textContent = article.content ?? '';
                body.style.whiteSpace = 'pre-line';

                const viewCount = Number(article.views ?? 0);
                views.textContent = `${viewCount.toLocaleString('id-ID')} kali dibaca`;

                const countElement = document.getElementById(`article-views-${article.id}`);
                if (countElement) {
                    countElement.textContent =
                        `${viewCount.toLocaleString('id-ID')} kali dibaca`;
                }
            } catch (error) {
                if (error.name === 'AbortError') return;

                title.textContent = 'Artikel tidak dapat dimuat';
                body.style.whiteSpace = 'normal';
                body.innerHTML = `
                <div class="rounded-xl border border-red-100 bg-red-50 p-5 text-center">
                    <p class="font-semibold text-red-700">Terjadi kesalahan</p>
                    <p class="mt-2 text-sm text-red-600">Silakan coba buka artikel kembali.</p>
                </div>
            `;
            }
        }

        function closeArticleModal(event = null) {
            if (event && event.target !== event.currentTarget) return;

            const overlay = document.getElementById('articleModalOverlay');
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');

            articleController?.abort();
        }

        // Chat assistant
        function openHelpChat() {
            document.getElementById('helpChatPanel').classList.remove('hidden');
            document.getElementById('helpChatBubble')?.classList.add('hidden');

            setTimeout(() => {
                document.getElementById('helpChatInput')?.focus();
                scrollHelpChatBottom();
            }, 50);
        }

        function closeHelpChat() {
            document.getElementById('helpChatPanel').classList.add('hidden');
            document.getElementById('helpChatBubble')?.classList.remove('hidden');
        }

        function toggleHelpChat() {
            const panel = document.getElementById('helpChatPanel');

            if (panel.classList.contains('hidden')) {
                openHelpChat();
            } else {
                closeHelpChat();
            }
        }

        function scrollHelpChatBottom() {
            const body = document.getElementById('helpChatBody');
            if (body) body.scrollTop = body.scrollHeight;
        }

        function addUserChatMessage(message) {
            const body = document.getElementById('helpChatBody');
            const quickActions = body.querySelector('.chat-quick-actions');
            quickActions?.remove();

            const messageElement = document.createElement('div');
            messageElement.className = 'chat-message chat-message-user flex justify-end';

            const bubble = document.createElement('div');
            bubble.className =
                'max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-tr-sm bg-[#224229] px-3.5 py-3 text-sm leading-6 text-white';
            bubble.textContent = message;

            messageElement.appendChild(bubble);
            body.appendChild(messageElement);
            scrollHelpChatBottom();
        }

        function addBotChatMessage(message) {
            const body = document.getElementById('helpChatBody');
            const messageElement = document.createElement('div');
            messageElement.className = 'chat-message chat-message-bot flex items-start gap-2.5';

            const avatar = document.createElement('span');
            avatar.className =
                'chat-avatar flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-green-100 text-sm text-[#416B27]';
            avatar.textContent = 'P';

            const bubble = document.createElement('div');
            bubble.className =
                'chat-bubble max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-tl-sm border border-stone-100 bg-white px-3.5 py-3 text-sm leading-6 text-stone-700 shadow-sm';
            bubble.textContent = message;

            messageElement.append(avatar, bubble);
            body.appendChild(messageElement);
            scrollHelpChatBottom();
        }

        function addTypingMessage() {
            const body = document.getElementById('helpChatBody');
            const typing = document.createElement('div');

            typing.id = 'helpChatTyping';
            typing.className = 'flex items-center gap-2.5';

            const avatar = document.createElement('span');
            avatar.className = 'flex h-8 w-8 items-center justify-center rounded-xl bg-green-100 text-sm text-[#416B27]';
            avatar.textContent = 'P';

            const bubble = document.createElement('div');
            bubble.className =
                'flex items-center gap-1 rounded-2xl rounded-tl-sm border border-stone-100 bg-white px-4 py-4 shadow-sm';

            for (let i = 0; i < 3; i++) {
                const dot = document.createElement('span');
                dot.className = 'h-1.5 w-1.5 animate-pulse rounded-full bg-stone-400';
                bubble.appendChild(dot);
            }

            typing.append(avatar, bubble);
            body.appendChild(typing);
            scrollHelpChatBottom();
        }

        function removeTypingMessage() {
            document.getElementById('helpChatTyping')?.remove();
        }

        async function sendHelpChat(event) {
            event.preventDefault();

            const input = document.getElementById('helpChatInput');
            const sendButton = document.getElementById('helpChatSend');
            const message = input.value.trim();

            if (!message || sendButton.disabled) return;

            addUserChatMessage(message);
            input.value = '';
            sendButton.disabled = true;
            addTypingMessage();

            try {
                const response = await fetch(@json(route('help.chat')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
                    },
                    body: JSON.stringify({
                        message
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message ?? 'Pesan gagal dikirim.');
                }

                removeTypingMessage();
                addBotChatMessage(
                    result.reply ?? result.message ?? 'Maaf, saya belum dapat memberikan jawaban.'
                );
            } catch (error) {
                removeTypingMessage();
                addBotChatMessage(
                    error.message || 'Terjadi kendala saat menghubungi assistant. Silakan coba lagi.'
                );
            } finally {
                sendButton.disabled = false;
                input.focus();
            }
        }

        function sendQuickQuestion(question) {
            openHelpChat();

            const input = document.getElementById('helpChatInput');
            input.value = question;

            document.getElementById('helpChatForm').requestSubmit();
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeArticleModal();
                closeHelpChat();
            }
        });

        // Kirim pesan dengan Enter, gunakan Shift+Enter untuk baris baru.
        document.getElementById('helpChatInput')?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                document.getElementById('helpChatForm').requestSubmit();
            }
        });
    </script>
@endpush
