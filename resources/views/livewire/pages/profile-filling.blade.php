<?php

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.profile')] class extends Component {
    public $step;
    public function mount()
    {
        $this->step = 1;
    }

    public function increaseStep()
    {
        $this->step++;
    }

    public function decreaseStep()
    {
        $this->step--;
    }
}; ?>

<div class="mx-auto my-28 flex w-[478px] flex-col gap-8">
    @if ($step === 2)
        <x-button-with-icon
            wire:click="decreaseStep"
            class="h-[34px] w-[38px] border-preline-gray bg-white px-3 py-[10px] text-preline-dark hover:bg-gray-100"
        >
            <x-icon-chevron-left />
        </x-button-with-icon>
    @endif

    <form class="flex flex-col gap-4">
        @if ($step === 1)
            <div class="flex flex-col gap-1">
                <x-form-label for="birthplace" name="Tempat Lahir" />
                <x-text-input
                    placeholder="Jakarta"
                    id="birthplace"
                    class="mt-1 block w-full"
                    name="birthplace"
                    required
                    autofocus
                />
            </div>
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-form-label for="birthdate" name="Tanggal Lahir" />
                    <x-text-input type="date" name="birthdate" />
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-form-label for="gender" name="Jenis Kelamin" />
                    <x-select-box>
                        <option value="pria">Pria</option>
                        <option value="wanita">Wanita</option>
                    </x-select-box>
                </div>
            </div>
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-form-label for="education" name="Pendidikan Terakhir" />
                    <x-select-box>
                        <option value="sarjana">Sarjana</option>
                        <option value="d3">D3</option>
                        <option value="sma">SMA</option>
                    </x-select-box>
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-form-label for="major" name="Jurusan" />
                    <x-text-input name="major" placeholder="Teknik Industri" />
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <x-form-label for="address" name="Address" />
                <x-text-area
                    placeholder="Jl. Lingkar, Pondok Cina, Kecamatan Beji, Kota Depok, Jawa Barat 16424"
                    class="h-[107px]"
                />
            </div>
            <div class="flex gap-5">
                <div class="flex flex-1 flex-col gap-1">
                    <x-form-label for="province" name="Provinsi" />
                    <x-select-box>
                        <option value="jabar">Jawa Barat</option>
                    </x-select-box>
                </div>
                <div class="flex flex-1 flex-col gap-1">
                    <x-form-label for="city" name="Kota" />
                    <x-select-box>
                        <option value="depok">Depok</option>
                    </x-select-box>
                </div>
            </div>
        @endif

        @if ($step === 2)
            <div class="flex flex-col gap-1">
                <x-form-label for="phone_number" name="Nomor Ponsel" />
                <x-text-input
                    placeholder="08xxxxxxxxxx"
                    id="phone_number"
                    class="mt-1 block w-full"
                    name="phone_number"
                    required
                    autofocus
                />
            </div>
            <div class="flex flex-col gap-1">
                <x-form-label for="nik" name="Nik" />
                <x-text-input
                    placeholder="12345678"
                    id="nik"
                    class="mt-1 block w-full"
                    name="nik"
                    required
                    autofocus
                />
            </div>
            <div class="flex flex-col gap-1">
                <x-form-label for="id_card" name="Upload KTP" />
                <div
                    class="rounded-md border border-[##E2E8F0] bg-[#F8FAFC] p-6"
                >
                    <x-file-upload></x-file-upload>
                </div>
            </div>
        @endif

        @if ($step === 1)
            <x-primary-button
                class="w-[127px] text-[15px] text-white"
                type="button"
                wire:click="increaseStep"
            >
                Lanjut
            </x-primary-button>
        @endif

        @if ($step === 2)
            <x-primary-button
                class="w-[127px] text-[15px] text-white"
                type="button"
                wire:click="increaseStep"
            >
                Selesai
            </x-primary-button>
        @endif
    </form>

    <div class="fixed bottom-8 right-10">
        <div>
            <span>
                <a
                    href="{{ route('dashboard') }}"
                    class="text-[18px] font-bold text-blue-ui"
                >
                    Lewati
                </a>
            </span>
        </div>
    </div>
</div>
