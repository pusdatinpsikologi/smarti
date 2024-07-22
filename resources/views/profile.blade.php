<x-app-layout>
    <h2 class="font-quicksand font-bold text-3xl p-8">Profile</h2>
    <div class="space-y-6 mx-auto">
        <div class="px-8">
            <livewire:profile.update-profile-information-form />
        </div>

        <div class="px-8">
            <livewire:profile.update-password-form />
        </div>

        <div class="px-8">
            <livewire:profile.delete-user-form />
        </div>
    </div>
</x-app-layout>
