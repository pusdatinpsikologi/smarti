<?php

namespace App\Livewire\Components;

use Livewire\Component;

class FilterPage extends Component
{
    public $itemsPerPage;
    public $filter_number;

    public function selectItemPerPage($value)
    {
        $this->dispatch('change page', $value);
    }

    public function render()
    {
        return view('livewire.components.filter-page');
    }
}
