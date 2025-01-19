<?php

use App\Services\CompanyService;
use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    private $companyService;

    public $showModalListStaff = false;

    public $list_of_staff;
    public $staffs;
    public $staffs_keys;

    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif

    public $itemsPerPageForCard = 5; // Jumlah item per halaman
    public $currentPageForCard = 5; // Jumlah item per halaman

    public $filter_number = [5, 10, 15, 20, 30, 50];
    public $selected_filter_number;

    public array $breadcrumbs = [];

    #[Locked]
    public string $company_id;
    public $company;

    public function boot()
    {
        $this->userPermissionsService = new UserPermissionsService();
        $this->companyService = new CompanyService();
    }

    public function mount($id)
    {
        $this->company_id = $id;
        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany($this->company_id);

        $this->company = $this->companyService->getRegisteredCompanyById($this->company_id);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Akses',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Perusahaan',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->filter_number = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number',
            ],
        ];

        $this->selected_filter_number = (object) [
            'id' => 5,
            'name' => '5',
            'type' => 'filter-number',
        ];
    }

    public function redirectToAddStaffPage()
    {
        $id = $this->company_id;
        $this->redirectRoute('access/company/{id}/add-staff', $id, navigate: true);
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->selected_filter_number = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];
    }

    #[On('search something')]
    public function searchCompany(string $query)
    {
        $this->list_of_companies = $this->companyService->searchCompany($query);
    }

    public function getStaffsKeys()
    {
        if (empty($this->staffs)) {
            return [];
        }

        foreach (array_keys((array) $this->staffs[0]) as $staffKey) {
            $this->staffs_keys[] = $staffKey;
        }
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        // Mengubah halaman saat ini
        $this->currentPage = $this->list_of_psychology_ui->current_page;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('access', navigate: true);
    }
}; ?>

<main
    class="flex h-screen flex-col items-center gap-10 p-8"
    x-data="{ showModalListStaff: @entangle('showModalListStaff') }"
>
    <article
        class="absolute bottom-0 left-0 right-0 top-0 z-20 flex h-screen w-full items-center justify-center bg-black/30"
        x-bind:class="{
            'hidden': ! showModalListStaff,
            'grid': showModalListStaff,
        }"
        x-show="showModalListStaff"
    >
        <fieldset
            class="w-full max-w-5xl space-y-8 rounded-[20px] bg-white p-10 shadow"
            x-on:click.away="showModalListStaff = false"
        >
            <h4 class="font-quicksand text-2xl font-bold text-gray-800">List Peserta</h4>
            <table class="w-full">
                <x-tables.table-header
                    :classNames="[
                        'thead' => 'min-w-fit',
                        'tr' => 'flex flex-row',
                    ]"
                >
                    <th class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">Nama</th>
                    <th class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">Email</th>
                    <th class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center">
                        Jenis Kelamin
                    </th>
                    <th class="line-clamp-1 min-w-24 max-w-24 whitespace-nowrap text-nowrap p-4 text-right">Usia</th>
                    <th class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap p-4 text-right">
                        Pendidikan
                    </th>
                </x-tables.table-header>

                <x-tables.table-body>
                    @foreach ($list_of_staff->users as $key => $staff)
                        <tr class="flex flex-row items-center border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                            <td class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">
                                {{ $staff->name ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">
                                {{ $staff->email ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center">
                                {{ $staff->gender ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-24 max-w-24 whitespace-nowrap text-nowrap p-4 text-right">
                                {{ $staff->age ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap p-4 text-right">
                                {{ $staff->education ?? 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </x-tables.table-body>
            </table>
        </fieldset>
    </article>

    <hgroup class="flex w-full flex-col">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ $company->name }}</h2>
    </hgroup>

    <section class="h-full w-full place-items-center" x-ref="section_main">
        <article>
            @if (empty($list_of_staff->users))
                <div class="flex h-full w-full flex-col items-center justify-center">
                    <figure class="aspect-square w-[354px]">
                        <img
                            src="/private/empty-illustration/social-staff.png"
                            alt="social-illustration"
                            class="aspect-square h-full w-full object-cover object-center"
                        />
                    </figure>
                    <button
                        wire:click="redirectToAddStaffPage"
                        class="mt-12 rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white hover:brightness-110"
                    >
                        Tambah Staff
                    </button>
                </div>
            @endif

            @if (! empty($list_of_staff->users))
                <hgroup x-data="{ isDropdownOpen: false }" class="flex items-center">
                    <livewire:components.search
                        :classNames="['container' => 'mr-4']"
                        placeholder="{{ __('Cari Tes') }}"
                    />
                    <livewire:components.selectbox
                        :data_source="$filter_number"
                        :selected_option="$selected_filter_number->name"
                    />
                    <x-buttons.primary-button
                        x-on:click="showModalListStaff = true"
                        class="transition-300 ml-auto bg-blue-ui px-4 py-2.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
                    >
                        Lihat Peserta
                    </x-buttons.primary-button>
                    <x-buttons.primary-button
                        wire:click="redirectToAddStaffPage"
                        class="transition-300 ml-4 bg-blue-ui px-4 py-2.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
                    >
                        Tambah Pengguna
                    </x-buttons.primary-button>
                </hgroup>

                <table
                    class="mt-8 flex w-full min-w-full max-w-full flex-col overflow-x-scroll text-[15px] font-medium"
                >
                    <x-tables.table-header
                        :classNames="[
                            'thead' => 'min-w-fit',
                            'tr' => 'flex flex-row',
                        ]"
                    >
                        <th
                            class="line-clamp-1 min-w-72 max-w-72 whitespace-nowrap text-nowrap p-4 text-left font-normal text-secondary-gray"
                        >
                            Nama
                        </th>
                        <th
                            class="line-clamp-1 min-w-96 max-w-96 whitespace-nowrap text-nowrap p-4 text-left font-normal text-secondary-gray"
                        >
                            Email
                        </th>
                        <th
                            class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap p-4 text-center font-normal text-secondary-gray"
                        >
                            Jabatan
                        </th>
                        <th
                            class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center font-normal text-secondary-gray"
                        >
                            Jenis Kelamin
                        </th>
                        <th
                            class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center font-normal text-secondary-gray"
                        >
                            Peran
                        </th>
                    </x-tables.table-header>

                    <x-tables.table-body>
                        @foreach ($list_of_staff->users as $key => $staff)
                            <tr class="flex flex-row items-center border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                                <td
                                    class="line-clamp-1 min-w-72 max-w-72 whitespace-nowrap text-nowrap px-4 py-4 text-left"
                                >
                                    {{ $staff->name ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-96 max-w-96 whitespace-nowrap text-nowrap px-4 py-4 text-left"
                                >
                                    {{ $staff->email ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap px-4 py-4 text-center"
                                >
                                    {{ $staff->occupation ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap px-4 py-4 text-center"
                                >
                                    {{ $staff->gender ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap px-4 py-4 text-center"
                                >
                                    <x-badge
                                        name="{{$staff->role ?? 'N/A'}}"
                                        @class([
                                            'm-auto text-sm py-2 px-3.5',
                                            'border-[#E0A2C4] bg-[#ECC2CA] text-[#66333F]' => $staff->role === 'B2B Admin',
                                            'border-[#88CEC6] bg-[#C2ECE7] text-[#336660]' => $staff->role === 'B2B User',
                                        ])
                                        isUseIcon
                                        iconPosition="right"
                                    >
                                        <x-icon-chevron-right class="m-auto h-4 w-4" />
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </x-tables.table-body>
                </table>
            @endif
        </article>
    </section>
</main>
