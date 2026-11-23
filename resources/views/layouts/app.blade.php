<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title', 'PointKita')
        @if ($currentStore)
            — {{ $currentStore->name }}
        @endif
    </title>

    {{-- Favicon toko --}}
    @if ($currentStore?->logo_url)
        <link rel="icon" type="image/png"
            href="{{ asset('storage/' . $currentStore->logo_url) }}?v={{ $currentStore->updated_at?->timestamp }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('img/pointkita.svg') }}">
    @endif

    {{-- Fonts --}}

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Application CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen overflow-x-hidden bg-surface-ivory font-sans text-ink-main antialiased">

    @include('components.toast')

    {{-- Mobile overlay --}}
    <div id="sidebarOverlay"
        class="fixed inset-0 z-40 hidden bg-ink-main/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 lg:hidden"
        onclick="closeMobileSidebar()" aria-hidden="true">
    </div>

    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Main layout --}}
    <div id="appMain"
        class="main min-h-screen min-w-0 w-full pl-0 transition-[padding] duration-300 ease-in-out lg:pl-[230px]">
        {{-- Mobile topbar --}}
        <header
            class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-surface-border bg-surface-ivory/95 px-4 backdrop-blur-md lg:hidden sm:px-6">
            <button type="button" onclick="openMobileSidebar()"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-transparent text-ink-main transition hover:bg-brand-50 hover:text-brand-800"
                aria-label="Buka navigasi" aria-controls="sidebar" aria-expanded="false" id="mobileMenuButton">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </header>

        {{-- Page content --}}
        <main class="min-w-0 w-full px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-8">
            <div class="mx-auto min-w-0 w-full max-w-[1600px]">
                @yield('content')
            </div>
        </main>
    </div>

    @include('components.async-modal')
    @include('components.async-drawer')
    @include('components.async-scripts')
    <x-confirm-modal />

    {{-- Libraries --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/confirm.js') }}"></script>
    <script src="{{ asset('js/utils.js') }}"></script>
    <script src="{{ asset('js/toast.js') }}"></script>

    @stack('scripts')

</body>

</html>
