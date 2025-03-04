<?php

use App\Services\UserService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Actions\Logout;
use Livewire\WithFileUploads;
use Spatie\Image\Image;
use Spatie\Image\Enums\Fit;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userService;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate]
    public string $email = '';

    #[Validate('nullable|string|max:255')]
    public string $phone_number = '';

    #[Validate('required|string|in:pria,wanita')]
    public string $gender = '';

    #[Validate('nullable|string|max:255')]
    public string $birthplace = '';

    #[Validate('required')]
    public string $birthdate = '';

    #[Validate('nullable')]
    public string $education = 'SD';

    #[Validate('nullable')]
    public string $major = '';

    #[Validate('nullable')]
    public string $address = '';

    #[Validate('nullable|string')]
    public string $province = '';

    #[Validate('nullable')]
    public string $city = '';

    #[Validate('nullable|string|max:255')]
    public string $company_name = '';

    #[Validate('nullable|string|max:255')]
    public string $company_occupation = '';

    #[Validate('nullable|string')]
    public string $company_sector = '';

    #[Validate('nullable|string|max:255')]
    public string $company_province = '';

    #[Validate('nullable|string|max:255')]
    public string $company_city = '';

    #[Validate('nullable|string')]
    public string $company_address = '';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public $showModal = false;
    public $showNewPasswordModal = false;
    public $maximum_date;
    public $user;

    #[Validate('image|max:2048')]
    public $file;

    public array $files = [];
    public $filesName = [];

    public $own_documents = [];

    public $showModalDeleteExistingDocument = false;
    public $existing_document_id = null;

    public $list_of_province = [];
    public $list_of_city = [];
    public $list_of_city_company = [];

    public $existing_photos = null;

    #[Validate('image|max:2048')]
    public $photos = null;

    public function setFormData()
    {
        $this->user = Auth::user();

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone_number = $this->user->phone_number ?? '';
        $this->gender = $this->user->gender === null ? '' : $this->user->gender;
        $this->birthplace = $this->user->birthplace ?? '';
        $this->birthdate = $this->user->birthdate === null ? date('Y-m-d') : $this->user->birthdate->format('Y-m-d');
        $this->education = $this->user->education ?? '';
        $this->major = $this->user->major ?? '';
        $this->address = $this->user->address ?? '';
        $this->province = $this->user->province ?? '';
        $this->city = $this->user->city ?? '';
        $this->company_name = $this->user->companies->name ?? '';
        $this->company_occupation = $this->user->companies->occupation ?? '';
        $this->company_sector = $this->user->companies->sector ?? '';
        $this->company_province = $this->user->companies->province ?? '';
        $this->company_city = $this->user->companies->city ?? '';
        $this->company_address = $this->user->companies->address ?? '';
        $this->existing_photos = $this->user->avatar;

        $this->list_of_province = $this->userService->getProvince();
        $this->list_of_city = $this->userService->getCityByProvince($this->province);
        $this->list_of_city_company = $this->userService->getCityByProvince($this->company_province);

        $this->own_documents = $this->userService->getOwnDocuments();
    }

    public function mount()
    {
        $this->setFormData();

        $this->maximum_date = now()
            ->subYears(5)
            ->toDateString();
    }

    public function uploadedPhotosTemporary()
    {
        return Image::useImageDriver('gd')
            ->loadFile($this->photos->getPathName())
            ->fit(Fit::Crop, 800, 800)
            ->save();
    }

    public function uploadedPhotosTemporaryError()
    {
        $this->dispatch(
            'show-toast-error',
            title: __('Foto Profil'),
            description: __('Ukuran File terlalu besar, maksimum 2MB'),
        );
    }

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function changeEducation()
    {
        if ($this->education === 'SD' || $this->education === 'SMP' || $this->education === 'SMA') {
            $this->major = '';
        } else {
            $this->major = $this->user->major ?? '';
        }
    }

    public function changeCity()
    {
        $this->list_of_city = $this->userService->getCityByProvince($this->province);
    }

    public function changeCompanyCity()
    {
        $this->list_of_city_company = $this->userService->getCityByProvince($this->company_province);
    }

    public function updateProfileInformation()
    {
        $this->user = Auth::user();

        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->user->id,
            'gender' => 'required|string',
            'birthdate' => 'required|string',
            'phone_number' => 'nullable|string|max:255',
            'birthplace' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
        ]);

        $validated['gender'] = strtolower($validated['gender']);
        $this->user->fill($validated);

        if ($this->user->isDirty('email')) {
            $this->user->email_verified_at = null;
        }

        if ($this->photos !== null) {
            $this->photos->storeAs('private/avatar', $this->photos->getClientOriginalName());
            $this->user->avatar = '/private/avatar/' . $this->photos->getClientOriginalName();
        }

        if (! empty($this->files)) {
            foreach ($this->files as $file) {
                $file->original_file->storeAs('private/own-documents', $file->original_name);
            }

            $document_response = $this->userService->storeOwnDocument($this->files);

            if ($document_response === 'file already exists') {
                return $this->dispatch(
                    'show-toast-error',
                    title: __('Duplikasi Dokumen'),
                    description: __('Dokumen sudah pernah disimpan, silahkan untuk mengunggah dokumen yang berbeda'),
                );
            }
        }

        $this->user->save();

        if ($this->user->hasRole(['B2B Admin', 'Super Admin', 'Admin'])) {
            $this->user->companies->name = $this->company_name;
            $this->user->companies->occupation = $this->company_occupation;
            $this->user->companies->sector = $this->company_sector;
            $this->user->companies->province = $this->company_province;
            $this->user->companies->city = $this->company_city;
            $this->user->companies->address = $this->company_address;
            $this->user->companies->save();
        }

        $this->dispatch(
            'show-toast-success',
            title: __('Perubahan Profil'),
            description: __('Profil anda berhasil diperbaharui'),
        );
    }

    public function confirmCurrentPassword()
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
            ]);
            $this->showModal = false;
            $this->showNewPasswordModal = true;
        } catch (ValidationException $e) {
            $this->showModal = true;
            $this->reset('current_password');

            throw $e;
        }
    }

    public function showPasswordModal()
    {
        $this->showModal = true;
        $this->dispatch('change current password');
    }

    public function cancelChangePassword()
    {
        $this->current_password = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->resetErrorBag();
        $this->showModal = false;
        $this->showNewPasswordModal = false;
    }

    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
            $this->showNewPasswordModal = false;
        } catch (ValidationException $e) {
            $this->reset('password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('password', 'password_confirmation');
        $this->dispatch(
            'show-toast-success',
            title: __('Ubah Kata Sandi'),
            description: __('Kata Sandi Anda telah diperbaharui, silahkan login kembali'),
        );
        $this->dispatch('logout');
    }

    #[On('redirect to logout')]
    public function redirectToLogout()
    {
        $this->dispatch('logout');
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirectRoute('login', navigate: true);
    }

    public function showImageValidation()
    {
        $this->dispatch(
            'show-toast-error',
            title: __('File'),
            description: __('Ukuran File terlalu besar, maksimum 2MB'),
        );
    }

    public function backToProfile()
    {
        return $this->redirectRoute('profile', navigate: true);
    }

    public function uploadedImageTemporary()
    {
        if (! empty($this->files)) {
            foreach ($this->files as $file) {
                if ($file->original_name === $this->file->getClientOriginalName()) {
                    return $this->dispatch(
                        'show-toast-error',
                        title: __('Duplikasi Dokumen'),
                        description: __('Mohon untuk mengunggah dokumen yang berbeda'),
                    );
                }
            }
        }

        $this->files[] = (object) [
            'id' => $this->file->getClientOriginalName(),
            'name' => pathinfo($this->file->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $this->file->getClientOriginalName(),
            'size' => round($this->file->getSize() / 1024),
            'mime' => $this->file->getMimeType(),
            'original_file' => $this->file,
        ];

        foreach ($this->files as $index => $file) {
            $this->filesName[$index] = $file->name;
        }
    }

    public function changeFileName($index)
    {
        $this->files[$index]->name = $this->filesName[$index];
    }

    public function removeFile($index)
    {
        unset($this->files[$index]);
        unset($this->filesName[$index]);
        $this->files = array_values($this->files);
    }

    public function downloadDocument($document)
    {
        $document_object = json_decode($document);
        return redirect()->route('secure.download.own-document', ['filename' => $document_object->original_file_name]);
    }

    public function showModalDeleteOwnDocument($id)
    {
        $this->existing_document_id = $id;
        $this->showModalDeleteExistingDocument = true;
    }

    #[On('delete')]
    function delete(string $title, $data = null, bool $close = false)
    {
        if (! $close) {
            if ($data === 'delete-own-document') {
                $this->userService->deleteOwnDocument($this->existing_document_id);
                $this->dispatch(
                    'show-toast-success',
                    title: __('Dokumen'),
                    description: __('Dokumen berhasil dihapus'),
                );
                $this->own_documents = $this->userService->getOwnDocuments();
                $this->showModalDeleteExistingDocument = false;
            }
        }
        $this->showModalDeleteExistingDocument = false;
    }
};
?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Profile</h2>
    <div class="px-8 pb-4">
        <form wire:submit="updateProfileInformation" class="space-y-10">
            <div class="mx-auto flex flex-col gap-10">
                <div
                    class="relative mx-auto flex h-[134px] w-[134px] items-center justify-center rounded-full bg-slate-100"
                >
                    @if ($this->photos)
                        <div class="h-full w-full overflow-hidden rounded-full">
                            <div
                                class="h-full w-full bg-cover"
                                style="background-image: url('{{ $this->photos->temporaryUrl() }}')"
                            ></div>
                        </div>
                    @else
                        @if ($this->existing_photos)
                            <div class="h-full w-full overflow-hidden rounded-full">
                                <div
                                    class="h-full w-full bg-cover"
                                    style="background-image: url('{{ $this->existing_photos }}')"
                                ></div>
                            </div>
                        @else
                            <x-icon-user class="h-20 w-20" />
                        @endif
                    @endif

                    <label
                        for="profile"
                        x-on:livewire-upload-finish="$wire.uploadedPhotosTemporary()"
                        x-on:livewire-upload-error="$wire.uploadedPhotosTemporaryError()"
                        class="absolute bottom-0 right-0 inline-flex cursor-pointer rounded-md bg-slate-100 p-[11px] shadow-md"
                    >
                        <input type="file" name="profile" id="profile" class="hidden" wire:model="photos" />

                        <x-icon-camera />
                    </label>
                </div>
                <section class="flex flex-col gap-4">
                    <div>
                        <h2 class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Akun Anda') }}
                        </h2>
                        <livewire:components.divider />
                    </div>

                    <x-toast-success />
                    <x-toast-error />

                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-1">
                            <x-forms.input-label for="name" :value="__('Nama Lengkap')" class="font-semibold" />
                            <x-forms.text-input
                                wire:model="name"
                                id="name"
                                name="name"
                                type="text"
                                class="mt-1 block w-full"
                            />
                            <x-forms.input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="email" :value="__('Email')" class="font-semibold" />

                                <x-forms.text-input
                                    wire:model.live="email"
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                />
                                <x-forms.input-error class="mt-2" :messages="$errors->get('email')" />

                                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                                    <div wire:init="redirectToLogout">
                                        <p class="mt-2 text-sm text-gray-800 dark:text-gray-200">
                                            {{ __('Email anda sudah berubah, silahkan untuk login kembali') }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="email" :value="__('Password')" class="font-semibold" />

                                <div class="relative">
                                    <x-forms.text-input
                                        type="password"
                                        class="mt-1 block w-full"
                                        disabled
                                        placeholder="••••••••"
                                    />

                                    {{-- confirm password modal --}}
                                    <div wire:key="{{ rand() }}">
                                        <div x-data="{ modalOpen: $wire.entangle('showModal') }">
                                            <x-buttons.primary-button
                                                type="button"
                                                wire:click="showPasswordModal"
                                                class="absolute right-2 top-[55%] h-8 w-[120px] -translate-y-1/2 bg-blue-ui text-[11px] text-white"
                                            >
                                                {{ __('Ubah Kata Sandi') }}
                                            </x-buttons.primary-button>
                                            <x-forms.modal modalOpen="modalOpen">
                                                <form
                                                    wire:submit="confirmCurrentPassword"
                                                    x-data="{ showPassword: false }"
                                                >
                                                    <div class="mt-4 flex flex-col gap-4">
                                                        <div class="flex items-center justify-center">
                                                            <x-icon-pass-key />
                                                        </div>
                                                        <div class="flex flex-col gap-2 text-center">
                                                            <span class="text-2xl font-bold">
                                                                {{ __('Ubah Kata Sandi') }}
                                                            </span>
                                                            <p class="font-medium text-secondary-gray">
                                                                {{ __('Masukan kata sandi lama Anda sebelum ubah kata sandi baru') }}
                                                            </p>
                                                        </div>

                                                        <div class="relative">
                                                            <input
                                                                wire:model="current_password"
                                                                id="current-password"
                                                                :type="showPassword ? 'text' : 'password'"
                                                                name="current_password"
                                                                autocomplete="current-password"
                                                                class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                            />
                                                            <button
                                                                type="button"
                                                                class="absolute end-0 top-0 rounded-e-md p-3.5"
                                                                @click="showPassword = !showPassword"
                                                            >
                                                                <svg
                                                                    class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
                                                                    width="24"
                                                                    height="24"
                                                                    viewBox="0 0 24 24"
                                                                    fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2"
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                >
                                                                    <path
                                                                        class="hs-password-active:hidden"
                                                                        d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
                                                                    ></path>
                                                                    <path
                                                                        class="hs-password-active:hidden"
                                                                        d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                                                    ></path>
                                                                    <path
                                                                        class="hs-password-active:hidden"
                                                                        d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                                                    ></path>
                                                                    <line
                                                                        class="hs-password-active:hidden"
                                                                        x1="2"
                                                                        x2="22"
                                                                        y1="2"
                                                                        y2="22"
                                                                    ></line>
                                                                    <path
                                                                        class="hs-password-active:block hidden"
                                                                        d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                                                    ></path>
                                                                    <circle
                                                                        class="hs-password-active:block hidden"
                                                                        cx="12"
                                                                        cy="12"
                                                                        r="3"
                                                                    ></circle>
                                                                </svg>
                                                            </button>
                                                        </div>

                                                        <x-forms.input-error
                                                            class="mt-2"
                                                            :messages="$errors->get('current_password')"
                                                        />
                                                        <div class="flex items-center justify-center gap-4">
                                                            <x-buttons.secondary-button
                                                                type="submit"
                                                                class="h-[38px] text-sm font-semibold"
                                                            >
                                                                {{ __('Konfirmasi') }}
                                                            </x-buttons.secondary-button>
                                                            <x-buttons.primary-button
                                                                type="button"
                                                                class="h-[38px] w-[75px] bg-blue-ui text-white"
                                                                wire:click="cancelChangePassword"
                                                            >
                                                                {{ __('Cancel') }}
                                                            </x-buttons.primary-button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </x-forms.modal>
                                        </div>
                                    </div>

                                    {{-- create new password modal --}}

                                    <div wire:key="{{ rand() }}">
                                        <div
                                            x-data="{
                                                modalOpen: $wire.entangle('showNewPasswordModal'),
                                                showPassword: false,
                                                showConfirmationPassword: false,
                                            }"
                                        >
                                            <x-forms.modal modalOpen="modalOpen">
                                                <form wire:submit="updatePassword">
                                                    <div class="mt-4 flex flex-col gap-4">
                                                        <div class="flex items-center justify-center">
                                                            <x-icon-pass-key />
                                                        </div>

                                                        <div class="flex flex-col gap-2 text-center">
                                                            <span class="text-2xl font-bold">
                                                                {{ __('Buat Kata Sandi Baru') }}
                                                            </span>
                                                            <p class="font-medium text-secondary-gray">
                                                                {{ __('Masukan kata sandi baru Anda dan konfirmasi kata sandi') }}
                                                            </p>
                                                        </div>

                                                        <div class="flex flex-col gap-2">
                                                            <x-forms.input-label
                                                                for="password"
                                                                :value="__('Kata Sandi Baru')"
                                                                class="font-semibold"
                                                            />

                                                            <div class="relative">
                                                                <input
                                                                    id="password"
                                                                    wire:model="password"
                                                                    :type="showPassword ? 'text' : 'password'"
                                                                    name="current_password"
                                                                    autocomplete="current-password"
                                                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                                />
                                                                <button
                                                                    type="button"
                                                                    class="absolute end-0 top-0 rounded-e-md p-3.5"
                                                                    @click="showPassword = !showPassword"
                                                                >
                                                                    <svg
                                                                        class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
                                                                        width="24"
                                                                        height="24"
                                                                        viewBox="0 0 24 24"
                                                                        fill="none"
                                                                        stroke="currentColor"
                                                                        stroke-width="2"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                    >
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                                                        ></path>
                                                                        <line
                                                                            class="hs-password-active:hidden"
                                                                            x1="2"
                                                                            x2="22"
                                                                            y1="2"
                                                                            y2="22"
                                                                        ></line>
                                                                        <path
                                                                            class="hs-password-active:block hidden"
                                                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                                                        ></path>
                                                                        <circle
                                                                            class="hs-password-active:block hidden"
                                                                            cx="12"
                                                                            cy="12"
                                                                            r="3"
                                                                        ></circle>
                                                                    </svg>
                                                                </button>
                                                            </div>

                                                            <x-forms.input-error
                                                                class="mt-2"
                                                                :messages="$errors->get('password')"
                                                            />

                                                            <x-forms.input-label
                                                                for="password_confirmation"
                                                                :value="__('Konfirmasi Kata Sandi')"
                                                                class="font-semibold"
                                                            />
                                                            <div class="relative">
                                                                <input
                                                                    id="password_confirmation"
                                                                    wire:model="password_confirmation"
                                                                    :type="showConfirmationPassword ? 'text' : 'password'"
                                                                    name="current_password"
                                                                    autocomplete="current-password"
                                                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                                />
                                                                <button
                                                                    type="button"
                                                                    class="absolute end-0 top-0 rounded-e-md p-3.5"
                                                                    @click="showConfirmationPassword = !showConfirmationPassword"
                                                                >
                                                                    <svg
                                                                        class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
                                                                        width="24"
                                                                        height="24"
                                                                        viewBox="0 0 24 24"
                                                                        fill="none"
                                                                        stroke="currentColor"
                                                                        stroke-width="2"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                    >
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                                                        ></path>
                                                                        <line
                                                                            class="hs-password-active:hidden"
                                                                            x1="2"
                                                                            x2="22"
                                                                            y1="2"
                                                                            y2="22"
                                                                        ></line>
                                                                        <path
                                                                            class="hs-password-active:block hidden"
                                                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                                                        ></path>
                                                                        <circle
                                                                            class="hs-password-active:block hidden"
                                                                            cx="12"
                                                                            cy="12"
                                                                            r="3"
                                                                        ></circle>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <x-forms.input-error
                                                                class="mt-2"
                                                                :messages="$errors->get('password_confirmation')"
                                                            />
                                                        </div>

                                                        <div class="flex items-center justify-center gap-4">
                                                            <x-buttons.secondary-button
                                                                type="submit"
                                                                class="h-[38px] text-sm font-semibold"
                                                            >
                                                                {{ __('Ubah Kata Sandi') }}
                                                            </x-buttons.secondary-button>
                                                            <x-buttons.primary-button
                                                                type="button"
                                                                class="h-[38px] w-[75px] bg-blue-ui text-white"
                                                                wire:click="cancelChangePassword"
                                                            >
                                                                {{ __('Batal') }}
                                                            </x-buttons.primary-button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </x-forms.modal>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="flex flex-col gap-4">
                    <div>
                        <h2 class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Data Anda') }}
                        </h2>
                        <livewire:components.divider />
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="phone_number"
                                    :value="__('Nomor Ponsel')"
                                    class="font-semibold"
                                />

                                <x-forms.text-input
                                    wire:model="phone_number"
                                    id="phone_number"
                                    name="phone_number"
                                    class="mt-1 block w-full"
                                    type="text"
                                    onkeypress="return /[0-9]/i.test(event.key)"
                                />
                            </div>

                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" class="font-semibold" />
                                <x-forms.select-box wire:model.fill="gender" id="gender">
                                    <option value="Pria">{{ __('Pria') }}</option>
                                    <option value="Wanita">{{ __('Wanita') }}</option>
                                </x-forms.select-box>
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="birthplace"
                                    :value="__('Tempat Lahir')"
                                    class="font-semibold"
                                />

                                <x-forms.text-input
                                    wire:model="birthplace"
                                    id="birthplace"
                                    name="birthplace"
                                    class="mt-1 block w-full"
                                />
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="birthdate"
                                    :value="__('Tanggal Lahir')"
                                    class="font-semibold"
                                />
                                <input
                                    wire:model="birthdate"
                                    type="date"
                                    id="birthdate"
                                    name="birthdate"
                                    max="{{ $maximum_date }}"
                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                />
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="education"
                                    :value="__('Pendidikan Terakhir')"
                                    class="font-semibold"
                                />

                                <select
                                    id="education"
                                    wire:model.live="education"
                                    wire:change="changeEducation"
                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                                >
                                    <option value="" default class="text-gray-500">{{ __('Pilih') }}</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="major" :value="__('Jurusan')" class="font-semibold" />
                                <x-forms.text-input
                                    wire:model="major"
                                    id="major"
                                    name="major"
                                    class="mt-1 block w-full"
                                    disabled="{{$this->education === ''  || $this->education === 'SD' || $this->education === 'SMP'}}"
                                />
                            </div>
                        </div>

                        <div class="flex">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="address"
                                    :value="__('Alamat Lengkap')"
                                    class="font-semibold"
                                />

                                <x-forms.text-area id="address" wire:model="address" class="h-[107px]" placeholder="" />
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label for="province" :value="__('Provinsi')" class="font-semibold" />

                                <x-forms.select-box id="province" wire:model="province" wire:change="changeCity">
                                    <option value="" disabled>{{ __('Pilih') }}</option>
                                    @if (! empty($this->list_of_province))
                                        @foreach ($this->list_of_province as $item)
                                            <option value="{{ $item }}">
                                                {{ $item }}
                                            </option>
                                        @endforeach
                                    @endif
                                </x-forms.select-box>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="city" :value="__('Kota')" class="font-semibold" />
                                <x-forms.select-box wire:model="city" id="city">
                                    <option value="" disabled>{{ __('Pilih') }}</option>
                                    @if (! empty($this->list_of_city))
                                        @foreach ($this->list_of_city as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                    @endif
                                </x-forms.select-box>
                            </div>
                        </div>
                    </div>
                </section>

                @if ($this->user->hasRole(['B2B Admin', 'Super Admin', 'Admin']))
                    <section class="flex flex-col gap-4">
                        <div>
                            <h2 class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Perusahaan') }}
                            </h2>
                            <livewire:components.divider />
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="flex gap-5">
                                <div class="flex flex-1 flex-col gap-1">
                                    <x-forms.input-label
                                        for="company_name"
                                        :value="__('Nama Perusahaan')"
                                        class="font-semibold"
                                    />

                                    <x-forms.text-input
                                        wire:model="company_name"
                                        id="company_name"
                                        name="company_name"
                                        class="mt-1 block w-full"
                                        type="text"
                                    />
                                </div>
                            </div>
                            <div class="flex gap-5">
                                <div class="flex flex-1 flex-col gap-1">
                                    <x-forms.input-label
                                        for="company_occupation"
                                        :value="__('Jabatan di Perusahaan')"
                                        class="font-semibold"
                                    />

                                    <x-forms.text-input
                                        wire:model="company_occupation"
                                        id="company_occupation"
                                        name="company_occupation"
                                        class="mt-1 block w-full"
                                        type="text"
                                    />
                                </div>

                                <div class="flex flex-1 flex-col gap-2">
                                    <x-forms.input-label
                                        for="form.sector"
                                        :value="__('Industri')"
                                        class="font-semibold"
                                    />
                                    <select
                                        id="form.sector"
                                        name="form.sector"
                                        wire:model="company_sector"
                                        class="w-full rounded-lg border-gray-200 p-0 px-4 py-3 text-sm text-neutral-500 focus:border-blue-500 focus:ring-blue-500 has-[:not(:first-child):checked]:text-inherit dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                    >
                                        <option value="" disabled selected class="text-neutral-400">
                                            Consumer Goods
                                        </option>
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
                                </div>
                            </div>

                            <div class="flex gap-5">
                                <div class="flex flex-1 flex-col gap-2">
                                    <x-forms.input-label
                                        for="company_province"
                                        :value="__('Provinsi')"
                                        class="font-semibold"
                                    />

                                    <x-forms.select-box
                                        wire:model="company_province"
                                        wire:change="changeCompanyCity"
                                        id="company_province"
                                    >
                                        <option value="" disabled>{{ __('Pilih') }}</option>
                                        @if (! empty($this->list_of_province))
                                            @foreach ($this->list_of_province as $item)
                                                <option value="{{ $item }}">
                                                    {{ $item }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </x-forms.select-box>
                                </div>

                                <div class="flex flex-1 flex-col gap-1">
                                    <x-forms.input-label
                                        for="company_city"
                                        :value="__('Kota')"
                                        class="font-semibold"
                                    />
                                    <x-forms.select-box wire:model="company_city" id="company_city">
                                        <option value="" disabled>{{ __('Pilih') }}</option>
                                        @if (! empty($this->list_of_city_company))
                                            @foreach ($this->list_of_city_company as $item)
                                                <option value="{{ $item }}">{{ $item }}</option>
                                            @endforeach
                                        @endif
                                    </x-forms.select-box>
                                </div>
                            </div>

                            <div class="flex">
                                <div class="flex flex-1 flex-col gap-2">
                                    <x-forms.input-label
                                        for="company_address"
                                        :value="__('Alamat Lengkap')"
                                        class="font-semibold"
                                    />
                                    <x-forms.text-area
                                        wire:model="company_address"
                                        class="h-[107px]"
                                        placeholder=""
                                        id="company_address"
                                    />
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                <section>
                    <div class="mb-4">
                        <h2 class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Dokumen') }}
                        </h2>
                        <livewire:components.divider />
                    </div>

                    <label
                        for="file-uploader"
                        class="flex w-full flex-col justify-between"
                        x-data="{ uploading: false, progress: 0 }"
                        x-on:livewire-upload-start="uploading = true"
                        x-on:livewire-upload-finish="(uploading = false), $wire.uploadedImageTemporary()"
                        x-on:livewire-upload-cancel="uploading = false"
                        x-on:livewire-upload-error="(uploading = false), $wire.showImageValidation()"
                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                    >
                        <input
                            id="file-uploader"
                            name="file-uploader"
                            type="file"
                            hidden
                            class="hidden"
                            accept="image/jpg, image/jpeg, image/png, application/pdf, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                            wire:model="file"
                        />
                        <div
                            @class([
                                'mt-1 flex w-full flex-1 cursor-pointer gap-x-5 rounded-xl border bg-slate-50 p-5',
                            ])
                        >
                            <div
                                class="flex h-60 flex-1 items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white"
                            >
                                <div class="flex h-full flex-col items-center justify-center">
                                    <figure class="w-[70px]">
                                        <x-icon-three-cover-image />
                                    </figure>
                                    <p class="mt-5 font-medium text-gray-800">
                                        <span class="font-semibold text-blue-600">Browse File</span>
                                    </p>
                                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 2MB</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5" x-show="uploading">
                            <progress max="100" x-bind:value="progress" class="w-full"></progress>
                        </div>
                    </label>

                    @if (! empty($files))
                        <div class="mt-5">
                            <x-forms.input-label :value="__('Nama Dokumen')" class="font-semibold" />
                            <div class="flex flex-col gap-4">
                                @foreach ($files as $index => $file)
                                    <div class="flex gap-5">
                                        <div class="my-auto flex-1">
                                            <x-forms.text-input
                                                id="name"
                                                name="name"
                                                type="text"
                                                class="mt-1 block w-full"
                                                placeholder="Isi Nama Dokumen"
                                                wire:model="filesName.{{ $index }}"
                                                wire:input="changeFileName('{{ $index }}')"
                                            />
                                        </div>
                                        <div class="flex flex-1 flex-col">
                                            <div class="flex w-full gap-2">
                                                <div
                                                    class="my-auto rounded-lg border border-gray-200 bg-white px-3 py-3"
                                                >
                                                    <x-icon-paperclip class="h-5 w-5" />
                                                </div>
                                                <div class="w-full">
                                                    <p class="font-semibold">{{ $file->original_name }}</p>
                                                    <p class="text-xs text-secondary-gray">{{ $file->size }} KB</p>
                                                </div>
                                                <div
                                                    class="my-auto cursor-pointer"
                                                    wire:click="removeFile('{{ $index }}')"
                                                >
                                                    <x-icon-trash-2 class="h-5 w-5 text-solid-red" />
                                                </div>
                                            </div>

                                            <div class="flex gap-2">
                                                <progress max="100" value="100" class="mt-[5px] w-full"></progress>
                                                <p class="text-sm font-bold">100%</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <section class="flex flex-col gap-2">
                    @if (! empty($this->own_documents))
                        @foreach ($this->own_documents as $document)
                            <div class="h-fit w-full rounded-xl border bg-white hover:cursor-pointer">
                                <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                                    <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                        <x-icon-paperclip class="h-[28px] w-[28px]" />
                                    </div>
                                    <div
                                        class="grid h-full w-full grid-cols-[40%_30%_10%_15%_auto] items-center overflow-hidden p-5"
                                    >
                                        <div class="h-full">
                                            <p
                                                class="text-xs text-[#4e586d]"
                                                class="min-w-[150px] text-xs text-secondary-gray"
                                            >
                                                Nama Dokumen
                                            </p>
                                            <p class="mt-px text-sm font-semibold text-[#1F2937]">
                                                {{ $document->name }}
                                            </p>
                                        </div>

                                        <div class="h-full">
                                            <p class="text-xs text-secondary-gray">Nama File</p>
                                            <p
                                                class="mt-px overflow-hidden text-ellipsis whitespace-nowrap text-sm font-semibold text-[#1F2937]"
                                            >
                                                {{ $document->original_file_name }}
                                            </p>
                                        </div>

                                        <div class="">
                                            <p class="text-xs text-secondary-gray">Size</p>
                                            <p class="mt-px text-sm font-semibold text-[#1F2937]">
                                                {{ $document->size }} KB
                                            </p>
                                        </div>

                                        <div class="">
                                            <p class="min-w-[125px] text-xs text-secondary-gray">Dibuat</p>
                                            <p class="mt-px text-sm font-semibold text-[#1F2937]">
                                                {{ $document->created_at->format('d/m/Y') }}
                                            </p>
                                        </div>

                                        <div class="flex gap-4">
                                            <x-icon-download
                                                height="17"
                                                wire:click="downloadDocument('{{ json_encode($document) }}')"
                                                class="transition-300 h-5 w-5 shrink-0 cursor-pointer text-blue-ui"
                                            />

                                            <x-icon-trash-2
                                                height="17"
                                                wire:click="showModalDeleteOwnDocument('{{ $document->id }}')"
                                                class="transition-300 h-5 w-5 shrink-0 cursor-pointer text-solid-red"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </section>
            </div>

            <div class="flex gap-2">
                <div>
                    <x-buttons.primary-button
                        class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Perbaharui Data') }}
                    </x-buttons.primary-button>
                </div>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToProfile"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </form>
        {{--
            <div class="float-right">
            <livewire:components.need-help-button />
            </div>
        --}}
        <livewire:components.chat-drawer />
    </div>

    @if ($this->showModalDeleteExistingDocument)
        <livewire:components.delete-modal
            title="Dokumen"
            data="delete-own-document"
            message="Dokumen"
            showByProperty="{{ $this->showModalDeleteExistingDocument }}"
        />
    @endif
</div>

@script
    <script>
        Livewire.on('logout', () => {
            setTimeout(() => {
                $wire.logout();
            }, 3000);
        });
    </script>
@endscript
