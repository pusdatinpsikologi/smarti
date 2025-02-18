<label
    for="image-uploader"
    class="flex w-full flex-col justify-between"
    x-on:livewire-upload-error="$wire.showImageValidation()"
    x-on:livewire-upload-finish="$wire.uploadedImageTemporary()"
>
    <x-toast-error />

    <input
        id="image-uploader"
        name="image-uploader"
        type="file"
        hidden
        class="hidden"
        accept="image/jpg, image/jpeg, image/png"
        wire:model="image"
        {{ $isDisabled ? 'disabled' : '' }}
    />
    <div
        @class([
            'mt-1 flex w-full flex-1 gap-x-5 rounded-xl border bg-slate-50 p-5',
            'hover:cursor-not-allowed' => $isDisabled,
            'hover:cursor-pointer' => ! $isDisabled,
        ])
    >
        @if ($withPreview)
            <div class="flex h-60 w-[341px] shrink-0 items-center justify-center rounded-lg bg-[#D9ECFB]">
                @if ($image)
                    <figure class="h-full w-full p-2">
                        <img
                            src="{{ $image->temporaryUrl() }}"
                            alt="Image Preview"
                            class="h-full w-full rounded-lg object-cover"
                        />
                    </figure>
                @else
                    @if ($is_use_exsiting_image && $existing_image !== null)
                        <figure class="h-full w-full p-2">
                            <img
                                src="{{ $existing_image }}"
                                alt="Existing Image"
                                class="h-full w-full rounded-lg object-cover"
                            />
                        </figure>
                    @else
                        <x-icon-development-modular />
                    @endif
                @endif
            </div>
        @endif

        <div
            class="flex h-60 flex-1 items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white"
        >
            <div class="flex h-full flex-col items-center justify-center">
                <figure class="w-[70px]">
                    <x-icon-three-cover-image />
                </figure>
                <p class="mt-5 font-medium text-gray-800">
                    Drop your files here or
                    <span class="font-semibold text-blue-600">Browse</span>
                </p>
                <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 2MB</p>
            </div>
        </div>
    </div>
</label>
