<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class CustomSelectbox extends Component
{
    #[Reactive]
    public $selectedOption;

    public $options;
    public $info = null;

    public function selectItemPerPage($value)
    {
        $this->dispatch('changeSelectedOption', $value, $this->info);
    }

    public function render()
    {
        // dd($this->options, $this->selectedOption);
        return view('livewire.components.custom-selectbox');
    }
}
