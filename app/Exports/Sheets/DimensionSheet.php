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

class DimensionSheet implements FromQuery, WithTitle, WithMapping, WithHeadings, WithStyles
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

    public function getDimensionScore($item, $index)
    {
        return "Score: " . $item->pivot->careerInterestTestResult()->latest()->first()->dimension_profile[$index]['scores'] . "," . "\n"
            . "Description: " . $item->pivot->careerInterestTestResult()->latest()->first()->dimension_profile[$index]['description'];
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
                        'people' => $this->getDimensionScore($item, 0),
                        'things' => $this->getDimensionScore($item, 1),
                        'ideas' => $this->getDimensionScore($item, 2),
                        'data' => $this->getDimensionScore($item, 3),
                        'high_prestige' => $this->getDimensionScore($item, 4),
                        'low_prestige' => $this->getDimensionScore($item, 5),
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
            'I1:N1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'fff2cc'],
                ]
            ]
        ];
    }

    public function headings(): array
    {
        return ['Nomor Ujian', 'Nama', 'Email', 'Jenis Kelamin', 'Usia', 'Status Tes', 'Tes Mulai', 'Tes Selesai', 'People', 'Things', 'Ideas', 'Data', 'High Prestige', 'Low Prestige'];
    }

    public function title(): string
    {
        return 'Minat Bakat - Dimension';
    }
}
