<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class CreateRoles extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['Super Admin', 'Admin', 'Staff', 'B2C', 'B2B User', 'B2B Admin', 'Practitioner'];

        foreach ($roles as $role) {
            $item = Role::make([
                'name' => $role,
            ]);
            $item->saveOrFail();
        }
    }
}
