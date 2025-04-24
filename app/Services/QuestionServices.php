<?php

namespace App\Services;

use App\DTO\Questions\CreateEssay;
use App\DTO\Questions\CreateLikertScale;
use App\DTO\Questions\CreateMostLeast;
use App\DTO\Questions\CreateMultipick;
use App\DTO\Questions\CreateMultipleChoice;
use App\DTO\Questions\CreateMultipleChoiceReading;
use App\DTO\Questions\UpdateEssay;
use App\DTO\Questions\UpdateLikertScale;
use App\DTO\Questions\UpdateMostLeast;
use App\DTO\Questions\UpdateMultipick;
use App\DTO\Questions\UpdateMultipleChoice;
use App\DTO\Questions\UpdateMultipleChoiceReading;
use App\Enums\QuestionLevel;
use App\Models\Dimension;
use App\Services\RandomizeService;
use App\Models\Question;
use App\Models\Literature;
use App\Models\Scale;
use Illuminate\Support\Facades\Auth;

class QuestionServices
{
    private $randomizeService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
    }

    public function getQuestionDescription($question)
    {
        if (str_contains($question->code, 'LS')) {
            if ($question->settings !== null && $question->is_use_category) {
                return $question->settings[0]['level_one_questions'];
            }

            return $question->settings[0]['level_description'][1]['name'];
        }
        return $question->description;
    }

    public function getAllQuestions($page, $offset, $query_params = null, $question_type = null): object
    {
        $list_of_question_query = Question::with('questionCategories')
            ->when($query_params, function ($query) use ($query_params) {
                $query
                    ->whereLike('code', '%' . $query_params . '%')
                    ->orWhereLike('description', '%' . $query_params . '%');
            })
            ->when($question_type, function ($query) use ($question_type) {
                $query->whereHas('questionCategories', function ($query) use ($question_type) {
                    $query->where('type', $question_type);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);

        $question_metadata = collect($list_of_question_query->items())
            ->transform(
                fn($question) => (object) [
                    'id' => $question->app_id,
                    'code' => $question->code,
                    'description' => $this->getQuestionDescription($question),
                    'type' => $question->questionCategories->type ?? $question->type,
                    'level' => $question->level,
                ]
            )
            ->all();

        $list_of_question = (object) [
            'questions' => $question_metadata,
            'item_per_page' => $list_of_question_query->perPage(),
            'current_page' => $list_of_question_query->currentPage(),
            'last_page' => $list_of_question_query->lastPage(),
            'total_question' => $list_of_question_query->total(),
            'previous_page_url' => $list_of_question_query->previousPageUrl(),
            'next_page_url' => $list_of_question_query->nextPageUrl(),
        ];

        return $list_of_question;
    }

    public function getQuestionByCategory($type = null, $query_params = null): array
    {
        $question_category_query = Question::with(['questionCategories', 'literatures'])
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query
                    ->whereLike('code', '%' . $query_params . '%');
            })
            ->get();

        $list_of_question = $question_category_query
            ->transform(
                fn($question) => (object) [
                    'id' => $question->app_id,
                    'code' => $question->code,
                    'level' => $question->level,
                    'attachment' => $question->attachment,
                    'description' => $this->getQuestionDescription($question),
                    'choices' => $question->choices,
                    'literature_title' => str_contains($question->code, 'MC') ? $question->literatures->title : null,
                    'literature_content' => str_contains($question->code, 'MC')
                        ? $question->literatures->content
                        : null,
                    'isSelected' => false,
                    'type' => $question->type,
                ]
            )
            ->all();

        return $list_of_question;
    }

    public function generateQuestionCode($questionType): string
    {
        $prefix = null;
        switch ($questionType) {
            case 'Pilihan Ganda':
                $prefix = 'MI';
                break;
            case 'Pilihan Ganda Bacaan':
                $prefix = 'MC';
                break;
            case 'Essay':
                $prefix = 'ES';
                break;
            case 'Most-Least':
                $prefix = 'ML';
                break;
            case 'Skala Likert':
                $prefix = 'LS';
                break;
            case 'Multi Pick':
                $prefix = 'MP';
                break;
            default:
                $prefix = 'MI';
                break;
        }

        $latest_code = Question::query()
            ->whereLike('code', '%' . $prefix . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 2);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }

        return $prefix . $incremental_number;
    }

    public function getQuestionLevel($level)
    {
        if ($level === 'Mudah') {
            return QuestionLevel::EASY;
        }
        if ($level === 'Sedang') {
            return QuestionLevel::MEDIUM;
        }
        if ($level === 'Sulit') {
            return QuestionLevel::HARD;
        }
    }

    public function getListOfDimension($is_use_category = true, $with_scale = true): array
    {
        $all_dimensions_query = Dimension::with('scales')
            ->where('is_use_category', $is_use_category)
            ->get();

        $filtered_dimensions = $all_dimensions_query->filter(
            function ($item) use ($with_scale) {
                if ($with_scale) {
                    return $item->scales->isNotEmpty();
                }
                return $item->scales->isEmpty();
            }
        )->values();

        $all_dimensions = $filtered_dimensions
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'name' => $item->name,
                ];
            })
            ->all();

        return $all_dimensions;
    }

    public function getListOfScales($dimension = null): array
    {
        $all_scales_query = Scale::with('dimension')
            ->whereHas('dimension', function ($query) use ($dimension) {
                $query->where('name', $dimension);
            })
            ->get();

        $all_scales = $all_scales_query
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'name' => $item->name,
                    'code' => $item->code,
                ];
            })
            ->all();

        return $all_scales;
    }

    public function getListOfScalesWithoutDimension(): array
    {
        $all_scales_query = Scale::whereNull('dimension_id')
            ->get();

        $all_scales = $all_scales_query
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'name' => $item->name,
                    'code' => $item->code,
                ];
            })
            ->all();

        return $all_scales;
    }

    public function getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix): object
    {
        $questions = Question::query()->get()->all();
        $all_category = [];
        $all_scales = [];

        [$all_category, $all_scales] = collect($questions)->reduce(function ($carry, $question) use ($category_prefix, $scale_prefix) {
            [$all_category, $all_scales] = $carry;

            collect($question->choices->items)->each(function ($item) use (&$all_category, &$all_scales, $category_prefix, $scale_prefix) {
                if (isset($item->item_code)) {
                    if (str_contains($item->item_code, $category_prefix)) {
                        $all_category[] = $item->item_code;
                    }
                    if (
                        strlen($category_prefix) === 1 &&
                        substr($item->item_code, -1) === 'L' && str_contains($item->item_code, $scale_prefix)
                    ) {
                        $all_scales[] = $item->item_code;
                    }
                    if (
                        strlen($category_prefix) === 2 &&
                        str_contains($item->item_code, $category_prefix) &&
                        str_contains($item->item_code, $scale_prefix)
                    ) {
                        $all_scales[] = $item->item_code;
                    }
                }
            });

            return [$all_category, $all_scales];
        }, [[], []]);

        natsort($all_category);
        natsort($all_scales);

        $latest_category_prefix = end($all_category);
        $latest_scale_prefix = end($all_scales);

        $category_prefix_latest = $this->getTheNumberFromCategoryPrefix($latest_category_prefix);
        $scale_prefix_latest = $this->getTheNumberFromScalePrefix($latest_scale_prefix, $scale_prefix);

        return (object) [
            'category' => $category_prefix_latest,
            'scale' => $scale_prefix_latest,
        ];
    }

    public function getLatestNumberFromMLLSPrefix($code, $item_group, $prefix = null)
    {
        $latest_most_least_question = Question::query()
            ->where('code', 'LIKE', $code)
            ->where('is_use_category', false)
            ->whereJsonContains('choices->item_group', $item_group)
            ->latest('id')
            ->first();

        if ($latest_most_least_question === null) {
            return null;
        }

        $last_item_based_on_prefix = array_filter($latest_most_least_question->choices->items, function ($item) use ($prefix) {
            return str_contains($item->item_code, $prefix);
        });

        if (count($last_item_based_on_prefix) === 0) {
            return null;
        }

        $last_items = end($last_item_based_on_prefix);
        $last_item_explode = explode('_', $last_items->item_code);
        preg_match('/\d+$/', $last_item_explode[0], $last_number);

        return (int) $last_number[0];
    }

    public function getLatestIpsativeActivityPrefix($category_prefix, $scale_prefix)
    {
        $category_prefix_latest = $this->getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix)->category;
        $scale_prefix_latest = $this->getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix)->scale;

        $latest_ipsative_activity_prefix =
            $category_prefix . $category_prefix_latest + 1 . '_' . $scale_prefix . $scale_prefix_latest + 1;

        return $latest_ipsative_activity_prefix;
    }

    public function getLatestNormativeActivityPerceivedPrefix($category_prefix, $scale_prefix)
    {
        $category_prefix_latest = $this->getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix)->category;
        $scale_prefix_latest = $this->getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix)->scale;

        $latest_normative_activity_perceived_prefix =
            $category_prefix . $category_prefix_latest + 1 . '_' . $scale_prefix . $scale_prefix_latest + 1 . '_L';

        return $latest_normative_activity_perceived_prefix;
    }

    public function getLatestNormativeOccupationPrefix($category_prefix, $scale_prefix)
    {
        $category_prefix_latest = $this->getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix)->category;
        $scale_prefix_latest = $this->getLatestCategoryAndScalePrefix($category_prefix, $scale_prefix)->scale;

        $latest_normative_occupation_prefix =
            $category_prefix . $category_prefix_latest + 1 . '_' . $scale_prefix . $scale_prefix_latest + 1;

        return $latest_normative_occupation_prefix;
    }

    public function getTheNumberFromCategoryPrefix($item_code)
    {
        $category_prefix = substr($item_code, 2, 2);
        return $category_prefix;
    }

    public function getTheNumberFromScalePrefix($item_code, $scale)
    {
        $scale_prefix_position = strpos($item_code, $scale);
        $scale_prefix = substr($item_code, $scale_prefix_position + 2);

        if (strlen($scale_prefix) > 1) {
            $scale_prefix = substr($scale_prefix, 0, 1);
            return $scale_prefix;
        }

        return $scale_prefix;
    }

    public function createMultipleChoiceQuestion(CreateMultipleChoice $formData): Question
    {
        $mapped_choices = array_map(function ($item) use ($formData) {
            return (object) [
                'id' => $this->randomizeService->setCuid2(15),
                'text' => $formData->choiceType === 'Gambar' ? null : $item->text,
                'image_url' => $formData->choiceType === 'Teks' ? null : $item->image,
                'checked' => $item->checked,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'answer' => implode(
                ', ',
                array_reduce(
                    $mapped_choices,
                    function ($carry, $item) {
                        if ($item->checked) {
                            $carry[] = $item->text;
                        }
                        return $carry;
                    },
                    []
                )
            ),
        ];

        $new_multiple_choice_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'level' => $this->getQuestionLevel($formData->questionLevel),
            'description' => $formData->description,
            'attachment' => $formData->attachment,
            'choices' => $choices,
            'section' => '',
            'type' => 'Pilihan Ganda'
        ]);

        return $new_multiple_choice_question;
    }

    public function getImageURL($item)
    {
        if ($item->image_url === '' && $item->existing_image !== '') {
            return $item->existing_image;
        }

        if (
            ($item->image_url !== '' && $item->existing_image === '') ||
            ($item->image_url !== '' && $item->existing_image !== '')
        ) {
            return $item->image_url;
        }

        return null;
    }

    public function updateMultipleChoiceQuestion(UpdateMultipleChoice $formData): Question
    {
        $administrator_name = Auth::user()->name;
        $mapped_choices = array_map(function ($item) {
            return (object) [
                'id' => gettype($item->id) !== 'string' ? $this->randomizeService->setCuid2(15) : $item->id,
                'text' => $item->text === '' ? null : $item->text,
                'image_url' => $this->getImageURL($item),
                'checked' => $item->checked,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'answer' => implode(
                ', ',
                array_reduce(
                    $mapped_choices,
                    function ($carry, $item) {
                        if ($item->checked) {
                            $carry[] = $item->text;
                        }
                        return $carry;
                    },
                    []
                )
            ),
        ];

        $selected_question = Question::whereCuid($formData->questionId)->first();
        $selected_question->level = $this->getQuestionLevel($formData->questionLevel);
        $selected_question->description = $formData->description;
        $selected_question->attachment = $formData->attachment;
        $selected_question->choices = $choices;
        $selected_question->updated_by = $administrator_name;
        $selected_question->save();

        return $selected_question;
    }

    public function deleteQuestionById($questionId): int
    {
        $deleted_question = Question::whereCuid($questionId)->delete();
        return $deleted_question;
    }

    public function generateLiteratureCode(): string
    {
        $latest_code = Literature::query()
            ->whereLike('code', '%' . 'PR' . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 2);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }
        return 'PR' . $incremental_number;
    }

    public function createMultipleChoiceReadingQuestion(CreateMultipleChoiceReading $formData)
    {
        $new_literature = Literature::query()->create([
            'code' => $this->generateLiteratureCode(),
            'title' => $formData->literature_title,
            'content' => $formData->literature_content,
        ]);

        foreach ($formData->questions as $question) {
            $mapped_choices = array_map(function ($item) {
                return (object) [
                    'id' => $this->randomizeService->setCuid2(15),
                    'text' => $item->text,
                    'image_url' => null,
                    'checked' => $item->checked,
                ];
            }, $question->inputs);

            $choices = (object) [
                'items' => $mapped_choices,
                'answer' => implode(
                    ', ',
                    array_reduce(
                        $mapped_choices,
                        function ($carry, $item) {
                            if ($item->checked) {
                                $carry[] = $item->text;
                            }
                            return $carry;
                        },
                        []
                    )
                ),
            ];

            $new_multiple_choice_question = Question::query()->create([
                'code' => $this->generateQuestionCode($formData->questionType),
                'level' => $this->getQuestionLevel($question->level),
                'description' => $question->content,
                'attachment' => null,
                'choices' => $choices,
                'section' => '',
                'type' => 'Pilihan Ganda Bacaan'
            ]);

            $new_multiple_choice_question->literatures()->associate($new_literature);
            $new_multiple_choice_question->save();
        }

        return $new_literature;
    }

    public function updateMultipleChoiceReadingQuestion(UpdateMultipleChoiceReading $formData)
    {
        $question_query = Question::with('literatures')
            ->where('app_id', $formData->questionId)
            ->first();

        $new_literature = Literature::find($question_query->literatures->id);
        $new_literature->title = $formData->literature_title;
        $new_literature->content = $formData->literature_content;
        $new_literature->save();

        $mapped_choices = array_map(function ($item) {
            return (object) [
                'id' => gettype($item->id) !== 'string' ? $this->randomizeService->setCuid2(15) : $item->id,
                'text' => $item->text,
                'image_url' => null,
                'checked' => $item->checked,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'answer' => implode(
                ', ',
                array_reduce(
                    $mapped_choices,
                    function ($carry, $item) {
                        if ($item->checked) {
                            $carry[] = $item->text;
                        }
                        return $carry;
                    },
                    []
                )
            ),
        ];

        $question_query->level = $this->getQuestionLevel($formData->questionLevel);
        $question_query->description = $formData->description;
        $question_query->attachment = $formData->attachment;
        $question_query->choices = $choices;
        $question_query->save();

        return $new_literature;
    }

    public function createEssayQuestion(CreateEssay $formData): Question
    {
        $number_of_key_answers = count($formData->choices);

        $single_answer = $formData->choices[0]->text;

        $multiple_key_answer = array_map(function ($item) {
            return $item->text;
        }, $formData->choices);

        $choices = (object) [
            'items' => null,
            'answer' => $number_of_key_answers === 1 ? $single_answer : $multiple_key_answer,
        ];

        $new_essay_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'level' => $this->getQuestionLevel($formData->questionLevel),
            'description' => $formData->description,
            'choices' => $choices,
            'section' => '',
            'type' => 'Essay'
        ]);

        return $new_essay_question;
    }

    public function updateEssayQuestion(UpdateEssay $formData): Question
    {
        $number_of_key_answers = count($formData->choices);

        $single_answer = $formData->choices[0]->text;

        $multiple_key_answer = array_map(function ($item) {
            return $item->text;
        }, $formData->choices);

        $choices = (object) [
            'items' => null,
            'answer' => $number_of_key_answers === 1 ? $single_answer : $multiple_key_answer,
        ];

        $selected_question = Question::whereCuid($formData->questionId)->first();
        $selected_question->level = $this->getQuestionLevel($formData->questionLevel);
        $selected_question->description = $formData->description;
        $selected_question->choices = $choices;
        $selected_question->save();

        return $selected_question;
    }


    function getDescription($formData)
    {
        if ($formData->description !== null) {
            return $formData->description;
        }

        return '<p>Pilih <strong>satu</strong> aktivitas yang paling disukai dan <strong>satu</strong> aktivitas yang paling tidak disukai</p>';
    }

    public function createMostLeastQuestion(CreateMostLeast $formData): Question
    {
        $mapped_choices = array_map(function ($item) {
            return (object) [
                'id' => $this->randomizeService->setCuid2(15),
                'text' => $item->item_name,
                'item_code' => $item->item_code,
                'dimension' => $item->dimension,
                'scale' => $item->scale,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'item_group' => $formData->itemGroup,
        ];

        $new_mostleast_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'choices' => $choices,
            'description' => $this->getDescription($formData),
            'type' => 'Most-Least',
            'settings' => $formData->settings,
            'is_use_category' => $formData->isUseCategory,
        ]);

        return $new_mostleast_question;
    }

    public function updateMostLeastQuestion(UpdateMostLeast $formData): Question
    {
        $mapped_choices = array_map(function ($item) {
            return (object) [
                'id' => gettype($item->id) !== 'string' ? $this->randomizeService->setCuid2(15) : $item->id,
                'text' => $item->item_name,
                'item_code' => $item->item_code,
                'dimension' => $item->dimension,
                'scale' => $item->scale,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'item_group' => $formData->itemGroup,
        ];

        $selected_question = Question::whereCuid($formData->questionId)->first();
        $selected_question->choices = $choices;
        $selected_question->description = $this->getDescription($formData);
        $selected_question->settings = $formData->settings;
        $selected_question->save();

        return $selected_question;
    }

    public function createLikertScaleQuestion(CreateLikertScale $formData): Question
    {
        $mapped_choices = array_map(function ($item) {
            return (object) [
                'id' => $this->randomizeService->setCuid2(15),
                'text' => $item->item_name,
                'item_code' => $item->item_code,
                'dimension' => $item->dimension,
                'scale' => $item->scale,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'item_group' => $formData->itemGroup,
        ];

        $new_mostleast_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'choices' => $choices,
            'description' => '',
            'settings' => $formData->settings,
            'type' => 'Skala Likert',
            'is_use_category' => $formData->isUseCategory,
        ]);

        return $new_mostleast_question;
    }

    public function updateLikertScaleQuestion(UpdateLikertScale $formData): Question
    {
        $mapped_choices = array_map(function ($item) {
            return (object) [
                'id' => gettype($item->id) !== 'string' ? $this->randomizeService->setCuid2(15) : $item->id,
                'text' => $item->item_name,
                'item_code' => $item->item_code,
                'dimension' => $item->dimension,
                'scale' => $item->scale,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'item_group' => $formData->itemGroup,
        ];

        $selected_question = Question::whereCuid($formData->questionId)->first();
        $selected_question->description = '';
        $selected_question->choices = $choices;
        $selected_question->settings = $formData->settings;
        $selected_question->save();

        return $selected_question;
    }

    public function createMultipickQuestion(CreateMultipick $formData): Question
    {
        $choices = (object) [
            'items' => [
                (object) [
                    'id' => $this->randomizeService->setCuid2(15),
                    'text' => $formData->content,
                    'radio_option' => $formData->radioOptions,
                    'subquestions' => count($formData->subquestion) === 0 ? null : array_map(function ($subquestion) {
                        $subquestion->id = $this->randomizeService->setCuid2(15);
                        $subquestion->options = array_map(function ($option) {
                            $option->id = $this->randomizeService->setCuid2(15);
                            return $option;
                        }, $subquestion->options);

                        return $subquestion;
                    }, $formData->subquestion),
                ]
            ],
        ];

        $new_multipick_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'choices' => $choices,
            'description' => '',
            'type' => 'Multi Pick',
        ]);

        return $new_multipick_question;
    }

    public function updateMultipickQuestion(UpdateMultipick $formData): Question
    {
        $choices = (object) [
            'items' => [
                (object) [
                    'id' => $this->randomizeService->setCuid2(15),
                    'text' => $formData->content,
                    'radio_option' => $formData->radioOptions,
                    'subquestions' => count($formData->subquestion) === 0 ? null : array_map(function ($subquestion) {
                        $subquestion->id = $this->randomizeService->setCuid2(15);
                        $subquestion->options = array_map(function ($option) {
                            $option->id = $this->randomizeService->setCuid2(15);
                            return $option;
                        }, $subquestion->options);

                        return $subquestion;
                    }, $formData->subquestion),
                ]
            ],
        ];

        $selected_multipick_question = Question::whereCuid($formData->question_id)->first();
        $selected_multipick_question->choices = $choices;
        $selected_multipick_question->save();

        return $selected_multipick_question;
    }

    public function getQuestionById($id): object
    {
        $question_query = Question::with(['literatures', 'measuringInstruments'])
            ->whereCuid($id)
            ->first();

        $question_reading = $question_query->literature_id;

        $question = (object) [
            'id' => $question_query->app_id,
            'code' => $question_query->code,
            'level' => $question_query->level,
            'type' => $question_query->questionCategories->type->value ?? $question_query->type,
            'description' => $question_query->description,
            'choices' => $question_query->choices,
            'attachment' => $question_query->attachment,
            'measuring_instruments' => array_map(function ($measuring_instrument) {
                return (object) [
                    'id' => $measuring_instrument->app_id,
                    'name' => $measuring_instrument->name,
                    'code' => $measuring_instrument->code,
                ];
            }, $question_query->measuringInstruments->all()),
            'updated_at' => $question_query->updated_at,
            'updated_by' => $question_query->updated_by,
            'is_use_category' => $question_query->is_use_category,
            'settings' => $question_query->settings,
        ];

        if ($question_reading !== null) {
            $question->literature_title = $question_query->literatures->title;
            $question->literature_content = $question_query->literatures->content;
        }

        if (str_contains($question->code, 'LS')) {
            $question->likert_scale_settings = array_map(function ($item) {
                return (object) [
                    'level' => $item['level'],
                    'level_description' => $item['level_description'],
                    'minimum_scale' => $item['minimum_scale'],
                    'maximum_scale' => $item['maximum_scale'],
                    'scale_on_table' => $item['scale_on_table'],
                    'scale_on_row' => $item['scale_on_row'],
                    'scale_description' => $item['scale_description'],
                ];
            }, $question_query->settings);
        }

        return $question;
    }
}
