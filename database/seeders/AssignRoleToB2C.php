<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignRoleToB2C extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->assignRole(4);
        $this->assignRole(5);
        $this->assignRole(6);
    }

    public function assignRole(int $userId)
    {
        $user = User::find($userId);

        $role = Role::findByName('B2C');

        $permissions = [
            Permission::findByName('view-payments'),
            Permission::findByName('view-digital-psychotest'),
            Permission::findByName('view-my-test'),
            Permission::findByName('view-favorite-tests'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }
}
