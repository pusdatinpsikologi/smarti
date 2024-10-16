<?php

namespace App\Livewire\Forms\Access;

use Livewire\Attributes\Validate;
use Livewire\Form;

class StaffFilling extends Form
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $email = '';

    #[Validate('required|string|max:255')]
    public string $occupation = '';

    #[Validate('required|string|email')]
    public string $role = '';

    #[Validate('required|string|max:255')]
    public string $level = '';

    #[Validate('required|string|max:255')]
    public string $major = '';

    #[Validate('required|string|max:255')]
    public string $gender = '';

    #[Validate('required|string|max:255')]
    public string $birthdate = '';

    #[Validate('required|string|max:255')]
    public string $birthplace = '';

    #[Validate('required|string|max:255')]
    public string $province = '';

    #[Validate('required|string|max:255')]
    public string $city = '';

    #[Validate('required|string|max:255')]
    public string $address = '';
}
