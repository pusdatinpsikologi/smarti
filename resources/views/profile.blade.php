<x-app-layout>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Profile</h2>
    <div class="mx-auto flex flex-col gap-[60px]">
        <div class="px-8">
            <livewire:profile.update-account-form />
        </div>

        <div class="px-8">
            <livewire:profile.update-data-form />
        </div>

        {{--
            <div class="px-8">
            <livewire:profile.delete-user-form />
            </div>
        --}}
    </div>
</x-app-layout>
