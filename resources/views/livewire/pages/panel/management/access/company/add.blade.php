<?php

use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('layouts.app')] class extends Component {
    public $list_of_companies;

    private $company_base_field = [
        'app_id' => '',
        'name' => '',
        'sector' => '',
        'pic_name' => '',
        'email' => '',
        'occupation' => '',
        'total_staff' => 1,
        'pic_phone_number' => null,
    ];

    #[Validate('required|string|max:255')]
    public $form = [
        'name' => '',
        'sector' => '',
        'pic_name' => '',
        'email' => '',
        'occupation' => '',
        'logo' => '',
    ];

    public function boot()
    {
        if (! Session::get('external-companies')) {
            $this->redirectRoute('access');
        }
    }

    public function addCompany()
    {
        $prevCompanies = Session::get('external-companies');
        $company = array_merge($this->company_base_field, $this->form);
        $company = json_decode(json_encode($company));
        $company->app_id = uniqid('company_');

        Session::put('external-companies', array_merge($prevCompanies, [$company]));

        $this->clearForm();
        $this->redirectRoute('access');
    }

    private function clearForm()
    {
        $this->form = [
            'name' => '',
            'sector' => '',
            'pic_name' => '',
            'email' => '',
            'occupation' => '',
            'logo' => '',
        ];
    }
}; ?>

<section class="flex h-screen flex-col items-center" x-data="{ navigation: 'second-nav' }">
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
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Perusahaan</h2>
    </hgroup>

    <article class="flex w-full flex-col px-12 py-8">
        <form wire:submit="addCompany" class="space-y-4">
            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="name" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="name" :value="__('Nama Perusahaan')" />
                    <x-forms.text-input
                        placeholder="PT. Unilever Indonesia"
                        id="name"
                        class="mt-1 block w-full"
                        name="name"
                        required
                        autofocus
                        wire:model="form.name"
                    />
                    <x-forms.input-error :messages="$errors->get('form.name')" class="mt-2" />
                </label>

                <label for="form.sector" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form.sector" :value="__('Industri')" class="font-semibold" />
                    <label for="form.sector" class="mt-1 block w-full rounded-lg bg-white shadow-text-input">
                        <select
                            id="form.sector"
                            name="form.sector"
                            required
                            autofocus
                            wire:model="form.sector"
                            class="w-full rounded-lg border-gray-200 p-0 px-4 py-3 text-sm text-neutral-500 focus:border-blue-500 focus:ring-blue-500 has-[:not(:first-child):checked]:text-inherit dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                        >
                            <option value="" disabled selected class="text-neutral-400">Consumer Goods</option>
                            <option value="Consumer Goods">Consumer Goods</option>
                            <option value="Telekomunikasi">Telekomunikasi</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Logistik">Logistik</option>
                            <option value="Pertambangan">Pertambangan</option>
                            <option value="Energi">Energi</option>
                            <option value="Properti">Properti</option>
                            <option value="Konstruksi">Konstruksi</option>
                            <option value="Kesehatan">Kesehatan</option>
                            <option value="Asuransi">Asuransi</option>
                            <option value="Pendidikan">Pendidikan</option>
                            <option value="Hukum">Hukum</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </label>
                    <x-forms.input-error :messages="$errors->get('form.sector')" class="mt-2" />
                </label>
            </fieldset>

            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="form.pic_name" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form.pic_name" :value="__('Nama PIC')" />
                    <x-forms.text-input
                        placeholder="Emilia Regar"
                        id="form.pic_name"
                        class="mt-1 block w-full"
                        name="form.pic_name"
                        required
                        autofocus
                        wire:model="form.pic_name"
                    />
                    <x-forms.input-error :messages="$errors->get('form.pic_name')" class="mt-2" />
                </label>

                <label for="email" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="email" :value="__('Email')" />
                    <x-forms.text-input
                        placeholder="emilia@email.com"
                        id="email"
                        class="mt-1 block w-full"
                        name="email"
                        required
                        autofocus
                        wire:model="form.email"
                    />
                    <x-forms.input-error :messages="$errors->get('form.email')" class="mt-2" />
                </label>

                <label for="form.occupation" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form.occupation" :value="__('Jabatan')" class="font-semibold" />
                    <label for="form.occupation" class="mt-1 block w-full rounded-lg bg-white shadow-text-input">
                        <select
                            id="form.occupation"
                            name="form.occupation"
                            required
                            autofocus
                            wire:model="form.occupation"
                            class="w-full rounded-lg border-gray-200 p-0 px-4 py-3 text-sm text-neutral-500 focus:border-blue-500 focus:ring-blue-500 has-[:not(:first-child):checked]:text-inherit dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                        >
                            <option value="" disabled selected class="text-neutral-400">Project Manager</option>
                            <option value="Telekomunikasi">Project Manager</option>
                            <option value="Transportasi">Data Analyst</option>
                            <option value="Logistik">Software Developer</option>
                            <option value="Pertambangan">Digital Marketing Specialist</option>
                            <option value="Energi">Systems Engineer</option>
                            <option value="Properti">UI/UX Designer</option>
                            <option value="Konstruksi">Accountant</option>
                            <option value="Kesehatan">Human Resources Manager</option>
                            <option value="Asuransi">Cybersecurity Expert</option>
                            <option value="Pendidikan">Business Consultant</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </label>
                    <x-forms.input-error :messages="$errors->get('form.occupation')" class="mt-2" />
                </label>
            </fieldset>

            <fieldset class="flex w-full flex-col justify-between gap-x-5">
                <label for="form.logo" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form.logo" :value="__('Logo Perusahaan')" />
                    <input
                        id="form.logo"
                        name="form.logo"
                        type="file"
                        hidden
                        class="hidden"
                        accept="image/jpg, image/jpeg, image/png"
                        wire:model="form.logo"
                    />
                    <div
                        class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                    >
                        <div
                            class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white"
                        >
                            <div class="flex flex-col items-center">
                                <figure class="w-[70px]">
                                    {{-- <img src="/images/image_group.jpg" alt="" /> --}}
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

            <fieldset class="!mt-8">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                >
                    Simpan Perusahaan Baru
                </button>
                <button type="reset" class="px-4 py-3.5 font-semibold text-gray-500">Batal</button>
            </fieldset>
        </form>
    </article>
</section>
