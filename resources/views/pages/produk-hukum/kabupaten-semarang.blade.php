@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="relative overflow-hidden bg-secondary dark:bg-gray-950">

    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-100/40 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-24 lg:py-32">

        <div class="grid lg:grid-cols-12 gap-16 items-center">

            <!-- LEFT -->
            <div class="lg:col-span-7">

                <div class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-blue-50 dark:bg-gray-800">

                    <div class="w-2 h-2 rounded-full bg-accent"></div>

                    <span class="text-sm font-semibold tracking-[0.25em] uppercase text-primary dark:text-white">
                        Produk Hukum
                    </span>

                </div>

                <h1 class="mt-8 text-5xl lg:text-7xl font-bold leading-[1.05] text-primary dark:text-white">

                    Regulasi &
                    Dokumen Hukum

                </h1>

                <p class="mt-8 text-xl leading-relaxed text-gray-600 dark:text-gray-300 max-w-2xl">

                    Kumpulan regulasi dan produk hukum
                    terkait pelayanan koperasi, UMKM,
                    industri, dan perdagangan Kabupaten Semarang.

                </p>

                <div class="mt-10 flex flex-wrap gap-4">

                    <a href="#dokumen"
                        class="bg-primary hover:bg-blue-900 text-white px-8 py-4 rounded-2xl font-semibold transition duration-300 shadow-sm">

                        Lihat Dokumen

                    </a>

                    <a href="/kontak"
                        class="bg-white dark:bg-gray-800 dark:text-white px-8 py-4 rounded-2xl font-semibold shadow-sm hover:scale-[1.02] transition duration-300">

                        Konsultasi

                    </a>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="lg:col-span-5">

                <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-[2.5rem] p-10 shadow-[0_20px_80px_rgba(0,0,0,0.06)]">

                    <div class="space-y-8">

                        <div class="flex items-center justify-between">

                            <div>

                                <h3 class="text-5xl font-bold text-primary dark:text-white">
                                    250+
                                </h3>

                                <p class="mt-2 text-gray-500 dark:text-gray-400">
                                    Dokumen Hukum
                                </p>

                            </div>

                            <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-gray-800 flex items-center justify-center text-2xl">
                                ⚖️
                            </div>

                        </div>

                        <div class="flex items-center justify-between">

                            <div>

                                <h3 class="text-5xl font-bold text-primary dark:text-white">
                                    12
                                </h3>

                                <p class="mt-2 text-gray-500 dark:text-gray-400">
                                    Kategori Regulasi
                                </p>

                            </div>

                            <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-gray-800 flex items-center justify-center text-2xl">
                                📚
                            </div>

                        </div>

                        <div class="flex items-center justify-between">

                            <div>

                                <h3 class="text-5xl font-bold text-primary dark:text-white">
                                    Update
                                </h3>

                                <p class="mt-2 text-gray-500 dark:text-gray-400">
                                    Berkala
                                </p>

                            </div>

                            <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-gray-800 flex items-center justify-center text-2xl">
                                🔄
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- DOKUMEN -->
<section id="dokumen"
    class="bg-white dark:bg-gray-950 py-24">

    <div class="max-w-7xl mx-auto px-6">

        <!-- TOP -->
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-10">

            <div class="max-w-2xl">

                <p class="text-accent uppercase tracking-[0.25em] text-sm font-semibold">
                    Daftar Regulasi
                </p>

                <h2 class="mt-4 text-4xl lg:text-5xl font-bold text-primary dark:text-white leading-tight">

                    Produk Hukum Kabupaten Semarang

                </h2>

                <p class="mt-5 text-lg text-gray-600 dark:text-gray-300 leading-relaxed">

                    Informasi regulasi resmi dan dokumen hukum
                    yang tersedia untuk publik.

                </p>

            </div>

            <!-- SEARCH -->
            <div class="lg:w-[420px]">

                <input type="text"
                    placeholder="Cari dokumen hukum..."
                    class="w-full bg-secondary dark:bg-gray-900 rounded-2xl px-6 py-5 outline-none focus:ring-2 focus:ring-primary transition">

            </div>

        </div>

        <!-- CATEGORY -->
        <div class="mt-12 flex flex-wrap gap-4">

            <button class="bg-primary text-white px-6 py-3 rounded-2xl font-medium">
                Semua
            </button>

            <button class="bg-secondary dark:bg-gray-900 px-6 py-3 rounded-2xl font-medium">
                Perdagangan
            </button>

            <button class="bg-secondary dark:bg-gray-900 px-6 py-3 rounded-2xl font-medium">
                UMKM
            </button>

            <button class="bg-secondary dark:bg-gray-900 px-6 py-3 rounded-2xl font-medium">
                Industri
            </button>

            <button class="bg-secondary dark:bg-gray-900 px-6 py-3 rounded-2xl font-medium">
                Koperasi
            </button>

        </div>

        <!-- LIST -->
        <div class="mt-14 grid gap-6">

            <!-- ITEM -->
            <div class="bg-secondary dark:bg-gray-900 rounded-[2rem] p-8 hover:bg-blue-50/70 dark:hover:bg-gray-800 transition duration-300">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

                    <div class="flex items-start gap-5">

                        <div class="w-16 h-16 rounded-2xl bg-white dark:bg-gray-800 flex items-center justify-center text-2xl shadow-sm">

                            📘

                        </div>

                        <div>

                            <p class="text-sm font-medium text-accent">
                                Peraturan Daerah
                            </p>

                            <h3 class="mt-2 text-2xl font-bold text-primary dark:text-white">

                                Regulasi UMKM Kabupaten Semarang Tahun 2026

                            </h3>

                            <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed max-w-3xl">

                                Dokumen regulasi pengembangan dan pemberdayaan UMKM daerah.

                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-4">

                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            01 Mei 2026
                        </div>

                        <a href="#"
                            class="bg-primary hover:bg-blue-900 text-white px-6 py-3 rounded-xl font-semibold transition duration-300">

                            Download

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection