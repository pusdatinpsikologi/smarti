<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use App\Services\ProjectServices;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    private $projectService;

    public $list_of_project;
    public $tab;
    public $tabSelected;

    #[Url(as: 'q')]
    public $query_params;

    public function boot(ProjectServices $projectService)
    {
        $this->projectService = $projectService;
    }

    public function mount()
    {
        $this->list_of_project = $this->projectService->getAllProjects();

        $this->total_active_project = count($this->list_of_project);
        $this->tab = [
            (object) [
                'key' => 'all',
                'label' => __('Semua Tes'),
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'active',
                'label' => __('Aktif'),
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => count($this->list_of_project),
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
    }

    #[On('search something')]
    function search(string $query)
    {
        $this->query_params = $query;
        $this->list_of_project = $this->projectService->getAllProjects($this->query_params);

        if ($this->tabSelected === 'active') {
            $this->tab[1]->total_data = count($this->list_of_project);
        }
    }

    #[On('changeTab')]
    public function changeTab($tab)
    {
        Session::put('tab-selected', $tab);
        $this->tabSelected = $tab;

        if ($this->tabSelected === 'active') {
            $this->list_of_project = $this->projectService->getAllProjects(null, 'activated');
        }
    }

    public function goToDetail($id)
    {
        $this->redirectRoute('projects/{id}/detail', $id, navigate: true);
    }

    public function goToProjectCreationPage()
    {
        $this->redirectRoute('projects/add', navigate: true);
    }
}; ?>

<div class="flex w-full flex-col gap-y-10 overflow-y-auto pb-8 pl-8 pr-8">
    <hgroup>
        <h2 class="py-8 font-quicksand text-3xl font-bold">Proyek</h2>
        <div class="flex items-center justify-center">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </div>
    </hgroup>

    <main class="flex flex-col gap-[30px]">
        <livewire:components.search placeholder="{{ __('Cari Proyek') }}" />
        @if (count($this->list_of_project) == 0)
            <div class="flex h-full items-center justify-center">
                <x-flex-empty-data-ui
                    :message="'Anda belum memiliki Paket Tes Psikologi'"
                    :icon="'frown-box'"
                    :btnMsg="'Buat Paket Tes Baru'"
                    :btnLink="'/projects/add'"
                />
            </div>
        @endif

        @if (count($this->list_of_project) > 0)
            <div class="relative flex w-full flex-1 flex-wrap gap-x-[30px] gap-y-[30px]">
                @foreach ($this->list_of_project as $project)
                    <div
                        class="flex h-[356px] w-[316px] shrink-0 flex-col overflow-hidden rounded-xl border bg-white"
                        wire:key="{{ $project->id }}"
                    >
                        <div
                            class="w-ful h-[225px] bg-cover bg-top bg-no-repeat"
                            style="
                                background-image: url('{{ $project->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}');
                            "
                        ></div>
                        <div class="flex flex-1 flex-col px-5 py-3">
                            <div class="text-xs font-normal text-secondary-gray">
                                <h3 class="text-lg font-semibold text-[#1F2937]">{{ $project->name }}</h3>
                                <p class="text-sm">
                                    {{ $project->code }}
                                </p>
                                @if ($project->target_type === 'single')
                                    @foreach ($project->company as $company)
                                        <p wire:key="{{ $company->id }}" class="text-sm">{{ $company->name }}</p>
                                    @endforeach
                                @endif

                                @if ($project->target_type === 'all')
                                    <p>Semua Klien</p>
                                @endif
                            </div>
                            <div
                                class="mt-[16px] flex h-[46px] cursor-pointer gap-x-[10px] text-blue-ui"
                                wire:click="goToDetail('{{ $project->id }}')"
                            >
                                <span
                                    class="transition-300 flex flex-1 items-center justify-center rounded-lg border border-blue-ui px-3 py-2 text-[15px] text-sm font-semibold hover:bg-blue-200"
                                >
                                    {{ __('Detail Proyek') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if (count($this->list_of_project) < 3)
                    <div
                        class="flex h-[356px] w-[315px] shrink-0 flex-col items-center justify-center rounded-lg border bg-radial-gradient-sky py-5"
                    >
                        <x-icon-open-box />
                        <div class="flex flex-1 items-end">
                            <x-buttons.primary-button
                                class="transition-300 bg-blue-ui px-4 py-3 text-sm text-white hover:bg-slightly-dark-blue-ui"
                                wire:click="goToProjectCreationPage"
                            >
                                {{ __('Buat Proyek Baru') }}
                            </x-buttons.primary-button>
                        </div>
                    </div>
                @endif
            </div>

            @if (count($this->list_of_project) >= 3)
                <livewire:components.chat-drawer />

                <div
                    @class([
                        'fixed right-5',
                        'bottom-5' => auth()
                            ->user()
                            ->hasRole(['Super Admin', 'Admin', 'Staff']),
                        'bottom-10' => auth()
                            ->user()
                            ->hasRole(['Practitioner']),
                    ])
                >
                    <x-buttons.primary-button
                        class="transition-300 bg-blue-ui px-4 py-3 text-sm text-white hover:bg-slightly-dark-blue-ui"
                        wire:click="goToProjectCreationPage"
                    >
                        {{ __('Buat Proyek Baru') }}
                    </x-buttons.primary-button>
                </div>
            @endif
        @endif
    </main>
</div>
