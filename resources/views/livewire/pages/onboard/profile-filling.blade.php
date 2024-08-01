<?php

use App\Services\UserService;
use App\Livewire\Forms\ProfileFilling;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.profile')] class extends Component {
    public $step;
    private $userService;
    public ProfileFilling $form;

    public function mount()
    {
        $this->step = 1;
        $this->form->birthplace = '';
        $this->form->birthdate = date('Y-m-d');
        $this->form->gender = 'pria';
        $this->form->education = 'SD';
        $this->form->major = '';
        $this->form->address = '';
        $this->form->province = '';
        $this->form->city = 'jakarta';
        $this->form->phone_number = '';
        $this->form->nik = '';
    }

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function increaseStep()
    {
        if ($this->step === 2) {
            return;
        }
        $this->step++;
    }

    public function decreaseStep()
    {
        $this->step--;
    }

    public function save()
    {
        $appId = auth()->user()->app_id;

        $this->userService->update($appId, [
            'birthplace' => $this->form->birthplace,
            'birthdate' => $this->form->birthdate,
            'gender' => $this->form->gender,
            'education' => $this->form->education,
            'major' => $this->form->major,
            'address' => $this->form->address,
            'province' => $this->form->province,
            'city' => $this->form->city,
            'phone_number' => $this->form->phone_number,
            'nik' => $this->form->nik,
        ]);

        $this->updateOnboardingStatus();
    }

    public function updateOnboardingStatus()
    {
        $user = auth()->user();
        $user->is_onboard = true;
        $user->save();
        $this->redirect('/profile', navigate: true);
    }
}; ?>

<div class="mx-auto my-28 flex w-[478px] flex-col gap-8">
    @if ($step === 2)
        <x-forms.button-with-icon
            wire:click="decreaseStep"
            class="h-[34px] w-[38px] border-preline-gray bg-white px-3 py-[10px] text-preline-dark hover:bg-gray-100"
        >
            <x-icon-chevron-left />
        </x-forms.button-with-icon>
    @endif

    <form class="flex flex-col gap-4">
        @if ($step === 1)
            <div class="flex flex-col gap-1">
                <x-forms.input-label
                    for="birthplace"
                    :value="__('Tempat Lahir')"
                />
                <x-forms.text-input
                    placeholder="Jakarta"
                    id="birthplace"
                    class="mt-1 block w-full"
                    name="birthplace"
                    required
                    autofocus
                    wire:model="form.birthplace"
                />
            </div>

            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label
                        for="birthdate"
                        :value="__('Tanggal Lahir')"
                    />
                    <x-forms.text-input
                        type="date"
                        name="birthdate"
                        wire:model="form.birthdate"
                    />
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label
                        for="gender"
                        :value="__('Jenis Kelamin')"
                    />
                    <x-forms.select-box wire:model="form.gender">
                        <option value="pria">Pria</option>
                        <option value="wanita">Wanita</option>
                    </x-forms.select-box>
                </div>
            </div>
            <div
                class="flex gap-5"
                x-data="{
                    disabled: true,
                    selectedValue: '',
                    educationOptions: [
                        'SD',
                        'SMP',
                        'SMA',
                        'D1',
                        'D2',
                        'D3',
                        'D4',
                        'S1',
                        'S2',
                        'S3',
                    ],
                }"
            >
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label
                        for="education"
                        :value="__('Pendidikan Terakhir')"
                    />
                    <x-forms.select-box
                        wire:model="form.education"
                        x-model="selectedValue"
                        @change="disabled = selectedValue === 'SD' || selectedValue === 'SMP'"
                    >
                        <template x-for="option in educationOptions">
                            <option x-text="option"></option>
                        </template>
                    </x-forms.select-box>
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="major" :value="__('Jurusan')" />
                    <x-forms.text-input
                        name="major"
                        x-bind:disabled="disabled"
                        placeholder="Teknik Industri"
                        wire:model="form.major"
                    />
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="address" :value="__('Address')" />
                <x-forms.text-area
                    placeholder="Jl. Lingkar, Pondok Cina, Kecamatan Beji, Kota Depok, Jawa Barat 16424"
                    class="h-[107px]"
                    wire:model="form.address"
                />
            </div>
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label
                        for="province"
                        :value="__('Provinsi')"
                    />
                    <x-forms.select-box wire:model="form.province">
                        <option value="jabar">Jawa Barat</option>
                        <option value="jatim">Jawa Timur</option>
                    </x-forms.select-box>
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="city" :value="__('Kota')" />
                    <x-forms.select-box wire:model="form.city">
                        <option value="depok">Depok</option>
                        <option value="jakarta">Jakarta</option>
                    </x-forms.select-box>
                </div>
            </div>
        @endif

        @if ($step === 2)
            <div class="flex flex-col gap-1">
                <x-forms.input-label
                    for="phone_number"
                    :value="__('Nomor Ponsel')"
                />
                <x-forms.text-input
                    placeholder="08xxxxxxxxxx"
                    id="phone_number"
                    class="mt-1 block w-full"
                    name="phone_number"
                    required
                    autofocus
                    wire:model="form.phone_number"
                />
            </div>
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="nik" :value="__('Nik')" />
                <x-forms.text-input
                    placeholder="12345678"
                    id="nik"
                    class="mt-1 block w-full"
                    name="nik"
                    required
                    autofocus
                    wire:model="form.nik"
                />
            </div>
        @endif

        @if ($step === 1)
            <x-primary-button
                class="w-[127px] px-4 py-[14px] text-[15px] text-sm text-white"
                type="button"
                wire:click="increaseStep"
            >
                Lanjut
            </x-primary-button>
        @endif

        @if ($step === 2)
            <x-primary-button
                class="w-[127px] px-4 py-[14px] text-[15px] text-sm text-white"
                type="button"
                wire:click="save"
            >
                Selesai
            </x-primary-button>
        @endif
    </form>

    <div class="fixed bottom-8 right-10">
        <div>
            <span>
                <a
                    wire:click="updateOnboardingStatus"
                    class="cursor-pointer text-[18px] font-bold text-blue-ui"
                >
                    Lewati
                </a>
            </span>
        </div>
    </div>
</div>
