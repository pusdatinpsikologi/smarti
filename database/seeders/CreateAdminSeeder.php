<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class CreateAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->create([
            'name' => 'mimin',
            'email' => 'supermimin@mail.com',
            'password' => bcrypt('supermimin'),
            'is_onboard' => true,
            'email_verified_at' => now(),
            'created_by' => 'supermimin',
            'updated_by' => 'supermimin',
        ]);

        $role = Role::create(['name' => 'Super Admin']);
        $user->assignRole($role);
    }
}
