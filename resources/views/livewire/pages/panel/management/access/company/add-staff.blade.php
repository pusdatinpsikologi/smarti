<?php

use App\Livewire\Forms\Access\StaffFilling;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;

    public $tab;
    public $tabSelected;
    public $breadcrumbs = [];

    public $list_of_staff;
    public $staffs;

    public StaffFilling $form;

    #[Locked]
    public $company_id;

    public function boot()
    {
        $this->userPermissionsService = new UserPermissionsService();
    }

    public function mount($id)
    {
        $this->company_id = $id;

        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany($this->company_id);

        $this->setTabName();
        $this->initBreadcrumbs();

        $this->initStaff();
    }

    private function updateStaff()
    {
        $this->staffs = $this->list_of_staff->users;
    }

    private function initStaff()
    {
        if (Session::get("staff_{$this->company_id}_list")) {
            $this->list_of_staff = Session::get("staff_{$this->company_id}_list");
        } else {
            Session::put("staff_{$this->company_id}_list", $this->list_of_staff);
        }

        $this->updateStaff();
    }

    private function initBreadcrumbs()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Perusahaan',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => $this->company_id,
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    private function setTabName()
    {
        $this->tab = [
            (object) [
                'key' => 'input',
                'label' => 'Isi Data',
                'icon' => 'form-input',
                'counter' => false,
            ],
            (object) [
                'key' => 'import',
                'label' => 'Import Data',
                'icon' => 'import',
                'counter' => false,
            ],
        ];

        if (Session::get('global-add-staff-tab-selected')) {
            $this->tabSelected = Session::get('global-add-staff-tab-selected');
        } else {
            Session::put('global-add-staff-tab-selected');
            $this->tabSelected = $this->tab[0]->key;
        }
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('global-add-staff-tab-selected', $tab);
    }

    public function addStaff()
    {
        $staff = (object) [
            'name' => $this->form->name,
            'email' => $this->form->email,
            'occupation' => $this->form->occupation,
            'role' => $this->form->role,
            'level' => $this->form->level,
            'major' => $this->form->major,
            'gender' => $this->form->gender,
            'birthdate' => $this->form->birthdate,
            'birthplace' => $this->form->birthplace,
            'province' => $this->form->province,
            'city' => $this->form->city,
            'address' => $this->form->address,
        ];

        array_push($this->list_of_staff->users, $staff);

        Session::put("staff_{$this->company_id}_list", $this->list_of_staff);

        $this->redirectRoute("access/company/{id}/staff-list", $this->company_id);
    }
}; ?>

<main class="p-5">
    <hgroup class="relative flex w-full flex-col items-start pb-8 pt-4">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Staff</h2>

        <nav class="mx-auto mt-8">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </nav>
    </hgroup>

    <article class="flex h-full w-full flex-col">
        <form wire:submit="addStaff" class="space-y-4">
            @if ($this->tabSelected === 'input')
                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="name" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="name" :value="__('Nama')" />
                        <x-forms.text-input
                            placeholder="Emilia Regar"
                            id="name"
                            class="mt-1 block w-full"
                            name="name"
                            required
                            autofocus
                            wire:model="form.name"
                        />
                    </label>

                    <label for="email" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="email" :value="__('Email')" />
                        <x-forms.text-input
                            placeholder="alamat@email.com"
                            id="email"
                            class="mt-1 block w-full"
                            name="email"
                            required
                            autofocus
                            wire:model="form.email"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="position" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="position" :value="__('Jabatan')" />
                        <x-forms.text-input
                            placeholder="Pilih Jabatan"
                            id="position"
                            class="mt-1 block w-full"
                            name="position"
                            required
                            autofocus
                            wire:model="form.position"
                        />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Peran')" />
                        <x-forms.text-input
                            placeholder="Pilih Peran"
                            id="role"
                            class="mt-1 block w-full"
                            name="role"
                            required
                            autofocus
                            wire:model="form.role"
                        />
                    </label>

                    <label for="level" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="level" :value="__('Jenjang')" />
                        <x-forms.text-input
                            placeholder="Pilih Akses"
                            id="level"
                            class="mt-1 block w-full"
                            name="level"
                            required
                            autofocus
                            wire:model="form.level"
                        />
                    </label>

                    <label for="major" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="major" :value="__('Jurusan')" />
                        <x-forms.text-input
                            placeholder="Pilih Akses"
                            id="major"
                            class="mt-1 block w-full"
                            name="major"
                            required
                            autofocus
                            wire:model="form.major"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="gender" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                        <x-forms.text-input
                            placeholder="Pilih Jenis Kelamin"
                            id="gender"
                            class="mt-1 block w-full"
                            name="gender"
                            required
                            autofocus
                            wire:model="form.gender"
                        />
                    </label>

                    <label for="birthdate" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            placeholder="10/10/2024"
                            id="birthdate"
                            class="mt-1 block w-full"
                            name="birthdate"
                            required
                            autofocus
                            wire:model="form.birthdate"
                        />
                    </label>

                    <label for="birthplace" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthplace" :value="__('Tempat Lahir')" />
                        <x-forms.text-input
                            placeholder="Masukan Tempat Lahir"
                            id="birthplace"
                            class="mt-1 block w-full"
                            name="birthplace"
                            required
                            autofocus
                            wire:model="form.birthplace"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="province" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="province" :value="__('Propinsi')" />
                        <x-forms.text-input
                            placeholder="Jawa Barat"
                            id="province"
                            class="mt-1 block w-full"
                            name="province"
                            required
                            autofocus
                            wire:model="form.province"
                        />
                    </label>

                    <label for="city" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="city" :value="__('Kota')" />
                        <x-forms.text-input
                            placeholder="Depok"
                            id="city"
                            class="mt-1 block w-full"
                            name="city"
                            required
                            autofocus
                            wire:model="form.city"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="address" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="address" :value="__('Alamat')" />
                        <x-forms.text-area
                            placeholder="Grand Depok Residence"
                            id="address"
                            class="mt-1 block w-full"
                            name="address"
                            required
                            autofocus
                            wire:model="form.address"
                            class="h-32"
                        />
                    </label>
                </fieldset>
            @else
                <livewire:components.sheet-uploader />
            @endif

            <fieldset class="!mt-8">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                >
                    Simpan Staff Baru
                </button>
                <button type="reset" class="px-4 py-3.5 font-semibold text-gray-500">Batal</button>
            </fieldset>
        </form>
    </article>
</main>
