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
            array_map(fn ($company) => $company->pic_phone_number, $this->project->list_of_company),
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
    }

    public function getScheduledTest($date, $start_time, $end_time)
    {
        $date = $this->dateService->getFormattedDates($date);
        $time = $this->dateService->getFormattedTimes($start_time, $end_time);
        return $date . ' ' . $time;
    }

    public function deleteProject()
    {
        $this->isDeleteModalOpen = true;
    }

    #[On('delete')]
    public function cancelDeleteProject()
    {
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
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <p class="mt-[10px] font-quicksand text-3xl font-bold">{{ $this->project_name }}</p>

    <div class="mt-[26px] flex w-full gap-x-[30px]">
        <div
            class="h-[200px] w-[316px] overflow-hidden rounded-lg bg-cover bg-center"
            style="background-image: url('{{ $this->project->thumbnail }}')"
        ></div>

        <div class="flex-1">
            <div class="flex items-center gap-x-4">
                <p class="text-sm font-medium text-[#1F2937]">Klien</p>
                <span class="h-[1px] w-full bg-soft-grey"></span>
            </div>
            <div class="mt-[16px] flex items-center gap-x-2">
                <x-icon-badge-check class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">ID : {{ $this->project->code }}</p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-building-2 class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">
                    {{ $this->mapped_companies }}
                </p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-user class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">{{ $this->mapped_pic_name }}</p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-smartphone class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">{{ $this->mapped_pic_phone_number }}</p>
            </div>
        </div>
        <div class="flex w-fit flex-col items-center justify-center gap-y-4">
            <button
                wire:click="deleteProject"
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
    </div>
    <div class="mt-[30px] w-full">
        <div class="mb-4 flex w-full items-center gap-x-4">
            <p class="whitespace-nowrap text-sm font-medium text-[#1F2937]">Staff Bertugas</p>
            <span class="h-[1px] w-full bg-soft-grey"></span>
        </div>
        <div class="flex w-full gap-x-[30px]">
            {{--
                @foreach ($this->project->list_of_staff as $staff)
                <div class="flex flex-1 items-center gap-x-2">
                <x-icon-user class="h-4 w-4" />
                <div class="">
                <p class="text-xs text-secondary-gray">{{ $staff->roles[0]->name }}</p>
                <p class="text-sm font-medium text-[#1F2937]">{{ $staff->name }}</p>
                </div>
                </div>
                @endforeach
            --}}
        </div>
    </div>
    <table class="mt-[30px] min-w-full text-[15px] font-medium">
        <x-tables.table-header>
            <th class="min-w-[110px] py-4 pl-5 text-start text-secondary-gray">Kode Tes</th>
            <th class="min-w-[283px] max-w-fit pl-4 text-start text-secondary-gray">Nama Tes</th>
            <th class="min-w-[140px] pl-4 text-start text-secondary-gray">Harga</th>
            <th class="min-w-[100px] pl-4 text-start text-secondary-gray">Shift</th>
            <th class="min-w-[100px] pl-4 text-start text-secondary-gray">Jadwal Tes</th>
            <th class="min-w-[100px] pl-4 text-start text-secondary-gray">Status</th>
        </x-tables.table-header>

        <x-tables.table-body class="">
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
                        {{ $scheduled_test->status === 'activated' ? 'Aktif' : 'Tidak aktif' }}
                    </td>
                </tr>
            @endforeach
        </x-tables.table-body>
    </table>

    @if ($this->isDeleteModalOpen)
        <livewire:components.delete-modal :title="'Proyek'" :message="$project_name" />
    @endif
</div>
