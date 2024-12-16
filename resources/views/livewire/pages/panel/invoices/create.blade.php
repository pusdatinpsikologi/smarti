<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public array $breadcrumbs = [];
    public array $test_temporary = [];
    public array $test_package_temporary = [];
    public array $company_temporary = [];

    public string $selected_company = 'Pilih Perusahaan';
    public string $selected_test_package = 'Pilih Paket';
    public string $selected_test_name = 'Pilih Tes';

    public string $selectbox_company = 'selectbox company';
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

        $this->company_temporary = [
            (object) [
                'id' => 1,
                'name' => 'PT Asana Indonesia',
                'type' => 'selectbox company',
            ],
        ];

        $this->test_package_temporary = [
            (object) [
                'id' => 1,
                'name' => 'Non Paket',
                'type' => 'selecbox test package',
            ],
            (object) [
                'id' => 2,
                'name' => 'Tes Farmasi Asana',
                'type' => 'selecbox test package',
            ],
            (object) [
                'id' => '3',
                'name' => 'Tes Karir dan IQ',
                'type' => 'selecbox test package',
            ],
        ];

        $this->test_temporary = [
            (object) [
                'id' => 1,
                'name' => 'Test Kemampuan Kognitif - Rp 250.000',
                'type' => 'selecboc test',
            ],
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name)
    {
        if (str_contains($option_name, $this->selectbox_company)) {
            $position = strrpos($option_name, $this->selectbox_company);
            $this->selected_company = rtrim(substr($option_name, 0, $position));
        }

        if (str_contains($option_name, $this->selectbox_test_package)) {
            $position = strrpos($option_name, $this->selectbox_test_package);
            $this->selected_test_package = rtrim(substr($option_name, 0, $position));
        }

        if (str_contains($option_name, $this->selectbox_test_name)) {
            $position = strrpos($option_name, $this->selectbox_test_name);
            $this->selected_test_name = rtrim(substr($option_name, 0, $position));
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }

    public function createInvoice()
    {
        $this->redirectIntended('/invoices', navigate: true);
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
                            {{-- wire:model="birthdate" --}}
                            type="date"
                            id="invoice_date"
                            name="invoice_date"
                            class="mt-1 block w-full"
                        />
                        <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                    </div>

                    <div class="flex w-full flex-col gap-1">
                        <x-forms.input-label for="company" :value="__('Perusahaan')" class="font-semibold" />
                        <livewire:components.selectbox
                            :data_source="$company_temporary"
                            :selected_option="$selected_company"
                        />
                        <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                    </div>

                    <div class="w-full flex-col gap-1">
                        <x-forms.input-label for="buyer" :value="__('Pembeli')" class="font-semibold" />
                        <x-forms.text-input
                            {{-- wire:model="profile.email" --}}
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
                    class="border-light-blue flex flex-col gap-[15px] rounded-2xl border bg-[#D9ECFB] p-[30px]"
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
                                :data_source="$test_temporary"
                                :selected_option="$selected_test_name"
                                :disabled="$selected_test_package === 'Pilih Paket' ? true : false"
                            />

                            <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                        </div>
                    </div>

                    <div class="pl-4" x-show="selectedOption !== 'Non Paket' && selectedOption !== 'Pilih Paket'">
                        <ul class="list-disc space-y-3">
                            <li class="text-light-grey">
                                <span class="text-black">
                                    Tes Intelligence (IQ) -
                                    <span class="font-bold">Rp 250.000</span>
                                </span>
                            </li>
                            <li class="text-light-grey">
                                <span class="text-black">
                                    Tes Minat Karir -
                                    <span class="font-bold">Rp 200.000</span>
                                </span>
                            </li>
                            <li class="text-light-grey">
                                <span class="text-black">
                                    Tes Cognitif -
                                    <span class="font-bold">Rp 300.000</span>
                                </span>
                            </li>
                        </ul>
                    </div>

                    <hr class="border-[#A7C9EB]" />

                    <div x-show="selectedOption !== 'Pilih Paket'" class="flex flex-col gap-[15px]">
                        <span class="font-semibold">Rincian</span>
                        <div class="rounded-xl border border-soft-grey bg-white">
                            <div class="flex justify-between border-b-[1px] px-4 py-2">
                                <div class="flex items-center justify-center">
                                    <span>Jumlah</span>
                                </div>
                                <div
                                    class="flex w-[140px] justify-between rounded-lg border border-soft-grey py-2 pl-[10px] pr-[6px]"
                                >
                                    <div class="flex items-center justify-center">
                                        <span>20</span>
                                    </div>
                                    <div class="flex gap-[6px]">
                                        <div class="cursor-pointer rounded-lg border border-soft-grey p-1 shadow-sm">
                                            <x-icon-minus-counter />
                                        </div>
                                        <div class="cursor-pointer rounded-lg border border-soft-grey p-1 shadow-sm">
                                            <x-icon-plus-counter />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between border-b-[1px] p-4">
                                <div>
                                    <span>Harga Tes</span>
                                </div>
                                <div class="text-right">
                                    <span>
                                        {{ str_contains($selected_test_package, 'Farmasi') ? 'Rp 750.000' : 'Rp 250.000' }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex justify-between border-b-[1px] p-4">
                                <div>
                                    <span>Ppn 10%</span>
                                </div>
                                <div class="text-right">
                                    <span>Rp 25.000</span>
                                </div>
                            </div>
                            <div class="flex justify-between border-b-[1px] px-4 py-2">
                                <div class="flex items-center justify-center">
                                    <span>Discount</span>
                                </div>
                                <div
                                    class="w-[140px] justify-between rounded-lg border border-soft-grey py-2 pl-[10px] pr-[6px] text-right"
                                >
                                    <span>Rp 350.000</span>
                                </div>
                            </div>
                            <div class="flex justify-between p-4 font-bold">
                                <div>
                                    <span>Total Bayar</span>
                                </div>
                                <div>
                                    <span class="font-bold text-blue-ui">
                                        {{ str_contains($selected_test_package, 'Farmasi') ? 'Rp 14.675.000' : 'Rp 4.675.000' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <x-buttons.primary-button
                    type="button"
                    wire:click="createInvoice"
                    :disabled="$selected_test_package === 'Pilih Paket'"
                    class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                >
                    Simpan
                </x-buttons.primary-button>
            </form>
        </div>
    </div>
</div>
