<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateUIPsychologySuperAdmin extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::query()->create([
            'app_id' => 'zgbckyfrrcl58n9',
            'name' => 'Psikologi UI',
            'sector' => 'Psikologi',
            'occupation' => 'Admin',
            'pic_name' => 'Super Admin Psikologi UI',
            'email' => 'psychologyuiteams@mail.com',
            'password' => bcrypt('12345678'),
        ]);

        $user = User::query()->create([
            'name' => $company->pic_name,
            'email' => $company->email,
            'password' => $company->password,
            'is_onboard' => true,
            'type' => 'company',
            'occupation' => $company->occupation,
            'email_verified_at' => now(),
            'created_by' => 'Super Admin Psikologi UI',
            'updated_by' => 'Super Admin Psikologi UI',
        ]);

        $role = Role::findByName('Super Admin');

        $permissions = [
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-access'),
            Permission::findByName('view-livechat'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);

        $user->companies()->associate($company);
        $user->save();
    }
}
