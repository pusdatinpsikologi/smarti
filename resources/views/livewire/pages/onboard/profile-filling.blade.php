<?php

use App\DTO\Users\UpdateUser;
use App\Services\UserService;
use App\Livewire\Forms\ProfileFilling;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.profile')] class extends Component {
    public $step;
    private $userService;
    public $maximumDate = null;
    public ProfileFilling $form;

    public function mount()
    {
        $existing_birthdate = auth()->user()->birthdate;
        $birthdate_object = new DateTime($existing_birthdate);

        $existing_gender = auth()->user()->gender;

        $this->step = 1;
        $this->form->birthplace = '';
        $this->form->birthdate = $existing_birthdate === null ? date('Y-m-d') : $birthdate_object->format('Y-m-d');
        $this->form->gender = $existing_gender === '-' ? 'pria' : $existing_gender;
        $this->form->education = 'SD';
        $this->form->major = '';
        $this->form->address = '';
        $this->form->province = '';
        $this->form->city = '';
        $this->form->phone_number = '';

        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();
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

        $userDTO = new UpdateUser(
            $this->form->birthplace,
            new DateTime($this->form->birthdate),
            $this->form->gender,
            $this->form->education,
            $this->form->major,
            $this->form->address,
            $this->form->province,
            $this->form->city,
            $this->form->phone_number,
        );

        $this->userService->update($appId, $userDTO);

        $this->updateOnboardingStatus();
    }

    public function updateOnboardingStatus()
    {
        $user = auth()->user();
        $user->is_onboard = true;
        $user->save();
        $this->redirect('/profile', navigate: true);
    }
};
?>

<div class="mx-auto my-28 flex w-[478px] flex-col gap-8">
    @if ($step === 2)
        <x-forms.button-with-icon
            wire:click="decreaseStep"
            class="h-[34px] w-[38px] border-gray-200 bg-white px-3 py-[10px] text-gray-800 hover:bg-gray-100"
        >
            <x-icon-chevron-left />
        </x-forms.button-with-icon>
    @endif

    <form class="flex flex-col gap-4">
        @if ($step === 1)
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="birthplace" :value="__('Tempat Lahir')" />
                <x-forms.text-input
                    id="birthplace"
                    class="mt-1 block w-full"
                    name="birthplace"
                    required
                    autofocus
                    autocomplete="off"
                    wire:model="form.birthplace"
                />
            </div>

            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />

                    <x-forms.text-input
                        type="date"
                        name="birthdate"
                        wire:model="form.birthdate"
                        max="{{ $maximumDate }}"
                    />
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                    <select
                        wire:model="form.gender"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                    >
                        <option value="Pria">Pria</option>
                        <option value="Wanita">Wanita</option>
                    </select>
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
                    <x-forms.input-label for="education" :value="__('Pendidikan Terakhir')" />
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
                    <x-forms.text-input name="major" x-bind:disabled="disabled" wire:model="form.major" />
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="address" :value="__('Address')" />
                <x-forms.text-area class="h-[107px]" wire:model="form.address" placeholder="" />
            </div>
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="province" :value="__('Provinsi')" />
                    <x-forms.select-box wire:model="form.province">
                        <option value="" disabled>Pilih</option>
                        <option value="jabar">Jawa Barat</option>
                        <option value="jatim">Jawa Timur</option>
                    </x-forms.select-box>
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="city" :value="__('Kota')" />
                    <x-forms.select-box wire:model="form.city">
                        <option value="" disabled>Pilih</option>
                        <option value="depok">Depok</option>
                        <option value="jakarta">Jakarta</option>
                    </x-forms.select-box>
                </div>
            </div>
        @endif

        @if ($step === 2)
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="phone_number" :value="__('Nomor Ponsel')" />
                <x-forms.text-input
                    id="phone_number"
                    class="mt-1 block w-full"
                    name="phone_number"
                    required
                    autofocus
                    autocomplete="off"
                    wire:model="form.phone_number"
                />
            </div>
        @endif

        @if ($step === 1)
            <x-buttons.primary-button
                class="transition-300 w-[110px] bg-blue-ui px-4 py-3 text-[15px] text-sm text-white hover:bg-slightly-dark-blue-ui"
                type="button"
                wire:click="increaseStep"
            >
                Lanjut
            </x-buttons.primary-button>
        @endif

        @if ($step === 2)
            <x-buttons.primary-button
                class="transition-300 w-[110px] bg-blue-ui px-4 py-[14px] text-[15px] text-sm text-white hover:bg-slightly-dark-blue-ui"
                type="button"
                wire:click="save"
            >
                Selesai
            </x-buttons.primary-button>
        @endif
    </form>

    <div class="fixed bottom-8 right-10">
        <div>
            <span>
                <a
                    wire:click="updateOnboardingStatus"
                    class="transition-300 cursor-pointer text-[18px] font-bold text-blue-ui hover:font-extrabold"
                >
                    Lewati
                </a>
            </span>
        </div>
    </div>
</div>
