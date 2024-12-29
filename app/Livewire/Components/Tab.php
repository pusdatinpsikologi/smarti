<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Reactive;

class Tab extends Component
{
    #[Reactive]
    public $tabSelected;

    #[Reactive]
    public $tab;

    public function changeTab($tab)
    {
        $this->dispatch('changeTab', $tab);
    }

    public function tabChecker($condition, $returnValue, $default = '')
    {
        if ($this->tabSelected == $condition) {
            return $returnValue;
        }
        return $default;
    }

    public function render()
    {
        return view('livewire.components.tab');
    }
}
