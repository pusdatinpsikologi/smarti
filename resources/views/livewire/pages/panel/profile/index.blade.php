<?php

use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use App\Services\UserService;

use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    private $userService;

    public $tab;
    public $tabSelected;
    public $user;

    public $accountType;
    public $name;
    public $email;

    public $phoneNumber;
    public $gender;
    public $birthdate;
    public $birthplace;

    public $lastEducation;
    public $major;
    public $personalAddress;
    public $personalProvince;
    public $personalCity;

    public $companyName;
    public $positionInCompany;
    public $sector;
    public $companyProvince;
    public $companyCity;
    public $companyAddress;

    public $own_documents = [];
    public $shared_documents = [];

    public function boot()
    {
        $this->userService = new UserService();
    }

    public function mount()
    {
        $this->user = Auth::user();
        $this->own_documents = $this->userService->getOwnDocuments();
        $this->shared_documents = $this->userService->getSharedDocuments();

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
        ];

        if (
            auth()
                ->user()
                ->hasRole(['B2B Admin', 'B2B User', 'B2C', 'Practitioner'])
        ) {
            $this->tab[1] = (object) [
                'key' => 'shared-documents',
                'label' => 'Dokumen Yang Dibagikan Untuk Anda',
                'icon' => 'share-2',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1982D2',
                'total_data' => count($this->shared_documents),
            ];
        }

        $this->tabSelected = $this->tab[0]->key;
        $this->setUserData();
    }
    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    public function goToEditPage()
    {
        $this->redirectRoute('profile/edit', navigate: true);
    }

    public function downloadDocument($document)
    {
        $document_object = json_decode($document);
        return redirect()->route('secure.download.own-document', ['filename' => $document_object->original_file_name]);
    }

    public function downloadSharedDocument($document)
    {
        $document_object = json_decode($document);
        return redirect()->route('secure.download.shared-document', [
            'filename' => $document_object->original_file_name,
        ]);
    }

    public function setUserData()
    {
        $user = $this->user;
        $this->name = $user->name;
        $this->email = $user->email;

        $this->phoneNumber = $user->phone_number;
        $this->gender = $user->gender;
        $this->birthdate = $user->birthdate;
        $this->birthplace = $user->birthplace;

        $this->lastEducation = $user->education;
        $this->major = $user->major;
        $this->personalAddress = $user->address;
        $this->personalProvince = $user->province;
        $this->personalCity = $user->city;
        $this->accountType = $user->type;

        if ($this->accountType == 'company') {
            $company = $this->user->companies()->first();
            $this->companyName = $company?->name ?? null;
            $this->sector = $company?->sector ?? null;
            $this->positionInCompany = $this->user->occupation ?? null;
            $this->companyProvince = $company?->province ?? null;
            $this->companyCity = $company?->city ?? null;
            $this->companyAddress = $company?->address ?? null;
        }
    }
}; ?>

