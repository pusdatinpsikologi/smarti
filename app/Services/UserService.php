<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserService
{
    // mass assignment
    public function create($formData)
    {
        return User::query()->create($formData);
    }

    // mass update
    public function update($appId, $formData)
    {
        return User::query()->where('app_id', $appId)->update($formData);
    }

    // single delete
    public function delete($appId)
    {
        return User::query()->when($appId)->delete();
    }

    public function getUserbyAppId($appId)
    {
        return User::query()->where('app_id', $appId)->first();
    }

    public function getUserAge()
    {
        $user = Auth::user();
        $yearOfBirth = (int) $user->birthdate->format('Y');
        $userAge = date('Y') - $yearOfBirth;

        return $userAge;
    }

    public function getFullName()
    {
        $user = Auth::user();
        $fullName = $user->name;

        return $fullName;
    }

    public function getUsername()
    {
        $user = Auth::user();
        $username = explode(' ', $user->name);

        return $username[0];
    }
}
