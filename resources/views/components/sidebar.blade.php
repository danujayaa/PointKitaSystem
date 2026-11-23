<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-50 flex h-dvh w-[230px] -translate-x-full flex-col overflow-visible border-r border-surface-border bg-surface-ivory text-ink-main shadow-none transition-[width,transform,box-shadow] duration-300 ease-in-out lg:translate-x-0">

    {{-- Logo --}}
    <div id="sidebarHeader"
        class="flex min-h-[76px] items-center justify-between gap-3 border-b border-surface-border px-4 py-4">

        <a class="flex min-w-0 items-center gap-3 overflow-hidden">
            <span class="sidebar-logo-text truncate text-base font-bold tracking-tight text-ink-main">
                {{ $currentStore?->name ?? 'PointKita' }}
            </span>
        </a>

        <button type="button" onclick="toggleSidebar()"
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-transparent text-ink-muted transition hover:bg-brand-100 hover:text-brand-800"
            aria-label="Ciutkan atau perluas sidebar" title="Ciutkan atau perluas sidebar">

            <span class="material-symbols-rounded text-[20px]" aria-hidden="true">
                menu
            </span>
        </button>
    </div>

    {{-- Navigation --}}
    <nav id="sidebarNav"
        class="min-h-0 flex-1 space-y-5 overflow-x-hidden overflow-y-auto px-3 py-5">

        @foreach ($pageSections as $section)
            <div class="sidebar-section px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-ink-subtle">
                {{ $section->name }}
            </div>

            <div class="mt-2 space-y-1">

                @foreach ($section->pages as $menu)
                    @if ($menu->children->isNotEmpty())
                        {{-- PARENT MENU --}}
                        @php
                            $hasActiveChild = $menu->children->contains(
                                fn($child) => $child->route_name && request()->routeIs($child->route_name . '*'),
                            );
                        @endphp

                        <div class="sidebar-menu-group w-full">

                            <button type="button"
                                class="sidebar-menu-item sidebar-menu-toggle group relative flex min-h-[42px] w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-[13px] font-medium transition-colors duration-200 hover:bg-brand-100 hover:text-brand-800 {{ $hasActiveChild ? 'bg-brand-100 font-bold text-brand-800' : 'text-ink-muted' }}"
                                aria-expanded="{{ $hasActiveChild ? 'true' : 'false' }}" onclick="toggleNavGroup(this)">

                                <span
                                    class="sidebar-menu-icon flex h-5 w-5 shrink-0 items-center justify-center {{ $hasActiveChild ? 'text-brand-900' : '' }}">
                                    <x-page-icon :name="$menu->icon" :active="$hasActiveChild" />
                                </span>

                                <span class="sidebar-menu-text min-w-0 flex-1 truncate {{ $hasActiveChild ? 'font-bold' : '' }}">
                                    {{ $menu->name }}
                                </span>

                                {{-- Badge Inventory --}}
                                @if ($menu->badge_type === 'stock_alert' && $stockAlert > 0)
                                    <span
                                        class="sidebar-menu-badge inline-flex min-w-5 items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold tabular-nums {{ $stockEmpty > 0 ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $stockAlert }}
                                    </span>
                                @endif

                                {{-- Chevron --}}
                                <span
                                    class="material-symbols-rounded text-[18px] sidebar-menu-chevron flex h-4 w-4 shrink-0 items-center justify-center transition-transform duration-200 {{ $hasActiveChild ? 'rotate-180' : '' }}" aria-hidden="true">
                                    expand_more
                                </span>

                                {{-- Tooltip --}}
                                <span
                                    class="sidebar-menu-tooltip pointer-events-none absolute left-[calc(100%+10px)] top-1/2 z-[60] hidden w-max max-w-[220px] -translate-y-1/2 rounded-lg border border-surface-border bg-white px-3 py-2 text-xs font-semibold leading-relaxed text-ink-main shadow-lg">
                                    {{ $menu->name }}
                                </span>
                            </button>

                            {{-- SUBMENU --}}
                            <div
                                class="sidebar-submenu ml-[22px] mt-1 space-y-1 border-l border-surface-border pl-3 {{ $hasActiveChild ? '' : 'hidden' }}">

                                @foreach ($menu->children as $child)
                                    @if ($child->route_name && $child->is_ready && Route::has($child->route_name))
                                        @php
                                            $isChildActive = request()->routeIs($child->route_name . '*');
                                        @endphp

                                        <a href="{{ route($child->route_name) }}"
                                            class="sidebar-submenu-item flex min-h-[36px] items-center gap-2.5 rounded-lg px-2.5 py-2 text-xs font-medium transition-colors duration-200 hover:bg-brand-100 hover:text-brand-800 {{ $isChildActive ? 'bg-brand-100 font-bold text-brand-800' : 'text-ink-muted' }}">

                                            <span
                                                class="sidebar-submenu-icon flex h-4 w-4 shrink-0 items-center justify-center {{ $isChildActive ? 'text-brand-900' : '' }}">
                                                <x-page-icon :name="$child->icon" :active="$isChildActive"/>
                                            </span>

                                            <span class="min-w-0 flex-1 truncate {{ $isChildActive ? 'font-bold' : '' }}">
                                                {{ $child->name }}
                                            </span>
                                        </a>
                                    @else
                                        <div
                                            class="sidebar-submenu-item flex min-h-[36px] cursor-not-allowed items-center gap-2.5 rounded-lg px-2.5 py-2 text-xs font-medium text-ink-subtle opacity-65">

                                            <span class="flex h-4 w-4 shrink-0 items-center justify-center">
                                                <x-page-icon :name="$child->icon" />
                                            </span>

                                            <span class="min-w-0 flex-1 truncate">
                                                {{ $child->name }}
                                            </span>

                                            <span
                                                class="sidebar-coming-soon shrink-0 rounded-md bg-surface-subtle px-1.5 py-0.5 text-[9px] font-semibold text-ink-subtle">
                                                Segera
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @elseif ($menu->route_name && Route::has($menu->route_name))
                        {{-- MENU --}}
                        @php
                            $isMenuActive = request()->routeIs($menu->route_name . '*');
                        @endphp

                        <a href="{{ route($menu->route_name) }}"
                            class="sidebar-menu-item group relative flex min-h-[42px] items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium transition-colors duration-200 hover:bg-brand-100 hover:text-brand-800 {{ $isMenuActive ? 'bg-brand-100 font-bold text-brand-800' : 'text-ink-muted' }}">

                            <span
                                class="sidebar-menu-icon flex h-5 w-5 shrink-0 items-center justify-center {{ $isMenuActive ? 'text-brand-900' : '' }}">
                                <x-page-icon :name="$menu->icon" :active="$isMenuActive"/>
                            </span>

                            <span class="sidebar-menu-text min-w-0 flex-1 truncate {{ $isMenuActive ? 'font-bold' : '' }}">
                                {{ $menu->name }}
                            </span>

                            {{-- Badge Pesanan --}}
                            @if ($menu->badge_type === 'order_pending' && isset($pendingOrders) && $pendingOrders > 0)
                                <span
                                    class="sidebar-menu-badge inline-flex min-w-5 items-center justify-center rounded-full bg-brand-100 px-1.5 py-0.5 text-[10px] font-bold text-brand-900 tabular-nums">
                                    {{ $pendingOrders }}
                                </span>
                            @endif

                            {{-- Tooltip --}}
                            <span
                                class="sidebar-menu-tooltip pointer-events-none absolute left-[calc(100%+10px)] top-1/2 z-[60] hidden w-max max-w-[220px] -translate-y-1/2 rounded-lg border border-surface-border bg-white px-3 py-2 text-xs font-semibold leading-relaxed text-ink-main shadow-lg">
                                {{ $menu->name }}
                            </span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- User --}}
    <div class="sidebar-footer border-t border-surface-border p-3">

        <div class="sidebar-user-card flex items-center gap-3 rounded-xl p-2.5">

            {{-- Avatar --}}
            <div
                class="sidebar-avatar flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-100 text-brand-800">

                @if (auth()->user()->profile_url)
                    <img src="{{ asset('storage/' . auth()->user()->profile_url) }}" alt="{{ auth()->user()->name }}"
                        class="h-full w-full object-cover">
                @else
                    <span class="material-symbols-rounded text-[22px]" aria-hidden="true">
                        person
                    </span>
                @endif
            </div>

            {{-- User Info --}}
            <div class="sidebar-user-info min-w-0 flex-1">
                <div class="truncate text-xs font-semibold text-ink-main">
                    {{ auth()->user()->name }}
                </div>

                <div class="mt-0.5 truncate text-[10px] text-ink-subtle">
                    {{ $roleLabel }} · {{ $currentStore?->name ?? 'PointKita' }}
                </div>
            </div>

            {{-- Logout --}}
            <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
                @csrf

                <button type="submit"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-ink-subtle transition hover:bg-red-50 hover:text-red-600"
                    title="Keluar" aria-label="Logout">

                    <span class="material-symbols-rounded text-[20px]" aria-hidden="true">
                        logout
                    </span>
                </button>
            </form>
        </div>
    </div>
