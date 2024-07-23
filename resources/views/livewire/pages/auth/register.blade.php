<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout("layouts.authentication")] class extends Component {
    public string $name = "";
    public string $email = "";
    public string $password = "";
    public string $password_confirmation = "";

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            "name" => ["required", "string", "max:255"],
            "email" => [
                "required",
                "string",
                "lowercase",
                "email",
                "max:255",
                "unique:" . User::class,
            ],
            "password" => [
                "required",
                "string",
                "confirmed",
                Rules\Password::defaults(),
            ],
        ]);

        $validated["password"] = Hash::make($validated["password"]);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route("dashboard", absolute: false), navigate: true);
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="mx-auto my-28 w-[400px]">
        <h2 class="text-2xl font-medium">Buat Akun</h2>
        <p class="mt-2">Pilih jenis akun sesuai kebutuhan Anda</p>
        <form action="{{ route("register.company.user.profile") }}">
            <div class="mt-10 flex gap-x-[10px]">
                <label
                    for="compnay"
                    class="flex h-32 w-32 flex-col items-center justify-center rounded-lg border-2 border-transparent text-center shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="compnay"
                        name="account_type"
                        class="hidden"
                        checked
                    />
                    <x-icon-building class="h-6 w-6" />
                    Perusahaan
                </label>
                <label
                    for="personal"
                    class="flex h-32 w-32 flex-col items-center justify-center rounded-lg border-2 border-transparent text-center shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="personal"
                        name="account_type"
                        class="hidden"
                    />
                    <x-icon-user class="h-6 w-6" />
                    Personal
                </label>
                <label
                    for="practitioners"
                    class="flex h-32 w-32 flex-col items-center justify-center rounded-lg border-2 border-transparent text-center shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="practitioners"
                        name="account_type"
                        class="hidden"
                    />
                    <x-icon-stethoscope class="h-6 w-6" />
                    Praktisi
                </label>
            </div>

            <div class="mt-10 flex items-center justify-end">
                <x-primary-button class="text-white">
                    {{ __("Lanjutkan") }}
                </x-primary-button>
            </div>
        </form>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <span>
                Udah punya akun?
                <a href="{{ route("login") }}" class="font-bold text-blue-600">
                    Login disini
                </a>
            </span>
        </div>
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
