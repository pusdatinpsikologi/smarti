<div id="hs-file-upload"
    data-hs-file-upload='{
    "url": "/upload",
    "extensions": {
      "default": {
        "class": "shrink-0 size-5"
      },
      "xls": {
        "class": "shrink-0 size-5"
      },
      "zip": {
        "class": "shrink-0 size-5"
      },
      "csv": {
        "icon": "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4\"/><path d=\"M14 2v4a2 2 0 0 0 2 2h4\"/><path d=\"m5 12-3 3 3 3\"/><path d=\"m9 18 3-3-3-3\"/></svg>",
        "class": "shrink-0 size-5"
      }
    }
  }'>
    <template data-hs-file-upload-preview="">
        <div
            class="rounded-xl border border-solid border-gray-300 bg-white p-3 dark:border-neutral-600 dark:bg-neutral-800">
            <div class="mb-2 flex items-center justify-between">
                <div class="flex items-center gap-x-3">
                    <span
                        class="size-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 dark:border-neutral-700 dark:text-neutral-500"
                        data-hs-file-upload-file-icon="">
                        <img class="hidden rounded-lg" data-dz-thumbnail="">
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">
                            <span class="inline-block max-w-[300px] truncate align-bottom"
                                data-hs-file-upload-file-name=""></span>.<span data-hs-file-upload-file-ext=""></span>
                        </p>
                        <p class="text-xs text-gray-500 dark:text-neutral-500" data-hs-file-upload-file-size=""></p>
                    </div>
                </div>
                <div class="inline-flex items-center gap-x-2">
                    <button type="button"
                        class="text-gray-500 hover:text-gray-800 focus:text-gray-800 focus:outline-none dark:text-neutral-500 dark:hover:text-neutral-200 dark:focus:text-neutral-200"
                        data-hs-file-upload-remove="">
                        <svg width="70" height="52" viewBox="0 0 70 52" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6.05172 8.74549L17.2131 6.88525V40.7377L12.3018 41.7717C9.01306 42.464 5.79705 40.3203 5.17081 37.0184L1.14319 15.7819C0.515988 12.4748 2.73148 9.29886 6.05172 8.74549Z"
                                stroke="#2563EB" stroke-width="2" />
                            <path
                                d="M63.9483 8.74549L52.7869 6.88525V40.7377L57.6982 41.7717C60.9869 42.464 64.203 40.3203 64.8292 37.0184L68.8568 15.7819C69.484 12.4748 67.2685 9.29886 63.9483 8.74549Z"
                                stroke="#2563EB" stroke-width="2" />
                            <g filter="url(#filter0_dd_393_3808)">
                                <rect x="17.0654" y="1" width="35.8689" height="42.7541" rx="5" stroke="#2563EB"
                                    stroke-width="2" shape-rendering="crispEdges" />
                            </g>
                            <path
                                d="M47.9343 43.7541H22.0654C19.304 43.7541 17.0654 41.5155 17.0654 38.7541L17.0654 35.293L29.4722 22.1452L38.9824 33.0891C39.7831 34.0105 41.2153 34.0059 42.01 33.0794L47.2455 26.9765L52.9343 33.0979V38.7541C52.9343 41.5155 50.6957 43.7541 47.9343 43.7541Z"
                                fill="#EFF6FF" stroke="#2563EB" stroke-width="2" />
                            <circle cx="39.5897" cy="14.3442" r="4.16393" fill="#EFF6FF" stroke="#2563EB"
                                stroke-width="2" />
                            <defs>
                                <filter id="filter0_dd_393_3808" x="13.0654" y="0" width="43.8691" height="51.7542"
                                    filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                        values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dy="2" />
                                    <feGaussianBlur stdDeviation="1" />
                                    <feComposite in2="hardAlpha" operator="out" />
                                    <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                    <feBlend mode="normal" in2="BackgroundImageFix"
                                        result="effect1_dropShadow_393_3808" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                        values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dy="4" />
                                    <feGaussianBlur stdDeviation="1.5" />
                                    <feComposite in2="hardAlpha" operator="out" />
                                    <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.07 0" />
                                    <feBlend mode="normal" in2="effect1_dropShadow_393_3808"
                                        result="effect2_dropShadow_393_3808" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_393_3808"
                                        result="shape" />
                                </filter>
                            </defs>
                        </svg>

                    </button>
                </div>
            </div>

            <div class="flex items-center gap-x-3 whitespace-nowrap">
                <div class="flex h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-neutral-700"
                    role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                    data-hs-file-upload-progress-bar="">
                    <div class="hs-file-upload-complete:bg-green-600 flex flex-col justify-center overflow-hidden whitespace-nowrap rounded-full bg-blue-600 text-center text-xs text-white transition-all duration-500 dark:bg-blue-500"
                        style="width: 0" data-hs-file-upload-progress-bar-pane=""></div>
                </div>
                <div class="w-10 text-end">
                    <span class="text-sm text-gray-800 dark:text-white">
                        <span data-hs-file-upload-progress-bar-value="">0</span>%
                    </span>
                </div>
            </div>
        </div>
    </template>

    <div class="flex cursor-pointer justify-center rounded-xl border border-dashed border-gray-300 bg-white p-12 dark:border-neutral-600 dark:bg-neutral-800"
        data-hs-file-upload-trigger="">
        <div class="text-center">
            <svg class="mx-auto w-16 text-gray-400 dark:text-neutral-400" width="70" height="46"
                viewBox="0 0 70 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M6.05172 9.36853L17.2131 7.5083V41.3608L12.3018 42.3947C9.01306 43.0871 5.79705 40.9434 5.17081 37.6414L1.14319 16.4049C0.515988 13.0978 2.73148 9.92191 6.05172 9.36853Z"
                    fill="currentColor" stroke="currentColor" stroke-width="2"
                    class="fill-white stroke-gray-400 dark:fill-neutral-800 dark:stroke-neutral-500"></path>
                <path
                    d="M63.9483 9.36853L52.7869 7.5083V41.3608L57.6982 42.3947C60.9869 43.0871 64.203 40.9434 64.8292 37.6414L68.8568 16.4049C69.484 13.0978 67.2685 9.92191 63.9483 9.36853Z"
                    fill="currentColor" stroke="currentColor" stroke-width="2"
                    class="fill-white stroke-gray-400 dark:fill-neutral-800 dark:stroke-neutral-500"></path>
                <rect x="17.0656" y="1.62305" width="35.8689" height="42.7541" rx="5" fill="currentColor"
                    stroke="currentColor" stroke-width="2"
                    class="fill-white stroke-gray-400 dark:fill-neutral-800 dark:stroke-neutral-500"></rect>
                <path
                    d="M47.9344 44.3772H22.0655C19.3041 44.3772 17.0656 42.1386 17.0656 39.3772L17.0656 35.9161L29.4724 22.7682L38.9825 33.7121C39.7832 34.6335 41.2154 34.629 42.0102 33.7025L47.2456 27.5996L52.9344 33.7209V39.3772C52.9344 42.1386 50.6958 44.3772 47.9344 44.3772Z"
                    stroke="currentColor" stroke-width="2" class="stroke-gray-400 dark:stroke-neutral-500"></path>
                <circle cx="39.5902" cy="14.9672" r="4.16393" stroke="currentColor" stroke-width="2"
                    class="stroke-gray-400 dark:stroke-neutral-500"></circle>
            </svg>

            <div class="mt-4 flex flex-wrap justify-center text-sm leading-6 text-gray-600">
                <span class="pe-1 font-medium text-gray-800 dark:text-neutral-200">
                    Drop your file here or
                </span>
                <span
                    class="rounded-lg bg-white font-semibold text-blue-600 decoration-2 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 hover:text-blue-700 hover:underline dark:bg-neutral-800 dark:text-blue-500 dark:hover:text-blue-600">browse</span>
            </div>

            <p class="mt-1 text-xs text-gray-400 dark:text-neutral-400">
                Pick a photo up to 2MB.
            </p>
        </div>
    </div>

    <div class="mt-4 space-y-3 empty:mt-0" data-hs-file-upload-previews=""></div>
</div>
