<?php

namespace App\Livewire\Components;

use Livewire\Component;

class EssayQuestion extends Component
{
    public $isLockAnswer;

    public function render()
    {
        return view('livewire.components.essay-question');
    }
}
