<?php

namespace App\Enums;

enum QuestionType: string
{
    case MULTIPLE_CHOICE_IMAGE = 'Pilihan Ganda Bacaan';
    case MULTIPLE_CHOICE_TEXT = 'Pilihan Ganda';
    case ESSAY = 'Essay';
    case MOST_LEAST = 'Most-Least';
    case LIKERT_SCALE = 'Skala Likert';
    case MULTIPICK = 'Multi Pick';
    case MIXED = 'Mix Question';
}
