<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class CreatePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view-digital-psychotest',
            'view-my-test',
            'view-favorite-tests',
            'view-monitoring-test',
            'view-payments',
            'view-vouchers',
            'view-invoices',
            'view-question-bank',
            'view-tests',
            'view-projects',
            'view-access',
        ];

        foreach ($permissions as $permission) {
            $item = Permission::make([
                'name' => $permission,
            ]);
            $item->saveOrFail();
        }
    }
}
