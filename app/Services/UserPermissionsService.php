<?php

namespace App\Services;

use App\DTO\Users\CreateUserRole;
use App\DTO\Users\UpdateUserRole;
use App\Models\Company;
use App\Models\ParticipantTest;
use App\Models\User;
use App\Notifications\InternalPsychologyInvitations;
use App\Notifications\UserInvitations;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserPermissionsService
{
    private $randomizeService;
    private $userService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
        $this->userService = new UserService();
    }

    public function assignRoleToB2BAdmin(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('B2B Admin');

        $permissions = [
            Permission::findByName('view-payments'),
            Permission::findByName('view-vouchers'),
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

    public function assignRoleToPractitioner(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('Practitioner');

        $permissions = [
            Permission::findByName('view-payments'),
            Permission::findByName('view-vouchers'),
            Permission::findByName('view-digital-psychotest'),
            Permission::findByName('view-favorite-tests'),
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-projects'),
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
            Permission::findByName('view-livechat'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function assignRoleToAdminUI(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('Admin');

        $permissions = [
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-access'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-livechat'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function assignRoleToStaffUI(string $app_id)
    {
        $user = User::whereCuid($app_id)->firstOrFail();

        $role = Role::findByName('Staff');

        $permissions = [
            Permission::findByName('view-question-bank'),
            Permission::findByName('view-tests'),
            Permission::findByName('view-projects'),
            Permission::findByName('view-invoices'),
            Permission::findByName('view-monitoring-test'),
            Permission::findByName('view-livechat'),
        ];

        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        $user->assignRole($role);
    }

    public function getListOfStaffInCompany(string $app_id, $page = null, $offset = null, $query_params = null)
    {
        $user_with_their_roles_query = Company::whereCuid($app_id)
            ->firstOrFail()
            ->users()
            ->when($query_params, function ($query) use ($query_params) {
                $query->where('name', 'like', '%' . $query_params . '%');
            })
            ->with('roles')
            ->where('name', 'like', '%' . $query_params . '%')
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);

        $user_metadata = collect($user_with_their_roles_query->items())
            ->transform(
                fn($user) => (object) [
                    'id' => $user->app_id,
                    'int_id' => $user->id,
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

    public function getListOfParticipantInCompany(string $company_id, $offset, $page, $query_params = null)
    {
        $list_participant = User::with(['companies', 'purchasedTests'])
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('app_id', $company_id);
            })
            ->whereHas('roles', function ($query) {
                $query->where('name', 'B2B User');
            })
            ->whereHas('purchasedTests')
            ->orderBy('created_at', 'desc')
            ->get();

        $companies = Company::whereCuid($company_id)->first();

        $list_guest = ParticipantTest::with('purchasedTests')
            ->whereHas('purchasedTests', function ($query) use ($companies) {
                $query->where('company_id', $companies->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $all_participant_collections = collect($list_participant)
            ->merge($list_guest)
            ->when($query_params, function ($collection) use ($query_params) {
                return $collection->filter(function ($item) use ($query_params) {
                    return stripos($item['name'], $query_params) !== false;
                });
            });

        $paginated_all_participant = $all_participant_collections->customPaginate(
            $all_participant_collections,
            $page,
            $offset,
        );

        $all_participants = collect($paginated_all_participant->items())
            ->transform(
                fn($participant) => (object) [
                    'id' => $participant->app_id,
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'gender' => $participant->gender,
                    'age' => $this->userService->getParticipantAge($participant->birthdate),
                    'education' => $participant->education,
                ]
            )
            ->all();

        return (object) [
            'lists' => $all_participants,
            'item_per_page' => $paginated_all_participant->perPage(),
            'current_page' => $paginated_all_participant->currentPage(),
            'last_page' => $paginated_all_participant->lastPage(),
            'total' => $paginated_all_participant->total(),
            'previous_page_url' => $paginated_all_participant->previousPageUrl(),
            'next_page_url' => $paginated_all_participant->nextPageUrl(),
        ];
    }

    public function setRoleToSingleStaff(string $company_id, CreateUserRole $formData): User
    {
        $administrator = Auth::user();
        $companies = Company::whereCuid($company_id)->firstOrFail();

        $new_staff = User::query()->create([
            'code' => $this->randomizeService->generateUserCode(),
            'verification_code' => $this->randomizeService->setVerificationCode(),
            'name' => $formData->name,
            'email' => $formData->email,
            'occupation' => $formData->occupation,
            'password' => bcrypt('12345678'),
            'type' => 'company',
            'birthdate' => $formData->birthdate,
            'birthplace' => $formData->birthplace ?? null,
            'gender' => $formData->gender,
            'education' => $formData->education ?? null,
            'major' => $formData->major ?? null,
            'province' => $formData->province ?? null,
            'city' => $formData->city ?? null,
            'address' => $formData->address ?? null,
            'created_by' => $administrator->email,
        ]);

        $new_staff->assignRole($formData->role);

        $new_staff->companies()->associate($companies);
        $new_staff->save();

        if ($formData->role === 'Super Admin') {
            $this->assignRoleToSuperAdminUI($new_staff->app_id);
            $new_staff->notify(
                new InternalPsychologyInvitations(
                    $new_staff->email,
                    $new_staff->name,
                    $companies->name,
                    url('register/company/invitation?email=' . $new_staff->email . '&name=' . $new_staff->name)
                )
            );
        }

        if ($formData->role === 'Admin') {
            $this->assignRoleToAdminUI($new_staff->app_id);
            $new_staff->notify(
                new InternalPsychologyInvitations(
                    $new_staff->email,
                    $new_staff->name,
                    $companies->name,
                    url('register/company/invitation?email=' . $new_staff->email . '&name=' . $new_staff->name)
                )
            );
        }

        if ($formData->role === 'Staff') {
            $this->assignRoleToStaffUI($new_staff->app_id);
            $new_staff->notify(
                new InternalPsychologyInvitations(
                    $new_staff->email,
                    $new_staff->name,
                    $companies->name,
                    url('register/company/invitation?email=' . $new_staff->email . '&name=' . $new_staff->name)
                )
            );
        }

        if ($formData->role === 'B2B User') {
            $this->assignRoleToB2BUser($new_staff->app_id);
            $new_staff->notify(
                new UserInvitations(
                    $new_staff->email,
                    $new_staff->name,
                    $companies->name,
                    url('register/company/invitation?email=' . $new_staff->email . '&name=' . $new_staff->name)
                )
            );
        }

        if ($formData->role === 'B2B Admin') {
            $this->assignRoleToB2BAdmin($new_staff->app_id);
            $new_staff->notify(
                new UserInvitations(
                    $new_staff->email,
                    $new_staff->name,
                    $companies->name,
                    url('register/company/invitation?email=' . $new_staff->email . '&name=' . $new_staff->name)
                )
            );
        }

        return $new_staff;
    }

    public function setGender($item)
    {
        if (strtolower($item->gender) === 'laki-laki' || strtolower($item->gender) === 'laki laki' || strtolower($item->gender) === 'pria') {
            return 'pria';
        }
        return 'wanita';
    }

    /**
     *
     * @param CreateUserRole[] $formData
     */
    public function setRoleToManyStaff(string $company_id, array $formData): void
    {
        foreach ($formData as $item) {
            $birthdate_user = $item->birthdate ?? '';
            $birthdate = DateTime::createFromFormat('d/m/Y H:i:s', $birthdate_user . ' 00:00:00');
            $payload = new CreateUserRole(
                $item->name,
                $item->email,
                $item->occupation,
                $item->role,
                $this->setGender($item),
                $birthdate,
                null,
            );

            $this->setRoleToSingleStaff($company_id, $payload);
        }
    }

    public function deleteStaffAccess(array $staff_ids)
    {
        $staff_in_projects = User::with('projects')->whereIn('app_id', $staff_ids)->whereHas('projects')->get();

        if ($staff_in_projects->isNotEmpty()) {
            return 'Cannot delete Staff';
        }

        foreach ($staff_ids as $staff_id) {
            $staff = User::whereCuid($staff_id)
                ->first();

            $staff->roles()->detach();
            $staff->email = $staff->email . ' is deleted';
            $staff->save();
            $staff->delete();
        }

        return 'Delete Staff Successfully!';
    }

    public function updateSingleStaff(string $staff_id, UpdateUserRole $formData): User
    {
        $staff = User::whereCuid($staff_id)->first();

        $staff->name = $formData->name;
        $staff->email = $formData->email;
        if ($staff->isDirty('email')) {
            $staff->email_verified_at = null;
        }
        $staff->occupation = $formData->occupation;
        $staff->birthdate = $formData->birthdate;
        $staff->birthplace = $formData->birthplace;
        $staff->gender = strtolower($formData->gender);
        $staff->syncRoles($formData->role);

        $staff->save();

        return $staff;
    }

    public function getAllStaffUI()
    {
        $list_of_staff = User::whereHas('companies', function ($query) {
            $query->where('app_id', 'zgbckyfrrcl58n9');
        })
            ->with('roles')
            ->get()
            ->map(function ($user) {
                return (object) [
                    'id' => $user->app_id,
                    'name' => $user->name,
                    'role' => $user->roles->pluck('name')->first(),
                    'type' => 'staff',
                ];
            })
            ->toArray();

        return $list_of_staff;
    }

    public function checkUserRole(string|array $role_name)
    {
        /**
         * @var \App\Models\User
         */
        $user = Auth::user();
        return $user->hasRole($role_name);
    }

    public function getAllRoles()
    {
        $roles = Role::all()->pluck('name');
        $transformed_roles = $roles
            ->transform(function ($role) {
                return (object) [
                    'id' => $role,
                    'name' => $role,
                    'type' => 'role',
                ];
            })
            ->all();

        return $transformed_roles;
    }

    public function getAllUIRoles()
    {
        $roles = Role::all()->pluck('name');
        $transformed_roles = $roles
            ->filter(function ($_, $index) {
                return $index <= 2;
            })
            ->transform(function ($role) {
                return (object) [
                    'id' => $role,
                    'name' => $role,
                    'type' => 'role',
                ];
            })
            ->all();

        return $transformed_roles;
    }

    public function getB2BRoles()
    {
        $roles = Role::all()->pluck('name');
        $transformed_roles = $roles
            ->filter(function ($_, $index) {
                return $index === 4 || $index === 5;
            })
            ->transform(function ($role) {
                return (object) [
                    'id' => $role,
                    'name' => $role,
                    'type' => 'role',
                ];
            })
            ->all();

        return $transformed_roles;
    }

    public function getProjectRoles()
    {
        $roles = Role::all()->pluck('name');
        $transformed_roles = $roles
            ->filter(function ($role, $index) {
                return $index > 6;
            })
            ->transform(function ($role) {
                return (object) [
                    'id' => $role,
                    'name' => $role,
                    'type' => 'role',
                ];
            })
            ->all();

        return $transformed_roles;
    }
}
