<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use App\Imports\UsersImport;
use Illuminate\Support\Facades\Session;

use App\Services\DateService;
use App\Services\UserService;
use App\Services\VoucherService;
use App\Services\RandomizeService;
use Livewire\WithFileUploads;
use App\DTO\Tests\UpdateParticipantTest;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userService;
    private $voucherService;
    private $dateService;
    private $randomizeService;

    public $file;
    public $first_load = false; // empty on first load

    #[Locked]
    public string $purchased_test_id;

    #[Url]
    public $page = '1';

    public $itemsPerPage = 5;
    public $maximumDate = null;

    public $availableStatus = [''];
    public $currentPage = 1;

    public $selectedParticipantCandidate = [];
    public $selectedExistingParticipantCandidate = [];
    public $list_participant = [];
    public $searchQuery = '';
    public $filterByStatus = '';

    public $showModalImportParticipants = false;
    public $showModalExistingParticipants = false;
    public $showModalInputParticipants = false;
    public $showModalUpdateParticipants = false;
    public $targeted_participant_id = '';

    public $filtered_items;
    public $rendered_items;

    public $purchased_test;

    public $breadcrumbs = [];

    public $participant_data = [];
    public $imported_data = null;

    public $list_participant_candidate = [];
    public $list_existing_participant_candidate = [];

    public $participant_counter = 0;
    public $row_counter = 0;
    public $selected_participant_candidate = [];
    public $selected_existing_participant_candidate = [];

    public $maximum_participants = 0;
    public $isParticipantLimitReached = false;
    public $participant_limit_message = '';

    public $isConfirmationModalOpen = false;
    public $isDeleteConfirmationModalOpen = false;
    public $confirmation_message = '';
    public $isShowModalNewParticipant = false;

    public $filter_number = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50];
    public $selected_filter_number;

    #[Validate('required')]
    public string $full_name = '';

    #[Validate('required')]
    public string $email_address = '';

    public string $gender_type = '';
    public string $birth_date = '';
    public string $age = '';

    public $showBirthdateValidationMessage = '';
    public $showGenderValidationMessage = '';

    public function boot()
    {
        $this->voucherService = new VoucherService();
        $this->dateService = new DateService();
        $this->userService = new UserService();
        $this->randomizeService = new RandomizeService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Voucher',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Distribusi'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
            $this->purchased_test_id,
            $this->page,
            $this->itemsPerPage,
        );

        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();

        $this->participant_counter = $this->purchased_test->total_reedemed_voucher;

        if (count($this->purchased_test->all_participants->participants) === 0) {
            $this->first_load = true;
            $this->participant_data = [];
        }

        if (count($this->purchased_test->all_participants->participants) > 0) {
            $this->first_load = false;
            $this->participant_data = $this->purchased_test->all_participants->participants;

            $this->maximum_participants =
                $this->purchased_test->total_voucher - $this->purchased_test->total_reedemed_voucher;
        }

        $this->list_participant = array_fill(0, count($this->participant_data), false);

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

    public function rules()
    {
        return [
            'full_name' => 'required|string|max:255',
            'email_address' => 'required|string|email|max:255',
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ];
    }

    protected function messages()
    {
        return [
            'full_name.required' => 'Silahkan isi',
            'email_address.required' => 'Silahkan isi',
        ];
    }

    public function checkMaximumParticipant()
    {
        if ($this->participant_counter === $this->purchased_test->total_voucher) {
            $this->isParticipantLimitReached = true;
        }
        if ($this->participant_counter < $this->purchased_test->total_voucher) {
            $this->isParticipantLimitReached = false;
        }
    }

    public function extractData()
    {
        $this->validateOnly('file');

        $userCollections = (new UsersImport())->toCollection($this->file);
        $this->users = collect($userCollections[0])
            ->skip(1)
            ->map(function ($item, $index) {
                return (object) [
                    'id' => $index,
                    'user_id' => null, // id pengguna yang terdaftar di database.
                    'name' => $item[0],
                    'email' => $item[1],
                    'gender' => $item[2],
                    'birthdate' => $item[3],
                    'voucher_code' => $this->randomizeService->setVoucherCode(),
                    'voucher_status' => null,
                ];
            })
            ->all();

        $this->users = array_values($this->users);
        $this->users = array_map(function ($user) {
            $formatted_birthdate = null;

            if (! is_string($user->birthdate)) {
                $formatted_birthdate = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($user->birthdate);
            } else {
                $formatted_birthdate = DateTime::createFromFormat('d/m/Y', $user->birthdate);
            }

            $this->checkMaximumParticipant();
            $user->birthdate = $formatted_birthdate->format('d/m/Y');
            $user->age = $this->userService->getParticipantAge($formatted_birthdate);

            return $user;
        }, $this->users);

        $this->list_participant_candidate = [];

        $this->list_participant_candidate = $this->users;
        $this->selectedParticipantCandidate = array_fill(0, count($this->list_participant_candidate), false);
    }

    public function extractExistingParticipantCandidate()
    {
        $this->list_existing_participant_candidate = [];
        $list_existing_participant = $this->voucherService->getAllStaffInCompany();

        if ($list_existing_participant === null) {
            $this->list_existing_participant_candidate = [];
        }

        if ($list_existing_participant !== null) {
            $list_existing_participant_mapped = array_map(function ($existing_participant) {
                $existing_participant->voucher_code = $this->randomizeService->setVoucherCode();
                $existing_participant->voucher_status = 'active';
                return $existing_participant;
            }, $list_existing_participant);

            $this->list_existing_participant_candidate = $list_existing_participant_mapped;
            $this->selectedExistingParticipantCandidate = array_fill(
                0,
                count($this->list_existing_participant_candidate),
                false,
            );
        }
    }

    // untuk partisipan tamu
    public function addSelectedParticipantCandidate()
    {
        $this->selected_participant_candidate = [];

        foreach ($this->list_participant_candidate as $key => $data) {
            if ($this->selectedParticipantCandidate[$key]) {
                array_push($this->selected_participant_candidate, $data);
            }
        }

        if (! empty($this->selected_participant_candidate)) {
            $new_participant = $this->voucherService->addGuestParticipant(
                $this->purchased_test_id,
                $this->selected_participant_candidate,
            );

            if ($new_participant === 'Partisipan sudah terdaftar, silahkan tambah peserta baru.') {
                $this->dispatch(
                    'show-toast-error',
                    title: __('Peserta Tes'),
                    description: __('Partisipan sudah terdaftar, silahkan tambah peserta baru'),
                );
                return;
            }

            if (count($this->participant_data) === 0) {
                $this->participant_data = $new_participant;
            } else {
                $this->participant_data = array_merge($this->participant_data, $new_participant);
            }

            if ($this->participant_data !== null) {
                $this->dispatch(
                    'show-toast-success',
                    title: __('Peserta Tes'),
                    description: __('Peserta tes berhasil ditambahkan'),
                );

                $this->first_load = false;
                $this->list_participant = array_fill(0, count($this->participant_data), false);
                $this->selectedParticipantCandidate = array_fill(0, count($this->list_participant_candidate), false);

                $this->showModalImportParticipants = false;
                $this->isShowModalNewParticipant = false;

                $this->participant_limit_message = '';
                $this->participant_counter = $this->purchased_test->total_redeemed_voucher ?? 0;
                $this->list_participant_candidate = [];
            }
        }
    }

    //untuk partisipan staff
    public function addSelectedExistingParticipantCandidate()
    {
        $this->selected_existing_participant_candidate = [];

        foreach ($this->list_existing_participant_candidate as $key => $data) {
            if ($this->selectedExistingParticipantCandidate[$key]) {
                array_push($this->selected_existing_participant_candidate, $data);
            }
        }

        if (! empty($this->selected_existing_participant_candidate)) {
            $new_participant = $this->voucherService->addExistingParticipant(
                $this->purchased_test_id,
                $this->selected_existing_participant_candidate,
            );

            if ($new_participant === 'Partisipan sudah terdaftar, silahkan tambah peserta baru.') {
                $this->dispatch(
                    'show-toast-error',
                    title: __('Peserta Tes'),
                    description: __('Partisipan sudah terdaftar, silahkan tambah peserta baru'),
                );
                return;
            }

            if (count($this->participant_data) === 0) {
                $this->participant_data = $new_participant;
            } else {
                $this->participant_data = array_merge($this->participant_data, $new_participant);
            }

            if ($this->participant_data !== null) {
                $this->dispatch(
                    'show-toast-success',
                    title: __('Peserta Tes'),
                    description: __('Peserta tes berhasil ditambahkan'),
                );

                $this->first_load = false;
                $this->list_participant = array_fill(0, count($this->participant_data), false);
                $this->selectedExistingParticipantCandidate = array_fill(
                    0,
                    count($this->list_existing_participant_candidate),
                    false,
                );

                $this->showModalExistingParticipants = false;
                $this->isShowModalNewParticipant = false;

                $this->participant_limit_message = '';
                $this->participant_counter = $this->purchased_test->total_redeemed_voucher ?? 0;
                $this->list_existing_participant_candidate = [];
                $this->selected_existing_participant_candidate = [];
            }
        }
    }

    public function cancelAddParticipantCandidate()
    {
        $is_selected_participant_candidate_exist = in_array(true, $this->selectedParticipantCandidate);

        if ($is_selected_participant_candidate_exist) {
            $this->selectedParticipantCandidate = array_fill(0, count($this->list_participant_candidate), false);
        }

        $this->participant_limit_message = '';
        $this->showModalImportParticipants = false;
        $this->showModalExistingParticipants = false;

        $this->participant_counter = $this->purchased_test->total_redeemed_voucher ?? 0;
    }

    public function cancelAddExistingParticipantCandidate()
    {
        $is_selected_participant_candidate_exist = in_array(true, $this->selectedExistingParticipantCandidate);

        if ($is_selected_participant_candidate_exist) {
            $this->selectedParticipantCandidate = array_fill(
                0,
                count($this->list_existing_participant_candidate),
                false,
            );
        }

        $this->participant_limit_message = '';
        $this->showModalExistingParticipants = false;

        $this->participant_counter = $this->purchased_test->total_redeemed_voucher ?? 0;
    }

    public function selectAllParticipantCandidate()
    {
        $checkedAll = ! in_array(false, $this->selectedParticipantCandidate);

        if ($checkedAll) {
            $this->selectedParticipantCandidate = array_fill(0, count($this->list_participant_candidate), false);
            $this->participant_counter = $this->purchased_test->total_reedemed_voucher;
        } else {
            $this->selectedParticipantCandidate = array_fill(0, count($this->list_participant_candidate), true);

            $this->participant_counter += count($this->list_participant_candidate);
            if ($this->participant_counter === $this->purchased_test->total_voucher) {
                $this->isParticipantLimitReached = true;
            }
        }
    }

    public function selectAllParticipant()
    {
        $all_active = array_filter($this->participant_data, function ($item) {
            return $item->voucher_status === 'active';
        });

        $isAllSelected = count($all_active) === count(array_filter($this->list_participant));

        foreach ($all_active as $key => $item) {
            $this->list_participant[$key] = ! $isAllSelected;
        }
    }

    public function selectParticipantCandidateByRowId($row_data)
    {
        $this->selectedParticipantCandidate[$row_data] = ! $this->selectedParticipantCandidate[$row_data];

        if ($this->selectedParticipantCandidate[$row_data]) {
            $this->participant_counter++;
            if ($this->participant_counter === $this->purchased_test->total_voucher) {
                $this->isParticipantLimitReached = true;
                $this->participant_limit_message = "Jumlah Maksimum peserta yang dapat ditambahkan adalah {$this->purchased_test->total_voucher}";
            }
        } else {
            $this->participant_counter--;
            if ($this->participant_counter < $this->purchased_test->total_voucher) {
                $this->isParticipantLimitReached = false;
                $this->participant_limit_message = '';
            }
        }
    }

    public function selectExistingParticipantCandidateByRowId($row_data)
    {
        $this->selectedExistingParticipantCandidate[$row_data] = ! $this->selectedExistingParticipantCandidate[
            $row_data
        ];

        if ($this->selectedExistingParticipantCandidate[$row_data]) {
            $this->participant_counter++;
            if ($this->participant_counter === $this->purchased_test->total_voucher) {
                $this->isParticipantLimitReached = true;
                $this->participant_limit_message = "Jumlah Maksimum peserta yang dapat ditambahkan adalah {$this->purchased_test->total_voucher}";
            }
        } else {
            $this->participant_counter--;
            if ($this->participant_counter < $this->purchased_test->total_voucher) {
                $this->isParticipantLimitReached = false;
                $this->participant_limit_message = '';
            }
        }
    }

    public function selectParticipantByRowId($row_data)
    {
        $this->list_participant[$row_data] = ! $this->list_participant[$row_data];
    }

    public function deleteParticipant()
    {
        $selected_participant = [];
        foreach ($this->participant_data as $key => $data) {
            if ($this->list_participant[$key]) {
                array_push($selected_participant, $data);
            }
        }

        $selectedIds = array_column($selected_participant, 'id');
        $delete_response = $this->voucherService->deleteParticipant($selectedIds);

        if ($delete_response === 'Delete Success!') {
            $this->dispatch(
                'show-toast-success',
                title: __('Peserta Tes'),
                description: __('Peserta tes berhasil dihapus'),
            );

            $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
                $this->purchased_test_id,
                $this->page,
                $this->itemsPerPage,
            );

            $this->participant_data = $this->purchased_test->all_participants->participants;
            $this->list_participant = array_fill(0, count($this->participant_data), false);

            if (empty($this->participant_data)) {
                $this->first_load = true;
            }

            return $this->participant_data;
        }
    }

    public function checkIfAllInputValid()
    {
        $this->validateOnly('full_name');
        $this->validateOnly('email_address');
    }

    public function changeBirthdate()
    {
        $this->showBirthdateValidationMessage = false;
    }

    public function changeGender()
    {
        $this->showGenderValidationMessage = false;
    }

    public function clearNewParticipantFormInput()
    {
        $this->resetValidation();
        $this->reset('full_name', 'email_address');
        $this->birth_date = '';
        $this->gender_type = '';
        $this->showBirthdateValidationMessage = false;
        $this->showGenderValidationMessage = false;
    }

    public function addNewParticipantTest()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $birthdate_object = new DateTime($this->birth_date);
        $this->birth_date = $birthdate_object->format('d/m/Y');

        $new_participant_metadata = (object) [
            'id' => count($this->participant_data) + 1,
            'user_id' => null,
            'name' => $this->full_name,
            'email' => $this->email_address,
            'gender' => $this->gender_type === '' ? null : $this->gender_type,
            'birthdate' => $this->birth_date === '' ? null : $this->birth_date,
            'voucher_code' => $this->randomizeService->setVoucherCode(),
            'voucher_status' => null,
        ];

        $new_participant = $this->voucherService->addGuestParticipant($this->purchased_test_id, [
            $new_participant_metadata,
        ]);

        if ($new_participant === 'Partisipan sudah terdaftar, silahkan tambah peserta baru.') {
            $this->dispatch(
                'show-toast-error',
                title: __('Peserta Tes'),
                description: __('Partisipan sudah terdaftar, silahkan tambah peserta baru'),
            );
            return;
        }

        if (count($this->participant_data) === 0) {
            $this->participant_data = $new_participant;
        } else {
            $this->participant_data = array_merge($this->participant_data, $new_participant);
        }

        if ($this->participant_data !== null) {
            $this->dispatch(
                'show-toast-success',
                title: __('Peserta Tes'),
                description: __('Peserta tes berhasil ditambahkan'),
            );

            $this->first_load = false;
            $this->list_participant = array_fill(0, count($this->participant_data), false);

            $this->showModalImportParticipants = false;
            $this->showModalInputParticipants = false;
            $this->clearNewParticipantFormInput();
        }
    }

    public function showModalEditParticipant($participant)
    {
        $this->showModalUpdateParticipants = true;
        $participant_object = json_decode($participant);

        $this->targeted_participant_id = $participant_object->id;
        $this->full_name = $participant_object->name;
        $this->email_address = $participant_object->email;
        $this->gender_type = $participant_object->gender;

        $birthdate_object = new DateTime($participant_object->birthdate);
        $this->birth_date = $birthdate_object->format('Y-m-d');

        $this->age = $this->userService->getParticipantAge($birthdate_object);
    }

    public function updateParticipantTest()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $birth_date_object = new DateTime($this->birth_date);

        $updated_participant = new UpdateParticipantTest(
            $this->full_name,
            $this->email_address,
            $birth_date_object,
            $this->gender_type,
        );

        $update_response = $this->voucherService->updateParticipant(
            $this->targeted_participant_id,
            $updated_participant,
        );

        if (str_contains($update_response, 'duplicate key value')) {
            $this->dispatch(
                'show-toast-error',
                title: __('Peserta Tes'),
                description: __('Email sudah digunakan, silahkan pilih email yang berbeda'),
            );
            return;
        }

        if ($update_response === 'Updated Successfully') {
            $this->dispatch('show-toast-success', title: 'Peserta Tes', description: 'Peserta tes berhasil diupdate');
            $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
                $this->purchased_test_id,
                $this->page,
                $this->itemsPerPage,
            );
            $this->participant_data = $this->purchased_test->all_participants->participants;
            $this->list_participant = array_fill(0, count($this->participant_data), false);
            $this->showModalUpdateParticipants = false;
        }
    }

    #[On('search something')]
    public function searchParticipant(string $query)
    {
        $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
            $this->purchased_test_id,
            $this->page,
            $this->itemsPerPage,
            $query,
        );
        $this->participant_data = $this->purchased_test->all_participants->participants;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->selected_filter_number = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];

        $this->itemsPerPage = (int) $option_id;
        $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
            $this->purchased_test_id,
            $this->page,
            $this->itemsPerPage,
        );
        $this->participant_data = $this->purchased_test->all_participants->participants;
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        $this->page = $page;
        $this->currentPage = $page;
        $offset = ($this->currentPage - 1) * $this->itemsPerPage;

        $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
            $this->purchased_test_id,
            $this->page,
            $this->itemsPerPage,
        );
        $this->participant_data = $this->purchased_test->all_participants->participants;
    }

    public function cancelAddNewParticipant()
    {
        $this->clearNewParticipantFormInput();
        $this->showModalInputParticipants = false;
    }

    public function cancelUpdateParticipant()
    {
        $this->showModalUpdateParticipants = false;
    }

    public function showModalNewParticipant()
    {
        $this->isShowModalNewParticipant = true;
    }

    #[On('confirm')]
    public function confirm(bool|string $close, string $data)
    {
        if ($close === 'close') {
            $this->isConfirmationModalOpen = false;
            $this->isDeleteConfirmationModalOpen = false;
            return;
        }

        if ($close === true && $data === 'sentInvitation') {
            $this->sendTestInvitation();
        }

        if ($close === true && $data === 'deleteParticipant') {
            $this->deleteParticipant();
        }

        $this->isConfirmationModalOpen = false;
        $this->isDeleteConfirmationModalOpen = false;
    }

    public function openConfirmationModal()
    {
        $this->confirmation_message =
            'Voucher akan didistribusikan kepada partisipan yang dipilih, pastikan partisipan yang dipilih sudah benar';
        $this->isConfirmationModalOpen = true;
    }

    public function openDeleteConfirmationModal()
    {
        $this->confirmation_message = 'Apakah anda ingin menghapus data peserta tes ini?';
        $this->isDeleteConfirmationModalOpen = true;
    }

    public function checkIfAllVoucherStatusIsActive($array)
    {
        return array_reduce(
            $array,
            function ($carry, $item) {
                return $carry && $item->voucher_status === 'active';
            },
            true,
        );
    }

    public function sendTestInvitation()
    {
        $selected_participant = [];

        foreach ($this->participant_data as $key => $data) {
            if ($this->list_participant[$key]) {
                array_push($selected_participant, $data);
            }
        }

        $status = $this->voucherService->sendTestInvitation($this->purchased_test_id, $selected_participant);

        if ($status === 'Please check participant email') {
            $this->dispatch(
                'show-toast-error',
                title: __('Undangan Tes'),
                description: __('Email Partisipan sudah pernah digunakan, mohon periksa kembali'),
            );
            return;
        }

        if ($status === 'Test Invitation Sent!') {
            $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
                $this->purchased_test_id,
                $this->page,
                $this->itemsPerPage,
            );

            $this->participant_data = $this->purchased_test->all_participants->participants;
            $this->list_participant = array_fill(0, count($this->participant_data), false);
            $this->dispatch(
                'show-toast-success',
                title: __('Undangan Tes'),
                description: __('Undangan Tes berhasil dikirim'),
            );
        }
    }

    public function getVoucherStatus($participant)
    {
        if ($participant->voucher_status === 'expired') {
            return 'Not Redeemed';
        }
        return ucfirst($participant->voucher_status);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('vouchers', navigate: true);
    }

    public function setDisableButtonAddParticipant()
    {
        if (
            $this->purchased_test->total_reedemed_voucher !== $this->purchased_test->total_voucher &&
            $this->purchased_test->total_voucher !== count($this->participant_data)
        ) {
            return '';
        } else {
            return 'disabled';
        }
    }

    #[On('link-copied!')]
    public function linkCopied()
    {
        $this->dispatch('show-toast-success', title: __('Tautan'), description: __('Tautan berhasil disalin!'));
    }
}; ?>

