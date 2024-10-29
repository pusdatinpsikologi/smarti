<?php

namespace App\Livewire\Components;

use Livewire\Component;

class MultipleChoiceReadingQuestion extends Component
{
    public $image;
    public $isAddingQuestions = true;
    public $selectedQuestionType = 'Gambar';

    public function render()
    {
        return view('livewire.components.multiple-choice-reading-question');
    }
}
