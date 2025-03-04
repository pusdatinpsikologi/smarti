<div class="space-y-5 pb-[100px] pr-[50px]">
    <div class="mt-10 flex w-full gap-x-10">
        <div class="w-[316px]">
            <div class="flex w-full items-end justify-between">
                <div class="flex">
                    <x-icon-briefcase class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                    <p class="text-sm text-[#1F2937]">{{ __('Proyek Terbaru') }}</p>
                </div>
                <span
                    class="cursor-pointer text-[13px] text-blue-ui underline hover:font-medium"
                    wire:click="goToProject"
                >
                    {{ __('Lihat Semua Proyek') }}
                </span>
            </div>

            @if ($this->latest_project !== null)
                <div class="mt-5 flex w-[316px] flex-col overflow-hidden rounded-xl">
                    <div class="h-[200px] w-full overflow-hidden rounded-xl">
                        <img
                            src="{{ $this->latest_project->thumbnail === null || $this->latest_project->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $this->latest_project->thumbnail }}"
                            alt="thumbnail test"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <div class="flex flex-1 flex-col gap-y-[16px] overflow-hidden">
                        <div class="mt-5">
                            <h1 class="text-base font-semibold">
                                {{ $this->latest_project->name }}
                            </h1>
                            <p class="mt-[10px] text-sm font-normal text-secondary-gray">
                                {{ $this->latest_project->code }}
                            </p>
                            @if ($this->latest_project->target_type === 'all')
                                <p class="mt-[10px] text-sm font-normal text-secondary-gray">
                                    {{ __('Semua Klien') }}
                                </p>
                            @endif

                            @if ($this->latest_project->target_type === 'single')
                                @foreach ($latest_project->company as $company)
                                    <p class="text-sm text-secondary-gray" wire:key="{{ $company->id }}">
                                        {{ $company->name }}
                                    </p>
                                @endforeach
                            @endif
                        </div>

                        <div class="h-[1px] w-full bg-gray-200"></div>

                        <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                            <x-buttons.primary-button
                                type="button"
                                wire:click="goToProjectDetail('{{ $latest_project->id }}')"
                                class="whitespace-nowrap rounded-md border-none bg-sky-100 px-4 py-3 text-[15px] font-semibold text-blue-ui"
                            >
                                {{ __('Detail Proyek') }}
                            </x-buttons.primary-button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="flex-1">
            <div class="flex w-full items-end justify-between">
                <div class="flex">
                    <x-icon-bar-chart-3 class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                    <p class="text-sm text-[#1F2937]">{{ __('Statistik') }}</p>
                </div>
            </div>
            <div class="mt-5 flex h-[250px] w-full gap-x-[30px]">
                <div class="flex-1 rounded-lg border border-[#E4F2FF] bg-[#F2F8FD] py-[30px]">
                    <div class="flex w-full gap-x-[30px] px-[22px]">
                        <div
                            class="h-[100px] w-[100px]"
                            x-data="{ chart: null }"
                            x-init="
                                chart = new Chart(document.getElementById('myChart').getContext('2d'), {
                                    type: 'doughnut',
                                    data: {
                                        datasets: [
                                            {
                                                data: $wire.transactionChartData,
                                                backgroundColor: ['#14B8A6', '#6B7280'],
                                                borderWidth: 0,
                                            },
                                        ],
                                    },
                                })
                            "
                        >
                            <canvas id="myChart" width="100" height="100"></canvas>
                        </div>
                        <div class="flex flex-col">
                            <div class="">
                                <p class="text-xs text-secondary-gray">{{ __('Tagihan Lunas') }}</p>
                                <p class="text-lg font-semibold text-[#14B8A6]">
                                    @currency($this->paid_bills)
                                </p>
                            </div>
                            <div class="mt-5">
                                <p class="text-xs text-secondary-gray">{{ __('Tagihan Belum Lunas') }}</p>
                                <p class="text-lg font-semibold">@currency($this->unpaid_bills)</p>
                            </div>
                        </div>
                    </div>
                    <hr class="mx-[30px] my-5" />
                    <div class="flex w-full flex-col items-center">
                        <p class="text-xs text-secondary-gray">{{ __('Total Transaksi') }}</p>
                        <p class="text-2xl font-semibold text-blue-ui">
                            @currency($total_bills)
                        </p>
                    </div>
                </div>
                <div class="flex-1 rounded-lg border border-[#E4F2FF] bg-[#F2F8FD] py-5 pl-[10px]">
                    <div
                        class="thin-scrollbar h-full w-full overflow-hidden"
                        x-data="{ chart: null }"
                        x-init="
                            chart = new Chart(document.getElementById('barChart').getContext('2d'), {
                                type: 'bar',
                                data: {
                                    labels: ['B2B User', 'B2C User', '{{ __('Praktisi') }}'],
                                    datasets: [
                                        {
                                            data: $wire.usersData,
                                            backgroundColor: ['#F3D400', '#6B7280', '#1982D2'],
                                            borderWidth: 0,
                                            barThickness: 30,
                                            categoryPercentage: 0.1,
                                        },
                                    ],
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                stepSize: 20,
                                                padding: 15,
                                            },
                                            border: {
                                                display: false, // Menghilangkan garis dekat angka di sumbu Y
                                            },
                                        },
                                        x: {
                                            offset: true,
                                            grid: {
                                                display: false,
                                                offset: true,
                                            },
                                        },
                                    },
                                },
                            })
                        "
                    >
                        <canvas id="barChart" class="h-full w-full"></canvas>
                    </div>
                </div>
            </div>
            <div class="mt-[50px] flex h-[100px] w-full">
                <div class="flex grow flex-col items-center justify-center">
                    <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">
                        {{ $total_projects }}
                    </h1>
                    <p class="text-sm font-medium tracking-wider">{{ __('Total Proyek') }}</p>
                </div>
                <div class="flex grow flex-col items-center justify-center">
                    <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">
                        {{ $total_tests }}
                    </h1>
                    <p class="text-sm font-medium tracking-wider">{{ __('Total Tes') }}</p>
                </div>
                <div class="flex grow flex-col items-center justify-center">
                    <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">
                        {{ $total_client }}
                    </h1>
                    <p class="text-sm font-medium tracking-wider">{{ __('Total Klien') }}</p>
                </div>
            </div>
        </div>
    </div>
    <hr />
    {{-- tes favorit --}}
    <div class="mt-[10px] flex w-full items-end justify-between">
        <div class="flex items-center">
            <x-icon-bar-chart-3 class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
            <p class="text-sm text-[#1F2937]">{{ __('Tes Favorit') }}</p>
        </div>
        <span class="cursor-pointer text-sm text-blue-ui underline hover:font-medium" wire:click="goToTestMonitoring">
            {{ __('Lihat Semua Tes') }}
        </span>
    </div>

    @if (! empty($favorite_test))
        <div class="flex h-auto w-full flex-wrap gap-y-6 font-inter">
            <div class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter">
                @foreach ($favorite_test as $favorite_test)
                    <div
                        class="flex w-[320px] flex-col overflow-hidden rounded-lg border bg-white"
                        wire:key="{{ $favorite_test->id }}"
                    >
                        <div class="h-[200px] w-full">
                            <img
                                src="{{ $favorite_test->thumbnail }}"
                                alt="thumbnail test"
                                class="h-full w-full object-cover"
                            />
                        </div>

                        <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                            <div class="flex justify-between">
                                <h1 class="text-base font-semibold">
                                    {{ $favorite_test->name }}
                                </h1>
                            </div>

                            <hr />
                            <p class="text-sm font-normal">
                                {{ substr($favorite_test->description, 0, 100) }}
                            </p>

                            <div class="h-[1px] w-full bg-gray-200"></div>

                            <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                                <x-buttons.primary-button
                                    type="button"
                                    wire:click="goToTestMonitoring"
                                    class="whitespace-nowrap rounded-md border-none bg-sky-100 px-4 py-3 text-[15px] font-semibold text-blue-ui"
                                >
                                    {{ __('Detail Tes') }}
                                </x-buttons.primary-button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if (empty($favorite_test))
        <div
            class="flex h-[450px] w-[316px] flex-col items-center justify-between overflow-hidden rounded-xl border bg-radial-gradient-sky p-7"
        >
            <x-icon-header-ui class="h-[38px] w-[118px] self-start text-[#1982D2]" />
            <x-icon-hero-profile class="h-[213px] w-[213px]" />
            <a href="/monitoring" wire:navigate>
                <x-buttons.primary-button
                    type="button"
                    :disabled="false"
                    class="block min-h-10 w-[246px] bg-blue-ui py-3 text-[14px] text-white"
                >
                    {{ __('Lihat Monitoring Tes') }}
                </x-buttons.primary-button>
            </a>
        </div>
    @endif

    {{-- feedback --}}
    <hr />
    <div class="mt-[10px] flex w-full items-end justify-between">
        <div class="flex items-center">
            <x-icon-messages-square class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
            <p class="text-sm text-[#1F2937]">Feedback</p>
        </div>
        <span class="cursor-pointer text-sm text-blue-ui underline hover:font-medium" wire:click="goToTestMonitoring">
            {{ __('Lihat Semua Tes') }}
        </span>
    </div>

    <div class="flex h-[100px] w-full justify-center gap-x-[60px]">
        <div class="flex flex-col items-center justify-center">
            <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">
                {{ $total_respondents }}
            </h1>
            <p class="text-sm font-medium tracking-wider">{{ __('Total Responden') }}</p>
        </div>
        <div class="flex flex-col items-center justify-center">
            <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">
                {{ $total_participants }}
            </h1>
            <p class="text-sm font-medium tracking-wider">{{ __('Total Peserta') }}</p>
        </div>
    </div>
    @foreach ($this->feedbackList as $item)
        <div class="w-full">
            <div class="flex w-full justify-between">
                <p class="text-sm text-[#1F2937]">{{ $item->title }}</p>
                <p class="text-sm font-medium text-[#1F2937]">{{ $item->percentage }}%</p>
            </div>
            <div class="mt-[10px] h-[10px] w-full overflow-hidden rounded-full bg-medium-gray">
                <div
                    class="h-full rounded-full bg-blue-ui"
                    style="width: {{ $item->percentage == 0 ? 0 . 'px' : $item->percentage . '%' }}"
                ></div>
            </div>
        </div>
    @endforeach
</div>
