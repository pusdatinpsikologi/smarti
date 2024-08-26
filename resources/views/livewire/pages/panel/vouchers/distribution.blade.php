<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Storage;
use Spatie\LivewireFilepond\WithFilePond;

use App\Services\VoucherService;

new #[Layout('layouts.app')] class extends Component {
    use WithFilePond;

    private $voucherService;

    #[Locked]
    public string $purchased_test_id;

    public $purchased_test = [];
    public $reedemed_voucher;
    public $total_voucher;

    public $file;
    public $users;

    public function boot()
    {
        $this->voucherService = new VoucherService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->purchased_test = $this->voucherService->getVoucherDetailByPurchasedTest(
            $this->purchased_test_id,
        );

        $this->reedemed_voucher = $this->purchased_test->redeemed_voucher;
        $this->total_voucher = $this->purchased_test->total_voucher;

        $this->file = null;
        $this->users = [];
    }

    public function downloadTemplate()
    {
        return Storage::disk('public')->download('User-Template.xlsx');
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Distribusi Voucher</h2>
    <div class="flex flex-col gap-4 p-8">
        <p class="text-xl">
            {{ $this->reedemed_voucher }} / {{ $this->total_voucher }}
            {{ __('Voucher') }}
        </p>

        <p class="text-sm">Distribusikan voucher ke:</p>

        <x-preline-tab>
            <button
                type="button"
                class="active inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent px-1 py-4 text-sm text-gray-500 hover:text-blue-600 focus:text-blue-600 focus:outline-none disabled:pointer-events-none disabled:opacity-50 hs-tab-active:border-blue-600 hs-tab-active:font-semibold hs-tab-active:text-blue-600 dark:text-neutral-400 dark:hover:text-blue-500"
                id="tab-import"
                aria-selected="true"
                data-hs-tab="#tabs-with-underline-1"
                aria-controls="tabs-with-underline-1"
                role="tab"
            >
                {{ __('Import Data Peserta Baru') }}
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent px-1 py-4 text-sm text-gray-500 hover:text-blue-600 focus:text-blue-600 focus:outline-none disabled:pointer-events-none disabled:opacity-50 hs-tab-active:border-blue-600 hs-tab-active:font-semibold hs-tab-active:text-blue-600 dark:text-neutral-400 dark:hover:text-blue-500"
                id="tab-new-user"
                aria-selected="false"
                data-hs-tab="#tabs-with-underline-2"
                aria-controls="tabs-with-underline-2"
                role="tab"
            >
                {{ __('Isi Data Peserta Baru') }}
            </button>
        </x-preline-tab>

        <div class="mt-3">
            <div
                id="tabs-with-underline-1"
                role="tabpanel"
                aria-labelledby="tab-import"
            >
                <div class="flex flex-col gap-4">
                    <div class="flex justify-end">
                        <x-secondary-button
                            class="px-4 py-[14px] text-xs"
                            wire:click="downloadTemplate"
                        >
                            {{ __('Download Template') }}
                        </x-secondary-button>
                    </div>

                    <x-filepond::upload wire:model="file" multiple />
                </div>
            </div>
            <div
                id="tabs-with-underline-2"
                class="hidden"
                role="tabpanel"
                aria-labelledby="tab-new-user"
            >
                <p class="text-gray-500 dark:text-neutral-400"></p>
            </div>
        </div>
    </div>
</div>
