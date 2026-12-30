<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script>
        (function () {
            const html = document.documentElement;
            const theme = localStorage.getItem('hs_theme');
            const isLightOrAuto = theme === 'light' || theme === 'default' || (theme === 'auto' && !window.matchMedia('(prefers-color-scheme: dark)').matches);
            const isDarkOrAuto = theme === 'dark' || (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches);

            if (isLightOrAuto) {
                html.classList.remove('dark');
                html.classList.add('light');
            } else if (isDarkOrAuto) {
                html.classList.remove('light');
                html.classList.add('dark');
            }
        })();
    </script>
    @yield('css')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/gh/erimicel/select2-tailwindcss-theme/dist/select2-tailwindcss-theme-plain.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        @keyframes slide-down {
            0% {
                transform: translateY(-100%);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .animate-slide-down {
            animation: slide-down 1.0s ease-out forwards;
        }

        @keyframes fade-up {
            0% { transform: translateY(40px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        .animate-fade-up {
            animation: fade-up 0.6s ease-out forwards;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-neutral-900">
    <!-- ========== HEADER CONTENT ========== -->
    @include('layouts.header')
    <!-- ========== END HEADER CONTENT ========== -->

    <div id="db-offline-banner"
        class="{{ ($dbOffline ?? false) ? '' : 'hidden' }} bg-amber-50 border-b border-amber-200 text-amber-800 px-4 py-2.5 text-xs dark:bg-amber-950/60 dark:border-amber-800/60 dark:text-amber-200">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <svg class="size-4 shrink-0 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <span><strong>Database tidak terhubung:</strong> Koneksi ke server database sedang offline/timeout. Tampilan UI tetap dimuat tanpa data.</span>
            </div>
            <button type="button" onclick="document.getElementById('db-offline-banner').classList.add('hidden')"
                class="text-amber-600 hover:text-amber-800 dark:text-amber-300 dark:hover:text-amber-100 font-semibold">
                Tutup
            </button>
        </div>
    </div>

    <!-- ========== MAIN CONTENT ========== -->
    @yield('main-content')
    <!-- ========== END MAIN CONTENT ========== -->

    <!-- ========== FOOTER CONTENT ========== -->
    {{-- @include('layouts.footer') --}}
    <!-- ========== END FOOTER CONTENT ========== -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

    @yield('js')
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function showLoadingTable(colspan = 0, message = "Loading...") {
            return `
                <tr>
                    <td colspan="${colspan}" class="py-6 text-center">
                        <div class="flex items-center justify-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                            <div class="animate-spin inline-block size-4 border-2 border-current border-t-transparent text-blue-600 rounded-full dark:text-blue-500"
                                role="status" aria-label="loading">
                                <span class="sr-only">${message}</span>
                            </div>
                            <span>${message}</span>
                        </div>
                    </td>
                </tr>
            `;
        }

        window.showDbOfflineBanner = function () {
            const el = document.getElementById('db-offline-banner');
            if (el) el.classList.remove('hidden');
        };

        window.addEventListener('load', () => {
            if (window.jQuery) {
                window.jQuery(document).on('xhr.dt', function (e, settings, json) {
                    if (json && json.db_offline && window.showDbOfflineBanner) {
                        window.showDbOfflineBanner();
                    }
                });
            }
        });

        function formatDate(dateString) {
            const bulan = [
                "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                "Juli", "Agustus", "September", "Oktober", "November", "Desember"
            ];

            let d = new Date(dateString);
            let day = String(d.getDate()).padStart(2, '0');
            let month = bulan[d.getMonth()];
            let year = d.getFullYear();

            return `${day} ${month} ${year}`;
        }
    </script>
</body>

</html>
