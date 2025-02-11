<?php

namespace App\Livewire\Components;

use Livewire\Component;

class ConfirmationModal extends Component
{
    public $message;
    public $data;

    public $showExitButton = true;

    public $positive_confirm_text = 'Ya';
    public $negative_confirm_text = 'Batal';

    function confirm($close)
    {
        $this->dispatch('confirm', $close, $this->data);
    }

    public function render()
    {
        return view('livewire.components.confirmation-modal');
    }
}
