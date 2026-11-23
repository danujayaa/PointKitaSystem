@php
    $user = auth()->user();

    $role = strtolower((string) ($user->role ?? ''));

    $isSuperadmin = $role === 'superadmin';
@endphp


@if (!$user)
    {{-- =========================
         GUEST
    ========================== --}}

    <a href="{{ route('login') }}" class="error-btn error-btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <path d="M10 17l5-5-5-5"></path>
            <path d="M15 12H3"></path>
        </svg>
        <span>Masuk</span>
    </a>
@elseif ($isSuperadmin)
    {{-- =========================
         SUPERADMIN
    ========================== --}}
    <a href="{{ route('superadmin.dashboard.index') }}" class="error-btn error-btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
        </svg>
        <span>Dashboard</span>
    </a>
@else
    {{-- =========================
         OWNER / USER
    ========================== --}}

    <a href="{{ route('dashboard.index') }}" class="error-btn error-btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
        </svg>
        <span>Dashboard</span>
    </a>
@endif
