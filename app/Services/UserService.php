<?php

namespace App\Services;

use App\DTO\Users\CreateUser;
use App\DTO\Users\UpdateUser;
use App\Models\Document;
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


    public function storeOwnDocument(array $files)
    {
        $user = Auth::user();

        $existingDocument = Document::where('uploader_id', $user->id)
            ->whereIn('original_file_name', collect($files)->pluck('original_name'))
            ->exists();

        if ($existingDocument) {
            return 'file already exists';
        }

        foreach ($files as $file) {
            $new_own_document = Document::query()->create([
                'name' => $file->name,
                'original_file_name' => $file->original_name,
                'size' => $file->size,
                'file_path' => 'private/own-documents/' . $file->original_name,
                'mime_type' => $file->mime,
                'created_by' => $user->email,
            ]);
            $new_own_document->uploader()->associate($user);
            $new_own_document->save();
        }

        return $new_own_document;
    }

    public function storeOwnDocumentAndShareWithOthers(array $files, string $receiver_id)
    {
        $user = Auth::user();
        $receiver = User::where('app_id', $receiver_id)->first();

        $existingDocument = Document::where('uploader_id', $user->id)
            ->whereIn('original_file_name', collect($files)->pluck('original_name'))
            ->exists();

        if ($existingDocument) {
            return 'file already exists';
        }

        foreach ($files as $file) {
            $new_own_document = Document::with('receiver')->create([
                'name' => $file->name,
                'original_file_name' => $file->original_name,
                'size' => $file->size,
                'file_path' => 'private/own-documents/' . $file->original_name,
                'mime_type' => $file->mime,
                'created_by' => $user->email,
            ]);
            $new_own_document->uploader()->associate($user);
            $new_own_document->receiver()->attach($receiver->id, ['uploader_id' => $user->id, 'created_by' => $user->email]);
            $new_own_document->save();
        }

        return $new_own_document;
    }

    public function getOwnDocuments()
    {
        $user = Auth::user();
        $own_documents = Document::where('uploader_id', $user->id)
            ->get();

        $mapped_own_documents = $own_documents->map(function ($document) {
            return (object) [
                'id' => $document->app_id,
                'name' => $document->name,
                'original_file_name' => $document->original_file_name,
                'size' => $document->size,
                'mime_type' => $document->mime_type,
                'created_at' => $document->created_at,
            ];
        });

        return $mapped_own_documents;
    }

    public function getOwnDocumentsAdmin(string $receiver_id)
    {
        $user = Auth::user();
        $receiver = User::where('app_id', $receiver_id)->first();

        $own_documents = Document::with('receiver')
            ->where('uploader_id', $user->id)
            ->whereHas('receiver', function ($query) use ($receiver) {
                $query->where('receiver_id', $receiver->id);
            })
            ->get();

        $mapped_own_documents = $own_documents->map(function ($document) {
            return (object) [
                'id' => $document->app_id,
                'name' => $document->name,
                'original_file_name' => $document->original_file_name,
                'size' => $document->size,
                'mime_type' => $document->mime_type,
                'created_at' => $document->created_at,
            ];
        });

        return $mapped_own_documents;
    }

    public function getSharedDocuments()
    {
        $user = Auth::user();
        $own_documents = Document::with('receiver')
            ->whereHas('receiver', function ($query) use ($user) {
                $query->where('receiver_id', $user->id);
            })
            ->get();

        $mapped_shared_documents = $own_documents->map(function ($document) {
            return (object) [
                'id' => $document->app_id,
                'name' => $document->name,
                'original_file_name' => $document->original_file_name,
                'size' => $document->size,
                'mime_type' => $document->mime_type,
                'created_at' => $document->created_at,
                'uploader' => $document->created_by,
            ];
        });

        return $mapped_shared_documents;
    }

    public function getSharedDocumentFromUser(string $uploader_id)
    {
        $uploader = User::where('app_id', $uploader_id)->first();
        $own_documents = Document::with('receiver')->where('uploader_id', $uploader->id)
            ->get();

        $mapped_shared_documents = $own_documents->map(function ($document) {
            return (object) [
                'id' => $document->app_id,
                'name' => $document->name,
                'original_file_name' => $document->original_file_name,
                'size' => $document->size,
                'mime_type' => $document->mime_type,
                'created_at' => $document->created_at,
                'uploader' => $document->created_by,
            ];
        });

        return $mapped_shared_documents;
    }

    public function deleteOwnDocument($id)
    {
        $user = Auth::user();
        $document = Document::where('uploader_id', $user->id)->whereCuid($id)->first();

        if ($document !== null) {
            $document->delete();
        }
    }

    public function deleteOwnDocumentAndShareWithOthers(string $document_id, string $receiver_id)
    {
        $user = Auth::user();
        $receiver = User::where('app_id', $receiver_id)->first();
        $document = Document::with('receiver')->whereCuid($document_id)->where('uploader_id', $user->id)->first();

        if ($document !== null) {
            $document->receiver()->detach($receiver->id);
            $document->delete();
        }
    }

    public function getProvince()
    {
        return ['aceh', 'sumatera utara', 'sumatera barat', 'riau', 'jambi', 'sumatera selatan', 'bengkulu', 'lampung', 'kepulauan bangka belitung', 'kepulauan riau', 'DKI jakarta', 'jawa barat', 'jawa tengah', 'DI yogyakarta', 'jawa timur', 'banten', 'bali', 'nusa tenggaran barat', 'nusa tenggara timur', 'kalimantan barat', 'kalimantan tengah', 'kalimantan selatan', 'kalimantan timur', 'kalimantan utara', 'sulawesi utara', 'sulawesi tengah', 'sulawesi selatan', 'sulawesi tenggara', 'gorontalo', 'sulawesi barat', 'maluku', 'maluku utara', 'papua', 'papua barat'];
    }

    public function getCityByProvince($province) {}
}
