<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class Profile extends Form
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|lowercase|email|max:255')]
    public string $email = '';

    #[Validate('required|string|max:255')]
    public string $phone_number = '';

    #[Validate('required|string|in:pria,wanita')]
    public string $gender = '';

    #[Validate('required|string|max:255')]
    public string $birthplace = '';

    #[Validate('required')]
    public string $birthdate = '';

    #[Validate('nullable')]
    public string $education = '';

    #[Validate('nullable')]
    public string $major = '';

    #[Validate('nullable')]
    public string $address = '';

    #[Validate('nullable|string')]
    public string $province = '';

    #[Validate('nullable')]
    public string $city = '';

    #[Validate('nullable')]
    public string $id_card_photo = '';

    #[Validate('nullable')]
    public string $nik = '';
}
