<?php

namespace Database\Seeders;

use App\Models\Help\HelpArticle;
use Illuminate\Database\Seeder;

class HelpArticleSeeder extends Seeder
{
    public function run(): void
    {

        $articles = [

            [
                'title' => 'Cara Membuat Toko Pertama',
                'slug' => 'cara-membuat-toko-pertama',
                'content' => '
                    Setelah registrasi, sistem akan otomatis membuat toko pertama.
                    Anda dapat mengubah nama toko melalui menu Pengaturan.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Menambahkan Produk Baru',
                'slug' => 'menambahkan-produk-baru',
                'content' => '
                    Masuk ke menu Produk kemudian klik tombol Tambah Produk.
                    Isi nama, harga, kategori, dan stok produk.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Mengelola Stok Produk',
                'slug' => 'mengelola-stok-produk',
                'content' => '
                    Anda dapat menambah atau mengurangi stok dari halaman detail produk.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Membuat Transaksi Penjualan',
                'slug' => 'membuat-transaksi-penjualan',
                'content' => '
                    Pilih produk, masukkan jumlah, kemudian klik Bayar.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Menggunakan QRIS',
                'slug' => 'menggunakan-qris',
                'content' => '
                    Aktifkan metode pembayaran QRIS pada menu Pengaturan.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Melihat Laporan Penjualan',
                'slug' => 'melihat-laporan-penjualan',
                'content' => '
                    Buka menu Laporan untuk melihat ringkasan transaksi harian.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Mengatur Pajak dan Biaya Layanan',
                'slug' => 'mengatur-pajak-dan-biaya-layanan',
                'content' => '
                    Aktifkan pajak atau service charge pada menu Pengaturan > Pajak.
                ',
                'is_active' => true,
            ],

            [
                'title' => 'Mengubah Profil Akun',
                'slug' => 'mengubah-profil-akun',
                'content' => '
                    Buka menu Pengaturan > Profil untuk mengubah informasi akun.
                ',
                'is_active' => true,
            ],

        ];

        foreach ($articles as $article) {
            HelpArticle::create($article);
        }
    }
}
