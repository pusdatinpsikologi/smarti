<?php

namespace App\Services;

use App\DTO\Companies\CreateCompany;
use App\Models\Company;

class CompanyService
{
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
}
