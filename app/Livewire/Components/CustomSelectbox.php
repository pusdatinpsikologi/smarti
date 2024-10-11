<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class CustomSelectbox extends Component
{
    #[Reactive]
    public $selectedOption;

    public $options;

    public function selectItemPerPage($value)
    {
        $this->dispatch('changeSelectedOption', $value);
    }

    public function render()
    {
        return view('livewire.components.custom-selectbox');
    }
}
