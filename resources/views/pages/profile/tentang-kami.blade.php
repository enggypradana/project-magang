@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="bg-secondary dark:bg-gray-900 py-20 lg:py-24">

    <div class="max-w-7xl mx-auto px-6">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400">

            <a href="/"
                class="hover:text-primary transition">

                Beranda

            </a>

            <span>/</span>

            <span class="text-primary dark:text-white">
                Tentang Kami
            </span>

        </div>

        <!-- TITLE -->
        <div class="mt-8 max-w-3xl">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Profil Instansi

            </p>

            <h1 class="mt-5 text-5xl lg:text-6xl font-bold text-primary dark:text-white leading-tight">

                Tentang Diskumperindag

            </h1>

            <p class="mt-6 text-lg text-gray-600 dark:text-gray-300 leading-relaxed">

                Mengenal lebih dekat Dinas Koperasi,
                Usaha Mikro, Perindustrian dan
                Perdagangan Kabupaten Semarang.

            </p>

        </div>

    </div>

</section>


<!-- ABOUT -->
<section class="bg-white dark:bg-gray-950 py-24">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- IMAGE -->
            <div class="h-[500px] rounded-[2.5rem] bg-gray-200 dark:bg-gray-700">

            </div>

            <!-- CONTENT -->
            <div>

                <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                    Tentang Instansi

                </p>

                <h2 class="mt-5 text-4xl font-bold text-primary dark:text-white leading-tight">

                    Mendorong Pertumbuhan UMKM & Perdagangan Daerah

                </h2>

                <p class="mt-8 text-gray-600 dark:text-gray-300 leading-relaxed text-lg">

                    Diskumperindag Kabupaten Semarang merupakan instansi pemerintah daerah
                    yang memiliki tugas dalam pengembangan koperasi,
                    usaha mikro, industri, dan perdagangan.

                </p>

                <p class="mt-6 text-gray-600 dark:text-gray-300 leading-relaxed text-lg">

                    Melalui pelayanan publik yang modern,
                    transparan, dan profesional,
                    Diskumperindag berkomitmen
                    mendukung pertumbuhan ekonomi daerah
                    serta meningkatkan kesejahteraan masyarakat.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- VISI MISI -->
<section class="bg-secondary dark:bg-gray-900 py-24">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-8">

            <!-- VISI -->
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-10">

                <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                    Visi

                </p>

                <h3 class="mt-5 text-3xl font-bold text-primary dark:text-white">

                    Menjadi Instansi yang Modern & Transparan

                </h3>

                <p class="mt-6 text-gray-600 dark:text-gray-300 leading-relaxed text-lg">

                    Mendukung pengembangan koperasi,
                    UMKM, industri dan perdagangan
                    yang maju, mandiri, dan berdaya saing.

                </p>

            </div>

            <!-- MISI -->
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-10">

                <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                    Misi

                </p>

                <div class="mt-6 space-y-5 text-gray-600 dark:text-gray-300 leading-relaxed text-lg">

                    <p>
                        • Meningkatkan kualitas pelayanan publik.
                    </p>

                    <p>
                        • Mendukung pertumbuhan UMKM dan koperasi.
                    </p>

                    <p>
                        • Meningkatkan transparansi informasi publik.
                    </p>

                    <p>
                        • Mengembangkan sektor perdagangan daerah.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- NILAI -->
<section class="bg-white dark:bg-gray-950 py-24">

    <div class="max-w-7xl mx-auto px-6">

        <!-- TITLE -->
        <div class="text-center max-w-3xl mx-auto">

            <p class="text-accent uppercase tracking-[0.3em] font-semibold text-sm">

                Nilai Instansi

            </p>

            <h2 class="mt-5 text-4xl font-bold text-primary dark:text-white">

                Komitmen Pelayanan

            </h2>

        </div>

        <!-- GRID -->
        <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- CARD -->
            <div class="bg-secondary dark:bg-gray-800 rounded-[2rem] p-8 text-center">

                <div class="text-5xl">
                    🤝
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">
                    Profesional
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                    Memberikan pelayanan terbaik bagi masyarakat.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-secondary dark:bg-gray-800 rounded-[2rem] p-8 text-center">

                <div class="text-5xl">
                    🔍
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">
                    Transparan
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                    Menyediakan informasi publik secara terbuka.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-secondary dark:bg-gray-800 rounded-[2rem] p-8 text-center">

                <div class="text-5xl">
                    🚀
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">
                    Inovatif
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                    Mengembangkan pelayanan berbasis teknologi.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-secondary dark:bg-gray-800 rounded-[2rem] p-8 text-center">

                <div class="text-5xl">
                    🌟
                </div>

                <h3 class="mt-6 text-2xl font-bold text-primary dark:text-white">
                    Akuntabel
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                    Bertanggung jawab terhadap pelayanan publik.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- STATISTIK -->
<section class="bg-secondary dark:bg-gray-900 py-24">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-10 text-center">

                <h3 class="text-5xl font-bold text-primary dark:text-white">
                    120+
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300">
                    Berita & Informasi
                </p>

            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-10 text-center">

                <h3 class="text-5xl font-bold text-primary dark:text-white">
                    50+
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300">
                    Produk Hukum
                </p>

            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-10 text-center">

                <h3 class="text-5xl font-bold text-primary dark:text-white">
                    24
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300">
                    Layanan Publik
                </p>

            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-10 text-center">

                <h3 class="text-5xl font-bold text-primary dark:text-white">
                    100%
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-300">
                    Transparansi
                </p>

            </div>

        </div>

    </div>

</section>

@endsection