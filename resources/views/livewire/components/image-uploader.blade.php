<fieldset class="flex w-full flex-col justify-between" x-on:livewire-upload-finish="$wire.uploadedImageTemporary()">
    <input
        id="image-uploader"
        name="image-uploader"
        type="file"
        hidden
        class="hidden"
        accept="image/jpg, image/jpeg, image/png"
        wire:model="image"
    />
    <div class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer">
        <div class="flex h-60 items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white">
            <div class="flex h-full flex-col items-center justify-center">
                @if ($image)
                    <figure class="h-full w-full p-2">
                        <img
                            src="{{ $image->temporaryUrl() }}"
                            alt="Image Preview"
                            class="h-full w-full rounded-lg object-cover"
                        />
                    </figure>
                @else
                    <figure class="w-[70px]">
                        <x-icon-three-cover-image />
                    </figure>
                    <p class="mt-5 font-medium text-gray-800">
                        Drop your files here or
                        <span class="font-semibold text-blue-600">Browse</span>
                    </p>
                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                @endif
            </div>
        </div>
    </div>
</fieldset>
