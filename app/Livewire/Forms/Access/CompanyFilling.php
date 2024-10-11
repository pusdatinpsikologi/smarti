<?php

namespace App\Livewire\Forms\Access;

use Livewire\Form;

class CompanyFilling extends Form
{
    public string $company = '';
    public string $industry = '';
    public string $pic = '';
    public string $email = '';
    public string $position = '';
    public $logo = '';

    public function validated()
    {
        return $this->validate([
            'company' => [/* 'required', 'string', 'max:255' */],
            'industry' => [/* 'required', 'string', 'max:255' */],
            'pic' => [/* 'required', 'string', 'max:255' */],
            'email' => [/* 'required', 'string', 'max:255' */],
            'position' => [/* 'required', 'string', 'max:255' */],
            'logo' => [/* 'required' */],
        ]);
    }
}
