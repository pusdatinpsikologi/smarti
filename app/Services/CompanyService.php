<?php

namespace App\Services;

use App\DTO\Companies\CreateCompany;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CompanyService
{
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
        return Company::query()->create([
            'name' => $formData->name,
            'sector' => $formData->sector,
            'occupation' => $formData->occupation,
            'pic_name' => $formData->pic_name,
            'email' => $formData->email,
            'password' => $formData->password,
        ]);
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
                    'pic_phone_number' => $company->users()->pluck('phone_number')->first(),
                ]
            )
            ->all();
    }

    public function searchCompany(string $query)
    {
        $list_of_companies = Company::all();

        $filtered_companies = collect($list_of_companies)->filter(function ($item) use ($query) {
            $test_name = stripos($item->name, $query) !== false;

            return $test_name;
        });

        return $filtered_companies->all();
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
