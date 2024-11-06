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

        $this->initStaff();
    }

    private function initStaff()
    {
        if (Session::get("staff_{$this->company_id}_list")) {
            $this->list_of_staff = Session::get("staff_{$this->company_id}_list");
        } else {
            Session::put("staff_{$this->company_id}_list", $this->list_of_staff);
        }

        $this->staffs = $this->list_of_staff->users;
    }

    public function redirectToAddStaffPage()
    {
        $id = $this->company_id;
        return $this->redirectRoute('access/company/{id}/add-staff', $id);
    }

    #[On('changeSelectedOption')]
    public function selectItemPerPage($value)
    {
        $this->currentPage = $this->list_of_psychology_ui->current_page;
        $this->itemsPerPage = $value;
    }

    #[On('select card amount')]
    public function selectItemPerPageForTable($value)
    {
        $this->currentPageForCard = $this->list_of_companies->current_page;
        $this->itemsPerPageForCard = $value;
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
}; ?>

<main
    class="flex h-full max-h-screen flex-col items-center"
    x-data="{ showModalListStaff: @entangle('showModalListStaff') }"
>
    <article
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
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
            <h4 class="text-3xl font-bold text-gray-800">List Peserta</h4>
            <table class="w-full">
                <x-tables.table-header
                    :classNames="[
                        'thead' => 'min-w-fit',
                        'tr' => 'flex flex-row',
                    ]"
                >
                    <th class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">Nama Staff</th>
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
                    @foreach ($staffs as $key => $staff)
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

    <hgroup class="relative flex w-full flex-col items-start px-12 py-8">
        <menu class="flex items-center gap-4 font-medium">
            <li class="group flex items-center">
                <x-icon-briefcase class="mr-2.5 hidden group-first:block" />
                <x-icon-chevron-right class="mr-4 block group-first:hidden" />
                <h3 class="text-gray-800">Akses</h3>
            </li>
            <li class="group flex items-center">
                <x-icon-briefcase class="mr-2.5 hidden group-first:block" />
                <x-icon-chevron-right class="mr-4 block group-first:hidden" />
                <h3 class="text-blue-ui">Perusahaan</h3>
            </li>
        </menu>
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ $company->name }}</h2>
    </hgroup>

    <section class="grid h-full w-full place-items-center" x-ref="section_main">
        <article
            :style="`max-height: ${$refs.section_main.offsetHeight}px; max-width: ${$refs.section_main.offsetWidth}px;`"
            class="h-full w-full max-w-full p-8"
        >
            @if ($staffs)
                <hgroup x-data="{ isDropdownOpen: false }" class="flex items-center">
                    <livewire:components.search
                        :classNames="['container' => 'mr-4']"
                        placeholder="{{ __('Cari Tes') }}"
                    />
                    <livewire:components.custom-selectbox
                        :selectedOption="$this->itemsPerPage"
                        :options="$this->filter_number"
                        :is_card_filter="false"
                    />
                    <x-buttons.primary-button
                        x-on:click="showModalListStaff = true"
                        class="ml-auto bg-blue-ui px-4 py-2.5 text-white"
                    >
                        Lihat Peserta
                    </x-buttons.primary-button>
                    <x-buttons.primary-button
                        wire:click="redirectToAddStaffPage"
                        class="ml-4 bg-blue-ui px-4 py-2.5 text-white"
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
                        <th class="line-clamp-1 min-w-16 max-w-16 whitespace-nowrap text-nowrap p-4 text-left">No</th>
                        <th class="line-clamp-1 min-w-72 max-w-72 whitespace-nowrap text-nowrap p-4 text-left">
                            Nama Staff
                        </th>
                        <th class="line-clamp-1 min-w-96 max-w-96 whitespace-nowrap text-nowrap p-4 text-left">
                            Email
                        </th>
                        <th class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap p-4 text-center">
                            Jabatan
                        </th>
                        <th class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center">
                            Peran
                        </th>
                        <th class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center">
                            Jenis Kelamin
                        </th>
                        <th class="line-clamp-1 min-w-64 max-w-64 whitespace-nowrap text-nowrap p-4 text-right">
                            Tanggal Lahir
                        </th>
                        <th class="line-clamp-1 min-w-64 max-w-64 whitespace-nowrap text-nowrap p-4 text-right">
                            Tempat Lahir
                        </th>
                    </x-tables.table-header>

                    <x-tables.table-body>
                        @foreach ($staffs as $key => $staff)
                            <tr class="flex flex-row items-center border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                                <td
                                    class="line-clamp-1 min-w-16 max-w-16 whitespace-nowrap text-nowrap px-4 py-4 text-left"
                                >
                                    {{ $key + 1 }}
                                </td>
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
                                    {{ $staff->role ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap px-4 py-4 text-center"
                                >
                                    {{ $staff->gender ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-64 max-w-64 whitespace-nowrap text-nowrap px-4 py-4 text-right"
                                >
                                    {{ $staff->birthdate ?? 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-64 max-w-64 whitespace-nowrap text-nowrap px-4 py-4 text-right"
                                >
                                    {{ $staff->birthplace ?? 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </x-tables.table-body>
                </table>
            @else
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
        </article>
    </section>
</main>
