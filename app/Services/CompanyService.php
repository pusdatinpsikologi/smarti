<?php

namespace App\Services;

use App\DTO\Companies\CreateCompany;
use App\DTO\Users\CreateUserRole;
use App\Models\Company;
use App\Models\User;
use App\Notifications\UserInvitations;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CompanyService
{
    private $randomizeService;
    private $userPermissionService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
        $this->userPermissionService = new UserPermissionsService();
    }

    public function generateCompanyCode()
    {
        $latest_code = Company::query()
            ->whereLike('code', '%' . 'SMUI' . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 4);
            $incremental_number = str_pad($number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '0001';
        }
        return 'SMUI' . $incremental_number;
    }

    public function getRegisteredCompanyById($id)
    {
        $companies = Company::all();

        return $companies
            ->transform(
                fn($company) => (object) [
                    'app_id' => $company->app_id,
                    'name' => $company->name,
                    'sector' => $company->sector,
                    'pic_name' => $company->pic_name,
                    'email' => $company->email,
                    'occupation' => $company->occupation,
                    'total_staff' => $company->users()->count(),
                    'pic_phone_number' => $company->users()->pluck('phone_number')->first(),
                ]
            )
            ->where('app_id', $id)
            ->first();
    }

    public function create(CreateCompany $formData)
    {
        try {
            $new_company = Company::query()->create([
                'code' => $this->generateCompanyCode(),
                'name' => $formData->name,
                'sector' => $formData->sector,
                'occupation' => $formData->occupation,
                'pic_name' => $formData->pic_name,
                'email' => $formData->email,
                'password' => $formData->password,
                'created_by' => $formData->email,
            ]);
        } catch (\Throwable $th) {
            Log::error('Company create error: ' . $th->getMessage());
            if (str_contains($th->getMessage(), 'duplicate key value violates')) {
                return 'Company Email already exists';
            }
        }

        return $new_company;
    }

    public function getAllRegisteredCompanies($query_params = null, $offset = null)
    {
        $list_of_companies_query = Company::query()
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->paginate($offset, ['*'], 'page', 1);

        $company_metadata = collect($list_of_companies_query->items())
            ->transform(
                fn($company) => (object) [
                    'id' => $company->app_id,
                    'name' => $company->name,
                    'sector' => $company->sector,
                    'pic_name' => $company->pic_name,
                    'email' => $company->email,
                    'occupation' => $company->occupation,
                    'total_staff' => $company->users()->count(),
                    'pic_phone_number' => $company->users()->pluck('phone_number')->first(),
                    'thumbnail' => $company->thumbnail,
                ]
            )
            ->all();

        $list_of_companies = (object) [
            'company' => $company_metadata,
            'item_per_page' => $list_of_companies_query->perPage(),
            'current_page' => $list_of_companies_query->currentPage(),
            'last_page' => $list_of_companies_query->lastPage(),
            'total_company' => $list_of_companies_query->total(),
        ];

        return $list_of_companies;
    }

    public function searchCompany(string $query)
    {
        $filtered_companies = Company::where('name', 'like', '%' . $query . '%')->paginate(5);

        $company_metadata = collect($filtered_companies->items())
            ->transform(
                fn($company) => (object) [
                    'id' => $company->app_id,
                    'name' => $company->name,
                    'sector' => $company->sector,
                    'pic_name' => $company->pic_name,
                    'email' => $company->email,
                    'occupation' => $company->occupation,
                    'total_staff' => $company->users()->count(),
                    'pic_phone_number' => $company->users()->pluck('phone_number')->first(),
                ]
            )
            ->all();

        $list_of_companies = (object) [
            'company' => $company_metadata,
            'item_per_page' => $filtered_companies->perPage(),
            'current_page' => $filtered_companies->currentPage(),
            'last_page' => $filtered_companies->lastPage(),
            'total_company' => $filtered_companies->total(),
        ];

        return $list_of_companies;
    }

    public function addNewCompany(CreateCompany $formData)
    {
        $administrator = Auth::user();

        try {
            $new_company = Company::query()->create([
                'code' => $this->generateCompanyCode(),
                'name' => $formData->name,
                'sector' => $formData->sector,
                'pic_name' => $formData->pic_name,
                'email' => $formData->email,
                'occupation' => $formData->occupation,
                'password' => bcrypt('12345678'),
                'thumbnail' => $formData->thumbnail,
                'created_by' => $administrator->email,
            ]);
        } catch (\Throwable $th) {
            Log::error('Add New Company create error: ' . $th->getMessage());
            if (str_contains($th->getMessage(), 'duplicate key value violates')) {
                return 'Company Email already exists';
            }
        }

        $company_staff = User::query()->create([
            'code' => $this->randomizeService->generateUserCode(),
            'verification_code' => $this->randomizeService->setVerificationCode(),
            'name' => $new_company->pic_name,
            'email' => $new_company->email,
            'password' => bcrypt('12345678'),
            'type' => 'company',
            'occupation' => $new_company->occupation,
            'created_by' => $administrator->email,
        ]);

        $company_staff->companies()->associate($new_company);
        $company_staff->save();

        if ($formData->isPractitioner) {
            $this->userPermissionService->assignRoleToPractitioner($company_staff->app_id);
        } else {
            $this->userPermissionService->assignRoleToB2BAdmin($company_staff->app_id);
        }

        $company_staff->notify(
            new UserInvitations(
                $company_staff->email,
                $company_staff->name,
                $new_company->name,
                url('register/company/invitation?email=' . $company_staff->email . '&name=' . $company_staff->name)
            )
        );

        return $new_company;
    }

    public function getListOfCompany()
    {
        $company = Company::all();

        $list_of_company = $company
            ->filter(function ($company) {
                return $company->name !== 'Psikologi UI';
            })
            ->map(function ($company) {
                return (object) [
                    'id' => $company->app_id,
                    'name' => $company->name,
                    'type' => 'company-selectbox',
                ];
            })
            ->all();

        return $list_of_company;
    }

    public function getAllCompany()
    {
        $company = Company::all();

        $list_of_company = $company
            ->map(function ($company) {
                return (object) [
                    'id' => $company->app_id,
                    'name' => $company->name,
                    'type' => 'company-selectbox',
                ];
            })
            ->all();

        return $list_of_company;
    }

    public function getPicNameByCompanyId(?string $id = null)
    {
        $company = Company::whereCuid($id)->get()->all();

        return array_map(function ($company) {
            return (object) [
                'id' => $company->pic_name,
                'name' => $company->pic_name,
                'phone' => $company->phone_number,
                'type' => 'pic-selectbox',
            ];
        }, $company);
    }

    public function getCompanyNameById($id)
    {
        $company = Company::whereCuid($id)->get()->firstOrFail();
        return $company->name;
    }

    public function getStaffByCompanyId($company_id, $staff_id)
    {
        $staff = User::with('companies')
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('app_id', $company_id);
            })->where('app_id', $staff_id)
            ->first();

        return (object)[
            'int_id' => $staff->id,
            'id' => $staff->app_id,
            'name' => $staff->name,
            'email' => $staff->email,
            'role' => $staff->roles->pluck('name')->first(),
            'occupation' => $staff->companies->occupation,
            'gender' => $staff->gender,
            'birthdate' => $staff->birthdate,
            'birthplace' => $staff->birthplace,
            'education' => $staff->education,
            'major' => $staff->major,
            'address' => $staff->address,
            'province' => $staff->province,
            'city' => $staff->city,
        ];
    }


    public function updateStaffByCompanyId($company_id, $staff_id, CreateUserRole $formData)
    {
        $staff = User::with('companies')
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('app_id', $company_id);
            })->where('app_id', $staff_id)
            ->first();

        $staff->name = $formData->name;

        $staff->email = $formData->email;
        $staff->companies->email = $formData->email;

        if ($staff->isDirty('email')) {
            $staff->email_verified_at = null;
        }
        $staff->occupation = $formData->occupation;
        $staff->gender = $formData->gender;
        $staff->birthdate = $formData->birthdate;
        $staff->birthplace = $formData->birthplace;
        $staff->education = $formData->education;
        $staff->major = $formData->major;
        $staff->address = $formData->address;
        $staff->province = $formData->province;
        $staff->city = $formData->city;
        $staff->updated_by = Auth::user()->email;
        $staff->syncRoles($formData->role);

        $staff->save();
    }
}
