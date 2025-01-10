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

    public function getInstructionByQuestionType($type = null, $query_params = null)
    {
        $question_category_query = QuestionCategory::where('type', $type)
            ->when($query_params, function ($query) use ($query_params) {
                return $query->whereLike('instruction_title', '%' . $query_params . '%');
            })
            ->get();

        $list_of_instruction = $question_category_query
            ->transform(
                fn($question_category) => (object) [
                    'id' => $question_category->app_id,
                    'title' => $question_category->instruction_title,
                    'description' => $question_category->instruction_description,
                    'sample_question_description' => $question_category->sample_question_description,
                    'sample_question_attachment' => $question_category->sample_question_attachment,
                    'sample_question_choices' => $question_category->sample_question_choices,
                    'sample_question_literature_title' => $question_category->sample_question_literature_title,
                    'sample_question_literature_content' => $question_category->sample_question_literature_content,
                ]
            )
            ->all();

        return $list_of_instruction;
    }
}
