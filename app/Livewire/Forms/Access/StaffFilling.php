<?php

namespace App\Livewire\Forms\Access;

use Livewire\Attributes\Validate;
use Livewire\Form;

class StaffFilling extends Form
{
    #[Validate]
    public string $name = '';

    #[Validate]
    public string $email = '';

    #[Validate]
    public string $occupation = '';

    #[Validate]
    public string $role = '';

    public ?string $education = '';

    public ?string $major = '';

    #[Validate]
    public ?string $gender = '';

    public ?string $birthdate = '';

    public ?string $birthplace = '';

    public ?string $province = '';

    public ?string $city = '';

    public ?string $address = '';
}
