@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="relative overflow-hidden bg-white dark:bg-gray-950 py-28">

    <!-- GRADIENT -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-white dark:from-gray-900 dark:to-gray-950">

    </div>

    <div class="container-custom relative z-10">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400">

            <a href="/beranda"
                class="hover:text-primary transition">

                Beranda

            </a>

            <span>/</span>

            <span class="text-primary dark:text-white">
                Informasi Berkala
            </span>

        </div>

        <!-- HERO CONTENT -->
        <div class="mt-16 grid lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT -->
            <div>

                <div class="inline-flex items-center gap-3 px-5 py-3 rounded-2xl bg-blue-50 dark:bg-gray-800">

                    <div class="w-2.5 h-2.5 rounded-full bg-accent">

                    </div>

                    <p class="text-sm font-semibold tracking-[0.2em] uppercase text-primary dark:text-white">

                        PPID Diskumperindag

                    </p>

                </div>

                <h1 class="mt-8 text-5xl lg:text-6xl font-bold leading-[1.1] text-primary dark:text-white">

                    Informasi
                    Publik Berkala

                </h1>

                <p class="mt-8 text-xl leading-relaxed text-gray-600 dark:text-gray-300 max-w-2xl">

                    Informasi yang diumumkan secara berkala
                    sebagai bentuk transparansi pelayanan publik
                    Diskumperindag Kabupaten Semarang.

                </p>

            </div>

            <!-- RIGHT -->
            <div>

                <div class="bg-secondary dark:bg-gray-900 rounded-[2.5rem] p-10">

                    <div class="grid grid-cols-2 gap-6">

                        <div>

                            <h3 class="text-4xl font-bold text-primary dark:text-white">

                                120+

                            </h3>

                            <p class="mt-3 text-gray-600 dark:text-gray-300">

                                Dokumen Publik

                            </p>

                        </div>

                        <div>

                            <h3 class="text-4xl font-bold text-primary dark:text-white">

                                24/7

                            </h3>

                            <p class="mt-3 text-gray-600 dark:text-gray-300">

                                Akses Informasi

                            </p>

                        </div>

                        <div>

                            <h3 class="text-4xl font-bold text-primary dark:text-white">

                                100%

                            </h3>

                            <p class="mt-3 text-gray-600 dark:text-gray-300">

                                Transparansi

                            </p>

                        </div>

                        <div>

                            <h3 class="text-4xl font-bold text-primary dark:text-white">

                                PPID

                            </h3>

                            <p class="mt-3 text-gray-600 dark:text-gray-300">

                                Pelayanan Informasi

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- SEARCH -->
<section class="bg-secondary dark:bg-gray-900 py-12">

    <div class="container-custom">

        <div class="flex flex-col lg:flex-row gap-6 lg:items-center lg:justify-between">

            <!-- LEFT -->
            <div>

                <h2 class="text-3xl font-bold text-primary dark:text-white">

                    Daftar Dokumen

                </h2>

                <p class="mt-3 text-gray-600 dark:text-gray-300">

                    Informasi dan dokumen resmi untuk publik.

                </p>

            </div>

            <!-- SEARCH -->
            <div class="w-full lg:w-[420px]">

                <div class="bg-white dark:bg-gray-800 rounded-2xl px-6 py-4 shadow-sm">

                    <input type="text"
                        placeholder="Cari dokumen..."
                        class="w-full bg-transparent outline-none text-gray-700 dark:text-white placeholder:text-gray-400">

                </div>

            </div>

        </div>

    </div>

</section>


<!-- DOCUMENTS -->
<section class="bg-secondary dark:bg-gray-900 pb-24">

    <div class="container-custom">

        <div class="bg-white dark:bg-gray-950 rounded-[2.5rem] overflow-hidden shadow-sm">

            <!-- ITEM -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 p-8 lg:p-10 hover:bg-blue-50/40 dark:hover:bg-gray-900 transition">

                <!-- LEFT -->
                <div class="flex gap-6">

                    <!-- ICON -->
                    <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-gray-800 flex items-center justify-center shrink-0 text-3xl">

                        📄

                    </div>

                    <!-- CONTENT -->
                    <div>

                        <div class="flex items-center gap-3 flex-wrap">

                            <span class="text-sm font-semibold text-accent">

                                PDF Document

                            </span>

                            <span class="text-gray-400">
                                •
                            </span>

                            <span class="text-sm text-gray-500">

                                30 April 2026

                            </span>

                        </div>

                        <h3 class="mt-3 text-2xl font-bold text-primary dark:text-white">

                            Laporan Kinerja Tahunan Diskumperindag 2026

                        </h3>

                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed max-w-3xl">

                            Dokumen laporan pelaksanaan program dan pelayanan publik tahunan.

                        </p>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="flex gap-4 shrink-0">

                    <a href="#"
                        class="px-6 py-3 rounded-2xl bg-secondary dark:bg-gray-800 font-semibold hover:bg-blue-100 transition">

                        Preview

                    </a>

                    <a href="#"
                        class="px-6 py-3 rounded-2xl bg-primary text-white font-semibold hover:scale-[1.02] transition">

                        Download

                    </a>

                </div>

            </div>

            <!-- ITEM -->
            <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 p-8 lg:p-10 hover:bg-blue-50/40 dark:hover:bg-gray-900 transition">

                <div class="flex gap-6">

                    <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-gray-800 flex items-center justify-center shrink-0 text-3xl">

                        📊

                    </div>

                    <div>

                        <div class="flex items-center gap-3 flex-wrap">

                            <span class="text-sm font-semibold text-accent">

                                Statistik UMKM

                            </span>

                            <span class="text-gray-400">
                                •
                            </span>

                            <span class="text-sm text-gray-500">

                                30 April 2026

                            </span>

                        </div>

                        <h3 class="mt-3 text-2xl font-bold text-primary dark:text-white">

                            Data Statistik UMKM Kabupaten Semarang

                        </h3>

                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed max-w-3xl">

                            Informasi statistik perkembangan UMKM dan koperasi daerah.

                        </p>

                    </div>

                </div>

                <div class="flex gap-4 shrink-0">

                    <a href="#"
                        class="px-6 py-3 rounded-2xl bg-secondary dark:bg-gray-800 font-semibold hover:bg-blue-100 transition">

                        Preview

                    </a>

                    <a href="#"
                        class="px-6 py-3 rounded-2xl bg-primary text-white font-semibold hover:scale-[1.02] transition">

                        Download

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection