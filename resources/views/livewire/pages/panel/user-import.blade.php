<?php

use App\Imports\UsersImport;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Spatie\LivewireFilepond\WithFilePond;

new #[Layout('layouts.app')] class extends Component {
    use WithFilePond;

    #[Validate('required|mimes:xlsx,xls,csv|max:2048')]
    public $file;

    public array $users;
    public bool $showTable;

    public function mount()
    {
        $this->file = null;
        $this->users = [];
        $this->showTable = false;
    }

    public function previewListOfUsers()
    {
        $this->validate();

        $userCollections = (new UsersImport())->toCollection($this->file);
        $this->users = collect($userCollections[0])
            ->skip(1)
            ->map(function ($item) {
                return (object) [
                    'name' => $item[0],
                    'email' => $item[1],
                ];
            })
            ->all();
        $this->showTable = true;
        return $this->users;
    }

    public function importUsers()
    {
        return (new UsersImport())->import($this->file);
    }
}; ?>

<div>
    <x-filepond::upload wire:model="file" multiple />

    <div class="flex items-center justify-center gap-2">
        <x-secondary-button type="submit" wire:click="previewListOfUsers">
            {{ __('Preview Data') }}
        </x-secondary-button>

        <x-primary-button
            class="px-4 py-[14px] text-white"
            wire:click="importUsers"
        >
            {{ __('Import  Data') }}
        </x-primary-button>
    </div>

    @error('file')
        <span class="error">{{ $message }}</span>
    @enderror

    <div
        class="flex flex-col"
        x-data="{ showTable: $wire.entangle('showTable') }"
    >
        <div class="-m-1.5 overflow-x-auto" x-show="showTable">
            <div class="inline-block min-w-full p-1.5 align-middle">
                <div class="overflow-hidden">
                    <table
                        class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700"
                    >
                        <thead>
                            <tr>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-neutral-500"
                                >
                                    Name
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-neutral-500"
                                >
                                    Email
                                </th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-200 dark:divide-neutral-700"
                        >
                            @foreach ($this->users as $user)
                                <tr
                                    class="hover:bg-gray-100 dark:hover:bg-neutral-700"
                                >
                                    <td
                                        class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                    >
                                        {{ $user->name }}
                                    </td>
                                    <td
                                        class="whitespace-nowrap px-6 py-4 text-sm text-gray-800 dark:text-neutral-200"
                                    >
                                        {{ $user->email }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
