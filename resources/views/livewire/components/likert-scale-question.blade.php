<div class="*:mb-5">
    <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
        <p class="mb-[10px] text-[14px] font-semibold">Tingkat</p>
        <livewire:components.custom-selectbox
            :selectedOption="'Mudah'"
            :options="['Mudah', 'Susah']"
            modalStyle="full"
        />
    </div>
    <div class="flex w-full gap-x-5">
        <div class="flex flex-1 flex-col" x-data="{ isDropdownOpen: false }">
            <p class="mb-[10px] text-[14px] font-semibold">Pertanyaan Tingkat 1</p>
            <livewire:components.custom-selectbox
                :selectedOption="'Mudah'"
                :options="['Mudah', 'Susah']"
                modalStyle="full"
            />
        </div>
        <div class="flex flex-1 flex-col" x-data="{ isDropdownOpen: false }">
            <p class="mb-[10px] text-[14px] font-semibold">Pertanyaan Tingkat 2</p>
            <livewire:components.custom-selectbox
                :selectedOption="'Mudah'"
                :options="['Mudah', 'Susah']"
                modalStyle="full"
            />
        </div>
    </div>
    <p class="mb-[10px] text-[14px] font-semibold">Skala</p>
    <div class="flex items-end gap-x-5">
        <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
            <livewire:components.custom-selectbox
                :selectedOption="'Mudah'"
                :options="['Mudah', 'Susah']"
                modalStyle="full"
            />
        </div>
        <p class="self-center">s/d</p>
        <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
            <livewire:components.custom-selectbox
                :selectedOption="'Mudah'"
                :options="['Mudah', 'Susah']"
                modalStyle="full"
            />
        </div>
    </div>
    <hr />
    <div class="">
        <p class="mb-[10px] text-[14px] font-semibold">Kode Group : S00197345</p>
        <div
            class="grid w-full grid-cols-[repeat(14,minmax(0,1fr))] gap-x-5 gap-y-[15px] rounded-lg border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]"
        >
            <div class="col-span-2 text-sm font-medium">Dimensi</div>
            <div class="col-span-2 text-sm font-medium">Scale</div>
            <div class="col-span-2 text-sm font-medium">Kode Item</div>
            <div class="col-span-7 text-sm font-medium">Item</div>
            <div class=""></div>
            @for ($i = 0; $i < 5; $i++)
                <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
                <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
                <div class="col-span-2 text-sm font-medium">
                    <input
                        type="text"
                        name="multiple_choice_text"
                        class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
                    />
                </div>
                <div class="col-span-7 text-sm font-medium">
                    <input
                        type="text"
                        name="multiple_choice_text"
                        class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
                    />
                </div>
                <div class="flex items-center justify-center">
                    <x-icon-minus-circle class="cursor-pointer text-[#EF4444]" />
                </div>
            @endfor

            <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                <livewire:components.custom-selectbox
                    :selectedOption="'Mudah'"
                    :options="['Mudah', 'Susah']"
                    modalStyle="full"
                />
            </div>
            <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                <livewire:components.custom-selectbox
                    :selectedOption="'Mudah'"
                    :options="['Mudah', 'Susah']"
                    modalStyle="full"
                />
            </div>
            <div class="col-span-2 text-sm font-medium">
                <input
                    type="text"
                    name="multiple_choice_text"
                    class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
                />
            </div>
            <div class="col-span-7 text-sm font-medium">
                <input
                    type="text"
                    name="multiple_choice_text"
                    class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
                />
            </div>
            <div class="flex items-center justify-center">
                <x-icon-plus class="h-[34px] w-[34px] cursor-pointer" />
            </div>
        </div>
    </div>
    <hr />
    <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
        Simpan Soal Baru
    </button>
    <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-secondary-gray">Batal</button>
</div>
