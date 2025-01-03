<?php

namespace App\Livewire\Components;

use Livewire\Component;

class WarningModal extends Component
{
    public $message;

    function warning($close)
    {
        $this->dispatch('warning', $close);
    }

    public function render()
    {
        return view('livewire.components.warning-modal');
    }
}
