<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Reactive;

class Tab extends Component
{
    #[Reactive]
    public $tabSelected;
    #[Reactive]
    public $arrayTabToCount = [];
    public $tab;
    public $noCounter = false;

    public function render()
    {
        // $this->tabSelected = $this->tab[0]->key;
        return view('livewire.components.tab');
    }

    public function tabChecker($condition, $returnValue, $default = '')
    {
        if ($this->tabSelected == $condition) {
            return $returnValue;
        }
        return $default;
    }
    public function changeTab($tab)
    {
        $this->dispatch('changeTab', $tab);
    }
    public function countArrayByStatus($status)
    {
        if (count($this->arrayTabToCount) == 0) {
            return 0;
        }
        $array = array_filter($this->arrayTabToCount, function ($test) use (
            $status
        ) {
            return $test->status->name == strtoupper($status);
        });
        return count($array);
    }
}
