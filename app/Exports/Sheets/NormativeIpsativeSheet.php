<?php

namespace App\Exports\Sheets;

use App\Models\PurchasedTest;
use App\Services\DateService;
use App\Services\UserService;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NormativeIpsativeSheet implements FromQuery, WithTitle, WithMapping, WithHeadings, WithStyles
{
    private $purchasedTestId;
    private $dateService;
    private $userService;

    /**
     * Create a new class instance.
     */
    public function __construct(string $purchasedTestId)
    {
        $this->purchasedTestId = $purchasedTestId;
        $this->dateService = new DateService();
        $this->userService = new UserService();
    }

    public function query()
    {
        return PurchasedTest::with(['users.companies', 'participantTests', 'vouchers', 'users.roles']);
    }

    public function getTestStatus($user)
    {
        if ($user->pivot->status == 'done') {
            return 'Selesai';
        }

        if ($user->pivot->status == 'available' || $user->pivot->status == 'available on condition') {
            return 'Aktif';
        }

        if ($user->pivot->status == 'expired') {
            return 'Kadaluarsa';
        }
    }

    public function getNormativeValue($item, $index)
    {
        return "Activity Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->normative_profile[$index]['activity_score']  . ","
            . "\n" . "Deviation Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->normative_profile[$index]['deviation_score']  . "," . "\n"
            . "Perceived Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->normative_profile[$index]['perceived_score']   . "," . "\n"
            . "Occupation Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->normative_profile[$index]['occupation_score']  . "," . "\n"
            . "Gender Norms Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->normative_profile[$index]['gender_norms_score'] . "," . "\n"
            . "General Norms Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->normative_profile[$index]['general_norms_score'];
    }

    public function getIpsativeValue($item)
    {
        return "AR: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['AR'] . "," . "\n"
            . "BD: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['BD']  . "," . "\n"
            . "BV: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['BV']  . "," . "\n"
            . "BY: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['BY']  . "," . "\n"
            . "CR: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['CR']  . "," . "\n"
            . "DP: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['DP']  . "," . "\n"
            . "FA: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['FA']  . "," . "\n"
            . "HL: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['HL']  . "," . "\n"
            . "IF: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['IF']  . "," . "\n"
            . "MC: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['MC']  . "," . "\n"
            . "MN: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['MN']  . "," . "\n"
            . "MW: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['MW']  . "," . "\n"
            . "NO: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['NO']  . "," . "\n"
            . "PS: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['PS']  . "," . "\n"
            . "QC: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['QC']  . "," . "\n"
            . "SC: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['SC']  . "," . "\n"
            . "SF: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['SF']  . "," . "\n"
            . "SS: " . $item->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile['SS'];
    }

    public function prepareRows($rows)
    {
        $selected_rows = $rows->where('app_id', $this->purchasedTestId);

        return $selected_rows
            ->transform(function ($purchased_test) {
                $users = $purchased_test->users->all();
                $participantTests = $purchased_test->participantTests->all();

                $filtered_user = $users->filter(function ($user) {
                    return $user->roles->pluck('name')->intersect(['B2B User', 'B2C'])->isNotEmpty();
                })->values()->all();

                $all_participant_collections = collect($filtered_user)->merge($participantTests)->all();

                $participants = [];
                foreach ($all_participant_collections as $item) {
                    $participants[] = [
                        'exam_number' => $item->pivot->voucher_code,
                        'name' => $item->name,
                        'email' => $item->email,
                        'gender' => $item->gender,
                        'birthdate' => $this->userService->getParticipantAge($item->birthdate),
                        'test_status' => $this->getTestStatus($item),
                        'actual_start_test' => $this->dateService->getFormattedSingleTimes(
                            $item->pivot->actual_start_date
                        ),
                        'actual_end_test' => $this->dateService->getFormattedSingleTimes($item->pivot->actual_end_date),
                        'AR' =>  $this->getNormativeValue($item, 0),
                        'BD' =>  $this->getNormativeValue($item, 1),
                        'BV' =>  $this->getNormativeValue($item, 2),
                        'BY' =>  $this->getNormativeValue($item, 3),
                        'CR' =>  $this->getNormativeValue($item, 4),
                        'DP' =>  $this->getNormativeValue($item, 5),
                        'FA' =>  $this->getNormativeValue($item, 6),
                        'HL' =>  $this->getNormativeValue($item, 7),
                        'IF' =>  $this->getNormativeValue($item, 8),
                        'MC' =>  $this->getNormativeValue($item, 9),
                        'MN' =>  $this->getNormativeValue($item, 10),
                        'MW' =>  $this->getNormativeValue($item, 11),
                        'NO' =>  $this->getNormativeValue($item, 12),
                        'PS' =>  $this->getNormativeValue($item, 13),
                        'QC' =>  $this->getNormativeValue($item, 14),
                        'SC' =>  $this->getNormativeValue($item, 15),
                        'SF' =>  $this->getNormativeValue($item, 16),
                        'SS' =>  $this->getNormativeValue($item, 17),
                        'ipsative' =>  $this->getIpsativeValue($item),
                    ];
                }

                return $participants;
            })
            ->flatten(1);
    }

    /**
     * @param PurchasedTest $purchased_test
     */
    public function map($purchased_test): array
    {
        return [$purchased_test];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1  => ['font' => ['bold' => true]],
            'I1:AA1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'fff2cc'],
                ]
            ]
        ];
    }

    public function headings(): array
    {
        return ['Nomor Ujian', 'Nama', 'Email', 'Jenis Kelamin', 'Usia', 'Status Tes', 'Tes Mulai', 'Tes Selesai', 'Artistic (AR)', 'Business Detail (BD)', 'Basic Service (BV)', 'Business Systems (BY)', 'Construction/Repair (CR)', 'Data Processing (DP)', 'Financial Analysis (FA)', 'Helping (HL)', 'Influence (IF)', 'Mechanical (MC)', 'Managing (MN)', 'Manual Work (MW)', 'Nature/Outdoor (NO)', 'Personal Service (PS)', 'Quality Control (QC)', 'Science (SC)', 'Social Facilitating (SF)', 'Social Sciences (SS)', 'Ipsative'];
    }

    public function title(): string
    {
        return 'Minat Bakat - Normative & Ipsative';
    }
}
