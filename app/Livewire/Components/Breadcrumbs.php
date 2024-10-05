<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Breadcrumbs extends Component
{
    public array $breadcrumbs;

    public function backToPreviousPage()
    {
        $this->dispatch('back to previous page');
    }

    public function render()
    {
        return view('livewire.components.breadcrumbs');
    }
}
