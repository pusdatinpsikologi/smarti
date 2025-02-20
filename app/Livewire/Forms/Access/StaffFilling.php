<?php

namespace App\Livewire\Forms\Access;

use Livewire\Attributes\Validate;
use Livewire\Form;

class StaffFilling extends Form
{
    #[Validate]
    public string $name = '';

    #[Validate('required|string|email|unique:users,email')]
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

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'occupation' => 'required|string|max:255',
            'role' => 'required|string',
            'gender' => 'required|string',
        ];
    }

    protected function messages()
    {
        return [
            'name.required' => 'Silahkan isi',
            'email.required' => 'Silahkan isi',
            'email.email' => 'Silahkan isi alamat email yang valid',
            'email.unique' => 'Email sudah digunakan, silahkan gunakan email yang berbeda',
            'occupation.required' => 'Silahkan isi',
            'role.required' => 'Silahkan isi',
            'gender.required' => 'Silahkan isi',
        ];
    }
}
