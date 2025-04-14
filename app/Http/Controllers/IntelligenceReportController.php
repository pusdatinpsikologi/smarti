<?php

namespace App\Http\Controllers;

use App\Services\MyTestServices;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTime;

class IntelligenceReportController extends Controller
{
    private $myTestServices;
    public $test;

    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
    }

    public function generateIQReports($id)
    {
        $this->test = $this->myTestServices->getTestResultDetailById($id);

        $highest_subtest = array_reduce($this->test->subtests, function ($carry, $item) {
            return $carry === null || $item->total_score > $carry->total_score ? $item : $carry;
        });

        $lowest_subtest = array_reduce($this->test->subtests, function ($carry, $item) {
            return $carry === null || $item->total_score < $carry->total_score ? $item : $carry;
        });

        $reading_comprehension = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Reading Comprehension';
        });

        $working_memory = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Working Memory';
        });

        $quantitative = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Quantitative';
        });

        $induction = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Induction';
        });

        $visualization = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Visualization';
        });

        $perceptual_speed = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Perceptual Speed';
        });

        $actual_date_object = new DateTime($this->test->actual_start_time);
        $iq_reports_data = [
            (object) [
                'participant_name' => $this->test->user_name,
                'participant_birthdate' => $this->test->user_birthdate,
                'actual_date' => $actual_date_object->format('d/m/Y'),
                'participant_age' => $this->test->user_age,
                'participant_gender' => $this->test->user_gender,
                'participant_education' => $this->test->user_education,
                'total_score' => $this->test->total_score,
                'interpretation' => $this->test->interpretation,
                'reading_comprehension' => $reading_comprehension,
                'working_memory' => $working_memory,
                'quantitative' => $quantitative,
                'induction' => $induction,
                'visualization' => $visualization,
                'perceptual_speed' => $perceptual_speed,
                'highest_subtest' => $highest_subtest,
                'lowest_subtest' => $lowest_subtest,
            ],
        ];

        $pdf = Pdf::loadView('iq-reports', ['iq_reports_data' => $iq_reports_data]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'IQ-Reports.pdf');
    }
}
