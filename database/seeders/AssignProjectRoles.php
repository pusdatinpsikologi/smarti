<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignProjectRoles extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::find(1);
        $role = Role::findByName('Manager Proyek');
        $permission = Permission::findByName('edit-project');

        $role->givePermissionTo($permission);
        $user->assignRole($role);
    }
}
