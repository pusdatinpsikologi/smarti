<?php

namespace App\Services\Subtests;

use App\Services\Questions\QuestionServices;

class SubtestServices
{
    private array $subtests;
    protected $questionServices;

    public function __construct()
    {
        $this->questionServices = new QuestionServices();
    }

    public function createSubtests(
        SubtestRequest $subtestRequest
    ): SubtestResponse {
        $item = new SubtestResponse();
        $item->id = '1';
        $item->name = $subtestRequest->name;
        $item->measuring_instrument = $subtestRequest->measuring_instrument;
        $item->component = $subtestRequest->component;

        $this->subtests[] = $item;
        return $item;
    }

    public function getSubtests(string $id): SubtestResponse
    {
        $subtest = collect($this->subtests)->first(function ($item) use ($id) {
            return $item->id == $id;
        });

        return $subtest;
    }

    public function getAllIntelligenceSubtests(): array
    {
        $subtestResponse = collect([
            (object) [
                'id' => 'tx025cdibmxqq8tdt0to9ssh',
                'order' => 1,
                'name' => 'Sub Test 1',
                'measuring_instrument' => 'Reading Comprehension',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getReadingComprehensionQuestions(),
            ],
            (object) [
                'id' => 'd75k2wmvfrfwnk0jppnyvzrt',
                'order' => 2,
                'name' => 'Sub Test 2',
                'measuring_instrument' => 'Induction',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
            ],
            (object) [
                'id' => 'loimslqi64fq6st2q9prmc0c',
                'order' => 3,
                'name' => 'Sub Test 3',
                'measuring_instrument' => 'Perceptual Speed',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
            ],
            (object) [
                'id' => 'tpjijvwujyap0pj824ksq0o6',
                'order' => 4,
                'name' => 'Sub Test 4',
                'measuring_instrument' => 'Quantitative',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getQuantitativeQuestions(),
            ],
            (object) [
                'id' => 'ieyd1rj5gby1kw728xlot3q3',
                'order' => 5,
                'name' => 'Sub Test 5',
                'measuring_instrument' => 'Visualization',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
            ],
            (object) [
                'id' => 'nw0q5m6b6j20rtfosbhu3t0y',
                'order' => 6,
                'name' => 'Sub Test 6',
                'measuring_instrument' => 'Working Memory',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getWorkingMemoryQuestions(),
            ],
        ]);

        return $subtestResponse->all();
    }
}
