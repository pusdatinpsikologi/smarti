<?php

use App\Livewire\Forms\CompanyFilling;
use App\Models\User;
use App\Services\CompanyService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    private $companyService;
    public CompanyFilling $form;

    public function boot(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    public function register()
    {
        $account_profile = session()->get('account_profile');

        $user = User::factory()->create($account_profile);
        $user->sendEmailVerificationNotification();

        $company_profile = $this->form->validated();
        $data = array_merge(
            [
                'pic_name' => $account_profile['name'],
                'email' => $account_profile['email'],
                'password' => $account_profile['password'],
            ],
            $company_profile,
        );

        $this->companyService->create($data);

        session()->put('user-data', $user);
        $this->redirectRoute('register.company.verify.email');
    }
}; ?>

<div class="grid h-full place-items-center">
    <div
        class="mx-auto my-28 flex h-full w-[400px] flex-col justify-start gap-12 pt-10"
    >
        <a
            href="{{ route('register.company.user.profile') }}"
            class="w-fit rounded bg-white p-4 shadow-chevron-button"
        >
            <x-icon-chevron-left />
        </a>

        <div>
            <hgroup class="flex items-center gap-x-4">
                <p class="inline-flex items-center space-x-[10px] text-blue-ui">
                    <x-icon-user class="h-4 w-4" />
                    <span>Akun Perusahaan</span>
                </p>
                <x-icon-chevron-right class="h-3 w-3" />
                <p class="text-blue-ui">User</p>
                <x-icon-chevron-right class="h-3 w-3" />
                <p class="font-semibold text-black-ui">Perusahaan</p>
            </hgroup>
            <h1 class="mt-3 text-3xl font-bold">Perusahaan</h1>
        </div>

        <form wire:submit="register" class="flex flex-col gap-[30px]">
            <fieldset class="flex flex-col gap-y-[30px]">
                <div>
                    <x-forms.input-label
                        for="name"
                        :value="__('Nama Perusahaan')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="form.name"
                        placeholder="Emilia"
                        id="name"
                        class="mt-1 block w-full"
                        type="text"
                        name="name"
                        required
                        autofocus
                    />
                    <x-input-error
                        :messages="$errors->get('form.name')"
                        class="mt-2"
                    />
                </div>

                <div>
                    <x-forms.input-label
                        for="sector"
                        :value="__('Jenis Industri')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="form.sector"
                        placeholder="Logistik"
                        id="sector"
                        class="mt-1 block w-full"
                        type="text"
                        name="sector"
                        required
                        autofocus
                    />
                    <x-input-error
                        :messages="$errors->get('form.sector')"
                        class="mt-2"
                    />
                </div>

                <div>
                    <x-forms.input-label
                        for="occupation"
                        :value="__('Jabatan Anda')"
                        class="font-semibold"
                    />

                    <x-forms.text-input
                        wire:model="form.occupation"
                        id="occupation"
                        class="mt-1 block w-full"
                        type="text"
                        placeholder="Staff"
                        name="occupation"
                        required
                    />

                    <x-input-error
                        :messages="$errors->get('form.sector')"
                        class="mt-2"
                    />
                </div>
            </fieldset>

            <div class="mt-10">
                <x-primary-button class="w-full text-white">
                    Daftar
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
