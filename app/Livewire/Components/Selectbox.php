<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class Selectbox extends Component
{
    public $data_source;

    #[Reactive]
    public $disabled;

    #[Reactive]
    public $selected_option;

    public string $selectbox_id;

    public function setOption($option_name)
    {
        $this->dispatch('option name changed', $option_name . ' ' . $this->selectbox_id);
    }

    public function render()
    {
        return view('livewire.components.selectbox');
    }
}
