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
            'view-tests',
            'view-payments',
            'view-vouchers',
            'view-management',
        ];

        foreach ($permissions as $permission) {
            $item = Permission::make([
                'name' => $permission,
            ]);
            $item->saveOrFail();
        }
    }
}
