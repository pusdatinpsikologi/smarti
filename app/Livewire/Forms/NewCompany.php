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

    #[Validate('required|string|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|string|max:255')]
    public string $occupation = '';

    public string $thumbnail = '';

    protected function messages()
    {
        return [
            'name.required' => 'Silahkan isi',
            'email.required' => 'Silahkan isi',
            'email.email' => 'Silahkan isi alamat email yang valid',
            'email.unique' => 'Email sudah digunakan, silahkan gunakan email yang berbeda',
            'occupation.required' => 'Silahkan isi',
            'pic_name.required' => 'Silahkan isi',
            'sector.required' => 'Silahkan isi',
        ];
    }
}
