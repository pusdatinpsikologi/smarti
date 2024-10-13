<?php

use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    public $tab;
    public $tabSelected;
    public $breadcrumbs = [];

    #[Locked]
    public $company_id;

    public function mount($id)
    {
        $this->company_id = $id;

        $this->setTabName();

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

        if (Session::get('add-staff-tab-selected')) {
            $this->tabSelected = Session::get('add-staff-tab-selected');
        } else {
            Session::put('add-staff-tab-selected');
            $this->tabSelected = $this->tab[0]->key;
        }
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('add-staff-tab-selected', $tab);
    }
}; ?>

<main class="p-5">
    <div>
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Tambah Pengguna</h1>
    </div>

    <div class="flex h-full w-full flex-col">
        <form action="" class="space-y-4">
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

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            placeholder="10/10/2024"
                            id="role"
                            class="mt-1 block w-full"
                            name="role"
                            required
                            autofocus
                            wire:model="form.role"
                        />
                    </label>

                    <label for="access" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="access" :value="__('Tempat Lahir')" />
                        <x-forms.text-input
                            placeholder="Masukan Tempat Lahir"
                            id="access"
                            class="mt-1 block w-full"
                            name="access"
                            required
                            autofocus
                            wire:model="form.access"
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
                <fieldset class="flex w-full flex-col justify-between gap-x-5">
                    <label for="logo" class="flex flex-1 flex-col gap-1">
                        <input id="logo" type="file" hidden class="hidden" />
                        <div
                            class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                        >
                            <div
                                class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white"
                            >
                                <div class="flex flex-col items-center">
                                    <figure class="w-[70px]">
                                        <img src="/images/image_group.jpg" alt="" />
                                    </figure>
                                    <p class="mt-5 font-medium text-gray-800">
                                        Drop your files here or
                                        <span class="font-semibold text-blue-600">Browse</span>
                                    </p>
                                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </fieldset>
            @endif

            <fieldset class="!mt-8">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                    disabled
                >
                    Simpan Staff Baru
                </button>
                <button type="reset" class="px-4 py-3.5 font-semibold text-gray-500">Batal</button>
            </fieldset>
        </form>
    </div>
</main>
