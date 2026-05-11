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
                Tugas Pokok & Fungsi
            </span>

        </div>

        <!-- TITLE -->
        <div class="mt-10 max-w-4xl">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Profil Instansi

            </p>

            <h1 class="mt-6 title-section">

                Tugas Pokok & Fungsi

            </h1>

            <p class="subtitle-section max-w-3xl">

                Tugas dan fungsi Diskumperindag
                Kabupaten Semarang dalam mendukung
                pelayanan publik, pengembangan UMKM,
                industri dan perdagangan daerah.

            </p>

        </div>

    </div>

</section>


<!-- INTRO -->
<section class="bg-white dark:bg-gray-950 section-padding">

    <div class="container-custom">

        <div class="max-w-4xl">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Tupoksi

            </p>

            <h2 class="mt-6 text-4xl lg:text-5xl font-bold text-primary dark:text-white leading-tight">

                Mendukung Pelayanan Publik yang Modern

            </h2>

            <p class="mt-8 text-lg leading-relaxed text-gray-600 dark:text-gray-300">

                Diskumperindag Kabupaten Semarang memiliki tugas
                membantu Bupati dalam melaksanakan urusan pemerintahan
                bidang koperasi, usaha mikro,
                perindustrian dan perdagangan.

            </p>

        </div>

    </div>

</section>


<!-- TUGAS -->
<section class="bg-secondary dark:bg-gray-900 section-padding">

    <div class="container-custom">

        <div class="grid lg:grid-cols-2 gap-8">

            <!-- TUGAS -->
            <div class="card-premium p-10">

                <div class="w-20 h-20 rounded-[2rem] bg-secondary dark:bg-gray-700 flex items-center justify-center text-4xl">

                    📌

                </div>

                <h2 class="mt-8 text-3xl font-bold text-primary dark:text-white">

                    Tugas Pokok

                </h2>

                <p class="mt-6 text-lg leading-relaxed text-gray-600 dark:text-gray-300">

                    Membantu penyelenggaraan urusan pemerintahan
                    daerah di bidang koperasi,
                    usaha mikro, industri,
                    dan perdagangan.

                </p>

            </div>

            <!-- FUNGSI -->
            <div class="card-premium p-10">

                <div class="w-20 h-20 rounded-[2rem] bg-secondary dark:bg-gray-700 flex items-center justify-center text-4xl">

                    ⚙️

                </div>

                <h2 class="mt-8 text-3xl font-bold text-primary dark:text-white">

                    Fungsi Utama

                </h2>

                <div class="mt-6 space-y-5 text-lg leading-relaxed text-gray-600 dark:text-gray-300">

                    <p>
                        • Perumusan kebijakan teknis.
                    </p>

                    <p>
                        • Pelaksanaan pelayanan publik.
                    </p>

                    <p>
                        • Pembinaan UMKM dan koperasi.
                    </p>

                    <p>
                        • Pengembangan perdagangan daerah.
                    </p>

                    <p>
                        • Pengawasan dan evaluasi program.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- BIDANG -->
<section class="bg-white dark:bg-gray-950 section-padding">

    <div class="container-custom">

        <!-- TITLE -->
        <div class="text-center max-w-3xl mx-auto">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Bidang Pelayanan

            </p>

            <h2 class="mt-6 title-section">

                Fokus Pelayanan Instansi

            </h2>

            <p class="subtitle-section">

                Mendukung pembangunan ekonomi daerah
                melalui pelayanan dan pengembangan sektor strategis.

            </p>

        </div>

        <!-- GRID -->
        <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- CARD -->
            <div class="card-premium p-8 text-center">

                <div class="text-5xl">
                    🤝
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">

                    Koperasi

                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Pembinaan dan pengembangan koperasi daerah.

                </p>

            </div>

            <!-- CARD -->
            <div class="card-premium p-8 text-center">

                <div class="text-5xl">
                    🚀
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">

                    UMKM

                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Pengembangan usaha mikro dan ekonomi masyarakat.

                </p>

            </div>

            <!-- CARD -->
            <div class="card-premium p-8 text-center">

                <div class="text-5xl">
                    🏭
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">

                    Industri

                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Pengembangan sektor industri daerah.

                </p>

            </div>

            <!-- CARD -->
            <div class="card-premium p-8 text-center">

                <div class="text-5xl">
                    📈
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">

                    Perdagangan

                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">

                    Mendukung distribusi dan perdagangan daerah.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="bg-secondary dark:bg-gray-900 section-padding">

    <div class="container-custom">

        <div class="bg-primary rounded-[3rem] px-8 lg:px-14 py-16 text-center text-white">

            <p class="uppercase tracking-[0.3em] text-blue-200 font-semibold text-sm">

                Pelayanan Publik

            </p>

            <h2 class="mt-6 text-4xl lg:text-5xl font-bold leading-tight">

                Transparan, Modern, Profesional

            </h2>

            <p class="mt-6 text-lg text-blue-100 leading-relaxed max-w-2xl mx-auto">

                Diskumperindag Kabupaten Semarang
                berkomitmen memberikan pelayanan publik
                yang berkualitas dan mudah diakses masyarakat.

            </p>

            <a href="/kontak"
                class="inline-flex mt-10 bg-white text-primary px-8 py-4 rounded-2xl font-semibold hover:bg-gray-100 transition duration-300">

                Hubungi Kami

            </a>

        </div>

    </div>

</section>

@endsection