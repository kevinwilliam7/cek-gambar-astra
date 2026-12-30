<div id="hs-task-created-alert"
    class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto" role="dialog"
    tabindex="-1" aria-labelledby="hs-task-created-alert-label">
    <div
        class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-md sm:w-full m-3 sm:mx-auto">
        <div
            class="relative flex flex-col bg-white border border-slate-200/80 shadow-2xl rounded-2xl dark:bg-neutral-900 dark:border-neutral-700/80">
            <div class="absolute top-3 end-3">
                <button type="button"
                    class="size-8 inline-flex cursor-pointer justify-center items-center rounded-full border border-transparent bg-slate-100 text-slate-600 hover:bg-slate-200 focus:outline-hidden focus:bg-slate-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-300 transition-colors"
                    aria-label="Close" data-hs-overlay="#hs-task-created-alert">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 sm:p-8 text-center overflow-y-auto">
                <!-- Icon -->
                <div id="hs-task-created-alert-icon">
                    <span
                        class="mb-4 inline-flex justify-center items-center size-12 rounded-full border-4 border-emerald-50 bg-emerald-100 text-emerald-500 dark:bg-emerald-500/15 dark:border-emerald-500/20 dark:text-emerald-400">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M11.251.068a.5.5 0 0 1 .227.58L9.677 6.5H13a.5.5 0 0 1 .364.843l-8 8.5a.5.5 0 0 1-.842-.49L6.323 9.5H3a.5.5 0 0 1-.364-.843l8-8.5a.5.5 0 0 1 .615-.09z" />
                        </svg>
                    </span>
                </div>
                <!-- End Icon -->

                <h3 id="hs-task-created-alert-label" class="mb-2 text-lg font-bold text-slate-900 dark:text-white">
                    Task successfully created!
                </h3>
                <p id="hs-task-created-alert-content" class="text-sm text-slate-500 dark:text-neutral-400">
                    File anda berhasil diunggah dan sedang diproses.
                </p>

                <div class="mt-6 flex justify-center">
                    <button type="button"
                        class="py-2 px-6 inline-flex cursor-pointer items-center justify-center text-xs font-semibold rounded-xl border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/40 transition-colors"
                        data-hs-overlay="#hs-task-created-alert">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
