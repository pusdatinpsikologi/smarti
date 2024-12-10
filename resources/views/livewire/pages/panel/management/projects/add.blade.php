<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\CompanyService;
use App\Services\UserPermissionsService;
use App\Services\TestService;

new #[Layout('layouts.app')] class extends Component {
    private $companyService;
    private $userPermissionService;
    private $testService;

    public array $list_of_company = [];
    public $selected_company;

    public $list_of_pic_name = [];
    public $selected_pic_name;

    public $list_of_country_code = [];
    public $selected_country_code;

    public $target_company = [];
    public $pic_phone_number;

    public $list_of_role = [];
    public $selected_role;

    public $list_of_access = [];
    public $selected_access;

    public $list_of_staff_UI = [];
    public $selected_staff_UI;

    public $list_of_start_time = [];
    public $selected_start_time;

    public $list_of_end_time = [];
    public $selected_end_time;

    public $list_of_shift = [];
    public $selected_shift;

    public $list_of_test = [];
    public $list_of_scheduled_test = [];

    public $test_date;
    public $price_type;
    public $test_price;

    public $projectData;
    public $breadcrumbs = [];

    public $isSettingGroup;
    public $image;
    public $DropdownData;
    public $isModalDataOpen = false;

    // staff data
    public $staffLists = [];

    // test data
    public $selectedTest = null;
    public $testDisable = true;
    public $isTestDropdownOpen = false;
    public $modalDataReference;
    public $availableTest = [];

    public function boot()
    {
        $this->companyService = new CompanyService();
        $this->userPermissionService = new UserPermissionsService();
        $this->testService = new TestService();
    }

    public function mount()
    {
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

        $this->list_of_company = $this->companyService->getListOfCompany();
        $this->selected_company = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->list_of_pic_name = $this->companyService->getPicNameByCompanyId(); // null at the first time bro.
        $this->selected_pic_name = (object) [
            'id' => '',
            'name' => ' Pilih ',
        ];

        $this->list_of_country_code[] = (object) [
            'id' => 'ID',
            'name' => 'ID',
            'type' => 'country-code-selectbox',
        ];

        $this->selected_country_code = (object) [
            'id' => 'ID',
            'name' => 'ID',
        ];

        $this->list_of_role = $this->userPermissionService->getAllRoles();
        $this->selected_role = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->list_of_access = [
            (object) [
                'id' => 'Viewer',
                'name' => 'Viewer',
                'type' => 'access',
            ],
            (object) [
                'id' => 'Editor',
                'name' => 'Editor',
                'type' => 'access',
            ],
        ];

        $this->selected_access = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->list_of_staff_UI = $this->userPermissionService->getAllStaffUI();
        $this->selected_staff_UI = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->list_of_start_time = [
            (object) [
                'id' => 7,
                'name' => '7.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 8,
                'name' => '8.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 9,
                'name' => '9.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 10,
                'name' => '10.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 11,
                'name' => '11.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 12,
                'name' => '12.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 13,
                'name' => '13.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 14,
                'name' => '14.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 15,
                'name' => '15.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 16,
                'name' => '16.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 17,
                'name' => '17.00',
                'type' => 'start-time',
            ],
            (object) [
                'id' => 18,
                'name' => '18.00',
                'type' => 'start-time',
            ],
        ];

        $this->list_of_end_time = [
            (object) [
                'id' => 7,
                'name' => '7.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 8,
                'name' => '8.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 9,
                'name' => '9.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 10,
                'name' => '10.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 11,
                'name' => '11.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 12,
                'name' => '12.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 13,
                'name' => '13.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 14,
                'name' => '14.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 15,
                'name' => '15.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 16,
                'name' => '16.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 17,
                'name' => '17.00',
                'type' => 'end-time',
            ],
            (object) [
                'id' => 18,
                'name' => '18.00',
                'type' => 'end-time',
            ],
        ];

        $this->list_of_shift = [
            (object) [
                'id' => 1,
                'name' => 'Shift 1',
                'type' => 'shift',
            ],
            (object) [
                'id' => 2,
                'name' => 'Shift 2',
                'type' => 'shift',
            ],
            (object) [
                'id' => 3,
                'name' => 'Shift 3',
                'type' => 'shift',
            ],
            (object) [
                'id' => 4,
                'name' => 'Shift 4',
                'type' => 'shift',
            ],
        ];

        $this->selected_start_time = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_end_time = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_shift = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->list_of_test = $this->testService->getAllTests();
        $this->list_of_scheduled_test = [];

        $this->projectData = (object) [];
        $this->projectData->test = new stdClass();

        $this->staffLists = [
            'staff' => [
                'Microsoft' => [
                    (object) [
                        'peran' => 'Microsoft',
                        'akses' => 'Samsung',
                        'nama' => 'Apple',
                    ],
                    (object) [
                        'peran' => 'Microsoft',
                        'akses' => 'Samsung',
                        'nama' => 'Joko',
                    ],
                ],
            ],
        ];

        $this->availableTest[] = (object) [
            'title' => 'test',
            'desc' => 'test123',
            'date' => '17 Oktober',
            'duration' => '200',
            'totalQuestion' => '50',
            'shift' => '1',
            'type' => 'paid',
            'price' => '100000',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'company-selectbox') {
            $this->selected_company = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->list_of_pic_name = $this->companyService->getPicNameByCompanyId($option_id);
        }

        if ($selectbox_id === 'pic-selectbox') {
            $this->selected_pic_name = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'country-code-selectbox') {
            $this->selected_country_code = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'access') {
            $this->selected_access = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'role') {
            $this->selected_role = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'staff') {
            $this->selected_staff_UI = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'start-time') {
            $this->selected_start_time = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->selected_end_time = (object) [
                'id' => 'end-time',
                'name' => 'Pilih',
                'type' => 'end-time',
            ];

            $this->list_of_end_time = [
                (object) [
                    'id' => 7,
                    'name' => '7.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 8,
                    'name' => '8.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 9,
                    'name' => '9.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 10,
                    'name' => '10.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 11,
                    'name' => '11.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 12,
                    'name' => '12.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 13,
                    'name' => '13.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 14,
                    'name' => '14.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 15,
                    'name' => '15.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 16,
                    'name' => '16.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 17,
                    'name' => '17.00',
                    'type' => 'end-time',
                ],
                (object) [
                    'id' => 18,
                    'name' => '18.00',
                    'type' => 'end-time',
                ],
            ];

            $filtered_end_time = array_filter($this->list_of_end_time, function ($item) use ($option_id) {
                return isset($item->id) && $item->id > (int) $option_id;
            });

            $this->list_of_end_time = $filtered_end_time;
        }

        if ($selectbox_id === 'end-time') {
            $this->selected_end_time = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'shift') {
            $this->selected_shift = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    public function resetTargetCompany()
    {
        $this->selected_company = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];
        $this->selected_pic_name = (object) [
            'id' => '',
            'name' => ' Pilih ',
        ];
        $this->reset('pic_phone_number');
    }

    public function addTargetCompany()
    {
        if ($this->selected_company->id === '') {
            return;
        }

        $this->target_company[] = (object) [
            'id' => $this->selected_company->id,
            'name' => $this->selected_company->name,
            'pic_name' => $this->selected_pic_name->name,
            'country_code' => $this->selected_country_code->name,
            'phone_number' => $this->pic_phone_number,
        ];

        $this->resetTargetCompany();
    }

    public function deleteCompany($index)
    {
        if (isset($this->target_company[$index])) {
            unset($this->target_company[$index]);
        }
    }

    public function deleteModalHandler($index, $modal_title, $message)
    {
        $this->DropdownData = (object) [
            'title' => $modal_title,
            'message' => $message,
            'data' => $index,
        ];
        $this->isModalDataOpen = true;
    }

    #[On('delete')]
    function delete(string $title, $data = null, bool $close = false)
    {
        if ($close) {
            $this->isModalDataOpen = false;
            return;
        }
        if ($title == 'Staff') {
            $newData = [];
            foreach ($this->staffLists['staff'][$data['peran']] as $key => $item) {
                if ($item->nama == $data['nama']) {
                    continue;
                }
                $newData[] = $item;
            }
            $this->staffLists['staff'][$data['peran']] = $newData;
        } elseif ($title === 'Tes') {
            $this->deleteTest($data);
        }
        $this->isModalDataOpen = false;
    }

    #[On('search something')]
    function search(string $query)
    {
        $this->list_of_test = $this->testService->getAllTests($query);
    }

    #[On('changeItem')]
    public function selectItemCheckBox($item, $group, $item_name, $mode)
    {
        if (! isset($this->projectData->$group) && $mode == 'array') {
            $this->projectData->$group = [];
        } elseif (! isset($this->projectData->$group)) {
            $this->projectData->$group = (object) [];
        }

        // Set $item_name dalam $group tertentu
        if ($mode == 'object') {
            $this->projectData->$group->$item_name = $item;
        }
        if ($mode == 'array') {
            $this->projectData->$group[$item_name] = $item;
        }
    }

    public function addStaff()
    {
        if (! isset($this->projectData->staff)) {
            return; // atau bisa diinisialisasi sebagai object (stdClass) jika diperlukan
        }
        if (count($this->projectData->staff) < 3) {
            return;
        }
        $peran = $this->projectData->staff['peran'];
        if (! isset($this->staffLists['staff'][$peran])) {
            $this->staffLists['staff'][$peran] = [];
        }

        // Tambahkan staff baru ke dalam array peran
        $this->staffLists['staff'][$peran][] = (object) [
            'peran' => $this->projectData->staff['peran'],
            'akses' => $this->projectData->staff['akses'],
            'nama' => $this->projectData->staff['nama'],
        ];
    }

    public function testModalHandler($close = false)
    {
        if ($close == true) {
            $this->isTestDropdownOpen = false;
            return;
        }
        $this->isTestDropdownOpen = true;
    }

    public function selectTest($test_name, $test_description, $duration, $total_questions)
    {
        $this->selectedTest = (object) [
            'title' => $test_name,
            'desc' => $test_description,
            'duration' => $duration,
            'totalQuestion' => $total_questions,
        ];

        $this->testModalHandler(true);
    }

    public function addScheduledTest()
    {
        $formatted_test_price = str_replace(',', '', $this->test_price);
        $this->list_of_scheduled_test[] = (object) [
            'title' => $this->selectedTest->title,
            'desc' => $this->selectedTest->desc,
            'date' => $this->test_date,
            'duration' => $this->selectedTest->duration,
            'totalQuestion' => $this->selectedTest->totalQuestion,
            'price' => (int) $formatted_test_price,
            'shift' => $this->selected_shift->name,
        ];
    }

    public function deleteTest($index)
    {
        if (isset($this->list_of_scheduled_test[$index])) {
            unset($this->list_of_scheduled_test[$index]);
        }
    }

    public function resetTestCard()
    {
        $price = $this->projectData->test = (object) [];
        $this->testDisable = true;
        $this->selectedTest = null;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/projects', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pb-10 pl-8 pr-[38px] pt-10">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="flex w-full flex-col gap-2">
        <x-forms.input-label for="project_name" :value="__('Nama Proyek')" class="font-semibold" />
        <input
            type="text"
            name="project_name"
            id="project_name"
            value=""
            class="w-full border-b-[1px] border-l-0 border-r-0 border-t-0 border-[#E4E4E4] bg-transparent p-0 text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
        />
    </div>

    <x-cards.project-group-card
        :title="'Target'"
        :description="'Masukan detil perusahaan atau klien untuk proyek ini.'"
    >
        <div class="flex flex-col gap-[15px]">
            <div class="grid grid-cols-12 gap-5">
                <div class="col-span-4" x-data="{ isDropdownOpen: false }">
                    <p class="font-semibold">Perusahaan</p>
                    <livewire:components.selectbox
                        :data_source="$list_of_company"
                        :selected_option="$selected_company->name"
                    />
                </div>
                <div class="col-span-4" x-data="{ isDropdownOpen: false }">
                    <p class="font-semibold">PIC</p>
                    <livewire:components.selectbox
                        :data_source="$list_of_pic_name"
                        :selected_option="$selected_pic_name->name"
                        disabled="{{ $selected_company->id === '' ? 'disabled' : '' }}"
                    />
                </div>
                <div class="col-span-4" x-data="{ isDropdownOpen: false }">
                    <p class="font-semibold">Nomor Kontak</p>
                    <div class="flex w-full">
                        <div x-data="{ isSelectBoxOpen: false }">
                            <div
                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                class="relative z-10 flex h-[48px] items-center justify-between gap-2 rounded-l-lg border bg-white px-4 text-[15px] font-medium text-secondary-gray"
                            >
                                <p>{{ $selected_country_code->name }}</p>

                                <ul
                                    class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                    x-show="isSelectBoxOpen"
                                >
                                    @foreach ($list_of_country_code as $item)
                                        <li
                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                            wire:click="setOption('{{ $item->name }}', '{{ $item->id }}', '{{ $item->type }}')"
                                        >
                                            {{ $item->name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <x-icon-chevrons-up-down class="h-4 w-4" />
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                wire:model="pic_phone_number"
                                autocomplete="off"
                                onkeypress="return /[0-9]/i.test(event.key)"
                                class="h-12 w-full select-none rounded-r-lg border border-l-[0px] border-gray-200 bg-white px-4 py-2.5 text-gray-500 shadow-text-input outline-none ring-0 focus:border-gray-200 focus:outline-none focus:ring-0"
                            />
                            <div class="my-auto" wire:click="addTargetCompany">
                                <x-icon-plus
                                    class="{{ $this->selected_company->id === '' ? 'cursor-not-allowed' : 'cursor-pointer' }} h-8 w-8 text-[#14B8A6]"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (! empty($this->target_company))
                @foreach ($this->target_company as $index => $company)
                    <div class="grid grid-cols-12 gap-5">
                        <div class="col-span-4">
                            <p class="pl-4">{{ $company->name }}</p>
                            <hr class="my-3 border-[#ADDBFF]" />
                        </div>
                        <div class="col-span-4">
                            <p class="pl-4">{{ $company->pic_name }}</p>
                            <hr class="my-3 border-[#ADDBFF]" />
                        </div>
                        <div class="col-span-3">
                            <p class="pl-4">{{ $company->phone_number }}</p>
                            <hr class="my-3 border-[#ADDBFF]" />
                        </div>
                        <div class="pl-7" wire:click="deleteCompany({{ $index }})">
                            <x-icon-trash-2 class="h-6 w-6 cursor-pointer text-solid-red" />
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </x-cards.project-group-card>

    <x-cards.project-group-card
        :title="'Staff Bertugas'"
        :description="'Pilih staff yang akan bertugas pada proyek ini.'"
    >
        <div class="grid grid-cols-12 gap-5 font-semibold">
            <div class="col-span-3" x-data="{ isDropdownOpen: false }">
                <p>Peran</p>
                <livewire:components.selectbox :data_source="$list_of_role" :selected_option="$selected_role->name" />
            </div>
            <div class="col-span-3" x-data="{ isDropdownOpen: false }">
                <p>Akses</p>
                <livewire:components.selectbox
                    :data_source="$list_of_access"
                    :selected_option="$selected_access->name"
                />
            </div>

            <div class="col-span-6" x-data="{ isDropdownOpen: false }">
                <p>Nama</p>
                <div class="flex flex-1 gap-4">
                    <div class="w-full">
                        <livewire:components.selectbox
                            :data_source="$list_of_staff_UI"
                            :selected_option="$selected_staff_UI->name"
                        />
                    </div>
                    <button
                        class="flex shrink-0 items-center gap-x-2 rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-2 text-[15px] text-sm font-semibold text-blue-ui"
                        wire:click="addStaff"
                    >
                        <x-icon-plus class="h-6 w-6" />
                        Tambah Staff
                    </button>
                </div>
            </div>
        </div>

        {{-- result --}}
        @if (! count($this->staffLists) == 0)
            <div class="mt-[15px] flex w-full flex-wrap overflow-hidden rounded-lg bg-white">
                @foreach ($this->staffLists['staff'] as $groupName => $group)
                    <div class="w-[50%] p-5">
                        <p class="mr-2 whitespace-nowrap">
                            {{ $groupName }}
                        </p>
                        <hr class="block w-full text-center" />
                        <div class="mt-5 flex w-full flex-col gap-y-[10px]">
                            @foreach ($group as $item)
                                <div class="flex w-full gap-x-[10px]">
                                    <x-icon-user class="h-4 w-4" />
                                    <p class="text-sm font-medium text-[#1F2937]">
                                        {{ $item->nama }}
                                    </p>
                                    <div
                                        class="flex items-center justify-center rounded-3xl bg-blue-ui px-[6px] py-[1px] text-center text-[10px] font-medium text-white"
                                    >
                                        {{ $item->akses }}
                                    </div>
                                    <div class="flex flex-1 items-center justify-end">
                                        <div
                                            wire:click="deleteModalHandler('{{ json_encode($item) }} ',  'Staff')"
                                            class="flex h-5 w-5 cursor-pointer items-center justify-center rounded-full border border-tertiary-red bg-white text-xs text-tertiary-red"
                                        >
                                            -
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-cards.project-group-card>

    <x-cards.project-group-card :title="'Buat Paket'">
        <p>Pilih Tes</p>
        <div class="mt-[15px] w-full overflow-y-visible rounded-lg border bg-white p-6">
            <div class="flex w-full justify-between">
                @if (is_null($this->selectedTest))
                    <p class="font-semibold">Anda harus memilih tes terlebih dahulu</p>
                @else
                    <p>{{ $this->selectedTest->title }}</p>
                @endif
                <button
                    class="shrink-0 rounded-lg border border-blue-ui bg-white px-3 py-2 text-center font-inter text-[15px] font-semibold text-blue-ui"
                    wire:click="testModalHandler"
                >
                    Pilih Tes
                </button>
            </div>
            @if (! is_null($this->selectedTest))
                <div class="flex w-full">
                    <div class="mr-[60px] w-[410px] text-sm text-secondary-gray">
                        <p>{{ $this->selectedTest->desc }}</p>
                    </div>
                    <div class="mr-[100px] text-sm text-secondary-gray">
                        <p>Jumlah Soal</p>
                        <p class="font-medium text-[#1F2937]">{{ $this->selectedTest->totalQuestion }}</p>
                    </div>
                    <div class="text-sm text-secondary-gray">
                        <p>Durasi</p>
                        <p class="font-medium text-[#1F2937]">{{ $this->selectedTest->duration }}</p>
                    </div>
                </div>
            @endif

            <hr class="mb-[30px] mt-5" />
            <div class="flex w-full flex-wrap gap-x-5">
                <div class="flex w-full gap-x-5">
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Tanggal</p>
                        <input
                            type="date"
                            name="date"
                            id="date"
                            {{ $this->selectedTest === null ? 'disabled' : '' }}
                            class="{{ $this->selectedTest === null ? 'bg-medium-gray' : 'bg-white' }} w-full flex-1 select-none rounded-lg border border-gray-200 px-4 py-2.5 text-gray-500 shadow-text-input outline-none ring-0"
                            wire:model="test_date"
                        />
                    </div>
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Jam Mulai</p>
                        <livewire:components.selectbox
                            :data_source="$list_of_start_time"
                            :selected_option="$selected_start_time->name"
                            disabled="{{ $selectedTest === null ? 'disabled' : '' }}"
                        />
                    </div>
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Jam Selesai</p>
                        <livewire:components.selectbox
                            :data_source="$list_of_end_time"
                            :selected_option="$selected_end_time->name"
                            disabled="{{ $selectedTest === null ? 'disabled' : '' }}"
                        />
                    </div>
                    <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Shift</p>
                        <livewire:components.selectbox
                            :data_source="$list_of_shift"
                            :selected_option="$selected_shift->name"
                            disabled="{{ $selectedTest === null ? 'disabled' : '' }}"
                        />
                    </div>
                </div>
            </div>

            <div class="mt-[30px] flex w-full gap-x-[100px]">
                <div
                    class="{{ $this->selectedTest == null ? 'opacity-20' : '' }} relative mt-[7.5px] inline-block w-fit"
                >
                    <label for="free" class="flex items-center gap-x-4">
                        <input type="radio" name="type" id="free" value="free" wire:model.live="price_type" />
                        <p>Gratis</p>
                    </label>
                    <label for="paid" class="mt-[10px] flex items-center gap-x-4">
                        <input type="radio" name="type" id="paid" value="paid" wire:model.live="price_type" />
                        <p>Berbayar</p>
                    </label>
                </div>
                <label for="price" class="flex-1">
                    <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Harga</p>
                    <input
                        type="text"
                        name="price"
                        id="price"
                        autocomplete="off"
                        x-mask:dynamic="$money($input)"
                        onkeypress="return /[0-9]/i.test(event.key)"
                        {{ $selectedTest === null || $price_type === null || $price_type === 'free' ? 'disabled' : '' }}
                        class="texts-gray-500 {{ $selectedTest === null || $price_type === null || $price_type === 'free' ? 'bg-medium-gray text-medium-grey' : 'bg-white text-gray-500' }} w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                        wire:model="test_price"
                    />
                </label>
            </div>
            <hr class="mb-[30px] mt-5" />
            <button
                wire:click="addScheduledTest"
                {{ $selectedTest === null ? 'disabled' : '' }}
                class="{{ $selectedTest === null ? 'bg-slate-400/10 text-medium-grey' : 'cursor-pointer bg-yellow-ui text-[#483E00]' }} rounded-lg px-3 py-3 text-[15px] font-semibold"
            >
                Tambah Tes
            </button>
        </div>

        @if (! empty($this->list_of_scheduled_test))
            <div class="mb-[15px] mt-[35px] flex w-full items-center gap-x-4">
                <div class="h-[1px] w-full bg-[#1982D2]"></div>
                <p class="whitespace-nowrap text-[16px] font-medium text-blue-ui">Daftar Tes</p>
                <div class="h-[1px] w-full bg-[#1982D2]"></div>
            </div>
            <div class="thin-scrollbar flex w-full gap-x-5 overflow-x-auto">
                @foreach ($this->list_of_scheduled_test as $index => $scheduled_test)
                    <div class="flex h-[370px] w-[305px] shrink-0 flex-col gap-y-4 rounded-xl border bg-white p-5">
                        <div class="flex w-full justify-between">
                            <p class="text-[16px] font-semibold text-[#1F2937]">{{ $scheduled_test->title }}</p>
                            <x-icon-trash-2
                                class="cursor-pointer text-[#EF4444]"
                                wire:click="deleteModalHandler('{{ $index }}' , 'Tes', '{{ $scheduled_test->title }}')"
                            />
                        </div>
                        <p class="text-sm text-secondary-gray">{{ $scheduled_test->desc }}</p>
                        <div class="flex w-full gap-x-[30px]">
                            <div class="flex-1">
                                <div class="mb-5">
                                    <p class="text-xs text-secondary-gray">Tanggal</p>
                                    <p class="text-[14px] font-medium text-[#1F2937]">{{ $scheduled_test->date }}</p>
                                </div>
                                <div class="">
                                    <p class="text-xs text-secondary-gray">Waktu Pengerjaan</p>
                                    <p class="whitespace-nowrap text-[14px] font-medium text-[#1F2937]">
                                        09.00 - 10.00 WIB
                                    </p>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="mb-5">
                                    <p class="text-xs text-secondary-gray">Jumlah Soal</p>
                                    <p class="text-[14px] font-medium text-[#1F2937]">
                                        {{ $scheduled_test->totalQuestion }}
                                    </p>
                                </div>
                                <div class="">
                                    <p class="text-xs text-secondary-gray">Durasi</p>
                                    <p class="text-[14px] font-medium text-[#1F2937]">
                                        {{ $scheduled_test->duration }} menit
                                    </p>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="flex w-full flex-1 items-end justify-between">
                            <div class="">
                                <p class="text-[20px] font-semibold text-blue-ui">
                                    @currency($scheduled_test->price)
                                </p>
                                <p class="text-[9px] font-normal italic text-secondary-gray">Belum termasuk Ppn 10%</p>
                            </div>
                            <div
                                class="flex h-fit shrink-0 items-center justify-center rounded-3xl border border-blue-ui px-2 py-1 text-[12px] font-medium text-blue-ui"
                            >
                                Shift {{ $scheduled_test->shift }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-cards.project-group-card>

    <x-cards.project-group-card :title="'Pengaturan Paket'" :description="'Anda dapat mengelompokan semua tes.'">
        <div class="flex w-full gap-x-[40px]">
            <div class="">
                <h1 class="text-sm font-semibold text-[#1F2937]">Kelompokan Tes menjadi Paket Tes</h1>
                <p class="mb-4 text-xs text-[#1F2937]">Harga paket akan menggantikan harga dari tiap-tiap tes.</p>
                <label
                    for="group_test"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_test"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_test"
                            id="group_test"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
            @if ($this->isSettingGroup)
                <div class="mr-16">
                    <h1 class="text-sm font-semibold text-[#1F2937]">Total Harga Awal</h1>
                    <p class="text-[20px] font-semibold text-blue-ui">Rp 1.050.000</p>
                    <p class="text-[9px] font-normal italic text-secondary-gray">Harga belum termasuk Ppn 10%</p>
                </div>
            @endif

            <div class="flex-1">
                <p>Harga Paket</p>
                <input
                    type="text"
                    name="price"
                    id="price"
                    onkeypress="return /[0-9]/i.test(event.key)"
                    placeholder="Rp 0,00"
                    {{ ! $this->isSettingGroup ? 'disabled' : '' }}
                    class="{{ ! $this->isSettingGroup ? 'bg-medium-gray text-medium-grey' : 'bg-white text-gray-500' }} w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                />
            </div>
        </div>
    </x-cards.project-group-card>

    <div>
        <p class="mb-[30px] text-lg font-semibold">Upload Cover Photo</p>
        <livewire:components.image-uploader :image="$image" />
    </div>

    <button class="w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white">Simpan Proyek</button>

    {{-- test modal --}}
    @if ($this->isTestDropdownOpen)
        <div
            class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="testModalHandler(true)"
        >
            <div class="flex h-[620px] w-[1024px] flex-col rounded-3xl bg-white" onclick="event.stopPropagation()">
                <div class="flex w-full justify-between p-[30px]">
                    <p class="text-2xl font-semibold text-[#1F2937]">Pilih Tes</p>
                    <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                </div>
                @if ($this->list_of_test)
                    <div class="thin-scrollbar flex flex-1 flex-col gap-y-[30px] overflow-y-auto bg-white p-[30px]">
                        @foreach ($this->list_of_test as $test)
                            <div class="flex h-fit w-full gap-x-5 border-b pb-[30px]">
                                <div
                                    class="h-[200px] w-[340px] overflow-hidden rounded-lg bg-cover bg-center"
                                    style="background-image: url('{{ $test->thumbnail }}')"
                                ></div>
                                <div class="flex flex-1 flex-col justify-between">
                                    <div class="w-full">
                                        <h1 class="tex-[#1F2937] font-quicksand text-[20px] font-semibold">
                                            {{ $test->name }}
                                        </h1>
                                        <p class="text-sm text-secondary-gray">{{ $test->description }}</p>
                                    </div>
                                    <div class="flex w-[287px] justify-between">
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">Total Soal</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $test->total_questions }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">Durasi</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $test->duration }} Menit
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <button
                                        class="rounded-lg border border-blue-ui px-[16px] py-[14px] text-[15px] text-sm font-semibold text-blue-ui"
                                        wire:click="selectTest('{{ $test->name }}', '{{ str_replace("\n", '', $test->description) }}', '{{ $test->duration }}', '{{ $test->total_questions }}')"
                                    >
                                        Pilih
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="pl-[30px]">Tidak ada tes</p>
                @endif
            </div>
        </div>
    @endif

    {{-- Warning Modal --}}
    @if ($this->isModalDataOpen)
        <livewire:components.delete-modal
            :title="$DropdownData->title"
            :data="$DropdownData->data"
            :message="$DropdownData->message"
        />
    @endif
</div>

@script
    <script>
        document.getElementById('project_name').focus();
    </script>
@endscript
