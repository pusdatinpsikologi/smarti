<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignRolesToB2BAdmin extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::find(1);

        $role = Role::findByName('Super Admin');

        $permissions = [
            Permission::findByName('view-payments'),
            Permission::findByName('view-vouchers'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-digital-psychotest'),
            Permission::findByName('view-favorite-tests'),
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-access'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }
}
