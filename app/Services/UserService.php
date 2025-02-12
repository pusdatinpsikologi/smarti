<?php

namespace App\Services;

use App\DTO\Users\CreateUser;
use App\DTO\Users\UpdateUser;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;

class UserService
{
    private $randomizeService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
    }

    // mass assignment
    public function create(CreateUser $formData): User
    {
        return User::query()->create([
            'code' => $this->randomizeService->generateUserCode(),
            'name' => $formData->name,
            'email' => $formData->email,
            'password' => $formData->password,
            'verification_code' => $formData->verification_code,
            'type' => $formData->type,
            'created_by' => $formData->email,
        ]);
    }

    // mass update
    public function update($appId, UpdateUser $formData): int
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
    public function delete($appId): mixed
    {
        return User::query()->when($appId)->delete();
    }

    public function getUserbyAppId($appId)
    {
        return User::query()->where('app_id', $appId)->first();
    }

    public function getUserAge(): int
    {
        $user = Auth::user();
        $yearOfBirth = (int) $user->birthdate->format('Y');
        $userAge = date('Y') - $yearOfBirth;

        return $userAge;
    }

    public function getParticipantAge($birthdate): int
    {

        if ($birthdate === null) {
            return 0;
        }

        $birthdate_object = null;

        if (is_string($birthdate)) {
            $birthdate_object = DateTime::createFromFormat('d/m/Y', $birthdate);
        } else {
            $birthdate_object = $birthdate;
        }

        $yearOfBirth = $birthdate_object->format('Y');
        $userAge = date('Y') - $yearOfBirth;

        return $userAge;
    }

    /**
     * @return int
     */
    public function getUserAgeByBirthdate($birthdate): int
    {
        $yearOfBirth = (int) $birthdate->format('Y');
        $userAge = date('Y') - $yearOfBirth;

        return $userAge;
    }

    public function getFullName()
    {
        $user = Auth::user();
        $fullName = $user->name;

        return $fullName;
    }
    /**
     * @return string[]|bool
     */
    public function getUsername(): string
    {
        $user = Auth::user();
        $username = explode(' ', $user->name);

        return $username[0];
    }

    public function getUserAppId(): string
    {
        $user = Auth::user();
        return $user->app_id;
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

    public function updateUserPassword(string $email, string $new_password)
    {
        $user = User::where('email', $email)->first();
        $user->password = $new_password;
        $user->save();
        return $user;
    }
}
