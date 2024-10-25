<?php

namespace App\Enums;

enum QuestionType: string
{
    case MULTIPLE_CHOICE_IMAGE = 'multiple choice with image';
    case MULTIPLE_CHOICE_TEXT = 'multiple choice with text';
    case ESSAY = 'fill in the blank';
    case MOST_LEAST = 'most-least';
    case LIKERT_SCALE = 'likert scale';
}
