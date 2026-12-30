<div id="hs-large-modal"
    class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none"
    role="dialog" tabindex="-1" aria-labelledby="hs-large-modal-label">
    <div
        class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-2xl sm:w-full m-3 sm:mx-auto">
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
                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="hs-large-modal-label" class="text-base font-bold text-slate-900 dark:text-white">
                            Upload Excel Cek KPB
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-neutral-400">
                            Pilih atau seret satu atau beberapa file Excel (.xls, .xlsx)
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

            <!-- Body -->
            <div class="p-5 overflow-y-auto">
                <div class="mb-4 flex items-center gap-2 rounded-xl border border-emerald-200/70 bg-emerald-50/70 px-3.5 py-2.5 text-xs text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                    <svg class="size-4 shrink-0 text-emerald-600 dark:text-emerald-400" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                    <span>
                        Belum punya format?
                        <a class="font-semibold underline underline-offset-2 hover:text-emerald-900 dark:hover:text-emerald-200"
                            href="#">Download sample Excel template</a>
                    </span>
                </div>

                <!-- Drag 'n Drop -->
                <div id="dropzone-cek-kpb"
                    class="group p-10 flex flex-col justify-center items-center bg-slate-50/70 border-2 border-dashed border-slate-300 rounded-2xl transition-colors hover:border-indigo-400 hover:bg-indigo-50/40 dark:bg-neutral-800/60 dark:border-neutral-600 dark:hover:border-indigo-500 dark:hover:bg-indigo-500/10">
                    <div class="text-center">
                        <div
                            class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-white text-indigo-600 shadow-sm border border-slate-200/80 transition-transform duration-200 group-hover:scale-105 dark:bg-neutral-800 dark:border-neutral-700 dark:text-indigo-400">
                            <svg class="size-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
                            </svg>
                        </div>

                        <div class="flex flex-wrap justify-center text-sm text-slate-600 dark:text-neutral-300">
                            <span class="pe-1 font-medium text-slate-800 dark:text-white">
                                Seret &amp; lepas file Excel di sini atau
                            </span>
                            <label for="hs-pro-eipb"
                                class="relative cursor-pointer font-semibold text-indigo-600 hover:text-indigo-700 underline underline-offset-2 focus-within:outline-hidden dark:text-indigo-400 dark:hover:text-indigo-300">
                                <span>pilih file</span>
                                <input id="hs-pro-eipb" type="file" class="sr-only" name="excels[]" accept=".xls,.xlsx" multiple>
                            </label>
                        </div>

                        <p class="mt-1.5 text-xs text-slate-400 dark:text-neutral-500">
                            Mendukung format <span class="font-semibold text-slate-600 dark:text-neutral-300">.xls</span> &amp; <span class="font-semibold text-slate-600 dark:text-neutral-300">.xlsx</span> (bisa multi-file)
                        </p>
                    </div>
                </div>

                <!-- Preview File -->
                <div id="file-preview" class="mt-4 space-y-2"></div>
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
                <button type="button" id="checkKpbSubmit"
                    class="py-2 px-4 inline-flex cursor-pointer items-center gap-x-2 text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/40 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                    Mulai Cek
                </button>
            </div>
            <!-- End Footer -->
        </div>
    </div>
</div>
