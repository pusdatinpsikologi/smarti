<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use App\Livewire\Forms\NewCompany;
use App\Services\CompanyService;
use Livewire\WithFileUploads;
use App\DTO\Companies\CreateCompany;
use Illuminate\Support\Facades\Storage;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;
    public $list_of_companies;
    private $companyService;
    public $isConfirmationModalOpen = false;
    public $confirmation_message = '';
    public $isPractitioner = false;

    protected $listeners = ['uploadedImageTemporary' => 'handleUploadedImage'];

    public $image;

    public array $breadcrumbs = [];

    public NewCompany $form;

    public function boot()
    {
        $this->companyService = new CompanyService();
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Akses',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Perusahaan',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    #[On('the thumbnail is not empty')]
    public function uploadedImageTemporary($thumbnail)
    {
        $this->image = $thumbnail;
    }

    public function showModalConfirmation()
    {
        $this->validate();

        $this->confirmation_message = 'Apakah Anda ingin menambahkan perusahaan ini sebagai praktisi?';
        $this->isConfirmationModalOpen = true;
    }

    #[On('confirm')]
    public function confirm(bool|string $confirm)
    {
        if ($confirm === 'close') {
            $this->isConfirmationModalOpen = false;
            return;
        }

        $this->isPractitioner = false;
        if ($confirm === true) {
            $this->isPractitioner = true;
        }

        $this->addNewCompany();
        $this->isConfirmationModalOpen = false;
    }

    public function addNewCompany()
    {
        if ($this->image !== null) {
            $this->dispatch('please upload company thumbnail');
        }

        $companyDTO = new CreateCompany(
            $this->form->name,
            $this->form->sector,
            $this->form->occupation,
            $this->form->pic_name,
            $this->form->email,
            '',
            $this->image !== null ? '/private/companies/' . $this->image : null,
            $this->isPractitioner,
        );

        $this->companyService->addNewCompany($companyDTO);

        $this->dispatch(
            'show-toast-success',
            title: __('Perusahaan Baru'),
            description: __('Perusahaan berhasil ditambahkan'),
        );
        $this->dispatch('new company added');
        $this->reset();
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('access', ['t' => 'perusahaan'], navigate: true);
    }
};
?>

<section class="flex h-screen flex-col gap-[30px] p-8" x-data="{ navigation: 'second-nav' }">
    <x-toast-success />

    <div>
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Perusahaan</h2>
    </div>

    <div class="flex w-full flex-col">
        <form class="space-y-4">
            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="name" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="name" :value="__('Nama Perusahaan')" class="font-semibold" />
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

                <label for="form.sector" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form.sector" :value="__('Industri')" class="font-semibold" />
                    <label for="form.sector" class="mt-1 block w-full rounded-lg bg-white shadow-text-input">
                        <select
                            id="form.sector"
                            name="form.sector"
                            autofocus
                            wire:model.live="form.sector"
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
                        id="form.pic_name"
                        class="mt-1 block w-full"
                        name="form.pic_name"
                        autofocus
                        autocomplete="off"
                        wire:model.live="form.pic_name"
                    />
                    <x-forms.input-error :messages="$errors->get('form.pic_name')" class="mt-2" />
                </label>

                <label for="email" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="email" :value="__('Email')" />
                    <x-forms.text-input
                        id="email"
                        class="mt-1 block w-full"
                        name="email"
                        autofocus
                        type="email"
                        wire:model.live="form.email"
                    />
                    <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        @error('form.email')
                            {{ $message }}
                        @enderror
                    </p>
                </label>

                <label for="form.occupation" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form-occupation" :value="__('Jabatan')" class="font-semibold" />
                    <x-forms.text-input
                        id="form-occupation"
                        class="mt-1 block w-full"
                        name="form.occupation"
                        autofocus
                        autocomplete="off"
                        wire:model.live="form.occupation"
                    />
                    <x-forms.input-error :messages="$errors->get('form.occupation')" class="mt-2" />
                </label>
            </fieldset>

            <label for="image-uploader" class="flex flex-1 flex-col gap-1 text-sm">
                {{ __('Logo Perusahaan') }}
                <livewire:components.image-uploader :image="$image" :withPreview="true" />
            </label>

            <fieldset class="!mt-8">
                <button
                    type="button"
                    wire:click="showModalConfirmation"
                    class="transition-300 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui disabled:bg-gray-100 disabled:text-gray-300"
                >
                    {{ __('Simpan Perusahaan Baru') }}
                </button>

                <x-buttons.primary-button
                    type="button"
                    wire:click="backToPreviousPage"
                    class="transition-300 h-fit border-none px-4 py-3.5 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </fieldset>
        </form>
    </div>

    @if ($this->isConfirmationModalOpen)
        <livewire:components.confirmation-modal
            :message="$confirmation_message"
            :positive_confirm_text="'Ya, tambahkan'"
            :negative_confirm_text="'Tidak'"
        />
    @endif
</section>

@script
    <script>
        Livewire.on('new company added', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
