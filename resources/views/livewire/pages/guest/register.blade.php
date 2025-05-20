<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Http\Request;
use Livewire\Attributes\Locked;
use App\Services\MyTestForGuestService;
use App\Services\DateService;
use App\DTO\Guest\UpdateParticipant;

new #[Layout('layouts.test-base')] class extends Component {
    protected $testServicesForGuest;
    private $dateService;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $test_code;

    public $test;

    public string $name = '';
    public string $email = '';
    public string $birthplace = '';
    public ?string $birthdate = null;
    public ?string $gender = 'Pria';
    public string $education = 'SD';
    public string $major = '';
    public $maximumDate = null;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
        $this->dateService = new DateService();
    }

    public function mount()
    {
        $this->test_id = request()->query('test_id');
        $this->test_code = request()->query('test_code');

        $this->test = $this->testServicesForGuest->getMyTestById($this->test_id);
        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();
        $this->getParticipantData();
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

    public function getParticipantData()
    {
        $this->name = $this->test->participant_name;
        $this->email = $this->test->participant_email;
        $this->gender = $this->test->participant_gender;
        $birthdate_object = new DateTime($this->test->participant_birthdate);
        $this->birthdate = $birthdate_object->format('Y-m-d');
    }

    public function goToTest()
    {
        if ($this->education !== 'SD' && $this->education !== 'SMP' && $this->education !== 'SMA') {
            $this->validate([
                'name' => 'required',
                'email' => 'required',
                'birthplace' => 'required',
                'birthdate' => 'required',
                'gender' => 'required',
                'education' => 'required',
                'major' => 'required',
            ]);
        } else {
            $this->validate([
                'name' => 'required',
                'email' => 'required',
                'birthplace' => 'required',
                'birthdate' => 'required',
                'gender' => 'required',
                'education' => 'required',
            ]);
        }

        $test_has_not_started = $this->testServicesForGuest->checkStartTest($this->test->start_date);
        if ($test_has_not_started) {
            // $this->dispatch('show-toast-error', title: __('Tes'), description: __('Belum dapat mengakses tes'));
            // return;
        }

        $age_not_match_with_norms = $this->testServicesForGuest->getBirthDateStatus($this->birthdate);
        if (
            $age_not_match_with_norms === 'age is greater than 20' ||
            $age_not_match_with_norms === 'age is less than 15'
        ) {
            $this->dispatch(
                'show-toast-error',
                title: __('Tes'),
                description: __(
                    'Usia anda tidak sesuai, Usia peserta Tes ada di rentang 15 sampai 20 tahun. Silahkan sesuaikan Umur anda',
                ),
            );
            return;
        }

        $updated_participant = new UpdateParticipant(
            $this->birthdate,
            $this->gender,
            $this->birthplace,
            $this->education,
            $this->major,
        );

        $this->testServicesForGuest->updateParticipant($this->test_id, $updated_participant);

        $this->redirectRoute(
            'guest/my-test/{id}/detail',
            [$this->test_id, 'test_code' => $this->test_code],
            navigate: true,
        );
    }
}; ?>

<div class="mx-auto mb-4 mt-10 w-[650px] max-w-[650px]">
    <x-toast-error />

    <div class="flex flex-col gap-6">
        <div class="flex flex-col items-center justify-center gap-2">
            <img src="{{ $test->thumbnail }}" alt="thumbnail test" class="h-[200px] rounded-xl" />
            <div class="flex flex-col gap-2">
                <p class="text-center text-xl font-bold">{{ $test->name }}</p>
                <p>{{ $test->description }}</p>
            </div>
        </div>
        <div>
            <p>Jadwal: {{ $this->dateService->getFormattedDates($test->start_date) }}</p>
            <p>Shift: {{ $test->shift }}</p>
            <p>Jam: {{ $this->dateService->getFormattedTimes($test->start_date, $test->end_date) }}</p>
        </div>
        <div>
            <form class="flex flex-col gap-4" wire:submit="goToTest">
                <p>Nomor Ujian: {{ $test_code }}</p>
                <hr class="my-4" />

                <div>
                    <x-forms.input-label for="name" :value="__('Nama Lengkap')" class="font-semibold" />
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
                    <x-forms.input-error class="mt-2" :messages="$errors->get('name')" />
                </div>
                <div>
                    <x-forms.input-label for="name" :value="__('Email')" class="font-semibold" />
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
                    <x-forms.input-error class="mt-2" :messages="$errors->get('email')" />
                </div>
                <div>
                    <x-forms.input-label for="birthplace" :value="__('Tempat Lahir')" class="font-semibold" />

                    <x-forms.text-input
                        wire:model="birthplace"
                        id="birthplace"
                        name="birthplace"
                        class="mt-1 block w-full"
                        required
                    />
                    <x-forms.input-error class="mt-2" :messages="$errors->get('birthplace')" />
                </div>
                <div>
                    <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" class="font-semibold" />
                    <x-forms.text-input
                        wire:model="birthdate"
                        type="date"
                        id="birthdate"
                        name="birthdate"
                        max="{{ $maximumDate }}"
                        class="mt-1 block w-full"
                    />
                    <x-forms.input-error class="mt-2" :messages="$errors->get('birthdate')" />
                </div>

                <div>
                    <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" class="font-semibold" />
                    <x-forms.select-box wire:model.fill="gender" class="bg-white">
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
                        <x-forms.input-label for="major" :value="__('Jurusan')" class="font-semibold" />
                        <x-forms.text-input
                            x-bind:disabled="disabled"
                            wire:model="major"
                            id="major"
                            name="major"
                            class="mt-1 block w-full"
                        />
                        <x-forms.input-error class="mt-2" :messages="$errors->get('major')" />
                    </div>
                </div>

                <x-buttons.primary-button
                    class="transtion-300 w-full bg-blue-ui px-4 py-[14px] text-sm text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Mulai Tes') }}
                </x-buttons.primary-button>
            </form>
        </div>
    </div>
</div>
