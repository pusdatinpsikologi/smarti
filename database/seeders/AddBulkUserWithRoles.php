<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddBulkUserWithRoles extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createUsers();
    }

    public function createUsers()
    {
        $list_of_users = [
            (object) [
                'email' => 'pesertasmarti41@gmail.com',
                'password' => 'smartites41',
            ],
            (object) [
                'email' => 'pesertasmarti42@gmail.com',
                'password' => 'smartites42',
            ],
            (object) [
                'email' => 'pesertasmarti43@gmail.com',
                'password' => 'smartites43',
            ],
            (object) [
                'email' => 'pesertasmarti44@gmail.com',
                'password' => 'smartites44',
            ],
            (object) [
                'email' => 'pesertasmarti45@gmail.com',
                'password' => 'smartites45',
            ],
            (object) [
                'email' => 'pesertasmarti46@gmail.com',
                'password' => 'smartites46',
            ],
            (object) [
                'email' => 'pesertasmarti47@gmail.com',
                'password' => 'smartites47',
            ],
            (object) [
                'email' => 'pesertasmarti48@gmail.com',
                'password' => 'smartites48',
            ],
            (object) [
                'email' => 'pesertasmarti49@gmail.com',
                'password' => 'smartites49',
            ],
            (object) [
                'email' => 'pesertasmarti50@gmail.com',
                'password' => 'smartites50',
            ],
            (object) [
                'email' => 'pesertasmarti51@gmail.com',
                'password' => 'smartites51',
            ],
            (object) [
                'email' => 'pesertasmarti52@gmail.com',
                'password' => 'smartites52',
            ],
            (object) [
                'email' => 'pesertasmarti53@gmail.com',
                'password' => 'smartites53',
            ],
            (object) [
                'email' => 'pesertasmarti54@gmail.com',
                'password' => 'smartites54',
            ],
            (object) [
                'email' => 'pesertasmarti55@gmail.com',
                'password' => 'smartites55',
            ],
            (object) [
                'email' => 'pesertasmarti56@gmail.com',
                'password' => 'smartites56',
            ],
            (object) [
                'email' => 'pesertasmarti57@gmail.com',
                'password' => 'smartites57',
            ],
            (object) [
                'email' => 'pesertasmarti58@gmail.com',
                'password' => 'smartites58',
            ],
            (object) [
                'email' => 'pesertasmarti59@gmail.com',
                'password' => 'smartites59',
            ],
            (object) [
                'email' => 'pesertasmarti60@gmail.com',
                'password' => 'smartites60',
            ],
            (object) [
                'email' => 'pesertasmarti61@gmail.com',
                'password' => 'smartites61',
            ],
            (object) [
                'email' => 'pesertasmarti62@gmail.com',
                'password' => 'smartites62',
            ],
            (object) [
                'email' => 'pesertasmarti63@gmail.com',
                'password' => 'smartites63',
            ],
            (object) [
                'email' => 'pesertasmarti64@gmail.com',
                'password' => 'smartites64',
            ],
            (object) [
                'email' => 'pesertasmarti65@gmail.com',
                'password' => 'smartites65',
            ],
            (object) [
                'email' => 'pesertasmarti66@gmail.com',
                'password' => 'smartites66',
            ],
            (object) [
                'email' => 'pesertasmarti67@gmail.com',
                'password' => 'smartites67',
            ],
            (object) [
                'email' => 'pesertasmarti68@gmail.com',
                'password' => 'smartites68',
            ],
            (object) [
                'email' => 'pesertasmarti69@gmail.com',
                'password' => 'smartites69',
            ],
            (object) [
                'email' => 'pesertasmarti70@gmail.com',
                'password' => 'smartites70',
            ],
            (object) [
                'email' => 'pesertasmarti71@gmail.com',
                'password' => 'smartites71',
            ],
            (object) [
                'email' => 'pesertasmarti72@gmail.com',
                'password' => 'smartites72',
            ],
            (object) [
                'email' => 'pesertasmarti73@gmail.com',
                'password' => 'smartites73',
            ],
            (object) [
                'email' => 'pesertasmarti74@gmail.com',
                'password' => 'smartites74',
            ],
            (object) [
                'email' => 'pesertasmarti75@gmail.com',
                'password' => 'smartites75',
            ],
            (object) [
                'email' => 'pesertasmarti76@gmail.com',
                'password' => 'smartites76',
            ],
            (object) [
                'email' => 'pesertasmarti77@gmail.com',
                'password' => 'smartites77',
            ],
            (object) [
                'email' => 'pesertasmarti78@gmail.com',
                'password' => 'smartites78',
            ],
            (object) [
                'email' => 'pesertasmarti79@gmail.com',
                'password' => 'smartites79',
            ],
            (object) [
                'email' => 'pesertasmarti80@gmail.com',
                'password' => 'smartites80',
            ],
            (object) [
                'email' => 'pesertasmarti81@gmail.com',
                'password' => 'smartites81',
            ],
            (object) [
                'email' => 'pesertasmarti82@gmail.com',
                'password' => 'smartites82',
            ],
            (object) [
                'email' => 'pesertasmarti83@gmail.com',
                'password' => 'smartites83',
            ],
            (object) [
                'email' => 'pesertasmarti84@gmail.com',
                'password' => 'smartites84',
            ],
            (object) [
                'email' => 'pesertasmarti85@gmail.com',
                'password' => 'smartites85',
            ],
            (object) [
                'email' => 'pesertasmarti86@gmail.com',
                'password' => 'smartites86',
            ],
            (object) [
                'email' => 'pesertasmarti87@gmail.com',
                'password' => 'smartites87',
            ],
            (object) [
                'email' => 'pesertasmarti88@gmail.com',
                'password' => 'smartites88',
            ],
            (object) [
                'email' => 'pesertasmarti89@gmail.com',
                'password' => 'smartites89',
            ],
            (object) [
                'email' => 'pesertasmarti90@gmail.com',
                'password' => 'smartites90',
            ],
        ];

        foreach ($list_of_users as $index => $user) {
            $counter = $index + 1;
            $new_user = User::query()->create([
                'name' => "Partisipan$counter",
                'email' => $user->email,
                'password' => bcrypt($user->password),
                'is_onboard' => true,
                'type' => 'individual',
                'email_verified_at' => now(),
                'created_by' => 'tegarjgap',
                'updated_by' => 'tegarjgap',
            ]);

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

            $new_user->assignRole($role);
        }
    }
}
