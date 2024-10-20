<?php

namespace Database\Seeders;

use App\Models\User;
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

        $role = Role::findByName('B2B Admin');

        $permissions = [
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-vouchers'),
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-access'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }
}
