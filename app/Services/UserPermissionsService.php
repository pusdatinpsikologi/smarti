<?php

namespace App\Services;

use App\DTO\Companies\CreateCompany;
use App\DTO\Users\CreateUserRole;
use App\DTO\Users\UpdateUserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserPermissionsService
{
    public function assignRoleToB2BAdmin(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('B2B Admin');

        $permissions = [
            Permission::findByName('view-payments'),
            Permission::findByName('view-vouchers'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-digital-psychotest'),
            Permission::findByName('view-favorite-tests'),
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-access'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function assignRoleToB2C(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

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

    public function assignRoleToB2BUser(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('B2B User');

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

    public function assignRoleToSuperAdminUI(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('Super Admin');

        $permissions = [
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-access'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-monitoring-test'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function assignRoleToAdminUI(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('Super Admin');

        $permissions = [
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-access'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-monitoring-test'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function assignRoleToStaffUI(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('Super Admin');

        $permissions = [
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-monitoring-test'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function getListOfStaffInCompany(string $app_id)
    {
        $user_with_their_roles_query = Company::whereCuid($app_id)
            ->firstOrFail()
            ->users()
            ->with('roles')
            ->paginate(10);

        $user_metadata = collect($user_with_their_roles_query->items())
            ->transform(
                fn($user) => (object) [
                    'id' => $user->app_id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'occupation' => $user->occupation,
                    'role' => $user->roles->pluck('name')->first(),
                    'gender' => $user->gender,
                    'birthdate' => $user->birthdate,
                    'birthplace' => $user->birthplace,
                ]
            )
            ->all();

        $list_of_staff = (object) [
            'users' => $user_metadata,
            'item_per_page' => $user_with_their_roles_query->perPage(),
            'current_page' => $user_with_their_roles_query->currentPage(),
            'last_page' => $user_with_their_roles_query->lastPage(),
            'total_user' => $user_with_their_roles_query->total(),
        ];

        return $list_of_staff;
    }

    public function setRoleToSingleStaff(
        string $company_id,
        CreateUserRole $formData
    ): User {
        $administrator = Auth::user();

        $new_staff = User::query()->create([
            'name' => $formData->name,
            'email' => $formData->email,
            'occupation' => $formData->occupation,
            'password' => bcrypt('12345678'),
            'is_onboard' => true,
            'type' => 'company',
            'birthdate' => $formData->birthdate,
            'birthplace' => $formData->birthplace,
            'gender' => $formData->gender,
            'education' => $formData->education,
            'major' => $formData->major,
            'province' => $formData->province,
            'city' => $formData->city,
            'address' => $formData->address,
            'created_by' => $administrator->email,
        ]);

        $company_id = Company::whereCuid($company_id)->firstOrFail();
        $new_staff->assignRole($formData->role);

        $new_staff->companies()->associate($company_id);
        $new_staff->save();

        return $new_staff;
    }

    /**
     *
     * @param CreateUserRole[] $formData
     */
    public function setRoleToManyStaff(
        string $company_id,
        array $formData
    ): void {
        foreach ($formData as $item) {
            $this->setRoleToSingleStaff($company_id, $item);
        }
    }

    public function deleteSingleStaff(string $appId): bool
    {
        $user_with_id = User::find($appId);
        return $user_with_id->delete();
    }

    /**
     * @param string[] $appIds
     */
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

    public function getAllRegisteredCompanies()
    {
        $list_of_companies = Company::all();

        return $list_of_companies
            ->transform(
                fn($company) => (object) [
                    'app_id' => $company->app_id,
                    'name' => $company->name,
                    'sector' => $company->sector,
                    'pic_name' => $company->pic_name,
                    'email' => $company->email,
                    'occupation' => $company->occupation,
                    'total_staff' => $company->users()->count(),
                ]
            )
            ->all();
    }

    public function addNewCompany(CreateCompany $formData)
    {
        $administrator = Auth::user();

        $new_company = Company::query()->create([
            'name' => $formData->name,
            'sector' => $formData->sector,
            'pic_name' => $formData->pic_name,
            'email' => $formData->email,
            'occupation' => $formData->occupation,
            'password' => bcrypt('12345678'),
            'thumbnail' => $formData->thumbnail,
            'created_by' => $administrator->email,
        ]);

        $company_staff = User::query()->create([
            'name' => $new_company->pic_name,
            'email' => $new_company->email,
            'password' => bcrypt('12345678'),
            'is_onboard' => true,
            'type' => 'company',
            'occupation' => $new_company->occupation,
            'created_by' => $administrator->email,
        ]);

        $company_staff->companies()->associate($new_company);
        $company_staff->save();

        return $new_company;
    }
}
