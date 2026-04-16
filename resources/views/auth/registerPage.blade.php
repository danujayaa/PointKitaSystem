<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — PointKita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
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
                    Mulai dalam 3 langkah
                </div>
                <h2 class="panel-title">Bisnis Lebih Rapi<br>Mulai <em>Hari Ini</em></h2>
                <p class="panel-desc">Buat akun dan langsung nikmati semua fitur PointKita secara gratis selama 30 hari. Tanpa kartu kredit.</p>

                <div class="steps">
                    <div class="step">
                        <div class="step-num">1</div>
                        <div>
                            <div class="step-title">Buat akun gratis</div>
                            <div class="step-sub">Daftar hanya butuh 1 menit</div>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-num">2</div>
                        <div>
                            <div class="step-title">Atur produk & kasir</div>
                            <div class="step-sub">Tambahkan produk dan mulai berjualan</div>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-num">3</div>
                        <div>
                            <div class="step-title">Pantau bisnis Anda</div>
                            <div class="step-sub">Laporan otomatis setiap hari</div>
                        </div>
                    </div>
                </div>

                <img src="{{ asset('img/illustration.svg') }}" alt="Ilustrasi PointKita" class="panel-illustration">
            </div>

            <div class="panel-bottom">
                <p class="panel-quote">"PointKita mengubah cara saya mengelola warung. Sekarang semua tercatat rapi."<br><strong style="color:rgba(255,255,255,.65);font-style:normal;font-size:12px">— Siti R., Warung Makan</strong></p>
            </div>
        </div>

        <!-- ── RIGHT PANEL ── -->
        <div class="right-panel">
            <div class="form-card">

                <div class="form-header">
                    <div class="form-eyebrow">Bergabung sekarang</div>
                    <h1 class="form-title">Buat Akun Baru</h1>
                    <p class="form-sub">Mulai kelola bisnis Anda bersama <strong>PointKita</strong> secara gratis.</p>
                </div>

                <!-- Flash messages -->
                @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <!-- Nama -->
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <div class="input-icon-wrap">
                            <span class="input-prefix-icon">
                                <svg width="15" height="15" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="9" cy="6" r="3.5" />
                                    <path d="M3 16c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                </svg>
                            </span>
                            <input type="text" id="name" name="name" placeholder="Nama lengkap Anda" required>
                        </div>
                    </div>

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
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required style="padding-left:40px" oninput="checkStrength(this.value)">
                            <button type="button" class="toggle-pw" onclick="togglePw('password', this)">
                                <svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M1.5 9C3 5.5 5.7 3.5 9 3.5S15 5.5 16.5 9C15 12.5 12.3 14.5 9 14.5S3 12.5 1.5 9z" />
                                    <circle cx="9" cy="9" r="2.5" />
                                </svg>
                            </button>
                        </div>
                        <div class="pw-strength" id="pwStrength" style="display:none">
                            <div class="pw-bars">
                                <div class="pw-bar" id="bar1"></div>
                                <div class="pw-bar" id="bar2"></div>
                                <div class="pw-bar" id="bar3"></div>
                                <div class="pw-bar" id="bar4"></div>
                            </div>
                            <span class="pw-label" id="pwLabel">—</span>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div class="password-wrap input-icon-wrap">
                            <span class="input-prefix-icon">
                                <svg width="15" height="15" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M3 9l4 4 8-7" />
                                </svg>
                            </span>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required style="padding-left:40px">
                            <button type="button" class="toggle-pw" onclick="togglePw('password_confirmation', this)">
                                <svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M1.5 9C3 5.5 5.7 3.5 9 3.5S15 5.5 16.5 9C15 12.5 12.3 14.5 9 14.5S3 12.5 1.5 9z" />
                                    <circle cx="9" cy="9" r="2.5" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="terms-wrap">
                        <input type="checkbox" id="terms" required>
                        <span>Saya setuju dengan <a href="#">Syarat Penggunaan</a> dan <a href="#">Kebijakan Privasi</a> PointKita</span>
                    </div>

                    <button type="submit" class="btn-submit">
                        Buat Akun Sekarang
                    </button>

                </form>

                <div class="bottom-text">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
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

        function checkStrength(val) {
            const el = document.getElementById('pwStrength');
            const label = document.getElementById('pwLabel');
            const bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];

            if (!val) {
                el.style.display = 'none';
                return;
            }
            el.style.display = 'block';

            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            bars.forEach((b, i) => {
                b.className = 'pw-bar';
                if (i < score) {
                    if (score <= 1) b.classList.add('weak');
                    else if (score <= 2) b.classList.add('medium');
                    else b.classList.add('strong');
                }
            });

            label.textContent = score <= 1 ? 'Lemah' : score <= 2 ? 'Cukup' : score === 3 ? 'Kuat' : 'Sangat kuat';
            label.style.color = score <= 1 ? '#E24B4A' : score <= 2 ? '#BA7517' : '#3B6D11';
        }
    </script>

</body>

</html>
