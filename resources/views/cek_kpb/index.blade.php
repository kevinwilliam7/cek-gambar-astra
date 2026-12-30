@extends('layouts.app')
@section('title', 'Ahass | Cek KPB')
@section('main-content')
    <div
        class="relative px-2 sm:px-5 py-5
        before:absolute before:top-0 before:start-0 before:-z-1 before:w-full before:h-80 before:bg-gradient-to-b before:from-slate-900 before:via-slate-900 before:to-indigo-950 dark:before:from-slate-900 dark:before:via-slate-900 dark:before:to-slate-950
        animate-slide-down">
        <div class="max-w-7xl mx-auto flex flex-col gap-y-5 pt-4 md:pt-10">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-indigo-300 font-semibold uppercase tracking-wider mb-1.5">
                        <a href="{{ route('home.index') }}" class="text-white/70 hover:text-white transition-colors">Dashboard</a>
                        <span class="text-white/40">/</span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/10 text-indigo-200">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Cek KPB
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Cek Kupon Perawatan Berkala (KPB)
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        Validasi file Excel klaim KPB, pantau antrean proses, dan tinjau catatan hasil pengecekan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('rekap-kpb.index') }}"
                        class="inline-flex items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white hover:bg-white/20 backdrop-blur-sm transition-all">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                        </svg>
                        Rekap KPB
                    </a>
                    <button type="button" aria-haspopup="dialog" aria-expanded="false"
                        aria-controls="hs-large-modal" data-hs-overlay="#hs-large-modal"
                        class="inline-flex cursor-pointer items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-950/30 transition-all focus:outline-hidden focus:ring-2 focus:ring-indigo-400">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                        </svg>
                        Upload Excel KPB
                    </button>
                </div>
            </div>
            <!-- End Header -->

            <!-- Live Summary KPI Cards -->
            <div class="grid gap-4 sm:grid-cols-3">
                <!-- Antrean Aktif -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-sky-500/10 blur-2xl transition-all duration-300 group-hover:bg-sky-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Antrean Aktif
                            </p>
                            <p id="kpi-active-jobs"
                                class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">-</p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-md shadow-sky-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-active-jobs-sub" class="truncate">Memuat antrean...</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-400 dark:border-0">
                            Queue Aktif
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-active-jobs"
                            class="h-full rounded-full bg-gradient-to-r from-sky-400 to-blue-600 transition-all duration-500"
                            style="width: 0%"></div>
                    </div>
                </div>

                <!-- Proses Berhasil -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-emerald-500/10 blur-2xl transition-all duration-300 group-hover:bg-emerald-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Proses Berhasil
                            </p>
                            <p id="kpi-success-logs"
                                class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">-</p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md shadow-emerald-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-success-logs-sub" class="truncate">Dari 10 log terakhir</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                            Berhasil
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-success-logs"
                            class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-500"
                            style="width: 0%"></div>
                    </div>
                </div>

                <!-- Proses Gagal -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-rose-500/10 blur-2xl transition-all duration-300 group-hover:bg-rose-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Proses Gagal
                            </p>
                            <p id="kpi-failed-logs"
                                class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-rose-600 dark:text-rose-400">-</p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-orange-500 text-white shadow-md shadow-rose-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-failed-logs-sub" class="truncate">Dari 10 log terakhir</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/70 dark:bg-rose-500/15 dark:text-rose-400 dark:border-0">
                            Perlu Cek
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-failed-logs"
                            class="h-full rounded-full bg-gradient-to-r from-rose-500 to-orange-500 transition-all duration-500"
                            style="width: 0%"></div>
                    </div>
                </div>
            </div>
            <!-- End Live Summary KPI Cards -->

            <!-- Monitor Queue & Log Activities Card -->
            <div
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                <div class="grid grid-cols-1 md:grid-cols-12">
                    <!-- Left: Queue Process -->
                    <div class="md:col-span-5 flex flex-col">
                        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-200/80 dark:border-neutral-700/60">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div
                                    class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-400">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-sm font-semibold text-slate-800 dark:text-white truncate">
                                            Monitor Queue Process
                                        </h2>
                                        <span id="jobs-count-badge"
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-neutral-700 dark:text-neutral-300">
                                            0
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 dark:text-neutral-400">Status pekerjaan background KPB</p>
                                </div>
                            </div>

                            <button type="button" id="refresh-monitor-btn"
                                class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-indigo-600 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/20 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-neutral-700 dark:hover:text-indigo-400 transition-colors"
                                title="Refresh status queue & log">
                                <svg id="refresh-monitor-icon" class="size-3.5" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                                Refresh
                            </button>
                        </div>

                        <div class="p-4 flex-1">
                            <div id="jobs-container"
                                class="max-h-96 overflow-y-auto space-y-3 pr-1 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                <!-- JS akan generate semua job di sini -->
                            </div>
                        </div>
                    </div>
                    <!-- End Col -->

                    <!-- Right: Log Activities -->
                    <div class="md:col-span-7 border-t md:border-t-0 md:border-s border-slate-200/80 dark:border-neutral-700/60">
                        <div class="hs-accordion-group">
                            <!-- Accordion -->
                            <div class="hs-accordion active flex flex-col" id="hs-pro-psuf-sg-hd-one-mps-hd">
                                <!-- Accordion Button -->
                                <button
                                    class="hs-accordion-toggle px-5 py-4 w-full inline-flex justify-between items-center gap-x-3 text-start border-b border-slate-200/80 bg-white hover:bg-slate-50/70 focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none dark:bg-transparent dark:border-neutral-700/60 dark:hover:bg-neutral-700/30 transition-colors"
                                    aria-expanded="true" aria-controls="hs-pro-psuf-sg-one-mps">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div
                                            class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-semibold text-slate-800 dark:text-white truncate">
                                                    Log Activities
                                                </span>
                                                <span id="logs-count-badge"
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-neutral-700 dark:text-neutral-300">
                                                    0
                                                </span>
                                            </div>
                                            <p class="text-[11px] font-normal text-slate-500 dark:text-neutral-400">
                                                Riwayat 10 aktivitas pengecekan terakhir
                                            </p>
                                        </div>
                                    </div>

                                    <svg class="hs-accordion-active:rotate-180 shrink-0 size-4 text-slate-400 transition-transform duration-200 dark:text-neutral-400"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>
                                <!-- End Accordion Button -->

                                <!-- Accordion Content -->
                                <div id="hs-pro-psuf-sg-one-mps"
                                    class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                                    role="region" aria-labelledby="hs-pro-psuf-sg-hd-one-mps-hd">
                                    <div class="p-4">
                                        <div id="logs-container"
                                            class="max-h-96 overflow-y-auto space-y-2.5 pr-1 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                        </div>
                                    </div>
                                </div>
                                <!-- End Accordion Content -->
                            </div>
                            <!-- End Accordion -->
                        </div>
                    </div>
                    <!-- End Col -->
                </div>
            </div>
            <!-- End Monitor Queue & Log Activities Card -->

            <!-- Table in Card -->
            <div
                class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60 dark:bg-neutral-800/90 dark:border-neutral-700/60 dark:shadow-none">
                <!-- Header -->
                <div class="border-b border-slate-200/80 dark:border-neutral-700/60">
                    <!-- Page Header -->
                    <div class="py-3.5 px-5 flex flex-wrap justify-between items-center gap-y-2 gap-x-5">
                        <!-- Input -->
                        <div id="topbar-table1" class="flex flex-1 flex-wrap items-center justify-start gap-x-3 gap-y-2">
                        </div>
                        <!-- End Input -->

                        <div class="flex justify-end items-center gap-x-2">
                            <button type="button" aria-haspopup="dialog" aria-expanded="false"
                                aria-controls="hs-large-modal" data-hs-overlay="#hs-large-modal"
                                class="py-2 px-3.5 inline-flex cursor-pointer items-center gap-x-2 text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:ring-2 focus:ring-indigo-500/40 transition-colors">
                                <svg class="hidden sm:block shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" x2="12" y1="3" y2="15" />
                                </svg>
                                Upload Excel
                            </button>
                        </div>
                    </div>
                    <!-- End Page Header -->
                </div>
                <!-- End Header -->

                <!-- Filter Bar Strip -->
                <div class="py-3 px-5 bg-slate-50/70 border-b border-slate-200/70 dark:bg-neutral-900/40 dark:border-neutral-700/60">
                    <div
                        class="flex flex-nowrap gap-2 md:gap-3 overflow-x-auto [&::-webkit-scrollbar]:h-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-neutral-500 me-1">
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                </svg>
                                Filter
                            </span>

                            <!-- Filter Bar -->
                            <div class="flex flex-wrap items-center gap-2">
                                <!-- Dropdown Service ID -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <button id="hs-pro-shsfbctd" type="button"
                                        class="hs-dropdown-toggle py-1.5 px-3 flex items-center gap-x-1.5 border border-slate-200 bg-white text-xs font-medium text-start text-slate-700 rounded-full hover:bg-slate-50 hover:border-slate-300 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Service ID
                                        <span id="indicator-service_id" class="hidden relative flex h-2 w-2 ms-1">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 max-w-xs bg-white border border-slate-100 rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900 dark:border-neutral-800"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shsfbctd">
                                        <div class="p-4 sm:p-5">
                                            <!-- List -->
                                            <div class="space-y-0.5">
                                                @foreach ($data['service_id'] as $service_id)
                                                    @if ($service_id != 4)
                                                        <div class="flex items-center">
                                                            <label
                                                                class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                                <input type="checkbox" name="service_id"
                                                                    class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500 dark:checked:border-indigo-500 dark:focus:ring-offset-gray-800"
                                                                    value="{{ $service_id }}">
                                                                <span class="ms-2 text-gray-800 dark:text-neutral-300">KPB
                                                                    {{ $service_id }}</span>
                                                                <span
                                                                    class="ms-auto text-xs text-gray-500 dark:text-neutral-500">(∞)</span>
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                            <!-- End List -->

                                            <!-- Collapse -->
                                            <div id="hs-pro-shfcc-heading"
                                                class="hs-collapse hidden w-full overflow-hidden transition-[height] duration-300"
                                                aria-labelledby="hs-pro-shfcc">
                                                <div class="space-y-0.5">
                                                    @foreach ($data['service_id'] as $service_id)
                                                        @if ($service_id == 4)
                                                            <div class="flex items-center">
                                                                <label
                                                                    class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                                    <input type="checkbox" name="service_id"
                                                                        class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500 dark:checked:border-indigo-500 dark:focus:ring-offset-gray-800"
                                                                        value="{{ $service_id }}">
                                                                    <span
                                                                        class="ms-2 text-gray-800 dark:text-neutral-300">KPB
                                                                        {{ $service_id }}</span>
                                                                    <span
                                                                        class="ms-auto text-xs text-gray-500 dark:text-neutral-500">(∞)</span>
                                                                </label>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                            <!-- End Collapse -->

                                            <div class="mt-1">
                                                <button type="button"
                                                    class="hs-collapse-toggle inline-flex items-center gap-x-1.5 text-[13px] text-gray-800 underline underline-offset-4 hover:text-indigo-600 focus:outline-hidden focus:text-indigo-600 dark:text-neutral-200 dark:hover:text-indigo-400 dark:focus:text-indigo-400"
                                                    id="hs-pro-shfcc" aria-expanded="false"
                                                    aria-controls="hs-pro-shfcc-heading"
                                                    data-hs-collapse="#hs-pro-shfcc-heading">
                                                    <span class="hs-collapse-open:hidden">Show more</span>
                                                    <span class="hs-collapse-open:block hidden">Show less</span>
                                                    <svg class="hs-collapse-open:rotate-180 shrink-0 size-3.5"
                                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="m6 9 6 6 6-6" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Service ID -->

                                <!-- Dropdown Type Motor -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <button id="hs-pro-shsszd" type="button"
                                        class="hs-dropdown-toggle py-1.5 px-3 flex items-center gap-x-1.5 border border-slate-200 bg-white text-xs font-medium text-start text-slate-700 rounded-full hover:bg-slate-50 hover:border-slate-300 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Type Motor
                                        <span id="indicator-type_motor" class="hidden relative flex h-2 w-2 ms-1">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 max-w-xs bg-white border border-slate-100 rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900 dark:border-neutral-800"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shsszd">
                                        <div class="p-4 sm:p-5 max-h-72 overflow-y-auto">
                                            <div class="mx-px grid grid-cols-3 gap-2">
                                                @foreach ($data['motor'] as $keyMotor => $motor)
                                                    <label for="hs-pro-{{ $motor['type_motor'] }}"
                                                        class="p-2.5 group relative flex justify-center items-center gap-x-3 text-center text-xs bg-white text-gray-800 border border-gray-200 cursor-pointer rounded-lg dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200
                                            has-checked:text-indigo-600 dark:has-checked:text-indigo-400
                                            has-checked:border-indigo-600 dark:has-checked:border-indigo-500
                                            has-checked:ring-1
                                            has-checked:ring-indigo-600 dark:has-checked:ring-indigo-500
                                            has-disabled:pointer-events-none
                                            has-disabled:text-gray-200 dark:has-disabled:text-neutral-700
                                            has-disabled:after:absolute
                                            has-disabled:after:inset-0
                                            has-disabled:after:bg-[linear-gradient(to_right_bottom,transparent_calc(50%-1px),var(--color-gray-200)_calc(50%-1px),var(--color-gray-200)_50%,transparent_50%)]
                                            dark:has-disabled:after:bg-[linear-gradient(to_right_bottom,transparent_calc(50%-1px),var(--color-neutral-700)_calc(50%-1px),var(--color-neutral-700)_50%,transparent_50%)] ">
                                                        <input type="checkbox" id="hs-pro-{{ $motor['type_motor'] }}"
                                                            class="hidden bg-transparent border-gray-200 text-indigo-600 focus:ring-white focus:ring-offset-0 dark:text-indigo-500 dark:border-neutral-700 dark:focus:ring-neutral-900"
                                                            name="type_motor" value="{{ $motor['type_motor'] }}">
                                                        <span class="block">
                                                            {{ $motor['type_motor'] }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Type Motor -->
                            </div>
                            <!-- End Filter Bar -->
                        </div>
                        <div class="ml-auto flex items-center">
                            <button id="clear-filters" type="button"
                                class="py-1.5 px-3 text-xs font-medium rounded-full border border-slate-200 bg-white text-slate-600 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-rose-500/15 dark:hover:text-rose-400 dark:hover:border-rose-500/30 transition-colors">
                                Clear
                            </button>
                        </div>
                    </div>
                </div>
                <!-- End Filter Bar Strip -->

                <!-- Table Content -->
                <div
                    class="overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">
                    <div class="min-w-full inline-block align-middle">
                        <table id="table1"
                            class="min-w-full divide-y divide-slate-200/80 dark:divide-neutral-700/60">
                            <thead id="thead1" class="bg-slate-50/90 dark:bg-neutral-900/50">
                                @php($table1_headers = [['', ''], ['Nama File', 'ahass_name'], ['Service ID', 'service_id'], ['Nomor Mesin', 'engine'], ['Catatan', 'notes.message']])
                                <tr>
                                    @foreach ($table1_headers as $table1_header)
                                        <th scope="col"
                                            class="{{ $table1_header[0] === '' ? 'w-12' : 'min-w-44' }} {{ $table1_header[0] === 'Action' ? 'text-right justify-end' : 'text-left' }}">
                                            <div class="hs-dropdown relative inline-flex w-full cursor-pointer">
                                                {!! $table1_header[0] === ''
                                                    ? view('components.header_checkbox_table_component.index')->render()
                                                    : '<button id="hs-pro-ptpn" type="button" class="px-5 py-3 text-start w-full flex items-center gap-x-1.5 text-[11px] font-semibold uppercase tracking-wider text-nowrap whitespace-nowrap text-slate-500 focus:outline-hidden focus:bg-slate-100 dark:text-neutral-400 dark:focus:bg-neutral-700/50 ' .
                                                        ($table1_header[0] === 'Action' ? 'justify-end text-right' : 'text-left w-full text-start') .
                                                        '" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">' .
                                                        $table1_header[0] .
                                                        '<svg class="shrink-0 size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"></path><path d="m7 9 5-5 5 5"></path></svg></button>' !!}
                                            </div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody id="tbody1" class="divide-y divide-slate-200/70 dark:divide-neutral-700/60">
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- End Table Content -->

                <!-- Footer -->
                <div
                    class="py-3 px-5 border-t border-slate-200/80 bg-slate-50/50 dark:bg-neutral-900/30 dark:border-neutral-700/60 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div id="info-table1" class="text-sm text-slate-600 dark:text-neutral-300"></div>
                    <div id="pagination-table1" class="flex justify-center sm:justify-end items-center gap-x-1"></div>
                </div>
                <!-- End Footer -->
            </div>
            <!-- End Table in Card -->
        </div>
    </div>
    @include('cek_kpb.partial.modal_upload')
    @include('cek_kpb.partial.modal')
    @include('template.empty_table_template.index')
    @include('template.loading_table_template.index')
    @include('template.processing_table_template.index')
    @include('components.row_checkbox_table_component.index')
    @include('components.toast.index')
@endsection
@section('js')
    <script>
        const jobsContainer = document.getElementById('jobs-container');
        const logsContainer = document.getElementById('logs-container');
        const refreshMonitorBtn = document.getElementById('refresh-monitor-btn');
        const refreshMonitorIcon = document.getElementById('refresh-monitor-icon');

        const emptyJobsHtml = `
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-8 text-center dark:border-neutral-700 dark:bg-neutral-900/40">
                <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-xl bg-white text-slate-400 shadow-sm border border-slate-200/80 dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-neutral-200">Tidak ada antrean aktif</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400">Upload file Excel KPB untuk memulai proses pengecekan.</p>
            </div>
        `;

        const emptyLogsHtml = `
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-8 text-center dark:border-neutral-700 dark:bg-neutral-900/40">
                <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-xl bg-white text-slate-400 shadow-sm border border-slate-200/80 dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-neutral-200">Belum ada riwayat aktivitas</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400">Log hasil proses pengecekan akan muncul di sini.</p>
            </div>
        `;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatFileSize(bytes) {
            if (!bytes && bytes !== 0) return '';
            if (bytes < 1024) return `${bytes} B`;
            if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
            return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
        }

        // Render semua job ke DOM + update KPI Antrean Aktif
        function renderJobs(jobs) {
            const list = Array.isArray(jobs) ? jobs : [];
            const activeCount = list.length;

            const kpiActive = document.getElementById('kpi-active-jobs');
            const kpiActiveSub = document.getElementById('kpi-active-jobs-sub');
            const barActive = document.getElementById('bar-active-jobs');
            const jobsBadge = document.getElementById('jobs-count-badge');

            if (kpiActive) kpiActive.textContent = activeCount.toLocaleString('id-ID');
            if (kpiActiveSub) {
                kpiActiveSub.textContent = activeCount > 0
                    ? `${activeCount} job sedang diproses`
                    : 'Semua antrean selesai';
            }
            if (barActive) barActive.style.width = activeCount > 0 ? '100%' : '0%';
            if (jobsBadge) jobsBadge.textContent = activeCount;

            jobsContainer.innerHTML = '';
            if (activeCount === 0) {
                jobsContainer.innerHTML = emptyJobsHtml;
                return;
            }

            list.forEach(job => {
                const progress = job.detail ?? job.cek_kpb_progress ?? {};
                const jobId = progress.job_id ?? job.id;
                const total = Number(progress.total ?? 0);
                const current = Number(progress.progress ?? 0);
                const percent = total > 0 ? Math.min(100, (current / total) * 100).toFixed(1) : '0.0';
                const isFailed = job.status === 'failed';
                const fileName = escapeHtml(job.file_name ?? '(belum ada file)');

                const badgeClass = isFailed
                    ? 'bg-rose-50 text-rose-700 border border-rose-200/70 dark:bg-rose-500/15 dark:text-rose-400 dark:border-0'
                    : 'bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-400 dark:border-0';
                const barClass = isFailed
                    ? 'bg-gradient-to-r from-rose-500 to-orange-500'
                    : 'bg-gradient-to-r from-sky-500 to-indigo-600';
                const statusLabel = isFailed ? 'Failed' : 'Processing';

                const html = `
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 transition-colors hover:bg-slate-50 dark:border-neutral-700/60 dark:bg-neutral-900/40 dark:hover:bg-neutral-900/70">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="flex items-start gap-2.5 min-w-0">
                                <div class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-slate-800 dark:text-neutral-100" title="${fileName}">${fileName}</p>
                                    <p id="percent-text-${jobId}" class="mt-0.5 text-[11px] text-slate-500 dark:text-neutral-400">
                                        ${percent}% &middot; ${current.toLocaleString('id-ID')} / ${total.toLocaleString('id-ID')} Checked
                                    </p>
                                </div>
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold ${badgeClass}">
                                ${isFailed ? '' : '<span class="size-1.5 rounded-full bg-sky-500 animate-pulse"></span>'}
                                ${statusLabel}
                            </span>
                        </div>
                        <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-200/80 dark:bg-neutral-700">
                            <div id="percent-bar-${jobId}"
                                class="h-full rounded-full ${barClass} transition-all duration-500"
                                style="width: ${percent}%">
                            </div>
                        </div>
                    </div>
                `;
                jobsContainer.insertAdjacentHTML('beforeend', html);
            });
        }

        // Render semua log ke DOM + update KPI Berhasil & Gagal
        function renderLogs(logs) {
            const list = Array.isArray(logs) ? logs : [];
            const totalLogs = list.length;
            const failedCount = list.filter(log => log.status === 'failed').length;
            const successCount = totalLogs - failedCount;
            const successPct = totalLogs > 0 ? Math.round((successCount / totalLogs) * 100) : 0;
            const failedPct = totalLogs > 0 ? Math.round((failedCount / totalLogs) * 100) : 0;

            const kpiSuccess = document.getElementById('kpi-success-logs');
            const kpiSuccessSub = document.getElementById('kpi-success-logs-sub');
            const barSuccess = document.getElementById('bar-success-logs');
            const kpiFailed = document.getElementById('kpi-failed-logs');
            const kpiFailedSub = document.getElementById('kpi-failed-logs-sub');
            const barFailed = document.getElementById('bar-failed-logs');
            const logsBadge = document.getElementById('logs-count-badge');

            if (kpiSuccess) kpiSuccess.textContent = successCount.toLocaleString('id-ID');
            if (kpiSuccessSub) kpiSuccessSub.textContent = totalLogs > 0 ? `${successPct}% dari ${totalLogs} log terakhir` : 'Belum ada data log';
            if (barSuccess) barSuccess.style.width = `${successPct}%`;

            if (kpiFailed) kpiFailed.textContent = failedCount.toLocaleString('id-ID');
            if (kpiFailedSub) kpiFailedSub.textContent = totalLogs > 0 ? `${failedPct}% dari ${totalLogs} log terakhir` : 'Belum ada data log';
            if (barFailed) barFailed.style.width = `${failedPct}%`;

            if (logsBadge) logsBadge.textContent = totalLogs;

            logsContainer.innerHTML = '';
            if (totalLogs === 0) {
                logsContainer.innerHTML = emptyLogsHtml;
                return;
            }

            list.forEach(log => {
                const isFailed = log.status === 'failed';
                const statusBadge = isFailed
                    ? `<span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-700 border border-rose-200/70 dark:bg-rose-500/15 dark:text-rose-400 dark:border-0">
                            <span class="size-1.5 rounded-full bg-rose-500"></span>Gagal
                       </span>`
                    : `<span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>Berhasil
                       </span>`;

                const fileName = escapeHtml(log.file_name ?? '-');
                const desc = escapeHtml(log.description ?? '-');
                const ip = escapeHtml(log.ip_address ?? '-');
                const createdAt = escapeHtml(log.created_at_human ?? '-');

                const html = `
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3.5 transition-colors hover:bg-slate-50/70 dark:border-neutral-700/60 dark:bg-neutral-900/40 dark:hover:bg-neutral-900/70">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <span class="min-w-0 flex-1 truncate text-xs font-semibold text-slate-800 dark:text-neutral-100" title="${fileName}">
                                ${fileName}
                            </span>
                            ${statusBadge}
                        </div>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-neutral-300">
                            ${desc}
                        </p>
                        <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-2 text-[11px] text-slate-500 dark:border-neutral-700/60 dark:text-neutral-400">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="text-slate-400 dark:text-neutral-500">IP:</span>
                                <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-700 dark:bg-neutral-800 dark:text-neutral-300">${ip}</code>
                            </span>
                            <span>${createdAt}</span>
                        </div>
                    </div>
                `;
                logsContainer.insertAdjacentHTML('beforeend', html);
            });
        }

        function loadMonitorData() {
            if (refreshMonitorIcon) refreshMonitorIcon.classList.add('animate-spin');
            if (refreshMonitorBtn) refreshMonitorBtn.disabled = true;

            const jobsReq = fetch('/cek-kpb/getAllJobs')
                .then(res => res.json())
                .then(jobs => renderJobs(jobs))
                .catch(err => {
                    console.error('Error fetching jobs', err);
                    renderJobs([]);
                });

            const logsReq = fetch('/cek-kpb/getAllLogJobs')
                .then(res => res.json())
                .then(logs => renderLogs(logs))
                .catch(err => {
                    console.error('Error fetching logs', err);
                    renderLogs([]);
                });

            return Promise.allSettled([jobsReq, logsReq]).finally(() => {
                if (refreshMonitorIcon) refreshMonitorIcon.classList.remove('animate-spin');
                if (refreshMonitorBtn) refreshMonitorBtn.disabled = false;
            });
        }

        if (refreshMonitorBtn) {
            refreshMonitorBtn.addEventListener('click', loadMonitorData);
        }

        // Load awal
        loadMonitorData();

        // Upload & Drag-and-Drop
        const checkKpbSubmit = document.getElementById('checkKpbSubmit');
        const inputFile = document.getElementById('hs-pro-eipb');
        const dropzone = document.getElementById('dropzone-cek-kpb');
        const previewContainer = document.getElementById('file-preview');
        const allowedExtensions = ['xls', 'xlsx'];
        let selectedFiles = [];

        function addFiles(files) {
            Array.from(files).forEach(file => {
                const ext = file.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(ext)) {
                    alert(`File "${file.name}" bukan format Excel (.xls/.xlsx)!`);
                    return;
                }

                // Skip duplikat
                if (selectedFiles.some(f => f.name === file.name)) return;

                selectedFiles.push(file);

                const fileItem = document.createElement('div');
                fileItem.className = 'flex items-center justify-between gap-x-3 rounded-xl border border-slate-200 bg-slate-50 p-2.5 dark:border-neutral-700 dark:bg-neutral-900/60';
                const safeName = escapeHtml(file.name);
                const sizeText = formatFileSize(file.size);

                fileItem.innerHTML = `
                    <div class="flex items-center gap-x-3 min-w-0">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                            <svg class="size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-slate-800 dark:text-neutral-200" title="${safeName}">${safeName}</p>
                            <p class="text-[11px] text-slate-500 dark:text-neutral-400">${sizeText}</p>
                        </div>
                    </div>
                    <button type="button" class="delete-file flex size-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/15 dark:hover:text-rose-400 transition-colors" aria-label="Hapus file">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                `;

                fileItem.querySelector('.delete-file').addEventListener('click', () => {
                    selectedFiles = selectedFiles.filter(f => f.name !== file.name);
                    fileItem.remove();
                });

                previewContainer.appendChild(fileItem);
            });
        }

        if (inputFile) {
            inputFile.addEventListener('change', function(e) {
                addFiles(e.target.files);
                e.target.value = '';
            });
        }

        if (dropzone) {
            const activeClasses = ['border-indigo-500', 'bg-indigo-50/50', 'dark:border-indigo-400', 'dark:bg-indigo-500/10'];
            ['dragenter', 'dragover'].forEach(evtName => {
                dropzone.addEventListener(evtName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add(...activeClasses);
                });
            });
            ['dragleave', 'drop'].forEach(evtName => {
                dropzone.addEventListener(evtName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove(...activeClasses);
                });
            });
            dropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer && e.dataTransfer.files) {
                    addFiles(e.dataTransfer.files);
                }
            });
        }

        if (checkKpbSubmit) {
            checkKpbSubmit.addEventListener('click', function() {
                if (selectedFiles.length === 0) {
                    document.getElementById('hs-task-created-alert-label').innerText = 'Tidak ada file yang dipilih!';
                    document.getElementById('hs-task-created-alert-content').innerText = 'Silakan pilih minimal satu file Excel untuk diunggah.';
                    document.getElementById('hs-task-created-alert-icon').innerHTML = `
                        <span
                            class="mb-4 inline-flex justify-center items-center size-12 rounded-full border-4 border-amber-50 bg-amber-100 text-amber-500 dark:bg-amber-500/15 dark:border-amber-500/20 dark:text-amber-400">
                            <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                            </svg>
                        </span>
                    `;
                    HSOverlay.open('#hs-task-created-alert');
                    return;
                }

                const originalHtml = checkKpbSubmit.innerHTML;
                checkKpbSubmit.disabled = true;
                checkKpbSubmit.innerHTML = `
                    <svg class="size-3.5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                    </svg>
                    Mengunggah...
                `;

                const formData = new FormData();
                selectedFiles.forEach(file => formData.append('excels[]', file));

                fetch('{{ route('cek-kpb.store') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(() => {
                        document.getElementById('hs-task-created-alert-label').innerText = 'Sukses';
                        document.getElementById('hs-task-created-alert-content').innerText = 'File anda berhasil diunggah dan sedang diproses.';
                        document.getElementById('hs-task-created-alert-icon').innerHTML = `
                            <span
                                class="mb-4 inline-flex justify-center items-center size-12 rounded-full border-4 border-emerald-50 bg-emerald-100 text-emerald-500 dark:bg-emerald-500/15 dark:border-emerald-500/20 dark:text-emerald-400">
                                <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M11.251.068a.5.5 0 0 1 .227.58L9.677 6.5H13a.5.5 0 0 1 .364.843l-8 8.5a.5.5 0 0 1-.842-.49L6.323 9.5H3a.5.5 0 0 1-.364-.843l8-8.5a.5.5 0 0 1 .615-.09z" />
                                </svg>
                            </span>
                        `;
                        HSOverlay.open('#hs-task-created-alert');
                        selectedFiles = [];
                        previewContainer.innerHTML = '';
                        HSOverlay.close('#hs-large-modal');
                        loadMonitorData();
                        if (typeof confetti === 'function') confetti();
                    })
                    .catch(() => {
                        document.getElementById('hs-task-created-alert-label').innerText = 'Error';
                        document.getElementById('hs-task-created-alert-content').innerText = 'Terjadi kesalahan saat mengunggah file.';
                        document.getElementById('hs-task-created-alert-icon').innerHTML = `
                            <span
                                class="mb-4 inline-flex justify-center items-center size-12 rounded-full border-4 border-rose-50 bg-rose-100 text-rose-500 dark:bg-rose-500/15 dark:border-rose-500/20 dark:text-rose-400">
                                <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                </svg>
                            </span>
                        `;
                        HSOverlay.open('#hs-task-created-alert');
                    })
                    .finally(() => {
                        checkKpbSubmit.disabled = false;
                        checkKpbSubmit.innerHTML = originalHtml;
                    });
            });
        }

        window.addEventListener('load', () => {
            $(document).ready(() => {
                let table1 = $('#table1').DataTable({
                    processing: true,
                    serverSide: true,
                    colReorder: true,
                    pagingType: 'simple_numbers',
                    ajax: {
                        url: '{{ route('datatable.cek-kpb') }}',
                        data: function(d) {
                            d.type_motor = Array.from(document.querySelectorAll(
                                'input[name="type_motor"]:checked')).map(cb => cb.value);
                            d.service_id = Array.from(document.querySelectorAll(
                                'input[name="service_id"]:checked')).map(cb => cb.value);
                        }
                    },
                    columns: [
                        {
                            data: null,
                            name: 'checkbox',
                            orderable: false,
                            searchable: false,
                            render: function() {
                                return document.getElementById('row-checkbox-table-component').innerHTML;
                            }
                        },
                        {
                            data: 'file_name',
                            name: 'file_name',
                            render: function(data, type, row) {
                                const safeFile = escapeHtml(data ?? '-');
                                const uploader = escapeHtml(row?.user?.name ?? '-');
                                return `<div class="flex items-center gap-x-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                                        <svg class="size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-800 dark:text-neutral-100 truncate max-w-xs" title="${safeFile}">${safeFile}</p>
                                        <p class="text-xs text-slate-500 dark:text-neutral-400">Oleh ${uploader}</p>
                                    </div>
                                </div>`;
                            }
                        },
                        {
                            data: 'service_id',
                            name: 'service_id',
                            render: function(data) {
                                if (data === null || data === undefined || data === '') {
                                    return `<span class="text-slate-400 dark:text-neutral-500">-</span>`;
                                }
                                return `<span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 border border-indigo-200/70 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">KPB ${escapeHtml(data)}</span>`;
                            }
                        },
                        {
                            data: 'engine',
                            name: 'engine',
                            render: function(data, type, row) {
                                const safeEngine = escapeHtml(data ?? '-');
                                const motorType = row?.motor?.type_motor ? escapeHtml(row.motor.type_motor) : '';
                                return `<div class="flex flex-col items-start gap-1">
                                    <span class="font-mono text-sm font-semibold text-slate-800 dark:text-neutral-100">${safeEngine}</span>
                                    ${motorType ? `<span class="inline-flex items-center rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-neutral-700 dark:text-neutral-300">${motorType}</span>` : ''}
                                </div>`;
                            }
                        },
                        {
                            data: 'notes',
                            name: 'notes',
                            searchable: false,
                            orderable: false,
                            render: function(data, type, row) {
                                const notes = Array.isArray(row?.notes) ? row.notes : [];
                                if (notes.length === 0) {
                                    return `<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>`;
                                }
                                return `<ul class="space-y-1 text-xs text-slate-700 dark:text-neutral-200">
                                    ${notes.map(n => `
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-amber-500"></span>
                                            <span>${escapeHtml(n.message)}</span>
                                        </li>
                                    `).join('')}
                                </ul>`;
                            }
                        },
                    ],
                    createdRow: function(row) {
                        $(row).addClass(
                            'hover:bg-slate-50/80 dark:hover:bg-neutral-700/30 text-sm text-slate-800 dark:text-white transition-colors'
                        );
                        $('td', row).addClass('py-3.5 px-5 align-middle');
                    },
                    language: {
                        emptyTable: document.getElementById('empty-table-template').innerHTML,
                        zeroRecords: document.getElementById('empty-table-template').innerHTML,
                        processing: document.getElementById('processing-table-template').innerHTML,
                        loadingRecords: document.getElementById('loading-table-template').innerHTML,
                        search: "",
                        searchPlaceholder: "Search table...",
                    },
                });
                const search = $('.dt-search');
                const length = $('.dt-length');
                const info = $('.dt-info');
                const pagination = $('.dt-paging');
                $('#topbar-table1').append(length).append(search);
                $('#pagination-table1').append(pagination);
                $('#info-table1').append(info);

                // Filter Checkbox
                ['service_id', 'type_motor'].forEach(name => {
                    document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                        cb.addEventListener('change', () => {
                            let checked = document.querySelectorAll(`input[name="${name}"]:checked`)
                                .length > 0;
                            let indicator = document.getElementById(`indicator-${name}`);
                            if (indicator) {
                                indicator.classList.toggle('hidden', !checked);
                            }

                            let tbody = document.getElementById("tbody1");
                            tbody.innerHTML = showLoadingTable(5, "Loading...");
                            table1.draw();
                        });
                    });
                });

                // Clear Filter Button
                document.getElementById('clear-filters').addEventListener('click', function() {
                    document.querySelectorAll(
                        'input[type="checkbox"][name="service_id"], input[type="checkbox"][name="type_motor"]'
                    ).forEach(cb => {
                        cb.checked = false;
                    });

                    ['service_id', 'type_motor'].forEach(field => {
                        document.getElementById(`indicator-${field}`).classList.add('hidden');
                    });
                    table1.draw();
                });
            });
        });
    </script>
@endsection
