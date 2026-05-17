<?php

namespace App\Livewire\Components;

use Livewire\Component;

class DeleteModal extends Component
{
    public $title;
    public $message;
    public ?string $isproject = null;
    public $data;

    function delete($close)
    {
        $this->dispatch('delete', $this->title, $this->data, $close);
    }

    public function render()
    {
        return view('livewire.components.delete-modal');
    }
}
