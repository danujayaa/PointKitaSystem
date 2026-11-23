<?php

namespace Database\Seeders;

use App\Models\Auth\Term;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Syarat Penggunaan
        |--------------------------------------------------------------------------
        */

        Term::updateOrCreate(
            [
                'type' => 'terms',
                'version' => '1.0',
            ],
            [
                'title' => 'Syarat Penggunaan PointKita',

                'content' => <<<'HTML'
<h2>Syarat Penggunaan PointKita</h2>

<p>
    Selamat datang di PointKita. Dengan membuat akun dan menggunakan layanan
    PointKita, Anda menyatakan telah membaca, memahami, dan menyetujui
    Syarat Penggunaan ini.
</p>

<h3>1. Ketentuan Umum</h3>

<p>
    PointKita merupakan sistem point of sale (POS) dan manajemen usaha yang
    menyediakan berbagai fitur untuk membantu pengguna dalam mengelola toko,
    produk, persediaan, transaksi penjualan, pelanggan, dan data usaha lainnya.
</p>

<h3>2. Akun Pengguna</h3>

<p>
    Pengguna bertanggung jawab untuk memberikan informasi yang benar, lengkap,
    dan dapat dipertanggungjawabkan ketika membuat akun.
</p>

<p>
    Pengguna bertanggung jawab menjaga keamanan akun dan informasi autentikasi
    yang digunakan untuk mengakses PointKita.
</p>

<h3>3. Data Usaha</h3>

<p>
    Pengguna bertanggung jawab atas seluruh data yang dimasukkan ke dalam
    PointKita, termasuk data toko, produk, persediaan, transaksi, pelanggan,
    dan karyawan.
</p>

<h3>4. Penggunaan Layanan</h3>

<p>
    PointKita digunakan untuk membantu proses pencatatan dan pengelolaan
    operasional usaha. Pengguna bertanggung jawab memastikan penggunaan
    layanan sesuai dengan hukum dan peraturan yang berlaku.
</p>

<h3>5. Penggunaan yang Dilarang</h3>

<ul>
    <li>Melakukan aktivitas yang melanggar hukum.</li>
    <li>Melakukan penipuan atau tindakan yang merugikan pihak lain.</li>
    <li>Mengakses akun atau data pengguna lain tanpa izin.</li>
    <li>Mengganggu atau mencoba merusak sistem PointKita.</li>
    <li>Menyebarkan malware atau kode berbahaya.</li>
    <li>Menggunakan layanan untuk tujuan yang dapat mengganggu keamanan sistem.</li>
</ul>

<h3>6. Ketersediaan Layanan</h3>

<p>
    PointKita berupaya menjaga ketersediaan layanan. Namun, layanan dapat
    mengalami gangguan akibat pemeliharaan, pembaruan sistem, masalah teknis,
    atau kondisi lainnya.
</p>

<h3>7. Perubahan Layanan</h3>

<p>
    PointKita dapat melakukan perubahan terhadap fitur, layanan, maupun
    sistem untuk meningkatkan keamanan, performa, dan kualitas layanan.
</p>

<h3>8. Perubahan Syarat Penggunaan</h3>

<p>
    Syarat Penggunaan dapat diperbarui dari waktu ke waktu. Setiap perubahan
    akan memiliki nomor versi dan dapat memerlukan persetujuan ulang dari
    pengguna.
</p>

<h3>9. Penghentian Akun</h3>

<p>
    PointKita dapat membatasi atau menghentikan akses akun apabila pengguna
    terbukti melanggar Syarat Penggunaan atau ketentuan hukum yang berlaku.
</p>

<h3>10. Persetujuan</h3>

<p>
    Dengan menggunakan PointKita, pengguna menyatakan telah membaca,
    memahami, dan menyetujui Syarat Penggunaan ini.
</p>
HTML,

                'is_active' => true,
                'published_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Kebijakan Privasi
        |--------------------------------------------------------------------------
        */

        Term::updateOrCreate(
            [
                'type' => 'privacy_policy',
                'version' => '1.0',
            ],
            [
                'title' => 'Kebijakan Privasi PointKita',

                'content' => <<<'HTML'
<h2>Kebijakan Privasi PointKita</h2>

<p>
    Kebijakan Privasi ini menjelaskan bagaimana PointKita mengumpulkan,
    menggunakan, menyimpan, dan melindungi informasi pengguna ketika
    menggunakan layanan PointKita.
</p>

<h3>1. Informasi yang Kami Kumpulkan</h3>

<p>
    Untuk menyediakan layanan, PointKita dapat mengumpulkan informasi yang
    diberikan oleh pengguna, antara lain:
</p>

<ul>
    <li>Nama pengguna.</li>
    <li>Alamat email.</li>
    <li>Nomor telepon apabila diberikan.</li>
    <li>Informasi toko dan usaha.</li>
    <li>Data produk dan persediaan.</li>
    <li>Data transaksi.</li>
    <li>Data pelanggan yang dimasukkan oleh pengguna.</li>
    <li>Data karyawan atau anggota toko yang dimasukkan oleh pengguna.</li>
</ul>

<h3>2. Informasi Teknis</h3>

<p>
    PointKita dapat mengumpulkan informasi teknis tertentu yang diperlukan
    untuk menjaga keamanan, stabilitas, dan performa layanan, seperti
    informasi perangkat, aktivitas sistem, alamat IP, serta informasi teknis
    lainnya sesuai kebutuhan layanan.
</p>

<h3>3. Penggunaan Informasi</h3>

<p>
    Informasi yang dikumpulkan dapat digunakan untuk:
</p>

<ul>
    <li>Menyediakan dan menjalankan layanan PointKita.</li>
    <li>Mengelola akun dan akses pengguna.</li>
    <li>Menyimpan dan memproses data usaha pengguna.</li>
    <li>Meningkatkan keamanan dan mencegah penyalahgunaan layanan.</li>
    <li>Memperbaiki performa dan kualitas layanan.</li>
    <li>Memberikan bantuan atau dukungan kepada pengguna.</li>
    <li>Memenuhi kewajiban hukum yang berlaku.</li>
</ul>

<h3>4. Data Pelanggan dan Pihak Lain</h3>

<p>
    Pengguna dapat memasukkan data pelanggan, karyawan, atau pihak lain ke
    dalam PointKita. Pengguna bertanggung jawab memastikan bahwa pengguna
    memiliki dasar atau izin yang sesuai untuk memasukkan dan menggunakan
    data tersebut.
</p>

<h3>5. Keamanan Data</h3>

<p>
    PointKita berupaya menerapkan langkah-langkah teknis dan organisasi yang
    wajar untuk melindungi data pengguna dari akses, perubahan, kehilangan,
    atau penggunaan yang tidak sah.
</p>

<p>
    Meskipun demikian, tidak ada sistem elektronik yang dapat dijamin
    sepenuhnya bebas dari risiko keamanan.
</p>

<h3>6. Penyimpanan Data</h3>

<p>
    Data pengguna dapat disimpan selama diperlukan untuk menyediakan layanan,
    memenuhi kebutuhan operasional, atau memenuhi kewajiban hukum yang
    berlaku.
</p>

<h3>7. Pengungkapan Data</h3>

<p>
    PointKita tidak menjual informasi pribadi pengguna. Informasi dapat
    diberikan kepada pihak lain apabila diperlukan untuk menyediakan layanan,
    menjaga keamanan sistem, memenuhi kewajiban hukum, atau berdasarkan
    persetujuan pengguna apabila diperlukan.
</p>

<h3>8. Hak Pengguna</h3>

<p>
    Pengguna dapat meminta informasi mengenai data yang berkaitan dengan
    akunnya dan, sepanjang diperbolehkan oleh hukum dan kemampuan layanan,
    dapat meminta perbaikan atau penghapusan data tertentu.
</p>

<h3>9. Perubahan Kebijakan Privasi</h3>

<p>
    Kebijakan Privasi dapat diperbarui dari waktu ke waktu. Setiap perubahan
    akan memiliki nomor versi yang berbeda dan akan dicatat dalam sistem.
</p>

<h3>10. Persetujuan</h3>

<p>
    Dengan menggunakan layanan PointKita, pengguna menyatakan telah membaca
    dan memahami Kebijakan Privasi ini.
</p>

<h3>11. Hubungi Kami</h3>

<p>
    Apabila memiliki pertanyaan mengenai Kebijakan Privasi ini atau
    pengelolaan data pengguna, pengguna dapat menghubungi PointKita melalui
    kontak resmi yang tersedia pada layanan.
</p>
HTML,

                'is_active' => true,
                'published_at' => now(),
            ]
        );
    }
}
