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

class IQCompleteSheet implements FromQuery, WithTitle, WithMapping, WithHeadings, WithStyles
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

    public function prepareRows($rows)
    {
        $selected_rows = $rows->where('app_id', $this->purchasedTestId);

        return $selected_rows
            ->transform(function ($purchased_test) {
                $users = $purchased_test->users;
                $participantTests = $purchased_test->participantTests->all();

                $filtered_user = $users->filter(function ($user) {
                    return $user->roles->pluck('name')->intersect(['B2B User', 'B2C'])->isNotEmpty();
                })->values()->all();


                $all_participant_collections = collect($filtered_user)->merge($participantTests)->all();

                $participants = [];
                foreach ($all_participant_collections as $item) {
                    $total_subtest = count($item->pivot->subtests);

                    $filtered_subtest = array_values(
                        array_filter($item->pivot->subtests, function ($subtest) {
                            return $subtest['isComplete'] === true;
                        })
                    );

                    if (count($filtered_subtest) > 0 && count($filtered_subtest) === $total_subtest) {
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
                            'rc_score' => $filtered_subtest[0]['totalScore'],
                            'wm_score' => $filtered_subtest[1]['totalScore'],
                            'qt_score' => $filtered_subtest[2]['totalScore'],
                            'id_score' => $filtered_subtest[3]['totalScore'],
                            'vz_score' => $filtered_subtest[4]['totalScore'],
                            'ps_score' => $filtered_subtest[5]['totalScore'],
                            'total_score' => $item->pivot->testIntelligenceResult()->latest()->first()->total_score,
                        ];
                    }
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
            'I1:O1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'fff2cc'],
                ]
            ]
        ];
    }

    public function headings(): array
    {
        return ['Nomor Ujian', 'Nama', 'Email', 'Jenis Kelamin', 'Usia', 'Status Tes', 'Tes Mulai', 'Tes Selesai', 'RC', 'WM', 'QT', 'ID', 'VZ', 'PS', 'Hasil IQ'];
    }

    public function title(): string
    {
        return 'IQ Complete';
    }
}
