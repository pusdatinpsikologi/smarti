<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignRolesToSuperAdmin extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->assignRole(1);
        $this->assignRole(2);
        $this->assignRole(3);
    }

    public function assignRole(int $userId)
    {
        $user = User::find($userId);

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
