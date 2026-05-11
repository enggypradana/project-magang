@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="relative overflow-hidden bg-[#f5f7fb] dark:bg-gray-950 py-24">

    <!-- BG BLUR -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-blue-100/50 blur-3xl rounded-full"></div>
        <div class="absolute top-20 right-0 w-[400px] h-[400px] bg-cyan-100/40 blur-3xl rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">

        <!-- BREADCRUMB -->
        <div class="animate-fadeIn text-sm text-gray-500">
            <a href="/" class="hover:text-primary transition">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-semibold">Berita</span>
        </div>

        <!-- TITLE -->
        <div class="mt-8 max-w-2xl animate-fadeIn">
            <h1 class="text-4xl lg:text-5xl font-bold text-primary dark:text-white leading-tight">
                Berita & Informasi
            </h1>

            <p class="mt-5 text-gray-600 dark:text-gray-300 leading-relaxed">
                Informasi terbaru mengenai kegiatan, program,
                dan pelayanan Diskumperindag Kabupaten Semarang.
            </p>
        </div>

    </div>

</section>


<!-- LIST BERITA -->
<section class="py-24 bg-white dark:bg-gray-950">

    <div class="max-w-7xl mx-auto px-6">

        <!-- FILTER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 animate-fadeIn">

            <input type="text"
                placeholder="Cari berita..."
                class="w-full md:w-80 px-5 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary shadow-sm">

            <select
                class="w-full md:w-60 px-5 py-3 rounded-xl border border-gray-200 focus:outline-none shadow-sm">
                <option>Semua Kategori</option>
                <option>UMKM</option>
                <option>Perdagangan</option>
                <option>Kegiatan</option>
            </select>

        </div>


        <!-- GRID -->
        <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            @for ($i = 0; $i < 6; $i++)
            <div class="group animate-fadeInUp bg-gray-50 dark:bg-gray-800 rounded-3xl overflow-hidden border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition duration-500">

                <!-- IMAGE -->
                <div class="h-56 bg-gray-200 dark:bg-gray-700 relative overflow-hidden">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>

                </div>

                <!-- CONTENT -->
                <div class="p-6">

                    <p class="text-xs text-gray-400 font-semibold tracking-wide">
                        04 Mei 2026
                    </p>

                    <h3 class="mt-3 text-xl font-bold text-primary dark:text-white leading-snug group-hover:text-blue-900 transition">
                        Judul Berita Diskumperindag
                    </h3>

                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                        Informasi kegiatan dan program terbaru dari Diskumperindag Kabupaten Semarang.
                    </p>

                    <a href="/berita/detail"
                        class="inline-flex items-center gap-2 mt-6 text-primary font-semibold group-hover:gap-3 transition">
                        Baca Selengkapnya
                        <span>→</span>
                    </a>

                </div>

            </div>
            @endfor

        </div>


        <!-- PAGINATION -->
        <div class="mt-20 flex justify-center items-center gap-3 animate-fadeIn">

            <button class="px-4 py-2 rounded-xl border text-gray-500 hover:bg-gray-100 transition">
                ←
            </button>

            <button class="px-4 py-2 rounded-xl bg-primary text-white shadow">
                1
            </button>

            <button class="px-4 py-2 rounded-xl border hover:bg-gray-100 transition">
                2
            </button>

            <button class="px-4 py-2 rounded-xl border hover:bg-gray-100 transition">
                3
            </button>

            <button class="px-4 py-2 rounded-xl border text-gray-500 hover:bg-gray-100 transition">
                →
            </button>

        </div>

    </div>

</section>

@endsection