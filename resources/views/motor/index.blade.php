@extends('layouts.app')
@section('title', 'Motor Honda | Astra')
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
@endsection
@section('main-content')
    @php
        $stats = $data['stats'] ?? [
            'total_motor' => 0,
            'total_type' => 0,
            'total_with_photos' => 0,
            'total_photos' => 0,
            'total_with_kpb' => 0,
        ];
        $totalMotor = (int) ($stats['total_motor'] ?? 0);
        $photoPct = $totalMotor > 0 ? round(($stats['total_with_photos'] / $totalMotor) * 100) : 0;
        $kpbPct = $totalMotor > 0 ? round(($stats['total_with_kpb'] / $totalMotor) * 100) : 0;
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
                            Speedo Motor Honda
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Speedo &amp; Kriteria Motor Honda
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        Referensi foto speedometer, kode nomor mesin, serta batasan KM, hari, material, dan jasa KPB.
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
                    <button type="button" id="add-data-hero" aria-haspopup="dialog" aria-expanded="false"
                        aria-controls="hs-large-modal" data-hs-overlay="#hs-large-modal"
                        class="inline-flex cursor-pointer items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-950/30 transition-all focus:outline-hidden focus:ring-2 focus:ring-indigo-400">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Motor
                    </button>
                </div>
            </div>
            <!-- End Header -->

            <!-- Summary KPI Cards -->
            <div class="grid gap-4 sm:grid-cols-3">
                <!-- Total Kode Nosin -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-indigo-500/10 blur-2xl transition-all duration-300 group-hover:bg-indigo-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Total Kode Nosin
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($totalMotor, 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-md shadow-indigo-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="truncate">{{ number_format($stats['total_type'], 0, ',', '.') }} tipe motor terdaftar</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/70 dark:bg-indigo-500/15 dark:text-indigo-400 dark:border-0">
                            Master Motor
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-blue-600 transition-all duration-500"
                            style="width: {{ $totalMotor > 0 ? '100%' : '0%' }}"></div>
                    </div>
                </div>

                <!-- Foto Speedometer -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-sky-500/10 blur-2xl transition-all duration-300 group-hover:bg-sky-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Foto Speedometer
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($stats['total_photos'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-cyan-600 text-white shadow-md shadow-sky-500/25">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="truncate">{{ number_format($stats['total_with_photos'], 0, ',', '.') }} dari {{ number_format($totalMotor, 0, ',', '.') }} motor memiliki foto</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-400 dark:border-0">
                            Galeri Speedo
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-cyan-600 transition-all duration-500"
                            style="width: {{ $photoPct }}%"></div>
                    </div>
                </div>

                <!-- Kriteria KPB Lengkap -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-emerald-500/10 blur-2xl transition-all duration-300 group-hover:bg-emerald-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Kriteria KPB Lengkap
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($stats['total_with_kpb'], 0, ',', '.') }}
                            </p>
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
                        <span class="truncate">{{ $kpbPct }}% motor memiliki kriteria KPB</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                            Kriteria KPB
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-500"
                            style="width: {{ $kpbPct }}%"></div>
                    </div>
                </div>
            </div>
            <!-- End Summary KPI Cards -->

            <!-- Table Card -->
            <div
                class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60 dark:bg-neutral-800/90 dark:border-neutral-700/60 dark:shadow-none">
                <!-- Topbar Header -->
                <div class="border-b border-slate-200/80 dark:border-neutral-700/60">
                    <div class="py-3.5 px-5 flex flex-wrap justify-between items-center gap-y-2 gap-x-5">
                        <!-- Input Search -->
                        <div id="topbar-table1" class="flex flex-1 flex-wrap items-center justify-start gap-x-3 gap-y-2">
                        </div>
                        <!-- End Input Search -->

                        <div class="flex justify-end items-center gap-x-2">
                            <button type="button" id="add-data" aria-haspopup="dialog" aria-expanded="false"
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
                <!-- End Topbar Header -->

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

                            <!-- Dropdown Type Motor -->
                            <div class="hs-dropdown [--auto-close:inside] inline-block">
                                <button id="hs-pro-shscld" type="button"
                                    class="hs-dropdown-toggle py-1.5 px-3 flex items-center gap-x-1.5 border border-slate-200 bg-white text-xs font-medium text-start text-slate-700 rounded-full hover:bg-slate-50 hover:border-slate-300 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors"
                                    aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Type Motor">
                                    Type Motor
                                    <span id="indicator-type_motor" class="hidden relative flex h-2 w-2 ms-1">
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
                                <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-30 max-w-xs bg-white border border-slate-100 rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900 dark:border-neutral-800"
                                    role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shscld">
                                    <div class="p-4 max-h-72 overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                        @if ($data['motor']->count() > 0)
                                            <div class="mx-px grid grid-cols-3 gap-2">
                                                @foreach ($data['motor'] as $type_motor)
                                                    @php
                                                        $motorSlug = \Illuminate\Support\Str::slug($type_motor['type_motor']);
                                                    @endphp
                                                    <label for="hs-pro-shflocss-{{ $motorSlug }}"
                                                        class="p-2 group relative flex justify-center items-center text-center text-xs bg-white text-slate-700 border border-slate-200 cursor-pointer rounded-lg hover:bg-slate-50 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800
                                                        has-checked:text-indigo-600 dark:has-checked:text-indigo-400
                                                        has-checked:border-indigo-600 dark:has-checked:border-indigo-500
                                                        has-checked:bg-indigo-50/70 dark:has-checked:bg-indigo-500/15
                                                        has-checked:ring-1 has-checked:ring-indigo-600 dark:has-checked:ring-indigo-500 transition-colors">
                                                        <input type="checkbox" class="hidden"
                                                            id="hs-pro-shflocss-{{ $motorSlug }}" name="type_motor"
                                                            value="{{ $type_motor['type_motor'] }}">
                                                        <span class="block truncate">{{ $type_motor['type_motor'] }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="py-3 text-center text-xs text-slate-400 dark:text-neutral-500">
                                                Belum ada data tipe motor
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <!-- End Dropdown Menu -->
                            </div>
                            <!-- End Dropdown Type Motor -->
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
                                        ['', 'w-10'],
                                        ['Kode Nosin', 'min-w-44'],
                                        ['KM', 'min-w-40'],
                                        ['Hari', 'min-w-40'],
                                        ['Material', 'min-w-40'],
                                        ['Jasa', 'min-w-40'],
                                        ['Action', 'min-w-36'],
                                    ];
                                @endphp
                                <tr>
                                    @foreach ($table1_headers as $table1_header)
                                        <th scope="col"
                                            class="{{ $table1_header[1] }} {{ $table1_header[0] === 'Action' ? 'text-right' : 'text-left' }}">
                                            @if ($table1_header[0] === '')
                                                <span class="sr-only">Expand</span>
                                            @else
                                                <div class="hs-dropdown relative inline-flex w-full cursor-pointer">
                                                    <button type="button"
                                                        class="px-5 py-3 w-full flex items-center gap-x-1.5 text-[11px] font-semibold uppercase tracking-wider text-nowrap whitespace-nowrap text-slate-500 focus:outline-hidden focus:bg-slate-100 dark:text-neutral-400 dark:focus:bg-neutral-700/50 {{ $table1_header[0] === 'Action' ? 'justify-end text-right' : 'text-left' }}"
                                                        aria-haspopup="menu" aria-expanded="false" aria-label="Sort {{ $table1_header[0] }}">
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
                                                </div>
                                            @endif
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
    @include('motor.partial.modal_cu')
    @include('motor.partial.modal')
    @include('template.empty_table_template.index')
    @include('template.loading_table_template.index')
    @include('template.processing_table_template.index')
    @include('components.row_checkbox_table_component.index')
@endsection
@section('js')
    <script>
        const motorRowMap = new Map();

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatNumber(value) {
            if (value === null || value === undefined || value === '') return '-';
            const num = Number(value);
            return Number.isNaN(num) ? escapeHtml(value) : num.toLocaleString('id-ID');
        }

        function formatCurrency(value) {
            if (value === null || value === undefined || value === '') return '-';
            const num = Number(value);
            return Number.isNaN(num) ? escapeHtml(value) : 'Rp ' + num.toLocaleString('id-ID');
        }

        function resetMotorModal() {
            document.getElementById("hs-large-modal-label").innerText = "Add Motor Honda";
            document.getElementById('id').value = '';
            document.getElementById('kode_nosin').value = '';
            document.getElementById('type_motor').value = '';
            const descEl = document.getElementById('description');
            descEl.value = '';
            descEl.dispatchEvent(new Event('input'));
            for (let i = 1; i <= 4; i++) {
                document.getElementById('hari_maksimum_' + i).value = '';
                document.getElementById('km_maksimum_' + i).value = '';
                document.getElementById('material_' + i).value = '';
                document.getElementById('jasa_' + i).value = '';
            }
            document.getElementById('image_input_container').innerHTML = '';
        }

        function appendPhotoRow(filename = '', deskripsi = '') {
            const container = document.getElementById('image_input_container');
            const safeUrl = escapeHtml(filename);
            const safeDesc = escapeHtml(deskripsi);

            const wrapper = document.createElement('div');
            wrapper.className = 'photo-input-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 rounded-xl border border-slate-200/80 bg-slate-50/70 dark:border-neutral-700/70 dark:bg-neutral-800/60';
            wrapper.innerHTML = `
                <div class="sm:col-span-6">
                    <label class="block mb-1.5 text-xs font-medium text-slate-700 dark:text-neutral-300">
                        Link Foto
                    </label>
                    <input value="${safeUrl}" type="text" name="link_foto"
                        placeholder="https://example.com/foto-speedometer.jpg"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                </div>
                <div class="sm:col-span-5">
                    <label class="block mb-1.5 text-xs font-medium text-slate-700 dark:text-neutral-300">
                        Deskripsi
                    </label>
                    <input value="${safeDesc}" type="text" name="deskripsi_speedometer"
                        placeholder="Mis: Putih Doff Dengan Striping Merah"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                </div>
                <div class="sm:col-span-1 flex sm:items-end justify-end">
                    <button type="button" class="remove-photo-row inline-flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 dark:border-neutral-700 dark:bg-neutral-900 dark:hover:bg-rose-500/15 dark:hover:text-rose-400 dark:hover:border-rose-500/30 transition-colors"
                        title="Hapus baris foto" aria-label="Hapus baris foto">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </button>
                </div>
            `;
            wrapper.querySelector('.remove-photo-row').addEventListener('click', () => wrapper.remove());
            container.appendChild(wrapper);
        }

        // Tombol Tambah (Hero & Table Topbar)
        ['add-data', 'add-data-hero'].forEach(btnId => {
            const btn = document.getElementById(btnId);
            if (btn) btn.addEventListener('click', resetMotorModal);
        });

        // Tombol Edit
        document.addEventListener("click", function(e) {
            const btn = e.target.closest(".edit-data");
            if (!btn) return;

            const rowData = motorRowMap.get(String(btn.dataset.id));
            if (!rowData) return;

            resetMotorModal();
            document.getElementById("hs-large-modal-label").innerText = "Edit Motor Honda";
            document.getElementById('id').value = rowData?.id ?? '';
            document.getElementById('kode_nosin').value = rowData?.kode_nosin ?? '';
            document.getElementById('type_motor').value = rowData?.type_motor ?? '';
            const descEl = document.getElementById('description');
            descEl.value = rowData?.deskripsi ?? '';
            descEl.dispatchEvent(new Event('input'));

            const kriteriaList = Array.isArray(rowData?.kpb_kriteria) ? rowData.kpb_kriteria : [];
            kriteriaList.forEach((kpb_kriteria, idx) => {
                const match = String(kpb_kriteria?.kpb_type ?? '').match(/(\d+)/);
                const slot = match ? parseInt(match[1], 10) : (idx + 1);
                if (slot >= 1 && slot <= 4) {
                    document.getElementById('hari_maksimum_' + slot).value = kpb_kriteria?.hari_maksimum ?? '';
                    document.getElementById('km_maksimum_' + slot).value = kpb_kriteria?.km_maksimum ?? '';
                    document.getElementById('material_' + slot).value = kpb_kriteria?.material ?? '';
                    document.getElementById('jasa_' + slot).value = kpb_kriteria?.jasa ?? '';
                }
            });

            const images = Array.isArray(rowData?.images) ? rowData.images : [];
            images.forEach(image => appendPhotoRow(image?.filename ?? '', image?.deskripsi ?? ''));

            HSOverlay.open('#hs-large-modal');
        });

        // Tombol Submit Form
        document.getElementById('submit').addEventListener('click', function() {
            const submitBtn = this;
            const originalHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="size-3.5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                </svg>
                Menyimpan...
            `;

            const formData = new FormData();
            const url = document.getElementById('id').value ? '{{ route('motor.update') }}' : '{{ route('motor.store') }}';
            formData.append('id', document.getElementById('id').value);
            formData.append('kode_nosin', document.getElementById('kode_nosin').value);
            formData.append('type_motor', document.getElementById('type_motor').value);
            formData.append('description', document.getElementById('description').value);
            document.querySelectorAll('input[name="hari_maksimum[]"]').forEach(el => formData.append('hari_maksimum[]', el.value));
            document.querySelectorAll('input[name="km_maksimum[]"]').forEach(el => formData.append('km_maksimum[]', el.value));
            document.querySelectorAll('input[name="material[]"]').forEach(el => formData.append('material[]', el.value));
            document.querySelectorAll('input[name="jasa[]"]').forEach(el => formData.append('jasa[]', el.value));
            document.querySelectorAll('input[name="link_foto"]').forEach(el => formData.append('link_foto[]', el.value));
            document.querySelectorAll('input[name="deskripsi_speedometer"]').forEach(el => formData.append('deskripsi_speedometer[]', el.value));

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    const isSuccess = data?.status === true;
                    document.getElementById('hs-task-created-alert-label').innerText = isSuccess ? 'Berhasil' : 'Gagal';
                    document.getElementById('hs-task-created-alert-content').innerText = data?.message ?? '';
                    document.getElementById('hs-task-created-alert-icon').innerHTML = `
                        <span class="mb-4 inline-flex justify-center items-center size-12 rounded-full border-4 ${isSuccess ? 'border-emerald-50 bg-emerald-100 text-emerald-500 dark:bg-emerald-500/15 dark:border-emerald-500/20 dark:text-emerald-400' : 'border-rose-50 bg-rose-100 text-rose-500 dark:bg-rose-500/15 dark:border-rose-500/20 dark:text-rose-400'}">
                            ${isSuccess
                                ? '<svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>'
                                : '<svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg>'
                            }
                        </span>
                    `;
                    HSOverlay.open('#hs-task-created-alert');
                    HSOverlay.close('#hs-large-modal');
                    $('#table1').DataTable().draw();
                    if (isSuccess && typeof confetti === 'function') confetti();
                })
                .catch(() => {
                    document.getElementById('hs-task-created-alert-label').innerText = 'Error';
                    document.getElementById('hs-task-created-alert-content').innerText = 'Terjadi kesalahan saat menyimpan data.';
                    document.getElementById('hs-task-created-alert-icon').innerHTML = `
                        <span class="mb-4 inline-flex justify-center items-center size-12 rounded-full border-4 border-rose-50 bg-rose-100 text-rose-500 dark:bg-rose-500/15 dark:border-rose-500/20 dark:text-rose-400">
                            <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                            </svg>
                        </span>
                    `;
                    HSOverlay.open('#hs-task-created-alert');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                });
        });

        // Tombol Tambah Foto Speedometer
        document.getElementById("add_foto_speedometer").addEventListener("click", function() {
            appendPhotoRow('', '');
        });

        document.addEventListener('DOMContentLoaded', function() {
            if (typeof GLightbox === 'function') {
                window.lightbox = GLightbox({
                    selector: '.glightbox',
                    loop: true,
                    touchNavigation: true,
                    zoomable: true,
                });
            }
        });

        window.addEventListener('load', () => {
            $(document).ready(() => {
                let table1 = $('#table1').DataTable({
                    processing: true,
                    serverSide: true,
                    colReorder: true,
                    pagingType: 'simple_numbers',
                    ajax: {
                        url: '{{ route('datatable.motor') }}',
                        data: function(d) {
                            d.type_motor = Array.from(document.querySelectorAll(
                                'input[name="type_motor"]:checked')).map(cb => cb.value);
                        }
                    },
                    columns: [
                        {
                            className: 'dt-control',
                            orderable: false,
                            data: null,
                            defaultContent: ''
                        },
                        {
                            data: 'kode_nosin',
                            name: 'kode_nosin',
                            render: function(data, type, row) {
                                motorRowMap.set(String(row.id), row);
                                const safeKode = escapeHtml(data ?? '-');
                                const safeType = escapeHtml(row.type_motor ?? '-');
                                const imgCount = Array.isArray(row.images) ? row.images.length : 0;
                                const photoBadge = imgCount > 0
                                    ? `<span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2 py-0.5 text-[10px] font-semibold text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-300 dark:border-0">
                                            <svg class="size-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                            ${imgCount} foto
                                       </span>`
                                    : `<span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-500 dark:bg-neutral-700/70 dark:text-neutral-400">Belum ada foto</span>`;

                                return `<div class="flex flex-col items-start gap-1">
                                    <span class="font-mono text-sm font-bold text-slate-900 dark:text-white">${safeKode}</span>
                                    <span class="text-xs text-slate-500 dark:text-neutral-400">${safeType}</span>
                                    ${photoBadge}
                                </div>`;
                            }
                        },
                        {
                            data: 'type_motor',
                            name: 'type_motor',
                            render: function(data, type, row) {
                                if (!row.kpb_kriteria?.length) {
                                    return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                }
                                const items = row.kpb_kriteria.filter(k => k.kpb_type);
                                if (!items.length) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                return `<div class="flex flex-wrap gap-1">${items.map(k => `
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-sky-50 px-2 py-1 text-[11px] font-medium text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-300 dark:border-0">
                                        <span class="font-semibold">${escapeHtml(k.kpb_type)}:</span> ${formatNumber(k.km_maksimum)} KM
                                    </span>
                                `).join('')}</div>`;
                            },
                        },
                        {
                            data: 'deskripsi',
                            name: 'deskripsi',
                            render: function(data, type, row) {
                                if (!row.kpb_kriteria?.length) {
                                    return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                }
                                const items = row.kpb_kriteria.filter(k => k.kpb_type);
                                if (!items.length) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                return `<div class="flex flex-wrap gap-1">${items.map(k => `
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 border border-amber-200/70 dark:bg-amber-500/15 dark:text-amber-300 dark:border-0">
                                        <span class="font-semibold">${escapeHtml(k.kpb_type)}:</span> ${formatNumber(k.hari_maksimum)} Hari
                                    </span>
                                `).join('')}</div>`;
                            },
                        },
                        {
                            data: 'kode_nosin',
                            name: 'kode_nosin',
                            render: function(data, type, row) {
                                if (!row.kpb_kriteria?.length) {
                                    return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                }
                                const items = row.kpb_kriteria.filter(k => k.kpb_type);
                                if (!items.length) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                return `<div class="flex flex-wrap gap-1">${items.map(k => `
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-0">
                                        <span class="font-semibold">${escapeHtml(k.kpb_type)}:</span> ${formatCurrency(k.material)}
                                    </span>
                                `).join('')}</div>`;
                            },
                        },
                        {
                            data: 'kode_nosin',
                            name: 'kode_nosin',
                            render: function(data, type, row) {
                                if (!row.kpb_kriteria?.length) {
                                    return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                }
                                const items = row.kpb_kriteria.filter(k => k.kpb_type);
                                if (!items.length) return '<span class="text-xs text-slate-400 dark:text-neutral-500">-</span>';
                                return `<div class="flex flex-wrap gap-1">${items.map(k => `
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-indigo-50 px-2 py-1 text-[11px] font-medium text-indigo-700 border border-indigo-200/70 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-0">
                                        <span class="font-semibold">${escapeHtml(k.kpb_type)}:</span> ${formatCurrency(k.jasa)}
                                    </span>
                                `).join('')}</div>`;
                            },
                        },
                        {
                            data: 'kode_nosin',
                            name: 'kode_nosin',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                motorRowMap.set(String(row.id), row);
                                return `
                                    <div class="flex justify-end items-center gap-x-2">
                                        <button type="button"
                                            class="toggle-photo py-1.5 px-2.5 inline-flex cursor-pointer items-center gap-1 text-xs font-medium rounded-lg border border-sky-200 bg-sky-50 text-sky-700 hover:bg-sky-100 dark:border-sky-500/30 dark:bg-sky-500/15 dark:text-sky-300 dark:hover:bg-sky-500/25 transition-colors">
                                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                            </svg>
                                            Foto
                                        </button>
                                        <button type="button" aria-haspopup="dialog" aria-expanded="false"
                                            aria-controls="hs-large-modal"
                                            class="edit-data py-1.5 px-2.5 inline-flex cursor-pointer items-center gap-1 text-xs font-medium rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:text-indigo-600 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:hover:text-indigo-400 transition-colors"
                                            data-id="${escapeHtml(row.id)}">
                                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                            Edit
                                        </button>
                                    </div>
                                `;
                            }
                        },
                    ],
                    createdRow: function(row) {
                        $(row).addClass(
                            'hover:bg-slate-50/80 dark:hover:bg-neutral-700/30 text-sm text-slate-800 dark:text-white transition-colors'
                        );
                        $('td', row).addClass('py-3.5 px-5 align-top');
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

                function format(d) {
                    const images = Array.isArray(d.images) ? d.images : [];
                    const safeType = escapeHtml(d.type_motor ?? '-');
                    const safeKode = escapeHtml(d.kode_nosin ?? '-');
                    const safeDesc = d.deskripsi ? escapeHtml(d.deskripsi) : '';

                    const header = `
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-200/80 dark:border-neutral-700/60">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">${safeType}</h4>
                                <code class="rounded-md bg-slate-200/80 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700 dark:bg-neutral-700 dark:text-neutral-200">${safeKode}</code>
                                ${safeDesc ? `<span class="text-xs text-slate-500 dark:text-neutral-400">&middot; ${safeDesc}</span>` : ''}
                            </div>
                            <span class="inline-flex items-center rounded-full bg-sky-50 px-2.5 py-0.5 text-[11px] font-semibold text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-300 dark:border-0">
                                ${images.length} Foto Speedometer
                            </span>
                        </div>
                    `;

                    if (images.length === 0) {
                        return `
                            <div class="m-2 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-5 space-y-3 dark:border-neutral-700/60 dark:bg-neutral-900/50">
                                ${header}
                                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300/80 bg-white/80 py-8 text-center dark:border-neutral-700 dark:bg-neutral-800/60">
                                    <svg class="size-8 text-slate-300 dark:text-neutral-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                    </svg>
                                    <p class="text-sm font-medium text-slate-600 dark:text-neutral-300">Belum ada foto speedometer</p>
                                    <p class="mt-0.5 text-xs text-slate-400 dark:text-neutral-500">Klik tombol Edit untuk menambahkan link foto speedometer.</p>
                                </div>
                            </div>
                        `;
                    }

                    const slides = images.map(img => {
                        const safeSrc = escapeHtml(img.filename ?? '');
                        const safeCaption = escapeHtml(img.deskripsi ?? '');
                        const titleText = safeCaption ? `${safeType} - ${safeCaption}` : safeType;
                        return `
                            <div class="hs-carousel-slide px-1.5 h-full">
                                <div class="group relative flex flex-col h-full overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-neutral-700/70 dark:bg-neutral-800">
                                    <a href="${safeSrc}" class="glightbox relative flex flex-1 items-center justify-center overflow-hidden bg-slate-100 p-2 dark:bg-neutral-900" data-gallery="motor-${escapeHtml(d.id)}" data-title="${titleText}">
                                        <img src="${safeSrc}" class="max-h-full w-full object-contain rounded-lg transition-transform duration-300 group-hover:scale-[1.03]" alt="${safeType}" />
                                        <span class="pointer-events-none absolute top-2 right-2 inline-flex size-7 items-center justify-center rounded-full bg-slate-900/60 text-white opacity-0 transition-opacity group-hover:opacity-100">
                                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607ZM10.5 7.5v6m3-3h-6" />
                                            </svg>
                                        </span>
                                    </a>
                                    ${safeCaption ? `<div class="px-3 py-2 text-xs font-medium text-slate-700 border-t border-slate-100 truncate dark:text-neutral-200 dark:border-neutral-700/60" title="${safeCaption}">${safeCaption}</div>` : ''}
                                </div>
                            </div>
                        `;
                    }).join('');

                    return `
                        <div class="m-2 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-5 space-y-4 dark:border-neutral-700/60 dark:bg-neutral-900/50">
                            ${header}
                            <div data-hs-carousel='{
                                "loadingClasses": "opacity-0",
                                "slidesQty": { "xs": 1, "lg": 3 },
                                "isDraggable": true
                            }' class="relative">
                                <div class="hs-carousel overflow-hidden rounded-xl">
                                    <div class="relative h-72 -mx-1.5">
                                        <div class="hs-carousel-body absolute inset-0 flex h-full opacity-0 transition-transform duration-500">
                                            ${slides}
                                        </div>
                                    </div>
                                </div>

                                <button type="button"
                                    class="hs-carousel-prev absolute top-1/2 -translate-y-1/2 start-2 z-10 inline-flex size-9 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-white/90 text-slate-700 shadow-md hover:bg-white dark:border-neutral-700 dark:bg-neutral-800/90 dark:text-white dark:hover:bg-neutral-700 transition-colors"
                                    aria-label="Sebelumnya">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </button>

                                <button type="button"
                                    class="hs-carousel-next absolute top-1/2 -translate-y-1/2 end-2 z-10 inline-flex size-9 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-white/90 text-slate-700 shadow-md hover:bg-white dark:border-neutral-700 dark:bg-neutral-800/90 dark:text-white dark:hover:bg-neutral-700 transition-colors"
                                    aria-label="Berikutnya">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>

                                <div class="hs-carousel-pagination flex justify-center gap-1.5 mt-3"></div>
                            </div>
                        </div>
                    `;
                }

                function toggleRowGallery(tr) {
                    const row = table1.row(tr);
                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('dt-hasChild');
                    } else {
                        row.child(format(row.data())).show();
                        tr.addClass('dt-hasChild');

                        setTimeout(() => {
                            if (window.HSStaticMethods) window.HSStaticMethods.autoInit();
                            if (window.lightbox) window.lightbox.reload();
                        }, 0);
                    }
                }

                table1.on('click', 'tbody td.dt-control, tbody button.toggle-photo', function() {
                    toggleRowGallery($(this).closest('tr'));
                });

                const search = $('.dt-search');
                const length = $('.dt-length');
                const info = $('.dt-info');
                const pagination = $('.dt-paging');
                $('#topbar-table1').append(length).append(search);
                $('#pagination-table1').append(pagination);
                $('#info-table1').append(info);

                // Filter Type Motor Checkbox
                document.querySelectorAll('input[name="type_motor"]').forEach(cb => {
                    cb.addEventListener('change', () => {
                        const checked = document.querySelectorAll('input[name="type_motor"]:checked').length > 0;
                        const indicator = document.getElementById('indicator-type_motor');
                        if (indicator) indicator.classList.toggle('hidden', !checked);
                        table1.draw();
                    });
                });

                // Clear Filter Button
                document.getElementById('clear-filters').addEventListener('click', function() {
                    document.querySelectorAll('input[type="checkbox"][name="type_motor"]').forEach(cb => {
                        cb.checked = false;
                    });
                    const indicator = document.getElementById('indicator-type_motor');
                    if (indicator) indicator.classList.add('hidden');
                    table1.draw();
                });
            });
        });
    </script>
@endsection
