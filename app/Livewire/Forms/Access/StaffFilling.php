<?php

namespace App\Livewire\Forms\Access;

use Livewire\Attributes\Validate;
use Livewire\Form;

class StaffFilling extends Form
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $email;

    #[Validate('required|string|max:255')]
    public string $position;

    #[Validate('required|string|email')]
    public string $role;

    #[Validate('required|string|max:255')]
    public string $level = '';

    public string $major = '';

    public string $gender = '';

    public string $birthdate = '';

    public string $birthplace = '';

    public string $province = '';

    public string $city = '';

    public string $address = '';
}
