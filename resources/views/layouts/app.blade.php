<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Diskumperindag Kabupaten Semarang</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f5f7fb] text-gray-800 font-[Inter] antialiased dark:bg-gray-950 dark:text-white">

    <!-- ACCESSIBILITY PANEL -->
    <div class="fixed bottom-6 right-6 z-[999]">

        <!-- BUTTON -->
        <button id="accessibilityToggle"
            class="w-14 h-14 rounded-full bg-primary text-white shadow-2xl flex items-center justify-center hover:scale-110 transition duration-300">

            ♿

        </button>

        <!-- PANEL -->
        <div id="accessibilityPanel"
            class="hidden absolute bottom-20 right-0 w-72 bg-white dark:bg-gray-900 rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-2xl p-6">

            <h3 class="text-xl font-bold text-primary dark:text-white">
                Accessibility
            </h3>

            <div class="mt-6 flex flex-col gap-4">

                <!-- FONT -->
                <div class="grid grid-cols-2 gap-3">

                    <button onclick="increaseFont()"
                        class="py-3 rounded-2xl bg-secondary dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 transition font-semibold">

                        A+

                    </button>

                    <button onclick="decreaseFont()"
                        class="py-3 rounded-2xl bg-secondary dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 transition font-semibold">

                        A-

                    </button>

                </div>

                <!-- DARK MODE -->
                <button onclick="toggleDarkMode()"
                    class="bg-secondary dark:bg-gray-800 py-3 rounded-2xl hover:bg-blue-50 dark:hover:bg-gray-700 transition font-medium">

                    🌙 Dark Mode

                </button>

                <!-- CONTRAST -->
                <button onclick="toggleContrast()"
                    class="bg-secondary dark:bg-gray-800 py-3 rounded-2xl hover:bg-blue-50 dark:hover:bg-gray-700 transition font-medium">

                    ◐ High Contrast

                </button>

                <!-- GRAYSCALE -->
                <button onclick="toggleGrayscale()"
                    class="bg-secondary dark:bg-gray-800 py-3 rounded-2xl hover:bg-blue-50 dark:hover:bg-gray-700 transition font-medium">

                    ◼ Grayscale

                </button>

                <!-- RESET -->
                <button onclick="resetAccessibility()"
                    class="bg-primary text-white py-3 rounded-2xl hover:bg-blue-900 transition font-semibold">

                    Reset

                </button>

            </div>

        </div>

    </div>

    <!-- NAVBAR -->
    @include('partials.navbar')

    <!-- CONTENT -->
    <main class="min-h-screen pt-28">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('partials.footer')

</body>

</html>