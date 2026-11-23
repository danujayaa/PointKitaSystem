@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    @php
        $userRole = $storeMember?->role ?? ($profile?->is_superadmin ? 'superadmin' : null);
        $canManageStore = in_array($userRole, ['owner', 'manager', 'superadmin'], true);
    @endphp

    <div class="flex min-h-full flex-col gap-5">
        {{-- Header --}}
        <div>
            <h1 class="text-lg font-bold tracking-tight text-ink-main sm:text-xl">
                Pengaturan
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Kelola
                @if ($canManageStore)
                    informasi toko, preferensi sistem, dan
                @endif akun Anda.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="pengaturan" action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data"
            class="min-w-0">
            @csrf
            @method('PUT')

            <div class="grid min-w-0 grid-cols-1 items-start gap-5 lg:grid-cols-[230px_minmax(0,1fr)]">

                {{-- NAVIGASI --}}
                <aside class="rounded-xl border border-surface-border bg-surface-card p-3">
                    <nav class="flex gap-1 overflow-x-auto lg:flex-col lg:overflow-visible">

                        @if ($canManageStore)
                            <p
                                class="hidden px-3 pb-1 pt-2 text-[11px] font-bold uppercase tracking-wider text-ink-muted lg:block">
                                Bisnis
                            </p>

                            <button type="button" id="nav-toko" data-section="toko" onclick="showSection('toko', this)"
                                class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                                <span class="material-symbols-outlined text-[20px]">store</span>
                                Informasi Toko
                            </button>

                            <button type="button" id="nav-lokalisasi" data-section="lokalisasi"
                                onclick="showSection('lokalisasi', this)"
                                class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                                <span class="material-symbols-outlined text-[20px]">language</span>
                                Lokalisasi & Operasional
                            </button>

                            <button type="button" id="nav-pajak" data-section="pajak" onclick="showSection('pajak', this)"
                                class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                                Pajak & Biaya
                            </button>

                            <button type="button" id="nav-bayar" data-section="bayar" onclick="showSection('bayar', this)"
                                class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                                <span class="material-symbols-outlined text-[20px]">payments</span>
                                Metode Pembayaran
                            </button>

                            <p
                                class="hidden px-3 pb-1 pt-5 text-[11px] font-bold uppercase tracking-wider text-ink-muted lg:block">
                                Sistem
                            </p>

                            <button type="button" id="nav-struk" data-section="struk" onclick="showSection('struk', this)"
                                class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                                <span class="material-symbols-outlined text-[20px]">print</span>
                                Template Struk
                            </button>

                            <button type="button" id="nav-fitur" data-section="fitur" onclick="showSection('fitur', this)"
                                class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                                <span class="material-symbols-outlined text-[20px]">tune</span>
                                Fitur Toko
                            </button>
                        @endif

                        <p
                            class="hidden px-3 pb-1 pt-5 text-[11px] font-bold uppercase tracking-wider text-ink-muted lg:block">
                            Akun
                        </p>

                        <button type="button" id="nav-profil" data-section="profil" onclick="showSection('profil', this)"
                            class="settings-nav-item inline-flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-ink-muted transition hover:bg-surface-container hover:text-ink-main lg:w-full">
                            <span class="material-symbols-outlined text-[20px]">person</span>
                            Profil Saya
                        </button>
                    </nav>
                </aside>

                {{-- KONTEN --}}
                <div class="min-w-0">
                    <div class="min-w-0 rounded-xl border border-surface-border bg-surface-card p-4 sm:p-6">

                        @if ($canManageStore)
                            @include('setting.section.toko')
                            @include('setting.section.lokalisasi')
                            @include('setting.section.fitur')
                            @include('setting.section.pajak')
                            @include('setting.section.pembayaran')
                            @include('setting.section.struk')
                        @endif

                        @include('setting.section.profile')

                    </div>

                    {{-- SAVE BAR --}}
                    <div id="saveBar"
                        class="sticky bottom-3 z-20 mt-4 hidden flex-col gap-3 rounded-xl border border-surface-border bg-surface-card p-4 shadow-lg sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-2 text-sm text-ink-muted">
                            <span class="material-symbols-outlined text-[20px] text-amber-600">edit_note</span>
                            Anda memiliki perubahan yang belum disimpan.
                        </div>

                        <div class="flex gap-2">
                            <button type="button" onclick="hideSave()"
                                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-surface-border px-4 py-2 text-sm font-semibold text-ink-muted transition hover:bg-surface-container">
                                Batalkan
                            </button>

                            <button type="button" id="btnSimpan" onclick="confirmSave()"
                                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2">
                                <span class="material-symbols-outlined text-[18px]">save</span>
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

<script>
    const SETTINGS_CAN_MANAGE_STORE = @json($canManageStore);
    const SETTINGS_ROLE = @json($userRole);

    const SETTINGS_SECTIONS = SETTINGS_CAN_MANAGE_STORE ? ['toko', 'lokalisasi', 'fitur', 'pajak', 'bayar', 'struk',
        'profil'
    ] : ['profil'];

    function showSection(id, button = null) {
        if (!SETTINGS_SECTIONS.includes(id)) {
            return;
        }

        SETTINGS_SECTIONS.forEach(sectionName => {
            const section = document.getElementById('s-' + sectionName);
            if (section) section.classList.add('hidden');
        });

        const target = document.getElementById('s-' + id);
        if (!target) return;

        target.classList.remove('hidden');

        document.querySelectorAll('.settings-nav-item').forEach(item => {
            item.classList.remove('bg-brand-50', 'text-brand-800', 'font-semibold');
            item.classList.add('text-ink-muted');
            item.setAttribute('aria-current', 'false');
        });

        const activeButton = button || document.getElementById('nav-' + id);

        if (activeButton) {
            activeButton.classList.add('bg-brand-50', 'text-brand-800', 'font-semibold');
            activeButton.classList.remove('text-ink-muted');
            activeButton.setAttribute('aria-current', 'page');
        }
    }

    function showSave() {
        document.getElementById('saveBar')?.classList.remove('hidden');
    }

    function hideSave() {
        document.getElementById('saveBar')?.classList.add('hidden');
    }

    function confirmSave() {
        if (typeof openConfirm === 'function') {
            openConfirm({
                title: 'Simpan Pengaturan',
                message: 'Apakah Anda yakin akan menyimpan perubahan pengaturan?',
                action: () => document.getElementById('pengaturan').requestSubmit()
            });
        } else {
            if (confirm('Simpan perubahan pengaturan?')) {
                document.getElementById('pengaturan').requestSubmit();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const initialSection = SETTINGS_CAN_MANAGE_STORE ? 'toko' : 'profil';
        showSection(initialSection);

        const form = document.getElementById('pengaturan');
        if (!form) return;

        form.querySelectorAll('input, textarea, select').forEach(element => {
            if (element.type === 'hidden' || element.type === 'file') return;

            element.addEventListener('input', showSave);
            element.addEventListener('change', showSave);
        });

        // Menyimpan status sidebar agar tetap konsisten dengan layout aplikasi.
        const sidebar = document.getElementById('sidebar');

        if (sidebar && localStorage.getItem('sb_collapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }
    });
</script>
