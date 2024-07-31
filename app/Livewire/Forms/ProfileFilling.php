<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class ProfileFilling extends Form
{
    // step 1
    public string $birthplace = '';

    public string $birthdate;
    public string $gender = 'pria';

    public string $education = 'sarjana';
    public string $major = '';

    public string $address = '';

    public string $province = 'jabar';
    public string $city = 'depok';

    // step 2
    public string $phone_number = '';
    public string $nik = '';
}
