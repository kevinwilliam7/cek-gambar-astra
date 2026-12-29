@extends('layouts.app')
@section('title', 'Ahass | Home - Dashboard Rekap KPB')
@section('main-content')
    <div
        class="relative px-2 sm:px-5 py-5
        before:absolute before:top-0 before:start-0 before:-z-1 before:w-full before:h-80 before:bg-gradient-to-br before:from-slate-900 before:via-slate-900 before:to-indigo-950 dark:before:from-slate-950 dark:before:to-slate-950
        animate-slide-down">
        <div class="max-w-7xl mx-auto flex flex-col gap-y-5 pt-4 md:pt-10">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-indigo-300 font-semibold uppercase tracking-wider mb-1.5">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/10 text-indigo-200">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Home
                        </span>
                        <span class="text-white/40">/</span>
                        <a href="{{ route('rekap-kpb.index') }}" class="text-white/70 hover:text-white transition-colors">Rekap KPB</a>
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

            <!-- Filter Bar Card (style seperti Rekap KPB) -->
            <div class="relative z-40 bg-white border border-slate-200/80 shadow-lg shadow-slate-900/5 rounded-2xl py-3.5 px-5 dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex flex-wrap items-center gap-2 md:gap-2.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-neutral-400 me-1">
                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                        </svg>
                        Filter
                    </span>
                    <!-- Dropdown Tahun TTPK -->
                    <div class="hs-dropdown [--auto-close:inside] inline-block">
                        <button id="dash-dd-year" type="button"
                            class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Tahun TTPK">
                            <span>Tahun TTPK: <strong id="label-year">{{ $defaultYear }}</strong></span>
                            <span id="indicator-year" class="hidden relative flex h-2 w-2 ms-1.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-600"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-56 hidden z-30 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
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
                            class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Service ID">
                            Service ID
                            <span id="indicator-service_id" class="hidden relative flex h-2 w-2 ms-1.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-56 hidden z-30 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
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
                            class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Type Motor">
                            Type Motor
                            <span id="indicator-type_motor" class="hidden relative flex h-2 w-2 ms-1.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-600"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full max-w-xs hidden z-30 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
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
                            class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Jenis KPB">
                            Jenis KPB
                            <span id="indicator-jenis_kpb" class="hidden relative flex h-2 w-2 ms-1.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-600"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-60 hidden z-30 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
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
                            class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Kategori">
                            Kategori
                            <span id="indicator-kategori_dealer" class="hidden relative flex h-2 w-2 ms-1.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-60 hidden z-30 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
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
                            class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Jenis Dealer">
                            Jenis Dealer
                            <span id="indicator-jenis_dealer" class="hidden relative flex h-2 w-2 ms-1.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-600"></span>
                            </span>
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-56 hidden z-30 bg-white rounded-xl shadow-xl border border-gray-100 dark:border-neutral-800 dark:bg-neutral-900"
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
                            class="py-1.5 px-3.5 text-xs font-semibold rounded-full border border-slate-200 text-slate-600 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-colors dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-700">
                            Clear
                        </button>
                    </div>
                </div>
            </div>
            <!-- End Filter Bar Card -->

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
                <div class="lg:col-span-2 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 dark:border-neutral-700 dark:bg-neutral-800 dark:shadow-none">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100 dark:border-neutral-700">
                        <div>
                            <h2 class="text-base font-bold text-slate-800 dark:text-white">
                                Jumlah KPB Diterima AHM (Dibayar AHM) per Bulan
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                                Perbandingan bulanan tahun <span class="chart-year-label font-medium text-slate-700 dark:text-neutral-300">{{ $defaultYear }}</span>
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1 py-1 px-2.5 rounded-full text-[11px] font-medium bg-indigo-50 text-indigo-600 border border-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">
                            Klik batang untuk detail AHASS
                        </span>
                    </div>
                    <div id="chart-diterima" class="min-h-[320px]"></div>
                </div>

                <!-- Chart Komposisi Donut -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 dark:border-neutral-700 dark:bg-neutral-800 dark:shadow-none">
                    <div class="mb-4 pb-3 border-b border-slate-100 dark:border-neutral-700 flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-slate-800 dark:text-white">
                                Komposisi Tahunan
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                                Proporsi tahun <span class="chart-year-label font-medium text-slate-700 dark:text-neutral-300">{{ $defaultYear }}</span>
                            </p>
                        </div>
                        <span class="inline-flex items-center py-1 px-2 rounded-full text-[10px] font-medium bg-indigo-50 text-indigo-600 border border-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">
                            Klik slice
                        </span>
                    </div>
                    <div id="chart-komposisi" class="min-h-[320px] flex items-center justify-center"></div>
                </div>
            </div>

            <!-- Chart Ditolak AHM per Bulan -->
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 dark:border-neutral-700 dark:bg-neutral-800 dark:shadow-none">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100 dark:border-neutral-700">
                    <div>
                        <h2 class="text-base font-bold text-slate-800 dark:text-white">
                            Jumlah KPB Ditolak AHM (Tidak Dibayar) per Bulan
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-neutral-400 mt-0.5">
                            Skala khusus klaim ditolak agar tren penolakan per bulan (<span class="chart-year-label font-medium text-slate-700 dark:text-neutral-300">{{ $defaultYear }}</span>) terlihat jelas
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1 py-1 px-2.5 rounded-full text-[11px] font-medium bg-rose-50 text-rose-600 border border-rose-100 dark:bg-rose-500/15 dark:text-rose-300 dark:border-0">
                        Klik batang untuk detail AHASS
                    </span>
                </div>
                <div id="chart-ditolak" class="min-h-[300px]"></div>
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

            const monthFullNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            const fmt = (n) => Number(n || 0).toLocaleString('id-ID');
            const isDark = () => document.documentElement.classList.contains('dark');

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
                        data-ahass-code="${r.ahass_code ?? ''}" data-ahass-name="${(r.ahass_name ?? '').replace(/"/g, '&quot;')}">
                        <td class="px-3 py-2 text-gray-400">${idx + 1}</td>
                        <td class="px-3 py-2 font-mono font-medium text-indigo-600 dark:text-indigo-400">${r.ahass_code ?? '-'}</td>
                        <td class="px-3 py-2 font-medium">${r.ahass_name ?? '-'}</td>
                        <td class="px-3 py-2 text-gray-500 dark:text-neutral-400">${r.wilayah ?? '-'}</td>
                        <td class="px-3 py-2">${r.jenis_dealer ?? '-'}</td>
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

                    modalAhassRows = detail.rows || [];
                    modalAhassGrandTotal = detail.grand_total || 0;

                    document.getElementById('modal-ahass-subtitle').textContent =
                        `Total ${fmt(detail.grand_total)} klaim dari ${fmt(detail.total_ahass)} AHASS pada ${periodText}`;

                    const topRows = modalAhassRows.slice(0, 15);
                    document.getElementById('modal-chart-note').textContent =
                        modalAhassRows.length > 15 ? `(Menampilkan Top 15 dari ${modalAhassRows.length} AHASS)` : `(${modalAhassRows.length} AHASS)`;

                    const themeMode = isDark() ? 'dark' : 'light';
                    const labelColor = isDark() ? '#d4d4d4' : '#475569';
                    const gridColor = isDark() ? '#262626' : '#e2e8f0';
                    const chartHeight = Math.max(240, topRows.length * 34 + 60);

                    if (chartAhassDetail) chartAhassDetail.destroy();
                    chartAhassDetail = new ApexCharts(document.querySelector('#chart-ahass-detail'), {
                        chart: {
                            type: 'bar',
                            height: chartHeight,
                            toolbar: { show: true },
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
                        colors: [isRejected ? '#e11d48' : '#10b981'],
                        plotOptions: {
                            bar: {
                                horizontal: true,
                                barHeight: '65%',
                                borderRadius: 4,
                                dataLabels: { position: 'top' },
                            },
                        },
                        dataLabels: {
                            enabled: true,
                            offsetX: 6,
                            style: { fontSize: '11px', colors: [labelColor] },
                            formatter: (val) => fmt(val),
                        },
                        xaxis: {
                            categories: topRows.map(r => `${r.ahass_name} (${r.ahass_code})`),
                            labels: {
                                style: { colors: labelColor },
                                formatter: (val) => fmt(val),
                            },
                        },
                        yaxis: {
                            labels: {
                                maxWidth: 260,
                                style: { colors: labelColor, fontSize: '11px' },
                            },
                        },
                        grid: { borderColor: gridColor },
                        tooltip: {
                            y: { formatter: (val) => `${fmt(val)} klaim` },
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

                const themeMode = isDark() ? 'dark' : 'light';
                const labelColor = isDark() ? '#a3a3a3' : '#475569';
                const gridColor = isDark() ? '#262626' : '#f1f5f9';

                // Series berdasarkan filter Jenis KPB
                const acceptedSeries = [];
                const acceptedMeta = [];
                const acceptedColors = [];
                const rejectedSeries = [];
                const rejectedMeta = [];
                const rejectedColors = [];

                if (showJenis('fisik')) {
                    acceptedSeries.push({ name: 'Fisik (Diterima AHM)', data: data.series.fisik_diterima });
                    acceptedMeta.push({ jenis_kpb: 'fisik', status: 'diterima', label: 'Fisik — Diterima AHM' });
                    acceptedColors.push('#10b981');

                    rejectedSeries.push({ name: 'Fisik (Ditolak AHM)', data: data.series.fisik_ditolak });
                    rejectedMeta.push({ jenis_kpb: 'fisik', status: 'ditolak', label: 'Fisik — Ditolak AHM' });
                    rejectedColors.push('#f97316');
                }
                if (showJenis('digital')) {
                    acceptedSeries.push({ name: 'Digital (Diterima AHM)', data: data.series.digital_diterima });
                    acceptedMeta.push({ jenis_kpb: 'digital', status: 'diterima', label: 'Digital — Diterima AHM' });
                    acceptedColors.push('#0284c7');

                    rejectedSeries.push({ name: 'Digital (Ditolak AHM)', data: data.series.digital_ditolak });
                    rejectedMeta.push({ jenis_kpb: 'digital', status: 'ditolak', label: 'Digital — Ditolak AHM' });
                    rejectedColors.push('#e11d48');
                }
                if (selectedJenisKpb.includes('tanpa_jenis') || (selectedJenisKpb.length === 0 && tanpaJenisTotal > 0)) {
                    acceptedSeries.push({ name: 'Belum Terkategori (Diterima AHM)', data: data.series.tanpa_jenis_diterima });
                    acceptedMeta.push({ jenis_kpb: 'tanpa_jenis', status: 'diterima', label: 'Belum Terkategori — Diterima AHM' });
                    acceptedColors.push('#f59e0b');

                    rejectedSeries.push({ name: 'Belum Terkategori (Ditolak AHM)', data: data.series.tanpa_jenis_ditolak });
                    rejectedMeta.push({ jenis_kpb: 'tanpa_jenis', status: 'ditolak', label: 'Belum Terkategori — Ditolak AHM' });
                    rejectedColors.push('#a855f7');
                }

                const baseBarOptions = {
                    chart: {
                        type: 'bar',
                        height: 320,
                        toolbar: { show: true },
                        background: 'transparent',
                        fontFamily: 'inherit',
                    },
                    theme: { mode: themeMode },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '58%',
                            borderRadius: 6,
                            borderRadiusApplication: 'end',
                        },
                    },
                    dataLabels: { enabled: false },
                    stroke: { show: true, width: 2, colors: ['transparent'] },
                    xaxis: {
                        categories: data.labels,
                        axisBorder: { color: gridColor },
                        axisTicks: { color: gridColor },
                        labels: { style: { colors: labelColor, fontWeight: 500 } },
                    },
                    yaxis: {
                        labels: {
                            style: { colors: labelColor },
                            formatter: (val) => fmt(val),
                        },
                    },
                    grid: {
                        borderColor: gridColor,
                        strokeDashArray: 4,
                    },
                    tooltip: {
                        y: { formatter: (val) => `${fmt(val)} klaim` },
                    },
                    legend: {
                        position: 'top',
                        labels: { colors: labelColor },
                    },
                };

                if (chartDiterima) chartDiterima.destroy();
                chartDiterima = new ApexCharts(document.querySelector('#chart-diterima'), {
                    ...baseBarOptions,
                    chart: {
                        ...baseBarOptions.chart,
                        events: {
                            dataPointSelection: (event, chartContext, config) => {
                                const meta = acceptedMeta[config.seriesIndex];
                                if (!meta || config.dataPointIndex < 0) return;
                                openAhassDetailModal({
                                    year: data.year,
                                    month: config.dataPointIndex + 1,
                                    status: meta.status,
                                    jenis_kpb: meta.jenis_kpb,
                                    label: meta.label,
                                });
                            },
                        },
                    },
                    series: acceptedSeries,
                    colors: acceptedColors,
                });
                chartDiterima.render();

                if (chartDitolak) chartDitolak.destroy();
                chartDitolak = new ApexCharts(document.querySelector('#chart-ditolak'), {
                    ...baseBarOptions,
                    chart: {
                        ...baseBarOptions.chart,
                        height: 300,
                        events: {
                            dataPointSelection: (event, chartContext, config) => {
                                const meta = rejectedMeta[config.seriesIndex];
                                if (!meta || config.dataPointIndex < 0) return;
                                openAhassDetailModal({
                                    year: data.year,
                                    month: config.dataPointIndex + 1,
                                    status: meta.status,
                                    jenis_kpb: meta.jenis_kpb,
                                    label: meta.label,
                                });
                            },
                        },
                    },
                    series: rejectedSeries,
                    colors: rejectedColors,
                });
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
                    donutColors.push('#0284c7', '#e11d48');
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

                if (chartKomposisi) chartKomposisi.destroy();
                chartKomposisi = new ApexCharts(document.querySelector('#chart-komposisi'), {
                    chart: {
                        type: 'donut',
                        height: 320,
                        background: 'transparent',
                        fontFamily: 'inherit',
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
                    legend: {
                        position: 'bottom',
                        labels: { colors: labelColor },
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: (val) => `${val.toFixed(1)}%`,
                    },
                    tooltip: {
                        y: { formatter: (val) => `${fmt(val)} klaim` },
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '65%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: 'Total Klaim',
                                        formatter: () => fmt(donutTotal),
                                    },
                                },
                            },
                        },
                    },
                });
                chartKomposisi.render();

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

            async function loadChartData() {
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
                    renderAll(data);
                } catch (err) {
                    console.error(err);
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
