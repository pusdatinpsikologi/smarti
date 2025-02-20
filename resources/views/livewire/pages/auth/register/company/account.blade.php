<?php

use App\DTO\Users\CreateUser;
use App\DTO\Companies\CreateCompany;
use App\Livewire\Forms\CompanyFilling;
use App\Livewire\Forms\LoginForm;
use App\Services\CompanyService;
use App\Services\UserService;
use App\Services\UserPermissionsService;
use App\Services\RandomizeService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\Attributes\On;

new #[Layout('layouts.authentication')] class extends Component {
    private $companyService;
    private $userService;
    private $randomizeService;
    private $userPermissionsService;

    public CompanyFilling $form;
    public LoginForm $hidden;
    public $breadcrumbs = [];

    public function boot(
        CompanyService $companyService,
        UserService $userService,
        UserPermissionsService $userPermissionsService,
        RandomizeService $randomizeService,
    ) {
        $this->companyService = $companyService;
        $this->userService = $userService;
        $this->userPermissionsService = $userPermissionsService;
        $this->randomizeService = $randomizeService;
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Akun Perusahaan',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'User',
                'icon' => null,
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Perusahaan',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function register()
    {
        $account_type = session()->get('account_type');
        $account_profile = session()->get('account_profile');
        $company_profile = $this->form->validated();
        $company_data = array_merge(
            [
                'pic_name' => $account_profile['name'],
                'email' => $account_profile['email'],
                'password' => $account_profile['password'],
            ],
            $company_profile,
        );

        $companyDTO = new CreateCompany(
            $company_data['name'],
            $company_data['sector'],
            $company_data['occupation'],
            $company_data['pic_name'],
            $company_data['email'],
            $company_data['password'],
        );

        $company = $this->companyService->create($companyDTO);

        if ($company === 'Company Email already exists') {
            return $this->dispatch(
                'show-toast-error',
                title: 'Email Perusahaan',
                description: 'Email sudah pernah digunakan, silahkan gunakan email yang berbeda',
            );
        }

        $user_data = array_merge($account_profile, [
            'type' => $account_type,
            'verification_code' => $this->randomizeService->setVerificationCode(),
        ]);

        $userDTO = new CreateUser(
            $user_data['name'],
            $user_data['email'],
            $user_data['password'],
            $user_data['verification_code'],
            $user_data['type'],
        );

        $user = $this->userService->create($userDTO);

        $this->userPermissionsService->assignRoleToB2BAdmin($user->app_id);

        $user->companies()->associate($company);
        $user->save();

        session()->put('user-data', $user);
        $this->authenticate($account_profile);
        return $this->redirectRoute('register.verify.email');
    }

    public function authenticate($account_profile)
    {
        $this->hidden->fill([
            'email' => $account_profile['email'],
            'password' => $account_profile['password'],
        ]);
        $this->hidden->authenticate();

        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/register', navigate: true);
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="flex h-full w-[400px] flex-col justify-center gap-8">
        <a
            href="/register/company/profile"
            wire:navigate
            class="w-fit rounded-lg border bg-white px-3 py-[10px] shadow-chevron-button"
        >
            <x-icon-chevron-left class="h-4 w-4" />
        </a>

        <x-toast-error />

        <div>
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h1 class="mt-3 font-quicksand text-3xl font-bold">Perusahaan</h1>
        </div>

        <form wire:submit="register" class="flex flex-col gap-[30px]">
            <fieldset class="flex flex-col gap-y-[30px]">
                <div>
                    <x-forms.input-label for="name" :value="__('Nama Perusahaan')" class="font-semibold" />
                    <x-forms.text-input
                        wire:model="form.name"
                        id="name"
                        class="mt-1 block w-full"
                        type="text"
                        name="name"
                        required
                        autofocus
                        autocomplete="off"
                    />
                    <x-forms.input-error :messages="$errors->get('form.name')" class="mt-2" />
                </div>

                <div>
                    <x-forms.input-label for="sector" :value="__('Jenis Industri')" class="font-semibold" />
                    <label for="form.sector" class="mt-1 block w-full rounded-lg bg-white shadow-text-input">
                        <select
                            name="form.sector"
                            id="form.sector"
                            wire:model="form.sector"
                            class="w-full rounded-lg border-gray-200 p-0 px-4 py-3 text-sm text-neutral-500 focus:border-blue-500 focus:ring-blue-500 has-[:not(:first-child):checked]:text-inherit dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                        >
                            <option value="" disabled selected class="text-neutral-400">Pilih</option>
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
                </div>

                <div>
                    <x-forms.input-label for="occupation" :value="__('Jabatan Anda')" class="font-semibold" />

                    <x-forms.text-input
                        wire:model="form.occupation"
                        id="occupation"
                        class="mt-1 block w-full"
                        type="text"
                        name="occupation"
                        required
                        autocomplete="off"
                    />

                    <x-forms.input-error :messages="$errors->get('form.sector')" class="mt-2" />
                </div>
            </fieldset>

            <x-buttons.primary-button
                class="w-full bg-blue-ui px-4 py-[14px] text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                Daftar
            </x-buttons.primary-button>
        </form>
    </div>
</div>
