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

    public $list_of_province = [];
    public $list_of_city = [];

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function mount()
    {
        $existing_birthdate = auth()->user()->birthdate;
        $existing_birthplace = auth()->user()->birthplace;
        $birthdate_object = new DateTime($existing_birthdate);
        $existing_education = auth()->user()->education;
        $existing_major = auth()->user()->major;
        $existing_address = auth()->user()->address;
        $existing_province = auth()->user()->province;
        $existing_city = auth()->user()->city;
        $existing_phone_number = auth()->user()->phone_number;

        $existing_gender = auth()->user()->gender;

        $this->step = 1;
        $this->form->birthplace = $existing_birthplace === null ? '' : $existing_birthplace;
        $this->form->birthdate = $existing_birthdate === null ? '' : $birthdate_object->format('Y-m-d');
        $this->form->gender = $existing_gender === null ? 'pria' : $existing_gender;
        $this->form->education = $existing_education === null ? '' : $existing_education;
        $this->form->major = $existing_major === null ? '' : $existing_major;
        $this->form->address = $existing_address === null ? '' : $existing_address;
        $this->form->province = $existing_province === null ? '' : $existing_province;
        $this->form->city = $existing_city === null ? '' : $existing_city;
        $this->form->phone_number = $existing_phone_number === null ? '' : $existing_phone_number;

        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();

        $this->list_of_province = $this->userService->getProvince();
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

    public function changeEducation()
    {
        if ($this->form->education === 'SD' || $this->form->education === 'SMP' || $this->form->education === 'SMA') {
            $this->form->major = '';
        }
    }

    public function changeCity()
    {
        $this->list_of_city = $this->userService->getCityByProvince($this->form->province);
    }

    public function save()
    {
        $appId = auth()->user()->app_id;

        $userDTO = new UpdateUser(
            $this->form->birthplace,
            new DateTime($this->form->birthdate),
            strtolower($this->form->gender),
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
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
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
                    <x-forms.input-label for="major" :value="__('Jurusan')" />
                    <x-forms.text-input
                        name="major"
                        disabled="{{$this->form->education === ''  || $this->form->education === 'SD' || $this->form->education === 'SMP'}}"
                        wire:model="form.major"
                    />
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="address" :value="__('Address')" />
                <x-forms.text-area class="h-[107px]" wire:model="form.address" placeholder="" />
            </div>
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="form.province" :value="__('Provinsi')" />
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
                    <x-forms.input-label for="city" :value="__('Kota')" />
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
        @endif

        @if ($step === 2)
            <div class="flex flex-col gap-1">
                <x-forms.input-label for="phone_number" :value="__('Nomor Ponsel')" />
                <x-forms.text-input
                    id="phone_number"
                    class="mt-1 block w-full"
                    name="phone_number"
                    autofocus
                    autocomplete="off"
                    wire:model="form.phone_number"
                    type="text"
                    onkeypress="return /[0-9]/i.test(event.key)"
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
