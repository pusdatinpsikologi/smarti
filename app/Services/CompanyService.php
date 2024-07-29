<?php

namespace App\Services;

use App\Models\Company;

class CompanyService 
{
    public function create($formData)
    {
        return Company::query()->create($formData);
    }
}
