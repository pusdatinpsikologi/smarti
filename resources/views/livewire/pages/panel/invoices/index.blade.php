<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $itemsPerPage = 5;
    public $currentPage = 1;
    public $filter_number = [5, 10, 15, 20, 30, 50];

    public array $invoice_status_temporary = [];
    public string $selected_invoice_status = 'Pilih Status';
    public string $selectbox_invoice_status = 'selectbox invoice';

    public array $list_of_invoice;

    public function boot()
    {
    }

    public function mount()
    {
        $this->invoice_status_temporary = [
            (object) [
                'id' => '1',
                'name' => 'Belum Lunas',
                'type' => 'invoice_status',
            ],
            (object) [
                'id' => '2',
                'name' => 'Lunas',
                'type' => 'invoice_status',
            ],
        ];

        $this->list_of_invoice = [
            (object) [
                'id' => '1',
                'invoice_code' => 'INV879/09/24',
                'item_name' => 'Tes Intelligence Perusahaan',
                'amount' => 360000,
                'company_name' => 'PT. Air Mancur',
                'status' => 'Belum Lunas',
            ],
            (object) [
                'id' => '2',
                'invoice_code' => 'INV879/09/24',
                'item_name' => 'Tes Minat Karir',
                'amount' => 1000000000,
                'company_name' => 'PT. Unilever',
                'status' => 'Belum Lunas',
            ],
            (object) [
                'id' => '3',
                'invoice_code' => 'INV879/09/24',
                'item_name' => 'Tes Asesmen Kelompok',
                'amount' => 1640000000,
                'company_name' => 'PT. Pertamina',
                'status' => 'Belum Lunas',
            ],
        ];
    }

    #[On('changeSelectedOption')]
    public function selectItemPerPage($value)
    {
        $this->itemsPerPage = $value;
    }

    public function goToInvoiceCreatePage()
    {
        $this->redirectRoute('invoices/create', navigate: true);
    }

    public function gotoInvoiceDetailPage(string $index)
    {
        $this->redirectRoute('invoices/{id}/detail', $index, navigate: true);
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Invoice</h2>

    <div class="flex flex-col gap-[30px] p-8">
        <div class="flex justify-between">
            <div class="flex gap-[10px]" x-data="{
                isDropdownOpen: false,
            }">
                <livewire:components.search placeholder="{{ __('Cari') }}" />

                <livewire:components.custom-selectbox
                    :selectedOption="$this->itemsPerPage"
                    :options="$this->filter_number"
                    :is_card_filter="false"
                />

                <livewire:components.selectbox
                    :selectbox_id="$selectbox_invoice_status"
                    :data_source="$invoice_status_temporary"
                    :selected_option="$selected_invoice_status"
                />
            </div>
            <div>
                <x-buttons.primary-button
                    type="button"
                    wire:click="goToInvoiceCreatePage"
                    class="rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white"
                >
                    Buat Invoice
                </x-buttons.primary-button>
            </div>
        </div>
        <div>
            <table class="min-w-full text-[15px] font-medium">
                <x-tables.table-header>
                    <th class="py-4 pl-4 text-start">
                        <input type="checkbox" class="border-soft-grey rounded-[4px] border" />
                    </th>
                    <th class="min-w-[110px] py-4 pl-4 text-start">Nomor Invoice</th>
                    <th class="min-w-[283px] pl-4 text-start">Item</th>
                    <th class="min-w-[150px] pl-2 text-start">Nominal</th>
                    <th class="min-w-[200px] pl-4 text-start">Perusahaan</th>
                    <th class="min-w-[100px] pl-4 text-start">Status</th>
                </x-tables.table-header>

                <x-tables.table-body>
                    @foreach ($this->list_of_invoice as $item)
                        <tr
                            wire:click="gotoInvoiceDetailPage({{ $item->id }})"
                            class="{{ $item->status === 'Belum Lunas' ? 'hover:bg-light-yellow' : 'hover:bg-light-blue-ui' }} cursor-pointer border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white"
                        >
                            <td class="px-4 py-4">
                                <input type="checkbox" class="border-soft-grey rounded-[4px] border" />
                            </td>
                            <td class="px-4 py-4">
                                {{ $item->invoice_code }}
                            </td>
                            <td class="px-4 py-4">{{ $item->item_name }}</td>
                            <td class="px-2 py-4">
                                @currency($item->amount)
                            </td>
                            <td class="px-4 py-4">
                                {{ $item->company_name }}
                            </td>
                            <td class="px-4 py-4">
                                <div
                                    class="w-auto rounded-[40px] border border-yellow-ui bg-[#FFF9D1] px-[15px] py-2 text-center"
                                >
                                    <span class="text-[#9E8C14]">
                                        {{ $item->status }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-tables.table-body>
            </table>

            <livewire:components.pagination
                :total-page="3"
                :current-page="$this->currentPage"
                :items-per-page="$this->itemsPerPage"
            />
        </div>
    </div>
</div>
