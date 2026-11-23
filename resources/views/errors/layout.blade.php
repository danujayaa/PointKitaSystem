<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('code') — @yield('title') | PointKita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9fc;
            color: #0f172a;
        }

        /* =========================
           PAGE
        ========================= */

        .error-page {
            position: relative;
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 30px 20px;

            overflow: hidden;
        }

        /* =========================
           BACKGROUND
        ========================= */

        .background-shape {
            position: absolute;

            border-radius: 999px;

            pointer-events: none;

            opacity: .55;
        }

        .shape-one {
            width: 420px;
            height: 420px;

            top: -220px;
            left: -180px;

            background: #eef3ff;
        }

        .shape-two {
            width: 360px;
            height: 360px;

            right: -170px;
            bottom: -190px;

            background: #f1f5ff;
        }

        /* =========================
           CARD
        ========================= */

        .error-card {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 820px;

            padding: 34px 36px 30px;

            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 12px;

            box-shadow:
                0 12px 30px rgba(15, 23, 42, .08),
                0 2px 6px rgba(15, 23, 42, .04);

            overflow: hidden;
        }

        .error-card::before {
            content: '';

            position: absolute;

            top: 0;
            left: 0;
            right: 0;

            height: 5px;

            background: #c9003d;
        }

        /* =========================
           STATUS
        ========================= */

        .error-status {
            display: inline-flex;
            align-items: center;

            gap: 8px;

            padding: 5px 13px;
            margin-bottom: 24px;

            border-radius: 999px;

            background: #eef3ff;

            color: #c9003d;

            font-size: 10px;
            font-weight: 600;

            letter-spacing: .04em;
        }

        .status-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: #e2557d;
        }

        .status-divider {
            color: #b7c1d4;
        }

        .status-sync {
            color: #aeb9ce;

            font-size: 9px;
            font-weight: 500;
        }

        /* =========================
           CODE
        ========================= */

        .error-code-wrapper {
            text-align: center;
        }

        .error-code {
            position: relative;

            display: inline-block;

            margin: 0;

            font-size: clamp(92px, 15vw, 150px);

            line-height: .85;

            font-weight: 700;

            letter-spacing: -8px;

            color: #071426;
        }

        .error-code::after {
            content: '';

            position: absolute;

            left: -5px;
            right: -5px;

            top: 52%;

            height: 2px;

            background: #f07a98;

            transform: rotate(-1deg);

            opacity: .85;
        }

        /* =========================
           BARCODE
        ========================= */

        .barcode {
            width: 225px;
            height: 21px;

            margin: 18px auto 8px;

            background:
                repeating-linear-gradient(90deg,
                    #263449 0,
                    #263449 2px,
                    transparent 2px,
                    transparent 4px,
                    #263449 4px,
                    #263449 7px,
                    transparent 7px,
                    transparent 9px,
                    #263449 9px,
                    #263449 10px,
                    transparent 10px,
                    transparent 13px);
        }

        .error-meta {
            display: flex;
            justify-content: center;

            gap: 28px;

            color: #6b7280;

            font-family: monospace;
            font-size: 8px;

            letter-spacing: .06em;
        }

        /* =========================
           CONTENT
        ========================= */

        .error-title {
            margin: 20px 0 5px;
            text-align: center;
            font-size: 25px;
            line-height: 1.3;
            font-weight: 600;
            color: #071426;
        }

        .error-description {
            max-width: 610px;
            margin: 0 auto;
            text-align: center;
            font-size: 13.5px;
            line-height: 1.65;
            color: #334155;
        }

        /* =========================
           ACTIONS
        ========================= */

        .error-actions {
            display: flex;

            justify-content: center;
            align-items: center;

            gap: 8px;

            margin-top: 22px;
        }

        .error-btn {
            min-height: 46px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 9px;

            padding: 0 20px;

            border: 0;
            border-radius: 10px;

            text-decoration: none;

            font-family: inherit;

            font-size: 12px;
            font-weight: 500;

            cursor: pointer;

            transition: .15s ease;
        }

        .error-btn svg {
            width: 16px;
            height: 16px;

            flex-shrink: 0;
        }

        .error-btn-primary {
            min-width: 220px;

            background: #071426;
            color: #ffffff;

            box-shadow:
                0 3px 8px rgba(7, 20, 38, .16);
        }

        .error-btn-primary:hover {
            background: #0d1d32;

            transform: translateY(-1px);
        }

        .error-btn-secondary {
            background: #eaf0ff;
            color: #334155;
        }

        .error-btn-secondary:hover {
            background: #e1e9fb;
        }

        .error-btn-help {
            background: #eef3ff;
            color: #334155;
        }

        .error-btn-help:hover {
            background: #e5ecfb;
        }

        .shortcut {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            min-width: 24px;
            height: 19px;

            padding: 0 5px;

            border-radius: 4px;

            background: rgba(255, 255, 255, .13);

            color: #cbd5e1;

            font-size: 9px;
            font-family: monospace;
        }

        /* =========================
           SHORTCUT
        ========================= */

        .error-shortcuts {
            display: flex;

            justify-content: center;
            align-items: center;

            gap: 12px;

            margin-top: 17px;

            color: #64748b;

            font-size: 10px;
        }

        .shortcut-key {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            min-width: 24px;
            height: 20px;

            padding: 0 5px;

            margin-right: 4px;

            border-radius: 4px;

            background: #edf2fb;

            color: #334155;

            font-family: monospace;
            font-size: 9px;
            font-weight: 600;
        }

        .shortcut-separator {
            color: #cbd5e1;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 700px) {
            .error-card {
                padding: 28px 20px 24px;
            }

            .error-actions {
                flex-direction: column;
            }

            .error-btn {
                width: 100%;
            }

            .error-btn-primary {
                min-width: 0;
            }

            .error-shortcuts {
                flex-wrap: wrap;
            }

            .error-meta {
                gap: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <main class="error-page">

        <div class="background-shape shape-one"></div>
        <div class="background-shape shape-two"></div>

        <section class="error-card">

            {{-- =========================
                 STATUS
            ========================== --}}

            <div class="error-status">

                <span class="status-dot"></span>

                <span>
                    @yield('status', 'SYSTEM STATUS')
                </span>

                @hasSection('status_extra')
                    <span class="status-divider">|</span>

                    <span class="status-sync">
                        @yield('status_extra')
                    </span>
                @endif

            </div>


            {{-- =========================
                 CODE
            ========================== --}}

            <div class="error-code-wrapper">

                <div class="error-code">
                    @yield('code')
                </div>
                <div class="barcode"></div>
                <div class="error-meta">
                    <span>
                        @yield('meta_left', 'POS*SYSTEM*NULL')
                    </span>

                    <span>
                        @yield('meta_right', 'CHECKSUM: 0x0000')
                    </span>
                </div>
            </div>

            {{-- =========================
                 TITLE
            ========================== --}}
            <h1 class="error-title">
                @yield('page_title')
            </h1>

            {{-- =========================
                 DESCRIPTION
            ========================== --}}
            <div class="error-description">
                @yield('description')
            </div>

            {{-- =========================
                 ACTIONS
            ========================== --}}
            <div class="error-actions">
                @yield('actions')
                @include('errors.partials.direct-navigation')
            </div>
        </section>
    </main>
    @stack('scripts')

</body>

</html>
