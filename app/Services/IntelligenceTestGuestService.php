<?php

namespace App\Services;

use App\Models\IntelligenceTest\InductionNorm;
use App\Models\IntelligenceTest\IntelligenceCategory;
use App\Models\IntelligenceTest\PerceptualSpeedNorm;
use App\Models\IntelligenceTest\QuantitativeNorm;
use App\Models\IntelligenceTest\ReadingComprehensionNorm;
use App\Models\IntelligenceTest\VisualizationNorm;
use App\Models\IntelligenceTest\WorkingMemoryNorm;
use App\Models\IntelligenceTestResult;
use App\Models\ParticipantPurchasedTest;
use DateTime;

class IntelligenceTestGuestService
{
    protected $userService;
    protected $myTestServices;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->userService = new UserService();
        $this->myTestServices = new MyTestServices();
    }

    public function getReadingComprehensionScore(int $correctAnswersCount, $birthdate)
    {
        $userAge = $this->userService->getParticipantAge($birthdate);
        $readingComprehensionNorms = ReadingComprehensionNorm::query();

        $reading_comprhe_norms = $readingComprehensionNorms
            ->where('age', $userAge)
            ->where('raw', $correctAnswersCount)
            ->first();

        $score = round((float) $reading_comprhe_norms->scores);
        $standard_error = (float) $reading_comprhe_norms->std_error;

        return (object) [
            'score' => $score,
            'standard_error' => $standard_error,
        ];
    }

    public function getWorkingMemoryScore(int $correctAnswersCount, $birthdate)
    {
        $userAge = $this->userService->getParticipantAge($birthdate);
        $workingMemoryNorms = WorkingMemoryNorm::query();

        $work_memory_norms = $workingMemoryNorms->where('age', $userAge)->where('raw', $correctAnswersCount)->first();

        $score = round((float) $work_memory_norms->scores);
        $standard_error = (float) $work_memory_norms->std_error;

        return (object) [
            'score' => $score,
            'standard_error' => $standard_error,
        ];
    }

    public function getQuantitativeScore(int $correctAnswersCount, $birthdate)
    {
        $userAge = $this->userService->getParticipantAge($birthdate);
        $quantitativeNorms = QuantitativeNorm::query();

        $quantitative_norms = $quantitativeNorms->where('age', $userAge)->where('raw', $correctAnswersCount)->first();

        $score = round((float) $quantitative_norms->scores);
        $standard_error = (float) $quantitative_norms->std_error;

        return (object) [
            'score' => $score,
            'standard_error' => $standard_error,
        ];
    }

    public function getInductionScore(int $correctAnswersCount, $birthdate)
    {
        $userAge = $this->userService->getParticipantAge($birthdate);
        $inductionNorms = InductionNorm::query();

        $induction_norms = $inductionNorms->where('age', $userAge)->where('raw', $correctAnswersCount)->first();

        $score = round((float) $induction_norms->scores);
        $standard_error = (float) $induction_norms->std_error;

        return (object) [
            'score' => $score,
            'standard_error' => $standard_error,
        ];
    }

    public function getVisualizationScore(int $correctAnswersCount, $birthdate): object
    {
        $userAge = $this->userService->getParticipantAge($birthdate);
        $visualizationNorms = VisualizationNorm::query();

        $visual_norms = $visualizationNorms->where('age', $userAge)->where('raw', $correctAnswersCount)->first();

        $score = round((float) $visual_norms->scores);
        $standard_error = (float) $visual_norms->std_error;

        return (object) [
            'score' => $score,
            'standard_error' => $standard_error,
        ];
    }

    public function getPerceptualSpeedScore(int $correctAnswersCount, $birthdate): object
    {
        $userAge = $this->userService->getParticipantAge($birthdate);
        $perceptualSpeedNorms = PerceptualSpeedNorm::query();

        $perceptual_norms = $perceptualSpeedNorms->where('age', $userAge)->where('raw', $correctAnswersCount)->first();

        $score = round((float) $perceptual_norms->scores);
        $standard_error = (float) $perceptual_norms->std_error;

        return (object) [
            'score' => $score,
            'standard_error' => $standard_error,
        ];
    }

    public function answerTheQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        array|string|null $userAnswer
    ) {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));
            if ($questionKey !== false) {
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $userAnswer;
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );


        return $purchased_test;
    }

    public function setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption)
    {
        if (!$isLastSubtest) {
            $purchased_test->save();

            return 'Move to next Subtest';
        }

        if ($isLastSubtest) {
            if ($is_interruption) {
                $purchased_test->is_interruption = true;
            }
            $purchased_test->status = 'done';
            $purchased_test->actual_end_date = new DateTime('now');
            $purchased_test->save();

            if ($isAllSubtestComplete) {
                $all_subtest_scores = array_sum(array_column($subtests, 'totalScore'));
                $final_score = round($all_subtest_scores / 6);
                $this->createIntelligenceTestResult($purchased_test, $final_score);
            }

            if (!$isAllSubtestComplete) {
                $this->createIntelligenceTestResult($purchased_test, 0);
            }

            return 'Final score added!';
        }
    }

    public function calculateSubtestScore(string $purchasedTestId, string $subtestId, $isLastSubtest, $isAllSubtestComplete, $is_interruption = false)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $correctAnswersCount = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['answer'], $question['choices']['userAnswer'])) {
                    // jawaban user bisa single atau multiple

                    // ini multiple
                    if (is_array($question['choices']['userAnswer'])) {
                        $userAnswer = array_map('strtolower', $question['choices']['userAnswer']);

                        if (is_array($question['choices']['answer'])) {
                            $all_answer_is_same = empty(array_diff($question['choices']['answer'], $userAnswer));

                            if ($all_answer_is_same) {
                                $correctAnswersCount++;
                            }
                        }

                        if (!is_array($question['choices']['answer'])) {
                            if (in_array(strtolower($question['choices']['answer']), $userAnswer)) {
                                $correctAnswersCount++;
                            }
                        }
                    }

                    // ini single
                    if (is_string($question['choices']['userAnswer'])) {
                        $userAnswer = strtolower($question['choices']['userAnswer']);
                        if (strtolower($question['choices']['answer']) == $userAnswer) {
                            $correctAnswersCount++;
                        }
                    }
                }
            }
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Reading Comprehension') {
            $reading_compre = $this->getReadingComprehensionScore($correctAnswersCount, $purchased_test->participant->birthdate);
            $subtests[$subtestKey]['totalScore'] = $reading_compre->score;
            $subtests[$subtestKey]['std_error'] = $reading_compre->standard_error;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            return $this->setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Working Memory') {
            $working_memory = $this->getWorkingMemoryScore($correctAnswersCount, $purchased_test->participant->birthdate);
            $subtests[$subtestKey]['totalScore'] = $working_memory->score;
            $subtests[$subtestKey]['std_error'] = $working_memory->standard_error;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            return $this->setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Quantitative') {
            $quantitative = $this->getQuantitativeScore($correctAnswersCount, $purchased_test->participant->birthdate);
            $subtests[$subtestKey]['totalScore'] = $quantitative->score;
            $subtests[$subtestKey]['std_error'] = $quantitative->standard_error;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            return $this->setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Induction') {
            $induction = $this->getInductionScore($correctAnswersCount, $purchased_test->participant->birthdate);
            $subtests[$subtestKey]['totalScore'] = $induction->score;
            $subtests[$subtestKey]['std_error'] = $induction->standard_error;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            return $this->setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Visualization') {
            $visualization = $this->getVisualizationScore($correctAnswersCount, $purchased_test->participant->birthdate);
            $subtests[$subtestKey]['totalScore'] = $visualization->score;
            $subtests[$subtestKey]['std_error'] = $visualization->standard_error;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            return $this->setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption);
        }

        if ($subtests[$subtestKey]['measuring_instrument'] === 'Perceptual Speed') {
            $perceptual_speed = $this->getPerceptualSpeedScore($correctAnswersCount, $purchased_test->participant->birthdate);
            $subtests[$subtestKey]['totalScore'] = $perceptual_speed->score;
            $subtests[$subtestKey]['std_error'] = $perceptual_speed->standard_error;
            $subtests[$subtestKey]['isComplete'] = true;

            $purchased_test->subtests = array_values($subtests);
            $purchased_test->updated_at = new DateTime('now');
            return $this->setFinalScore($purchased_test, $subtests, $isLastSubtest, $isAllSubtestComplete, $is_interruption);
        }
    }

    public function createIntelligenceTestResult($purchased_test, $total_score)
    {
        $participant_test_name = $purchased_test->participant->name;
        $purchased_test_user_id = $purchased_test->id;
        $intelligence_categories = $this->getIntelligenceCategories($total_score);

        $new_intelligence_test_result = IntelligenceTestResult::query()->create([
            'total_score' => $total_score,
            'interpretation' => $intelligence_categories,
            'created_by' => $participant_test_name,
        ]);

        $new_intelligence_test_result->participantPurchasedTest()->associate($purchased_test_user_id);
        $new_intelligence_test_result->save();

        return $new_intelligence_test_result;
    }

    public function getIntelligenceCategories(int $final_score)
    {
        $intelligence_categories_query = IntelligenceCategory::all()->all();
        $intelligence_categories = '';

        foreach ($intelligence_categories_query as $value) {
            if ($value->min_score <= $final_score && $value->max_score >= $final_score) {
                $intelligence_categories = $value->category;
                break;
            }
        }
        return $intelligence_categories;
    }
}
