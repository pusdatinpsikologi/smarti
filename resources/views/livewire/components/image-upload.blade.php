<div class="flex flex-col">
    <form wire:submit="save">
        <x-filepond::upload wire:model="image" multiple />

        <div class="flex items-center justify-center">
            <x-secondary-button>{{ __('Simpan') }}</x-secondary-button>
        </div>

        @filepondScripts
    </form>
</div>
