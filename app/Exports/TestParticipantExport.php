<?php

namespace App\Exports;

use App\Models\PurchasedTest;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Services\DateService;

class TestParticipantExport implements FromQuery, WithMapping, WithHeadings
{
    private $purchasedTestId;
    private $dateService;

    public function __construct(string $purchasedTestId)
    {
        $this->purchasedTestId = $purchasedTestId;
        $this->dateService = new DateService();
    }

    /**
     * @return \Illuminate\Support\Query
     */
    public function query()
    {
        return PurchasedTest::with(['companies', 'users', 'participantTests', 'vouchers']);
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
                $all_participant_collections = collect($users)->merge($participantTests)->all();

                $all_participant = array_map(function ($item) use ($purchased_test) {
                    return [
                        'exam_number' => $purchased_test->vouchers->pluck('code')->first(),
                        'name' => $item->name,
                        'email' => $item->email,
                        'test_status' => $this->getTestStatus($item),
                        'actual_start_test' => $this->dateService->getFormattedSingleTimes(
                            $item->pivot->actual_start_date
                        ),
                        'actual_end_test' => $this->dateService->getFormattedSingleTimes($item->pivot->actual_end_date),
                    ];
                }, $all_participant_collections);

                return $all_participant;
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

    public function headings(): array
    {
        return ['Nomor Ujian', 'Nama Peserta', 'Email', 'Status Tes', 'Tes Mulai', 'Tes Selesai'];
    }
}
