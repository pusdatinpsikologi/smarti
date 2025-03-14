<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use App\DTO\Users\CreateUserRole;
use App\Livewire\Forms\Access\StaffFilling;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\Services\UserService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use App\Imports\UsersImport;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userPermissionsService;
    private $companyService;
    private $userService;

    #[Locked]
    public string $company_id;

    #[Locked]
    public string $staff_id;

    public $list_of_available_roles;

    public StaffFilling $form;
    public $staff = null;

    public array $breadcrumbs = [];
    public string $companyName;
    public $maximumDate = null;

    public $own_documents = [];
    public $shared_documents = [];

    public $tab;
    public $tabSelected;

    #[Validate('image|max:2048')]
    public $file;

    public array $files = [];
    public $filesName = [];
    public $showModalDeleteExistingDocument = false;
    public $existing_document_id = null;

    public $list_of_province = [];
    public $list_of_city = [];

    public function boot(
        UserPermissionsService $userPermissionsService,
        CompanyService $companyService,
        UserService $userService,
    ) {
        $this->userPermissionsService = $userPermissionsService;
        $this->companyService = $companyService;
        $this->userService = $userService;
    }

    public function mount($id, $staff_id)
    {
        $this->company_id = $id;
        $this->staff_id = $staff_id;

        $this->list_of_available_roles = $this->userPermissionsService->getB2BRoles();
        $this->companyName = $this->companyService->getCompanyNameById($this->company_id);
        $this->companyService->getStaffByCompanyId($this->company_id, $this->staff_id);
        $this->staff = $this->companyService->getStaffByCompanyId($this->company_id, $this->staff_id);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Akses',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => "$this->companyName",
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();

        $this->form->name = $this->staff->name;
        $this->form->email = $this->staff->email;
        $this->form->occupation = $this->staff->occupation;
        $this->form->gender = $this->staff->gender;
        $this->form->role = $this->staff->role;
        $this->form->birthdate = $this->staff->birthdate === null ? '' : $this->staff->birthdate->format('Y-m-d');
        $this->form->birthplace = $this->staff->birthplace;
        $this->form->education = $this->staff->education;
        $this->form->major = $this->staff->major;
        $this->form->address = $this->staff->address;
        $this->form->province = $this->staff->province ?? '';
        $this->form->city = $this->staff->city;

        $this->list_of_province = $this->userService->getProvince();
        $this->list_of_city = $this->userService->getCityByProvince($this->form->province);

        $this->own_documents = $this->userService->getOwnDocumentsAdmin($this->staff->id);
        $this->shared_documents = $this->userService->getSharedDocumentFromUser($this->staff->id);

        $this->tab = [
            (object) [
                'key' => 'own-documents',
                'label' => 'Dokumen Anda',
                'icon' => 'file',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1982D2',
                'total_data' => count($this->own_documents),
            ],
            (object) [
                'key' => 'shared-documents',
                'label' => 'Berbagi Dokumen',
                'icon' => 'share-2',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1982D2',
                'total_data' => count($this->shared_documents),
            ],
        ];

        $this->tabSelected = $this->tab[0]->key;
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    public function changeEducation()
    {
        if ($this->form->education === 'SD' || $this->form->education === 'SMP' || $this->form->education === 'SMA') {
            $this->form->major = '';
        } else {
            $this->form->major = $this->staff->major ?? '';
        }
    }

    public function changeCity()
    {
        $this->list_of_city = $this->userService->getCityByProvince($this->form->province);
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
                $this->userService->deleteOwnDocumentAndShareWithOthers($this->existing_document_id, $this->staff->id);
                $this->dispatch(
                    'show-toast-success',
                    title: __('Dokumen'),
                    description: __('Dokumen berhasil dihapus'),
                );
                $this->own_documents = $this->userService->getOwnDocumentsAdmin($this->staff->id);
                $this->tab[0]->total_data = count($this->own_documents);
                $this->showModalDeleteExistingDocument = false;
            }
        }
        $this->showModalDeleteExistingDocument = false;
    }

    public function showImageValidation()
    {
        $this->dispatch(
            'show-toast-error',
            title: __('File'),
            description: __('Ukuran File terlalu besar, maksimum 2MB'),
        );
    }

    protected function messages()
    {
        return [
            'form.name.required' => 'Silahkan isi',
            'form.email.required' => 'Silahkan isi',
            'form.email.email' => 'Silahkan isi alamat email yang valid',
            'form.email.unique' => 'Email sudah digunakan, silahkan gunakan email yang berbeda',
            'form.occupation.required' => 'Silahkan isi',
            'form.role.required' => 'Silahkan isi',
            'form.gender.required' => 'Silahkan isi',
        ];
    }

    public function updateSingleStaff()
    {
        $this->validate([
            'form.name' => 'required|string|max:255',
            'form.email' => 'required|string|email|unique:users,email,' . $this->staff->int_id,
            'form.occupation' => 'required|string|max:255',
            'form.role' => 'required|string',
            'form.gender' => 'required|string',
        ]);

        $payload = new CreateUserRole(
            $this->form->name,
            $this->form->email,
            $this->form->occupation,
            $this->form->role,
            strtolower($this->form->gender),
            $this->form->birthdate === '' ? null : new DateTime($this->form->birthdate),
            $this->form->birthplace === '' ? null : $this->form->birthplace,
            $this->form->education === '' ? null : $this->form->education,
            $this->form->major === '' ? null : $this->form->major,
            $this->form->address === '' ? null : $this->form->address,
            $this->form->province === '' ? null : $this->form->province,
            $this->form->city === '' ? null : $this->form->city,
        );

        if (! empty($this->files)) {
            foreach ($this->files as $file) {
                $file->original_file->storeAs('private/own-documents', $file->original_name);
                $file->original_file->storeAs('private/shared-documents', $file->original_name);
            }

            $document_response = $this->userService->storeOwnDocumentAndShareWithOthers($this->files, $this->staff_id);

            if ($document_response === 'file already exists') {
                return $this->dispatch(
                    'show-toast-error',
                    title: __('Duplikasi Dokumen'),
                    description: __('Dokumen sudah pernah disimpan, silahkan untuk mengunggah dokumen yang berbeda'),
                );
            }
        }

        $this->companyService->updateStaffByCompanyId($this->company_id, $this->staff_id, $payload);
        $this->dispatch('show-toast-success', title: __('Staff'), description: __('Data Staff berhasil diubah'));
        $this->dispatch('existing staff updated');
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('access/company/{id}/staff-list', $this->company_id, navigate: true);
    }
}; ?>

