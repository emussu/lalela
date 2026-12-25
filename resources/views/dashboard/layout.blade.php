<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>Lalela Survey System</title>

    <!-- FAVICON -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet"/>

    <!-- HOPE UI -->
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css') }}?v=4.0.0">

    <!-- VITE (TAILWIND / APP CSS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- GLOBAL STYLES -->
    <style>
        html, body {
            height: 100%;
            min-height: 100dvh;
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .table-scroll table {
            min-width: 1200px;
            width: max-content;
            white-space: nowrap;
        }

        .sidebar-scroll::-webkit-scrollbar { width: 8px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #9c6bc7; border-radius: 10px; }

        /* ?? PREVENT FOUC */
        html {
            visibility: hidden;
        }
    </style>

    <!-- show page after load -->
    <script>
        window.addEventListener('load', () => {
            document.documentElement.style.visibility = 'visible';
        });
    </script>
</head>

<body class="h-full bg-gray-100 overflow-x-hidden"
      x-data="{ sidebarOpen: false }">

   
    <!-- MOBILE OVERLAY -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/60 md:hidden">
    </div>

    <!-- SIDEBAR -->
    @include('dashboard.sidebar')

    <!-- MAIN WRAPPER -->
    <div class="flex h-screen bg-gray-100">

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col md:ml-72 min-w-0">

            <!-- HEADER -->
            @include('dashboard.header')

            <!-- PAGE CONTENT -->
            <div class="flex-1 overflow-y-auto">
                @yield('content')
            </div>

        </main>

    </div>

    <!-- SCRIPTS -->
    <script src="{{ asset('assets/js/core/libs.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/core/external.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/hope-ui.js') }}" defer></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <script src="{{ asset('assets/js/plugins/fslightbox.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/aos/dist/aos.js') }}" defer></script>

    <!-- ?? GLOBAL LOADER SCRIPT -->
    <script>
        const loader = document.getElementById('page-loader');

        function showLoader() {
            loader.classList.remove('hidden');
            loader.classList.add('flex');
        }

        function hideLoader() {
            loader.classList.add('hidden');
            loader.classList.remove('flex');
        }

        // show loader on link click
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');

            if (
                link &&
                link.href &&
                !link.target &&
                !link.hasAttribute('download') &&
                link.origin === window.location.origin
            ) {
                showLoader();
            }
        });

        // show loader on form submit
        document.addEventListener('submit', function () {
            showLoader();
        });

        // hide loader on load
        window.addEventListener('load', hideLoader);
        window.addEventListener('pageshow', hideLoader);
    </script>

</body>
</html>