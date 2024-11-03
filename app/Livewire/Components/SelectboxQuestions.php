<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class SelectBoxQuestions extends Component
{
    #[Reactive]
    public $questionAt;

    public $questions;

    public $isDisabled;

    function selectQuestion(string $order_id)
    {
        $this->dispatch('select question', $order_id);
    }

    function questionHasBeenAnswered($id)
    {
        // $answers = Session::get('answer');

        // if (!empty($answers)) {
        //     $answered_question = array_filter($answers, function ($item) use ($id) {
        //         return $item->questionId == $id;
        //     });

        //     if ($answered_question) {
        //         return true;
        //     }
        // }

        // return false;
    }

    public function render()
    {
        return view('livewire.components.selectbox-questions');
    }
}
