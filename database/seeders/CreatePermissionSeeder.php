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
        $permission = ['view-tests', 'view-payments'];

        foreach ($permission as $permission) {
            Permission::create([
                'name' => $permission,
            ]);
        }
    }
}
