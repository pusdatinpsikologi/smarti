<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Search extends Component
{
    public $query = ''; // untuk filter list dalam bentuk card
    public $row_query = ''; // untuk filter list dalam bentuk table
    public $placeholder = '';
    public $classContainer = '';
    public $classIcon = '';
    public $classInput = '';

    function search()
    {
        $this->dispatch('search something', $this->query);
    }

    function searchRow()
    {
        $this->dispatch('search  row', $this->row_query);
    }

    public function render()
    {
        return view('livewire.components.search');
    }
}
