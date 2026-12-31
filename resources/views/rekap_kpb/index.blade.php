@extends('layouts.app')
@section('title', 'Ahass | Rekap KPB')
@section('main-content')
    <div
        class="relative px-2 sm:px-5 py-5
        before:absolute before:top-0 before:start-0 before:-z-1 before:w-full before:h-80 before:bg-gradient-to-b before:from-slate-900 before:via-slate-900 before:to-indigo-950 dark:before:from-slate-900 dark:before:via-slate-900 dark:before:to-slate-950
        animate-slide-down">
        <div class="max-w-max mx-auto flex flex-col gap-y-5 pt-4 md:pt-10">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs text-indigo-300 font-semibold uppercase tracking-wider mb-1.5">
                        <a href="{{ route('home.index') }}" class="text-white/70 hover:text-white transition-colors">Dashboard</a>
                        <span class="text-white/40">/</span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/10 text-indigo-200">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Rekap KPB
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Rekap Kupon Perawatan Berkala (KPB)
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        History &amp; rekapitulasi klaim KPB Fisik, Digital, serta relasi Faktur Pajak AHASS
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('home.index') }}"
                        class="inline-flex items-center gap-x-2 py-2 px-4 text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white hover:bg-white/20 backdrop-blur-sm transition-all">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                        Buka Dashboard Grafik KPB
                    </a>
                </div>
            </div>
            <!-- End Header -->

            @php
                $bulanIndo = [
                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                    '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                    '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                    '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                ];
                $bulanIndoShort = [
                    '01' => 'Jan', '02' => 'Feb', '03' => 'Mar',
                    '04' => 'Apr', '05' => 'Mei', '06' => 'Jun',
                    '07' => 'Jul', '08' => 'Agu', '09' => 'Sep',
                    '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
                ];

                $latestMonthRaw = $data['dashboard']['latest_month'] ?? null;
                if ($latestMonthRaw && preg_match('/^(\d{2})_(\d{4})$/', (string) $latestMonthRaw, $m)) {
                    $latestMonthLabel = ($bulanIndo[$m[1]] ?? $m[1]) . ' ' . $m[2];
                } else {
                    $latestMonthLabel = $latestMonthRaw ?: '-';
                }

                $formatDate = function ($dateStr) use ($bulanIndoShort) {
                    if (empty($dateStr) || $dateStr === '-') {
                        return '-';
                    }
                    try {
                        $c = \Carbon\Carbon::parse($dateStr);
                        return $c->format('d') . ' ' . ($bulanIndoShort[$c->format('m')] ?? $c->format('M')) . ' ' . $c->format('Y');
                    } catch (\Throwable $e) {
                        return (string) $dateStr;
                    }
                };

                $dealerDateFormatted = $formatDate($data['dashboard']['ttpk_terakhir_dealer_date'] ?? '-');
                $soDateFormatted = $formatDate($data['dashboard']['ttpk_terakhir_so_date'] ?? '-');
                $dealerList = $data['dashboard']['list_ttpk_date_dealer'] ?? collect();
                $soList = $data['dashboard']['list_ttpk_date_so'] ?? collect();
                $dealerCount = $dealerList->count();
                $soCount = $soList->count();
            @endphp

            <!-- Mini Dashboard KPI Cards -->
            <div class="grid gap-4 md:grid-cols-3 items-start">
                <!-- Total Rekap -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-amber-500/10 blur-2xl transition-all duration-300 group-hover:bg-amber-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                Total Rekap — Bulan Terakhir
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ number_format($data['dashboard']['jumlah_ttpk'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-md shadow-amber-500/25">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="truncate">Total klaim pada bulan terakhir</span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70 dark:bg-amber-500/15 dark:text-amber-400 dark:border-0">
                            {{ $latestMonthLabel }}
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-500"
                            style="width: {{ $data['dashboard']['jumlah_ttpk'] > 0 ? '100%' : '0%' }}"></div>
                    </div>
                    <div class="relative mt-3 pt-2.5 border-t border-slate-100 dark:border-neutral-700/60 flex items-center justify-between gap-3 text-[0.75rem] text-slate-500 dark:text-neutral-400">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="size-1.5 rounded-full bg-sky-500"></span>
                            Dealer: <strong class="font-semibold text-slate-700 dark:text-neutral-200">{{ $dealerCount }}</strong> tgl
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                            SO: <strong class="font-semibold text-slate-700 dark:text-neutral-200">{{ $soCount }}</strong> tgl
                        </span>
                    </div>
                </div>

                <!-- TTPK Terakhir Dealer -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-sky-500/10 blur-2xl transition-all duration-300 group-hover:bg-sky-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                TTPK Terakhir — Dealer
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ $dealerDateFormatted }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-md shadow-sky-500/25">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="inline-flex items-center gap-1.5 min-w-0">
                            <span class="shrink-0">No. TTPK:</span>
                            <code title="{{ $data['dashboard']['ttpk_terakhir_dealer'] }}"
                                class="truncate max-w-[170px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[11px] dark:bg-neutral-700/80 dark:text-neutral-200">{{ $data['dashboard']['ttpk_terakhir_dealer'] }}</code>
                        </span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70 dark:bg-sky-500/15 dark:text-sky-400 dark:border-0">
                            Dealer (H23 &amp; H123)
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-blue-600 transition-all duration-500"
                            style="width: {{ $dealerDateFormatted !== '-' ? '100%' : '0%' }}"></div>
                    </div>
                    <div class="relative mt-3 pt-2.5 border-t border-slate-100 dark:border-neutral-700/60">
                        <button type="button"
                            class="hs-collapse-toggle w-full flex items-center justify-between gap-x-2 text-[0.75rem] font-semibold text-slate-600 hover:text-sky-600 focus:outline-none dark:text-neutral-300 dark:hover:text-sky-400 transition-colors"
                            id="collapse-dealer-list" aria-expanded="false" aria-controls="collapse-dealer-list-heading"
                            data-hs-collapse="#collapse-dealer-list-heading">
                            <span>
                                <span class="hs-collapse-open:hidden">Tampilkan List Tanggal</span>
                                <span class="hs-collapse-open:inline hidden">Sembunyikan List Tanggal</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-neutral-700 dark:text-neutral-300">
                                    {{ $dealerCount }} tanggal
                                </span>
                                <svg class="hs-collapse-open:rotate-180 shrink-0 size-3.5 transition-transform"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </span>
                        </button>
                        <div id="collapse-dealer-list-heading"
                            class="hs-collapse hidden w-full overflow-hidden transition-[height] duration-300"
                            aria-labelledby="collapse-dealer-list">
                            <div class="mt-2.5 rounded-xl border border-slate-100 bg-slate-50/80 p-2.5 dark:border-neutral-700/60 dark:bg-neutral-900/50">
                                <div
                                    class="max-h-36 overflow-y-auto space-y-1.5 pr-1 [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                    @forelse ($dealerList as $item)
                                        <button type="button"
                                            class="quick-ttpk-date-btn w-full cursor-pointer flex items-center justify-between rounded-lg px-2 py-1 text-[0.75rem] hover:bg-white hover:text-sky-700 dark:hover:bg-neutral-800/80 dark:hover:text-sky-300 transition-colors"
                                            data-date="{{ \Carbon\Carbon::parse($item->ttpk_date)->format('Y-m-d') }}"
                                            title="Klik untuk filter tabel ke tanggal TTPK ini">
                                            <span class="inline-flex items-center gap-2 font-medium text-slate-700 dark:text-neutral-300">
                                                <span class="size-1.5 rounded-full bg-sky-500"></span>
                                                Tanggal TTPK
                                            </span>
                                            <span class="font-mono text-slate-600 dark:text-neutral-400">
                                                {{ \Carbon\Carbon::parse($item->ttpk_date)->format('d-m-Y') }}
                                            </span>
                                        </button>
                                    @empty
                                        <p class="py-2 text-center text-[0.75rem] text-slate-400 dark:text-neutral-500">
                                            Belum ada data tanggal TTPK
                                        </p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TTPK Terakhir SO -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-slate-200/80 dark:border-neutral-700/60 dark:bg-neutral-800/90 dark:shadow-none">
                    <div
                        class="absolute -right-6 -top-6 size-24 rounded-full bg-emerald-500/10 blur-2xl transition-all duration-300 group-hover:bg-emerald-500/20">
                    </div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-500 dark:text-neutral-400">
                                TTPK Terakhir — SO
                            </p>
                            <p class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                                {{ $soDateFormatted }}
                            </p>
                        </div>
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md shadow-emerald-500/25">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="relative mt-3 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-neutral-400">
                        <span class="inline-flex items-center gap-1.5 min-w-0">
                            <span class="shrink-0">No. TTPK:</span>
                            <code title="{{ $data['dashboard']['ttpk_terakhir_so'] }}"
                                class="truncate max-w-[170px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[11px] dark:bg-neutral-700/80 dark:text-neutral-200">{{ $data['dashboard']['ttpk_terakhir_so'] }}</code>
                        </span>
                        <span
                            class="inline-flex shrink-0 items-center py-0.5 px-2 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-0">
                            SO (Non-Dealer)
                        </span>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-700">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-500"
                            style="width: {{ $soDateFormatted !== '-' ? '100%' : '0%' }}"></div>
                    </div>
                    <div class="relative mt-3 pt-2.5 border-t border-slate-100 dark:border-neutral-700/60">
                        <button type="button"
                            class="hs-collapse-toggle w-full flex items-center justify-between gap-x-2 text-[0.75rem] font-semibold text-slate-600 hover:text-emerald-600 focus:outline-none dark:text-neutral-300 dark:hover:text-emerald-400 transition-colors"
                            id="collapse-so-list" aria-expanded="false" aria-controls="collapse-so-list-heading"
                            data-hs-collapse="#collapse-so-list-heading">
                            <span>
                                <span class="hs-collapse-open:hidden">Tampilkan List Tanggal</span>
                                <span class="hs-collapse-open:inline hidden">Sembunyikan List Tanggal</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-neutral-700 dark:text-neutral-300">
                                    {{ $soCount }} tanggal
                                </span>
                                <svg class="hs-collapse-open:rotate-180 shrink-0 size-3.5 transition-transform"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </span>
                        </button>
                        <div id="collapse-so-list-heading"
                            class="hs-collapse hidden w-full overflow-hidden transition-[height] duration-300"
                            aria-labelledby="collapse-so-list">
                            <div class="mt-2.5 rounded-xl border border-slate-100 bg-slate-50/80 p-2.5 dark:border-neutral-700/60 dark:bg-neutral-900/50">
                                <div
                                    class="max-h-36 overflow-y-auto space-y-1.5 pr-1 [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-slate-100 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-800 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-600">
                                    @forelse ($soList as $item)
                                        <button type="button"
                                            class="quick-ttpk-date-btn w-full cursor-pointer flex items-center justify-between rounded-lg px-2 py-1 text-[0.75rem] hover:bg-white hover:text-emerald-700 dark:hover:bg-neutral-800/80 dark:hover:text-emerald-300 transition-colors"
                                            data-date="{{ \Carbon\Carbon::parse($item->ttpk_date)->format('Y-m-d') }}"
                                            title="Klik untuk filter tabel ke tanggal TTPK ini">
                                            <span class="inline-flex items-center gap-2 font-medium text-slate-700 dark:text-neutral-300">
                                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                                Tanggal TTPK
                                            </span>
                                            <span class="font-mono text-slate-600 dark:text-neutral-400">
                                                {{ \Carbon\Carbon::parse($item->ttpk_date)->format('d-m-Y') }}
                                            </span>
                                        </button>
                                    @empty
                                        <p class="py-2 text-center text-[0.75rem] text-slate-400 dark:text-neutral-500">
                                            Belum ada data tanggal TTPK
                                        </p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Mini Dashboard -->

            <!-- Table in Card -->
            <div
                class="flex flex-col rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60 dark:bg-neutral-800/90 dark:border-neutral-700/60 dark:shadow-none">
                <!-- Header -->
                <div class="border-b border-slate-200/80 dark:border-neutral-700/60">
                    <!-- Page Header -->
                    <div class="py-3 px-5 flex flex-wrap justify-between items-center gap-y-2 gap-x-5">
                        <!-- Input -->
                        <div id="topbar-table1" class="flex flex-1 flex-wrap items-center justify-start gap-x-3 gap-y-2">
                        </div>
                        <!-- End Input -->

                        <div class="flex justify-end items-center gap-x-2">
                            <button type="button" aria-haspopup="dialog" aria-expanded="false"
                                aria-controls="hs-large-modal" data-hs-overlay="#hs-large-modal"
                                class="py-2 px-2.5 inline-flex items-center gap-x-2 text-xs font-medium rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:ring-2 focus:ring-indigo-600 dark:focus:ring-indigo-500">
                                <svg class="hidden sm:block shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                Add Data
                            </button>
                        </div>
                    </div>
                    <!-- End Page Header -->
                </div>
                <!-- End Header -->

                <!-- Body -->
                <div class="py-4 px-5 space-y-4">
                    <!-- Grid -->
                    <div
                        class="mt-2 flex flex-nowrap gap-2 md:gap-3 overflow-x-auto [&amp;::-webkit-scrollbar]:h-1 [&amp;::-webkit-scrollbar-thumb]:rounded-full [&amp;::-webkit-scrollbar-track]:bg-gray-100 [&amp;::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&amp;::-webkit-scrollbar-track]:bg-neutral-700 dark:[&amp;::-webkit-scrollbar-thumb]:bg-neutral-500">
                        <div class="flex">
                            <!-- Filter Bar -->
                            <div class="flex flex-wrap  items-center gap-2">
                                <!-- Dropdown Service ID -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <!-- Nosin Button -->
                                    <button id="hs-pro-shsfbctd" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:rounded-full hover dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Service ID
                                        <span id="indicator-service_id" class="hidden relative flex h-2 w-2 ms-2">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <!-- End Category Button -->

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 max-w-xs bg-white rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shsfbctd">
                                        <div class="p-4 sm:p-6">
                                            <!-- List -->
                                            <div class="space-y-0.5">
                                                @foreach ($data['service_id'] as $service_id)
                                                    @if ($service_id != 4)
                                                        <!-- Checkbox langsung tampil -->
                                                        <div class="flex items-center">
                                                            <label
                                                                class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                                <input type="checkbox" name="service_id"
                                                                    class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500 dark:checked:border-indigo-500 dark:focus:ring-offset-gray-800"
                                                                    value="{{ $service_id }}">
                                                                <span class="ms-2 text-gray-800 dark:text-neutral-400">KPB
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
                                                            <!-- Checkbox dalam collapse -->
                                                            <div class="flex items-center">
                                                                <label
                                                                    class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                                    <input type="checkbox" name="service_id"
                                                                        class="shrink-0 size-4.5 border-gray-300 rounded-sm text-indigo-600 checked:border-indigo-600 focus:ring-indigo-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-500 dark:checked:bg-indigo-500 dark:checked:border-indigo-500 dark:focus:ring-offset-gray-800"
                                                                        value="{{ $service_id }}">
                                                                    <span
                                                                        class="ms-2 text-gray-800 dark:text-neutral-400">KPB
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
                                    <!-- Size Button -->
                                    <button id="hs-pro-shsszd" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Type Motor
                                        <span id="indicator-type_motor" class="hidden relative flex h-2 w-2 ms-2">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <!-- End Size Button -->

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 w-full max-w-xs bg-white rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shsszd">
                                        <div class="p-4 sm:p-6">
                                            <!-- Grid -->
                                            <div class="mx-px grid grid-cols-3 gap-2">
                                                @foreach ($data['motor'] as $keyMotor => $motor)
                                                    <!-- Checkbox -->
                                                    <label for="hs-pro-{{ $motor['type_motor'] }}"
                                                        class="p-2.5 group relative flex justify-center items-center gap-x-3 text-center text-xs bg-white text-gray-800 border border-gray-200 cursor-pointer rounded-lg dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200
                                            has-checked:text-indigo-600 dark:has-checked:text-indigo-500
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
                                                    <!-- End Checkbox -->
                                                @endforeach
                                            </div>
                                            <!-- End Grid -->
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Type Motor -->

                                <!-- Dropdown Status Deskripsi -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <!-- Status Deskripsi Button -->
                                    <button id="hs-pro-shscld" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Status Deskripsi
                                        <span id="indicator-status_description" class="hidden relative flex h-2 w-2 ms-2">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <!-- End Status Deskripsi Button -->

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 w-full max-w-xs bg-white rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shscld">
                                        <div class="p-4 sm:p-6">
                                            <!-- Grid -->
                                            <div class="space-y-0.5">
                                                @foreach ($data['status_description'] as $status_description)
                                                    <!-- Radio -->
                                                    <label for="hs-pro-shflocss-{{ $status_description }}"
                                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                        <input type="checkbox"
                                                            class="shrink-0 size-4.5 bg-black border-black rounded-sm focus:ring-0 focus:ring-offset-0 checked:text-black disabled:opacity-50 disabled:pointer-events-none"
                                                            id="hs-pro-shflocss-{{ $status_description }}"
                                                            name="status_description" value="{{ $status_description }}">
                                                        <span
                                                            class="ms-2 text-gray-800 dark:text-neutral-400">{{ $status_description }}</span>
                                                        <span
                                                            class="ms-auto text-xs text-gray-500 dark:text-neutral-500">(∞)</span>
                                                    </label>
                                                    <!-- End Radio -->
                                                @endforeach
                                            </div>
                                            <!-- End Grid -->
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Status Deskripsi -->

                                <!-- Dropdown Tahun -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <!-- Tahun Button -->
                                    <button id="hs-pro-shscld" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Rekap Tahun
                                        <span id="indicator-tahun" class="hidden relative flex h-2 w-2 ms-2">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <!-- End Tahun Button -->

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 w-full max-w-xs bg-white rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shscld">
                                        <div class="p-4 sm:p-6">
                                            <!-- Grid -->
                                            <div class="space-y-0.5">
                                                @foreach ($data['tahun'] as $tahun)
                                                    <!-- Radio -->
                                                    <label for="hs-pro-shflocss-{{ $tahun }}"
                                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                        <input type="checkbox"
                                                            class="shrink-0 size-4.5 bg-black border-black rounded-sm focus:ring-0 focus:ring-offset-0 checked:text-black disabled:opacity-50 disabled:pointer-events-none"
                                                            id="hs-pro-shflocss-{{ $tahun }}" name="tahun"
                                                            value="{{ $tahun }}">
                                                        <span
                                                            class="ms-2 text-gray-800 dark:text-neutral-400">{{ $tahun }}</span>
                                                        <span
                                                            class="ms-auto text-xs text-gray-500 dark:text-neutral-500">(∞)</span>
                                                    </label>
                                                    <!-- End Radio -->
                                                @endforeach
                                            </div>
                                            <!-- End Grid -->
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Tahun-->

                                <!-- Dropdown Bulan -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <!-- Bulan Button -->
                                    <button id="hs-pro-shscld" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Rekap Bulan
                                        <span id="indicator-bulan" class="hidden relative flex h-2 w-2 ms-2">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <!-- End Bulan Button -->

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 w-full max-w-xs bg-white rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shscld">
                                        <div class="p-4 sm:p-6">
                                            <!-- Grid -->
                                            <div class="space-y-0.5">
                                                @foreach ($data['bulan'] as $bulan)
                                                    <!-- Radio -->
                                                    <label for="hs-pro-shflocss-{{ $bulan['value'] }}"
                                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                        <input type="checkbox"
                                                            class="shrink-0 size-4.5 bg-black border-black rounded-sm focus:ring-0 focus:ring-offset-0 checked:text-black disabled:opacity-50 disabled:pointer-events-none"
                                                            id="hs-pro-shflocss-{{ $bulan['value'] }}" name="bulan"
                                                            value="{{ $bulan['value'] }}">
                                                        <span
                                                            class="ms-2 text-gray-800 dark:text-neutral-400">{{ $bulan['label'] }}</span>
                                                        <span
                                                            class="ms-auto text-xs text-gray-500 dark:text-neutral-500">(∞)</span>
                                                    </label>
                                                    <!-- End Radio -->
                                                @endforeach
                                            </div>
                                            <!-- End Grid -->
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Tahun-->

                                <!-- Dropdown Jenis Dealer -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <!-- Jenis Dealer Button -->
                                    <button id="hs-pro-shscld" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                        Jenis Dealer
                                        <span id="indicator-jenis_dealer" class="hidden relative flex h-2 w-2 ms-2">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <!-- End Jenis Dealer Button -->

                                    <!-- Dropdown Menu -->
                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 w-full hidden z-20 w-full max-w-xs bg-white rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900"
                                        role="menu" aria-orientation="vertical" aria-labelledby="hs-pro-shscld">
                                        <div class="p-4 sm:p-6">
                                            <!-- Grid -->
                                            <div class="space-y-0.5">
                                                @foreach ($data['jenis_dealer'] as $jenis_dealer)
                                                    <!-- Radio -->
                                                    <label for="hs-pro-shflocss-{{ $jenis_dealer }}"
                                                        class="p-2 group w-full inline-flex items-center cursor-pointer text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-800">
                                                        <input type="checkbox"
                                                            class="shrink-0 size-4.5 bg-black border-black rounded-sm focus:ring-0 focus:ring-offset-0 checked:text-black disabled:opacity-50 disabled:pointer-events-none"
                                                            id="hs-pro-shflocss-{{ $jenis_dealer }}" name="jenis_dealer"
                                                            value="{{ $jenis_dealer }}">
                                                        <span
                                                            class="ms-2 text-gray-800 dark:text-neutral-400">{{ $jenis_dealer }}</span>
                                                        <span
                                                            class="ms-auto text-xs text-gray-500 dark:text-neutral-500">(∞)</span>
                                                    </label>
                                                    <!-- End Radio -->
                                                @endforeach
                                            </div>
                                            <!-- End Grid -->
                                        </div>
                                    </div>
                                    <!-- End Dropdown Menu -->
                                </div>
                                <!-- End Dropdown Jenis Dealer -->

                                <!-- Dropdown Tanggal TTPK -->
                                <div class="hs-dropdown [--auto-close:inside] inline-block">
                                    <button id="dd-filter-ttpk-date" type="button"
                                        class="hs-dropdown-toggle py-1 px-3 flex items-center gap-x-1.5 border border-gray-200 text-sm text-start text-gray-800 rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown Tanggal TTPK">
                                        <svg class="shrink-0 size-3.5 text-teal-600 dark:text-teal-400" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                        </svg>
                                        <span id="label-ttpk-date">Tanggal TTPK</span>
                                        <span id="indicator-ttpk_date" class="hidden relative flex h-2 w-2 ms-1">
                                            <span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-600"></span>
                                        </span>
                                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>

                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 hidden z-30 w-72 sm:w-80 bg-white border border-slate-100 rounded-xl shadow-xl before:absolute before:-top-4 before:start-0 before:w-full before:h-5 dark:bg-neutral-900 dark:border-neutral-800"
                                        role="menu" aria-orientation="vertical" aria-labelledby="dd-filter-ttpk-date">
                                        <div class="p-4 space-y-3">
                                            <div class="grid grid-cols-1 gap-2.5">
                                                <div>
                                                    <label for="filter-ttpk-date-from"
                                                        class="block mb-1 text-xs font-medium text-slate-600 dark:text-neutral-300">
                                                        Dari Tanggal
                                                    </label>
                                                    <input type="date" id="filter-ttpk-date-from" name="ttpk_date_from"
                                                        class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-800 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 dark:focus:border-teal-500">
                                                </div>
                                                <div>
                                                    <label for="filter-ttpk-date-to"
                                                        class="block mb-1 text-xs font-medium text-slate-600 dark:text-neutral-300">
                                                        Sampai Tanggal
                                                    </label>
                                                    <input type="date" id="filter-ttpk-date-to" name="ttpk_date_to"
                                                        class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-800 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 dark:focus:border-teal-500">
                                                </div>
                                            </div>

                                            <div class="pt-1">
                                                <p class="text-[11px] font-medium text-slate-400 dark:text-neutral-500 mb-1.5">
                                                    Preset Cepat
                                                </p>
                                                <div class="flex flex-wrap gap-1.5">
                                                    <button type="button" data-ttpk-preset="today"
                                                        class="ttpk-preset-btn cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-teal-500/15 dark:hover:text-teal-300 transition-colors">
                                                        Hari Ini
                                                    </button>
                                                    <button type="button" data-ttpk-preset="last7"
                                                        class="ttpk-preset-btn cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-teal-500/15 dark:hover:text-teal-300 transition-colors">
                                                        7 Hari
                                                    </button>
                                                    <button type="button" data-ttpk-preset="last30"
                                                        class="ttpk-preset-btn cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-teal-500/15 dark:hover:text-teal-300 transition-colors">
                                                        30 Hari
                                                    </button>
                                                    <button type="button" data-ttpk-preset="thisMonth"
                                                        class="ttpk-preset-btn cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-teal-500/15 dark:hover:text-teal-300 transition-colors">
                                                        Bulan Ini
                                                    </button>
                                                    <button type="button" data-ttpk-preset="thisYear"
                                                        class="ttpk-preset-btn cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-teal-500/15 dark:hover:text-teal-300 transition-colors">
                                                        Tahun Ini
                                                    </button>
                                                </div>
                                            </div>

                                            <p class="text-[11px] text-slate-400 dark:text-neutral-500 leading-snug">
                                                Isi tanggal yang sama pada keduanya untuk filter 1 tanggal persis.
                                            </p>

                                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-neutral-800">
                                                <button type="button" id="reset-ttpk-date-btn"
                                                    class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-neutral-700 transition-colors">
                                                    Reset
                                                </button>
                                                <button type="button" id="apply-ttpk-date-btn"
                                                    class="cursor-pointer rounded-lg bg-teal-600 px-3 py-1 text-xs font-semibold text-white hover:bg-teal-700 focus:outline-hidden focus:ring-2 focus:ring-teal-500/30 transition-colors">
                                                    Terapkan
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Dropdown Tanggal TTPK -->
                            </div>
                            <!-- End Filter Bar -->
                        </div>
                        <div class="ml-auto flex items-center">
                            <button id="clear-filters"
                                class="py-1 px-3 text-sm rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-700">
                                Clear
                            </button>
                        </div>
                    </div>
                    <!-- End Grid -->

                    <!-- Banner Filter Drilldown dari Dashboard -->
                    <div id="dashboard-drilldown-banner"
                        class="hidden flex flex-wrap items-center justify-between gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-xs text-indigo-800 dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:text-indigo-300">
                        <div id="dashboard-drilldown-text" class="flex flex-wrap items-center gap-1.5"></div>
                        <button type="button" id="reset-drilldown-btn"
                            class="py-1 px-2.5 rounded-lg bg-white text-indigo-700 border border-indigo-200 font-semibold hover:bg-indigo-100 dark:bg-neutral-800 dark:text-indigo-300 dark:border-neutral-700">
                            Reset Filter Dashboard
                        </button>
                    </div>
                </div>
                <!-- End Body -->

                <!-- Table Content -->
                <div
                    class="overflow-x-auto [&amp;::-webkit-scrollbar]:h-2 [&amp;::-webkit-scrollbar-thumb]:rounded-full [&amp;::-webkit-scrollbar-track]:bg-gray-100 [&amp;::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&amp;::-webkit-scrollbar-track]:bg-neutral-700 dark:[&amp;::-webkit-scrollbar-thumb]:bg-neutral-500">
                    <div class="min-w-full inline-block align-middle">
                        <!-- Table -->
                        <table id="table1"
                            class="min-w-full divide-y divide-gray-200 border-t border-gray-200 dark:border-neutral-700 dark:divide-neutral-700">
                            <thead id="thead1" class="bg-gray-50 dark:bg-neutral-700/50">
                                @php($table1_headers = [['', ''], ['__expand__', ''], ['Nama Ahass', 'ahass_name'], ['Service ID', 'service_id'], ['Nomor Mesin', 'engine'], ['Tanggal Beli', 'buy_date'], ['Tanggal Service', 'service_date'], ['Jarak Tempuh', 'km'], ['Status Description', 'status_description'], ['Nomor TTPK', 'ttpk'], ['Nomor Surat', 'no_skpb'], ['No Rangka', 'frame'], ['Tanggal TTPK', 'ttpk_date']])
                                <tr>
                                    @foreach ($table1_headers as $table1_header)
                                        <th scope="col"
                                            class="{{ in_array($table1_header[0], ['', '__expand__'], true) ? '' : 'min-w-52' }} {{ $table1_header[0] === 'Action' ? 'text-right justify-end' : 'text-left' }}">
                                            <!-- Sort Dropdown -->
                                            <div class="hs-dropdown relative inline-flex w-full cursor-pointer">
                                                @if ($table1_header[0] === '')
                                                    {!! view('components.header_checkbox_table_component.index')->render() !!}
                                                @elseif ($table1_header[0] === '__expand__')
                                                    <span class="sr-only">Faktur Pajak</span>
                                                @else
                                                    {!! '<button id="hs-pro-ptpn" type="button"
                                                                                                                                                                                                                class="px-5 py-2.5 text-start w-full flex items-center gap-x-1 text-sm text-nowrap whitespace-nowrap font-normal text-gray-500 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-500 dark:focus:bg-neutral-700 ' .
                                                        ($table1_header[0] === 'Action' ? 'justify-end text-right' : 'text-left w-full text-start') .
                                                        '"
                                                                                                                                                                                                                aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">' .
                                                        $table1_header[0] .
                                                        '<svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg"
                                                                                                                                                                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                                                                                                                                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                                                                                                                                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                                                                                                                                                                    <path d="m7 15 5 5 5-5"></path>
                                                                                                                                                                                                                    <path d="m7 9 5-5 5 5"></path>
                                                                                                                                                                                                                </svg>
                                                                                                                                                                                                            </button>' !!}
                                                @endif
                                            </div>
                                            <!-- End Sort Dropdown -->
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody id="tbody1" class="divide-y divide-gray-200 dark:divide-neutral-700">
                            </tbody>
                        </table>
                        <!-- End Table -->
                    </div>
                </div>
                <!-- End Table Content -->

                <!-- Footer -->
                <div
                    class="py-3 px-5 border-t border-gray-200 dark:border-neutral-800 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div id="info-table1" class="text-sm text-gray-800 dark:text-neutral-200"></div>
                    <div id="pagination-table1" class="flex justify-center sm:justify-end items-center gap-x-1"></div>
                </div>
                <!-- End Footer -->
            </div>
            <!-- Table in Card -->
        </div>
    </div>
    @include('home.partial.modal_cu')
    @include('template.empty_table_template.index')
    @include('template.processing_table_template.index')
    @include('template.loading_table_template.index')
    @include('components.row_checkbox_table_component.index')
@endsection
@section('js')
    <script>
        window.addEventListener('load', () => {
            $(document).ready(() => {
                const urlParams = new URLSearchParams(window.location.search);
                let drilldownFilters = {
                    ahass_code: urlParams.get('ahass_code') || '',
                    ahass_name: urlParams.get('ahass_name') || '',
                    ttpk_year: urlParams.get('ttpk_year') || '',
                    ttpk_month: urlParams.get('ttpk_month') || '',
                    jenis_kpb: urlParams.get('jenis_kpb') || '',
                    kategori_dealer: urlParams.getAll('kategori_dealer[]'),
                };

                // Pre-check checkbox filter sesuai query parameter dari Dashboard
                ['status_description', 'service_id', 'type_motor', 'jenis_dealer'].forEach(name => {
                    const vals = urlParams.getAll(`${name}[]`);
                    if (vals.length) {
                        document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                            if (vals.includes(cb.value)) cb.checked = true;
                        });
                        const indicator = document.getElementById(`indicator-${name}`);
                        if (indicator) indicator.classList.remove('hidden');
                    }
                });

                const ttpkDateFromInput = document.getElementById('filter-ttpk-date-from');
                const ttpkDateToInput = document.getElementById('filter-ttpk-date-to');
                const ttpkDateLabelEl = document.getElementById('label-ttpk-date');
                const ttpkDateIndicatorEl = document.getElementById('indicator-ttpk_date');

                const monthShortNames = [
                    'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
                ];

                function formatShortIndoDate(isoDate) {
                    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(isoDate || '');
                    if (!match) return isoDate || '';
                    const mIdx = parseInt(match[2], 10) - 1;
                    return `${match[3]} ${monthShortNames[mIdx] || match[2]} ${match[1]}`;
                }

                function updateTtpkDateUi() {
                    const from = ttpkDateFromInput ? ttpkDateFromInput.value : '';
                    const to = ttpkDateToInput ? ttpkDateToInput.value : '';
                    const active = Boolean(from || to);

                    if (ttpkDateIndicatorEl) {
                        ttpkDateIndicatorEl.classList.toggle('hidden', !active);
                    }
                    if (!ttpkDateLabelEl) return;

                    if (from && to && from === to) {
                        ttpkDateLabelEl.textContent = `TTPK: ${formatShortIndoDate(from)}`;
                    } else if (from && to) {
                        ttpkDateLabelEl.textContent = `TTPK: ${formatShortIndoDate(from)} – ${formatShortIndoDate(to)}`;
                    } else if (from) {
                        ttpkDateLabelEl.textContent = `TTPK: ≥ ${formatShortIndoDate(from)}`;
                    } else if (to) {
                        ttpkDateLabelEl.textContent = `TTPK: ≤ ${formatShortIndoDate(to)}`;
                    } else {
                        ttpkDateLabelEl.textContent = 'Tanggal TTPK';
                    }
                }

                // Pre-fill tanggal TTPK dari query parameter jika ada
                const initTtpkExact = urlParams.get('ttpk_date') || '';
                const initTtpkFrom = urlParams.get('ttpk_date_from') || initTtpkExact;
                const initTtpkTo = urlParams.get('ttpk_date_to') || initTtpkExact;
                if (ttpkDateFromInput && initTtpkFrom) ttpkDateFromInput.value = initTtpkFrom;
                if (ttpkDateToInput && initTtpkTo) ttpkDateToInput.value = initTtpkTo;
                updateTtpkDateUi();

                const monthNames = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                function renderDrilldownBanner() {
                    const banner = document.getElementById('dashboard-drilldown-banner');
                    const textEl = document.getElementById('dashboard-drilldown-text');
                    const parts = [];

                    if (drilldownFilters.ahass_code) {
                        const label = drilldownFilters.ahass_name
                            ? `${drilldownFilters.ahass_code} — ${drilldownFilters.ahass_name}`
                            : drilldownFilters.ahass_code;
                        parts.push(`<span class="px-2 py-0.5 rounded-full bg-white dark:bg-neutral-800 border border-indigo-200 dark:border-neutral-700 font-medium">AHASS: ${label}</span>`);
                    }
                    if (drilldownFilters.ttpk_year) {
                        const m = Number(drilldownFilters.ttpk_month);
                        const period = (m >= 1 && m <= 12) ? `${monthNames[m - 1]} ${drilldownFilters.ttpk_year}` : `Tahun ${drilldownFilters.ttpk_year}`;
                        parts.push(`<span class="px-2 py-0.5 rounded-full bg-white dark:bg-neutral-800 border border-indigo-200 dark:border-neutral-700 font-medium">TTPK: ${period}</span>`);
                    }
                    if (drilldownFilters.jenis_kpb) {
                        const jkLabel = drilldownFilters.jenis_kpb === 'tanpa_jenis'
                            ? 'Belum Terkategori'
                            : drilldownFilters.jenis_kpb.charAt(0).toUpperCase() + drilldownFilters.jenis_kpb.slice(1);
                        parts.push(`<span class="px-2 py-0.5 rounded-full bg-white dark:bg-neutral-800 border border-indigo-200 dark:border-neutral-700 font-medium">Jenis: ${jkLabel}</span>`);
                    }
                    if (drilldownFilters.kategori_dealer && drilldownFilters.kategori_dealer.length === 1) {
                        const kat = drilldownFilters.kategori_dealer[0] === 'dealer' ? 'Dealer (H23 & H123)' : 'SO';
                        parts.push(`<span class="px-2 py-0.5 rounded-full bg-white dark:bg-neutral-800 border border-indigo-200 dark:border-neutral-700 font-medium">Kategori: ${kat}</span>`);
                    }

                    if (parts.length) {
                        textEl.innerHTML = `<strong class="me-1">Filter Dashboard:</strong>` + parts.join('');
                        banner.classList.remove('hidden');
                    } else {
                        banner.classList.add('hidden');
                    }
                }
                renderDrilldownBanner();

                let table1 = $('#table1').DataTable({
                    processing: true,
                    serverSide: true,
                    colReorder: true,
                    // fixedHeader: true,
                    pagingType: 'simple_numbers',
                    ajax: {
                        url: '{{ route('datatable.rekap-kpb') }}',
                        data: function(d) {
                            // Tambahkan data filter ke dalam request AJAX
                            d.service_id = Array.from(document.querySelectorAll(
                                'input[name="service_id"]:checked')).map(cb => cb.value);
                            d.type_motor = Array.from(document.querySelectorAll(
                                'input[name="type_motor"]:checked')).map(cb => cb.value);
                            d.status_description = Array.from(document.querySelectorAll(
                                'input[name="status_description"]:checked')).map(cb => cb
                                .value);
                            d.tahun = Array.from(document.querySelectorAll(
                                'input[name="tahun"]:checked')).map(cb => cb.value);
                            d.bulan = Array.from(document.querySelectorAll(
                                'input[name="bulan"]:checked')).map(cb => cb.value);
                            d.jenis_dealer = Array.from(document.querySelectorAll(
                                'input[name="jenis_dealer"]:checked')).map(cb => cb.value);

                            if (ttpkDateFromInput && ttpkDateFromInput.value) {
                                d.ttpk_date_from = ttpkDateFromInput.value;
                            }
                            if (ttpkDateToInput && ttpkDateToInput.value) {
                                d.ttpk_date_to = ttpkDateToInput.value;
                            }

                            if (drilldownFilters.ahass_code) d.ahass_code = drilldownFilters.ahass_code;
                            if (drilldownFilters.ttpk_year) {
                                d.ttpk_year = drilldownFilters.ttpk_year;
                                d.ttpk_month = drilldownFilters.ttpk_month || 'all';
                            }
                            if (drilldownFilters.jenis_kpb) d.jenis_kpb = drilldownFilters.jenis_kpb;
                            if (drilldownFilters.kategori_dealer && drilldownFilters.kategori_dealer.length) {
                                d.kategori_dealer = drilldownFilters.kategori_dealer;
                            }
                        }
                    },
                    columns: [{
                            data: null,
                            name: 'checkbox',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return document.getElementById(
                                        'row-checkbox-table-component')
                                    .innerHTML;
                            }
                        },
                        {
                            data: 'has_faktur_pajak',
                            name: 'has_faktur_pajak',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: function(data) {
                                if (parseInt(data, 10) > 0) {
                                    return `<button type="button" class="expand-btn inline-flex items-center justify-center size-6 rounded-full bg-indigo-100 hover:bg-indigo-200 text-indigo-600 dark:bg-indigo-500/20 dark:hover:bg-indigo-500/30 dark:text-indigo-400 transition-colors" title="Lihat Data Faktur Pajak">
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>`;
                                }
                                return '';
                            }
                        },
                        {
                            data: 'ahass_name',
                            name: 'ahass_name',
                            render: function(data, type, row) {
                                const jenisKpbLabel = row.jenis_kpb
                                    ? row.jenis_kpb.charAt(0).toUpperCase() + row.jenis_kpb.slice(1).toLowerCase()
                                    : null;
                                const jenisKpbBadge = jenisKpbLabel
                                    ? `<li class="inline-flex items-center relative text-xs text-gray-500 pe-2 last:pe-0 last:after:hidden after:absolute after:top-1/2 after:end-0 after:inline-block after:size-[3px] after:bg-gray-400 after:rounded-full after:-translate-y-1/2 dark:text-neutral-500 dark:after:bg-neutral-600">
                                            <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium ${jenisKpbLabel === 'Digital' ? 'bg-sky-100 text-sky-800 dark:bg-sky-500/10 dark:text-sky-400' : 'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-400'}">
                                                ${jenisKpbLabel}
                                            </span>
                                        </li>`
                                    : '';

                                return `<div class="flex items-center gap-x-3">
                                        <div class="grow">
                                            <a class="font-medium text-gray-800 underline-offset-2 hover:underline hover:decoration-2 hover:text-indigo-700 focus:outline-hidden focus:underline focus:decoration-2 focus:text-indigo-700 dark:text-neutral-200 dark:hover:text-indigo-400 dark:focus:text-indigo-400" href="#">
                                            ${data}
                                            </a>
                                            <ul class="flex flex-wrap items-center whitespace-nowrap gap-1.5">
                                            <li class="inline-flex items-center relative text-xs text-gray-500 pe-2 last:pe-0 last:after:hidden after:absolute after:top-1/2 after:end-0 after:inline-block after:size-[3px] after:bg-gray-400 after:rounded-full after:-translate-y-1/2 dark:text-neutral-500 dark:after:bg-neutral-600">
                                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                                ${row.no_skpb !== null ? row.no_skpb : row.ahass_code}
                                                </p>
                                            </li>
                                            ${jenisKpbBadge}
                                            </ul>
                                        </div>
                                    </div>`;
                            }
                        },
                        {
                            data: 'service_id',
                            name: 'service_id'
                        },
                        {
                            data: 'engine',
                            name: 'engine',
                            render: function(data, type, row) {
                                return `<div class="flex items-center gap-x-3">
                                        <div class="grow">
                                            <a class="font-medium text-gray-800 underline-offset-2 hover:underline hover:decoration-2 hover:text-indigo-700 focus:outline-hidden focus:underline focus:decoration-2 focus:text-indigo-700 dark:text-neutral-200 dark:hover:text-indigo-400 dark:focus:text-indigo-400" href="#">
                                            ${data}
                                            </a>
                                            <ul class="flex flex-wrap items-center whitespace-nowrap gap-1.5">
                                            <li class="inline-flex items-center relative text-xs text-gray-500 pe-2 last:pe-0 last:after:hidden after:absolute after:top-1/2 after:end-0 after:inline-block after:size-[3px] after:bg-gray-400 after:rounded-full after:-translate-y-1/2 dark:text-neutral-500 dark:after:bg-neutral-600">
                                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                                ${row.frame}
                                                </p>
                                            </li>
                                            </ul>
                                        </div>
                                    </div>`;
                            }
                        },
                        {
                            data: 'buy_date',
                            name: 'buy_date',
                            render: function(data, type, row) {
                                return `<div class="flex items-center gap-x-3">
                                        <div class="grow">
                                            <a class="font-medium text-gray-800 underline-offset-2 hover:underline hover:decoration-2 hover:text-indigo-700 focus:outline-hidden focus:underline focus:decoration-2 focus:text-indigo-700 dark:text-neutral-200 dark:hover:text-indigo-400 dark:focus:text-indigo-400" href="#">
                                            ${data}
                                            </a>
                                            <ul class="flex flex-wrap items-center whitespace-nowrap gap-1.5">
                                            <li class="inline-flex items-center relative text-xs text-gray-500 pe-2 last:pe-0 last:after:hidden after:absolute after:top-1/2 after:end-0 after:inline-block after:size-[3px] after:bg-gray-400 after:rounded-full after:-translate-y-1/2 dark:text-neutral-500 dark:after:bg-neutral-600">
                                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                                ${formatDate(data)}
                                                </p>
                                            </li>
                                            </ul>
                                        </div>
                                    </div>`;
                            }
                        },
                        {
                            data: 'service_date',
                            name: 'service_date',
                            render: function(data, type, row) {
                                return `<div class="flex items-center gap-x-3">
                                        <div class="grow">
                                            <a class="font-medium text-gray-800 underline-offset-2 hover:underline hover:decoration-2 hover:text-indigo-700 focus:outline-hidden focus:underline focus:decoration-2 focus:text-indigo-700 dark:text-neutral-200 dark:hover:text-indigo-400 dark:focus:text-indigo-400" href="#">
                                            ${data}
                                            </a>
                                            <ul class="flex flex-wrap items-center whitespace-nowrap gap-1.5">
                                            <li class="inline-flex items-center relative text-xs text-gray-500 pe-2 last:pe-0 last:after:hidden after:absolute after:top-1/2 after:end-0 after:inline-block after:size-[3px] after:bg-gray-400 after:rounded-full after:-translate-y-1/2 dark:text-neutral-500 dark:after:bg-neutral-600">
                                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                                ${formatDate(data)}
                                                </p>
                                            </li>
                                            </ul>
                                        </div>
                                    </div>`;
                            }
                        },
                        {
                            data: 'km',
                            name: 'km',
                            render: function(data, type, row) {
                                return `${data} km`
                            }
                        },
                        {
                            data: 'status_description',
                            name: 'status_description',
                            render: function(data, type, row) {
                                return `<div class="flex items-center gap-1.5">
                                    <span class="shrink-0 size-2 inline-block ${data==='Dibayar AHM' ? 'bg-violet-500' : 'bg-red-500'} rounded-full"></span>
                                    <span class="block text-sm text-gray-800 dark:text-neutral-200">
                                    ${data}
                                    </span>
                                </div>
                                ${data==='Dibayar AHM' ? '' : `<span class="block text-sm text-gray-800 dark:text-neutral-200">${row.unpaid_reason}</span>`}`;
                            }
                        },
                        {
                            data: 'ttpk',
                            name: 'ttpk',
                            render: function(data, type, row) {
                                return `<div class="flex items-center gap-x-3">
                                        <div class="grow">
                                            <a class="font-medium text-gray-800 underline-offset-2 hover:underline hover:decoration-2 hover:text-indigo-700 focus:outline-hidden focus:underline focus:decoration-2 focus:text-indigo-700 dark:text-neutral-200 dark:hover:text-indigo-400 dark:focus:text-indigo-400" href="#">
                                            ${data ? data : '-'}
                                            </a>
                                            <ul class="flex flex-wrap items-center whitespace-nowrap gap-1.5">
                                            <li class="inline-flex items-center relative text-xs text-gray-500 pe-2 last:pe-0 last:after:hidden after:absolute after:top-1/2 after:end-0 after:inline-block after:size-[3px] after:bg-gray-400 after:rounded-full after:-translate-y-1/2 dark:text-neutral-500 dark:after:bg-neutral-600">
                                                <p class="text-xs text-gray-500 dark:text-neutral-400">
                                                ${row.ttpk_date ? formatDate(row.ttpk_date) : '-'}
                                                </p>
                                            </li>
                                            </ul>
                                        </div>
                                    </div>`;
                            }
                        },
                        {
                            data: 'no_skpb',
                            name: 'no_skpb',
                            visible: false,
                        },
                        {
                            data: 'frame',
                            name: 'frame',
                            visible: false,
                        },
                        {
                            data: 'ttpk_date',
                            name: 'ttpk_date',
                            visible: false,
                        },
                    ],
                    createdRow: function(row, data) {
                        $(row).addClass(
                            'hover:bg-gray-50 dark:hover:bg-neutral-800 text-sm text-gray-800 dark:text-white'
                        );
                        $('td', row).addClass('py-3 px-5');
                    },
                    language: {
                        emptyTable: document.getElementById('empty-table-template').innerHTML,
                        zeroRecords: document.getElementById('empty-table-template').innerHTML,
                        processing: document.getElementById('processing-table-template').innerHTML,
                        loadingRecords: document.getElementById('loading-table-template').innerHTML,
                        search: "", // hilangkan label “Search:”
                        searchPlaceholder: "Search table...", // <-- placeholder
                    },
                });
                const search = $('.dt-search');
                const length = $('.dt-length');
                const info = $('.dt-info');
                const pagination = $('.dt-paging');
                $('#topbar-table1').append(length).append(search);
                $('#pagination-table1').append(pagination);
                $('#info-table1').append(info);
                window.addEventListener('resize', () => {
                    table1.fixedHeader.adjust();
                });

                // Untuk Filter Checkbox
                ['service_id', 'status_description', 'type_motor', 'tahun', 'bulan', 'jenis_dealer'].forEach
                    (name => {
                        document.querySelectorAll(`input[name="${name}"]`).forEach(cb => {
                            cb.addEventListener('change', () => {
                                let checked = document.querySelectorAll(
                                    `input[name="${name}"]:checked`).length > 0;
                                let indicator = document.getElementById(
                                    `indicator-${name}`);
                                if (indicator) {
                                    indicator.classList.toggle('hidden', !checked);
                                }
                                table1.draw();
                            });
                        });
                    });

                // Filter Tanggal TTPK
                function toIsoLocal(dateObj) {
                    const y = dateObj.getFullYear();
                    const m = String(dateObj.getMonth() + 1).padStart(2, '0');
                    const d = String(dateObj.getDate()).padStart(2, '0');
                    return `${y}-${m}-${d}`;
                }

                function applyTtpkDateFilter(fromVal = null, toVal = null) {
                    if (fromVal !== null && ttpkDateFromInput) ttpkDateFromInput.value = fromVal;
                    if (toVal !== null && ttpkDateToInput) ttpkDateToInput.value = toVal;
                    updateTtpkDateUi();
                    table1.draw();
                }

                if (ttpkDateFromInput) {
                    ttpkDateFromInput.addEventListener('change', () => applyTtpkDateFilter());
                }
                if (ttpkDateToInput) {
                    ttpkDateToInput.addEventListener('change', () => applyTtpkDateFilter());
                }

                const applyTtpkBtn = document.getElementById('apply-ttpk-date-btn');
                if (applyTtpkBtn) {
                    applyTtpkBtn.addEventListener('click', () => applyTtpkDateFilter());
                }

                const resetTtpkBtn = document.getElementById('reset-ttpk-date-btn');
                if (resetTtpkBtn) {
                    resetTtpkBtn.addEventListener('click', () => applyTtpkDateFilter('', ''));
                }

                document.querySelectorAll('.ttpk-preset-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const preset = btn.dataset.ttpkPreset;
                        const now = new Date();
                        const today = toIsoLocal(now);

                        if (preset === 'today') {
                            applyTtpkDateFilter(today, today);
                        } else if (preset === 'last7') {
                            const start = new Date(now);
                            start.setDate(start.getDate() - 6);
                            applyTtpkDateFilter(toIsoLocal(start), today);
                        } else if (preset === 'last30') {
                            const start = new Date(now);
                            start.setDate(start.getDate() - 29);
                            applyTtpkDateFilter(toIsoLocal(start), today);
                        } else if (preset === 'thisMonth') {
                            const start = new Date(now.getFullYear(), now.getMonth(), 1);
                            const end = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                            applyTtpkDateFilter(toIsoLocal(start), toIsoLocal(end));
                        } else if (preset === 'thisYear') {
                            const start = new Date(now.getFullYear(), 0, 1);
                            const end = new Date(now.getFullYear(), 11, 31);
                            applyTtpkDateFilter(toIsoLocal(start), toIsoLocal(end));
                        }
                    });
                });

                document.querySelectorAll('.quick-ttpk-date-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const d = btn.dataset.date;
                        if (!d) return;
                        applyTtpkDateFilter(d, d);
                        const tableEl = document.getElementById('table1');
                        if (tableEl) {
                            tableEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                });

                function resetAllFilters() {
                    // Uncheck semua checkbox
                    document.querySelectorAll(
                        'input[type="checkbox"][name="service_id"], input[type="checkbox"][name="type_motor"], input[type="checkbox"][name="status_description"], input[type="checkbox"][name="tahun"], input[type="checkbox"][name="bulan"], input[type="checkbox"][name="jenis_dealer"]'
                    ).forEach(cb => {
                        cb.checked = false;
                    });

                    // Sembunyikan semua indicator
                    ['service_id', 'type_motor', 'status_description', 'tahun', 'bulan', 'jenis_dealer'].forEach(
                        field => {
                            const el = document.getElementById(`indicator-${field}`);
                            if (el) el.classList.add('hidden');
                        });

                    if (ttpkDateFromInput) ttpkDateFromInput.value = '';
                    if (ttpkDateToInput) ttpkDateToInput.value = '';
                    updateTtpkDateUi();

                    drilldownFilters = {
                        ahass_code: '',
                        ahass_name: '',
                        ttpk_year: '',
                        ttpk_month: '',
                        jenis_kpb: '',
                        kategori_dealer: [],
                    };
                    renderDrilldownBanner();

                    if (window.location.search) {
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }

                    table1.draw();
                }

                //Untuk Clear Filter Button & Reset Dashboard Drilldown
                document.getElementById('clear-filters').addEventListener('click', resetAllFilters);
                document.getElementById('reset-drilldown-btn').addEventListener('click', resetAllFilters);

                function formatRupiah(val) {
                    if (val === null || val === undefined || val === '') return '-';
                    const num = Number(val);
                    if (Number.isNaN(num)) return val;
                    return 'Rp ' + num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
                }

                function buildFakturPajakChild(rows, parentRow) {
                    if (!rows.length) {
                        return `<div class="px-6 py-4 text-xs text-gray-500 dark:text-neutral-400 bg-gray-50 dark:bg-neutral-800/60">
                            Tidak ada data faktur pajak untuk No. Mesin <strong>${parentRow.engine ?? '-'}</strong> dan Service ID <strong>${parentRow.service_id ?? '-'}</strong>.
                        </div>`;
                    }

                    const bodyRows = rows.map(r => {
                        const isComplete = (r.status_kpb || '').toLowerCase() === 'complete';
                        const statusClass = isComplete
                            ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-400'
                            : 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-400';

                        return `<tr class="border-t border-gray-200 dark:border-neutral-700 hover:bg-white/70 dark:hover:bg-neutral-800/80">
                            <td class="px-3 py-2 align-top whitespace-nowrap">
                                <div class="font-medium text-gray-800 dark:text-neutral-200">${r.billing_doc ?? '-'}</div>
                                <div class="text-[11px] text-gray-500 dark:text-neutral-400">${r.billing_document ?? '-'}</div>
                                <div class="text-[11px] text-gray-400 dark:text-neutral-500">Tgl: ${r.tgl_billing ? formatDate(r.tgl_billing) : '-'}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap">
                                <div class="text-gray-800 dark:text-neutral-200">${r.assignment ?? '-'}</div>
                                <div class="text-[11px] text-gray-500 dark:text-neutral-400">${r.reference ?? '-'}</div>
                                <div class="text-[11px] text-gray-400 dark:text-neutral-500">SKPB: ${r.no_skpb ?? '-'}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap">
                                <div class="font-medium text-gray-800 dark:text-neutral-200">${r.no_ttpk ?? '-'}</div>
                                <div class="text-[11px] text-gray-500 dark:text-neutral-400">Tgl: ${r.tgl_ttpk ? formatDate(r.tgl_ttpk) : '-'}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap">
                                <div class="font-medium text-gray-800 dark:text-neutral-200">${r.no_faktur_djp ?? '-'}</div>
                                <div class="text-[11px] text-gray-500 dark:text-neutral-400">${r.no_faktur_sap ?? '-'}</div>
                                <div class="text-[11px] text-gray-400 dark:text-neutral-500">Tgl: ${r.tgl_faktur ? formatDate(r.tgl_faktur) : '-'} | Sales: ${r.sales_document ?? '-'}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap text-right">
                                <div class="text-gray-800 dark:text-neutral-200">DPP: ${formatRupiah(r.dpp)}</div>
                                <div class="text-[11px] text-gray-500 dark:text-neutral-400">PPN: ${formatRupiah(r.ppn)}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap text-right">
                                <div class="text-[11px] text-gray-600 dark:text-neutral-300">Mat: ${formatRupiah(r.harga_material)}</div>
                                <div class="text-[11px] text-gray-600 dark:text-neutral-300">Jasa: ${formatRupiah(r.harga_jasa)}</div>
                                <div class="font-medium text-gray-800 dark:text-neutral-200">Pokok: ${formatRupiah(r.harga_pokok)}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap text-right">
                                <div class="text-[11px] text-gray-500 dark:text-neutral-400">PPh: ${formatRupiah(r.pph)}</div>
                                <div class="font-semibold text-indigo-600 dark:text-indigo-400">${formatRupiah(r.total_yang_akan_dibayar)}</div>
                            </td>
                            <td class="px-3 py-2 align-top whitespace-nowrap">
                                <span class="inline-flex items-center py-0.5 px-2 rounded-full text-[11px] font-medium ${statusClass}">
                                    ${r.status_kpb ?? '-'}
                                </span>
                                <div class="mt-1 text-[11px] text-gray-400 dark:text-neutral-500">Clearing AR: ${r.clearing_ar ? formatDate(r.clearing_ar) : '-'}</div>
                            </td>
                        </tr>`;
                    }).join('');

                    return `<div class="p-4 bg-indigo-50/60 dark:bg-neutral-900/60 border-l-4 border-indigo-500">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300">
                                Detail Faktur Pajak KPB (${rows.length} data) — Mesin: ${parentRow.engine ?? '-'} | Service ID: ${parentRow.service_id ?? '-'}
                            </span>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
                            <table class="min-w-full text-xs">
                                <thead class="bg-gray-50 dark:bg-neutral-700/60 text-gray-500 dark:text-neutral-400">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-medium">Billing Doc</th>
                                        <th class="px-3 py-2 text-left font-medium">Assignment / SKPB</th>
                                        <th class="px-3 py-2 text-left font-medium">No. / Tgl. TTPK</th>
                                        <th class="px-3 py-2 text-left font-medium">No. Faktur DJP / SAP</th>
                                        <th class="px-3 py-2 text-right font-medium">DPP / PPN</th>
                                        <th class="px-3 py-2 text-right font-medium">Material / Jasa / Pokok</th>
                                        <th class="px-3 py-2 text-right font-medium">PPh / Total Dibayar</th>
                                        <th class="px-3 py-2 text-left font-medium">Status KPB</th>
                                    </tr>
                                </thead>
                                <tbody>${bodyRows}</tbody>
                            </table>
                        </div>
                    </div>`;
                }

                $('#table1 tbody').on('click', 'tr .expand-btn', function() {
                    const btn  = $(this);
                    const tr   = btn.closest('tr');
                    const row  = table1.row(tr);
                    const data = row.data();

                    if (!data || !data.engine || !data.service_id) return;

                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('dt-hasChild');
                        btn.find('svg path').attr('d', 'M12 4.5v15m7.5-7.5h-15');
                        btn.removeClass('bg-red-100 text-red-600 hover:bg-red-200 dark:bg-red-500/20 dark:text-red-400')
                           .addClass('bg-indigo-100 text-indigo-600 hover:bg-indigo-200 dark:bg-indigo-500/20 dark:text-indigo-400');
                    } else {
                        row.child('<div class="px-6 py-3 text-xs text-gray-500 dark:text-neutral-400">Memuat data faktur pajak...</div>').show();
                        tr.addClass('dt-hasChild');
                        btn.find('svg path').attr('d', 'M19.5 12h-15');
                        btn.removeClass('bg-indigo-100 text-indigo-600 hover:bg-indigo-200 dark:bg-indigo-500/20 dark:text-indigo-400')
                           .addClass('bg-red-100 text-red-600 hover:bg-red-200 dark:bg-red-500/20 dark:text-red-400');

                        $.getJSON('{{ route("datatable.rekap-kpb.faktur-pajak") }}', {
                            engine: data.engine,
                            service_id: data.service_id
                        })
                        .done(function(rows) {
                            row.child(buildFakturPajakChild(rows, data)).show();
                        })
                        .fail(function() {
                            row.child('<div class="px-6 py-3 text-xs text-red-500">Gagal memuat data faktur pajak.</div>').show();
                        });
                    }
                });
            });
        });
    </script>
@endsection
