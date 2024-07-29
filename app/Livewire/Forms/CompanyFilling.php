<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class CompanyFilling extends Form
{
    public string $name = '';
    public string $sector = '';
    public string $occupation = '';

    public function validated()
    {
        return $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:255'],
            'occupation' => ['required', 'string', 'max:255'],
        ]);
    }
}
