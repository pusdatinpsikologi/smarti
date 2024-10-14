<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class NewCompany extends Form
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $sector;

    #[Validate('required|string|max:255')]
    public string $pic_name;

    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string|max:255')]
    public string $occupation = '';

    public string $thumbnail = '';
}
