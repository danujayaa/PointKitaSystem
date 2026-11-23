# PointKita — Sistem Point of Sale (POS)

<p align="center">
  <strong>Sistem pengelolaan bisnis yang praktis, terstruktur, dan efisien.</strong><br>
  Aplikasi Point of Sale berbasis web untuk retail, kafe, dan restoran.
</p>

---

## Tentang PointKita

PointKita merupakan aplikasi Point of Sale (POS) berbasis web yang dikembangkan untuk membantu pelaku usaha dalam mengelola aktivitas operasional bisnis.

Aplikasi ini dirancang untuk mendukung berbagai jenis usaha, seperti retail, kafe, dan restoran, dengan sistem pengelolaan yang disesuaikan berdasarkan kebutuhan masing-masing jenis bisnis.

Melalui PointKita, pengguna dapat mengelola transaksi penjualan, produk, inventori, pelanggan, karyawan, serta memantau aktivitas bisnis melalui dashboard dan laporan.

## Fitur Utama

- **Kasir dan Penjualan** — Mengelola transaksi penjualan dengan proses yang praktis.
- **Metode Pembayaran** — Mendukung pembayaran tunai dan QRIS.
- **Manajemen Produk** — Mengelola produk, kategori, varian, dan informasi produk.
- **Manajemen Inventori** — Memantau stok serta mencatat pergerakan barang.
- **Manajemen Pelanggan** — Mengelola informasi pelanggan.
- **Manajemen Karyawan** — Mengelola akun karyawan dan kasir.
- **Hak Akses Pengguna** — Mengatur akses berdasarkan peran dan izin pengguna.
- **Dashboard dan Laporan** — Menyajikan informasi aktivitas dan performa bisnis.
- **Multi-Store Management** — Mendukung pengelolaan beberapa toko dalam satu sistem.

## Dukungan Jenis Bisnis

PointKita dikembangkan dengan mempertimbangkan kebutuhan operasional beberapa jenis usaha.

- **Retail:** Pengelolaan produk, kategori, persediaan, dan transaksi penjualan.
- **Kafe:** Pengelolaan menu, produk, dan transaksi penjualan.
- **Restoran:** Pengelolaan produk makanan dan minuman serta aktivitas transaksi.

## Teknologi yang Digunakan

### Backend
- PHP
- Laravel
- MySQL

### Frontend
- Blade Template Engine
- Tailwind CSS
- JavaScript
- HTML5

### Development dan Testing
- Pest PHP
- Laravel Telescope
- Composer
- NPM
- Git dan GitHub

## Pemanfaatan AI dalam Pengembangan

Artificial Intelligence (AI) digunakan sebagai alat bantu selama proses pengembangan PointKita, terutama untuk mendukung produktivitas dan proses penyelesaian masalah teknis.

Beberapa penerapannya meliputi:

- Membantu penulisan dan peninjauan kode.
- Mendukung pengembangan antarmuka menggunakan Tailwind CSS.
- Membantu analisis dan debugging.
- Membantu penyusunan skenario pengujian.
- Mendukung evaluasi struktur dan kualitas kode.

Penggunaan AI tidak menggantikan proses pengembangan dan pengambilan keputusan teknis. Setiap implementasi tetap melalui pemeriksaan dan pengujian.

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd pointkita
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file environment:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

```bash
php artisan migrate
```

### 6. Build Frontend Assets

Untuk menjalankan mode development:

```bash
npm run dev
```

Untuk build production:

```bash
npm run build
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

## Testing

PointKita menggunakan Pest PHP sebagai framework pengujian untuk membantu memastikan fungsionalitas aplikasi berjalan sesuai dengan yang diharapkan.

Jalankan seluruh pengujian dengan perintah:

```bash
php artisan test
```

## Pengembangan

Pengembangan PointKita dilakukan secara bertahap dengan memperhatikan kebutuhan operasional bisnis, kualitas kode, keamanan, dan kemudahan penggunaan.

Fokus pengembangan meliputi penyempurnaan fitur, peningkatan pengalaman pengguna, optimalisasi performa, serta pengujian aplikasi.

## Lisensi

Ketentuan penggunaan dan distribusi project mengikuti lisensi yang ditetapkan oleh pemilik repository.

---

<p align="center">
  <strong>PointKita</strong><br>
  Sistem Point of Sale untuk pengelolaan bisnis.
</p>
