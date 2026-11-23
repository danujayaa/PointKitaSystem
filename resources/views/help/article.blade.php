
@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="flex min-h-16 items-center border-b border-stone-200 bg-white px-5 sm:px-8">
        <span class="text-lg font-semibold text-stone-800">Bantuan</span>
    </div>

    <main class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <article class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">

            {{-- Header artikel --}}
            <div class="border-b border-stone-100 px-5 py-6 sm:px-8 sm:py-8">
                <a
                    href="{{ route('help.index') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-stone-500 transition hover:text-[#416B27]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 18-6-6 6-6M9 12h12"/>
                    </svg>
                    Kembali ke Bantuan
                </a>

                <div class="mt-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-[#416B27]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3.75h8l4 4v12.5H6zM14 3.75v4h4M9 12h6M9 16h6"/>
                        </svg>
                        Panduan Pengguna
                    </span>

                    <h1 class="mt-4 text-2xl font-bold leading-tight tracking-tight text-stone-800 sm:text-3xl lg:text-4xl">
                        {{ $article->title }}
                    </h1>

                    <div class="mt-4 flex items-center gap-2 text-sm text-stone-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l2.5 1.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <span>{{ number_format($article->views) }} kali dibaca</span>
                    </div>
                </div>
            </div>

            {{-- Isi artikel --}}
            <div class="px-5 py-7 sm:px-8 sm:py-10">
                <div class="whitespace-pre-line break-words text-sm leading-8 text-stone-600 sm:text-base">
                    {{ $article->content }}
                </div>
            </div>

            {{-- Footer --}}
            <div class="border-t border-stone-100 bg-[#FAF9F5] px-5 py-5 sm:px-8">
                <a
                    href="{{ route('help.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#224229] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#416B27]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 18-6-6 6-6M9 12h12"/>
                    </svg>
                    Kembali ke Pusat Bantuan
                </a>
            </div>
        </article>
    </main>
@endsection
