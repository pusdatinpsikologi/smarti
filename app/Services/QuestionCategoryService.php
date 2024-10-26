<?php

namespace App\Services;

use App\Models\QuestionCategory;

class QuestionCategoryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getInstructionByQuestionType($type = null)
    {
        $question_category_query = QuestionCategory::where('type', $type)->get();

        $list_of_instruction = $question_category_query
            ->transform(
                fn($question_category) => (object) [
                    'id' => $question_category->app_id,
                    'title' => $question_category->instruction_title,
                    'description' => $question_category->instruction_description,
                    'sample_question_description' => $question_category->sample_question_description,
                ]
            )
            ->all();

        return $list_of_instruction;
    }
}
