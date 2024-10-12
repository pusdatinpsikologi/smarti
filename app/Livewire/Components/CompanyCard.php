<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class CompanyCard extends Component
{
    #[Reactive]
    public $list_of_companies = [];

    public function redirectToDetailCompanyPage($id)
    {
        $this->dispatch('move to detail company page', $id);
    }

    public function render()
    {
        return view('livewire.components.company-card');
    }
}
