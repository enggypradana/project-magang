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
                Pimpinan & Pejabat
            </span>

        </div>

        <!-- TITLE -->
        <div class="mt-10 max-w-4xl">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Profil Instansi

            </p>

            <h1 class="mt-6 title-section">

                Pimpinan & Pejabat Struktural

            </h1>

            <p class="subtitle-section max-w-3xl">

                Informasi pimpinan dan pejabat struktural
                Diskumperindag Kabupaten Semarang
                dalam mendukung pelayanan publik
                yang profesional dan transparan.

            </p>

        </div>

    </div>

</section>


<!-- KEPALA DINAS -->
<section class="bg-white dark:bg-gray-950 section-padding">

    <div class="container-custom">

        <div class="max-w-6xl mx-auto">

            <div class="bg-secondary dark:bg-gray-800 rounded-[3rem] p-8 lg:p-14">

                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                    <!-- FOTO -->
                    <div class="h-[420px] rounded-[2.5rem] bg-gray-200 dark:bg-gray-700 overflow-hidden">

                    </div>

                    <!-- CONTENT -->
                    <div>

                        <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                            Kepala Dinas

                        </p>

                        <h2 class="mt-5 text-4xl lg:text-5xl font-bold text-primary dark:text-white leading-tight">

                            Nama Kepala Dinas

                        </h2>

                        <p class="mt-4 text-xl text-gray-500 dark:text-gray-400">

                            Kepala Diskumperindag Kabupaten Semarang

                        </p>

                        <p class="mt-8 text-lg leading-relaxed text-gray-600 dark:text-gray-300">

                            Memimpin pelaksanaan urusan pemerintahan
                            bidang koperasi, UMKM, industri,
                            dan perdagangan daerah dengan
                            prinsip pelayanan publik yang modern,
                            transparan, dan akuntabel.

                        </p>

                        <!-- INFO -->
                        <div class="mt-10 grid sm:grid-cols-2 gap-5">

                            <div class="bg-white dark:bg-gray-700 rounded-[1.8rem] p-6">

                                <p class="text-sm text-gray-500 dark:text-gray-300">

                                    Jabatan

                                </p>

                                <h3 class="mt-2 text-lg font-bold text-primary dark:text-white">

                                    Kepala Dinas

                                </h3>

                            </div>

                            <div class="bg-white dark:bg-gray-700 rounded-[1.8rem] p-6">

                                <p class="text-sm text-gray-500 dark:text-gray-300">

                                    Status

                                </p>

                                <h3 class="mt-2 text-lg font-bold text-primary dark:text-white">

                                    Aktif

                                </h3>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- PEJABAT -->
<section class="bg-secondary dark:bg-gray-900 section-padding">

    <div class="container-custom">

        <!-- TITLE -->
        <div class="text-center max-w-3xl mx-auto">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Struktur Pejabat

            </p>

            <h2 class="mt-6 title-section">

                Pejabat Struktural

            </h2>

            <p class="subtitle-section">

                Mendukung pelayanan dan pengembangan
                sektor koperasi, UMKM,
                industri dan perdagangan daerah.

            </p>

        </div>

        <!-- GRID -->
        <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- CARD -->
            <div class="card-premium p-8 hover:-translate-y-1 transition duration-300">

                <div class="h-64 rounded-[2rem] bg-gray-200 dark:bg-gray-700 overflow-hidden">

                </div>

                <div class="mt-8">

                    <h3 class="text-2xl font-bold text-primary dark:text-white">

                        Nama Pejabat

                    </h3>

                    <p class="mt-3 text-gray-500 dark:text-gray-400">

                        Sekretaris Dinas

                    </p>

                    <p class="mt-6 leading-relaxed text-gray-600 dark:text-gray-300">

                        Mendukung administrasi dan
                        koordinasi internal instansi.

                    </p>

                </div>

            </div>

            <!-- CARD -->
            <div class="card-premium p-8 hover:-translate-y-1 transition duration-300">

                <div class="h-64 rounded-[2rem] bg-gray-200 dark:bg-gray-700 overflow-hidden">

                </div>

                <div class="mt-8">

                    <h3 class="text-2xl font-bold text-primary dark:text-white">

                        Nama Pejabat

                    </h3>

                    <p class="mt-3 text-gray-500 dark:text-gray-400">

                        Kepala Bidang UMKM

                    </p>

                    <p class="mt-6 leading-relaxed text-gray-600 dark:text-gray-300">

                        Mendukung pengembangan
                        UMKM dan koperasi daerah.

                    </p>

                </div>

            </div>

            <!-- CARD -->
            <div class="card-premium p-8 hover:-translate-y-1 transition duration-300">

                <div class="h-64 rounded-[2rem] bg-gray-200 dark:bg-gray-700 overflow-hidden">

                </div>

                <div class="mt-8">

                    <h3 class="text-2xl font-bold text-primary dark:text-white">

                        Nama Pejabat

                    </h3>

                    <p class="mt-3 text-gray-500 dark:text-gray-400">

                        Kepala Bidang Perdagangan

                    </p>

                    <p class="mt-6 leading-relaxed text-gray-600 dark:text-gray-300">

                        Mendukung pengembangan
                        perdagangan dan distribusi daerah.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="bg-white dark:bg-gray-950 section-padding">

    <div class="container-custom">

        <div class="max-w-5xl mx-auto">

            <div class="bg-primary rounded-[3rem] px-8 lg:px-14 py-16 text-center text-white overflow-hidden">

                <p class="uppercase tracking-[0.3em] text-blue-200 font-semibold text-sm">

                    Informasi Publik

                </p>

                <h2 class="mt-6 text-4xl lg:text-5xl font-bold leading-tight">

                    Transparansi & Pelayanan Publik

                </h2>

                <p class="mt-6 text-lg text-blue-100 leading-relaxed max-w-2xl mx-auto">

                    Diskumperindag Kabupaten Semarang
                    berkomitmen memberikan pelayanan publik
                    yang profesional, terbuka, dan modern.

                </p>

                <a href="/kontak"
                    class="inline-flex mt-10 bg-white text-primary px-8 py-4 rounded-2xl font-semibold hover:bg-gray-100 hover:scale-[1.02] transition duration-300">

                    Hubungi Kami

                </a>

            </div>

        </div>

    </div>

</section>

@endsection