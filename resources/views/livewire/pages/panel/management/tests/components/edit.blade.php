<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use App\Services\TestComponentService;
use App\Services\TestCategoryService;
use App\DTO\Tests\CreateTestCategory;

new #[Layout('layouts.app')] class extends Component {
    private $testComponentService;
    private $testCategoryService;

    public $categoryId;

    public $breadcrumbs = [];
    public $test_categories;
    public $test_components = [];

    public array $list_of_component = []; // array nya akan berubah sesuai pilihan user.
    public $selected_test_component;

    #[Validate('required', message: 'Silahkan isikan nama kategori')]
    public $categoryName;

    public function boot()
    {
        $this->testComponentService = new TestComponentService();
        $this->testCategoryService = new TestCategoryService();
    }

    public function mount($id)
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Komponen Tes',
                'icon' => 'puzzle',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Kategori',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->categoryId = $id;
        $this->test_categories = $this->testCategoryService->getSingleTestCategory($this->categoryId);

        $this->categoryName = $this->test_categories->name;
        $this->test_components = $this->test_categories->components;

        $this->list_of_component = $this->testComponentService->getAllTestComponent();
        $test_component_ids = array_map(fn ($component) => $component->id, $this->test_components);

        $filtered_list_of_component = array_values(
            array_filter($this->list_of_component, function ($component) use ($test_component_ids) {
                return ! in_array($component->id, $test_component_ids);
            }),
        );

        $this->list_of_component = $filtered_list_of_component;

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => 'Pilih Komponen',
            'type' => 'test-component',
        ];
    }

    public function filterTestComponent()
    {
        $selectedID = array_map(function ($obj) {
            return $obj->id;
        }, $this->test_components);

        return array_filter($this->list_of_component, function ($component) use ($selectedID) {
            return ! in_array($component->id, $selectedID);
        });
    }

    public function addComponent()
    {
        if ($this->selected_test_component->name === 'Pilih Komponen') {
            return;
        }

        $this->test_components[] = $this->selected_test_component;

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => 'Pilih Komponen',
            'type' => 'test-component',
        ];

        $filtered_list_of_component = $this->filterTestComponent();

        $this->list_of_component = $filtered_list_of_component;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id)
    {
        $this->selected_test_component = (object) [
            'id' => $option_id,
            'name' => $option_name,
            'type' => 'test-component',
        ];
    }

    public function removeComponent(int $index)
    {
        foreach ($this->test_components as $selectedItem) {
            $exists = false;
            foreach ($this->list_of_component as $key => $item) {
                if ($item->id === $selectedItem->id) {
                    $exists = true;
                    break;
                }
            }

            if (! $exists) {
                $this->list_of_component[] = $selectedItem;
            }
        }

        $this->list_of_components = array_values($this->list_of_component);

        array_splice($this->test_components, $index, 1);
    }

    public function rules()
    {
        return [
            'categoryName' => 'required|min:5',
        ];
    }

    public function save()
    {
        $this->validate();

        $updated_test_category = new CreateTestCategory($this->categoryName, $this->test_components);

        $this->testCategoryService->editTestCategory($this->categoryId, $updated_test_category);

        $this->redirectRoute('tests', ['t' => 'test-category'], navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('tests', ['t' => 'test-category'], navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Kategori Tes Baru</h1>
    </div>

    <div class="w-full">
        <p class="mb-[10px] indent-0 leading-tight">
            <span class="font-semibold">Nama Kategori</span>
            <br />
            <span class="text-xs text-secondary-gray">
                Kategori tes mendeskripsikan komponen apa saja yang wajib disertakan dalam sebuah tes.
            </span>
        </p>
        <input
            type="text"
            name="category_name"
            id="category_name"
            autocomplete="off"
            class="w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm text-gray-500 shadow-text-input"
            wire:model="categoryName"
        />
        <x-forms.input-error class="mt-2" :messages="$errors->get('categoryName')" />
    </div>
    <div class="w-full">
        <p class="mb-[10px] indent-0 leading-tight">
            <span class="font-semibold">List Komponen</span>
            <br />
            <span class="text-xs leading-tight text-secondary-gray">
                Komponen Tes adalah variabel yang wajib ada untuk menentukan hasil akhir suatu Tes.
                <br />
                Anda dapat memilih satu atau lebih komponen yang menjadi syarat terpenuhinya sebuah tes.
            </span>
        </p>

        <div class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] px-[30px] pt-[15px]">
            @foreach ($this->test_components as $index => $component)
                <div class="flex h-[46px] w-full items-center gap-x-5" wire:key="{{ $component->id }}">
                    <div class="relative flex h-full flex-1 items-center">
                        <p class="text-[15px] text-sm font-medium text-secondary-gray">{{ $component->name }}</p>
                        <div class="absolute bottom-0 h-[1px] w-full bg-light-blue"></div>
                    </div>
                    <x-icon-eye class="text-[#1F2937]" />
                    <div
                        class="cursor-pointer rounded-full border-solid-red p-2 hover:border hover:bg-soft-red"
                        wire:click="removeComponent({{ $index }})"
                    >
                        <x-icon-trash-2 class="text-solid-red" />
                    </div>
                </div>
            @endforeach

            <div class="mb-[30px] mt-[15px] flex h-[46px] w-full items-center gap-x-5">
                <div class="flex-1" x-data="{ isDropdownOpen: false }">
                    <livewire:components.selectbox
                        :data_source="$list_of_component"
                        :selected_option="$selected_test_component->name"
                    />
                </div>
                <x-icon-eye class="text-[#1F2937]" />
                <x-icon-plus
                    class="{{ $this->selected_test_component->name === 'Pilih Komponen' ? 'cursor-not-allowed' : 'cursor-pointer' }} h-5 w-5 text-[#14B8A6]"
                    wire:click="addComponent"
                />
            </div>
        </div>
    </div>

    <div class="my-2 flex gap-2">
        <x-buttons.primary-button
            type="button"
            :disabled="false"
            wire:click="save"
            class="transition-300 mr-[10px] w-fit rounded-md bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
        >
            {{ __('Simpan Kategori Tes') }}
        </x-buttons.primary-button>

        <x-buttons.primary-button
            type="button"
            :disabled="false"
            wire:click="backToPreviousPage"
            class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
        >
            Batal
        </x-buttons.primary-button>
    </div>
</div>
