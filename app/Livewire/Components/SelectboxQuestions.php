<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Reactive;

class SelectboxQuestions extends Component
{
    #[Reactive]
    public $questionAt;

    #[Reactive]
    public $questions;

    public $isDisabled;

    function selectQuestion(string $order_id)
    {
        $this->dispatch('select question', $order_id);
    }

    public function render()
    {
        return view('livewire.components.selectbox-questions');
    }
}
