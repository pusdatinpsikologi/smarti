<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Search extends Component
{
    public $query = '';
    public $placeholder = '';

    function search()
    {
        $this->dispatch('search something', $this->query);
    }

    public function render()
    {
        return view('livewire.components.search');
    }
}
