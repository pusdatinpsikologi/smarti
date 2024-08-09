<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateFinanceUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->create([
            'name' => 'Admin keuangan',
            'email' => 'adminbukankeungan@mail.com',
            'password' => bcrypt('12345678'),
            'is_onboard' => true,
            'email_verified_at' => now(),
            'created_by' => 'supermimin',
            'updated_by' => 'supermimin',
        ]);

        $role = Role::create(['name' => 'Finance']);
        $permission = Permission::findById(2);

        $role->givePermissionTo($permission);
        $user->assignRole($role);
    }
}
