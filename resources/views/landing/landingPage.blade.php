<!DOCTYPE html>

<html class="scroll-smooth" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>PointKita - Kelola Bisnis Tanpa Ribet</title>
    <!-- Google Fonts: Plus Jakarta Sans & Newsreader -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style data-purpose="decorations">
        .organic-shape {
            background: radial-gradient(circle at 85% 15%, rgba(127, 168, 100, 0.3) 0%, rgba(34, 66, 41, 0) 70%),
                radial-gradient(circle at 15% 85%, rgba(206, 224, 190, 0.22) 0%, rgba(34, 66, 41, 0) 65%);
        }

        .grid-pattern {
            background-size: 28px 28px;
            background-image: radial-gradient(circle, #E3E2D8 0.85px, transparent 0.85px);
        }
    </style>
</head>

<body
    class="bg-surface-ivory text-ink-main antialiased selection:bg-brand-200 selection:text-brand-900 font-sans min-h-screen flex flex-col justify-between">
    <!-- BEGIN: MainHeader -->
    <header
        class="w-full bg-surface-ivory/90 backdrop-blur-md sticky top-0 z-50 border-b border-surface-border/70 transition-all duration-200"
        data-purpose="navbar">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo PointKita -->
            <a class="flex items-center group" href="#">
                <img src="{{ asset('img/logo.svg') }}" alt="Logo Point Kita">
            </a>
            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-9 text-[15px] font-medium text-ink-muted">
                <a class="hover:text-brand-800 transition-colors" href="#fitur">Fitur</a>
                <a class="hover:text-brand-800 transition-colors" href="#solusi">Solusi</a>
                <a class="hover:text-brand-800 transition-colors" href="#faq">FAQ</a>
            </nav>
            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
                <a class="text-[14px] font-semibold text-ink-main hover:text-brand-800 px-4 py-2 rounded-full transition-colors"
                    href="/login">
                    Masuk
                </a>
                <a class="text-[14px] font-semibold text-white bg-brand-800 hover:bg-brand-900 shadow-sm hover:shadow px-5 py-2.5 rounded-full transition-all"
                    href="/register">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </header>
    <!-- END: MainHeader -->
    <main>
        @include('landing.sections.hero')

        @include('landing.sections.fitur')

        @include('landing.sections.solution')

        @include('landing.sections.faq')

        @include('landing.sections.cta')
    </main>
    <!-- BEGIN: Footer -->
    <footer class="border-t border-surface-border py-12" data-purpose="footer">
        @include('landing.sections.footer')
    </footer>
    <!-- END: Footer -->
    <!-- BEGIN: Scripts -->
    <script data-purpose="initialize-lucide">
        // Render lucide icons throughout the page
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
    <!-- END: Scripts -->
</body>

</html>
