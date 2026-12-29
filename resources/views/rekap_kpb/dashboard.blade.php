@extends('layouts.app')
@section('title', 'Ahass | Home - Dashboard Rekap KPB')
@section('main-content')
    <div
        class="relative px-2 sm:px-5 py-5
        before:absolute before:top-0 before:start-0 before:-z-1 before:w-full before:h-112.5 before:bg-slate-900 dark:before:bg-slate-950
        animate-slide-down">
        <div class="max-w-7xl mx-auto flex flex-col gap-y-5 pt-4 md:pt-12">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-indigo-300 font-semibold uppercase tracking-wider mb-1">
                        <span>Home</span>
                        <span>/</span>
                        <a href="{{ route('rekap-kpb.index') }}" class="hover:underline">Rekap KPB</a>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-semibold text-white">
                        Dashboard KPB Fisik & Digital
                    </h1>
                    <p class="text-sm text-white/70 mt-1">
                        Monitoring jumlah klaim KPB Fisik & Digital yang Diterima AHM dan Ditolak AHM per bulan berdasarkan Tanggal TTPK (<code class="text-indigo-200">ttpk_date</code>)
                    </p>
                </div>
            </div>
            <!-- End Header -->

            <!-- Filter Bar Card (style seperti Rekap KPB) -->
            <div class="bg-white border border-gray-200 shadow-xs rounded-xl py-3.5 px-5 dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex flex-wrap items-center gap-2 md:gap-2.5">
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
                            class="py-1 px-3 text-sm rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-700">
                            Clear
                        </button>
                    </div>
                </div>
            </div>
            <!-- End Filter Bar Card -->

            <!-- KPI Cards -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Fisik Diterima -->
                <div class="rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-xl p-5 shadow-sm dark:border-neutral-700/60 dark:bg-neutral-800/90">
                    <div class="flex items-center justify-between">
                        <p class="text-[0.7rem] font-bold uppercase tracking-widest text-slate-500 dark:text-neutral-400">
                            Fisik — Diterima AHM
                        </p>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-400">
                            Fisik
                        </span>
                    </div>
                    <p id="kpi-fisik-diterima" class="mt-2 text-2xl md:text-3xl font-extrabold text-slate-800 dark:text-white">-</p>
                    <p id="kpi-fisik-diterima-sub" class="mt-2 text-xs text-slate-500 dark:text-neutral-400">Memuat data...</p>
                </div>

                <!-- Digital Diterima -->
                <div class="rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-xl p-5 shadow-sm dark:border-neutral-700/60 dark:bg-neutral-800/90">
                    <div class="flex items-center justify-between">
                        <p class="text-[0.7rem] font-bold uppercase tracking-widest text-slate-500 dark:text-neutral-400">
                            Digital — Diterima AHM
                        </p>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium bg-sky-100 text-sky-800 dark:bg-sky-500/15 dark:text-sky-400">
                            Digital
                        </span>
                    </div>
                    <p id="kpi-digital-diterima" class="mt-2 text-2xl md:text-3xl font-extrabold text-slate-800 dark:text-white">-</p>
                    <p id="kpi-digital-diterima-sub" class="mt-2 text-xs text-slate-500 dark:text-neutral-400">Memuat data...</p>
                </div>

                <!-- Belum Terkategori Diterima -->
                <div class="rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-xl p-5 shadow-sm dark:border-neutral-700/60 dark:bg-neutral-800/90">
                    <div class="flex items-center justify-between">
                        <p class="text-[0.7rem] font-bold uppercase tracking-widest text-slate-500 dark:text-neutral-400">
                            Belum Terkategori — Diterima AHM
                        </p>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-400">
                            Tanpa Jenis
                        </span>
                    </div>
                    <p id="kpi-tanpa-jenis-diterima" class="mt-2 text-2xl md:text-3xl font-extrabold text-slate-800 dark:text-white">-</p>
                    <p id="kpi-tanpa-jenis-diterima-sub" class="mt-2 text-xs text-slate-500 dark:text-neutral-400">Memuat data...</p>
                </div>

                <!-- Fisik Ditolak -->
                <div class="rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-xl p-5 shadow-sm dark:border-neutral-700/60 dark:bg-neutral-800/90">
                    <div class="flex items-center justify-between">
                        <p class="text-[0.7rem] font-bold uppercase tracking-widest text-slate-500 dark:text-neutral-400">
                            Fisik — Ditolak AHM
                        </p>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium bg-orange-100 text-orange-800 dark:bg-orange-500/15 dark:text-orange-400">
                            Reject Fisik
                        </span>
                    </div>
                    <p id="kpi-fisik-ditolak" class="mt-2 text-2xl md:text-3xl font-extrabold text-rose-600 dark:text-rose-400">-</p>
                    <p id="kpi-fisik-ditolak-sub" class="mt-2 text-xs text-slate-500 dark:text-neutral-400">Memuat data...</p>
                </div>

                <!-- Digital Ditolak -->
                <div class="rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-xl p-5 shadow-sm dark:border-neutral-700/60 dark:bg-neutral-800/90">
                    <div class="flex items-center justify-between">
                        <p class="text-[0.7rem] font-bold uppercase tracking-widest text-slate-500 dark:text-neutral-400">
                            Digital — Ditolak AHM
                        </p>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-400">
                            Reject Digital
                        </span>
                    </div>
                    <p id="kpi-digital-ditolak" class="mt-2 text-2xl md:text-3xl font-extrabold text-rose-600 dark:text-rose-400">-</p>
                    <p id="kpi-digital-ditolak-sub" class="mt-2 text-xs text-slate-500 dark:text-neutral-400">Memuat data...</p>
                </div>

                <!-- Belum Terkategori Ditolak -->
                <div class="rounded-2xl border border-slate-200/60 bg-white/90 backdrop-blur-xl p-5 shadow-sm dark:border-neutral-700/60 dark:bg-neutral-800/90">
                    <div class="flex items-center justify-between">
                        <p class="text-[0.7rem] font-bold uppercase tracking-widest text-slate-500 dark:text-neutral-400">
                            Belum Terkategori — Ditolak AHM
                        </p>
                        <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium bg-purple-100 text-purple-800 dark:bg-purple-500/15 dark:text-purple-400">
                            Reject Tanpa Jenis
                        </span>
                    </div>
                    <p id="kpi-tanpa-jenis-ditolak" class="mt-2 text-2xl md:text-3xl font-extrabold text-rose-600 dark:text-rose-400">-</p>
                    <p id="kpi-tanpa-jenis-ditolak-sub" class="mt-2 text-xs text-slate-500 dark:text-neutral-400">Memuat data...</p>
                </div>
            </div>

            <!-- Info Banner jika ada data tanpa jenis_kpb -->
            <div id="banner-tanpa-jenis"
                class="hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            </div>

            <!-- Charts Grid -->
            <div class="grid gap-5 lg:grid-cols-3">
                <!-- Chart Diterima AHM per Bulan -->
                <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-neutral-700 dark:bg-neutral-800">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div>
                            <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                                Jumlah KPB Diterima AHM (Dibayar AHM) per Bulan
                            </h2>
                            <p class="text-xs text-gray-500 dark:text-neutral-400">
                                Perbandingan bulanan KPB Fisik vs Digital (<span class="chart-year-label">{{ $defaultYear }}</span>) — klik batang grafik untuk detail per AHASS
                            </p>
                        </div>
                    </div>
                    <div id="chart-diterima" class="min-h-[320px]"></div>
                </div>

                <!-- Chart Komposisi Donut -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-neutral-700 dark:bg-neutral-800">
                    <div class="mb-3">
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                            Komposisi Tahunan
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-neutral-400">
                            Proporsi Fisik & Digital tahun <span class="chart-year-label">{{ $defaultYear }}</span> — klik slice untuk detail AHASS
                        </p>
                    </div>
                    <div id="chart-komposisi" class="min-h-[320px] flex items-center justify-center"></div>
                </div>
            </div>

            <!-- Chart Ditolak AHM per Bulan -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                            Jumlah KPB Ditolak AHM (Tidak Dibayar) per Bulan
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-neutral-400">
                            Skala khusus klaim ditolak agar tren penolakan Fisik & Digital per bulan (<span class="chart-year-label">{{ $defaultYear }}</span>) terlihat jelas — klik batang grafik untuk detail per AHASS
                        </p>
                    </div>
                </div>
                <div id="chart-ditolak" class="min-h-[300px]"></div>
            </div>

            <!-- Monthly Summary Table -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-xs overflow-hidden dark:border-neutral-700 dark:bg-neutral-800">
                <div class="px-5 py-4 border-b border-gray-200 dark:border-neutral-700 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                            Rincian Bulanan Tahun <span class="chart-year-label">{{ $defaultYear }}</span>
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-neutral-400">
                            Berdasarkan bulan dari kolom <code class="text-indigo-600 dark:text-indigo-400">ttpk_date</code>
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-neutral-700/50 text-xs uppercase text-gray-500 dark:text-neutral-400">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Bulan</th>
                                <th class="px-4 py-3 text-right font-semibold text-emerald-600 dark:text-emerald-400">Fisik Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-rose-600 dark:text-rose-400">Fisik Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold text-sky-600 dark:text-sky-400">Digital Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-rose-600 dark:text-rose-400">Digital Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold text-amber-600 dark:text-amber-400">Belum Terkategori Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold text-purple-600 dark:text-purple-400">Belum Terkategori Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold">Total Diterima</th>
                                <th class="px-4 py-3 text-right font-semibold">Total Ditolak</th>
                                <th class="px-4 py-3 text-right font-semibold">Total Klaim</th>
                            </tr>
                        </thead>
                        <tbody id="summary-table-body" class="divide-y divide-gray-200 dark:divide-neutral-700 text-gray-700 dark:text-neutral-200">
                            <tr>
                                <td colspan="10" class="px-4 py-6 text-center text-gray-400">Memuat data...</td>
                            </tr>
                        </tbody>
                        <tfoot id="summary-table-foot" class="bg-gray-50 dark:bg-neutral-700/40 font-semibold text-gray-800 dark:text-white">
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
                        </div>
                        <div id="chart-ahass-detail"></div>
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
                    return `<tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/30">
                        <td class="px-3 py-2 text-gray-400">${idx + 1}</td>
                        <td class="px-3 py-2 font-mono font-medium">${r.ahass_code ?? '-'}</td>
                        <td class="px-3 py-2 font-medium">${r.ahass_name ?? '-'}</td>
                        <td class="px-3 py-2 text-gray-500 dark:text-neutral-400">${r.wilayah ?? '-'}</td>
                        <td class="px-3 py-2">${r.jenis_dealer ?? '-'}</td>
                        <td class="px-3 py-2 text-right font-semibold tabular-nums">${fmt(r.total)}</td>
                        <td class="px-3 py-2 text-right text-gray-500 dark:text-neutral-400 tabular-nums">${pct}%</td>
                    </tr>`;
                }).join('');
            }

            modalSearchEl.addEventListener('input', (e) => {
                renderAhassModalTable(e.target.value);
            });

            async function openAhassDetailModal({ year, month, status, jenis_kpb, label }) {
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
                const pct = (part, whole) => whole > 0 ? ((part / whole) * 100).toFixed(2) + '%' : '0%';

                document.getElementById('kpi-fisik-diterima').textContent = fmt(s.fisik_diterima);
                document.getElementById('kpi-fisik-diterima-sub').textContent = `${pct(s.fisik_diterima, totalFisik)} dari total Fisik (${fmt(totalFisik)})`;

                document.getElementById('kpi-digital-diterima').textContent = fmt(s.digital_diterima);
                document.getElementById('kpi-digital-diterima-sub').textContent = `${pct(s.digital_diterima, totalDigital)} dari total Digital (${fmt(totalDigital)})`;

                document.getElementById('kpi-tanpa-jenis-diterima').textContent = fmt(s.tanpa_jenis_diterima);
                document.getElementById('kpi-tanpa-jenis-diterima-sub').textContent = `${pct(s.tanpa_jenis_diterima, tanpaJenisTotal)} dari total Belum Terkategori (${fmt(tanpaJenisTotal)})`;

                document.getElementById('kpi-fisik-ditolak').textContent = fmt(s.fisik_ditolak);
                document.getElementById('kpi-fisik-ditolak-sub').textContent = `Reject rate Fisik: ${pct(s.fisik_ditolak, totalFisik)}`;

                document.getElementById('kpi-digital-ditolak').textContent = fmt(s.digital_ditolak);
                document.getElementById('kpi-digital-ditolak-sub').textContent = `Reject rate Digital: ${pct(s.digital_ditolak, totalDigital)}`;

                document.getElementById('kpi-tanpa-jenis-ditolak').textContent = fmt(s.tanpa_jenis_ditolak);
                document.getElementById('kpi-tanpa-jenis-ditolak-sub').textContent = `Reject rate Belum Terkategori: ${pct(s.tanpa_jenis_ditolak, tanpaJenisTotal)}`;

                // Banner info untuk data tanpa jenis_kpb
                const banner = document.getElementById('banner-tanpa-jenis');
                if (tanpaJenisTotal > 0) {
                    banner.classList.remove('hidden');
                    banner.innerHTML = `<strong>Catatan Data:</strong> Pada tahun <strong>${data.year}</strong> terdapat <strong>${fmt(tanpaJenisTotal)}</strong> data di <code>rekap_kpbs</code> yang kolom <code>jenis_kpb</code>-nya belum terisi (Diterima AHM: <strong>${fmt(s.tanpa_jenis_diterima)}</strong>, Ditolak AHM: <strong>${fmt(s.tanpa_jenis_ditolak)}</strong>).`;
                } else {
                    banner.classList.add('hidden');
                }

                const themeMode = isDark() ? 'dark' : 'light';
                const labelColor = isDark() ? '#a3a3a3' : '#64748b';
                const gridColor = isDark() ? '#262626' : '#e2e8f0';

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
                            borderRadius: 4,
                        },
                    },
                    dataLabels: { enabled: false },
                    stroke: { show: true, width: 2, colors: ['transparent'] },
                    xaxis: {
                        categories: data.labels,
                        labels: { style: { colors: labelColor } },
                    },
                    yaxis: {
                        labels: {
                            style: { colors: labelColor },
                            formatter: (val) => fmt(val),
                        },
                    },
                    grid: { borderColor: gridColor },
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
