<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public array $breadcrumbs = [];
    public array $test_temporary = [];
    public array $test_package_temporary = [];
    public string $selected_test_package = 'Pilih Paket';
    public string $selected_test_name = 'Pilih Tes';

    public string $selectbox_test_package = 'test package';
    public string $selectbox_test_name = 'test name';

    public function boot()
    {
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Transaksi',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Invoice',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->test_package_temporary = [
            (object) [
                'name' => 'Non Paket',
            ],
            (object) [
                'name' => 'Tes Karir dan IQ',
            ],
        ];

        $this->test_temporary = [
            (object) [
                'name' => 'Test Kemampuan Kognitif - Rp 250.000',
            ],
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name)
    {
        if (str_contains($option_name, $this->selectbox_test_package)) {
            $position = strrpos($option_name, $this->selectbox_test_package);
            $this->selected_test_package = rtrim(substr($option_name, 0, $position));
        }

        if (str_contains($option_name, $this->selectbox_test_name)) {
            $position = strrpos($option_name, $this->selectbox_test_name);
            $this->selected_test_name = rtrim(substr($option_name, 0, $position));
        }
    }
}; ?>

<div class="m-8">
    <div class="flex flex-col gap-[26px]">
        <div class="flex flex-col gap-[11px]">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h2 class="font-quicksand text-3xl font-bold">Buat Invoice</h2>
        </div>

        <hr />
        <div class="flex flex-col gap-5">
            <div>
                <span class="text-lg font-semibold">Nomor Invoice : INV/1876/09/24</span>

                <div class="pt-2">
                    <hr />
                </div>
            </div>

            <form class="flex flex-col gap-[30px]">
                <div class="flex gap-5">
                    <div class="flex w-[500px] flex-col">
                        <x-forms.input-label for="invoice_date" :value="__('Tanggal Invoice')" class="font-semibold" />
                        <x-forms.text-input
                            wire:model="profile.birthdate"
                            type="date"
                            id="invoice_date"
                            name="invoice_date"
                            class="mt-1 block w-full"
                        />
                        <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                    </div>

                    <div class="flex w-full flex-col gap-1">
                        <x-forms.input-label for="company" :value="__('Perusahaan')" class="font-semibold" />
                        <x-forms.select-box wire:model.fill="profile.gender">
                            <option value="pria">PT Asana Indonesia</option>
                        </x-forms.select-box>
                        <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                    </div>

                    <div class="w-full flex-col gap-1">
                        <x-forms.input-label for="buyer" :value="__('Pembeli')" class="font-semibold" />
                        <x-forms.text-input
                            wire:model="profile.email"
                            id="email"
                            name="email"
                            type="email"
                            class="mt-1 block w-full"
                            required
                            autocomplete="username"
                        />
                        <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                    </div>
                </div>

                <div
                    class="flex flex-col gap-[15px] rounded-2xl border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]"
                    x-data="{ selectedOption: $wire.entangle('selected_test_package') }"
                >
                    <div class="flex flex-col gap-[10px]">
                        <span class="font-semibold">Item</span>
                        <hr class="border-[#A7C9EB]" />
                    </div>

                    <div class="flex gap-5">
                        <div class="flex w-full flex-col gap-1">
                            <x-forms.input-label for="test_package" :value="__('Paket Tes')" class="font-semibold" />
                            <livewire:components.selectbox
                                :selectbox_id="$selectbox_test_package"
                                :data_source="$test_package_temporary"
                                :selected_option="$selected_test_package"
                            />

                            <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                        </div>

                        <div
                            class="flex w-full flex-col gap-1"
                            x-show="selectedOption === 'Non Paket' || selectedOption === 'Pilih Paket'"
                        >
                            <x-forms.input-label for="test_name" :value="__('Tes')" class="font-semibold" />
                            <livewire:components.selectbox
                                :selectbox_id="$selectbox_test_name"
                                :data_source="$test_temporary"
                                :selected_option="$selected_test_name"
                                :disabled="$selected_test_package === 'Pilih Paket' ? true : false"
                            />

                            <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                        </div>
                    </div>
                    <hr class="border-[#A7C9EB]" />

                    <div x-show="selectedOption !== 'Pilih Paket'">
                        <span class="font-semibold">Rincian</span>
                    </div>
                </div>

                <x-buttons.primary-button
                    type="button"
                    :disabled="$selected_test_package === 'Pilih Paket'"
                    class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                >
                    Simpan
                </x-buttons.primary-button>
            </form>
        </div>
    </div>
</div>