<div class="flex w-full flex-col overflow-y-auto bg-white p-8 *:mb-10">
    <h2 class="font-quicksand text-3xl font-bold">Profile</h2>

    <section class="flex w-full flex-col gap-10">
        <div
            class="relative mx-auto mb-5 flex h-[134px] w-[134px] items-center justify-center rounded-full bg-slate-100"
        >
            @if (true)
                <div class="h-full w-full overflow-hidden rounded-full">
                    <div
                        class="h-full w-full bg-cover"
                        style="background-image: url('/private/avatar/profile-avatar.png')"
                    ></div>
                </div>
            @else
                <x-icon-user class="h-20 w-20" />
            @endif

            <label
                for="profile"
                wire:click="goToEditPage"
                class="absolute bottom-0 right-0 inline-flex cursor-pointer rounded-md bg-slate-100 p-[11px] shadow-md"
            >
                <x-icon-camera />
            </label>
        </div>
        <x-cards.project-group-card
            :title="'Akun Anda'"
            :border="true"
            :classNames="['card' => 'bg-white flex flex-col justify-between border-soft-grey']"
        >
            <h3 class="text-sm font-semibold text-secondary-gray">Nama Lengkap</h3>
            <p class="text-sm font-semibold">{{ $this->name }}</p>
            <div class="mt-[30px] grid grid-cols-2">
                <div>
                    <h3 class="text-sm font-semibold text-secondary-gray">Email</h3>
                    <p class="text-sm font-semibold">{{ $this->email }}</p>
                </div>
                <div class="flex justify-between">
                    <span class="border-l pl-[30px]">
                        <h3 class="text-sm font-semibold text-secondary-gray">Password</h3>
                        <input
                            type="password"
                            class="border-none p-0 text-sm font-semibold"
                            disabled
                            value="password"
                        />
                    </span>
                    <x-buttons.primary-button
                        type="button"
                        wire:click="goToEditPage"
                        class="transition-300 my-auto whitespace-nowrap rounded-md bg-blue-ui px-2 py-2 text-xs font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    >
                        Ubah Password
                    </x-buttons.primary-button>
                </div>
            </div>
        </x-cards.project-group-card>
    </section>

    <x-cards.project-group-card
        :title="'Data Anda'"
        :border="true"
        :classNames="['card' => 'bg-white grid grid-cols-2 justify-between border-soft-grey gap-y-[30px]']"
    >
        <span>
            <h3 class="text-sm font-semibold text-secondary-gray">Nomor Ponsel</h3>
            <p class="text-sm font-semibold">
                {{ $this->phoneNumber === '' || $this->phoneNumber === null ? '-' : $this->phoneNumber }}
            </p>
        </span>
        <span class="border-l pl-[30px]">
            <h3 class="text-sm font-semibold text-secondary-gray">Jenis Kelamin</h3>
            <p class="text-sm font-semibold">
                {{ $this->gender === '' || $this->gender === null ? '-' : $this->gender }}
            </p>
        </span>

        <span>
            <h3 class="text-sm font-semibold text-secondary-gray">Tempat Lahir</h3>
            <p class="text-sm font-semibold">
                {{ $this->personalCity === '' || $this->personalCity === null ? '-' : $this->personalCity }}
            </p>
        </span>
        <span class="border-l pl-[30px]">
            <h3 class="text-sm font-semibold text-secondary-gray">Tanggal Lahir</h3>
            <p class="text-sm font-semibold">
                {{ $this->birthdate === '' || $this->birthdate === null || $this->birthdate === null ? '-' : $this->birthdate->format('d/m/Y') }}
            </p>
        </span>
        <span>
            <h3 class="text-sm font-semibold text-secondary-gray">Pendidikan Terakhir</h3>
            <p class="text-sm font-semibold">
                {{ $this->lastEducation === '' || $this->lastEducation === null ? '-' : $this->lastEducation }}
            </p>
        </span>
        <span class="border-l pl-[30px]">
            <h3 class="text-sm font-semibold text-secondary-gray">Jurusan</h3>
            <p class="text-sm font-semibold">
                {{ $this->major === '' || $this->major === null ? '-' : $this->major }}
            </p>
        </span>
        <span class="col-span-2">
            <h3 class="text-sm font-semibold text-secondary-gray">Alamat Lengkap</h3>
            <p class="text-sm font-semibold">
                {{ $this->personalAddress === '' || $this->personalAddress === null ? '-' : $this->personalAddress }}
            </p>
        </span>
        <span>
            <h3 class="text-sm font-semibold text-secondary-gray">Provinsi</h3>
            <p class="text-sm font-semibold">
                {{ $this->personalProvince === '' || $this->personalProvince === null ? '-' : $this->personalProvince }}
            </p>
        </span>
        <span class="border-l pl-[30px]">
            <h3 class="text-sm font-semibold text-secondary-gray">Kota</h3>
            <p class="text-sm font-semibold">
                {{ $this->personalCity === '' || $this->personalCity === null ? '-' : $this->personalCity }}
            </p>
        </span>
    </x-cards.project-group-card>

    @if ($this->accountType == 'company')
        <x-cards.project-group-card
            :title="'Perusahaan'"
            :border="true"
            :classNames="['card' => 'bg-white grid grid-cols-2 justify-between border-soft-grey gap-y-[30px]']"
        >
            <span class="col-span-2">
                <h3 class="text-sm font-semibold text-secondary-gray">Nama Perusahaan</h3>
                <p class="text-sm font-semibold">{{ $this->companyName ?? '-' }}</p>
            </span>

            <span>
                <h3 class="text-sm font-semibold text-secondary-gray">Jabatan di Perusahaan</h3>
                <p class="text-sm font-semibold">{{ $this->positionInCompany ?? '-' }}</p>
            </span>
            <span class="border-l pl-[30px]">
                <h3 class="text-sm font-semibold text-secondary-gray">Industri</h3>
                <p class="text-sm font-semibold">{{ $this->sector ?? '-' }}</p>
            </span>

            <span>
                <h3 class="text-sm font-semibold text-secondary-gray">Provinsi</h3>
                <p class="text-sm font-semibold">
                    {{ $this->companyProvince === '' || $this->companyProvince === null ? '-' : $this->companyProvince }}
                </p>
            </span>
            <span class="border-l pl-[30px]">
                <h3 class="text-sm font-semibold text-secondary-gray">Kota</h3>
                <p class="text-sm font-semibold">
                    {{ $this->companyCity === '' || $this->companyCity === null ? '-' : $this->companyCity }}
                </p>
            </span>
            <span class="col-span-2">
                <h3 class="text-sm font-semibold text-secondary-gray">Alamat Lengkap</h3>
                <p class="text-sm font-semibold">
                    {{ $this->companyAddress === '' || $this->companyAddress === null ? '-' : $this->companyAddress }}
                </p>
            </span>
        </x-cards.project-group-card>
    @endif

    <x-cards.project-group-card
        :title="'Dokumen'"
        :border="true"
        :classNames="['card' => 'bg-white flex-col justify-between border-soft-grey px-10  gap-y-[30px]']"
    >
        <div class="flex w-full justify-center">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </div>

        @if ($this->tabSelected === 'own-documents')
            @if (count($this->own_documents) === 0)
                <div class="flex items-center justify-center rounded-md border-2 border-dotted border-blue-ui p-4">
                    <span class="text-gray-500">Belum ada Dokumen</span>
                </div>
            @endif

            @if (count($this->own_documents) > 0)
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
                                    <p class="text-xs text-[#4e586d]" class="min-w-[150px] text-xs text-secondary-gray">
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
                                    <p class="mt-px text-sm font-semibold text-[#1F2937]">{{ $document->size }} KB</p>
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
                                        class="transition-300 h-5 w-5 shrink-0 cursor-not-allowed text-solid-red"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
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
                    <div class="h-fit w-full rounded-xl border bg-white hover:cursor-pointer">
                        <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                            <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                <x-icon-paperclip class="h-[28px] w-[28px]" />
                            </div>
                            <div
                                class="grid h-full w-full grid-cols-[40%_30%_10%_15%_auto] items-center overflow-hidden p-5"
                            >
                                <div class="h-full">
                                    <p class="text-xs text-[#4e586d]" class="min-w-[150px] text-xs text-secondary-gray">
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
                                    <p class="mt-px text-sm font-semibold text-[#1F2937]">{{ $document->size }} KB</p>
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

                                    <x-icon-trash-2
                                        height="17"
                                        class="transition-300 h-5 w-5 shrink-0 cursor-not-allowed text-solid-red"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endif
    </x-cards.project-group-card>

    <div class="fixed -bottom-4 left-60">
        <x-buttons.primary-button
            type="button"
            class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
            wire:click="goToEditPage"
        >
            {{ __('Edit Data Profile') }}
        </x-buttons.primary-button>
    </div>

    <livewire:components.chat-drawer />
</div>
