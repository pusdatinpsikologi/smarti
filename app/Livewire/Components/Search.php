<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Search extends Component
{
    public $searchInput;
    function search()
    {
        $this->dispatch('searchUpdates', $this->searchInput);
    }
    public function render()
    {
        return view('livewire.components.search');
    }
}
