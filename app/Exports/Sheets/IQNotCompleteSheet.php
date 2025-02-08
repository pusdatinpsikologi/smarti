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

class IQNotCompleteSheet implements FromQuery, WithTitle, WithMapping, WithHeadings, WithStyles
{

    private $purchasedTestId;
    private $dateService;
    private $userService;
    public array $subtest_header;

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
                $users = $purchased_test->users->all();
                $participantTests = $purchased_test->participantTests->all();

                $filtered_user = array_filter($users, function ($user) {
                    return $user->roles->pluck('name')->first() === 'B2C';
                });

                $all_participant_collections = collect($filtered_user)->merge($participantTests)->all();

                $participants = [];
                foreach ($all_participant_collections as $item) {
                    $total_subtest = count($item->pivot->subtests);

                    $filtered_subtest = array_values(
                        array_filter($item->pivot->subtests, function ($subtest) {
                            return $subtest['isComplete'] === true;
                        })
                    );

                    if (count($filtered_subtest) > 0  && count($filtered_subtest) !== $total_subtest) {
                        $participants = [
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
                        ];

                        foreach ($item->pivot->subtests as $value) {
                            $participants[$value['title']] = $value['isComplete'] ? $value['totalScore'] : 0;
                        }

                        $participants = $participants;
                    }
                }

                return [$participants];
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
        return ['Nomor Ujian', 'Nama', 'Email', 'Jenis Kelamin', 'Usia', 'Status Tes', 'Tes Mulai', 'Tes Selesai', 'RC', 'WM', 'QT', 'ID', 'VZ', 'PS'];
    }

    public function title(): string
    {
        return 'IQ Not Complete';
    }
}
