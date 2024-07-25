<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section>
    <header>
        <div class="mb-2">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Data Anda') }}
            </h2>
        </div>
        <livewire:components.divider></livewire:components.divider>
    </header>

    <form class="mt-6 space-y-6">
        <div class="flex gap-5">
            <div class="flex flex-1 flex-col gap-1">
                <x-forms.input-label
                    for="phone_number"
                    :value="__('Nomer Ponsel')"
                    class="font-semibold"
                />

                <x-forms.text-input
                    id="phone_number"
                    name="phone_number"
                    class="mt-1 block w-full"
                    required
                />
            </div>

            <div class="flex flex-1 flex-col gap-2">
                <x-forms.input-label
                    for="gender"
                    :value="__('Jenis Kelamin')"
                    class="font-semibold"
                />
                <x-forms.select-box>
                    <option value="pria">Pria</option>
                    <option value="wanita">Wanita</option>
                </x-forms.select-box>
            </div>
        </div>

        <div class="flex gap-5">
            <div class="flex flex-1 flex-col gap-1">
                <x-forms.input-label
                    for="birthplace"
                    :value="__('Tempat Lahir')"
                    class="font-semibold"
                />

                <x-forms.text-input
                    id="birthplace"
                    name="birthplace"
                    class="mt-1 block w-full"
                    required
                />
            </div>

            <div class="flex flex-1 flex-col gap-1">
                <x-forms.input-label
                    for="birthdate"
                    :value="__('Tanggal Lahir')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    type="date"
                    id="birthdate"
                    name="birthdate"
                    class="mt-1 block w-full"
                />
            </div>
        </div>

        <div class="flex gap-5">
            <div class="flex flex-1 flex-col gap-2">
                <x-forms.input-label
                    for="education"
                    :value="__('Pendidikan Terakhir')"
                    class="font-semibold"
                />

                <x-forms.select-box>
                    <option value="sarjana">Sarjana</option>
                    <option value="d3">D3</option>
                    <option value="sma">SMA</option>
                </x-forms.select-box>
            </div>

            <div class="flex flex-1 flex-col gap-1">
                <x-forms.input-label
                    for="major"
                    :value="__('Jurusan')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    id="major"
                    name="major"
                    class="mt-1 block w-full"
                />
            </div>
        </div>

        <div class="flex">
            <div class="flex flex-1 flex-col gap-2">
                <x-forms.input-label
                    for="address"
                    :value="__('Address')"
                    class="font-semibold"
                />

                <x-forms.text-area
                    placeholder="Jl. Lingkar, Pondok Cina, Kecamatan Beji, Kota Depok, Jawa Barat 16424"
                    class="h-[107px]"
                />
            </div>
        </div>

        <div class="flex gap-5">
            <div class="flex flex-1 flex-col gap-2">
                <x-forms.input-label
                    for="province"
                    :value="__('Provinsi')"
                    class="font-semibold"
                />

                <x-forms.select-box>
                    <option value="sarjana">Sarjana</option>
                    <option value="d3">D3</option>
                    <option value="sma">SMA</option>
                </x-forms.select-box>
            </div>

            <div class="flex flex-1 flex-col gap-1">
                <x-forms.input-label
                    for="city"
                    :value="__('Kota')"
                    class="font-semibold"
                />
                <x-forms.select-box>
                    <option value="Jakarta">Jakarta</option>
                </x-forms.select-box>
            </div>
        </div>

        <div class="flex gap-5">
            <div class="flex flex-1 flex-col gap-2">
                <div class="flex justify-between">
                    <x-forms.input-label
                        for="id_card"
                        :value="__('Upload KTP')"
                        class="font-semibold"
                    />
                    <label
                        for="id_card"
                        class="text-xs font-semibold text-blue-ui"
                    >
                        Lihat KTP
                    </label>
                </div>

                <div
                    class="rounded-md border border-[##E2E8F0] bg-[#F8FAFC] p-6"
                >
                    <x-forms.file-upload></x-forms.file-upload>
                </div>
            </div>
        </div>

        <x-primary-button class="text-white">
            {{ __('Perbaharui Data') }}
        </x-primary-button>
    </form>
    <div class="float-right">
        <livewire:components.need-help-button />
    </div>
</section>
