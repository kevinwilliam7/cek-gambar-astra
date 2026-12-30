<div id="hs-large-modal"
    class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none"
    role="dialog" tabindex="-1" aria-labelledby="hs-large-modal-label">
    <div
        class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto">
        <div
            class="flex flex-col overflow-hidden bg-white border border-slate-200/80 shadow-2xl rounded-2xl pointer-events-auto dark:bg-neutral-900 dark:border-neutral-700/80">
            <!-- Header -->
            <div class="flex justify-between items-center py-4 px-5 border-b border-slate-200/80 dark:border-neutral-800">
                <div class="flex items-center gap-3">
                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-md shadow-indigo-500/25">
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="hs-large-modal-label" class="text-base font-bold text-slate-900 dark:text-white">
                            Add Motor Honda
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-neutral-400">
                            Kelola kode mesin, kriteria KPB 1–4, dan referensi foto speedometer.
                        </p>
                    </div>
                </div>
                <button type="button"
                    class="size-8 inline-flex cursor-pointer justify-center items-center rounded-full border border-transparent bg-slate-100 text-slate-600 hover:bg-slate-200 focus:outline-hidden focus:bg-slate-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 transition-colors"
                    aria-label="Close" data-hs-overlay="#hs-large-modal">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <!-- End Header -->

            <input type="hidden" id="id" name="id">

            <!-- Body -->
            <div class="p-5 overflow-y-auto space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kode_nosin"
                            class="block mb-1.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                            Kode Nosin
                            <span class="text-rose-500">*</span>
                            <span class="text-xs font-normal text-slate-400 dark:text-neutral-500">(5 karakter, wajib)</span>
                        </label>
                        <input id="kode_nosin" type="text" name="kode_nosin" placeholder="E.g: JMC1E" maxlength="5"
                            class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-mono text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="type_motor"
                            class="block mb-1.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                            Tipe Motor
                            <span class="text-rose-500">*</span>
                            <span class="text-xs font-normal text-slate-400 dark:text-neutral-500">(wajib)</span>
                        </label>
                        <input id="type_motor" type="text" name="type_motor" placeholder="E.g: Vario 125"
                            class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="description" class="block mb-1.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500"
                        rows="3" placeholder="Deskripsi motor, mis: Motor matic, bebek, sport, dll."
                        data-hs-textarea-auto-height=""></textarea>
                </div>

                <div class="hs-accordion-group space-y-3">
                    <!-- Kriteria KPB -->
                    <div class="hs-accordion active rounded-2xl border border-slate-200/80 overflow-hidden dark:border-neutral-700/80"
                        id="hs-basic-nested-heading-one">
                        <button type="button"
                            class="hs-accordion-toggle hs-accordion-active:text-indigo-600 dark:hs-accordion-active:text-indigo-400 px-4 py-3 flex items-center justify-between gap-x-3 w-full text-sm font-semibold text-start bg-slate-50/70 text-slate-800 hover:bg-slate-100/70 focus:outline-hidden dark:bg-neutral-800/60 dark:text-neutral-200 dark:hover:bg-neutral-800 transition-colors"
                            aria-expanded="true" aria-controls="hs-basic-nested-collapse-one">
                            <span class="inline-flex items-center gap-2.5">
                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                                Kriteria KPB (1–4)
                            </span>
                            <span class="text-[11px] font-normal text-slate-500 dark:text-neutral-400">
                                Kosongkan field jika KPB tidak tersedia
                            </span>
                        </button>

                        <div id="hs-basic-nested-collapse-one"
                            class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                            role="region" aria-labelledby="hs-basic-nested-heading-one">
                            <div class="hs-accordion-group divide-y divide-slate-200/70 dark:divide-neutral-700/60">
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="hs-accordion" id="hs-kpb-sub-heading-{{ $i }}">
                                        <button type="button"
                                            class="hs-accordion-toggle hs-accordion-active:text-indigo-600 dark:hs-accordion-active:text-indigo-400 px-4 py-3 flex items-center justify-between gap-x-3 w-full text-sm font-medium text-start text-slate-700 hover:bg-slate-50 focus:outline-hidden dark:text-neutral-200 dark:hover:bg-neutral-800/40 transition-colors"
                                            aria-expanded="false" aria-controls="hs-kpb-sub-collapse-{{ $i }}">
                                            <span class="inline-flex items-center gap-2.5">
                                                <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                                    KPB {{ $i }}
                                                </span>
                                                <span class="text-xs text-slate-500 dark:text-neutral-400">
                                                    Batasan hari, KM, material &amp; jasa
                                                </span>
                                            </span>
                                            <svg class="hs-accordion-active:rotate-180 shrink-0 size-4 text-slate-400 transition-transform duration-200"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>

                                        <div id="hs-kpb-sub-collapse-{{ $i }}"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            role="region" aria-labelledby="hs-kpb-sub-heading-{{ $i }}">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 px-4 pb-4 pt-1 bg-slate-50/40 dark:bg-neutral-900/30">
                                                <div>
                                                    <label for="hari_maksimum_{{ $i }}"
                                                        class="block mb-1 text-xs font-medium text-slate-600 dark:text-neutral-300">
                                                        Hari Maksimum
                                                    </label>
                                                    <input id="hari_maksimum_{{ $i }}" name="hari_maksimum[]"
                                                        type="number" min="0" placeholder="E.g: 75"
                                                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                                                </div>

                                                <div>
                                                    <label for="km_maksimum_{{ $i }}"
                                                        class="block mb-1 text-xs font-medium text-slate-600 dark:text-neutral-300">
                                                        KM Maksimum
                                                    </label>
                                                    <input id="km_maksimum_{{ $i }}" name="km_maksimum[]"
                                                        type="number" min="0" placeholder="E.g: 1250"
                                                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                                                </div>

                                                <div>
                                                    <label for="material_{{ $i }}"
                                                        class="block mb-1 text-xs font-medium text-slate-600 dark:text-neutral-300">
                                                        Harga Material (Rp)
                                                    </label>
                                                    <input id="material_{{ $i }}" name="material[]"
                                                        type="number" min="0" placeholder="E.g: 50000"
                                                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                                                </div>

                                                <div>
                                                    <label for="jasa_{{ $i }}"
                                                        class="block mb-1 text-xs font-medium text-slate-600 dark:text-neutral-300">
                                                        Harga Jasa (Rp)
                                                    </label>
                                                    <input id="jasa_{{ $i }}" name="jasa[]"
                                                        type="number" min="0" placeholder="E.g: 50000"
                                                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:placeholder-neutral-500 dark:focus:border-indigo-500">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <!-- Foto Speedometer -->
                    <div class="hs-accordion active rounded-2xl border border-slate-200/80 overflow-hidden dark:border-neutral-700/80"
                        id="hs-basic-nested-heading-two">
                        <button type="button"
                            class="hs-accordion-toggle hs-accordion-active:text-indigo-600 dark:hs-accordion-active:text-indigo-400 px-4 py-3 flex items-center justify-between gap-x-3 w-full text-sm font-semibold text-start bg-slate-50/70 text-slate-800 hover:bg-slate-100/70 focus:outline-hidden dark:bg-neutral-800/60 dark:text-neutral-200 dark:hover:bg-neutral-800 transition-colors"
                            aria-expanded="true" aria-controls="hs-basic-nested-collapse-two">
                            <span class="inline-flex items-center gap-2.5">
                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                                Foto Speedometer
                            </span>
                            <span class="text-[11px] font-normal text-slate-500 dark:text-neutral-400">
                                URL gambar &amp; keterangan warna/varian
                            </span>
                        </button>
                        <div id="hs-basic-nested-collapse-two"
                            class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                            role="region" aria-labelledby="hs-basic-nested-heading-two">
                            <div class="p-4 space-y-3">
                                <button id="add_foto_speedometer" type="button"
                                    class="py-1.5 px-3 inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold rounded-xl bg-sky-50 border border-dashed border-sky-300 text-sky-700 hover:bg-sky-100 focus:outline-hidden dark:bg-sky-500/10 dark:border-sky-500/40 dark:text-sky-300 dark:hover:bg-sky-500/20 transition-colors">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14"></path>
                                        <path d="M12 5v14"></path>
                                    </svg>
                                    Tambah Foto Speedometer
                                </button>
                                <div id="image_input_container" class="space-y-2.5"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Body -->

            <!-- Footer -->
            <div
                class="flex justify-end items-center gap-x-2.5 py-3.5 px-5 bg-slate-50/70 border-t border-slate-200/80 dark:bg-neutral-900/60 dark:border-neutral-800">
                <button type="button"
                    class="py-2 px-4 inline-flex cursor-pointer items-center gap-x-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors"
                    data-hs-overlay="#hs-large-modal">
                    Batal
                </button>
                <button id="submit" type="button"
                    class="py-2 px-4 inline-flex cursor-pointer items-center gap-x-2 text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/40 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                    Simpan Perubahan
                </button>
            </div>
            <!-- End Footer -->
        </div>
    </div>
</div>
