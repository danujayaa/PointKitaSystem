<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PointKita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <div class="page">

        <!-- ── LEFT PANEL ── -->
        <div class="left-panel">
            <a href="/" class="panel-logo">
                <span class="logo-dot"></span>
                PointKita
            </a>

            <div class="panel-body">
                <div class="panel-eyebrow">
                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 5.5l2 2 4-4" />
                    </svg>
                    Sistem POS Terpercaya
                </div>
                <h2 class="panel-title">Satu Platform,<br><em>Semua Terkendali</em></h2>
                <p class="panel-desc">Kelola kasir, stok, laporan, dan karyawan dalam satu dashboard yang simpel. Fokus berbisnis, biarkan PointKita yang urus sisanya.</p>

                <div class="panel-stats">
                    <div>
                        <div class="pstat-val">2.000+</div>
                        <div class="pstat-lbl">Pengguna aktif</div>
                    </div>
                    <div class="pstat-divider"></div>
                    <div>
                        <div class="pstat-val">99.9%</div>
                        <div class="pstat-lbl">Uptime server</div>
                    </div>
                    <div class="pstat-divider"></div>
                    <div>
                        <div class="pstat-val">4.9★</div>
                        <div class="pstat-lbl">Rating pengguna</div>
                    </div>
                </div>

                <img src="{{ asset('img/illustration.svg') }}" alt="Ilustrasi PointKita" class="panel-illustration">
            </div>

            <div class="panel-bottom">
                <p class="panel-quote">"Sejak pakai PointKita, laporan harian saya selesai dalam hitungan menit."<br><strong style="color:rgba(255,255,255,.7);font-style:normal;font-size:12px">— Budi S., Pemilik Warung</strong></p>
            </div>
        </div>

        <!-- ── RIGHT PANEL ── -->
        <div class="right-panel">
            <div class="form-card">

                <div class="form-header">
                    <div class="form-eyebrow">Selamat datang kembali</div>
                    <h1 class="form-title">Masuk ke Akun</h1>
                    <p class="form-sub">Silakan masukkan email dan kata sandi Anda untuk melanjutkan.</p>
                </div>

                <!-- Flash messages -->
                @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <div class="input-icon-wrap">
                            <span class="input-prefix-icon">
                                <svg width="15" height="15" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="2" y="4" width="14" height="11" rx="2" />
                                    <path d="M2 7l7 5 7-5" />
                                </svg>
                            </span>
                            <input type="email" id="email" name="email" placeholder="contoh@gmail.com" required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="password-wrap input-icon-wrap">
                            <span class="input-prefix-icon">
                                <svg width="15" height="15" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="8" width="10" height="8" rx="2" />
                                    <path d="M6 8V6a3 3 0 016 0v2" />
                                </svg>
                            </span>
                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required style="padding-left:40px">
                            <button type="button" class="toggle-pw" onclick="togglePw('password', this)">
                                <svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7" class="icon-eye">
                                    <path d="M1.5 9C3 5.5 5.7 3.5 9 3.5S15 5.5 16.5 9C15 12.5 12.3 14.5 9 14.5S3 12.5 1.5 9z" />
                                    <circle cx="9" cy="9" r="2.5" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember + Forgot -->
                    <div class="form-footer-row">
                        <label class="remember-wrap">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a href="#" class="forgot-link">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="btn-submit">
                        Masuk
                        <!-- <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M2 7h10M8 3l4 4-4 4"/>
          </svg> -->
                    </button>

                </form>

                <div class="bottom-text">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a>
                </div>

                <div class="trust-badges">
                    <div class="trust-item">
                        <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="#639922" stroke-width="1.8">
                            <path d="M7 1l1.5 3.5L12 5l-2.5 2.5.5 3.5L7 9.5 4 11l.5-3.5L2 5l3.5-.5L7 1z" />
                        </svg>
                        SSL Terenkripsi
                    </div>
                    <div class="trust-item">
                        <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="#639922" stroke-width="1.8">
                            <path d="M7 2L3 4v4c0 2.5 1.8 4.5 4 5 2.2-.5 4-2.5 4-5V4L7 2z" />
                        </svg>
                        Data Aman
                    </div>
                    <div class="trust-item">
                        <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="#639922" stroke-width="1.8">
                            <circle cx="7" cy="7" r="5.5" />
                            <path d="M4.5 7l2 2 3-3" />
                        </svg>
                        Gratis 30 Hari
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script>
        function togglePw(id, btn) {
            const input = document.getElementById(id);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.querySelector('svg').style.color = isHidden ? '#3B6D11' : '';
        }

        function handleLogin(e) {
            e.preventDefault();
            showToast('error', 'Login Gagal', 'Email atau kata sandi yang Anda masukkan salah. Silakan coba lagi.');
        }

        const ICONS = {
            success: `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10l4 4 8-7"/></svg>`,
            error: `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10" cy="10" r="8"/><line x1="7" y1="7" x2="13" y2="13"/><line x1="13" y1="7" x2="7" y2="13"/></svg>`,
            warning: `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2L2 17h16L10 2z"/><line x1="10" y1="9" x2="10" y2="13"/><circle cx="10" cy="15.5" r="0.8" fill="currentColor" stroke="none"/></svg>`,
            info: `<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10" cy="10" r="8"/><line x1="10" y1="7" x2="10" y2="10"/><circle cx="10" cy="13.5" r="0.8" fill="currentColor" stroke="none"/></svg>`,
        };

        const DURATION = 5000; // ms

        function showToast(type, title, message) {
            const container = document.getElementById('toast-container');

            // Hapus toast lama yang sudah ada (tumpuk maks 3)
            const existing = container.querySelectorAll('.toast');
            if (existing.length >= 3) {
                closeToast(existing[0]);
            }

            const id = 'toast-' + Date.now();
            const toast = document.createElement('div');
            toast.id = id;
            toast.className = `toast ${type}`;
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
      <div class="toast__icon">${ICONS[type] || ICONS.info}</div>
      <div class="toast__body">
        <p class="toast__title">${title}</p>
        <p class="toast__msg">${message}</p>
      </div>
      <button class="toast__close" onclick="closeToast(this.closest('.toast'))" aria-label="Tutup">
        <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="1" y1="1" x2="13" y2="13"/>
          <line x1="13" y1="1" x2="1" y2="13"/>
        </svg>
      </button>
      <div class="toast__bar" style="--dur:${DURATION / 1000}s"></div>
    `;

            container.appendChild(toast);

            // Auto-dismiss
            let timer = setTimeout(() => closeToast(toast), DURATION);

            // Pause saat hover
            toast.addEventListener('mouseenter', () => {
                clearTimeout(timer);
                toast.querySelector('.toast__bar').style.animationPlayState = 'paused';
            });
            toast.addEventListener('mouseleave', () => {
                toast.querySelector('.toast__bar').style.animationPlayState = 'running';
                timer = setTimeout(() => closeToast(toast), 1800);
            });
        }

        function closeToast(toast) {
            if (!toast || toast.classList.contains('leaving')) return;
            toast.classList.add('leaving');
            toast.addEventListener('animationend', () => toast.remove(), {
                once: true
            });
        }

        // ── Auto-tampilkan toast dari PHP flash (simulasi) ──
        // Di Laravel nyata, ini di-generate oleh Blade template:
        //   @if(session('toast'))
        //   <script>showToast(...);<\/script>
        //   @endif
        window.addEventListener('DOMContentLoaded', () => {
            // Simulasi toast "register berhasil" yang datang dari redirect
            setTimeout(() => {
                showToast(
                    'success',
                    'Akun berhasil dibuat! 🎉',
                    'Selamat datang, Danu Jaya! Silakan masuk dengan akun baru Anda.'
                );
            }, 600);
        });
    </script>

</body>

</html>
