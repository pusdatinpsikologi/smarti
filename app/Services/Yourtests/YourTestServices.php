<?php

namespace App\Services\YourTests;

use DateTime;
use DateTimeZone;
use IntlDateFormatter;

class TestRequest
{
    public string $id;
    public string $name;
    public string $description;
    public string $start_date;
    public string $end_date;
    public string $shift;
    public string $status;

    public function __construct(
        $id,
        $name,
        $description,
        $start_date,
        $end_date,
        $shift,
        $status
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->shift = $shift;
        $this->status = $status;
    }
}

class TestResponse
{
    public string $id;
    public string $name;
    public string $description;
    public string $start_date;
    public string $end_date;
    public string $shift;
    public string $status;

    public function __construct(
        $id,
        $name,
        $description,
        $start_date,
        $end_date,
        $shift,
        $status
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->shift = $shift;
        $this->status = $status;
    }
}

class YourTestServices
{
    public array $tests = [];
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function createTest(): array
    {
        $locale = 'id_ID';
        $timezone = 'Asia/Bangkok';

        // Create an IntlDateFormatter object for the desired format and locale
        $formatter = new IntlDateFormatter(
            $locale,
            IntlDateFormatter::FULL,
            IntlDateFormatter::FULL,
            $timezone,
            IntlDateFormatter::GREGORIAN,
            'd MMMM yyyy HH:mm'
        );

        $formattedDate = $formatter->format(new DateTime('now'));

        $test1 = new TestRequest(
            'gs68ga9qmmkxmzllltu32lv4',
            'Tes Intelegensi (IQ)',
            'Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang mencakup kemampuan verbal, numerik, dan spasial.',
            $formattedDate,
            $formattedDate,
            'Shift 1',
            'Available'
        );
        $test2 = new TestRequest(
            'suwuqlrcyb2zzje3mf6bri8b',
            'Tes Minat Karir',
            'Tes Minat Karir membantu menentukan kecenderungan dan minat seseorang dalam menentukan karir yang sesuai dengan kepribadian.',
            $formattedDate,
            $formattedDate,
            'Shift 2',
            'Available'
        );
        $test3 = new TestRequest(
            'pvc737v3kveaa4numga64gc4',
            'Tes Kemampuan Sosial',
            'Tes Kemampuan Sosial digunakan untuk mengevaluasi kemampuan dan keterampilan sosial seseorang, seperti kemampuan berempati & komunikasi.',
            $formattedDate,
            $formattedDate,
            'Shift 3',
            'Done'
        );

        $this->tests = [$test1, $test2, $test3];

        return $this->tests;
    }

    public function getAllTests(): array
    {
        $createdTest = $this->createTest();

        $tests = collect($createdTest)
            ->map(function ($testRequest) {
                return (object) [
                    'id' => $testRequest->id,
                    'name' => $testRequest->name,
                    'description' => $testRequest->description,
                    'start_date' => $testRequest->start_date,
                    'end_date' => $testRequest->end_date,
                    'shift' => $testRequest->shift,
                ];
            })
            ->all();

        return $tests;
    }
}
