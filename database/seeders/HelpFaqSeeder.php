<?php

namespace Database\Seeders;

use App\Models\Help\HelpFaq;
use Illuminate\Database\Seeder;

class HelpFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [

            [
                'question' => 'Bagaimana cara menambahkan produk baru?',
                'answer' => 'Masuk ke menu Produk lalu klik tombol Tambah Produk. Isi nama, harga, kategori, dan stok kemudian simpan.',
                'sort_order' => 1,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara mengubah nama toko?',
                'answer' => 'Buka menu Pengaturan → Toko kemudian ubah nama toko dan klik Simpan.',
                'sort_order' => 2,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara mengaktifkan pajak?',
                'answer' => 'Masuk ke Pengaturan → Pajak, aktifkan pajak lalu tentukan persentasenya.',
                'sort_order' => 3,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara mengaktifkan biaya layanan?',
                'answer' => 'Masuk ke Pengaturan → Pajak & Layanan, aktifkan Service Charge kemudian isi persentase biaya layanan.',
                'sort_order' => 4,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara mencetak struk?',
                'answer' => 'Setelah transaksi berhasil, klik tombol Cetak Struk pada halaman pembayaran.',
                'sort_order' => 5,
                'is_active' => true,
            ],

            [
                'question' => 'Apakah sistem mendukung QRIS?',
                'answer' => 'Ya. QRIS dapat diaktifkan melalui Pengaturan → Metode Pembayaran.',
                'sort_order' => 6,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara menambah stok produk?',
                'answer' => 'Masuk ke detail produk lalu gunakan menu Penyesuaian Stok untuk menambah atau mengurangi stok.',
                'sort_order' => 7,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara mengganti password akun?',
                'answer' => 'Masuk ke Pengaturan → Profil lalu isi password lama dan password baru.',
                'sort_order' => 8,
                'is_active' => true,
            ],

            [
                'question' => 'Bagaimana cara melihat laporan penjualan?',
                'answer' => 'Buka menu Laporan untuk melihat penjualan harian, mingguan, maupun bulanan.',
                'sort_order' => 9,
                'is_active' => true,
            ],

            [
                'question' => 'Apakah data tersimpan otomatis?',
                'answer' => 'Ya, setiap transaksi dan perubahan data akan tersimpan secara otomatis ke database.',
                'sort_order' => 10,
                'is_active' => true,
            ],

        ];

        foreach ($faqs as $faq) {

            HelpFaq::create($faq);
        }
    }
}
