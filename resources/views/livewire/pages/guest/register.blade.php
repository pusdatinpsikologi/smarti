<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Http\Request;
use Livewire\Attributes\Locked;
use App\Services\MyTestForGuestService;

new #[Layout('layouts.guest')] class extends Component {
    protected $testServicesForGuest;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $voucher_code;

    #[Locked]
    public string $token;

    public $test;

    public string $name;
    public string $email;
    public string $birthplace;
    public string $birthdate;
    public string $gender;
    public string $education;
    public string $major;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
    }

    public function mount()
    {
        $this->test_id = request()->query('test_id');
        $this->voucher_code = request()->query('voucher_code');
        $this->token = request()->query('token');

        $this->test = $this->testServicesForGuest->getTestById($this->test_id);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|min:1',
            'email' => 'required|string|min:1|email',
            'birthplace' => 'required|string|min:1',
            'birthdate' => 'required|string',
            'gender' => 'required|string',
            'education' => 'required|string|min:1',
            'major' => 'required|string|min:1',
        ];
    }

    public function goToTest()
    {
        $this->validate();

        $this->redirectRoute(
            'guest/my-test/{id}/detail',
            [
                $this->test_id,
                'token' => $this->token,
                'voucher_code' => $this->voucher_code,
            ],
            navigate: true,
        );
    }
}; ?>

<div class="m-auto w-[650px] max-w-[650px]">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col items-center justify-center gap-2">
            <img
                src="{{ $test->thumbnail }}"
                alt="thumbnail test"
                class="h-[200px]"
            />
            <div>
                <p class="text-center text-xl font-bold">{{ $test->name }}</p>
                <p>{{ $test->description }}</p>
            </div>
        </div>
        <div>
            <p>Jadwal: {{ $test->start_date }}</p>
            <p>Shift: {{ $test->shift }}</p>
            <p>Jam: {{ $test->start_time }}</p>
        </div>

        <div>
            <form class="flex flex-col gap-4" wire:submit="goToTest">
                <p>No Voucher: {{ $voucher_code }}</p>

                <div>
                    <x-forms.input-label
                        for="name"
                        :value="__('Nama Lengkap')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="name"
                        id="name"
                        name="name"
                        type="text"
                        class="mt-1 block w-full"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    <x-input-error
                        class="mt-2"
                        :messages="$errors->get('name')"
                    />
                </div>
                <div>
                    <x-forms.input-label
                        for="name"
                        :value="__('Email')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="email"
                        id="email"
                        name="email"
                        type="email"
                        class="mt-1 block w-full"
                        required
                        autofocus
                        autocomplete="email"
                    />
                    <x-input-error
                        class="mt-2"
                        :messages="$errors->get('email')"
                    />
                </div>
                <div>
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
                        required
                    />
                    <x-input-error
                        class="mt-2"
                        :messages="$errors->get('birthplace')"
                    />
                </div>
                <div>
                    <x-forms.input-label
                        for="birthdate"
                        :value="__('Tanggal Lahir')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="birthdate"
                        type="date"
                        id="birthdate"
                        name="birthdate"
                        class="mt-1 block w-full"
                    />
                    <x-input-error
                        class="mt-2"
                        :messages="$errors->get('birthdate')"
                    />
                </div>

                <div>
                    <x-forms.input-label
                        for="gender"
                        :value="__('Jenis Kelamin')"
                        class="font-semibold"
                    />
                    <x-forms.select-box
                        wire:model.fill="gender"
                        class="bg-white"
                    >
                        <option value="pria">Pria</option>
                        <option value="wanita">Wanita</option>
                    </x-forms.select-box>
                </div>

                <div
                    class="flex flex-col gap-4"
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
                            class="font-semibold"
                        />

                        <x-forms.select-box
                            class="bg-white"
                            wire:model="education"
                            x-model="selectedValue"
                            @change="disabled = selectedValue === 'SD' || selectedValue === 'SMP'"
                        >
                            <template x-for="option in educationOptions">
                                <option x-text="option"></option>
                            </template>
                        </x-forms.select-box>
                    </div>

                    <div class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label
                            for="major"
                            :value="__('Jurusan')"
                            class="font-semibold"
                        />
                        <x-forms.text-input
                            x-bind:disabled="disabled"
                            wire:model="major"
                            id="major"
                            name="major"
                            class="mt-1 block w-full"
                        />
                        <x-input-error
                            class="mt-2"
                            :messages="$errors->get('major')"
                        />
                    </div>
                </div>

                <x-primary-button
                    class="w-full px-4 py-[14px] text-sm text-white"
                >
                    {{ __('Kerjakan Tes') }}
                </x-primary-button>
            </form>
        </div>
    </div>
</div>
