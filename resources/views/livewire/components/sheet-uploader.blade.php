<fieldset class="flex w-full flex-col justify-between gap-x-5">
    <label for="sheet-uploader" class="flex flex-1 flex-col gap-1">
        <input id="sheet-uploader" type="file" hidden class="hidden" accept=".xlsx,.xls,.csv" wire:model="sheet" />

        <div class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer">
            <div class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white">
                <div class="flex flex-col items-center">
                    <figure class="w-[70px]">
                        <img src="/private/empty-illustration/image_group.jpg" alt="" />
                    </figure>
                    <p class="mt-5 font-medium text-gray-800">
                        Drop your files here or
                        <span class="font-semibold text-blue-600">Browse</span>
                    </p>
                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                </div>
            </div>
        </div>
    </label>
</fieldset>
