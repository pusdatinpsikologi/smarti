<?php

use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use App\Livewire\Forms\NewCompany;
use App\Services\CompanyService;
use Livewire\WithFileUploads;
use App\DTO\Companies\CreateCompany;
use Illuminate\Support\Facades\Storage;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;
    public $list_of_companies;
    private $companyService;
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

    public function getPresignedURL()
    {
        $presigned_url = Storage::disk('minio')->temporaryUrl('company/' . $this->image, now()->addDays(7));
        return $presigned_url;
    }

    public function addNewCompany()
    {
        $this->validate();

        if ($this->image !== null) {
            $this->dispatch('please upload image to minio');
            $this->form->thumbnail = $this->getPresignedURL();
        }

        $companyDTO = new CreateCompany(
            $this->form->name,
            $this->form->sector,
            $this->form->occupation,
            $this->form->pic_name,
            $this->form->email,
            '',
            $this->form->thumbnail,
        );

        $this->companyService->addNewCompany($companyDTO);

        $this->reset();
        $this->redirectRoute('access', navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/access', navigate: true);
    }
}; ?>

<section class="flex h-screen flex-col gap-[30px] p-8" x-data="{ navigation: 'second-nav' }">
    <div>
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Perusahaan</h2>
    </div>

    <div class="flex w-full flex-col">
        <form wire:submit="addNewCompany" class="space-y-4">
            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="name" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="name" :value="__('Nama Perusahaan')" class="font-semibold" />
                    <x-forms.text-input
                        placeholder="PT. Unilever Indonesia"
                        id="name"
                        class="mt-1 block w-full"
                        name="name"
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
                        autofocus
                        type="email"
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

            <label for="image-uploader" class="flex flex-1 flex-col gap-1 text-sm">
                {{ __('Logo Perusahaan') }}
                <livewire:components.image-uploader :image="$image" :withPreview="true" />
            </label>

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
    </div>
</section>