<main class="flex flex-col items-center overflow-y-auto">
    <hgroup class="flex w-full flex-col items-start px-12 py-8">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ __('Ubah Data Pengguna') }}</h2>
    </hgroup>

    <x-toast-success />
    <x-toast-error />

    <article class="flex w-full flex-col px-12">
        <form class="mb-8 space-y-4">
            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="name" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="name" :value="__('Nama')" />
                    <x-forms.text-input
                        id="name"
                        class="mt-1 block w-full"
                        name="name"
                        autofocus
                        autocomplete="off"
                        wire:model.live="form.name"
                    />
                    <x-forms.input-error :messages="$errors->get('form.name')" class="mt-2" />
                </label>

                <label for="email" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="email" :value="__('Email')" />
                    <x-forms.text-input
                        id="email"
                        class="mt-1 block w-full"
                        name="email"
                        autofocus
                        autocomplete="off"
                        wire:model.live="form.email"
                    />
                    <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        @error('form.email')
                            {{ $message }}
                        @enderror
                    </p>
                </label>
            </fieldset>

            <fieldset class="flex w-full justify-between gap-x-5" x-data="{ disabled: true }">
                <label for="occupation" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="occupation" :value="__('Jabatan')" />
                    <x-forms.text-input
                        id="occupation"
                        class="mt-1 block w-full"
                        name="occupation"
                        autofocus
                        autocomplete="off"
                        wire:model.live="form.occupation"
                    />
                    <x-forms.input-error :messages="$errors->get('form.occupation')" class="mt-2" />
                </label>

                <label for="role" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="role" :value="__('Peran')" />
                    <select
                        wire:model.live="form.role"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                    >
                        <option value="" default class="text-gray-500">Pilih</option>
                        @foreach ($list_of_available_roles as $key => $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <x-forms.input-error :messages="$errors->get('form.role')" class="mt-2" />
                </label>

                <div class="flex flex-1 flex-col gap-2">
                    <x-forms.input-label for="education" :value="__('Pendidikan Terakhir')" class="font-semibold" />

                    <select
                        wire:model.live="form.education"
                        wire:change="changeEducation"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                    >
                        <option value="" default class="text-gray-500">Pilih</option>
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
                        wire:model="form.major"
                        id="major"
                        name="major"
                        class="mt-1 block w-full"
                        disabled="{{$this->form->education === ''  || $this->form->education === 'SD' || $this->form->education === 'SMP'}}"
                    />
                </div>
            </fieldset>

            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="gender" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                    <select
                        wire:model.live="form.gender"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                    >
                        <option value="" default class="text-gray-500">Pilih</option>
                        <option value="Pria">Pria</option>
                        <option value="Wanita">Wanita</option>
                    </select>
                    <x-forms.input-error :messages="$errors->get('form.gender')" class="mt-2" />
                </label>

                <label for="birthdate" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />
                    <x-forms.text-input
                        id="birthdate"
                        class="mt-1 block w-full"
                        name="birthdate"
                        type="date"
                        autofocus
                        max="{{$maximumDate}}"
                        wire:model="form.birthdate"
                    />
                </label>

                <label for="birthplace" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="birthplace" :value="__('Tempat Lahir')" />
                    <x-forms.text-input
                        id="birthplace"
                        class="mt-1 block w-full"
                        name="birthplace"
                        autofocus
                        autocomplete="off"
                        wire:model="form.birthplace"
                    />
                </label>
            </fieldset>

            <fieldset>
                <div class="flex gap-5">
                    <div class="flex flex-1 flex-col gap-2">
                        <x-forms.input-label for="form.province" :value="__('Provinsi')" class="font-semibold" />

                        <x-forms.select-box wire:model="form.province" wire:change="changeCity">
                            <option value="" disabled>Pilih</option>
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
                        <x-forms.input-label for="form.city" :value="__('Kota')" class="font-semibold" />
                        <x-forms.select-box wire:model="form.city">
                            <option value="" disabled>Pilih</option>
                            @if (! empty($this->list_of_city))
                                @foreach ($this->list_of_city as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            @endif
                        </x-forms.select-box>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <div class="flex flex-1 flex-col gap-2">
                    <x-forms.input-label for="address" :value="__('Alamat Lengkap')" class="font-semibold" />
                    <x-forms.text-area wire:model="form.address" class="h-[107px]" placeholder="" />
                </div>
            </fieldset>
        </form>
        @if (auth()->user()->hasRole(['Super Admin', 'Admin', 'Staff']))
            <div>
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
                        <progress max="100" x-bind:value="progress" class="w-full" for="file-uploader"></progress>
                    </div>
                </label>

                @if (! empty($files))
                    <div class="mt-5">
                        <x-forms.input-label for="province" :value="__('Nama Dokumen')" class="font-semibold" />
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
                                            <div class="my-auto rounded-lg border border-gray-200 bg-white px-3 py-3">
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
            </div>

            <div class="my-6 flex w-full justify-center">
                <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
            </div>

            @if ($this->tabSelected === 'own-documents')
                @if (count($this->own_documents) === 0)
                    <div class="flex items-center justify-center rounded-md border-2 border-dotted border-blue-ui p-4">
                        <span class="text-gray-500">Belum ada Dokumen</span>
                    </div>
                @endif

                @if (count($this->own_documents) > 0)
                    <div class="flex flex-col gap-2">
                        @foreach ($this->own_documents as $document)
                            <div class="mb-3 h-fit w-full rounded-xl border bg-white hover:cursor-pointer">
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
                    </div>
                @endif
            @endif

            @if ($this->tabSelected === 'shared-documents')
                @if (count($this->shared_documents) === 0)
                    <div class="flex items-center justify-center rounded-md border-2 border-dotted border-blue-ui p-4">
                        <span class="text-gray-500">Belum ada Dokumen</span>
                    </div>
                @endif

                @if (count($this->shared_documents) > 0)
                    @foreach ($this->shared_documents as $document)
                        <div class="mb-3 h-fit w-full rounded-xl border bg-white hover:cursor-pointer">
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
                                        <p class="mt-px text-sm font-semibold text-[#1F2937]">{{ $document->name }}</p>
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
                                            wire:click="downloadSharedDocument('{{ json_encode($document) }}')"
                                            class="transition-300 h-5 w-5 shrink-0 cursor-pointer text-blue-ui"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            @endif
        @endif

        <div class="mb-5 mt-12">
            <button
                type="button"
                wire:click="updateSingleStaff"
                class="transition-300 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui disabled:bg-gray-100 disabled:text-gray-300"
            >
                Simpan Staff Baru
            </button>

            <x-buttons.primary-button
                type="button"
                class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                wire:click="backToPreviousPage"
            >
                {{ __('Batal') }}
            </x-buttons.primary-button>
        </div>
    </article>

    @if ($this->showModalDeleteExistingDocument)
        <livewire:components.delete-modal title="Dokumen" data="delete-own-document" message="Dokumen" />
    @endif

    <livewire:components.chat-drawer />
</main>

@script
    <script>
        Livewire.on('existing staff updated', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
