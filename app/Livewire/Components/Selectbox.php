<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class Selectbox extends Component
{
    #[Reactive]
    public $data_source;

    #[Reactive]
    public $disabled;

    public bool $isUseIcon = false;

    #[Reactive]
    public $selected_option;

    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->dispatch('option name changed', $option_name, $option_id, $selectbox_id);
    }

    public function render()
    {
        return view('livewire.components.selectbox');
    }
}
