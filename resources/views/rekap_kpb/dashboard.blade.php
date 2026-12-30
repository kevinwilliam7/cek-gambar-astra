@extends('layouts.app')
@section('title', 'Ahass | Home - Dashboard Rekap KPB')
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
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/10 text-indigo-200">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Dashboard
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Dashboard KPB Fisik & Digital
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        Monitoring klaim KPB Fisik, Digital & Belum Terkategori yang Diterima AHM dan Ditolak AHM per bulan berdasarkan <code class="px-1.5 py-0.5 rounded bg-white/10 text-indigo-200 text-xs">ttpk_date</code>
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('rekap-kpb.index') }}"
                        class="inline-flex items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white hover:bg-white/20 backdrop-blur-sm transition-all">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                        </svg>
                        Buka Data Rekap KPB
                    </a>
                </div>
            </div>
            <!-- End Header -->

            <!-- Filter Bar (menyatu dengan latar belakang) -->
            <div class="relative z-40 py-1">
                <div class="flex flex-wrap items-center gap-2 md:gap-2.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-300 me-1">
                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                        </svg>
                        Filter
                    </span>
                    <!-- Dropdown Tahun TTPK -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-year" type="button"
                            class="hs-dropdown-toggle py-1.5 px-3.5 flex items-center gap-x-1.5 border border-white/20 bg-white/10 text-sm text-start text-white rounded-full hover:bg-white/20 focus:outline-hidden focus:bg-white/20 transition-colors"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Tahun TTPK">
                            <span>Tahun TTPK: <strong id="label-year">{{ $defaultYear }}</strong></span>
                            <span id="indicator-year" class="hidden relative flex h-2 w-2 ms-1">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-400"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-56 hidden z-50 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
                            role="menu" aria-orientation="vertical" aria-labelledby="dash-dd-year">
                            <div class="p-3 space-y-0.5">
                                @foreach ($years as $year)
                                    <label for="dash-year-{{ $year }}"
                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                        <input type="radio" id="dash-year-{{ $year }}" name="year" value="{{ $year }}"
                                            {{ $year == $defaultYear ? 'checked' : '' }}
                                            class="shrink-0 size-4 border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:bg-neutral-900 dark:border-neutral-500">
                                        <span class="ms-2 text-gray-800 dark:text-neutral-300">{{ $year }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Service ID -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-service" type="button"
                            class="hs-dropdown-toggle py-1.5 px-3.5 flex items-center gap-x-1.5 border border-white/20 bg-white/10 text-sm text-start text-white rounded-full hover:bg-white/20 focus:outline-hidden focus:bg-white/20 transition-colors"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Service ID">
                            Service ID
                            <span id="indicator-service_id" class="hidden relative flex h-2 w-2 ms-1">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-400"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-56 hidden z-50 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
                            role="menu" aria-orientation="vertical" aria-labelledby="dash-dd-service">
                            <div class="p-3 space-y-0.5">
                                @foreach ($serviceIds as $sid)
                                    <label for="dash-sid-{{ $sid }}"
                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                        <input type="checkbox" id="dash-sid-{{ $sid }}" name="service_id" value="{{ $sid }}"
                                            class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500">
                                        <span class="ms-2 text-gray-800 dark:text-neutral-300">KPB {{ $sid }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Type Motor -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-motor" type="button"
                            class="hs-dropdown-toggle py-1.5 px-3.5 flex items-center gap-x-1.5 border border-white/20 bg-white/10 text-sm text-start text-white rounded-full hover:bg-white/20 focus:outline-hidden focus:bg-white/20 transition-colors"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Type Motor">
                            Type Motor
                            <span id="indicator-type_motor" class="hidden relative flex h-2 w-2 ms-1">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full max-w-xs hidden z-50 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
                            role="menu" aria-orientation="vertical" aria-labelledby="dash-dd-motor">
                            <div class="p-4 max-h-72 overflow-y-auto">
                                <div class="mx-px grid grid-cols-3 gap-2">
                                    @foreach ($motors as $motorName)
                                        <label for="dash-motor-{{ \Illuminate\Support\Str::slug($motorName) }}"
                                            class="p-2 group relative flex justify-center items-center text-center text-xs bg-white text-gray-800 border border-gray-200 cursor-pointer rounded-lg dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200
                                            has-checked:text-indigo-600 dark:has-checked:text-indigo-400
                                            has-checked:border-indigo-600 dark:has-checked:border-indigo-500
                                            has-checked:ring-1 has-checked:ring-indigo-600 dark:has-checked:ring-indigo-500">
                                            <input type="checkbox" id="dash-motor-{{ \Illuminate\Support\Str::slug($motorName) }}"
                                                class="hidden" name="type_motor" value="{{ $motorName }}">
                                            <span class="block">{{ $motorName }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Jenis KPB -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-jenis-kpb" type="button"
                            class="hs-dropdown-toggle py-1.5 px-3.5 flex items-center gap-x-1.5 border border-white/20 bg-white/10 text-sm text-start text-white rounded-full hover:bg-white/20 focus:outline-hidden focus:bg-white/20 transition-colors"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Jenis KPB">
                            Jenis KPB
                            <span id="indicator-jenis_kpb" class="hidden relative flex h-2 w-2 ms-1">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-400"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-60 hidden z-50 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
                            role="menu" aria-orientation="vertical" aria-labelledby="dash-dd-jenis-kpb">
                            <div class="p-3 space-y-0.5">
                                @foreach (['fisik' => 'Fisik', 'digital' => 'Digital', 'tanpa_jenis' => 'Belum Terkategori'] as $jkKey => $jkLabel)
                                    <label for="dash-jk-{{ $jkKey }}"
                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                        <input type="checkbox" id="dash-jk-{{ $jkKey }}" name="jenis_kpb" value="{{ $jkKey }}"
                                            class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500">
                                        <span class="ms-2 text-gray-800 dark:text-neutral-300">{{ $jkLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Kategori Dealer/SO -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-kategori" type="button"
                            class="hs-dropdown-toggle py-1.5 px-3.5 flex items-center gap-x-1.5 border border-white/20 bg-white/10 text-sm text-start text-white rounded-full hover:bg-white/20 focus:outline-hidden focus:bg-white/20 transition-colors"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Kategori">
                            Kategori
                            <span id="indicator-kategori_dealer" class="hidden relative flex h-2 w-2 ms-1">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-400"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-60 hidden z-50 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
                            role="menu" aria-orientation="vertical" aria-labelledby="dash-dd-kategori">
                            <div class="p-3 space-y-0.5">
                                <label for="dash-kat-dealer"
                                    class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                    <input type="checkbox" id="dash-kat-dealer" name="kategori_dealer" value="dealer"
                                        class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500">
                                    <span class="ms-2 text-gray-800 dark:text-neutral-300">Dealer (H23 & H123)</span>
                                </label>
                                <label for="dash-kat-so"
                                    class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                    <input type="checkbox" id="dash-kat-so" name="kategori_dealer" value="so"
                                        class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500">
                                    <span class="ms-2 text-gray-800 dark:text-neutral-300">SO (Selain H23 & H123)</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Jenis Dealer -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-jenis-dealer" type="button"
                            class="hs-dropdown-toggle py-1.5 px-3.5 flex items-center gap-x-1.5 border border-white/20 bg-white/10 text-sm text-start text-white rounded-full hover:bg-white/20 focus:outline-hidden focus:bg-white/20 transition-colors"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Jenis Dealer">
                            Jenis Dealer
                            <span id="indicator-jenis_dealer" class="hidden relative flex h-2 w-2 ms-1">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-400"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-56 hidden z-50 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
                            role="menu" aria-orientation="vertical" aria-labelledby="dash-dd-jenis-dealer">
                            <div class="p-3 max-h-64 overflow-y-auto space-y-0.5">
                                @foreach ($jenisDealers as $jd)
                                    <label for="dash-jd-{{ \Illuminate\Support\Str::slug($jd) }}"
                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                        <input type="checkbox" id="dash-jd-{{ \Illuminate\Support\Str::slug($jd) }}" name="jenis_dealer" value="{{ $jd }}"
                                            class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500">
                                        <span class="ms-2 text-gray-800 dark:text-neutral-300">{{ $jd }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Clear Filters -->
                    <div class="ml-auto flex items-center">
                        <button type="button" id="clear-filters"
                            class="py-1.5 px-3.5 text-xs font-semibold rounded-full border border-white/20 bg-white/10 text-white hover:bg-rose-500/20 hover:text-rose-200 hover:border-rose-400/40 transition-colors">
                            Clear
                        </button>
                    </div>
                </div>
            </div>
            <!-- End Filter Bar -->

            <!-- KPI Cards -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Fisik Diterima -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="absolute -right-6 -top-6 size-24 rounded-full bg-emerald-500/10 blur-2xl transition-all duration-300 group-hover:bg-emerald-500/20"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                    Fisik — Diterima AHM
                                </p>
                            </div>
                            <p id="kpi-fisik-diterima" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">-</p>
                        </div>
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md shadow-emerald-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-fisik-diterima-sub">Memuat data...</span>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">Fisik</span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-fisik-diterima" class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Digital Diterima -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="absolute -right-6 -top-6 size-24 rounded-full bg-sky-500/10 blur-2xl transition-all duration-300 group-hover:bg-sky-500/20"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Digital — Diterima AHM
                            </p>
                            <p id="kpi-digital-diterima" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">-</p>
                        </div>
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-md shadow-sky-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-digital-diterima-sub">Memuat data...</span>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-400 dark:border-0">Digital</span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-digital-diterima" class="h-full rounded-full bg-sky-500 transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Belum Terkategori Diterima -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="absolute -right-6 -top-6 size-24 rounded-full bg-amber-500/10 blur-2xl transition-all duration-300 group-hover:bg-amber-500/20"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Belum Terkategori — Diterima AHM
                            </p>
                            <p id="kpi-tanpa-jenis-diterima" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">-</p>
                        </div>
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-md shadow-amber-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-tanpa-jenis-diterima-sub">Memuat data...</span>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70 dark:bg-amber-500/15 dark:text-amber-400 dark:border-0">Tanpa Jenis</span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-tanpa-jenis-diterima" class="h-full rounded-full bg-amber-500 transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Fisik Ditolak -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="absolute -right-6 -top-6 size-24 rounded-full bg-orange-500/10 blur-2xl transition-all duration-300 group-hover:bg-orange-500/20"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Fisik — Ditolak AHM
                            </p>
                            <p id="kpi-fisik-ditolak" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-rose-600 dark:text-rose-400">-</p>
                        </div>
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-orange-400 to-rose-500 text-white shadow-md shadow-orange-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-fisik-ditolak-sub">Memuat data...</span>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-orange-50 text-orange-700 border border-orange-200/70 dark:bg-orange-500/15 dark:text-orange-400 dark:border-0">Reject Fisik</span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-fisik-ditolak" class="h-full rounded-full bg-orange-500 transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Digital Ditolak -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="absolute -right-6 -top-6 size-24 rounded-full bg-rose-500/10 blur-2xl transition-all duration-300 group-hover:bg-rose-500/20"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Digital — Ditolak AHM
                            </p>
                            <p id="kpi-digital-ditolak" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-rose-600 dark:text-rose-400">-</p>
                        </div>
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-pink-600 text-white shadow-md shadow-rose-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-digital-ditolak-sub">Memuat data...</span>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/70 dark:bg-rose-500/15 dark:text-rose-400 dark:border-0">Reject Digital</span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-digital-ditolak" class="h-full rounded-full bg-rose-500 transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Belum Terkategori Ditolak -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="absolute -right-6 -top-6 size-24 rounded-full bg-purple-500/10 blur-2xl transition-all duration-300 group-hover:bg-purple-500/20"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Belum Terkategori — Ditolak AHM
                            </p>
                            <p id="kpi-tanpa-jenis-ditolak" class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-rose-600 dark:text-rose-400">-</p>
                        </div>
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 text-white shadow-md shadow-purple-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between text-xs text-slate-500 dark:text-neutral-400">
                        <span id="kpi-tanpa-jenis-ditolak-sub">Memuat data...</span>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-200/70 dark:bg-purple-500/15 dark:text-purple-400 dark:border-0">Reject Tanpa Jenis</span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div id="bar-tanpa-jenis-ditolak" class="h-full rounded-full bg-purple-500 transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <!-- Info Banner jika ada data tanpa jenis_kpb -->
            <div id="banner-tanpa-jenis"
                class="hidden rounded-xl border border-amber-200/80 bg-amber-50/90 px-4 py-3 text-xs text-amber-800 shadow-xs dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            </div>

            <!-- Charts Grid -->
            <div class="grid gap-5 lg:grid-cols-3">
                <!-- Chart Diterima AHM per Bulan -->
                <div class="lg:col-span-2 flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4 pb-3.5 border-b border-slate-100 dark:border-neutral-700/70">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md shadow-emerald-500/20">
                                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                    Jumlah KPB Diterima AHM per Bulan
                                </h2>
                                <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                                    Perbandingan klaim dibayar AHM tahun <span class="chart-year-label font-semibold text-slate-700 dark:text-neutral-300">{{ $defaultYear }}</span>
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <span id="diterima-total-pill" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-0">
                                        Total: -
                                    </span>
                                    <span id="diterima-peak-pill" class="hidden inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600 dark:bg-neutral-700/80 dark:text-neutral-300">
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <div class="inline-flex items-center rounded-xl border border-slate-200/80 bg-slate-100/80 p-0.5 dark:border-neutral-700 dark:bg-neutral-900/70" role="group" aria-label="Tipe grafik diterima">
                                <button type="button" data-chart-target="diterima" data-chart-mode="bar"
                                    class="chart-mode-btn cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-all bg-white text-slate-900 shadow-xs dark:bg-neutral-700 dark:text-white">
                                    Bar
                                </button>
                                <button type="button" data-chart-target="diterima" data-chart-mode="stacked"
                                    class="chart-mode-btn cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-all text-slate-500 hover:text-slate-800 dark:text-neutral-400 dark:hover:text-white">
                                    Stacked
                                </button>
                                <button type="button" data-chart-target="diterima" data-chart-mode="area"
                                    class="chart-mode-btn cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-all text-slate-500 hover:text-slate-800 dark:text-neutral-400 dark:hover:text-white">
                                    Area
                                </button>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1 py-1 px-2.5 rounded-full text-[11px] font-medium bg-indigo-50 text-indigo-600 border border-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">
                                Klik batang untuk detail AHASS
                            </span>
                        </div>
                    </div>
                    <div class="relative flex-1 min-h-[340px]">
                        <div id="loading-diterima" class="hidden absolute inset-0 z-10 flex items-center justify-center rounded-xl bg-white/70 backdrop-blur-[1px] dark:bg-neutral-800/70">
                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-600 shadow-sm dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-300">
                                <svg class="size-3.5 animate-spin text-indigo-600 dark:text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                </svg>
                                Memuat grafik...
                            </span>
                        </div>
                        <div id="chart-diterima" class="min-h-[340px] cursor-pointer"></div>
                    </div>
                </div>

                <!-- Chart Komposisi Donut -->
                <div class="flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div class="mb-3 pb-3.5 border-b border-slate-100 dark:border-neutral-700/70 flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-md shadow-indigo-500/20">
                                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                    Komposisi Tahunan
                                </h2>
                                <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                                    Proporsi tahun <span class="chart-year-label font-semibold text-slate-700 dark:text-neutral-300">{{ $defaultYear }}</span>
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex shrink-0 items-center py-1 px-2.5 rounded-full text-[10px] font-medium bg-indigo-50 text-indigo-600 border border-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">
                            Klik slice
                        </span>
                    </div>
                    <div id="chart-komposisi" class="min-h-[250px] flex items-center justify-center cursor-pointer"></div>
                    <div id="donut-custom-legend" class="mt-3 space-y-1.5 border-t border-slate-100 pt-3 dark:border-neutral-700/70"></div>
                </div>
            </div>

            <!-- Chart Ditolak AHM per Bulan -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-4 pb-3.5 border-b border-slate-100 dark:border-neutral-700/70">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-orange-500 text-white shadow-md shadow-rose-500/20">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6 9 12.75l4.286-4.286a11.948 11.948 0 0 1 4.306 6.43l.776 2.898m0 0 3.182-5.511m-3.182 5.51-5.511-3.181" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                Jumlah KPB Ditolak AHM per Bulan
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                                Skala khusus klaim tidak dibayar agar tren penolakan tahun <span class="chart-year-label font-semibold text-slate-700 dark:text-neutral-300">{{ $defaultYear }}</span> terlihat jelas
                            </p>
                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                <span id="ditolak-total-pill" class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700 border border-rose-200/70 dark:bg-rose-500/15 dark:text-rose-300 dark:border-0">
                                    Total: -
                                </span>
                                <span id="ditolak-peak-pill" class="hidden inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600 dark:bg-neutral-700/80 dark:text-neutral-300">
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <div class="inline-flex items-center rounded-xl border border-slate-200/80 bg-slate-100/80 p-0.5 dark:border-neutral-700 dark:bg-neutral-900/70" role="group" aria-label="Tipe grafik ditolak">
                            <button type="button" data-chart-target="ditolak" data-chart-mode="bar"
                                class="chart-mode-btn cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-all bg-white text-slate-900 shadow-xs dark:bg-neutral-700 dark:text-white">
                                Bar
                            </button>
                            <button type="button" data-chart-target="ditolak" data-chart-mode="area"
                                class="chart-mode-btn cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-all text-slate-500 hover:text-slate-800 dark:text-neutral-400 dark:hover:text-white">
                                Area
                            </button>
                        </div>
                        <span class="hidden sm:inline-flex items-center gap-1 py-1 px-2.5 rounded-full text-[11px] font-medium bg-rose-50 text-rose-600 border border-rose-100 dark:bg-rose-500/15 dark:text-rose-300 dark:border-0">
                            Klik batang untuk detail AHASS
                        </span>
                    </div>
                </div>
                <div class="relative min-h-[310px]">
                    <div id="loading-ditolak" class="hidden absolute inset-0 z-10 flex items-center justify-center rounded-xl bg-white/70 backdrop-blur-[1px] dark:bg-neutral-800/70">
                        <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-600 shadow-sm dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-300">
                            <svg class="size-3.5 animate-spin text-rose-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                            </svg>
                            Memuat grafik...
                        </span>
                    </div>
                    <div id="chart-ditolak" class="min-h-[310px] cursor-pointer"></div>
                </div>
            </div>

            <!-- Monthly Summary Table -->
            <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60 overflow-hidden dark:border-neutral-700 dark:bg-neutral-800 dark:shadow-none">
                <div class="px-5 py-4 border-b border-slate-200/80 dark:border-neutral-700 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-800 dark:text-white">
                            Rincian Bulanan Tahun <span class="chart-year-label">{{ $defaultYear }}</span>
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                            Berdasarkan bulan dari kolom <code class="px-1 py-0.5 rounded bg-slate-100 text-indigo-600 dark:bg-neutral-700 dark:text-indigo-400">ttpk_date</code> — klik angka untuk detail AHASS
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-neutral-700 text-sm">
                        <thead class="bg-slate-50/90 dark:bg-neutral-700/50 text-xs uppercase text-slate-500 dark:text-neutral-400">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Bulan</th>
                                <th class="px-4 py-3 text-right font-semibold text-emerald-700 dark:text-emerald-400">Fisik Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-rose-600 dark:text-rose-400">Fisik Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold text-sky-700 dark:text-sky-400">Digital Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-rose-600 dark:text-rose-400">Digital Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold text-amber-700 dark:text-amber-400">Belum Terkategori Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-purple-700 dark:text-purple-400">Belum Terkategori Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-700 dark:text-neutral-200">Total Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-700 dark:text-neutral-200">Total Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-800 dark:text-white">Total Klaim</th>
                            </tr>
                        </thead>
                        <tbody id="summary-table-body" class="divide-y divide-slate-100 dark:divide-neutral-700 text-slate-700 dark:text-neutral-200">
                            <tr>
                                <td colspan="10" class="px-4 py-6 text-center text-slate-400">Memuat data...</td>
                            </tr>
                        </tbody>
                        <tfoot id="summary-table-foot" class="bg-slate-100/80 border-t-2 border-slate-200 dark:bg-neutral-700/40 dark:border-neutral-600 font-semibold text-slate-900 dark:text-white">
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail AHASS -->
    <div id="modal-ahass-detail"
        class="hidden fixed inset-0 z-80 flex items-center justify-center bg-black/60 backdrop-blur-xs p-3 sm:p-6 overflow-y-auto"
        role="dialog" aria-modal="true" aria-labelledby="modal-ahass-title">
        <div class="w-full max-w-5xl rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-neutral-700 dark:bg-neutral-800 overflow-hidden my-auto max-h-[90vh] flex flex-col">
            <!-- Modal Header -->
            <div class="px-5 py-4 border-b border-gray-200 dark:border-neutral-700 flex items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="modal-ahass-badge" class="inline-flex items-center py-0.5 px-2.5 rounded-full text-xs font-semibold"></span>
                        <span id="modal-ahass-period" class="text-xs font-medium text-gray-500 dark:text-neutral-400"></span>
                    </div>
                    <h3 id="modal-ahass-title" class="mt-1 text-lg font-semibold text-gray-800 dark:text-white">
                        Detail per AHASS
                    </h3>
                    <p id="modal-ahass-subtitle" class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">
                        Memuat data...
                    </p>
                </div>
                <button type="button" id="modal-ahass-close"
                    class="inline-flex items-center justify-center size-8 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-200">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-5 overflow-y-auto space-y-5 flex-1">
                <div id="modal-ahass-loading" class="py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                    Memuat grafik & rincian AHASS...
                </div>

                <div id="modal-ahass-content" class="hidden space-y-5">
                    <!-- Grafik Horizontal Top AHASS -->
                    <div class="rounded-xl border border-gray-200 dark:border-neutral-700 p-4 bg-gray-50/50 dark:bg-neutral-900/40">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">
                                Grafik Jumlah per AHASS <span id="modal-chart-note" class="text-xs font-normal text-gray-500 dark:text-neutral-400"></span>
                            </h4>
                            <span class="inline-flex items-center py-0.5 px-2.5 rounded-full text-[11px] font-medium bg-indigo-50 text-indigo-600 border border-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">
                                Klik batang atau baris tabel untuk buka data di Rekap KPB
                            </span>
                        </div>
                        <div id="chart-ahass-detail" class="cursor-pointer"></div>
                    </div>

                    <!-- Tabel Semua AHASS -->
                    <div class="rounded-xl border border-gray-200 dark:border-neutral-700 overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 dark:bg-neutral-700/40 border-b border-gray-200 dark:border-neutral-700 flex flex-wrap items-center justify-between gap-2">
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">
                                Daftar Lengkap AHASS
                            </h4>
                            <input type="text" id="modal-ahass-search" placeholder="Cari nama / kode AHASS..."
                                class="py-1.5 px-3 text-xs rounded-lg border border-gray-300 bg-white text-gray-800 focus:ring-2 focus:ring-indigo-500 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-200 w-56">
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 text-xs">
                                <thead class="bg-gray-50 dark:bg-neutral-700/60 text-gray-500 dark:text-neutral-400 sticky top-0">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-semibold w-10">#</th>
                                        <th class="px-3 py-2 text-left font-semibold">Kode AHASS</th>
                                        <th class="px-3 py-2 text-left font-semibold">Nama AHASS</th>
                                        <th class="px-3 py-2 text-left font-semibold">Wilayah</th>
                                        <th class="px-3 py-2 text-left font-semibold">Jenis</th>
                                        <th class="px-3 py-2 text-right font-semibold">Jumlah</th>
                                        <th class="px-3 py-2 text-right font-semibold">%</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-ahass-tbody" class="divide-y divide-gray-200 dark:divide-neutral-700 text-gray-700 dark:text-neutral-200">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        window.addEventListener('load', () => {
            const defaultYear = '{{ $defaultYear }}';

            const getSelectedYear = () => {
                const checked = document.querySelector('input[name="year"]:checked');
                return checked ? checked.value : defaultYear;
            };
            const getCheckedValues = (name) =>
                Array.from(document.querySelectorAll(`input[name="${name}"]:checked`)).map(cb => cb.value);

            const appendFilterParams = (params) => {
                getCheckedValues('service_id').forEach(v => params.append('service_id[]', v));
                getCheckedValues('type_motor').forEach(v => params.append('type_motor[]', v));
                getCheckedValues('kategori_dealer').forEach(v => params.append('kategori_dealer[]', v));
                getCheckedValues('jenis_dealer').forEach(v => params.append('jenis_dealer[]', v));
            };

            const updateIndicators = () => {
                document.getElementById('label-year').textContent = getSelectedYear();
                const yearInd = document.getElementById('indicator-year');
                if (yearInd) yearInd.classList.toggle('hidden', getSelectedYear() === defaultYear);

                ['service_id', 'type_motor', 'jenis_kpb', 'kategori_dealer', 'jenis_dealer'].forEach(name => {
                    const ind = document.getElementById(`indicator-${name}`);
                    if (ind) {
                        ind.classList.toggle('hidden', getCheckedValues(name).length === 0);
                    }
                });
            };

            let chartDiterima = null;
            let chartDitolak = null;
            let chartKomposisi = null;
            let chartAhassDetail = null;
            let latestPayload = null;
            let modalAhassRows = [];
            let modalAhassGrandTotal = 0;
            let currentModalContext = null;
            let diterimaMode = 'bar';
            let ditolakMode = 'bar';

            const monthFullNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            const fmt = (n) => Number(n || 0).toLocaleString('id-ID');
            const fmtCompact = (n) => {
                const val = Number(n || 0);
                if (val >= 1000000) return (val / 1000000).toFixed(1).replace('.', ',') + ' jt';
                if (val >= 1000) {
                    const k = val / 1000;
                    return (Number.isInteger(k) || k >= 10 ? Math.round(k) : k.toFixed(1).replace('.', ',')) + ' rb';
                }
                return fmt(val);
            };
            const escHtml = (value) => String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
            const isDark = () => document.documentElement.classList.contains('dark');

            const buildCustomTooltip = ({ series, dataPointIndex, w, year }) => {
                if (dataPointIndex < 0) return '';
                const dark = isDark();
                const monthTitle = monthFullNames[dataPointIndex] || (w.globals.labels?.[dataPointIndex] ?? '');
                const colors = w.config.colors || [];
                const names = w.globals.seriesNames || [];

                let monthTotal = 0;
                series.forEach(s => {
                    monthTotal += Number(s?.[dataPointIndex] ?? 0);
                });

                const rowsHtml = series.map((s, idx) => {
                    const val = Number(s?.[dataPointIndex] ?? 0);
                    const pctShare = monthTotal > 0 ? ((val / monthTotal) * 100).toFixed(1) : '0.0';
                    const color = colors[idx] || '#6366f1';
                    const name = escHtml(names[idx] || `Series ${idx + 1}`);
                    return `<div style="display:flex;align-items:center;justify-content:space-between;gap:14px;padding:3px 0;">
                        <span style="display:inline-flex;align-items:center;gap:7px;font-size:12px;color:${dark ? '#d4d4d4' : '#475569'};">
                            <span style="width:9px;height:9px;border-radius:999px;background:${color};flex-shrink:0;box-shadow:0 0 0 2px ${color}33;"></span>
                            ${name}
                        </span>
                        <span style="font-size:12px;font-weight:700;color:${dark ? '#ffffff' : '#0f172a'};font-variant-numeric:tabular-nums;white-space:nowrap;">
                            ${fmt(val)} <span style="font-weight:500;font-size:11px;color:${dark ? '#a3a3a3' : '#64748b'};">(${pctShare}%)</span>
                        </span>
                    </div>`;
                }).join('');

                return `<div style="min-width:230px;padding:10px 12px;border-radius:12px;background:${dark ? '#171717' : '#ffffff'};border:1px solid ${dark ? '#404040' : '#e2e8f0'};box-shadow:0 12px 28px -6px rgba(15,23,42,0.22);font-family:inherit;">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:6px;margin-bottom:6px;border-bottom:1px solid ${dark ? '#262626' : '#f1f5f9'};">
                        <span style="font-size:12px;font-weight:700;color:${dark ? '#f8fafc' : '#0f172a'};">${escHtml(monthTitle)} ${escHtml(year)}</span>
                        <span style="font-size:10px;font-weight:600;padding:2px 6px;border-radius:999px;background:${dark ? '#262626' : '#f1f5f9'};color:${dark ? '#a3a3a3' : '#64748b'};">TTPK</span>
                    </div>
                    ${rowsHtml}
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:6px;padding-top:6px;border-top:1px dashed ${dark ? '#404040' : '#e2e8f0'};font-size:12px;">
                        <span style="font-weight:600;color:${dark ? '#a3a3a3' : '#64748b'};">Total Bulan</span>
                        <span style="font-weight:800;color:${dark ? '#ffffff' : '#0f172a'};font-variant-numeric:tabular-nums;">${fmt(monthTotal)} klaim</span>
                    </div>
                    <div style="margin-top:6px;font-size:10px;color:${dark ? '#818cf8' : '#4f46e5'};font-weight:500;">
                        Klik grafik untuk lihat detail AHASS &rarr;
                    </div>
                </div>`;
            };

            const buildPeakPill = (seriesList, elId) => {
                const el = document.getElementById(elId);
                if (!el) return;
                const totals = Array(12).fill(0);
                seriesList.forEach(s => {
                    (s.data || []).forEach((v, idx) => {
                        if (idx < 12) totals[idx] += Number(v || 0);
                    });
                });
                let maxVal = 0;
                let maxIdx = -1;
                totals.forEach((v, idx) => {
                    if (v > maxVal) {
                        maxVal = v;
                        maxIdx = idx;
                    }
                });
                if (maxIdx >= 0 && maxVal > 0) {
                    el.textContent = `Puncak: ${monthFullNames[maxIdx]} (${fmt(maxVal)})`;
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            };

            const modalEl = document.getElementById('modal-ahass-detail');
            const modalSearchEl = document.getElementById('modal-ahass-search');

            function closeAhassModal() {
                modalEl.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            document.getElementById('modal-ahass-close').addEventListener('click', closeAhassModal);
            modalEl.addEventListener('click', (e) => {
                if (e.target === modalEl) closeAhassModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modalEl.classList.contains('hidden')) closeAhassModal();
            });

            function goToRekapKpb(ahassCode, ahassName = '') {
                if (!currentModalContext || !ahassCode) return;

                const params = new URLSearchParams({
                    ahass_code: ahassCode,
                    ahass_name: ahassName,
                    ttpk_year: currentModalContext.year,
                    ttpk_month: currentModalContext.month,
                });

                if (currentModalContext.status === 'diterima') {
                    params.append('status_description[]', 'Dibayar AHM');
                } else if (currentModalContext.status === 'ditolak') {
                    params.append('status_description[]', 'Tidak Dibayar');
                }

                if (currentModalContext.jenis_kpb && currentModalContext.jenis_kpb !== 'all') {
                    params.set('jenis_kpb', currentModalContext.jenis_kpb);
                }

                appendFilterParams(params);
                window.location.href = `{{ route('rekap-kpb.index') }}?${params.toString()}`;
            }

            function renderAhassModalTable(keyword = '') {
                const q = keyword.trim().toLowerCase();
                const filtered = q === ''
                    ? modalAhassRows
                    : modalAhassRows.filter(r =>
                        (r.ahass_code || '').toLowerCase().includes(q) ||
                        (r.ahass_name || '').toLowerCase().includes(q) ||
                        (r.wilayah || '').toLowerCase().includes(q)
                    );

                const tbody = document.getElementById('modal-ahass-tbody');
                if (!filtered.length) {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Tidak ada data AHASS ditemukan.</td></tr>';
                    return;
                }

                tbody.innerHTML = filtered.map((r, idx) => {
                    const pct = modalAhassGrandTotal > 0 ? ((r.total / modalAhassGrandTotal) * 100).toFixed(2) : '0.00';
                    return `<tr class="modal-ahass-row cursor-pointer hover:bg-indigo-50/70 dark:hover:bg-neutral-700/40 transition-colors"
                        data-ahass-code="${escHtml(r.ahass_code ?? '')}" data-ahass-name="${escHtml(r.ahass_name ?? '')}">
                        <td class="px-3 py-2 text-gray-400">${idx + 1}</td>
                        <td class="px-3 py-2 font-mono font-medium text-indigo-600 dark:text-indigo-400">${escHtml(r.ahass_code ?? '-')}</td>
                        <td class="px-3 py-2 font-medium">${escHtml(r.ahass_name ?? '-')}</td>
                        <td class="px-3 py-2 text-gray-500 dark:text-neutral-400">${escHtml(r.wilayah ?? '-')}</td>
                        <td class="px-3 py-2">${escHtml(r.jenis_dealer ?? '-')}</td>
                        <td class="px-3 py-2 text-right font-semibold tabular-nums">${fmt(r.total)}</td>
                        <td class="px-3 py-2 text-right text-gray-500 dark:text-neutral-400 tabular-nums">${pct}%</td>
                    </tr>`;
                }).join('');

                tbody.querySelectorAll('.modal-ahass-row').forEach(tr => {
                    tr.addEventListener('click', () => {
                        goToRekapKpb(tr.dataset.ahassCode, tr.dataset.ahassName);
                    });
                });
            }

            modalSearchEl.addEventListener('input', (e) => {
                renderAhassModalTable(e.target.value);
            });

            async function openAhassDetailModal({ year, month, status, jenis_kpb, label }) {
                currentModalContext = { year, month, status, jenis_kpb, label };
                modalEl.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                modalSearchEl.value = '';

                document.getElementById('modal-ahass-loading').classList.remove('hidden');
                document.getElementById('modal-ahass-content').classList.add('hidden');

                const isRejected = status === 'ditolak';
                const badgeEl = document.getElementById('modal-ahass-badge');
                badgeEl.className = `inline-flex items-center py-0.5 px-2.5 rounded-full text-xs font-semibold ${
                    isRejected
                        ? 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-400'
                        : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-400'
                }`;
                badgeEl.textContent = label;

                const periodText = month === 'all'
                    ? `Tahun ${year}`
                    : `${monthFullNames[month - 1]} ${year}`;
                document.getElementById('modal-ahass-period').textContent = `Periode TTPK: ${periodText}`;
                document.getElementById('modal-ahass-title').textContent = `Detail AHASS — ${label}`;
                document.getElementById('modal-ahass-subtitle').textContent = 'Memuat data dari server...';

                const params = new URLSearchParams({
                    year,
                    month,
                    status,
                    jenis_kpb,
                });
                appendFilterParams(params);

                try {
                    const response = await fetch(`{{ route('rekap-kpb.dashboard.ahass-detail') }}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!response.ok) throw new Error('Gagal memuat detail AHASS');
                    const detail = await response.json();
                    if (detail.db_offline && window.showDbOfflineBanner) {
                        window.showDbOfflineBanner();
                    }

                    modalAhassRows = detail.rows || [];
                    modalAhassGrandTotal = detail.grand_total || 0;

                    document.getElementById('modal-ahass-subtitle').textContent =
                        `Total ${fmt(detail.grand_total)} klaim dari ${fmt(detail.total_ahass)} AHASS pada ${periodText}`;

                    const topRows = modalAhassRows.slice(0, 15);
                    document.getElementById('modal-chart-note').textContent =
                        modalAhassRows.length > 15 ? `(Menampilkan Top 15 dari ${modalAhassRows.length} AHASS)` : `(${modalAhassRows.length} AHASS)`;

                    const dark = isDark();
                    const themeMode = dark ? 'dark' : 'light';
                    const labelColor = dark ? '#d4d4d4' : '#475569';
                    const gridColor = dark ? '#262626' : '#e2e8f0';
                    const trackColor = dark ? '#262626' : '#f1f5f9';
                    const chartHeight = Math.max(240, topRows.length * 36 + 60);

                    if (chartAhassDetail) chartAhassDetail.destroy();
                    chartAhassDetail = new ApexCharts(document.querySelector('#chart-ahass-detail'), {
                        chart: {
                            type: 'bar',
                            height: chartHeight,
                            toolbar: {
                                show: true,
                                tools: { download: true, selection: false, zoom: false, zoomin: false, zoomout: false, pan: false, reset: false },
                            },
                            background: 'transparent',
                            fontFamily: 'inherit',
                            events: {
                                dataPointSelection: (event, chartContext, config) => {
                                    const item = topRows[config.dataPointIndex];
                                    if (!item) return;
                                    goToRekapKpb(item.ahass_code, item.ahass_name);
                                },
                            },
                        },
                        theme: { mode: themeMode },
                        series: [{
                            name: label,
                            data: topRows.map(r => r.total),
                        }],
                        colors: [isRejected ? '#f43f5e' : '#10b981'],
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shade: 'light',
                                type: 'horizontal',
                                shadeIntensity: 0.2,
                                gradientToColors: [isRejected ? '#e11d48' : '#0d9488'],
                                opacityFrom: 0.9,
                                opacityTo: 1,
                                stops: [0, 100],
                            },
                        },
                        plotOptions: {
                            bar: {
                                horizontal: true,
                                barHeight: '62%',
                                borderRadius: 6,
                                borderRadiusApplication: 'end',
                                colors: {
                                    backgroundBarColors: [trackColor],
                                    backgroundBarRadius: 6,
                                },
                                dataLabels: { position: 'top' },
                            },
                        },
                        dataLabels: {
                            enabled: true,
                            offsetX: 8,
                            style: { fontSize: '11px', fontWeight: 600, colors: [labelColor] },
                            formatter: (val) => {
                                const share = modalAhassGrandTotal > 0 ? ((val / modalAhassGrandTotal) * 100).toFixed(1) : '0.0';
                                return `${fmt(val)} (${share}%)`;
                            },
                        },
                        xaxis: {
                            categories: topRows.map(r => `${r.ahass_name} (${r.ahass_code})`),
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                            labels: {
                                style: { colors: labelColor, fontSize: '11px' },
                                formatter: (val) => fmtCompact(val),
                            },
                        },
                        yaxis: {
                            labels: {
                                maxWidth: 260,
                                style: { colors: labelColor, fontSize: '11px', fontWeight: 500 },
                            },
                        },
                        grid: {
                            borderColor: gridColor,
                            strokeDashArray: 4,
                            xaxis: { lines: { show: true } },
                            yaxis: { lines: { show: false } },
                        },
                        tooltip: {
                            custom: ({ dataPointIndex }) => {
                                const item = topRows[dataPointIndex];
                                if (!item) return '';
                                const share = modalAhassGrandTotal > 0 ? ((item.total / modalAhassGrandTotal) * 100).toFixed(2) : '0.00';
                                return `<div style="min-width:210px;padding:10px 12px;border-radius:12px;background:${dark ? '#171717' : '#ffffff'};border:1px solid ${dark ? '#404040' : '#e2e8f0'};box-shadow:0 10px 25px -5px rgba(15,23,42,0.2);">
                                    <div style="font-size:12px;font-weight:700;color:${dark ? '#f8fafc' : '#0f172a'};">${escHtml(item.ahass_name)}</div>
                                    <div style="font-size:11px;color:${dark ? '#a3a3a3' : '#64748b'};margin-bottom:6px;">${escHtml(item.ahass_code)} &middot; ${escHtml(item.wilayah || '-')}</div>
                                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:12px;">
                                        <span style="color:${dark ? '#d4d4d4' : '#475569'};">Jumlah</span>
                                        <span style="font-weight:700;color:${isRejected ? '#fb7185' : '#10b981'};font-variant-numeric:tabular-nums;">${fmt(item.total)} (${share}%)</span>
                                    </div>
                                    <div style="margin-top:6px;font-size:10px;color:${dark ? '#818cf8' : '#4f46e5'};">Klik batang untuk buka Rekap KPB &rarr;</div>
                                </div>`;
                            },
                        },
                    });

                    document.getElementById('modal-ahass-loading').classList.add('hidden');
                    document.getElementById('modal-ahass-content').classList.remove('hidden');
                    chartAhassDetail.render();
                    renderAhassModalTable('');
                } catch (err) {
                    console.error(err);
                    document.getElementById('modal-ahass-loading').textContent = 'Gagal memuat detail AHASS.';
                }
            }

            function renderAll(data) {
                latestPayload = data;
                const s = data.summary;
                const selectedJenisKpb = getCheckedValues('jenis_kpb');
                const showJenis = (key) => selectedJenisKpb.length === 0 || selectedJenisKpb.includes(key);

                document.querySelectorAll('.chart-year-label').forEach(el => {
                    el.textContent = data.year;
                });

                // KPI Cards
                const totalFisik      = s.fisik_diterima + s.fisik_ditolak;
                const totalDigital    = s.digital_diterima + s.digital_ditolak;
                const tanpaJenisTotal = s.tanpa_jenis_diterima + s.tanpa_jenis_ditolak;
                const pctNum = (part, whole) => whole > 0 ? Math.min(100, (part / whole) * 100) : 0;
                const pct = (part, whole) => whole > 0 ? ((part / whole) * 100).toFixed(2) + '%' : '0%';

                document.getElementById('kpi-fisik-diterima').textContent = fmt(s.fisik_diterima);
                document.getElementById('kpi-fisik-diterima-sub').textContent = `${pct(s.fisik_diterima, totalFisik)} dari total Fisik (${fmt(totalFisik)})`;
                document.getElementById('bar-fisik-diterima').style.width = `${pctNum(s.fisik_diterima, totalFisik)}%`;

                document.getElementById('kpi-digital-diterima').textContent = fmt(s.digital_diterima);
                document.getElementById('kpi-digital-diterima-sub').textContent = `${pct(s.digital_diterima, totalDigital)} dari total Digital (${fmt(totalDigital)})`;
                document.getElementById('bar-digital-diterima').style.width = `${pctNum(s.digital_diterima, totalDigital)}%`;

                document.getElementById('kpi-tanpa-jenis-diterima').textContent = fmt(s.tanpa_jenis_diterima);
                document.getElementById('kpi-tanpa-jenis-diterima-sub').textContent = `${pct(s.tanpa_jenis_diterima, tanpaJenisTotal)} dari Tanpa Jenis (${fmt(tanpaJenisTotal)})`;
                document.getElementById('bar-tanpa-jenis-diterima').style.width = `${pctNum(s.tanpa_jenis_diterima, tanpaJenisTotal)}%`;

                document.getElementById('kpi-fisik-ditolak').textContent = fmt(s.fisik_ditolak);
                document.getElementById('kpi-fisik-ditolak-sub').textContent = `Reject rate Fisik: ${pct(s.fisik_ditolak, totalFisik)}`;
                document.getElementById('bar-fisik-ditolak').style.width = `${pctNum(s.fisik_ditolak, totalFisik)}%`;

                document.getElementById('kpi-digital-ditolak').textContent = fmt(s.digital_ditolak);
                document.getElementById('kpi-digital-ditolak-sub').textContent = `Reject rate Digital: ${pct(s.digital_ditolak, totalDigital)}`;
                document.getElementById('bar-digital-ditolak').style.width = `${pctNum(s.digital_ditolak, totalDigital)}%`;

                document.getElementById('kpi-tanpa-jenis-ditolak').textContent = fmt(s.tanpa_jenis_ditolak);
                document.getElementById('kpi-tanpa-jenis-ditolak-sub').textContent = `Reject rate Tanpa Jenis: ${pct(s.tanpa_jenis_ditolak, tanpaJenisTotal)}`;
                document.getElementById('bar-tanpa-jenis-ditolak').style.width = `${pctNum(s.tanpa_jenis_ditolak, tanpaJenisTotal)}%`;

                // Banner info untuk data tanpa jenis_kpb
                const banner = document.getElementById('banner-tanpa-jenis');
                if (tanpaJenisTotal > 0) {
                    banner.classList.remove('hidden');
                    banner.innerHTML = `<strong>Catatan Data:</strong> Pada tahun <strong>${data.year}</strong> terdapat <strong>${fmt(tanpaJenisTotal)}</strong> data di <code>rekap_kpbs</code> yang kolom <code>jenis_kpb</code>-nya belum terisi (Diterima AHM: <strong>${fmt(s.tanpa_jenis_diterima)}</strong>, Ditolak AHM: <strong>${fmt(s.tanpa_jenis_ditolak)}</strong>).`;
                } else {
                    banner.classList.add('hidden');
                }

                const dark = isDark();
                const themeMode = dark ? 'dark' : 'light';
                const labelColor = dark ? '#a3a3a3' : '#64748b';
                const gridColor = dark ? '#2e2e2e' : '#f1f5f9';

                // Series berdasarkan filter Jenis KPB
                const acceptedSeries = [];
                const acceptedMeta = [];
                const acceptedColors = [];
                const rejectedSeries = [];
                const rejectedMeta = [];
                const rejectedColors = [];

                if (showJenis('fisik')) {
                    acceptedSeries.push({ name: 'Fisik', data: data.series.fisik_diterima });
                    acceptedMeta.push({ jenis_kpb: 'fisik', status: 'diterima', label: 'Fisik — Diterima AHM' });
                    acceptedColors.push('#10b981');

                    rejectedSeries.push({ name: 'Fisik', data: data.series.fisik_ditolak });
                    rejectedMeta.push({ jenis_kpb: 'fisik', status: 'ditolak', label: 'Fisik — Ditolak AHM' });
                    rejectedColors.push('#f97316');
                }
                if (showJenis('digital')) {
                    acceptedSeries.push({ name: 'Digital', data: data.series.digital_diterima });
                    acceptedMeta.push({ jenis_kpb: 'digital', status: 'diterima', label: 'Digital — Diterima AHM' });
                    acceptedColors.push('#0ea5e9');

                    rejectedSeries.push({ name: 'Digital', data: data.series.digital_ditolak });
                    rejectedMeta.push({ jenis_kpb: 'digital', status: 'ditolak', label: 'Digital — Ditolak AHM' });
                    rejectedColors.push('#e11d48');
                }
                if (selectedJenisKpb.includes('tanpa_jenis') || (selectedJenisKpb.length === 0 && tanpaJenisTotal > 0)) {
                    acceptedSeries.push({ name: 'Belum Terkategori', data: data.series.tanpa_jenis_diterima });
                    acceptedMeta.push({ jenis_kpb: 'tanpa_jenis', status: 'diterima', label: 'Belum Terkategori — Diterima AHM' });
                    acceptedColors.push('#f59e0b');

                    rejectedSeries.push({ name: 'Belum Terkategori', data: data.series.tanpa_jenis_ditolak });
                    rejectedMeta.push({ jenis_kpb: 'tanpa_jenis', status: 'ditolak', label: 'Belum Terkategori — Ditolak AHM' });
                    rejectedColors.push('#a855f7');
                }

                // Update pill summary headers
                const diterimaSum = acceptedSeries.reduce((acc, ser) => acc + (ser.data || []).reduce((a, b) => a + Number(b || 0), 0), 0);
                const ditolakSum = rejectedSeries.reduce((acc, ser) => acc + (ser.data || []).reduce((a, b) => a + Number(b || 0), 0), 0);
                document.getElementById('diterima-total-pill').textContent = `Total: ${fmt(diterimaSum)} klaim`;
                document.getElementById('ditolak-total-pill').textContent = `Total: ${fmt(ditolakSum)} klaim`;
                buildPeakPill(acceptedSeries, 'diterima-peak-pill');
                buildPeakPill(rejectedSeries, 'ditolak-peak-pill');

                const buildTimeSeriesOptions = ({ mode, height, series, colors, metaList, year }) => {
                    const isArea = mode === 'area';
                    const isStacked = mode === 'stacked';

                    const handleSelect = (seriesIndex, dataPointIndex) => {
                        const meta = metaList[seriesIndex];
                        if (!meta || dataPointIndex < 0) return;
                        openAhassDetailModal({
                            year,
                            month: dataPointIndex + 1,
                            status: meta.status,
                            jenis_kpb: meta.jenis_kpb,
                            label: meta.label,
                        });
                    };

                    return {
                        chart: {
                            type: isArea ? 'area' : 'bar',
                            height,
                            stacked: isStacked,
                            toolbar: {
                                show: true,
                                tools: { download: true, selection: false, zoom: false, zoomin: false, zoomout: false, pan: false, reset: false },
                            },
                            animations: {
                                enabled: true,
                                speed: 450,
                                animateGradually: { enabled: true, delay: 40 },
                            },
                            dropShadow: isArea ? {
                                enabled: true,
                                top: 3,
                                left: 0,
                                blur: 5,
                                opacity: dark ? 0.25 : 0.12,
                            } : { enabled: false },
                            background: 'transparent',
                            fontFamily: 'inherit',
                            events: {
                                dataPointSelection: (event, chartContext, config) => {
                                    handleSelect(config.seriesIndex, config.dataPointIndex);
                                },
                                markerClick: (event, chartContext, { seriesIndex, dataPointIndex }) => {
                                    handleSelect(seriesIndex, dataPointIndex);
                                },
                            },
                        },
                        theme: { mode: themeMode },
                        series,
                        colors,
                        plotOptions: isArea ? {} : {
                            bar: {
                                horizontal: false,
                                columnWidth: isStacked ? '52%' : '62%',
                                borderRadius: isStacked ? 4 : 7,
                                borderRadiusApplication: 'end',
                                borderRadiusWhenStacked: 'last',
                            },
                        },
                        fill: isArea ? {
                            type: 'gradient',
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: dark ? 0.36 : 0.42,
                                opacityTo: 0.03,
                                stops: [0, 92, 100],
                            },
                        } : {
                            type: 'gradient',
                            gradient: {
                                shade: dark ? 'dark' : 'light',
                                type: 'vertical',
                                shadeIntensity: 0.22,
                                opacityFrom: 0.96,
                                opacityTo: 0.80,
                                stops: [0, 100],
                            },
                        },
                        stroke: isArea
                            ? { show: true, curve: 'smooth', width: 2.5 }
                            : { show: true, width: isStacked ? 1.5 : 2, colors: [dark ? '#262626' : '#ffffff'] },
                        markers: isArea ? {
                            size: 3.5,
                            strokeWidth: 2,
                            strokeColors: dark ? '#262626' : '#ffffff',
                            hover: { size: 6.5 },
                        } : { size: 0 },
                        dataLabels: { enabled: false },
                        xaxis: {
                            categories: data.labels,
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                            labels: {
                                style: { colors: labelColor, fontWeight: 600, fontSize: '12px' },
                            },
                            crosshairs: {
                                show: true,
                                stroke: { color: dark ? '#404040' : '#cbd5e1', width: 1, dashArray: 4 },
                            },
                        },
                        yaxis: {
                            labels: {
                                style: { colors: labelColor, fontSize: '11px', fontWeight: 500 },
                                formatter: (val) => fmtCompact(val),
                            },
                        },
                        grid: {
                            borderColor: gridColor,
                            strokeDashArray: 4,
                            padding: { left: 6, right: 6, top: 4 },
                            xaxis: { lines: { show: false } },
                            yaxis: { lines: { show: true } },
                        },
                        tooltip: {
                            shared: true,
                            intersect: false,
                            custom: (ctx) => buildCustomTooltip({ ...ctx, year }),
                        },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'left',
                            fontSize: '12px',
                            fontWeight: 500,
                            itemMargin: { horizontal: 12, vertical: 4 },
                            markers: { size: 7, shape: 'circle', offsetX: -2 },
                            labels: { colors: labelColor },
                        },
                    };
                };

                if (chartDiterima) chartDiterima.destroy();
                chartDiterima = new ApexCharts(
                    document.querySelector('#chart-diterima'),
                    buildTimeSeriesOptions({
                        mode: diterimaMode,
                        height: 340,
                        series: acceptedSeries,
                        colors: acceptedColors,
                        metaList: acceptedMeta,
                        year: data.year,
                    })
                );
                chartDiterima.render();

                if (chartDitolak) chartDitolak.destroy();
                chartDitolak = new ApexCharts(
                    document.querySelector('#chart-ditolak'),
                    buildTimeSeriesOptions({
                        mode: ditolakMode,
                        height: 310,
                        series: rejectedSeries,
                        colors: rejectedColors,
                        metaList: rejectedMeta,
                        year: data.year,
                    })
                );
                chartDitolak.render();

                // Donut Chart Komposisi
                const donutSeries = [];
                const donutLabels = [];
                const donutColors = [];
                const donutMeta = [];

                if (showJenis('fisik')) {
                    donutLabels.push('Fisik Diterima', 'Fisik Ditolak');
                    donutSeries.push(s.fisik_diterima, s.fisik_ditolak);
                    donutColors.push('#10b981', '#f97316');
                    donutMeta.push(
                        { jenis_kpb: 'fisik', status: 'diterima', label: 'Fisik — Diterima AHM' },
                        { jenis_kpb: 'fisik', status: 'ditolak', label: 'Fisik — Ditolak AHM' }
                    );
                }
                if (showJenis('digital')) {
                    donutLabels.push('Digital Diterima', 'Digital Ditolak');
                    donutSeries.push(s.digital_diterima, s.digital_ditolak);
                    donutColors.push('#0ea5e9', '#e11d48');
                    donutMeta.push(
                        { jenis_kpb: 'digital', status: 'diterima', label: 'Digital — Diterima AHM' },
                        { jenis_kpb: 'digital', status: 'ditolak', label: 'Digital — Ditolak AHM' }
                    );
                }
                if (selectedJenisKpb.includes('tanpa_jenis') || (selectedJenisKpb.length === 0 && tanpaJenisTotal > 0)) {
                    donutLabels.push('Belum Terkategori Diterima', 'Belum Terkategori Ditolak');
                    donutSeries.push(s.tanpa_jenis_diterima, s.tanpa_jenis_ditolak);
                    donutColors.push('#f59e0b', '#a855f7');
                    donutMeta.push(
                        { jenis_kpb: 'tanpa_jenis', status: 'diterima', label: 'Belum Terkategori — Diterima AHM' },
                        { jenis_kpb: 'tanpa_jenis', status: 'ditolak', label: 'Belum Terkategori — Ditolak AHM' }
                    );
                }

                const donutTotal = donutSeries.reduce((sum, val) => sum + Number(val || 0), 0);
                const donutEl = document.querySelector('#chart-komposisi');

                if (chartKomposisi) chartKomposisi.destroy();
                if (donutTotal === 0) {
                    donutEl.innerHTML = `<div class="py-10 text-center">
                        <p class="text-sm font-medium text-slate-500 dark:text-neutral-400">Belum ada data pada tahun ${escHtml(data.year)}</p>
                    </div>`;
                    chartKomposisi = null;
                } else {
                    donutEl.innerHTML = '';
                    chartKomposisi = new ApexCharts(donutEl, {
                        chart: {
                            type: 'donut',
                            height: 250,
                            background: 'transparent',
                            fontFamily: 'inherit',
                            animations: { enabled: true, speed: 500 },
                            events: {
                                dataPointSelection: (event, chartContext, config) => {
                                    const meta = donutMeta[config.dataPointIndex];
                                    if (!meta) return;
                                    openAhassDetailModal({
                                        year: data.year,
                                        month: 'all',
                                        status: meta.status,
                                        jenis_kpb: meta.jenis_kpb,
                                        label: meta.label,
                                    });
                                },
                            },
                        },
                        theme: { mode: themeMode },
                        series: donutSeries,
                        labels: donutLabels,
                        colors: donutColors,
                        stroke: {
                            width: 3,
                            colors: [dark ? '#262626' : '#ffffff'],
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shade: 'dark',
                                type: 'vertical',
                                shadeIntensity: 0.12,
                                opacityFrom: 1,
                                opacityTo: 0.9,
                            },
                        },
                        legend: { show: false },
                        dataLabels: {
                            enabled: true,
                            dropShadow: { enabled: false },
                            style: { fontSize: '11px', fontWeight: 700, colors: ['#ffffff'] },
                            formatter: (val) => (val >= 2 ? `${val.toFixed(1)}%` : ''),
                        },
                        tooltip: {
                            y: {
                                formatter: (val) => {
                                    const share = donutTotal > 0 ? ((val / donutTotal) * 100).toFixed(2) : '0.00';
                                    return `${fmt(val)} klaim (${share}%)`;
                                },
                            },
                        },
                        plotOptions: {
                            pie: {
                                expandOnClick: true,
                                donut: {
                                    size: '72%',
                                    labels: {
                                        show: true,
                                        name: {
                                            show: true,
                                            fontSize: '11px',
                                            fontWeight: 600,
                                            color: labelColor,
                                            offsetY: -4,
                                        },
                                        value: {
                                            show: true,
                                            fontSize: '20px',
                                            fontWeight: 800,
                                            color: dark ? '#ffffff' : '#0f172a',
                                            offsetY: 4,
                                            formatter: (val) => fmt(val),
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total Klaim',
                                            fontSize: '11px',
                                            fontWeight: 600,
                                            color: labelColor,
                                            formatter: () => fmt(donutTotal),
                                        },
                                    },
                                },
                            },
                        },
                    });
                    chartKomposisi.render();
                }

                // Interactive Custom Legend for Donut
                const legendContainer = document.getElementById('donut-custom-legend');
                if (legendContainer) {
                    legendContainer.innerHTML = donutLabels.map((lbl, idx) => {
                        const val = Number(donutSeries[idx] || 0);
                        const share = donutTotal > 0 ? ((val / donutTotal) * 100).toFixed(2) : '0.00';
                        const color = donutColors[idx];
                        return `<button type="button" data-donut-idx="${idx}"
                            class="donut-legend-item flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-2.5 py-1.5 text-left transition-colors hover:bg-slate-100/80 dark:hover:bg-neutral-700/40">
                            <span class="flex items-center gap-2 min-w-0">
                                <span class="size-2.5 shrink-0 rounded-full" style="background:${color};box-shadow:0 0 0 3px ${color}26;"></span>
                                <span class="truncate text-xs font-medium text-slate-700 dark:text-neutral-200">${escHtml(lbl)}</span>
                            </span>
                            <span class="flex shrink-0 items-center gap-2 tabular-nums">
                                <span class="text-xs font-bold text-slate-900 dark:text-white">${fmt(val)}</span>
                                <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 dark:bg-neutral-700/80 dark:text-neutral-300">${share}%</span>
                            </span>
                        </button>`;
                    }).join('');

                    legendContainer.querySelectorAll('.donut-legend-item').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const meta = donutMeta[Number(btn.dataset.donutIdx)];
                            if (!meta) return;
                            openAhassDetailModal({
                                year: data.year,
                                month: 'all',
                                status: meta.status,
                                jenis_kpb: meta.jenis_kpb,
                                label: meta.label,
                            });
                        });
                    });
                }

                // Monthly Table
                const cellBtn = (val, monthNum, status, jenis, label, extraClass = '') => {
                    if (!val) return `<span class="tabular-nums text-gray-400">0</span>`;
                    return `<button type="button"
                        class="drilldown-cell underline decoration-dotted underline-offset-2 hover:decoration-solid cursor-pointer tabular-nums ${extraClass}"
                        data-month="${monthNum}" data-status="${status}" data-jenis="${jenis}" data-label="${label}">
                        ${fmt(val)}
                    </button>`;
                };

                const tbody = document.getElementById('summary-table-body');
                tbody.innerHTML = data.rows.map(r => {
                    return `<tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/30">
                        <td class="px-4 py-2.5 font-medium">${r.month_name}</td>
                        <td class="px-4 py-2.5 text-right">${cellBtn(r.fisik_diterima, r.month_num, 'diterima', 'fisik', 'Fisik — Diterima AHM')}</td>
                        <td class="px-4 py-2.5 text-right">${cellBtn(r.fisik_ditolak, r.month_num, 'ditolak', 'fisik', 'Fisik — Ditolak AHM', 'text-rose-600 dark:text-rose-400')}</td>
                        <td class="px-4 py-2.5 text-right">${cellBtn(r.digital_diterima, r.month_num, 'diterima', 'digital', 'Digital — Diterima AHM')}</td>
                        <td class="px-4 py-2.5 text-right">${cellBtn(r.digital_ditolak, r.month_num, 'ditolak', 'digital', 'Digital — Ditolak AHM', 'text-rose-600 dark:text-rose-400')}</td>
                        <td class="px-4 py-2.5 text-right">${cellBtn(r.tanpa_jenis_diterima, r.month_num, 'diterima', 'tanpa_jenis', 'Belum Terkategori — Diterima AHM', 'text-amber-600 dark:text-amber-400')}</td>
                        <td class="px-4 py-2.5 text-right">${cellBtn(r.tanpa_jenis_ditolak, r.month_num, 'ditolak', 'tanpa_jenis', 'Belum Terkategori — Ditolak AHM', 'text-purple-600 dark:text-purple-400')}</td>
                        <td class="px-4 py-2.5 text-right font-medium text-emerald-700 dark:text-emerald-400">${cellBtn(r.total_diterima, r.month_num, 'diterima', 'all', 'Semua Jenis — Diterima AHM')}</td>
                        <td class="px-4 py-2.5 text-right font-medium text-rose-600 dark:text-rose-400">${cellBtn(r.total_ditolak, r.month_num, 'ditolak', 'all', 'Semua Jenis — Ditolak AHM')}</td>
                        <td class="px-4 py-2.5 text-right tabular-nums font-semibold">${fmt(r.total)}</td>
                    </tr>`;
                }).join('');

                tbody.querySelectorAll('.drilldown-cell').forEach(btn => {
                    btn.addEventListener('click', () => {
                        openAhassDetailModal({
                            year: data.year,
                            month: Number(btn.dataset.month),
                            status: btn.dataset.status,
                            jenis_kpb: btn.dataset.jenis,
                            label: btn.dataset.label,
                        });
                    });
                });

                document.getElementById('summary-table-foot').innerHTML = `<tr>
                    <td class="px-4 py-3">Total Tahun ${data.year}</td>
                    <td class="px-4 py-3 text-right tabular-nums">${fmt(s.fisik_diterima)}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-rose-600 dark:text-rose-400">${fmt(s.fisik_ditolak)}</td>
                    <td class="px-4 py-3 text-right tabular-nums">${fmt(s.digital_diterima)}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-rose-600 dark:text-rose-400">${fmt(s.digital_ditolak)}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-amber-600 dark:text-amber-400">${fmt(s.tanpa_jenis_diterima)}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-purple-600 dark:text-purple-400">${fmt(s.tanpa_jenis_ditolak)}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-emerald-700 dark:text-emerald-400">${fmt(s.total_diterima)}</td>
                    <td class="px-4 py-3 text-right tabular-nums text-rose-600 dark:text-rose-400">${fmt(s.total_ditolak)}</td>
                    <td class="px-4 py-3 text-right tabular-nums">${fmt(s.grand_total)}</td>
                </tr>`;
            }

            // Segmented Chart Mode Switcher
            document.querySelectorAll('.chart-mode-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.chartTarget;
                    const mode = btn.dataset.chartMode;
                    if (target === 'diterima') {
                        diterimaMode = mode;
                    } else if (target === 'ditolak') {
                        ditolakMode = mode;
                    }

                    const activeClasses = ['bg-white', 'text-slate-900', 'shadow-xs', 'dark:bg-neutral-700', 'dark:text-white'];
                    const inactiveClasses = ['text-slate-500', 'hover:text-slate-800', 'dark:text-neutral-400', 'dark:hover:text-white'];

                    document.querySelectorAll(`.chart-mode-btn[data-chart-target="${target}"]`).forEach(sibling => {
                        const isActive = sibling.dataset.chartMode === mode;
                        activeClasses.forEach(c => sibling.classList.toggle(c, isActive));
                        inactiveClasses.forEach(c => sibling.classList.toggle(c, !isActive));
                    });

                    if (latestPayload) {
                        renderAll(latestPayload);
                    }
                });
            });

            // Live Dark / Light Mode Chart Sync
            let lastDarkState = isDark();
            const themeObserver = new MutationObserver(() => {
                const nowDark = isDark();
                if (nowDark !== lastDarkState) {
                    lastDarkState = nowDark;
                    if (latestPayload) {
                        renderAll(latestPayload);
                    }
                }
            });
            themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

            async function loadChartData() {
                const loadingDiterima = document.getElementById('loading-diterima');
                const loadingDitolak = document.getElementById('loading-ditolak');
                if (loadingDiterima) loadingDiterima.classList.remove('hidden');
                if (loadingDitolak) loadingDitolak.classList.remove('hidden');

                const params = new URLSearchParams({
                    year: getSelectedYear(),
                });
                appendFilterParams(params);

                try {
                    const response = await fetch(`{{ route('rekap-kpb.dashboard.data') }}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!response.ok) throw new Error('Gagal mengambil data dashboard');
                    const data = await response.json();
                    if (data.db_offline && window.showDbOfflineBanner) {
                        window.showDbOfflineBanner();
                    }
                    renderAll(data);
                } catch (err) {
                    console.error(err);
                } finally {
                    if (loadingDiterima) loadingDiterima.classList.add('hidden');
                    if (loadingDitolak) loadingDitolak.classList.add('hidden');
                }
            }

            document.querySelectorAll('input[name="year"]').forEach(radio => {
                radio.addEventListener('change', () => {
                    updateIndicators();
                    loadChartData();
                });
            });

            ['service_id', 'type_motor', 'kategori_dealer', 'jenis_dealer'].forEach(name => {
                document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                    cb.addEventListener('change', () => {
                        updateIndicators();
                        loadChartData();
                    });
                });
            });

            document.querySelectorAll('input[name="jenis_kpb"]').forEach(cb => {
                cb.addEventListener('change', () => {
                    updateIndicators();
                    if (latestPayload) {
                        renderAll(latestPayload);
                    }
                });
            });

            document.getElementById('clear-filters').addEventListener('click', () => {
                ['service_id', 'type_motor', 'jenis_kpb', 'kategori_dealer', 'jenis_dealer'].forEach(name => {
                    document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                        cb.checked = false;
                    });
                });

                const defaultRadio = document.getElementById(`dash-year-${defaultYear}`);
                if (defaultRadio) defaultRadio.checked = true;

                updateIndicators();
                loadChartData();
            });

            updateIndicators();
            loadChartData();
        });
    </script>
@endsection
