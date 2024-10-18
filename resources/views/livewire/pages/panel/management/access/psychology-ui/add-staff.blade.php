<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\DTO\Users\CreateUserRole;
use App\Livewire\Forms\Access\StaffFilling;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;

    #[Locked]
    public string $company_id;

    public $tab;
    public $tabSelected;

    public $list_of_staff;
    public $list_of_available_roles;

    public StaffFilling $form;

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
    }

    public function mount($id)
    {
        $this->company_id = $id;

        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany($this->company_id);
        $this->list_of_available_roles = $this->userPermissionsService->getAllRoles();

        $this->initTab();
    }

    private function initTab()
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

        if (Session::get('add-staff-tab-selected')) {
            $this->tabSelected = Session::get('add-staff-tab-selected');
        } else {
            Session::put('add-staff-tab-selected');
            $this->tabSelected = $this->tab[0]->key;
        }
    }

    public function addSingleStaff()
    {
        // TODO: ganti sesuai inputan user, jangan lupa validasi email (harus unique)
        // kontrak payload
        $payload = new CreateUserRole(
            $this->form->name,
            $this->form->email,
            $this->form->occupation,
            $this->form->role,
            $this->form->gender,
            new DateTime($this->form->birthdate),
            $this->form->birthplace,
        );

        $this->userPermissionsService->setRoleToSingleStaff($this->company_id, $payload);
    }

    public function addManyStaff()
    {
        // TODO: ganti sesuai inputan user, jangan lupa validasi email (harus unique)
        // kontrak payload
        $payload = [
            new CreateUserRole(
                'admin',
                'admin1@psycho.com',
                'CEO',
                'Admin',
                'pria',
                new DateTime('1990-01-01'),
                'Bandung',
            ),
            new CreateUserRole(
                'staff',
                'staff1@psycho.com',
                'Staff',
                'Admin',
                'wanita',
                new DateTime('1994-01-01'),
                'Jakarta',
            ),
        ];

        $this->userPermissionsService->setRoleToManyStaff($this->company_id, $payload);
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('add-staff-tab-selected', $tab);
    }

    public function addStaff()
    {
        $this->tabSelected === 'input' ? $this->addSingleStaff() : $this->addManyStaff();

        $this->redirectRoute('access');
    }
}; ?>

<main class="flex h-screen flex-col items-center">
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
                <h3 class="text-blue-ui">Psikologi UI</h3>
            </li>
        </menu>

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Staff</h2>

        <nav class="mx-auto mt-8">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </nav>
    </hgroup>

    <article class="flex w-full flex-col px-12 py-8">
        <form wire:submit="addStaff" class="space-y-4">
            @if ($this->tabSelected === 'input')
                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="name" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="name" :value="__('Nama')" />
                        <x-forms.text-input
                            placeholder="Masukan Nama Lengkap"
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
                    <label for="occupation" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="occupation" :value="__('Jabatan')" />
                        <x-forms.text-input
                            placeholder="Pilih Jabatan"
                            id="occupation"
                            class="mt-1 block w-full"
                            name="occupation"
                            required
                            autofocus
                            wire:model="form.occupation"
                        />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Peran')" />
                        <select
                            wire:model="form.access"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">Pilih Peran</option>
                            @foreach ($list_of_available_roles as $key => $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="gender" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                        <select
                            wire:model="form.gender"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">Pilih Jenis Kelamin</option>
                            <option value="pria">Pria</option>
                            <option value="wanita">Wanita</option>
                        </select>
                    </label>

                    <label for="birthdate" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            placeholder="10/10/2024"
                            id="birthdate"
                            class="mt-1 block w-full"
                            name="birthdate"
                            type="date"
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
