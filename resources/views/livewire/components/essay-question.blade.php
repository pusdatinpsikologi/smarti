<div class="*:mb-5">
    {{-- level --}}
    <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
        <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
        <livewire:components.custom-selectbox
            :selectedOption="'Mudah'"
            :options="['Mudah', 'Susah']"
            modalStyle="full"
        />
    </div>
    <div class="relative w-full">
        <p class="mb-[10px] text-[14px] font-semibold">Konten Soal</p>
        <x-tiptap-editor wire:model="content"></x-tiptap-editor>
        <button class="absolute bottom-4 right-5" wire:click="checkContent">
            <x-icon-send class="text-[#6B7280]" />
        </button>
    </div>
    <div class="flex-cl w-full">
        <p class="mb-[10px] text-[14px] font-semibold">Kunci Jawaban</p>
        <div class="flex w-full items-center gap-x-[26px]">
            {{-- checklists --}}
            <label
                for="lock_questions"
                class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
            >
                <label
                    for="lock_questions"
                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white shadow-md has-[:checked]:translate-x-full"
                >
                    <input
                        type="checkbox"
                        class="hidden"
                        name="lock_questions"
                        id="lock_questions"
                        wire:model.live="isLockAnswer"
                    />
                </label>
            </label>
            <input
                type="text"
                name="multiple_choice_text"
                placeholder="Deskripsikan Jawaban"
                {{ $this->isLockAnswer ? '' : 'disabled' }}
                class="{{ $this->isLockAnswer ? 'text-[#6B7280]' : 'bg-[#F8FAFC] text-[#D1D5DB] shadow-sm backdrop-blur-lg' }} mr-5 w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium"
            />
        </div>
    </div>
    <hr />
    <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
        Simpan Soal Baru
    </button>
    <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]">Batal</button>
</div>
