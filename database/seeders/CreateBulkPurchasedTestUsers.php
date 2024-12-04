<?php

namespace Database\Seeders;

use App\Models\PurchasedTest;
use App\Models\PurchasedTestUser;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateBulkPurchasedTestUsers extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->setPurchasedTestIQUser();
        $this->setPurchasedTestCareerUser();
    }

    public function setPurchasedTestIQUser()
    {
        $i = 58;
        while ($i <= 107) {
            $user_id = User::find($i);
            $newPurchasedTestUsers = PurchasedTest::find(13);
            $newPurchasedTestUsers->users()->attach($user_id, [
                'subtests' => $newPurchasedTestUsers->subtests,
                'start_date' => $newPurchasedTestUsers->start_date,
                'end_date' => $newPurchasedTestUsers->end_date,
                'created_by' => $newPurchasedTestUsers->created_by,
            ]);
            $i++;
        }
    }

    public function setPurchasedTestCareerUser()
    {
        $i = 58;
        while ($i <= 107) {
            $user_id = User::find($i);
            $newPurchasedTestUsers = PurchasedTest::find(14);
            $newPurchasedTestUsers->users()->attach($user_id, [
                'subtests' => $newPurchasedTestUsers->subtests,
                'start_date' => $newPurchasedTestUsers->start_date,
                'end_date' => $newPurchasedTestUsers->end_date,
                'created_by' => $newPurchasedTestUsers->created_by,
            ]);
            $i++;
        }
    }
}
