<?php

namespace App\Services;

use App\DTO\Subtests\CreateSubtest;
use App\DTO\Subtests\Settings;
use App\Services\QuestionServices;

class SubtestServices
{
    protected $questionServices;

    public function __construct()
    {
        $this->questionServices = new QuestionServices();
    }

    public function initializeSubtest()
    {
        $subtest = new CreateSubtest(
            'tx025cdibmxqq8tdt0to9ssh',
            'Sub Test 1',
            'Reading Comprehension',
            'Intelligence',
            new Settings(10, true)
        );

        return $subtest;
    }

    public function create(CreateSubtest $createSubtest)
    {
        $subtest = collect([
            'id' => $createSubtest->id,
            'name' => $createSubtest->name,
            'measuring_instrument' => $createSubtest->measuring_instrument,
            'component' => $createSubtest->component,
            'settings' => $createSubtest->settings,
        ]);

        return $subtest;
    }

    public function getSubtests(string $id)
    {
        $listOfSubtest = collect([$this->initializeSubtest()]);
        $subtest = $listOfSubtest->filter(function ($item) use ($id) {
            return $item->id === $id;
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
                'status' => 'incomplete',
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
                'questions' => $this->questionServices->getInductionQuestions(),
                'status' => 'incomplete',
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
                'questions' => $this->questionServices->getPerceptualSpeedQuestions(),
                'status' => 'incomplete',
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
                'status' => 'incomplete',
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
                'questions' => $this->questionServices->getVisualizationQuestions(),
                'status' => 'incomplete',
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
                'status' => 'incomplete',
            ],
        ]);

        return $subtestResponse->all();
    }

    public function getAllInterestSubtests(): array
    {
        $subtestResponse = collect([
            (object) [
                'id' => 'diici4v3wjiig045u4mzjig6',
                'order' => 1,
                'name' => 'Sub Test 1',
                'measuring_instrument' => 'Interest and Careers',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getInterestAndCarrersQuestions()[0],
                'status' => 'incomplete',
            ],
            (object) [
                'id' => 'diici4v3wjiig045u4mzjig6',
                'order' => 2,
                'name' => 'Sub Test 2',
                'measuring_instrument' => 'Interest and Careers',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getInterestAndCarrersQuestions()[1],
                'status' => 'incomplete',
            ],
            (object) [
                'id' => 'diici4v3wjiig045u4mzjig6',
                'order' => 3,
                'name' => 'Sub Test 3',
                'measuring_instrument' => 'Interest and Careers',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getInterestAndCarrersQuestions()[2],
                'status' => 'incomplete',
            ],
            (object) [
                'id' => 'diici4v3wjiig045u4mzjig6',
                'order' => 4,
                'name' => 'Sub Test 4',
                'measuring_instrument' => 'Interest and Careers',
                'settings' => (object) [
                    'number_of_questions' => 10,
                    'is_have_time_limit' => true,
                ],
                'questions' => $this->questionServices->getInterestAndCarrersQuestions()[3],
                'status' => 'incomplete',
            ],
        ]);

        dd($subtestResponse);

        return $subtestResponse->all();
    }

    public function getAllSubtestByType(string $type)
    {
        if (str_contains($type, 'Intelegensi')) {
            return $this->getAllIntelligenceSubtests();
        }

        return $this->getAllInterestSubtests();
    }
}
