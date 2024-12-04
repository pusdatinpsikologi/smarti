<?php

namespace App\Services;

use App\DTO\Users\CreateUser;
use App\DTO\Users\UpdateUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserService
{
    // mass assignment
    public function create(CreateUser $formData): User
    {
        return User::query()->create([
            'name' => $formData->name,
            'email' => $formData->email,
            'password' => $formData->password,
            'verification_code' => $formData->verification_code,
            'type' => $formData->type,
            'created_by' => $formData->email,
        ]);
    }

    // mass update
    public function update($appId, UpdateUser $formData)
    {
        return User::query()
            ->where('app_id', $appId)
            ->update([
                'birthplace' => $formData->birthplace,
                'birthdate' => $formData->birthdate,
                'gender' => $formData->gender,
                'education' => $formData->education,
                'major' => $formData->major,
                'address' => $formData->address,
                'province' => $formData->province,
                'city' => $formData->city,
                'phone_number' => $formData->phone_number,
            ]);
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

    public function getRoleName()
    {
        $user = Auth::user();
        return $user->roles->pluck('name')->all();
    }

    public function getGender()
    {
        $user = Auth::user();
        return $user->gender;
    }

    public function getEducation()
    {
        $user = Auth::user();
        return $user->education;
    }

    public function getAmountOfUsers()
    {
        $B2B_user = User::query()->whereNot('company_id', null)->count();
        $B2C_user = User::query()->where('company_id', null)->count();

        return (object) ['B2B' => $B2B_user, 'B2C' => $B2C_user];
    }
}
