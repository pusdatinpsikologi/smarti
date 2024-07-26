<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class ProfileFilling extends Form
{
    // step 1
    public string $birthplace = '';

    public string $birthdate;
    public string $gender = 'Pria';

    public string $education = '';
    public string $major = '';

    public string $address = '';

    public string $province = '';
    public string $city = '';

    // step 2
    public string $phone_number = '';
    public string $nik = '';
    public string $id_card = '';
}
