<?php

namespace App\Livewire\Components;

use Livewire\Component;

class DeleteModal extends Component
{
    public $title;
    public $message;
    public $data;

    function delete($close)
    {
        // dd($this->data);
        $this->dispatch('delete', $this->title, $this->data, $close);
    }
    public function render()
    {
        // dd($this->title, $this->message);
        return view('livewire.components.delete-modal');
    }
}
