<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use App\Services\CompanyService;
use App\Services\UserPermissionsService;
use App\Services\TestService;
use App\Services\DateService;
use App\DTO\Projects\UpdateProject;
use App\Services\ProjectServices;

new #[Layout('layouts.app')] class extends Component {
    private $companyService;
    private $userPermissionService;
    private $testService;
    private $dateService;
    private $projectService;

    #[Locked]
    public $projectID;

    #[Locked]
    public $testPackageID;

    public $project;

    #[Validate]
    public string $project_name;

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

    public $list_of_project_manager = [];
    public $list_of_psychology_user = [];
    public $list_of_supervisor = [];
    public $list_of_support = [];

    #[Validate('required')]
    public $test_date;

    #[Validate('required')]
    public $pricing_category;

    #[Validate('required')]
    public $test_price;

    public $total_initial_price;

    public $projectData;
    public $breadcrumbs = [];

    public $isTestPackage = false;

    #[Validate('required')]
    public $package_price;

    public $image;
    public $existing_image;
    public $modalMetadata;
    public $isModalDataOpen = false;
    public $content;

    public $selectedTest = null;
    public $isTestDropdownOpen = false;
    public $showProjectNameValidationMessage = false;
    public $showCompanyValidationMessage = false;
    public $showScheduledTestValidationMessage = false;
    public $showStartTimeValidationMessage = false;
    public $showEndTimeValidationMessage = false;
    public $showShiftValidationMessage = false;
    public $showTestPriceValidationMessage = false;
    public $showPackagePriceValidationMessage = false;

    public $isWarningModalOpen = false;
    public $warning_message = '';

    public $isConfirmationModalOpen = false;
    public $confirmation_message = '';

    public $attachment;
    public $isShowAttachment = false;

    public function boot()
    {
        $this->companyService = new CompanyService();
        $this->userPermissionService = new UserPermissionsService();
        $this->testService = new TestService();
        $this->dateService = new DateService();
        $this->projectService = new ProjectServices();
    }

    public function mount($id)
    {
        $this->projectID = $id;
        $this->breadcrumbs = [
            (object) [
                'name' => 'Ubah Proyek',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->project = $this->projectService->getProjectById($this->projectID);
        $this->project_name = $this->project->name;

        $this->target_company =
            $this->project->target_type === 'all'
                ? [
                    (object) [
                        'id' => 'all',
                        'name' => 'Semua Klien',
                        'pic_name' => '-',
                        'country_code' => '-',
                        'phone_number' => '-',
                    ],
                ]
                : $this->project->list_of_company;

        $this->list_of_company = $this->companyService->getListOfCompany();
        array_push(
            $this->list_of_company,
            (object) [
                'id' => 'all',
                'name' => 'Semua Klien',
                'type' => 'company-selectbox',
            ],
        );

        $this->selected_company = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->list_of_pic_name = $this->companyService->getPicNameByCompanyId(); // null at the first time bro.

        $this->selected_pic_name = (object) [
            'id' => '',
            'name' => __('Pilih'),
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

        $this->list_of_role = $this->userPermissionService->getProjectRoles();
        $this->selected_role = (object) [
            'id' => '',
            'name' => __('Pilih'),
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
            'name' => __('Pilih'),
        ];

        $this->list_of_staff_UI = $this->userPermissionService->getAllStaffUI();
        $this->selected_staff_UI = (object) [
            'id' => '',
            'name' => __('Pilih'),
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
            'name' => __('Pilih'),
        ];

        $this->selected_end_time = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_shift = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->list_of_project_manager = $this->project->list_of_project_manager;
        $this->list_of_psychology_user = $this->project->list_of_psychology_user;
        $this->list_of_supervisor = $this->project->list_of_supervisor;
        $this->list_of_support = $this->project->list_of_support;

        $this->list_of_test = $this->testService->getAllTests();
        $this->list_of_scheduled_test = $this->project->list_of_scheduled_test;
        $this->testPackageID = $this->list_of_scheduled_test[0]->test_package_id;
        $this->isTestPackage = $this->project->is_collective;
        $this->content = $this->list_of_scheduled_test[0]->test_package_description;
        $this->package_price = $this->list_of_scheduled_test[0]->test_package_price;

        $this->total_initial_price = $this->calculateInitialTestPrice($this->list_of_scheduled_test);
        $this->existing_image = $this->project->thumbnail ?? '/private/companies/company_default_thumbnail.jpg';
    }

    protected function rules()
    {
        return [
            'project_name' => 'required',
            'test_date' => 'required',
            'pricing_category' => 'required',
            'test_price' => 'required',
            'package_price' => 'required',
        ];
    }

    protected function messages()
    {
        return [
            'project_name.required' => 'Silahkan isi',
            'test_date.required' => 'Silahkan isi',
            'pricing_category.required' => 'Silahkan isi',
            'test_price.required' => 'Silahkan isi',
            'package_price.required' => 'Silahkan isi',
        ];
    }

    public function calculateInitialTestPrice($list_of_scheduled_test)
    {
        $all_price = array_reduce(
            $this->list_of_scheduled_test,
            function ($total, $item) {
                $total += $item->price;
                return $total;
            },
            0,
        );
        return $all_price;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'company-selectbox') {
            $this->selected_company = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->selected_pic_name = (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];
            $this->pic_phone_number = '';
            $this->list_of_pic_name = $this->companyService->getPicNameByCompanyId($option_id);
        }

        if ($selectbox_id === 'pic-selectbox') {
            $this->selected_pic_name = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->pic_phone_number = $this->list_of_pic_name[0]->phone;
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
                'id' => '',
                'name' => __('Pilih'),
                'type' => 'end-time',
            ];

            $this->showStartTimeValidationMessage = false;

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

            $this->showEndTimeValidationMessage = false;
        }

        if ($selectbox_id === 'shift') {
            $this->selected_shift = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->showShiftValidationMessage = false;
        }
    }

    public function resetTargetCompany()
    {
        $this->selected_company = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];
        $this->selected_pic_name = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];
        $this->reset('pic_phone_number');
    }

    public function addTargetCompany()
    {
        if ($this->selected_company->id === '') {
            return;
        }

        $this->showCompanyValidationMessage = false;

        if (! empty($this->target_company)) {
            if ($this->target_company[0]->name === 'Semua Klien') {
                $this->warning_message =
                    'Target Semua Klien sudah dipilih, tidak dapat menambahkan target perusahaan lain.';
                $this->isWarningModalOpen = true;
                return;
            }

            if ($this->target_company[0]->id !== 'Semua Klien') {
                $target_company_is_same = array_filter($this->target_company, function ($item) {
                    return $item->id === $this->selected_company->id;
                });

                if ($target_company_is_same) {
                    $this->warning_message = 'Silahkan pilih target perusahaan yang berbeda.';
                    $this->isWarningModalOpen = true;
                    return;
                }

                if ($this->selected_company->name === 'Semua Klien') {
                    $this->warning_message = 'Tidak dapat menambahkan target Semua Klien.';
                    $this->isWarningModalOpen = true;
                    return;
                }
            }
        }

        $this->target_company[] = (object) [
            'id' => $this->selected_company->id,
            'name' => $this->selected_company->name,
            'pic_name' => $this->selected_company->id === 'all' ? '-' : $this->selected_pic_name->name,
            'country_code' => $this->selected_company->id === 'all' ? '-' : $this->selected_country_code->name,
            'phone_number' => $this->selected_company->id === 'all' ? '-' : $this->pic_phone_number,
        ];

        $this->resetTargetCompany();
    }

    #[On('warning')]
    public function warn(bool $close)
    {
        $this->isWarningModalOpen = false;
    }

    public function deleteCompany($index)
    {
        if (isset($this->target_company[$index])) {
            unset($this->target_company[$index]);
            $this->target_company = array_values($this->target_company);
            return $this->target_company;
        }
    }

    public function deleteModalHandler($index, $modal_title, $message, $role = null)
    {
        $this->modalMetadata = (object) [
            'title' => $modal_title,
            'message' => $message,
            'data' => $index,
            'role' => $role,
        ];

        $this->isModalDataOpen = true;
    }

    #[On('delete')]
    function delete(string $title, $data = null, bool $close = false, $role = null)
    {
        if ($close) {
            $this->isModalDataOpen = false;
            return;
        }

        if ($title == 'Staff') {
            if ($this->modalMetadata->role == 'Manager Proyek') {
                $this->deleteProjectManager($data);
                $this->dispatch(
                    'show-toast-success',
                    title: __('Manager Proyek'),
                    description: __('Manager Proyek berhasil dihapus'),
                );
            }

            if ($this->modalMetadata->role == 'Psikolog') {
                $this->deletePsychologyUser($data);
                $this->dispatch(
                    'show-toast-success',
                    title: __('Psikolog'),
                    description: __('Psikolog berhasil dihapus'),
                );
            }

            if ($this->modalMetadata->role == 'Supervisor') {
                $this->deleteSupervisor($data);
                $this->dispatch(
                    'show-toast-success',
                    title: 'Supervisor',
                    description: __('Supervisor berhasil dihapus'),
                );
            }

            if ($this->modalMetadata->role == 'Support') {
                $this->deleteSupport($data);
                $this->dispatch('show-toast-success', title: 'Support', description: __('Support berhasil dihapus'));
            }
        }

        if ($title === 'Tes') {
            $this->deleteTest($data);
        }

        $this->isModalDataOpen = false;
    }

    #[On('search something')]
    function search(string $query)
    {
        $this->list_of_test = $this->testService->getAllTests($query);
    }

    public function getExistingStaffWithRoles()
    {
        if (
            ! empty($this->list_of_project_manager) ||
            ! empty($this->list_of_psychology_user) ||
            ! empty($this->list_of_supervisor) ||
            ! empty($this->list_of_support)
        ) {
            $merged_array = array_merge(
                $this->list_of_project_manager,
                $this->list_of_psychology_user,
                $this->list_of_supervisor,
                $this->list_of_support,
            );
            $all_staff_ids = array_column($merged_array, 'id');

            $is_staff_is_exist = array_filter($all_staff_ids, function ($id) {
                return $id === $this->selected_staff_UI->id;
            });

            if (! empty($is_staff_is_exist)) {
                $this->dispatch(
                    'show-toast-error',
                    title: __('Staff'),
                    description: __('Staff hanya boleh ditugaskan satu peran saja'),
                );
                return true;
            }
        }

        return false;
    }

    public function addStaff()
    {
        if ($this->getExistingStaffWithRoles() === true) {
            return;
        }

        if ($this->selected_role->name === 'Manager Proyek') {
            $this->list_of_project_manager[] = (object) [
                'id' => $this->selected_staff_UI->id,
                'name' => $this->selected_staff_UI->name,
                'is_default' => false,
                'access' => $this->selected_access->name,
            ];
        }

        if ($this->selected_role->name === 'Psikolog') {
            $this->list_of_psychology_user[] = (object) [
                'id' => $this->selected_staff_UI->id,
                'name' => $this->selected_staff_UI->name,
                'access' => $this->selected_access->name,
            ];
        }

        if ($this->selected_role->name === 'Supervisor') {
            $this->list_of_supervisor[] = (object) [
                'id' => $this->selected_staff_UI->id,
                'name' => $this->selected_staff_UI->name,
                'access' => $this->selected_access->name,
            ];
        }

        if ($this->selected_role->name === 'Support') {
            $this->list_of_support[] = (object) [
                'id' => $this->selected_staff_UI->id,
                'name' => $this->selected_staff_UI->name,
                'access' => $this->selected_access->name,
            ];
        }

        $this->resetStaffInputs();
    }

    public function resetStaffInputs()
    {
        $this->selected_role = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];
        $this->selected_access = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];
        $this->selected_staff_UI = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];
    }

    public function deleteProjectManager($index)
    {
        if (isset($this->list_of_project_manager[$index])) {
            unset($this->list_of_project_manager[$index]);
        }
    }

    public function deletePsychologyUser($index)
    {
        if (isset($this->list_of_psychology_user[$index])) {
            unset($this->list_of_psychology_user[$index]);
        }
    }

    public function deleteSupervisor($index)
    {
        if (isset($this->list_of_supervisor[$index])) {
            unset($this->list_of_supervisor[$index]);
        }
    }

    public function deleteSupport($index)
    {
        if (isset($this->list_of_support[$index])) {
            unset($this->list_of_support[$index]);
        }
    }

    public function testModalHandler($close = false)
    {
        if ($close == true) {
            $this->isTestDropdownOpen = false;
            return;
        }
        $this->isTestDropdownOpen = true;
    }

    public function selectTest($test_id, $test_parent_id, $test_name, $test_description, $duration, $total_questions)
    {
        $this->selectedTest = (object) [
            'id' => $test_id, // scheduled test id
            'test_parent_id' => $test_parent_id, // test id
            'title' => $test_name,
            'description' => $test_description,
            'duration' => $duration,
            'totalQuestion' => $total_questions,
        ];

        $this->testModalHandler(true);
    }

    public function checkIfAllProjectInputValid()
    {
        $test_date_is_valid = $this->validate(['test_date' => 'required']);
        if ($test_date_is_valid === 'not valid') {
            return false;
        }

        if ($this->selected_start_time->id === null || $this->selected_start_time->id === '') {
            $this->showStartTimeValidationMessage = true;
            return false;
        }

        if ($this->selected_end_time->id === null || $this->selected_end_time->id === '') {
            $this->showEndTimeValidationMessage = true;
            return false;
        }

        if ($this->selected_shift->id === null || $this->selected_shift->id === '') {
            $this->showShiftValidationMessage = true;
            return false;
        }

        $pricing_category_is_valid = $this->validate(['pricing_category' => 'required']);
        if ($pricing_category_is_valid === 'not valid') {
            return false;
        }

        if ($this->pricing_category === 'paid' && ($this->test_price === null || $this->test_price === '')) {
            $this->showTestPriceValidationMessage = true;
            $this->validate(['test_price' => 'required']);
            return false;
        }
    }

    public function resetTestPrice()
    {
        if ($this->test_price !== '') {
            $this->reset('test_price');
        }
    }

    public function resetPackagePrice()
    {
        if ($this->package_price !== '') {
            $this->reset('package_price');
        }
    }

    public function setStartTime()
    {
        $this->selected_end_time = date(
            'H:i',
            strtotime("+{$this->selectedTest->duration} minutes", strtotime($this->selected_start_time)),
        );
    }

    public function addScheduledTest()
    {
        $all_input_valid = $this->checkIfAllProjectInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $formatted_test_price = str_replace(',', '', $this->test_price);

        $this->list_of_scheduled_test[] = (object) [
            'id' => $this->selectedTest->id,
            'test_parent_id' => $this->selectedTest->test_parent_id,
            'title' => $this->selectedTest->title,
            'description' => $this->selectedTest->description,
            'date' => $this->test_date,
            'duration' => $this->selectedTest->duration,
            'totalQuestion' => $this->selectedTest->totalQuestion,
            'start_time' => $this->selected_start_time->name,
            'end_time' => $this->selected_end_time->name,
            'price' => (int) $formatted_test_price,
            'pricing_category' => $this->pricing_category,
            'shift' => $this->selected_shift->id,
        ];

        $this->total_initial_price = $this->addScheduledTestPrice((int) $formatted_test_price);
        $this->dispatch('scheduled test added');
    }

    public function deleteTest($index)
    {
        if (isset($this->list_of_scheduled_test[$index])) {
            $this->total_initial_price = $this->subtractScheduledTestPrice($this->list_of_scheduled_test[$index]);
            unset($this->list_of_scheduled_test[$index]);
        }
    }

    public function addScheduledTestPrice($price)
    {
        if (isset($this->list_of_scheduled_test)) {
            foreach ($this->list_of_scheduled_test as $scheduled_test) {
                $this->total_initial_price += $price;
                return $this->total_initial_price;
            }
        }
    }

    public function subtractScheduledTestPrice($scheduled_test)
    {
        if (isset($scheduled_test)) {
            foreach ($this->list_of_scheduled_test as $scheduled_test) {
                $this->total_initial_price -= $scheduled_test->price;
                return $this->total_initial_price;
            }
        }
    }

    #[On('the thumbnail is not empty')]
    public function uploadedImageTemporary($thumbnail)
    {
        $this->image = $thumbnail;
    }

    public function checkProjectNameIsValid()
    {
        try {
            $this->validate([
                'project_name' => 'required',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $project_name_field = array_key_first($e->validator->failed());
            $this->dispatch('project name failed', $project_name_field);
            return 'not valid';
        }
    }

    public function checkIfAllInputValid()
    {
        $project_name_is_valid = $this->checkProjectNameIsValid();
        if ($project_name_is_valid === 'not valid') {
            return false;
        }

        if (empty($this->target_company)) {
            $this->dispatch('target company is empty');
            $this->showCompanyValidationMessage = true;
            return false;
        }

        if (empty($this->list_of_scheduled_test)) {
            $this->dispatch('scheduled test is empty');
            $this->showScheduledTestValidationMessage = true;
            return false;
        }

        if ($this->isTestPackage && ($this->package_price === null || $this->package_price === '')) {
            $this->showPackagePriceValidationMessage = true;
            $this->validate(['package_price' => 'required']);
            return false;
        }
    }

    public function addProject()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $this->confirmation_message =
            'Proyek akan dipublikasikan untuk semua target klien, pastikan data yang diinput sudah benar.';
        $this->isConfirmationModalOpen = true;
    }

    #[On('confirm')]
    public function confirm(bool|string $close)
    {
        if ($close === 'close') {
            $this->isConfirmationModalOpen = false;
            return;
        }

        if ($close === true) {
            $this->save();
        }
        $this->isConfirmationModalOpen = false;
    }

    public function save()
    {
        if ($this->image !== null) {
            $this->dispatch('please upload project thumbnail');
        }

        $formatted_package_price = str_replace(',', '', $this->package_price);

        $updated_project = new UpdateProject(
            $this->projectID,
            $this->testPackageID ?? null,
            $this->project_name,
            $this->target_company,
            $this->target_company[0]->name === 'Semua Klien' ? 'all' : 'single',
            $this->list_of_project_manager,
            $this->list_of_psychology_user,
            $this->list_of_supervisor,
            $this->list_of_support,
            $this->list_of_scheduled_test,
            $this->content,
            $formatted_package_price === '' ? null : $formatted_package_price,
            $this->image == null ? $this->existing_image : $this->image,
            $this->isTestPackage,
        );

        $this->projectService->updateProject($updated_project);
        $this->redirectRoute('projects', navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('projects/{id}/detail', $this->projectID, navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('projects/{id}/detail', $this->projectID, navigate: true);
    }
};
?>

<div class="flex w-full flex-col gap-y-5 overflow-y-auto p-8 pb-10">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <x-toast-success />
    <x-toast-error />

    <div class="flex w-full flex-col gap-2">
        <x-forms.input-label for="project_name" :value="__('Nama Proyek')" class="font-semibold" />
        <input
            type="text"
            name="project_name"
            id="project_name"
            wire:model.live="project_name"
            autocomplete="off"
            class="w-full border-b-[1px] border-l-0 border-r-0 border-t-0 border-[#E4E4E4] bg-transparent p-0 text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
        />
        <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
            @error('project_name')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="flex flex-col gap-2">
        <x-cards.project-group-card
            title="{{__('Target')}}"
            description="{{__('Masukkan detil perusahaan atau klien untuk proyek ini')}}"
        >
            <div class="flex flex-col gap-[15px]" id="target-company">
                <div class="grid grid-cols-12 gap-5">
                    <div class="col-span-4" x-data="{ isDropdownOpen: false }">
                        <p class="text-sm font-semibold">{{ __('Perusahaan') }}</p>
                        <livewire:components.selectbox
                            :data_source="$list_of_company"
                            :selected_option="$selected_company->name"
                        />
                    </div>
                    <div class="col-span-4" x-data="{ isDropdownOpen: false }">
                        <p class="text-sm font-semibold">PIC</p>
                        <livewire:components.selectbox
                            :data_source="$list_of_pic_name"
                            :selected_option="$selected_pic_name->name"
                            disabled="{{ $selected_company->id === '' || $selected_company->name === 'Semua Klien' ? 'disabled' : '' }}"
                        />
                    </div>
                    <div class="col-span-4" x-data="{ isDropdownOpen: false }">
                        <p class="text-sm font-semibold">{{ __('Nomor Kontak') }}</p>
                        <div class="flex w-full">
                            <div x-data="{ isSelectBoxOpen: false }">
                                <div
                                    x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                    class="{{ $selected_pic_name->id === '' ? 'pointer-events-none bg-medium-gray' : 'cursor-pointer bg-white' }} relative z-10 flex h-[48px] items-center justify-between gap-2 rounded-l-lg border px-4 text-[15px] font-medium text-secondary-gray"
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
                                    value="{{ $pic_phone_number }}"
                                    onkeypress="return /[0-9]/i.test(event.key)"
                                    {{ $selected_pic_name->id === '' ? 'disabled' : '' }}
                                    class="{{ $selected_pic_name->id === '' ? 'bg-medium-gray' : 'bg-white' }} h-12 w-full select-none rounded-r-lg border border-l-[0px] border-gray-200 px-4 py-2.5 text-gray-500 shadow-text-input outline-none ring-0 focus:border-gray-200 focus:outline-none focus:ring-0"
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
                        <div class="grid grid-cols-12 gap-5 text-sm">
                            <div class="col-span-4">
                                <p class="text pl-4">{{ $company->name }}</p>
                                <hr class="my-3 border-light-blue" />
                            </div>
                            <div class="col-span-4">
                                <p class="pl-4">{{ $company->pic_name }}</p>
                                <hr class="my-3 border-light-blue" />
                            </div>
                            <div class="col-span-3">
                                <p class="pl-4">{{ $company->phone_number }}</p>
                                <hr class="my-3 border-light-blue" />
                            </div>
                            <div class="pl-7" wire:click="deleteCompany({{ $index }})">
                                <x-icon-trash-2 class="h-6 w-6 cursor-pointer text-solid-red" />
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </x-cards.project-group-card>

        @if ($this->showCompanyValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi Target</p>
        @endif
    </div>

    <x-cards.project-group-card
        title="{{__('Staff Bertugas')}}"
        description="{{__('Pilih staff yang akan bertugas pada proyek ini')}}"
    >
        <div class="grid grid-cols-12 gap-5 font-semibold">
            <div class="col-span-3" x-data="{ isDropdownOpen: false }">
                <p class="text-sm">{{ __('Peran') }}</p>
                <livewire:components.selectbox :data_source="$list_of_role" :selected_option="$selected_role->name" />
            </div>
            <div class="col-span-3" x-data="{ isDropdownOpen: false }">
                <p class="text-sm">{{ __('Akses') }}</p>
                <livewire:components.selectbox
                    :data_source="$list_of_access"
                    :selected_option="$selected_access->name"
                />
            </div>

            <div class="col-span-6" x-data="{ isDropdownOpen: false }">
                <p class="text-sm">{{ __('Nama') }}</p>
                <div class="flex flex-1 gap-4">
                    <div class="w-full">
                        <livewire:components.selectbox
                            :data_source="$list_of_staff_UI"
                            :selected_option="$selected_staff_UI->name"
                        />
                    </div>

                    <x-buttons.primary-button
                        wire:click="addStaff"
                        type="button"
                        :disabled="$this->selected_role->id === '' || $this->selected_access->id === '' || $this->selected_staff_UI->id === '' ? true : false"
                        class="transition-300 flex shrink-0 items-center gap-x-2 rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-2 text-[15px] text-sm font-semibold text-blue-ui hover:bg-blue-200"
                    >
                        <x-icon-plus class="h-6 w-6" />

                        {{ __('Tambah Staff') }}
                    </x-buttons.primary-button>
                </div>
            </div>
        </div>

        <div class="mt-[15px] flex w-full flex-wrap overflow-hidden rounded-lg bg-white">
            <div class="w-1/2 space-y-5 p-5">
                <div class="flex flex-col gap-4">
                    <div class="flex gap-2">
                        <p class="w-32 max-w-32 text-xs font-medium text-light-grey">{{ __('Manager Proyek') }}</p>
                        <hr class="m-auto block w-full" />
                    </div>
                    @if (isset($this->list_of_project_manager))
                        @foreach ($this->list_of_project_manager as $index => $project_manager)
                            <div wire:key="{{ $index }}" class="flex justify-between">
                                <div class="flex gap-2">
                                    <x-icon-user class="my-auto h-4 w-4" />
                                    <p class="my-auto text-sm font-medium">{{ $project_manager->name }}</p>
                                    <x-badge
                                        name="{{ $project_manager->access }}"
                                        class="border-badge-outline-blue bg-blue-ui px-2 py-1 font-inter text-xs font-medium text-white"
                                    />
                                </div>
                                @if (! $project_manager->is_default)
                                    <x-icon-minus-circle
                                        class="my-auto h-6 w-6 cursor-pointer text-medium-red"
                                        wire:click="deleteModalHandler('{{ $index }}' , 'Staff', '{{ $project_manager->name }}', 'Manager Proyek')"
                                    />
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="flex flex-col gap-4">
                    <div class="flex gap-2">
                        <p class="w-16 max-w-16 text-xs font-medium text-light-grey">{{ __('Psikolog') }}</p>
                        <hr class="m-auto block w-full" />
                    </div>
                    @if (isset($this->list_of_psychology_user))
                        @foreach ($this->list_of_psychology_user as $index => $psychology_user)
                            <div wire:key="{{ $index }}" class="flex justify-between">
                                <div class="flex gap-2">
                                    <x-icon-user class="my-auto h-4 w-4" />
                                    <p class="my-auto text-sm font-medium">{{ $psychology_user->name }}</p>
                                    <x-badge
                                        name="{{ $psychology_user->access }}"
                                        class="border-badge-outline-blue bg-blue-ui px-2 py-1 font-inter text-xs font-medium text-white"
                                    />
                                </div>

                                <x-icon-minus-circle
                                    class="my-auto h-6 w-6 cursor-pointer text-medium-red"
                                    wire:click="deleteModalHandler('{{ $index }}' , 'Staff', '{{ $psychology_user->name }}', 'Psikolog')"
                                />
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="w-1/2 space-y-5 p-5">
                <div class="flex flex-col gap-4">
                    <div class="flex gap-2">
                        <p class="w-20 max-w-20 text-xs font-medium text-light-grey">Supervisor</p>
                        <hr class="m-auto block w-full" />
                    </div>
                    @if (isset($this->list_of_supervisor))
                        @foreach ($this->list_of_supervisor as $index => $supervisor)
                            <div wire:key="{{ $index }}" class="flex justify-between">
                                <div class="flex gap-2">
                                    <x-icon-user class="my-auto h-4 w-4" />
                                    <p class="my-auto text-sm font-medium">{{ $supervisor->name }}</p>
                                    <x-badge
                                        name="{{ $supervisor->access }}"
                                        class="border-badge-outline-blue bg-blue-ui px-2 py-1 font-inter text-xs font-medium text-white"
                                    />
                                </div>
                                <x-icon-minus-circle
                                    class="my-auto h-6 w-6 cursor-pointer text-medium-red"
                                    wire:click="deleteModalHandler('{{ $index }}' , 'Staff', '{{ $supervisor->name }}', 'Supervisor')"
                                />
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="flex flex-col gap-4">
                    <div class="flex gap-2">
                        <p class="w-14 max-w-14 text-xs font-medium text-light-grey">Support</p>
                        <hr class="m-auto block w-full" />
                    </div>
                    @if (isset($this->list_of_support))
                        @foreach ($this->list_of_support as $index => $support)
                            <div wire:key="{{ $index }}" class="flex justify-between">
                                <div class="flex gap-2">
                                    <x-icon-user class="my-auto h-4 w-4" />
                                    <p class="my-auto text-sm font-medium">{{ $support->name }}</p>
                                    <x-badge
                                        name="{{ $support->access }}"
                                        class="border-badge-outline-blue bg-blue-ui px-2 py-1 font-inter text-xs font-medium text-white"
                                    />
                                </div>
                                <x-icon-minus-circle
                                    class="my-auto h-6 w-6 cursor-pointer text-medium-red"
                                    wire:click="deleteModalHandler('{{ $index }}' , 'Staff', '{{ $support->name }}', 'Support')"
                                />
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </x-cards.project-group-card>

    <div class="flex flex-col gap-2">
        <x-cards.project-group-card title="{{__('Buat Paket')}}">
            <p>{{ __('Pilih Tes') }}</p>
            <div class="mt-[15px] w-full overflow-y-visible rounded-lg border bg-white p-6" id="scheduled-test-section">
                <div class="flex w-full justify-between">
                    @if (is_null($this->selectedTest))
                        <p class="text-sm font-semibold">{{ __('Anda harus memilih tes terlebih dahulu') }}</p>
                    @else
                        <p>{{ $this->selectedTest->title }}</p>
                    @endif
                    <x-buttons.primary-button
                        type="button"
                        disabled
                        class="transition-300 shrink-0 rounded-lg border border-blue-ui bg-white px-3 py-2 text-center font-inter text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                        wire:click="testModalHandler"
                    >
                        {{ __('Pilih Tes') }}
                    </x-buttons.primary-button>
                </div>
                @if (! is_null($this->selectedTest))
                    <div class="flex w-full">
                        <div class="mr-[60px] w-[410px] text-sm text-secondary-gray">
                            <p>{{ $this->selectedTest->description }}</p>
                        </div>
                        <div class="mr-[100px] text-sm text-secondary-gray">
                            <p>{{ __('Jumlah Soal') }}</p>
                            <p class="font-medium text-[#1F2937]">{{ $this->selectedTest->totalQuestion }}</p>
                        </div>
                        <div class="text-sm text-secondary-gray">
                            <p>{{ __('Durasi') }}</p>
                            <p class="font-medium text-[#1F2937]">{{ $this->selectedTest->duration }}</p>
                            {{ __('Menit') }}
                        </div>
                    </div>
                @endif

                <hr class="mb-[30px] mt-5" />
                <div class="flex w-full flex-wrap gap-x-5">
                    <div class="flex w-full gap-x-5">
                        <div class="flex-1 shrink-0" x-data="{ isDropdownOpen: false }">
                            <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">{{ __('Tanggal') }}</p>
                            <input
                                type="date"
                                name="date"
                                id="date"
                                {{ $this->selectedTest === null ? 'disabled' : '' }}
                                class="{{ $this->selectedTest === null ? 'bg-medium-gray' : 'bg-white' }} w-full flex-1 select-none rounded-lg border border-gray-200 px-4 py-2.5 text-gray-500 shadow-text-input outline-none ring-0"
                                wire:model.live="test_date"
                            />
                            <x-forms.input-error :messages="$errors->get('test_date')" class="mt-2" />
                        </div>
                        <div class="flex flex-1 shrink-0 flex-col gap-2" x-data="{ isDropdownOpen: false }">
                            <div>
                                <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">{{ __('Jam Mulai') }}</p>
                                <input
                                    type="time"
                                    wire:model.live="selected_start_time"
                                    wire:input="setStartTime()"
                                    @class([
                                        'w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input',
                                        'bg-medium-gray' => $this->selectedTest === null,
                                        'bg-white' => $this->selectedTest !== null,
                                    ])
                                />
                            </div>
                            @if ($this->showStartTimeValidationMessage)
                                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                            @endif
                        </div>
                        <div class="flex flex-1 shrink-0 flex-col gap-2" x-data="{ isDropdownOpen: false }">
                            <div>
                                <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">
                                    {{ __('Jam Selesai') }}
                                </p>
                                <input
                                    type="time"
                                    wire:model="selected_end_time"
                                    class="w-full select-none rounded-lg border border-gray-200 bg-medium-gray px-4 py-2.5 shadow-text-input"
                                    disabled
                                />
                            </div>
                            @if ($this->showEndTimeValidationMessage)
                                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                            @endif
                        </div>
                        <div class="flex flex-1 shrink-0 flex-col gap-2" x-data="{ isDropdownOpen: false }">
                            <div>
                                <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">Shift</p>
                                <livewire:components.selectbox
                                    :data_source="$list_of_shift"
                                    :selected_option="$selected_shift->name"
                                    disabled="{{ $selectedTest === null ? 'disabled' : '' }}"
                                />
                            </div>
                            @if ($this->showShiftValidationMessage)
                                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-[30px] flex w-full gap-x-[100px]">
                    <div
                        class="{{ $this->selectedTest == null ? 'opacity-20' : '' }} relative mt-[7.5px] inline-block w-fit"
                    >
                        <label for="free" class="flex items-center gap-x-4">
                            <input
                                type="radio"
                                name="type"
                                id="free"
                                value="free"
                                wire:model.live="pricing_category"
                                wire:change="resetTestPrice"
                            />
                            <p>{{ __('Gratis') }}</p>
                        </label>
                        <label for="paid" class="mt-[10px] flex items-center gap-x-4">
                            <input type="radio" name="type" id="paid" value="paid" wire:model.live="pricing_category" />
                            <p>{{ __('Berbayar') }}</p>
                        </label>
                        <x-forms.input-error :messages="$errors->get('pricing_category')" class="mt-2" />
                    </div>
                    <label for="price" class="flex flex-1 flex-col gap-1">
                        <div>
                            <p class="mb-[10px] text-[14px] font-semibold text-[#1F2937]">{{ __('Harga') }}</p>
                            <input
                                type="text"
                                name="price"
                                id="price"
                                autocomplete="off"
                                x-mask:dynamic="$money($input)"
                                onkeypress="return /[0-9]/i.test(event.key)"
                                {{ $selectedTest === null || $pricing_category === null || $pricing_category === 'free' ? 'disabled' : '' }}
                                class="texts-gray-500 {{ $selectedTest === null || $pricing_category === null || $pricing_category === 'free' ? 'bg-medium-gray text-medium-grey' : 'bg-white text-gray-500' }} w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                                wire:model.live="test_price"
                            />
                        </div>

                        @if ($this->showTestPriceValidationMessage)
                            <x-forms.input-error :messages="$errors->get('test_price')" />
                        @endif
                    </label>
                </div>
                <hr class="mb-[30px] mt-5" />
                <button
                    wire:click="addScheduledTest"
                    {{ $selectedTest === null ? 'disabled' : '' }}
                    class="{{ $selectedTest === null ? 'bg-slate-400/10 text-medium-grey' : 'cursor-pointer bg-yellow-ui text-[#483E00]' }} rounded-lg px-3 py-3 text-[15px] font-semibold"
                >
                    {{ __('Tambah Tes') }}
                </button>
            </div>

            <div id="scheduled-test-list">
                @if (! empty($this->list_of_scheduled_test))
                    <div class="mb-[15px] mt-[35px] flex w-full items-center gap-x-4">
                        <div class="h-[1px] w-full bg-[#1982D2]"></div>
                        <p class="whitespace-nowrap text-[16px] font-medium text-blue-ui">{{ __('Daftar Tes') }}</p>
                        <div class="h-[1px] w-full bg-[#1982D2]"></div>
                    </div>

                    <div class="thin-scrollbar flex w-full gap-x-5 overflow-x-auto">
                        @foreach ($this->list_of_scheduled_test as $index => $scheduled_test)
                            <div
                                class="flex h-[370px] w-[305px] shrink-0 flex-col gap-y-4 rounded-xl border bg-white p-5"
                            >
                                <div class="flex w-full justify-between">
                                    <p class="text-[16px] font-semibold text-[#1F2937]">
                                        {{ $scheduled_test->title }}
                                    </p>
                                </div>
                                <p class="text-sm text-secondary-gray">{{ $scheduled_test->description }}</p>
                                <div class="flex w-full gap-x-[30px]">
                                    <div class="flex-1">
                                        <div class="mb-5">
                                            <p class="text-xs text-secondary-gray">{{ __('Tanggal') }}</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ date_format(new DateTime($scheduled_test->date), 'd/m/Y') }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">{{ __('Waktu Pengerjaan') }}</p>
                                            <p class="whitespace-nowrap text-[14px] font-medium text-[#1F2937]">
                                                {{ $this->dateService->getFormattedTimes($scheduled_test->start_time, $scheduled_test->end_time) }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="mb-5">
                                            <p class="w-28 truncate text-xs text-secondary-gray">
                                                {{ __('Jumlah Soal') }}
                                            </p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $scheduled_test->totalQuestion }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">{{ __('Durasi') }}</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $scheduled_test->duration }} {{ __('Menit') }}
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
                                        <p class="text-[9px] font-normal italic text-secondary-gray">
                                            {{ __('Belum termasuk Ppn 10%') }}
                                        </p>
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
            </div>
        </x-cards.project-group-card>
        @if ($this->showScheduledTestValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi Paket</p>
        @endif
    </div>

    <x-cards.project-group-card
        title="{{__('Pengaturan Paket')}}"
        description="{{__('Anda dapat mengelompokan semua tes')}}"
    >
        <div class="flex flex-col gap-[15px]">
            <div class="flex w-full gap-x-[40px]">
                <div class="">
                    <h1 class="text-sm font-semibold text-[#1F2937]">{{ __('Kelompokan Tes menjadi Paket Tes') }}</h1>
                    <p class="mb-4 text-xs text-[#1F2937]">
                        {{ __('Harga paket akan menggantikan harga dari tiap-tiap tes') }}
                    </p>
                    <label
                        for="group_test"
                        disabled
                        class="transition-300 relative flex h-[28px] w-[50px] cursor-not-allowed items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                    >
                        <label
                            for="group_test"
                            disabled
                            class="transition-300 h-[100%] w-1/2 cursor-not-allowed rounded-full bg-white has-[:checked]:translate-x-full"
                        >
                            <input
                                type="checkbox"
                                class="hidden"
                                name="group_test"
                                id="group_test"
                                disabled
                                wire:model.live="isTestPackage"
                                wire:change="resetPackagePrice"
                            />
                        </label>
                    </label>
                </div>
                @if ($this->isTestPackage)
                    <div class="space-y-2">
                        <h1 class="text-sm font-semibold text-[#1F2937]">{{ __('Total Harga Awal') }}</h1>
                        <div>
                            <p class="text-[20px] font-semibold text-blue-ui">
                                @currency($this->total_initial_price)
                            </p>
                            <p class="text-[9px] font-normal italic text-secondary-gray">
                                {{ __('Harga belum termasuk Ppn 10%') }}
                            </p>
                        </div>
                    </div>
                @endif

                <div class="flex flex-1 flex-col gap-2">
                    <p class="text-sm font-semibold">{{ __('Harga Paket') }}</p>
                    <input
                        type="text"
                        name="price"
                        id="price"
                        wire:model.live="package_price"
                        x-mask:dynamic="$money($input)"
                        disabled
                        onkeypress="return /[0-9]/i.test(event.key)"
                        class="{{ ! $this->isTestPackage ? 'bg-medium-gray text-medium-grey' : 'bg-white text-gray-500' }} w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                    />
                    @if ($this->showPackagePriceValidationMessage)
                        <x-forms.input-error :messages="$errors->get('package_price')" />
                    @endif
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <p class="text-sm font-semibold">{{ __('Deskripsi Paket') }}</p>
                <x-tiptap-editor wire:model="content" :isEditable="false"></x-tiptap-editor>
            </div>
        </div>
    </x-cards.project-group-card>

    <div>
        <p class="mb-2 text-lg font-semibold">{{ __('Unggah Sampul Foto') }}</p>
        <livewire:components.image-uploader
            :image="$image"
            :withPreview="true"
            :is_use_exsiting_image="true"
            :existing_image="$existing_image"
        />
    </div>

    <div class="flex gap-4">
        <x-buttons.primary-button
            wire:click="addProject"
            wire:loading.attr="disabled"
            class="transition-300 w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
        >
            {{ __('Ubah Proyek') }}
        </x-buttons.primary-button>

        <x-buttons.primary-button
            type="button"
            :disabled="false"
            wire:click="cancel"
            class="transition-300 w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
        >
            {{ __('Batal') }}
        </x-buttons.primary-button>
    </div>

    @if ($this->isTestDropdownOpen)
        <div
            class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/40"
            wire:click="testModalHandler(true)"
        >
            <div class="flex h-[620px] w-[1024px] flex-col rounded-3xl bg-white" onclick="event.stopPropagation()">
                <div class="flex w-full justify-between p-[30px]">
                    <p class="text-2xl font-semibold text-[#1F2937]">{{ __('Pilih Tes') }}</p>
                    <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                </div>
                @if ($this->list_of_test)
                    <div class="thin-scrollbar flex flex-1 flex-col gap-y-[30px] overflow-y-auto bg-white p-[30px]">
                        @foreach ($this->list_of_test->tests as $test)
                            <div class="flex h-fit w-full gap-x-5 border-b pb-[30px]">
                                <div
                                    class="h-[200px] w-[340px] overflow-hidden rounded-lg bg-cover bg-center"
                                    style="
                                        background-image: url('{{ $test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}');
                                    "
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
                                            <p class="text-xs text-secondary-gray">{{ __('Total Soal') }}</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $test->total_questions }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs text-secondary-gray">{{ __('Durasi') }}</p>
                                            <p class="text-[14px] font-medium text-[#1F2937]">
                                                {{ $test->duration }} {{ __('Menit') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <button
                                        class="transition-300 rounded-lg border border-blue-ui px-[16px] py-[14px] text-[15px] text-sm font-semibold text-blue-ui hover:bg-blue-200"
                                        wire:click="selectTest('{{ $test->id }}', '{{ $test->id }}',  '{{ $test->name }}', '{{ str_replace("\n", '', $test->description) }}', '{{ $test->duration }}', '{{ $test->total_questions }}')"
                                    >
                                        {{ __(__('Pilih')) }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="pl-[30px]">{{ __('Tidak ada tes') }}</p>
                @endif
            </div>
        </div>
    @endif

    @if ($this->isModalDataOpen)
        <livewire:components.delete-modal
            :title="$modalMetadata->title"
            :data="$modalMetadata->data"
            :message="$modalMetadata->message"
        />
    @endif

    @if ($this->isWarningModalOpen)
        <livewire:components.warning-modal :message="$warning_message" />
    @endif

    @if ($this->isConfirmationModalOpen)
        <livewire:components.confirmation-modal
            :message="$confirmation_message"
            positive_confirm_text="{{ __('Publikasikan') }}"
            negative_confirm_text="{{ __('Cek ulang data') }}"
        />
    @endif

    <livewire:components.chat-drawer />
</div>

@script
    <script>
        document.getElementById('project_name').focus();

        Livewire.on('project name failed', (invalidFieldId) => {
            const field = document.getElementById(invalidFieldId);
            if (field) {
                field.scrollIntoView({ behavior: 'smooth' });
                field.focus();
            }
        });

        Livewire.on('target company is empty', () => {
            const field = document.getElementById('target-company');
            if (field) {
                field.scrollIntoView({ behavior: 'smooth' });
            }
        });

        Livewire.on('scheduled test is empty', () => {
            const field = document.getElementById('scheduled-test-section');
            if (field) {
                field.scrollIntoView({ behavior: 'smooth' });
            }
        });

        Livewire.on('scheduled test added', () => {
            const field = document.getElementById('scheduled-test-list');
            if (field) {
                field.scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
@endscript
