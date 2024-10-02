<?php

namespace App\Services;

use App\DTO\Users\CreateUserRole;
use App\DTO\Users\UpdateUserRole;
use App\Models\Company;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserPermissionsService
{
    public function createSinglePermission(string $permissionName): Permission
    {
        return Permission::create(['name' => $permissionName]);
    }

    public function createMultiplePermissions(array $permissionNames): array
    {
        $permissions = [];

        foreach ($permissionNames as $permissionName) {
            $permissions = Permission::make(['name' => $permissionName]);
            $permissions->saveOrFail();
        }
        return $permissions;
    }

    public function createSingleRole(string $roleName): Role
    {
        return Role::create(['name' => $roleName]);
    }

    public function assignPermissionToRole(
        string $permissionName,
        string $roleName
    ): Role {
        $role = $this->createSingleRole($roleName);
        $permission = Permission::findByName($permissionName);

        $role->givePermissionTo($permission);

        return $role;
    }

    public function getListOfStaffRoles()
    {
        $user_with_their_roles_query = User::with('roles')->paginate(10);

        $user_metadata = collect($user_with_their_roles_query->items())
            ->transform(
                fn($user) => (object) [
                    'id' => $user->app_id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'occupation' => $user->occupation,
                    'role' => $user->roles->pluck('name')->first(),
                ]
            )
            ->all();

        $user_with_their_roles = (object) [
            'users' => $user_metadata,
            'item_per_page' => $user_with_their_roles_query->perPage(),
            'current_page' => $user_with_their_roles_query->currentPage(),
            'last_page' => $user_with_their_roles_query->lastPage(),
            'total_user' => $user_with_their_roles_query->total(),
        ];

        return $user_with_their_roles;
    }

    public function setRoleToSingleStaff(CreateUserRole $formData): User
    {
        $new_staff = User::query()->create([
            'name' => $formData->name,
            'email' => $formData->email,
            'occupation' => $formData->occupation,
            'password' => bcrypt('12345678'),
            'type' => 'company',
            'birthdate' => $formData->birthdate,
            'birthplace' => $formData->birthplace,
            'gender' => $formData->gender,
        ]);

        $company_id = Company::find(1);
        $new_staff->assignRole($formData->role);

        $new_staff->companies()->associate($company_id);
        $new_staff->save();

        return $new_staff;
    }

    /**
     *
     * @param CreateUserRole[] $formData
     */

    public function setRoleToManyStaff(array $formData): void
    {
        foreach ($formData as $item) {
            $this->setRoleToSingleStaff($item);
        }
    }

    public function deleteSingleStaff(string $appId): bool
    {
        $user_with_id = User::find($appId);
        return $user_with_id->delete();
    }

    public function deleteManyStaff(array $appIds): void
    {
        foreach ($appIds as $appId) {
            $this->deleteSingleStaff($appId);
        }
    }

    public function updateSingleStaff(
        string $appId,
        UpdateUserRole $formData
    ): User {
        $staff = User::find($appId);

        $staff->name = $formData->name;
        $staff->email = $formData->email;
        $staff->occupation = $formData->occupation;
        $staff->birthdate = $formData->birthdate;
        $staff->birthplace = $formData->birthplace;
        $staff->gender = $formData->gender;
        $staff->syncRoles($formData->role);

        $staff->save();

        return $staff;
    }
}