<section
    x-data="{
        'showModalImportParticipants': @entangle('showModalImportParticipants'),
        'showModalInputParticipants': @entangle('showModalInputParticipants'),
        'showModalExistingParticipants': @entangle('showModalExistingParticipants'),
        'showModalUpdateParticipants': @entangle('showModalUpdateParticipants'),
        'showDropdownItemsPerPage': false,
        'showDropdownFilterByStatus': false,
    }"
    class="grid grid-cols-12 gap-10 px-8 py-8"
    x-bind:class="{
        'max-h-screen overflow-hidden': showModalInputParticipants,
    }"
>
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $this->purchased_test->name }}
        </h2>

        <x-toast-success />
        <x-toast-error />

        <menu class="mt-6 flex items-start gap-x-16">
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    {{ __('Jadwal Tes') }}
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            {{ $this->dateService->getFormattedTimes($purchased_test->start_date, $purchased_test->end_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-file-check-2 />
                            {{ __('Kode Tes') }} : {{ $this->purchased_test->code }}
                        </li>
                    </ul>
                    <x-badge
                        class="border-badge-outline-blue px-2.5 py-1.5 text-xs text-badge-blue"
                        name="Shift {{ $purchased_test->shift }}"
                    />
                </div>
            </li>

            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    {{ __('Klien') }}
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-badge-check />
                            ID : {{ $this->purchased_test->company_code }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-badge-check />
                            {{ $this->purchased_test->company_name }}
                        </li>
                    </ul>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Voucher
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-clock />
                            {{ __('Berlaku sampai') }} :
                            {{ $this->dateService->getFormattedDates($purchased_test->end_date) }}
                        </li>
                        <li
                            @class([
                                'flex items-center gap-x-2 font-medium',
                                'text-blue-ui' => $this->purchased_test->total_reedemed_voucher !== $this->purchased_test->total_voucher,
                                'text-medium-red' => $this->purchased_test->total_reedemed_voucher === $this->purchased_test->total_voucher,
                            ])
                        >
                            <x-icon-users />
                            {{ $this->purchased_test->total_reedemed_voucher }}/{{ $this->purchased_test->total_voucher }}
                            {{ __('Peserta') }}
                        </li>
                    </ul>
                </div>
            </li>
        </menu>
    </blockquote>

    <hr class="col-span-12" />

    @if ($this->first_load)
        <article class="col-span-12 mt-5 grid grid-cols-12 gap-x-4 px-8">
            <label
                for="new-participants-data-import"
                class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
            >
                <input
                    id="new-participants-data-import"
                    type="file"
                    class="hidden"
                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                    wire:model="file"
                    wire:change.debounce.750="extractData"
                    x-on:change="showModalImportParticipants = true"
                />
                <x-icon-new-participants-data-import class="h-32 w-32" />
                <fieldset
                    class="transition-300 mt-11 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    Import Data Peserta baru
                </fieldset>
            </label>

            <button
                x-on:click="showModalExistingParticipants = true"
                wire:click="extractExistingParticipantCandidate"
                class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
            >
                <x-icon-send-to-registered-user class="h-36 w-36" />
                <fieldset
                    class="transition-300 mt-8 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    Kirim ke Pengguna Terdaftar
                </fieldset>
            </button>

            <button
                x-on:click="showModalInputParticipants = true"
                class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
            >
                <x-icon-new-participants-data-input class="h-32 w-32" />
                <fieldset
                    class="transition-300 mt-11 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    Input Data Peserta baru
                </fieldset>
            </button>

            <a
                href="/private/downloadable/template-upload-data-distribusi-voucher.xlsx"
                class="transition-300 col-span-4 mt-6 flex flex-row items-center justify-center gap-2 bg-transparent px-3 py-2.5 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                download="Template Upload Data - Distribusi Voucher"
            >
                <x-icon-download class="size-3.5" />
                <span>Download Template</span>
            </a>
        </article>
    @endif

    @if (! $this->first_load)
        <article
            x-data="{
                list_participant: @entangle('list_participant'),
            }"
            class="col-span-12 flex flex-col gap-y-8"
        >
            <hgroup class="flex w-full flex-row items-center justify-between">
                <div class="flex items-center gap-2">
                    <livewire:components.search placeholder="{{ __('Cari Nama Peserta') }}" />
                    <livewire:components.selectbox
                        :data_source="$filter_number"
                        :selected_option="$selected_filter_number->name"
                    />
                </div>

                <div class="flex select-none flex-row items-center gap-x-2">
                    <x-buttons.primary-button
                        disabled="{{$this->setDisableButtonAddParticipant()}}"
                        @class([
                            'transition-300 rounded-xl px-4 py-[14px] text-sm font-semibold',
                            'cursor-not-allowed bg-medium-gray font-semibold text-medium-grey' =>
                                $this->purchased_test->total_reedemed_voucher === $this->purchased_test->total_voucher,
                            'cursor-pointer bg-blue-ui text-white hover:bg-[#1774BD]' =>
                                $this->purchased_test->total_reedemed_voucher !== $this->purchased_test->total_voucher,
                        ])
                        wire:click="showModalNewParticipant"
                    >
                        {{ __('Tambah Peserta') }}
                    </x-buttons.primary-button>
                </div>
            </hgroup>

            <table class="min-w-full max-w-full text-[15px] font-medium">
                <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                    <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                        <th class="p-0 text-left text-base font-medium capitalize text-gray-500">
                            <label
                                for="check-all"
                                class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                            >
                                <input
                                    id="check-all"
                                    type="checkbox"
                                    {{ $this->checkIfAllVoucherStatusIsActive($this->participant_data) ? '' : 'disabled' }}
                                    class="peer cursor-pointer appearance-none border-0"
                                    x-bind:checked="list_participant.includes(true)"
                                    wire:input="selectAllParticipant"
                                />
                                <x-icon-minus
                                    stroke-width="4"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': !list_participant.includes(true) && list_participant.includes(false) }"
                                />
                                <x-icon-check
                                    stroke-width="3"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': list_participant.includes(false) }"
                                />
                            </label>
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Nama Peserta') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                        >
                            Email
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Jenis Kelamin') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Usia') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Kode Voucher') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Status') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Tautan') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Aksi') }}
                        </th>
                    </tr>
                </thead>

                <tbody class="min-w-fit">
                    @foreach ($this->participant_data as $key => $participant)
                        <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                            <td class="text-left">
                                <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                    <input
                                        id="check-row-{{ $key }}"
                                        type="checkbox"
                                        class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                        x-bind:checked="list_participant[{{ $key }}]"
                                        wire:change="selectParticipantByRowId({{ $key }})"
                                        {{ $participant->voucher_status !== 'active' ? 'disabled' : '' }}
                                    />
                                </label>
                            </td>
                            <td
                                class="line-clamp-2 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                            >
                                {{ $participant->name ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-40 max-w-40 truncate text-left text-sm font-normal lowercase text-gray-800"
                            >
                                {{ $participant->email ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                            >
                                {{ $participant->gender === 'pria' ? __('Pria') : __('Wanita') }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                            >
                                {{ $this->userService->getParticipantAge($participant->birthdate) ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-normal capitalize text-gray-800"
                            >
                                {{ $participant->voucher_code ?: 'N/A' }}
                            </td>
                            <td
                                @class([
                                    'line-clamp-1 min-w-40 max-w-40 text-center text-sm',
                                    'text-blue-ui' => $participant->voucher_status === 'active',
                                    'text-medium-red' => $participant->voucher_status === 'expired',
                                    'text-secondary-gray' => $participant->voucher_status === 'redeemed' || $participant->voucher_status === 'sent',
                                ])
                            >
                                {{ $participant->voucher_status === null ? 'Aktif' : $this->getVoucherStatus($participant) }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-24 max-w-24 cursor-pointer text-center text-blue-400"
                                wire:click="$js.copyInvitationLink({{ $key }})"
                            >
                                @if (isset($participant->invitation_link))
                                    <p class="{{ 'invitation_link' . $key }} hidden">
                                        {{ $participant->invitation_link }}
                                    </p>
                                    Salin
                                @else
                                    -
                                @endif
                            </td>
                            <td class="line-clamp-1 min-w-24 max-w-24 text-center">
                                @if ($participant->voucher_status === 'active')
                                    <x-icon-pencil-line
                                        class="mx-auto h-5 w-5 cursor-pointer text-blue-ui"
                                        wire:click="showModalEditParticipant('{{ json_encode($participant) }}')"
                                    />
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if (empty($this->participant_data))
                        <tr>
                            <td colspan="6" class="py-4 text-center text-secondary-gray">
                                {{ __('Peserta tidak ditemukan') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            @if (in_array(true, $this->list_participant))
                <fieldset class="flex flex-row items-center gap-x-3">
                    <button
                        wire:click="openConfirmationModal"
                        class="transition-300 rounded-xl bg-[#DBEAFE] px-4 py-3.5 text-sm font-semibold text-blue-800 hover:bg-[#A3C3F3]"
                    >
                        Kirim Undangan tes
                    </button>

                    <button
                        wire:click="openDeleteConfirmationModal"
                        class="transition-300 grid aspect-square place-items-center rounded-xl border border-red-500 bg-transparent px-4 py-1 text-red-500 hover:bg-red-200"
                    >
                        <x-icon-trash-2 class="h-5 w-5 text-medium-red" />
                    </button>
                </fieldset>
            @endif

            <livewire:components.pagination
                :current-page="$this->currentPage"
                :items-per-page="$this->itemsPerPage"
                :total-page="$this->purchased_test->all_participants->total"
            />
        </article>
    @endif

    {{-- ================= IMPORT PARTICIPANTS VIA EXCEL MODAL ================= --}}
    <form
        x-data="{
            selectedParticipantCandidate: @entangle('selectedParticipantCandidate'),
        }"
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/40"
        wire:submit="addSelectedParticipantCandidate"
        x-bind:class="{
            'hidden': ! showModalImportParticipants,
            'grid': showModalImportParticipants,
        }"
        x-show="showModalImportParticipants"
    >
        <fieldset class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow">
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap font-quicksand text-2xl font-bold">Import Data Peserta Baru</h3>
                <p
                    class="text-nowrap rounded-full border border-blue-ui px-2.5 py-1.5 text-xs font-medium text-blue-ui"
                >
                    Jumlah Peserta: {{ $this->participant_counter }}/{{ $this->purchased_test->total_voucher }}
                </p>
            </hgroup>

            <div class="flex flex-col gap-2">
                <table
                    @class([
                        'flex w-full select-none flex-col overflow-auto',
                        'h-[300px]' => count($this->list_participant_candidate) > 5,
                        'h-auto' => count($this->list_participant_candidate) <= 5,
                    ])
                >
                    <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                        <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                            <th class="p-0 text-left text-base font-medium capitalize text-gray-500">
                                <label
                                    for="import-all"
                                    class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                                >
                                    <input
                                        id="import-all"
                                        type="checkbox"
                                        class="peer cursor-pointer appearance-none border-0"
                                        x-bind:disabled="{{ count($this->list_participant_candidate) }} === 0"
                                        x-bind:checked="
                                            {{ count($this->list_participant_candidate) }}
                                                ? ! selectedParticipantCandidate.includes(false) ||
                                                  (selectedParticipantCandidate.includes(true) &&
                                                      selectedParticipantCandidate.includes(false))
                                                : false
                                        "
                                        wire:input="selectAllParticipantCandidate"
                                    />
                                    <x-icon-minus
                                        stroke-width="4"
                                        class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                        x-bind:class="{ 'peer-checked:hidden': !selectedParticipantCandidate.includes(true) && selectedParticipantCandidate.includes(false) }"
                                    />
                                    <x-icon-check
                                        stroke-width="3"
                                        class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                        x-bind:class="{ 'peer-checked:hidden': selectedParticipantCandidate.includes(false) }"
                                    />
                                </label>
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                            >
                                Nama Peserta
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                            >
                                Email
                            </th>
                            <th
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                            >
                                Gender
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-medium capitalize text-gray-500"
                            >
                                Tanggal Lahir
                            </th>
                        </tr>
                    </thead>
                    <tbody class="flex w-full flex-col">
                        @if ($this->list_participant_candidate)
                            @foreach ($this->list_participant_candidate as $key => $item)
                                <tr
                                    @class([
                                        'flex w-full items-center justify-between border-b px-5 py-4',
                                        'cursor-not-allowed bg-light-gray' => $isParticipantLimitReached && ! $this->selectedParticipantCandidate[$key],
                                    ])
                                >
                                    <td class="text-left">
                                        <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                            <input
                                                id="check-row-{{ $key }}"
                                                type="checkbox"
                                                {{ $isParticipantLimitReached && ! $this->selectedParticipantCandidate[$key] ? 'disabled' : '' }}
                                                @class([
                                                    'rounded border-gray-200 focus:ring-0',
                                                    'cursor-pointer' => $participant_counter < $this->purchased_test->total_voucher,
                                                ])
                                                x-bind:checked="selectedParticipantCandidate[{{ $key }}]"
                                                wire:change="selectParticipantCandidateByRowId({{ $key }})"
                                            />
                                        </label>
                                    </td>
                                    <td
                                        class="line-clamp-2 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->name }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-normal lowercase text-gray-800"
                                    >
                                        {{ $item->email }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->gender }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->birthdate }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            @foreach (range(1, 4) as $key => $item)
                                <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                    <td class="text-left">
                                        <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                            <input
                                                id="check-row-{{ $key }}"
                                                type="checkbox"
                                                class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                                disabled
                                            />
                                        </label>
                                    </td>
                                    <td
                                        class="line-clamp-2 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-base font-normal capitalize text-gray-800"
                                    ></td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-base font-normal lowercase text-gray-800"
                                    ></td>
                                    <td
                                        class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-base font-normal capitalize text-gray-800"
                                    ></td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-center text-base font-normal capitalize text-gray-800"
                                    ></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                @if ($this->participant_limit_message !== '')
                    <div class="flex justify-end">
                        <span class="font-quicksand text-sm font-medium text-blue-ui">
                            *{{ $this->participant_limit_message }}
                        </span>
                    </div>
                @endif
            </div>

            <menu class="space-x-2">
                <x-buttons.primary-button
                    wire:loading.attr="disabled"
                    type="submit"
                    wire:target="addSelectedParticipantCandidate"
                    disabled="{{ array_filter($this->selectedParticipantCandidate, fn ($item) => $item === true) ? false : true }}"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Tambah Data Peserta') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddParticipantCandidate"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </menu>
        </fieldset>
    </form>

    {{-- ================= ADD EXISTING PARTICIPANTS VIA EXCEL MODAL ================= --}}
    <form
        x-data="{
            selectedExistingParticipantCandidate: @entangle('selectedExistingParticipantCandidate'),
        }"
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/40"
        wire:submit="addSelectedExistingParticipantCandidate"
        x-bind:class="{
            'hidden': ! showModalExistingParticipants,
            'grid': showModalExistingParticipants,
        }"
        x-show="showModalExistingParticipants"
    >
        <fieldset class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow">
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap font-quicksand text-2xl font-bold">Import Data Pengguna Terdaftar</h3>
                <p
                    class="text-nowrap rounded-full border border-blue-ui px-2.5 py-1.5 text-xs font-medium text-blue-ui"
                >
                    Jumlah Peserta: {{ $this->participant_counter }}/{{ $this->purchased_test->total_voucher }}
                </p>
            </hgroup>

            <div class="flex flex-col gap-2">
                <table
                    @class([
                        'flex w-full select-none flex-col overflow-auto',
                        'h-[300px]' => count($this->list_existing_participant_candidate) > 5,
                        'h-auto' => count($this->list_existing_participant_candidate) <= 5,
                    ])
                >
                    <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                        <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                            <th class="p-0 text-left text-base font-medium capitalize text-gray-500">
                                <label
                                    for="import-all"
                                    class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                                >
                                    <input
                                        id="import-all"
                                        type="checkbox"
                                        class="peer cursor-pointer appearance-none border-0"
                                        x-bind:disabled="{{ count($this->list_existing_participant_candidate) }} === 0"
                                        x-bind:checked="
                                            {{ count($this->list_existing_participant_candidate) }}
                                                ? ! selectedExistingParticipantCandidate.includes(false) ||
                                                  (selectedExistingParticipantCandidate.includes(true) &&
                                                      selectedExistingParticipantCandidate.includes(false))
                                                : false
                                        "
                                        wire:input="selectAllParticipantCandidate"
                                    />
                                    <x-icon-minus
                                        stroke-width="4"
                                        class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                        x-bind:class="{ 'peer-checked:hidden': !selectedExistingParticipantCandidate.includes(true) && selectedExistingParticipantCandidate.includes(false) }"
                                    />
                                    <x-icon-check
                                        stroke-width="3"
                                        class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                        x-bind:class="{ 'peer-checked:hidden': selectedExistingParticipantCandidate.includes(false) }"
                                    />
                                </label>
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                            >
                                Nama Peserta
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                            >
                                Email
                            </th>
                            <th
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                            >
                                Gender
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-medium capitalize text-gray-500"
                            >
                                Tanggal Lahir
                            </th>
                        </tr>
                    </thead>
                    <tbody class="flex w-full flex-col">
                        @if (! empty($this->list_existing_participant_candidate))
                            @foreach ($this->list_existing_participant_candidate as $key => $item)
                                <tr
                                    @class([
                                        'flex w-full items-center justify-between border-b px-5 py-4',
                                        'cursor-not-allowed bg-light-gray' => $isParticipantLimitReached && ! $this->selectedExistingParticipantCandidate[$key],
                                    ])
                                >
                                    <td class="text-left">
                                        <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                            <input
                                                id="check-row-{{ $key }}"
                                                type="checkbox"
                                                {{ $isParticipantLimitReached && ! $this->selectedExistingParticipantCandidate[$key] ? 'disabled' : '' }}
                                                @class([
                                                    'rounded border-gray-200 focus:ring-0',
                                                    'cursor-pointer' => $participant_counter < $this->purchased_test->total_voucher,
                                                ])
                                                x-bind:checked="selectedExistingParticipantCandidate[{{ $key }}]"
                                                wire:change="selectExistingParticipantCandidateByRowId({{ $key }})"
                                            />
                                        </label>
                                    </td>
                                    <td
                                        class="line-clamp-2 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->name }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-normal lowercase text-gray-800"
                                    >
                                        {{ $item->email }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->gender }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->birthdate }}
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                        @if (empty($this->list_existing_participant_candidate))
                            @foreach (range(1, 4) as $key => $item)
                                <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                    <td class="text-left">
                                        <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                            <input
                                                id="check-row-{{ $key }}"
                                                type="checkbox"
                                                class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                                disabled
                                            />
                                        </label>
                                    </td>
                                    <td
                                        class="line-clamp-2 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-base font-normal capitalize text-gray-800"
                                    ></td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-base font-normal lowercase text-gray-800"
                                    ></td>
                                    <td
                                        class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-base font-normal capitalize text-gray-800"
                                    ></td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-center text-base font-normal capitalize text-gray-800"
                                    ></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                @if ($this->participant_limit_message !== '')
                    <div class="flex justify-end">
                        <span class="font-quicksand text-sm font-medium text-blue-ui">
                            *{{ $this->participant_limit_message }}
                        </span>
                    </div>
                @endif
            </div>

            <menu class="space-x-2">
                <x-buttons.primary-button
                    type="submit"
                    disabled="{{ array_filter($this->selectedExistingParticipantCandidate, fn ($item) => $item === true) ? false : true }}"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Tambah Data Peserta') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    wire:click="cancelAddParticipantCandidate"
                    class="transition-300 h-fit border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </menu>
        </fieldset>
    </form>

    {{-- ================= ADD PARTICIPANTS VIA FORM MODAL ================= --}}
    <form
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/40"
        wire:submit="addNewParticipantTest"
        x-bind:class="{
            'hidden': ! showModalInputParticipants,
            'grid': showModalInputParticipants,
        }"
        x-show="showModalInputParticipants"
    >
        <fieldset class="w-full max-w-lg space-y-8 rounded-[20px] bg-white p-10 shadow">
            <h4 class="font-quicksand text-3xl font-bold">Data Peserta Baru</h4>
            <menu class="grid grid-cols-2 gap-x-2.5 gap-y-8">
                <label for="full_name" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Nama Peserta</h6>
                    <input
                        id="full_name"
                        wire:model.live="full_name"
                        type="text"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('full_name')" class="mt-2" />
                </label>

                <label for="email_address" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Alamat Email</h6>
                    <input
                        id="email_address"
                        wire:model.live="email_address"
                        type="email"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('email_address')" class="mt-2" />
                </label>
                <label for="birth_date" class="col-span-1 space-y-2.5">
                    <h6 class="text-sm font-semibold">Tanggal Lahir</h6>
                    <input
                        id="birth_date"
                        wire:model="birth_date"
                        type="date"
                        max="{{ $maximumDate }}"
                        wire:change="changeBirthdate"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                    @if ($this->showBirthdateValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                    @endif
                </label>
                <label
                    for="gender_type"
                    x-data="{ showList: false, genderType: @entangle('gender_type') }"
                    class="relative col-span-1 space-y-2.5"
                >
                    <h6 class="text-sm font-semibold">Jenis Kelamin</h6>
                    <button
                        type="button"
                        x-on:click="showList = !showList"
                        class="inline-flex w-full items-center rounded-lg border border-gray-200 bg-white px-4 py-3.5 text-left text-sm text-gray-500 shadow-text-input"
                    >
                        <span x-text="genderType || 'Pilih'" x-bind:class="{ 'text-black': genderType }"></span>
                        <x-icon-chevron-down class="ml-auto text-black" />
                    </button>
                    <input id="gender_type" wire:model="gender_type" type="hidden" />
                    @if ($this->showGenderValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                    @endif

                    <ul
                        x-show="showList"
                        class="absolute top-[75px] z-20 w-full rounded-lg border bg-white text-sm shadow-text-input"
                    >
                        <li
                            class="cursor-pointer px-4 py-3.5 hover:bg-gray-100"
                            x-on:click="
                                genderType = 'Pria'
                                showList = false
                                document.getElementById('gender_type').value = 'Pria'
                                document.getElementById('gender_type').dispatchEvent(new Event('input'))
                            "
                            wire:change="changeGender"
                        >
                            Pria
                        </li>
                        <li
                            class="cursor-pointer px-4 py-3.5 hover:bg-gray-100"
                            x-on:click="
                                genderType = 'Wanita'
                                showList = false
                                document.getElementById('gender_type').value = 'Wanita'
                                document.getElementById('gender_type').dispatchEvent(new Event('input'))
                            "
                            wire:change="changeGender"
                        >
                            Wanita
                        </li>
                    </ul>
                </label>
            </menu>

            <div class="flex flex-col gap-2">
                <button
                    class="transition-300 w-full rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Tambah Peserta') }}
                </button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit w-full border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddNewParticipant"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </fieldset>
    </form>

    {{-- ================= EDIT PARTICIPANTS VIA FORM MODAL ================= --}}
    <form
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/40"
        wire:submit="updateParticipantTest"
        x-bind:class="{
            'hidden': ! showModalUpdateParticipants,
            'grid': showModalUpdateParticipants,
        }"
        x-show="showModalUpdateParticipants"
    >
        <fieldset class="w-full max-w-lg space-y-8 rounded-[20px] bg-white p-10 shadow">
            <h4 class="font-quicksand text-3xl font-bold">Edit Data Peserta</h4>
            <menu class="grid grid-cols-2 gap-x-2.5 gap-y-8">
                <label for="full_name" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Nama Peserta</h6>
                    <input
                        id="full_name"
                        wire:model.live="full_name"
                        type="text"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('full_name')" class="mt-2" />
                </label>

                <label for="email_address" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Alamat Email</h6>
                    <input
                        id="email_address"
                        wire:model.live="email_address"
                        type="email"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('email_address')" class="mt-2" />
                </label>
                <label for="birth_date" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Tanggal Lahir</h6>
                    <input
                        id="birth_date"
                        wire:model="birth_date"
                        type="date"
                        max="{{ $maximumDate }}"
                        wire:change="changeBirthdate"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                    @if ($this->showBirthdateValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                    @endif
                </label>
                <label for="birth_date" class="col-span-1 space-y-2.5">
                    <h6 class="text-sm font-semibold">Usia</h6>
                    <input
                        id="age"
                        type="text"
                        value="{{ $this->age }}"
                        disabled
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                    />
                </label>
                <label
                    for="gender_type"
                    x-data="{ showList: false, genderType: @entangle('gender_type') }"
                    class="relative col-span-1 space-y-2.5"
                >
                    <h6 class="text-sm font-semibold">Jenis Kelamin</h6>
                    <button
                        type="button"
                        x-on:click="showList = !showList"
                        class="inline-flex w-full items-center rounded-lg border border-gray-200 bg-white px-4 py-3.5 text-left text-sm text-gray-500 shadow-text-input"
                    >
                        <span x-text="genderType || 'Pilih'" x-bind:class="{ 'text-black': genderType }"></span>
                        <x-icon-chevron-down class="ml-auto text-black" />
                    </button>
                    <input id="gender_type" wire:model="gender_type" type="hidden" />
                    @if ($this->showGenderValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                    @endif

                    <ul
                        x-show="showList"
                        class="absolute top-[75px] z-20 w-full rounded-lg border bg-white text-sm shadow-text-input"
                    >
                        <li
                            class="cursor-pointer px-4 py-3.5 hover:bg-gray-100"
                            x-on:click="
                                genderType = 'Pria'
                                showList = false
                                document.getElementById('gender_type').value = 'Pria'
                                document.getElementById('gender_type').dispatchEvent(new Event('input'))
                            "
                            wire:change="changeGender"
                        >
                            Pria
                        </li>
                        <li
                            class="cursor-pointer px-4 py-3.5 hover:bg-gray-100"
                            x-on:click="
                                genderType = 'Wanita'
                                showList = false
                                document.getElementById('gender_type').value = 'Wanita'
                                document.getElementById('gender_type').dispatchEvent(new Event('input'))
                            "
                            wire:change="changeGender"
                        >
                            Wanita
                        </li>
                    </ul>
                </label>
            </menu>

            <div class="flex flex-col gap-2">
                <button
                    class="transition-300 w-full rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Simpan Data') }}
                </button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit w-full border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelUpdateParticipant"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </fieldset>
    </form>

    @if ($isShowModalNewParticipant)
        <div
            x-data="{
                isShowModalNewParticipant: $wire.entangle('isShowModalNewParticipant'),
            }"
            x-show="isShowModalNewParticipant"
            class="absolute bottom-0 left-0 right-0 top-0 flex h-screen w-full items-center justify-center bg-black/40"
        >
            <div
                class="rouded-xl relative flex flex-col items-center justify-center gap-5 rounded-xl bg-white p-5"
                onclick="event.stopPropagation()"
            >
                <div
                    class="transition-300 absolute -right-1 -top-4 cursor-pointer rounded-full bg-gray-200 p-2"
                    wire:click="isShowModalNewParticipant=false"
                >
                    <x-icon-x class="h-5 w-5" />
                </div>
                <article class="col-span-12 grid grid-cols-12 gap-x-4">
                    <label
                        for="new-participants-data-import"
                        class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
                    >
                        <input
                            id="new-participants-data-import"
                            type="file"
                            class="hidden"
                            accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                            wire:model="file"
                            wire:change.debounce.750="extractData"
                            x-on:change="showModalImportParticipants = true"
                        />
                        <x-icon-new-participants-data-import class="h-32 w-32" />
                        <fieldset
                            class="transition-300 mt-11 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                        >
                            Import Data Peserta baru
                        </fieldset>
                    </label>

                    <button
                        x-on:click="showModalExistingParticipants = true"
                        wire:click="extractExistingParticipantCandidate"
                        class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
                    >
                        <x-icon-send-to-registered-user class="h-36 w-36" />
                        <fieldset
                            class="transition-300 mt-8 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                        >
                            Kirim ke Pengguna Terdaftar
                        </fieldset>
                    </button>

                    <button
                        x-on:click="showModalInputParticipants = true"
                        class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
                    >
                        <x-icon-new-participants-data-input class="h-32 w-32" />
                        <fieldset
                            class="transition-300 mt-11 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                        >
                            Input Data Peserta baru
                        </fieldset>
                    </button>

                    <a
                        href="/private/downloadable/template-upload-data-distribusi-voucher.xlsx"
                        class="transition-300 col-span-4 mt-3 flex flex-row gap-2 bg-transparent p-2 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                        download="Template Upload Data - Distribusi Voucher"
                    >
                        <x-icon-download class="my-auto size-3.5" />
                        <span>Download Template</span>
                    </a>
                </article>
            </div>
        </div>
    @endif

    @if ($this->isConfirmationModalOpen)
        <livewire:components.confirmation-modal
            data="sentInvitation"
            :message="$confirmation_message"
            :positive_confirm_text="'Distribusikan'"
            :negative_confirm_text="'Cek ulang data'"
        />
    @endif

    @if ($this->isDeleteConfirmationModalOpen)
        <livewire:components.confirmation-modal
            data="deleteParticipant"
            :message="$confirmation_message"
            :positive_confirm_text="'Ya'"
            :negative_confirm_text="'Batal'"
        />
    @endif

    <livewire:components.chat-drawer />
</section>

@script
    <script>
        $js('copyInvitationLink', (key) => {
            const text = document.querySelector('.invitation_link' + key).innerText;
            navigator.clipboard.writeText(text).then(() => {
                Livewire.dispatch('link-copied!');
            });
        });
    </script>
@endscript
