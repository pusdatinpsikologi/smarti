<?php

namespace App\Http\Controllers;

use App\Services\MyTestServices;
use Barryvdh\DomPDF\Facade\Pdf;

class CarrerInterestReportController extends Controller
{
    private $myTestServices;
    public $test;

    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
    }

    public function getArrayOfValidityAnswer($string)
    {
        $parts = explode('. Hasil: ', $string);
        preg_match_all('/Item (\w+) yang dipilih: (\d+)/', $parts[0], $matches, PREG_SET_ORDER);

        $result = [];
        foreach ($matches as $match) {
            $result[$match[1]] = (int) $match[2];
        }

        if (isset($parts[1])) {
            $result['Hasil'] = $parts[1];
        }
        return $result;
    }

    public function getArrayOfConsistencyAnswer($string)
    {
        $parts = explode(', Hasil: ', $string);
        preg_match_all('/(.+): (\d+)/', $parts[0], $matches, PREG_SET_ORDER);

        $result = [];
        foreach ($matches as $match) {
            $key = trim($match[1]);
            $value = (int) $match[2];
            $result[$key] = $value;
        }

        if (isset($parts[1])) {
            $result['Hasil'] = $parts[1];
        }

        return $result;
    }

    public function getArrayOfIpsativeProfile($array)
    {
        $mapped_ipsative_profile = array_map(function ($item) {
            $percentage = 0;
            if ($item === 0) {
                $percentage = 0;
            } elseif ($item === 1 || $item === -1) {
                $percentage = 10;
            } elseif ($item === 2 || $item === -2) {
                $percentage = 20;
            } elseif ($item === 3 || $item === -3) {
                $percentage = 30;
            } elseif ($item === 4 || $item === -4) {
                $percentage = 40;
            } elseif ($item === 5 || $item === -5) {
                $percentage = 50;
            } elseif ($item === 6 || $item === -6) {
                $percentage = 60;
            } elseif ($item === 7 || $item === -7) {
                $percentage = 70;
            } elseif ($item === 8 || $item === -8) {
                $percentage = 80;
            } elseif ($item === 9 || $item === -9) {
                $percentage = 90;
            } else {
                $percentage = 100;
            }

            return (object) [
                'score' => $item,
                'percentage' => $percentage,
            ];
        }, $array);

        return $mapped_ipsative_profile;
    }

    public function getArrayNormativeProfile($array)
    {
        $mapped_normative_profile = [];
        foreach ($array as $object) {
            $mapped_normative_profile[$object->code] = (object) [
                'activity_score' => $object->activity_score,
                'deviation_score' => $object->deviation_score,
                'perceived_score' => $object->perceived_score,
                'occupation_score' => $object->occupation_score,
                'gender_norms_score' => $object->gender_norms_score,
                'general_norms_score' => $object->general_norms_score,
            ];
        }

        return $mapped_normative_profile;
    }

    public function generateCareerInterestReports()
    {
        $career_interest_reports_data = [
            (object) [
                'participant_name' => $this->test->user_name,
                'participant_age' => $this->test->user_age,
                'participant_gender' => $this->test->user_gender,
                'participant_education' => $this->test->user_education,
                'normative_profile' => $this->getArrayNormativeProfile($this->test->normative_profile),
                'ipsative_profile' => $this->getArrayOfIpsativeProfile($this->test->ipsative_profile),
                'dimension_profile' => $this->test->dimension_profile,
                'validity_of_answer' => $this->getArrayOfValidityAnswer($this->test->validity_of_answer),
                'answer_consistency' => $this->getArrayOfConsistencyAnswer($this->test->answer_consistency),
            ],
        ];

        $pdf = Pdf::loadView('career-interest-reports', [
            'career_interest_reports_data' => $career_interest_reports_data,
        ]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'Career-Interest-Reports.pdf');
    }
}
