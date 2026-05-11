@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="bg-secondary dark:bg-gray-900 section-padding">

    <div class="container-custom">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400">

            <a href="/"
                class="hover:text-primary transition">

                Beranda

            </a>

            <span>/</span>

            <span class="text-primary dark:text-white">
                Struktur Organisasi
            </span>

        </div>

        <!-- TITLE -->
        <div class="mt-10 max-w-4xl">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Profil Instansi

            </p>

            <h1 class="mt-6 title-section">

                Struktur Organisasi

            </h1>

            <p class="subtitle-section max-w-3xl">

                Struktur organisasi Diskumperindag
                Kabupaten Semarang dalam mendukung
                tata kelola pemerintahan yang efektif,
                profesional dan transparan.

            </p>

        </div>

    </div>

</section>


<!-- STRUKTUR -->
<section class="bg-white dark:bg-gray-950 section-padding">

    <div class="container-custom">

        <div class="text-center max-w-3xl mx-auto">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Organisasi

            </p>

            <h2 class="mt-6 title-section">

                Bagan Struktur Instansi

            </h2>

            <p class="subtitle-section">

                Struktur organisasi dibuat untuk mendukung
                koordinasi pelayanan publik dan pengembangan sektor daerah.

            </p>

        </div>

        <!-- BAGAN -->
        <div class="mt-16">

            <div class="card-premium p-8 lg:p-12 overflow-hidden">

                <!-- PLACEHOLDER -->
                <div class="bg-secondary dark:bg-gray-800 rounded-[2.5rem] min-h-[600px] flex items-center justify-center">

                    <div class="text-center px-6">

                        <div class="text-7xl">
                            🏛️
                        </div>

                        <h3 class="mt-8 text-3xl font-bold text-primary dark:text-white">

                            Bagan Struktur Organisasi

                        </h3>

                        <p class="mt-5 text-lg text-gray-600 dark:text-gray-300 max-w-2xl">

                            Nanti bagian ini dapat diisi
                            gambar struktur organisasi resmi
                            dari Diskumperindag Kabupaten Semarang.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- STRUKTUR JABATAN -->
<section class="bg-secondary dark:bg-gray-900 section-padding">

    <div class="container-custom">

        <!-- TITLE -->
        <div class="text-center max-w-3xl mx-auto">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Jabatan Struktural

            </p>

            <h2 class="mt-6 title-section">

                Susunan Jabatan

            </h2>

            <p class="subtitle-section">

                Struktur jabatan untuk mendukung pelayanan
                dan pengembangan sektor strategis daerah.

            </p>

        </div>

        <!-- GRID -->
        <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- ITEM -->
            <div class="card-premium p-8">

                <div class="w-20 h-20 rounded-[2rem] bg-secondary dark:bg-gray-700 flex items-center justify-center text-4xl">

                    👨‍💼

                </div>

                <h3 class="mt-8 text-2xl font-bold text-primary dark:text-white">

                    Kepala Dinas

                </h3>

                <p class="mt-5 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Memimpin penyelenggaraan urusan pemerintahan
                    dan pelayanan publik instansi.

                </p>

            </div>

            <!-- ITEM -->
            <div class="card-premium p-8">

                <div class="w-20 h-20 rounded-[2rem] bg-secondary dark:bg-gray-700 flex items-center justify-center text-4xl">

                    🗂️

                </div>

                <h3 class="mt-8 text-2xl font-bold text-primary dark:text-white">

                    Sekretariat

                </h3>

                <p class="mt-5 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Mendukung administrasi dan koordinasi internal instansi.

                </p>

            </div>

            <!-- ITEM -->
            <div class="card-premium p-8">

                <div class="w-20 h-20 rounded-[2rem] bg-secondary dark:bg-gray-700 flex items-center justify-center text-4xl">

                    📊

                </div>

                <h3 class="mt-8 text-2xl font-bold text-primary dark:text-white">

                    Bidang Teknis

                </h3>

                <p class="mt-5 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Mendukung pelaksanaan program koperasi,
                    UMKM, industri dan perdagangan.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="bg-white dark:bg-gray-950 section-padding">

    <div class="container-custom">

        <div class="max-w-5xl mx-auto">

            <div class="bg-primary rounded-[3rem] px-8 lg:px-14 py-16 text-center text-white">

                <p class="uppercase tracking-[0.3em] text-blue-200 font-semibold text-sm">

                    Tata Kelola Instansi

                </p>

                <h2 class="mt-6 text-4xl lg:text-5xl font-bold leading-tight">

                    Organisasi yang Profesional

                </h2>

                <p class="mt-6 text-lg text-blue-100 leading-relaxed max-w-2xl mx-auto">

                    Struktur organisasi dirancang untuk mendukung
                    pelayanan publik yang efektif,
                    modern dan transparan.

                </p>

                <a href="/kontak"
                    class="inline-flex mt-10 bg-white text-primary px-8 py-4 rounded-2xl font-semibold hover:bg-gray-100 transition duration-300">

                    Hubungi Kami

                </a>

            </div>

        </div>

    </div>

</section>

@endsection