</aside>

<script>
    /* =========================================================
    POINTKITA — SIDEBAR
    ========================================================= */

    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    const SIDEBAR_STORAGE_KEY = 'sidebar_collapsed';
    const MOBILE_BREAKPOINT = 1023;


    /* =========================================================
       HELPER
    ========================================================= */

    function isMobileSidebar() {
        return window.innerWidth <= MOBILE_BREAKPOINT;
    }


    /* =========================================================
       COLLAPSED STATE
    ========================================================= */
    function applyCollapsedState() {
        const appMain = document.getElementById('appMain');

        if (!sidebar || !appMain) return;

        const isCollapsed = sidebar.classList.contains('is-collapsed');
        const desktop = !isMobileSidebar();
        const desktopCollapsed = desktop && isCollapsed;

        /* Ukuran sidebar */
        sidebar.classList.toggle('lg:w-16', desktopCollapsed);
        sidebar.classList.toggle('lg:w-[230px]', !desktopCollapsed);

        /* Lebar ruang konten utama */
        appMain.classList.toggle('lg:pl-16', desktopCollapsed);
        appMain.classList.toggle('lg:pl-[230px]', !desktopCollapsed);

        /* Header */
        const header = document.getElementById('sidebarHeader');

        if (header) {
            header.classList.toggle('lg:flex-col', desktopCollapsed);
            header.classList.toggle('lg:justify-center', desktopCollapsed);
            header.classList.toggle('lg:gap-2.5', desktopCollapsed);
            header.classList.toggle('lg:px-2', desktopCollapsed);
        }

        /* Elemen yang disembunyikan */
        const hiddenSelectors = [
            '.sidebar-logo-text',
            '.sidebar-section',
            '.sidebar-menu-text',
            '.sidebar-menu-chevron',
            '.sidebar-menu-badge',
            '.sidebar-user-info',
            '.sidebar-logout',
            '.sidebar-coming-soon'
        ];

        hiddenSelectors.forEach(selector => {
            sidebar.querySelectorAll(selector).forEach(element => {
                element.classList.toggle('lg:hidden', desktopCollapsed);
            });
        });

        /* Navigation */
        const nav = document.getElementById('sidebarNav');

        if (nav) {
            nav.classList.toggle('lg:px-2', desktopCollapsed);
        }

        /* Menu */
        sidebar.querySelectorAll('.sidebar-menu-item').forEach(item => {
            item.classList.toggle('lg:mx-auto', desktopCollapsed);
            item.classList.toggle('lg:w-12', desktopCollapsed);
            item.classList.toggle('lg:justify-center', desktopCollapsed);
            item.classList.toggle('lg:gap-0', desktopCollapsed);
            item.classList.toggle('lg:px-0', desktopCollapsed);
        });

        /* User card */
        const userCard = sidebar.querySelector('.sidebar-user-card');

        if (userCard) {
            userCard.classList.toggle('lg:justify-center', desktopCollapsed);
            userCard.classList.toggle('lg:px-0', desktopCollapsed);
        }

        /* Footer */
        const footer = sidebar.querySelector('.sidebar-footer');

        if (footer) {
            footer.classList.toggle('lg:px-2', desktopCollapsed);
        }

        /* Submenu disembunyikan ketika collapsed */
        sidebar.querySelectorAll('.sidebar-submenu').forEach(submenu => {
            submenu.classList.toggle('lg:!hidden', desktopCollapsed);
        });

        /* Tooltip */
        sidebar.querySelectorAll('.sidebar-menu-item').forEach(item => {
            const tooltip = item.querySelector('.sidebar-menu-tooltip');

            if (!tooltip) return;

            if (!desktopCollapsed) {
                tooltip.classList.add('hidden');
                tooltip.classList.remove('block');
            }
        });
    }



    /* =========================================================
       TOOLTIP
    ========================================================= */

    function initializeSidebarTooltips() {
        if (!sidebar) return;

        sidebar.querySelectorAll('.sidebar-menu-item').forEach(item => {
            const tooltip = item.querySelector('.sidebar-menu-tooltip');

            if (!tooltip) return;

            item.addEventListener('mouseenter', () => {
                if (
                    !isMobileSidebar() &&
                    sidebar.classList.contains('is-collapsed')
                ) {
                    tooltip.classList.remove('hidden');
                    tooltip.classList.add('block');
                }
            });

            item.addEventListener('mouseleave', () => {
                tooltip.classList.add('hidden');
                tooltip.classList.remove('block');
            });
        });
    }


    /* =========================================================
       DESKTOP TOGGLE
    ========================================================= */

    function toggleSidebar() {
        if (!sidebar || isMobileSidebar()) return;

        sidebar.classList.toggle('is-collapsed');

        const isCollapsed = sidebar.classList.contains('is-collapsed');

        localStorage.setItem(
            SIDEBAR_STORAGE_KEY,
            isCollapsed ? 'true' : 'false'
        );

        applyCollapsedState();
    }


    /* =========================================================
       MOBILE DRAWER
    ========================================================= */
    function openMobileSidebar() {
        if (!sidebar || !sidebarOverlay) return;

        sidebar.classList.add('mobile-open');
        sidebar.classList.remove('-translate-x-full');

        sidebarOverlay.classList.remove('hidden');

        requestAnimationFrame(() => {
            sidebarOverlay.classList.remove('opacity-0');
            sidebarOverlay.classList.add('opacity-100');
        });

        document.body.classList.add('overflow-hidden');
    }

    function closeMobileSidebar() {
        if (!sidebar || !sidebarOverlay) return;

        sidebar.classList.remove('mobile-open');
        sidebar.classList.add('-translate-x-full');

        sidebarOverlay.classList.remove('opacity-100');
        sidebarOverlay.classList.add('opacity-0');

        document.body.classList.remove('overflow-hidden');

        setTimeout(() => {
            if (!sidebar.classList.contains('mobile-open')) {
                sidebarOverlay.classList.add('hidden');
            }
        }, 300);
    }

    /* =========================================================
       SUBMENU
    ========================================================= */

    function toggleNavGroup(button) {
        if (!button) return;

        const group = button.closest('.sidebar-menu-group');

        if (!group) return;

        const submenu = group.querySelector('.sidebar-submenu');
        const chevron = button.querySelector('.sidebar-menu-chevron');

        if (!submenu) return;

        const isOpen = !submenu.classList.contains('hidden');

        submenu.classList.toggle('hidden', isOpen);

        if (chevron) {
            chevron.classList.toggle('rotate-180', !isOpen);
        }

        button.setAttribute(
            'aria-expanded',
            String(!isOpen)
        );
    }


    /* =========================================================
       INITIALIZE SIDEBAR
    ========================================================= */

    function initializeSidebar() {
        if (!sidebar) return;

        /* Pulihkan status collapsed */
        const savedState = localStorage.getItem(SIDEBAR_STORAGE_KEY);

        if (savedState === 'true') {
            sidebar.classList.add('is-collapsed');
        }

        /* Buka otomatis submenu yang memiliki halaman aktif */
        sidebar.querySelectorAll('.sidebar-menu-group').forEach(group => {
            const activeItem = group.querySelector(
                '.sidebar-submenu-item.bg-brand-100'
            );

            if (!activeItem) return;

            const submenu = group.querySelector('.sidebar-submenu');
            const button = group.querySelector('.sidebar-menu-toggle');
            const chevron = group.querySelector('.sidebar-menu-chevron');

            if (submenu) {
                submenu.classList.remove('hidden');
            }

            if (button) {
                button.setAttribute('aria-expanded', 'true');
            }

            if (chevron) {
                chevron.classList.add('rotate-180');
            }
        });

        applyCollapsedState();
        initializeSidebarTooltips();
    }


    /* =========================================================
       MOBILE NAVIGATION
    ========================================================= */

    sidebar?.addEventListener('click', event => {
        const link = event.target.closest('a');

        if (link && isMobileSidebar()) {
            closeMobileSidebar();
        }
    });


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    window.addEventListener('resize', () => {
        if (!sidebar) return;

        if (!isMobileSidebar() && sidebar.classList.contains('mobile-open')) {
            closeMobileSidebar();
        }

        applyCollapsedState();
    });


    /* =========================================================
       KEYBOARD
    ========================================================= */

    document.addEventListener('keydown', event => {
        if (
            event.key === 'Escape' &&
            sidebar?.classList.contains('mobile-open')
        ) {
            closeMobileSidebar();
        }
    });


    /* =========================================================
       DOM READY
    ========================================================= */

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeSidebar);
    } else {
        initializeSidebar();
    }
</script>
