<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignRoleToUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // TODO: ganti argument find() pake ID user.
        $user = User::find(2);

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
