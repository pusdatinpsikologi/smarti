<?php

use App\Imports\UsersImport;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Livewire\Components\TextEditor;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    #[Validate('required|mimes:xlsx,xls,csv|max:2048')]
    public $file;

    #[Validate('image|max:1024')]
    public $photo;

    public array $users;
    public bool $showTable;

    public $content;
    public $url;

    public $tiptap_value;

    public $listeners = [TextEditor::EVENT_VALUE_UPDATED];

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
        $this->validate();
        return (new UsersImport())->import($this->file);
    }

    public function text_editor_value_updated($value)
    {
        $this->content = $value;
    }

    public function checkContent()
    {
        dd($this->content);
        return $this->content;
    } // 1MB Max

    public function save()
    {
        $this->photo->storeAs('img', $this->photo->getClientOriginalName(), 'minio');

        $this->url = Storage::disk('minio')->temporaryUrl(
            'img/' . $this->photo->getClientOriginalName(),
            now()->addDays(7),
        );
    }
}; ?>

<div class="mx-1.5 mt-20 flex flex-col gap-12">
    <!--
  In your livewire component you could add an
  autosave method to handle saving the content
  from the editor every 10 seconds if you wanted
-->
    <x-tiptap-editor wire:model="content"></x-tiptap-editor>
    <x-buttons.primary-button class="px-4 py-[14px] text-white" wire:click="checkContent">
        {{ __('Check Content') }}
    </x-buttons.primary-button>

    <form wire:submit="save">
        @if ($photo)
            <img src="{{ $photo->temporaryUrl() }}" />
        @endif

        <input type="file" wire:model="photo" />

        @error('photo')
            <span class="error">{{ $message }}</span>
        @enderror

        <button type="submit">Save photo</button>
    </form>

    <img src="{{ $this->url }}" class="h-1/2 w-1/2" />
    {{--
        <div class="border-2 border-dashed p-4">
        <div class="flex items-center justify-center gap-2">
        <x-buttons.secondary-button type="submit" wire:click="previewListOfUsers">
        {{ __('Preview Data') }}
        </x-buttons.secondary-button>
        
        <x-buttons.primary-button
        class="px-4 py-[14px] text-white"
        wire:click="importUsers"
        >
        {{ __('Import  Data') }}
        </x-buttons.primary-button>
        </div>
        
        @error('file')
        <span class="error text-red-500">{{ $message }}</span>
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
    --}}
</div>
