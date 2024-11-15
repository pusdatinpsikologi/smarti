<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'email' => 'pesertasmarti01@gmail.com',
                'password' => 'smartites01',
            ],
            (object) [
                'email' => 'pesertasmarti02@gmail.com',
                'password' => 'smartites02',
            ],
            (object) [
                'email' => 'pesertasmarti03@gmail.com',
                'password' => 'smartites03',
            ],
            (object) [
                'email' => 'pesertasmarti04@gmail.com',
                'password' => 'smartites04',
            ],
            (object) [
                'email' => 'pesertasmarti05@gmail.com',
                'password' => 'smartites05',
            ],
            (object) [
                'email' => 'pesertasmarti06@gmail.com',
                'password' => 'smartites06',
            ],
            (object) [
                'email' => 'pesertasmarti07@gmail.com',
                'password' => 'smartites07',
            ],
            (object) [
                'email' => 'pesertasmarti08@gmail.com',
                'password' => 'smartites08',
            ],
            (object) [
                'email' => 'pesertasmarti09@gmail.com',
                'password' => 'smartites09',
            ],
            (object) [
                'email' => 'pesertasmarti10@gmail.com',
                'password' => 'smartites10',
            ],
            (object) [
                'email' => 'pesertasmarti11@gmail.com',
                'password' => 'smartites11',
            ],
            (object) [
                'email' => 'pesertasmarti12@gmail.com',
                'password' => 'smartites12',
            ],
            (object) [
                'email' => 'pesertasmarti13@gmail.com',
                'password' => 'smartites13',
            ],
            (object) [
                'email' => 'pesertasmarti14@gmail.com',
                'password' => 'smartites14',
            ],
            (object) [
                'email' => 'pesertasmarti15@gmail.com',
                'password' => 'smartites15',
            ],
            (object) [
                'email' => 'pesertasmarti16@gmail.com',
                'password' => 'smartites16',
            ],
            (object) [
                'email' => 'pesertasmarti17@gmail.com',
                'password' => 'smartites17',
            ],
            (object) [
                'email' => 'pesertasmarti18@gmail.com',
                'password' => 'smartites18',
            ],
            (object) [
                'email' => 'pesertasmarti19@gmail.com',
                'password' => 'smartites19',
            ],
            (object) [
                'email' => 'pesertasmarti20@gmail.com',
                'password' => 'smartites20',
            ],
            (object) [
                'email' => 'pesertasmarti21@gmail.com',
                'password' => 'smartites21',
            ],
            (object) [
                'email' => 'pesertasmarti22@gmail.com',
                'password' => 'smartites22',
            ],
            (object) [
                'email' => 'pesertasmarti23@gmail.com',
                'password' => 'smartites23',
            ],
            (object) [
                'email' => 'pesertasmarti24@gmail.com',
                'password' => 'smartites24',
            ],
            (object) [
                'email' => 'pesertasmarti25@gmail.com',
                'password' => 'smartites25',
            ],
            (object) [
                'email' => 'pesertasmarti26@gmail.com',
                'password' => 'smartites26',
            ],
            (object) [
                'email' => 'pesertasmarti27@gmail.com',
                'password' => 'smartites27',
            ],
            (object) [
                'email' => 'pesertasmarti28@gmail.com',
                'password' => 'smartites28',
            ],
            (object) [
                'email' => 'pesertasmarti29@gmail.com',
                'password' => 'smartites29',
            ],
            (object) [
                'email' => 'pesertasmarti30@gmail.com',
                'password' => 'smartites30',
            ],
            (object) [
                'email' => 'pesertasmarti31@gmail.com',
                'password' => 'smartites31',
            ],
            (object) [
                'email' => 'pesertasmarti32@gmail.com',
                'password' => 'smartites32',
            ],
            (object) [
                'email' => 'pesertasmarti33@gmail.com',
                'password' => 'smartites33',
            ],
            (object) [
                'email' => 'pesertasmarti34@gmail.com',
                'password' => 'smartites34',
            ],
            (object) [
                'email' => 'pesertasmarti35@gmail.com',
                'password' => 'smartites35',
            ],
            (object) [
                'email' => 'pesertasmarti36@gmail.com',
                'password' => 'smartites36',
            ],
            (object) [
                'email' => 'pesertasmarti37@gmail.com',
                'password' => 'smartites37',
            ],
            (object) [
                'email' => 'pesertasmarti38@gmail.com',
                'password' => 'smartites38',
            ],
            (object) [
                'email' => 'pesertasmarti39@gmail.com',
                'password' => 'smartites39',
            ],
            (object) [
                'email' => 'pesertasmarti40@gmail.com',
                'password' => 'smartites40',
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
