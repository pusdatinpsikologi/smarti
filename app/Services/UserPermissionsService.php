<?php

namespace App\Services;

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
}
