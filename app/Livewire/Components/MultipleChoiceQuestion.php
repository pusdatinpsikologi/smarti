<?php

namespace App\Livewire\Components;

use Livewire\Component;

class MultipleChoiceQuestion extends Component
{
    public $inputs = [];
    public $uniqueId = 0;

    public function mount()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
        ];
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function checkInput()
    {
        dd($this->inputs);
    }

    public function render()
    {
        return view('livewire.components.multiple-choice-question');
    }
}
