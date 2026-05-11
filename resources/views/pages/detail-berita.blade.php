@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="bg-[#f5f7fb] dark:bg-gray-950 py-20">

    <div class="max-w-4xl mx-auto px-6">

        <!-- BREADCRUMB -->
        <div class="text-sm text-gray-500">
            <a href="/" class="hover:text-primary">Beranda</a>
            <span class="mx-2">/</span>
            <a href="/berita" class="hover:text-primary">Berita</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-semibold">Detail</span>
        </div>

        <!-- TITLE -->
        <h1 class="mt-6 text-3xl lg:text-4xl font-bold text-primary dark:text-white leading-tight">
            Pelatihan UMKM Kabupaten Semarang Tingkatkan Daya Saing Produk Lokal
        </h1>

        <!-- META -->
        <div class="mt-4 text-sm text-gray-500 flex items-center gap-4">
            <span>04 Mei 2026</span>
            <span>•</span>
            <span>Diskumperindag</span>
        </div>

    </div>

</section>


<!-- CONTENT -->
<section class="py-20 bg-white dark:bg-gray-950">

    <div class="max-w-3xl mx-auto px-6">

        <!-- IMAGE -->
        <div class="h-72 bg-gray-200 dark:bg-gray-700 rounded-3xl"></div>

        <!-- ARTICLE -->
        <div class="mt-10 prose prose-lg max-w-none dark:prose-invert">

            <p>
                Dinas Koperasi, Usaha Mikro, Perindustrian dan Perdagangan Kabupaten Semarang
                mengadakan pelatihan bagi pelaku UMKM guna meningkatkan kualitas produk lokal
                dan daya saing di pasar nasional maupun internasional.
            </p>

            <p>
                Kegiatan ini diikuti oleh puluhan pelaku usaha mikro dari berbagai sektor,
                mulai dari kuliner, kerajinan, hingga industri kreatif.
            </p>

            <h2>
                Fokus Pengembangan UMKM
            </h2>

            <p>
                Dalam pelatihan ini, peserta diberikan materi terkait digital marketing,
                pengemasan produk, serta strategi branding yang efektif.
            </p>

            <p>
                Selain itu, Diskumperindag juga memberikan pendampingan langsung kepada pelaku usaha
                agar mampu mengimplementasikan ilmu yang telah didapatkan.
            </p>

            <blockquote>
                “Kami ingin UMKM di Kabupaten Semarang mampu naik kelas dan bersaing secara global.”
            </blockquote>

            <p>
                Program ini merupakan bagian dari komitmen pemerintah daerah dalam mendukung
                pertumbuhan ekonomi berbasis masyarakat dan meningkatkan kesejahteraan pelaku usaha.
            </p>

        </div>

    </div>

</section>


<!-- RELATED -->
<section class="py-20 bg-[#f5f7fb] dark:bg-gray-900">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-2xl font-bold text-primary dark:text-white">
            Berita Lainnya
        </h2>

        <div class="mt-10 grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @for ($i = 0; $i < 3; $i++)
            <div class="group bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition">

                <div class="h-48 bg-gray-200 dark:bg-gray-700"></div>

                <div class="p-5">

                    <h3 class="text-lg font-bold text-primary dark:text-white group-hover:text-blue-900 transition">
                        Judul Berita Lainnya
                    </h3>

                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                        Informasi singkat berita lainnya dari Diskumperindag.
                    </p>

                </div>

            </div>
            @endfor

        </div>

    </div>

</section>

@endsection