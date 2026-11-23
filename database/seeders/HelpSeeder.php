<?php

namespace Database\Seeders;

use App\Models\Core\BusinessType;
use App\Models\Help\HelpArticle;
use App\Models\Help\HelpFaq;
use App\Models\Help\HelpVideo;
use Illuminate\Database\Seeder;

class HelpSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Business type map
        |--------------------------------------------------------------------------
        | null = umum (semua tipe bisnis)
        */
        $retail = BusinessType::where('slug', 'retail')->first()?->id;
        $cafe   = BusinessType::where('slug', 'cafe')->first()?->id;
        $resto  = BusinessType::where('slug', 'restoran')->first()?->id;

        if (!$retail || !$cafe || !$resto) {
            $this->command->warn('BusinessType belum lengkap. Jalankan BusinessTypeSeeder dulu.');
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | FAQ
        |--------------------------------------------------------------------------
        */
        $faqs = [
            // === UMUM (semua tipe) ===
            [
                'question'         => 'Bagaimana cara memulai transaksi di kasir?',
                'answer'           => 'Buka menu Kasir, pilih produk yang ingin dibeli, masukkan jumlah produk, kemudian klik tombol Bayar untuk melanjutkan proses pembayaran.',
                'business_type_id' => null,
                'sort_order'       => 1,
            ],
            [
                'question'         => 'Bagaimana cara menambahkan produk baru?',
                'answer'           => 'Buka menu Produk kemudian pilih Tambah Produk. Isi informasi produk seperti nama, kategori, harga, dan informasi stok yang diperlukan.',
                'business_type_id' => null,
                'sort_order'       => 2,
            ],
            [
                'question'         => 'Bagaimana cara menambahkan karyawan?',
                'answer'           => 'Buka menu Karyawan pada dashboard, kemudian pilih Tambah Karyawan. Pilih role Kasir atau Manager, tentukan PIN, dan hak akses menu yang diperlukan.',
                'business_type_id' => null,
                'sort_order'       => 3,
            ],
            [
                'question'         => 'Apa yang terjadi jika stok produk habis?',
                'answer'           => 'Produk dengan stok habis tidak dapat ditambahkan ke keranjang transaksi sampai stok produk tersedia kembali.',
                'business_type_id' => null,
                'sort_order'       => 5,
            ],

            // === RETAIL ===
            [
                'question'         => 'Bagaimana cara mengelola stok barang retail?',
                'answer'           => 'Buka menu Inventory untuk menambah, mengubah, dan menyesuaikan stok barang. Gunakan menu Kelola Stok untuk restock atau stock opname. Setiap perubahan stok tercatat di Mutasi Stok.',
                'business_type_id' => $retail,
                'sort_order'       => 10,
            ],
            [
                'question'         => 'Bagaimana cara menangani produk dengan varian (ukuran/warna)?',
                'answer'           => 'Saat membuat produk, aktifkan opsi Kelola Inventory lalu tambahkan varian di bagian Pilihan Ukuran/Rasa. Setiap varian bisa punya kode dan harga tambahan sendiri.',
                'business_type_id' => $retail,
                'sort_order'       => 11,
            ],
            [
                'question'         => 'Bagaimana cara melakukan pembelian dari supplier?',
                'answer'           => 'Buka menu Pembelian untuk membuat Purchase Order (PO) ke supplier. Setelah barang datang, lakukan penerimaan barang untuk menambah stok otomatis.',
                'business_type_id' => $retail,
                'sort_order'       => 12,
            ],

            // === CAFE ===
            [
                'question'         => 'Bagaimana cara mengatur ukuran cup & level gula?',
                'answer'           => 'Buka menu Produk, edit produk minuman, lalu tambahkan Pilihan (Regular/Large) dan Tambahan (Level Gula, Level Es). Saat kasir memproses pesanan, pelanggan bisa memilih.',
                'business_type_id' => $cafe,
                'sort_order'       => 20,
            ],
            [
                'question'         => 'Bagaimana cara menambahkan topping minuman?',
                'answer'           => 'Buka menu Produk → Kelola Tambahan. Buat grup (contoh: Extra Topping) dengan opsi (Boba, Cheese Foam, Extra Shot) beserta harga tambahannya.',
                'business_type_id' => $cafe,
                'sort_order'       => 21,
            ],
            [
                'question'         => 'Bagaimana cara memantau pesanan masuk di dapur?',
                'answer'           => 'Buka menu KDS (Kitchen Display) di perangkat dapur. Pesanan dari kasir akan muncul otomatis. Layar akan refresh setiap 8 detik.',
                'business_type_id' => $cafe,
                'sort_order'       => 22,
            ],
            [
                'question'         => 'Bagaimana cara mengelola meja untuk dine-in?',
                'answer'           => 'Buka menu Meja & Area untuk menambahkan area (Indoor/Outdoor) dan meja. Saat transaksi dine-in, kasir wajib memilih meja yang tersedia.',
                'business_type_id' => $cafe,
                'sort_order'       => 23,
            ],

            // === RESTORAN ===
            [
                'question'         => 'Bagaimana cara mengatur level pedas & tambahan menu?',
                'answer'           => 'Buka menu Produk, edit produk makanan, lalu tambahkan Tambahan (Level Pedas, Extra Topping). Saat kasir memproses pesanan, pelanggan bisa memilih level yang diinginkan.',
                'business_type_id' => $resto,
                'sort_order'       => 30,
            ],
            [
                'question'         => 'Bagaimana alur pesanan dine-in dari kasir hingga selesai?',
                'answer'           => 'Kasir membuat pesanan dan memilih meja → pembayaran → pesanan masuk dapur (status Preparing) → waiter antar makanan (status Served) → pelanggan selesai → kasir klik "Tutup & Kosongkan Meja" (status Completed).',
                'business_type_id' => $resto,
                'sort_order'       => 31,
            ],
            [
                'question'         => 'Bagaimana cara menampilkan pesanan di layar dapur?',
                'answer'           => 'Buka menu KDS di perangkat dapur. Pesanan masuk otomatis setelah kasir checkout. Layar akan refresh setiap 8 detik.',
                'business_type_id' => $resto,
                'sort_order'       => 32,
            ],
            [
                'question'         => 'Bagaimana cara mengelola meja restoran?',
                'answer'           => 'Buka menu Meja & Area untuk menambahkan area (Indoor/Outdoor/VIP) dan meja dengan kapasitas tertentu. Status meja berubah otomatis: Tersedia → Dipakai → Tersedia lagi setelah pesanan selesai.',
                'business_type_id' => $resto,
                'sort_order'       => 33,
            ],
            [
                'question'         => 'Bagaimana cara menangani pesanan takeaway?',
                'answer'           => 'Saat kasir memilih tipe pesanan Takeaway, pelanggan tidak perlu memilih meja. Pesanan tetap masuk dapur (jika ada produk menu) dan kasir bisa menyelesaikan setelah pesanan diserahkan.',
                'business_type_id' => $resto,
                'sort_order'       => 34,
            ],
        ];

        foreach ($faqs as $faq) {
            HelpFaq::updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer'           => $faq['answer'],
                    'business_type_id' => $faq['business_type_id'],
                    'sort_order'       => $faq['sort_order'],
                    'is_active'        => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VIDEOS
        |--------------------------------------------------------------------------
        */
        $videos = [
            // === UMUM ===
            [
                'title'            => 'Cara Memulai Transaksi di Kasir',
                'category'         => 'Kasir',
                'thumbnail'        => null,
                'video_url'        => 'https://youtu.be/kYNTrRVHNmk?si=xjyEjvE4GxB8WY6Z',
                'duration'         => 204,
                'business_type_id' => null,
                'sort_order'       => 1,
            ],
            [
                'title'            => 'Setup Awal Toko & Produk',
                'category'         => 'Pengaturan',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 422,
                'business_type_id' => null,
                'sort_order'       => 3,
            ],
            [
                'title'            => 'Mengelola Karyawan & Hak Akses',
                'category'         => 'Karyawan',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 285,
                'business_type_id' => null,
                'sort_order'       => 4,
            ],

            // === RETAIL ===
            [
                'title'            => 'Mengelola Stok & Inventory Retail',
                'category'         => 'Inventory',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 320,
                'business_type_id' => $retail,
                'sort_order'       => 10,
            ],
            [
                'title'            => 'Membuat Purchase Order ke Supplier',
                'category'         => 'Pembelian',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 280,
                'business_type_id' => $retail,
                'sort_order'       => 11,
            ],

            // === CAFE ===
            [
                'title'            => 'Mengatur Varian & Topping Minuman',
                'category'         => 'Produk',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 245,
                'business_type_id' => $cafe,
                'sort_order'       => 20,
            ],
            [
                'title'            => 'Menggunakan KDS untuk Antrean Pesanan',
                'category'         => 'KDS',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 180,
                'business_type_id' => $cafe,
                'sort_order'       => 21,
            ],

            // === RESTORAN ===
            [
                'title'            => 'Mengelola Meja & Alur Dine-in',
                'category'         => 'Meja & Area',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 300,
                'business_type_id' => $resto,
                'sort_order'       => 30,
            ],
            [
                'title'            => 'Alur Pesanan Dine-in dari Kasir hingga Selesai',
                'category'         => 'Kasir',
                'thumbnail'        => null,
                'video_url'        => 'https://www.youtube.com/',
                'duration'         => 260,
                'business_type_id' => $resto,
                'sort_order'       => 31,
            ],
        ];

        foreach ($videos as $video) {
            HelpVideo::updateOrCreate(
                ['title' => $video['title']],
                $video
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ARTICLES
        |--------------------------------------------------------------------------
        */
        $articles = [
            // === UMUM ===
            [
                'title'            => 'Panduan Memulai PointKita',
                'slug'             => 'panduan-memulai-pointkita',
                'content'          => 'Panduan ini menjelaskan langkah awal penggunaan PointKita mulai dari pengaturan toko, produk, karyawan, hingga transaksi kasir.',
                'business_type_id' => null,
            ],
            [
                'title'            => 'Panduan Mengelola Produk',
                'slug'             => 'panduan-mengelola-produk',
                'content'          => 'Gunakan menu Produk untuk menambahkan, mengubah, dan mengelola produk yang tersedia di toko. Produk bisa memiliki varian, tambahan, dan pengaturan stok sesuai tipe bisnis.',
                'business_type_id' => null,
            ],
            [
                'title'            => 'Panduan Mengelola Karyawan',
                'slug'             => 'panduan-mengelola-karyawan',
                'content'          => 'Gunakan menu Karyawan untuk membuat akun kasir atau manager, menentukan PIN, dan hak akses menu per toko.',
                'business_type_id' => null,
            ],

            // === RETAIL ===
            [
                'title'            => 'Panduan Stok & Inventory Retail',
                'slug'             => 'panduan-stok-inventory-retail',
                'content'          => 'Retail menggunakan sistem stok per produk. Setiap produk retail terhubung dengan 1 inventory item. Gunakan menu Inventory untuk melihat stok, Kelola Stok untuk restock/adjustment, dan Mutasi Stok untuk audit trail.',
                'business_type_id' => $retail,
            ],
            [
                'title'            => 'Panduan Varian Produk Retail',
                'slug'             => 'panduan-varian-produk-retail',
                'content'          => 'Produk retail bisa memiliki varian (ukuran, warna, rasa) dengan kode dan harga tambahan sendiri. Tambahkan varian di form Edit Produk bagian Pilihan Ukuran/Rasa.',
                'business_type_id' => $retail,
            ],

            // === CAFE ===
            [
                'title'            => 'Panduan Operasional Cafe',
                'slug'             => 'panduan-operasional-cafe',
                'content'          => 'Cafe menggunakan sistem varian (ukuran cup, suhu) dan modifier (level gula, level es, topping). Pesanan masuk dapur via KDS. Meja bisa dikelola di menu Meja & Area.',
                'business_type_id' => $cafe,
            ],
            [
                'title'            => 'Panduan Modifier & Topping Minuman',
                'slug'             => 'panduan-modifier-topping-minuman',
                'content'          => 'Gunakan menu Produk → Kelola Tambahan untuk membuat grup modifier (Level Gula, Extra Topping) dengan opsi dan harga tambahan. Assign grup ke produk minuman lewat form Edit Produk.',
                'business_type_id' => $cafe,
            ],

            // === RESTORAN ===
            [
                'title'            => 'Panduan Operasional Restoran',
                'slug'             => 'panduan-operasional-restoran',
                'content'          => 'Restoran menggunakan alur pesanan: Preparing (dapur siapkan) → Served (waiter antar) → Completed (pelanggan selesai & meja kosong). Pesanan masuk KDS otomatis. Meja dikelola di menu Meja & Area.',
                'business_type_id' => $resto,
            ],
            [
                'title'            => 'Panduan Alur Dine-in & Takeaway',
                'slug'             => 'panduan-alur-dine-in-takeaway',
                'content'          => 'Dine-in: kasir pilih meja, pesanan masuk dapur, waiter antar, kasir tutup setelah pelanggan selesai. Takeaway: kasir tidak pilih meja, pesanan tetap masuk dapur jika ada produk menu, kasir selesaikan setelah pesanan diserahkan.',
                'business_type_id' => $resto,
            ],
        ];

        foreach ($articles as $article) {
            HelpArticle::updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'title'            => $article['title'],
                    'content'          => $article['content'],
                    'business_type_id' => $article['business_type_id'],
                    'is_active'        => true,
                ]
            );
        }
    }
}
