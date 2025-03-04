<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use App\Services\ProjectServices;
use App\Services\DateService;

new #[Layout('layouts.app')] class extends Component {
    private $projectService;
    private $dateService;

    #[Locked]
    public $projectID;
    public $project;
    public $breadcrumbs;
    public $project_name;
    public $mapped_companies;
    public $mapped_pic_name;
    public $mapped_pic_phone_number;

    public $mapped_project_manager;
    public $mapped_psychology_user;
    public $mapped_supervisor;
    public $mapped_support;

    public $isDeleteModalOpen = false;

    public function boot(ProjectServices $projectService)
    {
        $this->projectService = $projectService;
        $this->dateService = new DateService();
    }

    public function mount($id)
    {
        $this->projectID = $id;
        $this->project = $this->projectService->getProjectById($id);
        $this->project_name = $this->project->name;

        $this->mapped_companies = implode(
            ', ',
            array_map(fn ($company) => $company->name, $this->project->list_of_company),
        );

        $this->mapped_pic_name = implode(
            ', ',
            array_map(fn ($company) => $company->pic_name, $this->project->list_of_company),
        );

        $this->mapped_pic_phone_number = implode(
            ', ',
            array_map(fn ($company) => $company->phone_number, $this->project->list_of_company),
        );

        $this->breadcrumbs = [
            (object) [
                'name' => 'Proyek',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->mapped_project_manager = $this->getProjectManager($this->project->list_of_project_manager);
        $this->mapped_psychology_user = $this->getPsychologyUser($this->project->list_of_psychology_user);
        $this->mapped_supervisor = $this->getSupervisor($this->project->list_of_supervisor);
        $this->mapped_support = $this->getSupport($this->project->list_of_support);
    }

    public function getProjectManager($list_of_project_manager)
    {
        if (! empty($this->project->list_of_project_manager)) {
            $mapped_project_manager = implode(
                ', ',
                array_map(fn ($project_manager) => $project_manager->name, $this->project->list_of_project_manager),
            );
            return $mapped_project_manager;
        }
        return '-';
    }

    public function getPsychologyUser($list_of_psychology_user)
    {
        if (! empty($this->project->list_of_psychology_user)) {
            $mapped_psychology_user = implode(
                ', ',
                array_map(fn ($psychology_user) => $psychology_user->name, $this->project->list_of_psychology_user),
            );
            return $mapped_psychology_user;
        }
        return '-';
    }

    public function getSupervisor($list_of_supervisor)
    {
        if (! empty($this->project->list_of_supervisor)) {
            $mapped_supervisor = implode(
                ', ',
                array_map(fn ($supervisor) => $supervisor->name, $this->project->list_of_supervisor),
            );
            return $mapped_supervisor;
        }
        return '-';
    }

    public function getSupport($list_of_support)
    {
        if (! empty($this->project->list_of_support)) {
            $mapped_support = implode(', ', array_map(fn ($support) => $support->name, $this->project->list_of_support));
            return $mapped_support;
        }
        return '-';
    }

    public function getScheduledTest($date, $start_time, $end_time)
    {
        $date = $this->dateService->getFormattedDates($date);
        $time = $this->dateService->getFormattedTimes($start_time, $end_time);
        return $date . ' ' . $time;
    }

    public function showModalDelete()
    {
        $this->isDeleteModalOpen = true;
    }

    #[On('delete')]
    public function deleteProject($title, $data, $close)
    {
        if (! $close) {
            $this->projectService->deleteProjectById($this->projectID);
            $this->dispatch('show-toast-error', title: __('Hapus Proyek'), description: __('Proyek berhasil dihapus'));
            $this->dispatch('delete project success');
        }
        $this->isDeleteModalOpen = false;
    }

    public function goToEditPage()
    {
        $this->redirectRoute('projects/{id}/edit', $this->projectID, navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('projects', navigate: true);
    }
};
?>

<div
    class="flex h-screen w-full flex-col overflow-y-auto pb-10 pl-8 pr-[38px] pt-10"
    x-data="{ isTestDropdownOpen: false, isWarningDropdownOpen: true }"
>
    <x-toast-error />

    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <p class="mt-[10px] font-quicksand text-3xl font-bold">{{ $this->project_name }}</p>

    <div class="mt-[26px] flex w-full gap-x-[30px]">
        <div
            class="h-[200px] w-[316px] overflow-hidden rounded-lg bg-cover bg-center"
            style="
                background-image: url('{{ $this->project->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}');
            "
        ></div>

        <div class="flex-1">
            <div class="flex items-center gap-x-4">
                <p class="text-sm font-medium text-[#1F2937]">{{ __('Klien') }}</p>
                <span class="h-[1px] w-full bg-soft-grey"></span>
            </div>
            <div class="mt-[16px] flex items-center gap-x-2">
                <x-icon-badge-check class="h-5 w-5" />
                <p class="text-[15px] font-medium text-[#1F2937]">ID : {{ $this->project->code }}</p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-building-2 class="h-5 w-5" />
                <p class="text-[15px] font-medium text-[#1F2937]">
                    {{ $this->project->target_type === 'single' ? $this->mapped_companies : __('Semua Klien') }}
                </p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-user class="h-5 w-5" />
                <p class="text-[15px] font-medium text-[#1F2937]">
                    {{ $this->project->target_type === 'single' ? $this->mapped_pic_name : '-' }}
                </p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-smartphone class="h-5 w-5" />
                <p class="text-[15px] font-medium text-[#1F2937]">
                    {{ $this->project->target_type === 'single' ? $this->mapped_pic_phone_number : '-' }}
                </p>
            </div>
        </div>

        @if ($this->project->permission === 'edit-project')
            <div class="flex w-fit flex-col items-center justify-center gap-y-4">
                <button
                    wire:click="showModalDelete"
                    class="transition-300 flex items-center justify-center gap-x-[10px] rounded-lg border border-tertiary-red bg-transparent px-3 py-3 text-[15px] font-medium text-tertiary-red hover:bg-red-200"
                >
                    <x-icon-trash-2 class="text-tertiary-red" />
                    {{ __('Hapus Proyek') }}
                </button>
                <button
                    wire:click="goToEditPage"
                    class="transition-300 flex w-full items-center justify-center gap-x-[10px] rounded-lg border border-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                >
                    <x-icon-pencil-line class="h-5 w-5 text-blue-ui" />
                    {{ __('Ubah Proyek') }}
                </button>
            </div>
        @endif
    </div>
    <div class="mt-[30px] w-full">
        <div class="mb-4 flex w-full items-center gap-x-4">
            <p class="whitespace-nowrap text-sm font-medium text-[#1F2937]">{{ __('Staff Bertugas') }}</p>
            <span class="h-[1px] w-full bg-soft-grey"></span>
        </div>
        <div class="grid grid-cols-12 gap-x-4">
            <div class="col-span-3 flex items-center gap-2">
                <x-icon-user class="h-5 w-5" />
                <div>
                    <span class="text-sm text-secondary-gray">{{ __('Manager Proyek') }}</span>
                    <p class="text-[13px] font-medium text-black-ui">{{ $this->mapped_project_manager }}</p>
                </div>
            </div>
            <div class="col-span-3 flex items-center gap-2">
                <x-icon-user class="h-5 w-5" />
                <div>
                    <span class="text-sm text-secondary-gray">{{ __('Supervisor') }}</span>
                    <p class="text-[13px] font-medium text-black-ui">{{ $this->mapped_supervisor }}</p>
                </div>
            </div>
            <div class="col-span-3 flex items-center gap-2">
                <x-icon-user class="h-5 w-5" />
                <div>
                    <span class="text-sm text-secondary-gray">{{ __('Psikolog') }}</span>
                    <p class="text-[13px] font-medium text-black-ui">{{ $this->mapped_psychology_user }}</p>
                </div>
            </div>
            <div class="col-span-3 flex items-center gap-2">
                <x-icon-user class="h-5 w-5" />
                <div>
                    <span class="text-sm text-secondary-gray">{{ __('Support') }}</span>
                    <p class="text-[13px] font-medium text-black-ui">{{ $this->mapped_support }}</p>
                </div>
            </div>
        </div>
    </div>
    <table class="mt-[30px] min-w-full text-[15px] font-medium">
        <x-tables.table-header>
            <th class="min-w-[110px] py-4 pl-5 text-start text-secondary-gray">{{ __('Kode Tes') }}</th>
            <th class="min-w-[283px] max-w-fit pl-4 text-start text-secondary-gray">{{ __('Nama Tes') }}</th>
            <th class="min-w-[140px] pl-4 text-start text-secondary-gray">{{ __('Harga') }}</th>
            <th class="min-w-[100px] pl-4 text-start text-secondary-gray">Shift</th>
            <th class="min-w-[100px] pl-4 text-start text-secondary-gray">{{ __('Jadwal Tes') }}</th>
            <th class="min-w-[100px] pl-4 text-start text-secondary-gray">{{ __('Status') }}</th>
        </x-tables.table-header>

        <x-tables.table-body>
            @foreach ($this->project->list_of_scheduled_test as $scheduled_test)
                <tr class="border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                    <td class="px-4 py-4">{{ $scheduled_test->code }}</td>
                    <td class="px-4 py-2">{{ $scheduled_test->title }}</td>
                    <td class="px-4 py-2">@currency($scheduled_test->price)</td>
                    <td class="px-4 py-2">{{ $scheduled_test->shift }}</td>

                    <td class="px-4 py-2">
                        {{ $this->getScheduledTest($scheduled_test->start_time, $scheduled_test->start_time, $scheduled_test->end_time) }}
                    </td>
                    <td
                        @class([
                            'px-4 py-2 font-semibold',
                            'text-tertiary-green' => $scheduled_test->status === 'activated',
                            'text-tertiary-red' => $scheduled_test->status === 'deactivated',
                        ])
                    >
                        {{ $scheduled_test->status === 'activated' ? __('Aktif') : __('Tidak Aktif') }}
                    </td>
                </tr>
            @endforeach
        </x-tables.table-body>
    </table>

    @if ($this->isDeleteModalOpen)
        <livewire:components.delete-modal :title="'Proyek'" :message="$project_name" />
    @endif

    <livewire:components.chat-drawer />
</div>

@script
    <script>
        Livewire.on('delete project success', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 3000);
        });
    </script>
@endscript
