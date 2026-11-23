@php
    // Normalisasi flash message ke format toast
    $toast = null;

    if (session('toast')) {
        $toast = session('toast');
    } elseif (session('success')) {
        $toast = ['type' => 'success', 'title' => 'Berhasil', 'message' => session('success')];
    } elseif (session('error')) {
        $toast = ['type' => 'error', 'title' => 'Terjadi Kesalahan', 'message' => session('error')];
    } elseif (session('warning')) {
        $toast = ['type' => 'warning', 'title' => 'Perhatian', 'message' => session('warning')];
    } elseif (session('info')) {
        $toast = ['type' => 'info', 'title' => 'Informasi', 'message' => session('info')];
    }
@endphp

{{-- Container global — SELALU ada, bukan hanya saat ada flash --}}
<div id="toast-container" aria-live="polite" aria-atomic="true"></div>

{{-- Template SVG per tipe — dipakai JS untuk clone --}}
<template id="toast-tpl">
    <div class="toast" role="alert">
        <div class="toast__icon"></div>
        <div class="toast__body">
            <p class="toast__title"></p>
            <p class="toast__message"></p>
        </div>
        <div class="toast__progress"></div>
        <button class="toast__close" type="button" aria-label="Tutup">
            <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="1" y1="1" x2="13" y2="13" />
                <line x1="13" y1="1" x2="1" y2="13" />
            </svg>
        </button>
    </div>
</template>

{{-- Template icon per tipe --}}
<template id="toast-icon-success">
    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
        stroke-linejoin="round">
        <path d="M4 10l4 4 8-7" />
    </svg>
</template>
<template id="toast-icon-error">
    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
        <circle cx="10" cy="10" r="8" />
        <line x1="7" y1="7" x2="13" y2="13" />
        <line x1="13" y1="7" x2="7" y2="13" />
    </svg>
</template>
<template id="toast-icon-warning">
    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
        stroke-linejoin="round">
        <path d="M10 2L2 17h16L10 2z" />
        <line x1="10" y1="9" x2="10" y2="13" />
        <circle cx="10" cy="15.5" r="0.5" fill="currentColor" stroke="none" />
    </svg>
</template>
<template id="toast-icon-info">
    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
        <circle cx="10" cy="10" r="8" />
        <line x1="10" y1="7" x2="10" y2="10" />
        <circle cx="10" cy="13.5" r="0.5" fill="currentColor" stroke="none" />
    </svg>
</template>

{{-- Render flash pertama dari server (opsional, biar tidak flicker) --}}
@if ($toast)
    <script>
        window.__INITIAL_TOAST__ = @json($toast);
    </script>
@endif


<style>
    /* ── Toast Container ── */
    #toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    /* ── Toast Card ── */
    .toast {
        pointer-events: all;
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        width: 360px;
        padding: 16px 16px 16px 18px;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(0, 0, 0, .08);
        box-shadow:
            0 4px 6px -1px rgba(0, 0, 0, .07),
            0 10px 30px -5px rgba(0, 0, 0, .12);
        overflow: hidden;

        /* Masuk dari kanan */
        animation: toastSlideIn .4s cubic-bezier(.22, .61, .36, 1) both;
    }

    .toast.toast--leaving {
        animation: toastSlideOut .3s cubic-bezier(.55, 0, 1, .45) forwards;
    }

    @keyframes toastSlideIn {
        from {
            opacity: 0;
            transform: translateX(110%) scale(.95);
        }

        to {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
    }

    @keyframes toastSlideOut {
        from {
            opacity: 1;
            transform: translateX(0) scale(1);
            max-height: 120px;
            margin-bottom: 0;
        }

        to {
            opacity: 0;
            transform: translateX(110%) scale(.95);
            max-height: 0;
            margin-bottom: -10px;
            padding-top: 0;
            padding-bottom: 0;
        }
    }

    /* ── Left accent bar by type ── */
    .toast::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        border-radius: 14px 0 0 14px;
    }

    .toast--success::before {
        background: #3B6D11;
    }

    .toast--error::before {
        background: #A32D2D;
    }

    .toast--warning::before {
        background: #854F0B;
    }

    .toast--info::before {
        background: #185FA5;
    }

    /* ── Icon bubble ── */
    .toast__icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .toast__icon svg {
        width: 18px;
        height: 18px;
    }

    .toast--success .toast__icon {
        background: #EAF3DE;
        color: #3B6D11;
    }

    .toast--error .toast__icon {
        background: #FCEBEB;
        color: #A32D2D;
    }

    .toast--warning .toast__icon {
        background: #FAEEDA;
        color: #854F0B;
    }

    .toast--info .toast__icon {
        background: #E6F1FB;
        color: #185FA5;
    }

    /* ── Body ── */
    .toast__body {
        flex: 1;
        min-width: 0;
    }

    .toast__title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        color: #1E1E1C;
        margin: 0 0 3px;
        line-height: 1.3;
    }

    .toast__message {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12.5px;
        color: #5F5E5A;
        margin: 0;
        line-height: 1.5;
    }

    /* ── Progress bar ── */
    .toast__progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        border-radius: 0 0 14px 14px;
        animation: toastProgress 4s linear forwards;
        transform-origin: left;
    }

    .toast--success .toast__progress {
        background: #639922;
    }

    .toast--error .toast__progress {
        background: #E24B4A;
    }

    .toast--warning .toast__progress {
        background: #BA7517;
    }

    .toast--info .toast__progress {
        background: #378ADD;
    }

    @keyframes toastProgress {
        from {
            width: 100%;
        }

        to {
            width: 0%;
        }
    }

    /* ── Close button ── */
    .toast__close {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: none;
        border: none;
        cursor: pointer;
        color: #888780;
        border-radius: 6px;
        transition: background .12s, color .12s;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .toast__close:hover {
        background: #EEEDE8;
        color: #1E1E1C;
    }

    .toast__close svg {
        width: 10px;
        height: 10px;
    }

    /* Dark mode */
    @media (prefers-color-scheme: dark) {
        .toast {
            background: #1E1E1C;
            border-color: rgba(255, 255, 255, .1);
        }

        .toast__title {
            color: #F7F6F2;
        }

        .toast__message {
            color: #888780;
        }
    }

    /* Mobile */
    @media (max-width: 480px) {
        #toast-container {
            left: 16px;
            right: 16px;
            top: 16px;
        }

        .toast {
            width: 100%;
        }
    }
</style>
