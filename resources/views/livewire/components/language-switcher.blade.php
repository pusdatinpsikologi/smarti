<div class="flex items-center justify-center">
    <label
        for="language_toggle"
        class="transition-300 relative flex h-[40px] w-[90px] cursor-pointer items-center rounded-full border border-soft-grey bg-white p-1"
    >
        <span class="absolute left-[13px] z-10 text-sm font-medium">ID</span>
        <span class="absolute right-[11px] z-10 text-sm font-medium">EN</span>

        <label
            for="language_toggle"
            @class([
                'transition-300 flex h-[35px] w-[35px] transform cursor-pointer items-center justify-center rounded-full bg-soft-blue duration-300',
                'translate-x-[47px]' => $locale === 'en',
            ])
            wire:click="switchLanguage"
        >
            <input type="checkbox" class="hidden" name="language_toggle" id="language_toggle" />
        </label>
    </label>
</div>
