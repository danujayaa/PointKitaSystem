<!-- BEGIN: HeroSection (Modern SaaS 2-Column Split Layout) -->
<section class="py-20 lg:py-28 overflow-hidden relative justify-center" data-purpose="hero-split-section">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- LEFT COLUMN: Content & Value Proposition -->
            <div class="lg:col-span-6 space-y-6 text-left">
                <!-- Pill Badge -->
                <p class="text-sm font-bold tracking-[0.2em] text-brand-700 uppercase mb-2">
                    SISTEM KASIR POINTKITA
                </p>
                <!-- Main Headline -->
                <h1
                    class="text-4xl md:text-5xl lg:text-[4rem] font-black text-gray-950 leading-[1.1] tracking-tight mb-8 max-w-4xl mx-auto">
                    KELOLA BISNIS MENJADI LEBIH MUDAH
                </h1>
                <!-- Supporting Paragraph -->
                <p class="text-ink-muted text-base sm:text-lg max-w-xl font-normal leading-relaxed">
                    <b>PointKita</b> membantu Anda mengelola transaksi, stok, pelanggan, dan laporan bisnis
                    dalam satu sistem POS yang
                    sederhana, cepat, dan tanpa biaya langganan sepeserpun.
                </p>
                <!-- Call to Actions -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <a class="inline-flex items-center justify-center gap-2.5 bg-brand-800 hover:bg-brand-900 text-white font-medium text-[15px] px-7 py-3.5 rounded-full transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5"
                        href="#daftar">
                        <span>Mulai Sekarang — Gratis</span>
                        <i class="w-4 h-4" data-lucide="arrow-right"></i>
                    </a>
                </div>
            </div>
            <!-- RIGHT COLUMN: High-Fidelity POS Terminal / Mockup -->
            <div
                class="lg:col-span-6 relative relative w-full max-w-5xl mx-auto -mb-24 md:-mb-32 z-20 pointer-events-none">
                <!-- Container Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 md:grid-rows-2 gap-4 md:gap-6 h-auto md:h-[400px]">

                    <!-- Gambar Utama (Kiri - Span 2 Kolom, 2 Baris) -->
                    <div class="md:col-span-2 md:row-span-2 relative rounded-2xl overflow-hidden shadow-xl">
                        <img src="{{ asset('img/main.jpg') }}" alt="Main Dashboard"
                            class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                        <!-- Optional Overlay Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                    </div>

                    <!-- Gambar Kecil 1 (Kanan Atas) -->
                    <div
                        class="md:col-span-1 md:row-span-1 relative rounded-2xl overflow-hidden shadow-lg border border-white/40 bg-white group">
                        <img src="{{ asset('img/analytics.png') }}" alt="Analytics View"
                            class="w-full h-full object-cover object-[center_70%] transition-transform duration-500 group-hover:scale-105">
                    </div>

                    <!-- Gambar Kecil 2 (Kanan Bawah) -->
                    <div class="md:col-span-1 md:row-span-1 relative rounded-2xl overflow-hidden">
                        <img src="{{ asset('img/transaction.jpg') }}" alt="Transaction View"
                            class="w-full h-full object-cover object-[center_10%] transition-transform duration-500 group-hover:scale-105">
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<!-- END: HeroSection -->
