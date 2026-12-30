<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Astra Motor KPB</title>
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative min-h-screen bg-slate-100 text-slate-900 antialiased transition-colors duration-200 dark:bg-slate-950 dark:text-slate-100">
    <!-- Ambient Background Accents -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl dark:bg-blue-600/15"></div>
        <div class="absolute top-1/3 -right-32 h-80 w-80 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-600/15"></div>
        <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-red-500/8 blur-3xl dark:bg-red-600/10"></div>
    </div>

    <!-- Floating Light/Dark Theme Toggle -->
    <button id="login-theme-toggle" type="button"
        class="fixed top-4 right-4 z-50 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200/80 bg-white/90 text-slate-600 shadow-sm backdrop-blur-sm transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/30 dark:border-slate-700/80 dark:bg-slate-900/90 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
        aria-label="Ubah tema tampilan" title="Ubah tema Light / Dark">
        <!-- Moon icon (shown in light mode) -->
        <svg class="size-5 dark:hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
        </svg>
        <!-- Sun icon (shown in dark mode) -->
        <svg class="hidden size-5 dark:block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2" />
            <path d="M12 20v2" />
            <path d="m4.93 4.93 1.41 1.41" />
            <path d="m17.66 17.66 1.41 1.41" />
            <path d="M2 12h2" />
            <path d="M20 12h2" />
            <path d="m6.34 17.66-1.41 1.41" />
            <path d="m19.07 4.93-1.41 1.41" />
        </svg>
    </button>

    <!-- ========== MAIN CONTENT ========== -->
    <main id="content" class="relative z-10 flex min-h-screen w-full items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xl shadow-slate-900/10 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/50">
            <!-- Top Brand Accent Bar -->
            <div class="h-1 w-full bg-gradient-to-r from-blue-600 via-indigo-500 to-red-600"></div>

            <!-- Login Form Card -->
            <div class="bg-white p-6 sm:p-8 dark:bg-slate-900">
                <div class="w-full">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                            Selamat Datang
                        </h1>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                            Masuk ke akun Anda untuk mengakses dashboard KPB.
                        </p>
                    </div>

                        <!-- Error Alert -->
                        @if ($errors->any())
                            <div role="alert"
                                class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-300">
                                <svg class="mt-0.5 size-4.5 shrink-0 text-red-500 dark:text-red-400" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <span class="leading-snug">{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <!-- Google OAuth Button -->
                        <div class="mt-6">
                            <a href="{{ route('oauth.google') }}"
                                class="inline-flex w-full items-center justify-center gap-x-2.5 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/25 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-100 dark:hover:border-slate-600 dark:hover:bg-slate-800">
                                <svg class="size-4.5 shrink-0" width="46" height="47" viewBox="0 0 46 47" fill="none" aria-hidden="true">
                                    <path d="M46 24.0287C46 22.09 45.8533 20.68 45.5013 19.2112H23.4694V27.9356H36.4069C36.1429 30.1094 34.7347 33.37 31.5957 35.5731L31.5663 35.8669L38.5191 41.2719L38.9885 41.3306C43.4477 37.2181 46 31.1669 46 24.0287Z" fill="#4285F4"></path>
                                    <path d="M23.4694 47C29.8061 47 35.1161 44.9144 39.0179 41.3012L31.625 35.5437C29.6301 36.9244 26.9898 37.8937 23.4987 37.8937C17.2793 37.8937 12.0281 33.7812 10.1505 28.1412L9.88649 28.1706L2.61097 33.7812L2.52296 34.0456C6.36608 41.7125 14.287 47 23.4694 47Z" fill="#34A853"></path>
                                    <path d="M10.1212 28.1413C9.62245 26.6725 9.32908 25.1156 9.32908 23.5C9.32908 21.8844 9.62245 20.3275 10.0918 18.8588V18.5356L2.75765 12.8369L2.52296 12.9544C0.909439 16.1269 0 19.7106 0 23.5C0 27.2894 0.909439 30.8731 2.49362 34.0456L10.1212 28.1413Z" fill="#FBBC05"></path>
                                    <path d="M23.4694 9.07688C27.8699 9.07688 30.8622 10.9863 32.5344 12.5725L39.1645 6.11C35.0867 2.32063 29.8061 0 23.4694 0C14.287 0 6.36607 5.2875 2.49362 12.9544L10.0918 18.8588C11.9987 13.1894 17.25 9.07688 23.4694 9.07688Z" fill="#EB4335"></path>
                                </svg>
                                Masuk dengan Google
                            </a>
                        </div>

                        <!-- Divider -->
                        <div class="my-6 flex items-center text-xs font-medium text-slate-400 before:me-4 before:flex-1 before:border-t before:border-slate-200 after:ms-4 after:flex-1 after:border-t after:border-slate-200 dark:text-slate-500 dark:before:border-slate-800 dark:after:border-slate-800">
                            atau masuk dengan email
                        </div>

                        <!-- Login Form -->
                        <form id="login-form" action="{{ route('login.store') }}" method="POST" class="space-y-4">
                            @csrf

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                    Alamat Email
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 dark:text-slate-500">
                                        <svg class="size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="20" height="16" x="2" y="4" rx="2" />
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                        </svg>
                                    </span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        autocomplete="email" required placeholder="you@hso.astra.co.id"
                                        class="block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20 dark:border-red-500/70' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-slate-700 dark:focus:border-blue-500' }} bg-white py-2.5 pr-4 pl-10 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:ring-2 dark:bg-slate-800/60 dark:text-white dark:placeholder-slate-500">
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                    Password
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 dark:text-slate-500">
                                        <svg class="size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                    </span>
                                    <input type="password" id="password" name="password"
                                        autocomplete="current-password" required placeholder="Masukkan password"
                                        class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-11 pl-10 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800/60 dark:text-white dark:placeholder-slate-500 dark:focus:border-blue-500">
                                    <button type="button" id="toggle-password"
                                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-700 focus:outline-none dark:text-slate-500 dark:hover:text-slate-200"
                                        aria-label="Tampilkan password" aria-pressed="false">
                                        <!-- Eye (show password) -->
                                        <svg id="eye-icon-open" class="size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <!-- Eye-off (hide password) -->
                                        <svg id="eye-icon-closed" class="hidden size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                            <line x1="2" x2="22" y1="2" y2="22" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button id="login-submit-btn" type="submit"
                                class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-x-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:ring-offset-2 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-offset-slate-900">
                                <svg id="login-spinner" class="hidden size-4 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                </svg>
                                <span id="login-submit-text">Masuk</span>
                                <svg id="login-submit-arrow" class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </form>

                    <!-- Footer -->
                    <p class="mt-6 text-center text-xs text-slate-400 dark:text-slate-500">
                        &copy; {{ date('Y') }} Kupon Perawatan Berkala.
                    </p>
                </div>
            </div>
        </div>
    </main>
    <!-- ========== END MAIN CONTENT ========== -->

    <script>
        (function () {
            // Theme toggle (persists to localStorage 'hs_theme' used by layouts/app.blade.php)
            const themeBtn = document.getElementById('login-theme-toggle');
            if (themeBtn) {
                themeBtn.addEventListener('click', function () {
                    const html = document.documentElement;
                    const isDark = html.classList.contains('dark');
                    if (isDark) {
                        html.classList.remove('dark');
                        html.classList.add('light');
                        localStorage.setItem('hs_theme', 'light');
                    } else {
                        html.classList.remove('light');
                        html.classList.add('dark');
                        localStorage.setItem('hs_theme', 'dark');
                    }
                });
            }

            // Show / hide password toggle
            const togglePassword = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-icon-open');
            const eyeClosed = document.getElementById('eye-icon-closed');

            if (togglePassword && passwordInput && eyeOpen && eyeClosed) {
                togglePassword.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', isHidden);
                    eyeClosed.classList.toggle('hidden', !isHidden);
                    togglePassword.setAttribute('aria-pressed', String(isHidden));
                    togglePassword.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }

            // Submit loading state
            const loginForm = document.getElementById('login-form');
            const submitBtn = document.getElementById('login-submit-btn');
            const submitText = document.getElementById('login-submit-text');
            const submitArrow = document.getElementById('login-submit-arrow');
            const spinner = document.getElementById('login-spinner');

            if (loginForm && submitBtn && submitText && submitArrow && spinner) {
                loginForm.addEventListener('submit', function () {
                    if (!loginForm.checkValidity()) return;
                    submitBtn.disabled = true;
                    spinner.classList.remove('hidden');
                    submitArrow.classList.add('hidden');
                    submitText.textContent = 'Memproses...';
                });
            }
        })();
    </script>
</body>

</html>
