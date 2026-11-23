
@extends('layouts.app')

@section('title', 'Kelola Panduan')

@section('content')
<div class="min-w-0 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-ink-main sm:text-2xl">
                Kelola Panduan
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Kelola artikel bantuan dan video tutorial PointKita.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <form method="GET" action="{{ url()->current() }}" class="relative w-full sm:w-64">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>

                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari panduan..."
                    class="w-full rounded-xl border border-surface-border bg-surface-card py-2.5 pl-9 pr-3 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-600 focus:ring-2 focus:ring-brand-100"
                >
            </form>

            <button
                type="button"
                onclick="openModalTambah()"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Tambah Panduan
            </button>
        </div>
    </div>

    {{-- MAIN PANEL --}}
    <section class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">

        {{-- PANEL HEADER --}}
        <div class="border-b border-surface-border px-4 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-ink-main">Daftar Panduan</h2>
            <p class="mt-1 text-sm text-ink-muted">
                Artikel dan video untuk membantu pengguna menggunakan PointKita.
            </p>
        </div>

        {{-- TABS --}}
        <div class="flex gap-2 overflow-x-auto border-b border-surface-border px-4 pt-3 sm:px-6">
            <button
                type="button"
                id="tabArticle"
                onclick="switchGuideTab('article')"
                class="guide-tab inline-flex shrink-0 items-center gap-2 rounded-t-lg border-b-2 border-brand-700 px-3 py-3 text-sm font-medium text-brand-800"
                aria-selected="true"
                aria-controls="articleContent"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v17H6.5A2.5 2.5 0 0 0 4 21.5v-17Z"/>
                    <path d="M4 4.5v17M8 6h8M8 10h8M8 14h5"/>
                </svg>
                Artikel
                <span class="rounded-full bg-brand-100 px-2 py-0.5 text-xs font-semibold text-brand-800">
                    {{ $articles->total() }}
                </span>
            </button>

            <button
                type="button"
                id="tabVideo"
                onclick="switchGuideTab('video')"
                class="guide-tab inline-flex shrink-0 items-center gap-2 rounded-t-lg border-b-2 border-transparent px-3 py-3 text-sm font-medium text-ink-muted transition hover:text-ink-main"
                aria-selected="false"
                aria-controls="videoContent"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m10 9 5 3-5 3V9Z"/>
                </svg>
                Video Tutorial
                <span class="rounded-full bg-surface-ivory px-2 py-0.5 text-xs font-semibold text-ink-muted">
                    {{ $videos->total() }}
                </span>
            </button>
        </div>

        {{-- ==================== ARTICLE CONTENT ==================== --}}
        <div id="articleContent" class="guide-tab-content">
            <div class="overflow-x-auto">
                @if ($articles->count())
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-surface-ivory text-xs font-semibold uppercase tracking-wide text-ink-muted">
                            <tr>
                                <th class="w-16 px-5 py-3.5">No.</th>
                                <th class="px-5 py-3.5">Judul</th>
                                <th class="px-5 py-3.5">Slug</th>
                                <th class="px-5 py-3.5">Dibaca</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="w-28 px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($articles as $article)
                                <tr class="transition hover:bg-surface-ivory/60">
                                    <td class="px-5 py-4 text-ink-muted">
                                        {{ $articles->firstItem() + $loop->index }}
                                    </td>

                                    <td class="max-w-md px-5 py-4">
                                        <p class="font-medium text-ink-main">
                                            {{ $article->title }}
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-ink-muted">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-block max-w-52 truncate rounded-lg bg-surface-ivory px-2.5 py-1 font-mono text-xs text-ink-muted">
                                            {{ $article->slug }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 text-ink-muted">
                                            <svg class="h-4 w-4 text-ink-subtle" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="1.7"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                                <circle cx="12" cy="12" r="2.5"/>
                                            </svg>
                                            {{ number_format($article->views) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($article->is_active)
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

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button
                                                type="button"
                                                title="Edit artikel"
                                                onclick="openModalEdit(@js((string) $article->id), 'article')"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.7"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>
                                                </svg>
                                            </button>

                                            @if ($article->is_active)
                                                <button
                                                    type="button"
                                                    title="Nonaktifkan artikel"
                                                    onclick="deactivateGuide('article', @js((string) $article->id))"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 text-red-600 transition hover:bg-red-50"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.7"
                                                         stroke-linecap="round">
                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path d="m9 9 6 6m0-6-6 6"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    title="Aktifkan artikel"
                                                    onclick="activateGuide('article', @js((string) $article->id))"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-brand-200 text-brand-800 transition hover:bg-brand-50"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.7"
                                                         stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path d="m8 12 2.5 2.5L16 9"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="flex flex-col items-center px-6 py-14 text-center">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-800">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v17H6.5A2.5 2.5 0 0 0 4 21.5v-17Z"/>
                                <path d="M4 4.5v17M8 7h8M8 11h8M8 15h5"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-semibold text-ink-main">Belum Ada Artikel</h3>
                        <p class="mt-1 max-w-sm text-sm text-ink-muted">
                            Belum ada artikel panduan yang terdaftar atau sesuai pencarian.
                        </p>
                        <button type="button" onclick="openModalTambah()"
                                class="mt-4 text-sm font-medium text-brand-800 hover:underline">
                            Tambah artikel pertama
                        </button>
                    </div>
                @endif
            </div>

            {{-- ARTICLE PAGINATION --}}
            <div class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-xs text-ink-muted sm:text-sm">
                    Menampilkan {{ $articles->firstItem() ?? 0 }}–{{ $articles->lastItem() ?? 0 }}
                    dari {{ $articles->total() }} artikel
                </p>

                @if ($articles->lastPage() > 1)
                    <nav class="flex items-center justify-end gap-1" aria-label="Pagination artikel">
                        @if ($articles->onFirstPage())
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $articles->previousPageUrl() }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory"
                               aria-label="Halaman sebelumnya">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                            </a>
                        @endif

                        @foreach ($articles->getUrlRange(max(1, $articles->currentPage() - 2), min($articles->lastPage(), $articles->currentPage() + 2)) as $page => $url)
                            @if ($page == $articles->currentPage())
                                <span class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-brand-800 px-2 text-sm font-semibold text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-surface-border px-2 text-sm text-ink-muted transition hover:bg-surface-ivory">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($articles->hasMorePages())
                            <a href="{{ $articles->nextPageUrl() }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory"
                               aria-label="Halaman berikutnya">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </a>
                        @else
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </span>
                        @endif
                    </nav>
                @endif
            </div>
        </div>

        {{-- ==================== VIDEO CONTENT ==================== --}}
        <div id="videoContent" class="guide-tab-content hidden">
            <div class="overflow-x-auto">
                @if ($videos->count())
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-surface-ivory text-xs font-semibold uppercase tracking-wide text-ink-muted">
                            <tr>
                                <th class="w-16 px-5 py-3.5">No.</th>
                                <th class="px-5 py-3.5">Thumbnail</th>
                                <th class="px-5 py-3.5">Judul</th>
                                <th class="px-5 py-3.5">Kategori</th>
                                <th class="px-5 py-3.5">Durasi</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="w-28 px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($videos as $video)
                                <tr class="transition hover:bg-surface-ivory/60">
                                    <td class="px-5 py-4 text-ink-muted">
                                        {{ $videos->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($video->thumbnail)
                                            <div class="relative h-14 w-24 overflow-hidden rounded-lg bg-surface-ivory">
                                                <img
                                                    src="{{ asset('storage/' . $video->thumbnail) }}"
                                                    alt="{{ $video->title }}"
                                                    loading="lazy"
                                                    class="h-full w-full object-cover"
                                                >
                                                <span class="absolute inset-0 flex items-center justify-center bg-black/20 text-white">
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M8 5v14l11-7L8 5Z"/>
                                                    </svg>
                                                </span>
                                            </div>
                                        @else
                                            <div class="flex h-14 w-24 items-center justify-center rounded-lg border border-surface-border bg-surface-ivory text-ink-subtle">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.7"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                                    <path d="m10 9 5 3-5 3V9Z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-medium text-ink-main">{{ $video->title }}</p>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($video->category)
                                            <span class="inline-flex rounded-lg bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-800">
                                                {{ $video->category }}
                                            </span>
                                        @else
                                            <span class="text-xs text-ink-subtle">Tidak ada kategori</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 text-ink-muted">
                                            <svg class="h-4 w-4 text-ink-subtle" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.7"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path d="M12 7v5l3 2"/>
                                            </svg>
                                            {{ gmdate('i:s', $video->duration) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($video->is_active)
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

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button
                                                type="button"
                                                title="Edit video"
                                                onclick="openModalEdit(@js((string) $video->id), 'video')"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.7"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>
                                                </svg>
                                            </button>

                                            @if ($video->is_active)
                                                <button
                                                    type="button"
                                                    title="Nonaktifkan video"
                                                    onclick="deactivateGuide('video', @js((string) $video->id))"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 text-red-600 transition hover:bg-red-50"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.7"
                                                         stroke-linecap="round">
                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path d="m9 9 6 6m0-6-6 6"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    title="Aktifkan video"
                                                    onclick="activateGuide('video', @js((string) $video->id))"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-brand-200 text-brand-800 transition hover:bg-brand-50"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.7"
                                                         stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path d="m8 12 2.5 2.5L16 9"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="flex flex-col items-center px-6 py-14 text-center">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-800">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m10 9 5 3-5 3V9Z"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-semibold text-ink-main">Belum Ada Video</h3>
                        <p class="mt-1 max-w-sm text-sm text-ink-muted">
                            Belum ada video tutorial yang terdaftar atau sesuai pencarian.
                        </p>
                        <button type="button" onclick="openModalTambah(); document.getElementById('field_type').value = 'video'; changeGuideType();"
                                class="mt-4 text-sm font-medium text-brand-800 hover:underline">
                            Tambah video pertama
                        </button>
                    </div>
                @endif
            </div>

            {{-- VIDEO PAGINATION --}}
            <div class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-xs text-ink-muted sm:text-sm">
                    Menampilkan {{ $videos->firstItem() ?? 0 }}–{{ $videos->lastItem() ?? 0 }}
                    dari {{ $videos->total() }} video
                </p>

                @if ($videos->lastPage() > 1)
                    <nav class="flex items-center justify-end gap-1" aria-label="Pagination video">
                        @if ($videos->onFirstPage())
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $videos->previousPageUrl() }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory"
                               aria-label="Halaman sebelumnya">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                            </a>
                        @endif

                        @foreach ($videos->getUrlRange(max(1, $videos->currentPage() - 2), min($videos->lastPage(), $videos->currentPage() + 2)) as $page => $url)
                            @if ($page == $videos->currentPage())
                                <span class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-brand-800 px-2 text-sm font-semibold text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-surface-border px-2 text-sm text-ink-muted transition hover:bg-surface-ivory">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($videos->hasMorePages())
                            <a href="{{ $videos->nextPageUrl() }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory"
                               aria-label="Halaman berikutnya">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </a>
                        @else
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </span>
                        @endif
                    </nav>
                @endif
            </div>
        </div>
    </section>
</div>

{{-- MODAL FORM --}}
@include('superadmin.help.guides.modals.form')

<script>
    const ROUTE_GUIDE_STORE = @json(route('superadmin.help.guides.store'));
    const ROUTE_GUIDE_UPDATE_BASE = @json(url('/superadmin/help/guides'));

    const guideArticles = @json($articles->items());
    const guideVideos = @json($videos->items());

    function switchGuideTab(type) {
        const articleTab = document.getElementById('tabArticle');
        const videoTab = document.getElementById('tabVideo');
        const articleContent = document.getElementById('articleContent');
        const videoContent = document.getElementById('videoContent');

        const showArticle = type === 'article';

        articleContent.classList.toggle('hidden', !showArticle);
        videoContent.classList.toggle('hidden', showArticle);

        articleTab.classList.toggle('border-brand-700', showArticle);
        articleTab.classList.toggle('text-brand-800', showArticle);
        articleTab.classList.toggle('border-transparent', !showArticle);
        articleTab.classList.toggle('text-ink-muted', !showArticle);

        videoTab.classList.toggle('border-brand-700', !showArticle);
        videoTab.classList.toggle('text-brand-800', !showArticle);
        videoTab.classList.toggle('border-transparent', showArticle);
        videoTab.classList.toggle('text-ink-muted', showArticle);

        articleTab.setAttribute('aria-selected', String(showArticle));
        videoTab.setAttribute('aria-selected', String(!showArticle));
    }

    function openModalTambah() {
        const form = document.getElementById('guideForm');
        if (!form) return;

        form.reset();

        document.getElementById('modalTitle').textContent = 'Tambah Panduan';
        form.action = ROUTE_GUIDE_STORE;
        document.getElementById('guideFormMethod').value = 'POST';
        document.getElementById('guideType').value = 'article';
        document.getElementById('field_type').value = 'article';

        clearFormErrors(form);
        changeGuideType();

        document.getElementById('guideModalOverlay').classList.remove('hidden');
        document.getElementById('guideModalOverlay').classList.add('flex');

        switchGuideTab('article');
    }

    function openModalEdit(id, type) {
        const item = type === 'article'
            ? guideArticles.find(article => String(article.id) === String(id))
            : guideVideos.find(video => String(video.id) === String(id));

        if (!item) {
            showToast({
                type: 'error',
                title: 'Data Panduan Hilang',
                message: 'Data panduan tidak ditemukan pada halaman ini. Silakan muat ulang halaman.',
            });
            return;
        }

        const form = document.getElementById('guideForm');
        if (!form) return;

        form.reset();
        clearFormErrors(form);

        document.getElementById('modalTitle').textContent = 'Edit Panduan';
        form.action = `${ROUTE_GUIDE_UPDATE_BASE}/${type}/${encodeURIComponent(id)}`;
        document.getElementById('guideFormMethod').value = 'PUT';
        document.getElementById('guideType').value = type;
        document.getElementById('field_type').value = type;
        document.getElementById('field_title').value = item.title ?? '';

        if (type === 'article') {
            document.getElementById('field_content').value = item.content ?? '';
        } else {
            document.getElementById('field_category').value = item.category ?? '';
            document.getElementById('field_video_url').value = item.video_url ?? '';
            document.getElementById('field_duration').value = item.duration ?? 0;
            document.getElementById('field_sort_order').value = item.sort_order ?? 0;
        }

        changeGuideType();

        document.getElementById('guideModalOverlay').classList.remove('hidden');
        document.getElementById('guideModalOverlay').classList.add('flex');
    }

    function changeGuideType() {
        const type = document.getElementById('field_type').value;
        const articleFields = document.getElementById('articleFields');
        const videoFields = document.getElementById('videoFields');

        articleFields.classList.toggle('hidden', type !== 'article');
        videoFields.classList.toggle('hidden', type !== 'video');

        document.getElementById('field_content').required = type === 'article';
        document.getElementById('field_video_url').required = type === 'video';
        document.getElementById('guideType').value = type;
    }

    function deactivateGuide(type, id) {
        if (!type || !id) return;

        openConfirm({
            title: 'Nonaktifkan Panduan',
            message: 'Apakah Anda yakin ingin menonaktifkan panduan ini?',
            action: () => {
                submitGuideStatus(
                    `${ROUTE_GUIDE_UPDATE_BASE}/${type}/${encodeURIComponent(id)}/toggle`,
                    'PATCH'
                );
            }
        });
    }

    function activateGuide(type, id) {
        if (!type || !id) return;

        openConfirm({
            title: 'Aktifkan Panduan',
            message: 'Apakah Anda yakin ingin mengaktifkan kembali panduan ini?',
            action: () => {
                submitGuideStatus(
                    `${ROUTE_GUIDE_UPDATE_BASE}/${type}/${encodeURIComponent(id)}/toggle`,
                    'PATCH'
                );
            }
        });
    }

    function submitGuideStatus(action, method) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = action;
        form.className = 'hidden';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = @json(csrf_token());
        form.appendChild(csrf);

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = method;
        form.appendChild(methodInput);

        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection
