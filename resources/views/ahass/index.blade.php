@extends('layouts.app')
@section('title', 'Ahass | Astra')
@section('main-content')
    @php
        $stats = $data['stats'] ?? [
            'total_ahass' => 0,
            'total_wilayah' => 0,
            'total_dealer' => 0,
            'total_so' => 0,
            'total_jenis_dealer' => 0,
        ];
        $wilayahCounts = $data['wilayah_counts'] ?? collect();
        $jenisDealerCounts = $data['jenis_dealer_counts'] ?? collect();
        $totalAhass = (int) ($stats['total_ahass'] ?? 0);
        $dealerPct = $totalAhass > 0 ? round(($stats['total_dealer'] / $totalAhass) * 100) : 0;
        $soPct = $totalAhass > 0 ? round(($stats['total_so'] / $totalAhass) * 100) : 0;
    @endphp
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
                            AHASS
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Astra Honda Authorized Service Station (AHASS)
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        Master data jaringan bengkel AHASS, wilayah operasional, dan kategori jenis dealer.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('home.index') }}"
                        class="inline-flex items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white hover:bg-white/20 backdrop-blur-sm transition-all">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('rekap-kpb.index') }}"
                        class="inline-flex items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white hover:bg-white/20 backdrop-blur-sm transition-all">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                        </svg>
                        Rekap KPB
                    </a>
                </div>
            </div>
            <!-- End Header -->

            <!-- Summary KPI Cards -->
            <div class="grid gap-4 sm:grid-cols-3">
                <!-- Total Jaringan AHASS -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-indigo-500/10 blur-2xl transition-all duration-300 group-hover:bg-indigo-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Total Jaringan AHASS
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($totalAhass, 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-md shadow-indigo-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="truncate">Tersebar di {{ number_format($stats['total_wilayah'], 0, ',', '.') }} wilayah operasional</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/70 dark:bg-indigo-500/15 dark:text-indigo-400 dark:border-0">
                            Master AHASS
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-blue-600 transition-all duration-500"
                            style="width: {{ $totalAhass > 0 ? '100%' : '0%' }}"></div>
                    </div>
                </div>

                <!-- Kategori Dealer (H23 & H123) -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-sky-500/10 blur-2xl transition-all duration-300 group-hover:bg-sky-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Kategori Dealer (H23 &amp; H123)
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($stats['total_dealer'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-cyan-600 text-white shadow-md shadow-sky-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="truncate">{{ $dealerPct }}% dari total jaringan AHASS</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-400 dark:border-0">
                            Dealer
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-cyan-600 transition-all duration-500"
                            style="width: {{ $dealerPct }}%"></div>
                    </div>
                </div>

                <!-- Kategori SO (Non-Dealer) -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-emerald-500/10 blur-2xl transition-all duration-300 group-hover:bg-emerald-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Kategori SO (Non-Dealer)
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($stats['total_so'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md shadow-emerald-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="truncate">{{ $soPct }}% dari total jaringan AHASS</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                            SO
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-500"
                            style="width: {{ $soPct }}%"></div>
                    </div>
                </div>
            </div>
            <!-- End Summary KPI Cards -->

            <!-- Table Card -->
            <div
                class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60 dark:bg-neutral-800/90 dark:border-neutral-700/60 dark:shadow-none">
                <!-- Header -->
                <div class="border-b border-slate-200/80 dark:border-neutral-700/60">
                    <div class="py-3.5 px-5 flex flex-wrap justify-between items-center gap-y-2 gap-x-5">
                        <!-- Input Search -->
                        <div id="topbar-table1" class="flex flex-1 flex-wrap items-center justify-start gap-x-3 gap-y-2">
                        </div>
                        <!-- End Input Search -->

                        <div class="flex justify-end items-center gap-x-2">
                            <button type="button" aria-haspopup="dialog" aria-expanded="false"
                                aria-controls="hs-large-modal" data-hs-overlay="#hs-large-modal"
                                class="py-2 px-3.5 inline-flex cursor-pointer items-center gap-x-2 text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:ring-2 focus:ring-indigo-500/40 transition-colors">
                                <svg class="hidden sm:block shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                Add Data
                            </button>
                        </div>
                    </div>
                </div>
                <!-- End Header -->

                <!-- Filter Bar Strip -->
                <div class="py-3 px-5 bg-slate-50/70 border-b border-slate-200/70 dark:bg-neutral-900/40 dark:border-neutral-700/60">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-neutral-500 me-1">
                                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                </svg>
                                Filter
                            </span>

                            <!-- Dropdown Wilayah -->
                            <div class="hs-dropdown [--auto-close:inside] inline-block">
                                <button id="hs-pro-shsfbctd" type="button"
                                    class="hs-dropdown-toggle py-1.5 px-3 flex items-center gap-x-1.5 border border-slate-200 bg-white text-xs font-medium text-start text-slate-700 rounded-full hover:bg-slate-50 hover:border-slate-300 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors"
                                    aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Wilayah">
                                    Wilayah
                                    <span id="indicator-wilayah" class="hidden relative flex h-2 w-2 ms-1">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                                    </span>
                                    <svg class="shrink-0 size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-64 hidden z-30 bg-white border border-slate-100 rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900 dark:border-neutral-800"
                                    role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shsfbctd">
                                    <div class="p-3 max-h-72 overflow-y-auto space-y-0.5 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                        @forelse ($data['wilayah'] as $wilayah)
                                            <label
                                                class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-slate-100 dark:hover:bg-neutral-800 transition-colors">
                                                <input type="checkbox" name="wilayah"
                                                    class="shrink-0 size-4.5 border-slate-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-600 dark:checked:bg-indigo-500 dark:checked:border-indigo-500"
                                                    value="{{ $wilayah }}">
                                                <span class="ms-2.5 text-slate-700 dark:text-neutral-300 truncate">{{ $wilayah }}</span>
                                                <span class="ms-auto ps-2 text-xs font-medium text-slate-400 dark:text-neutral-500">
                                                    {{ $wilayahCounts[$wilayah] ?? 0 }}
                                                </span>
                                            </label>
                                        @empty
                                            <p class="py-3 text-center text-xs text-slate-400 dark:text-neutral-500">
                                                Belum ada data wilayah
                                            </p>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- End Dropdown Menu -->
                            </div>
                            <!-- End Dropdown Wilayah -->

                            <!-- Dropdown Jenis Dealer -->
                            <div class="hs-dropdown [--auto-close:inside] inline-block">
                                <button id="hs-pro-shscld" type="button"
                                    class="hs-dropdown-toggle py-1.5 px-3 flex items-center gap-x-1.5 border border-slate-200 bg-white text-xs font-medium text-start text-slate-700 rounded-full hover:bg-slate-50 hover:border-slate-300 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors"
                                    aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Jenis Dealer">
                                    Jenis Dealer
                                    <span id="indicator-jenis_dealer" class="hidden relative flex h-2 w-2 ms-1">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-600"></span>
                                    </span>
                                    <svg class="shrink-0 size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-60 hidden z-30 bg-white border border-slate-100 rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900 dark:border-neutral-800"
                                    role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shscld">
                                    <div class="p-3 max-h-72 overflow-y-auto space-y-0.5 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                        @forelse ($data['jenis_dealer'] as $jenis_dealer)
                                            @php
                                                $jdSlug = \Illuminate\Support\Str::slug($jenis_dealer);
                                            @endphp
                                            <label for="hs-pro-shflocss-{{ $jdSlug }}"
                                                class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-slate-100 dark:hover:bg-neutral-800 transition-colors">
                                                <input type="checkbox" name="jenis_dealer"
                                                    class="shrink-0 size-4.5 border-slate-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-600 dark:checked:bg-indigo-500 dark:checked:border-indigo-500"
                                                    id="hs-pro-shflocss-{{ $jdSlug }}" value="{{ $jenis_dealer }}">
                                                <span class="ms-2.5 text-slate-700 dark:text-neutral-300 truncate">{{ $jenis_dealer }}</span>
                                                <span class="ms-auto ps-2 text-xs font-medium text-slate-400 dark:text-neutral-500">
                                                    {{ $jenisDealerCounts[$jenis_dealer] ?? 0 }}
                                                </span>
                                            </label>
                                        @empty
                                            <p class="py-3 text-center text-xs text-slate-400 dark:text-neutral-500">
                                                Belum ada data jenis dealer
                                            </p>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- End Dropdown Menu -->
                            </div>
                            <!-- End Dropdown Jenis Dealer -->
                        </div>

                        <div class="flex items-center">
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
                                @php
                                    $table1_headers = [
                                        ['', 'w-12'],
                                        ['Nama Ahass', 'min-w-56'],
                                        ['Kode Ahass', 'min-w-32'],
                                        ['Nama Ahass TTPK', 'min-w-48'],
                                        ['Wilayah', 'min-w-44'],
                                        ['Jenis Dealer', 'min-w-36'],
                                    ];
                                @endphp
                                <tr>
                                    @foreach ($table1_headers as $table1_header)
                                        <th scope="col" class="{{ $table1_header[1] }} text-left">
                                            <div class="hs-dropdown relative inline-flex w-full cursor-pointer">
                                                @if ($table1_header[0] === '')
                                                    {!! view('components.header_checkbox_table_component.index')->render() !!}
                                                @else
                                                    <button type="button"
                                                        class="px-5 py-3 text-left w-full flex items-center gap-x-1.5 text-[11px] font-semibold uppercase tracking-wider text-nowrap whitespace-nowrap text-slate-500 focus:outline-hidden focus:bg-slate-100 dark:text-neutral-400 dark:focus:bg-neutral-700/50"
                                                        aria-haspopup="menu" aria-expanded="false"
                                                        aria-label="Sort {{ $table1_header[0] }}">
                                                        {{ $table1_header[0] }}
                                                        <svg class="shrink-0 size-3.5 text-slate-400"
                                                            xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m7 15 5 5 5-5"></path>
                                                            <path d="m7 9 5-5 5 5"></path>
                                                        </svg>
                                                    </button>
                                                @endif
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
            <!-- End Table Card -->
        </div>
    </div>
    @include('home.partial.modal_cu')
    @include('template.empty_table_template.index')
    @include('template.loading_table_template.index')
    @include('template.processing_table_template.index')
    @include('components.row_checkbox_table_component.index')
    @include('components.toast.index')
@endsection
@section('js')
    <script>
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        window.addEventListener('load', () => {
            $(document).ready(() => {
                let table1 = $('#table1').DataTable({
                    processing: true,
                    serverSide: true,
                    colReorder: true,
                    pagingType: 'simple_numbers',
                    ajax: {
                        url: '{{ route('datatable.ahass') }}',
                        data: function(d) {
                            d.wilayah = Array.from(document.querySelectorAll(
                                'input[name="wilayah"]:checked')).map(cb => cb.value);
                            d.jenis_dealer = Array.from(document.querySelectorAll(
                                'input[name="jenis_dealer"]:checked')).map(cb => cb.value);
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
                            data: 'nama_ahass',
                            name: 'nama_ahass',
                            render: function(data, type, row) {
                                const safeName = escapeHtml(data ?? '-');
                                const safeCode = escapeHtml(row?.kode_ahass ?? '-');
                                return `<div class="flex items-center gap-x-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-200/70 dark:bg-indigo-500/15 dark:text-indigo-400 dark:border-0">
                                        <svg class="size-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-800 dark:text-neutral-100 truncate max-w-xs" title="${safeName}">${safeName}</p>
                                        <p class="font-mono text-xs text-slate-500 dark:text-neutral-400">${safeCode}</p>
                                    </div>
                                </div>`;
                            }
                        },
                        {
                            data: 'kode_ahass',
                            name: 'kode_ahass',
                            render: function(data) {
                                if (!data) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                return `<code class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-700 dark:bg-neutral-700/80 dark:text-neutral-200">${escapeHtml(data)}</code>`;
                            }
                        },
                        {
                            data: 'nama_ahass_ttpk',
                            name: 'nama_ahass_ttpk',
                            render: function(data) {
                                if (!data) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                return `<span class="text-sm text-slate-700 dark:text-neutral-200">${escapeHtml(data)}</span>`;
                            }
                        },
                        {
                            data: 'wilayah',
                            name: 'wilayah',
                            render: function(data) {
                                const safeWilayah = escapeHtml(data ?? '-');
                                return `<div class="flex items-start gap-2">
                                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-emerald-500"></span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-neutral-100">${safeWilayah}</p>
                                        <p class="text-xs text-slate-500 dark:text-neutral-400">Kalimantan Barat</p>
                                    </div>
                                </div>`;
                            }
                        },
                        {
                            data: 'jenis_dealer',
                            name: 'jenis_dealer',
                            render: function(data) {
                                if (!data) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                const val = String(data).trim();
                                const isDealer = val === 'H23' || val === 'H123';
                                const badgeClass = isDealer
                                    ? 'bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-300 dark:border-0'
                                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-0';
                                return `<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ${badgeClass}">${escapeHtml(val)}</span>`;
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
                ['wilayah', 'jenis_dealer'].forEach(name => {
                    document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                        cb.addEventListener('change', () => {
                            const checked = document.querySelectorAll(
                                `input[name="${name}"]:checked`
                            ).length > 0;
                            const indicator = document.getElementById(`indicator-${name}`);
                            if (indicator) {
                                indicator.classList.toggle('hidden', !checked);
                            }
                            table1.draw();
                        });
                    });
                });

                // Clear Filter Button
                document.getElementById('clear-filters').addEventListener('click', function() {
                    document.querySelectorAll(
                        'input[type="checkbox"][name="wilayah"], input[type="checkbox"][name="jenis_dealer"]'
                    ).forEach(cb => {
                        cb.checked = false;
                    });

                    ['wilayah', 'jenis_dealer'].forEach(field => {
                        const indicator = document.getElementById(`indicator-${field}`);
                        if (indicator) indicator.classList.add('hidden');
                    });
                    table1.draw();
                });
            });
        });
    </script>
@endsection
