@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="relative overflow-hidden bg-[#f5f7fb] dark:bg-gray-950">

    <!-- BACKGROUND -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-blue-100/60 blur-3xl rounded-full"></div>
        <div class="absolute bottom-[-150px] right-[-80px] w-[450px] h-[450px] bg-cyan-100/50 blur-3xl rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 pt-36 pb-28">

        <div class="grid lg:grid-cols-[1fr_500px] gap-16 items-center">

            <!-- LEFT -->
            <div class="max-w-2xl">

                <!-- BADGE -->
                <div class="opacity-0 animate-fadeInUp [animation-delay:0.1s]
                    inline-flex items-center gap-3 bg-white border border-gray-200 rounded-full px-5 py-2 shadow-sm">

                    <div class="w-2.5 h-2.5 bg-green-500 rounded-full"></div>

                    <span class="text-xs font-semibold tracking-wider text-gray-600 uppercase">
                        Website Resmi Pemerintah Kabupaten Semarang
                    </span>
                </div>

                <!-- TITLE -->
                <div class="mt-8">

                    <h1 class="opacity-0 animate-fadeInUp [animation-delay:0.2s]
                        text-[44px] lg:text-[60px] leading-[1] font-extrabold tracking-tight text-primary">

                        DISKUMPERINDAG
                    </h1>

                    <h2 class="opacity-0 animate-fadeInUp [animation-delay:0.3s]
                        text-[38px] lg:text-[52px] leading-tight font-bold text-gray-900 dark:text-white">

                        Kabupaten Semarang
                    </h2>

                </div>

                <!-- DESC -->
                <p class="opacity-0 animate-fadeInUp [animation-delay:0.4s]
                    mt-6 text-lg leading-relaxed text-gray-600 dark:text-gray-300">

                    Dinas Koperasi, Usaha Mikro, Perindustrian dan Perdagangan
                    Kabupaten Semarang yang menyediakan layanan informasi publik,
                    berita instansi, PPID, produk hukum, dan pelayanan masyarakat
                    secara modern dan profesional.

                </p>

                <!-- BUTTON -->
                <div class="opacity-0 animate-fadeInUp [animation-delay:0.5s]
                    mt-8 flex gap-4 flex-wrap">

                    <a href="/profil/tentang-kami"
                        class="bg-primary text-white px-7 py-3 rounded-xl font-semibold shadow-md hover:bg-blue-900 hover:-translate-y-1 transition duration-300">

                        Tentang Kami
                    </a>

                    <a href="/berita"
                        class="bg-white border border-gray-200 text-gray-800 px-7 py-3 rounded-xl font-semibold hover:bg-gray-50 hover:-translate-y-1 transition duration-300">

                        Berita Terbaru
                    </a>

                </div>

                <!-- STATS -->
                <div class="opacity-0 animate-fadeInUp [animation-delay:0.6s]
                    mt-12 grid grid-cols-3 gap-4 max-w-lg">

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5 text-center">
                        <h3 class="text-3xl font-bold text-primary">120+</h3>
                        <p class="text-xs text-gray-500 mt-1">Informasi publik</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5 text-center">
                        <h3 class="text-3xl font-bold text-primary">50+</h3>
                        <p class="text-xs text-gray-500 mt-1">Produk hukum</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-5 text-center">
                        <h3 class="text-3xl font-bold text-primary">24</h3>
                        <p class="text-xs text-gray-500 mt-1">Layanan publik</p>
                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="opacity-0 animate-fadeInUp [animation-delay:0.7s]">

                <div class="bg-white border border-gray-100 rounded-[32px] p-8 shadow-lg">

                    <!-- HEADER -->
                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-xs tracking-widest text-gray-400 uppercase">
                                Portal Informasi
                            </p>

                            <h2 class="mt-2 text-3xl font-bold text-primary">
                                Akses Cepat
                            </h2>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-400 flex items-center justify-center text-white shadow">
                            ⚡
                        </div>

                    </div>

                    <!-- GRID -->
                    <div class="mt-8 grid grid-cols-2 gap-4">

                        <a href="/ppid/informasi-berkala"
                            class="group bg-gray-50 border border-gray-100 rounded-2xl p-5 hover:bg-primary transition">

                            <div class="text-2xl">📄</div>
                            <h3 class="mt-4 font-semibold text-primary group-hover:text-white">PPID</h3>
                            <p class="text-xs mt-1 text-gray-500 group-hover:text-blue-100">
                                Informasi publik
                            </p>

                        </a>

                        <a href="/produk-hukum/kabupaten-semarang"
                            class="group bg-gray-50 border border-gray-100 rounded-2xl p-5 hover:bg-primary transition">

                            <div class="text-2xl">⚖️</div>
                            <h3 class="mt-4 font-semibold text-primary group-hover:text-white">Produk Hukum</h3>
                            <p class="text-xs mt-1 text-gray-500 group-hover:text-blue-100">
                                Regulasi resmi
                            </p>

                        </a>

                        <a href="/berita"
                            class="group bg-gray-50 border border-gray-100 rounded-2xl p-5 hover:bg-primary transition">

                            <div class="text-2xl">📰</div>
                            <h3 class="mt-4 font-semibold text-primary group-hover:text-white">Berita</h3>
                            <p class="text-xs mt-1 text-gray-500 group-hover:text-blue-100">
                                Informasi terbaru
                            </p>

                        </a>

                        <a href="/kontak"
                            class="group bg-gray-50 border border-gray-100 rounded-2xl p-5 hover:bg-primary transition">

                            <div class="text-2xl">📞</div>
                            <h3 class="mt-4 font-semibold text-primary group-hover:text-white">Kontak</h3>
                            <p class="text-xs mt-1 text-gray-500 group-hover:text-blue-100">
                                Hubungi kami
                            </p>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection