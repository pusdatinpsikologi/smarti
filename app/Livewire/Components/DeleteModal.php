<?php

namespace App\Livewire\Components;

use Livewire\Component;

class DeleteModal extends Component
{
    public $title;
    public $message;

    function delete()
    {
        $this->dispatch('delete', $this->title);
    }
    public function render()
    {
        return view('livewire.components.delete-modal');
    }
}
