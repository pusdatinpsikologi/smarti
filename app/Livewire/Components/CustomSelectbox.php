<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class CustomSelectbox extends Component
{
    #[Reactive]
    public $selectedOption;
    public $modalStyle;
    public $is_card_filter;

    public $options;
    public $info = null;

    public function selectItemPerPage($value)
    {
        $this->dispatch('changeSelectedOption', $value, $this->info);
    }

    public function selectItemPerPageForCard($value)
    {
        $this->dispatch('select card amount', $value);
    }

    public function selectItem($item)
    {
        if (!$this->is_card_filter) {
            $this->selectItemPerPage($item);
        } else {
            $this->selectItemPerPageForCard($item);
        }
    }

    public function render()
    {
        // dd($this->options, $this->selectedOption);
        return view('livewire.components.custom-selectbox');
    }
}
