<?php

namespace App\Livewire\Components;

use Livewire\Component;

class PrelineButton extends Component
{
    public $name;
    public $type;

    public function render()
    {
        return view('livewire.components.preline-button');
    }
}
