<?php

namespace App\Services;

use App\DTO\Users\CreateUser;
use App\DTO\Users\UpdateUser;
use App\Models\Document;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;

use function PHPSTORM_META\map;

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
        return ['Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Jambi', 'Sumatera Selatan', 'Bengkulu', 'Lampung', 'Kepulauan Bangka Belitung', 'Kepulauan Riau', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Banten', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara', 'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo', 'Sulawesi Barat', 'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat'];
    }

    public function getCityByProvince($province)
    {
        switch ($province) {
            case 'Aceh':
                return [
                    'KAB. ACEH SELATAN',
                    'KAB. ACEH TENGGARA',
                    'KAB. ACEH TIMUR',
                    'KAB. ACEH TENGAH',
                    'KAB. ACEH BARAT',
                    'KAB. ACEH BESAR',
                    'KAB. PIDIE',
                    'KAB. ACEH UTARA',
                    'KAB. SIMEULUE',
                    'KAB. ACEH SINGKIL',
                    'KAB. BIREUEN',
                    'KAB. ACEH BARAT DAYA',
                    'KAB. GAYO LUES',
                    'KAB. ACEH JAYA',
                    'KAB. NAGAN RAYA',
                    'KAB. ACEH TAMIANG',
                    'KAB. BENER MERIAH',
                    'KAB. PIDIE JAYA',
                    'KOTA BANDA ACEH',
                    'KOTA SABANG',
                    'KOTA LHOKSEUMAWE',
                    'KOTA LANGSA',
                    'KOTA SUBULUSSALAM',
                ];
                break;

            case 'Sumatera Utara':
                return [
                    'KAB. TAPANULI TENGAH',
                    'KAB. TAPANULI UTARA',
                    'KAB. TAPANULI SELATAN',
                    'KAB. NIAS',
                    'KAB. LANGKAT',
                    'KAB. KARO',
                    'KAB. DELI SERDANG',
                    'KAB. SIMALUNGUN',
                    'KAB. ASAHAN',
                    'KAB. LABUHANBATU',
                    'KAB. DAIRI',
                    'KAB. TOBA',
                    'KAB. MANDAILING NATAL',
                    'KAB. NIAS SELATAN',
                    'KAB. PAKPAK BHARAT',
                    'KAB. HUMBANG HASUNDUTAN',
                    'KAB. SAMOSIR',
                    'KAB. SERDANG BEDAGAI',
                    'KAB. BATU BARA',
                    'KAB. PADANG LAWAS UTARA',
                    'KAB. PADANG LAWAS',
                    'KAB. LABUHANBATU SELATAN',
                    'KAB. LABUHANBATU UTARA',
                    'KAB. NIAS UTARA',
                    'KAB. NIAS BARAT',
                    'KOTA MEDAN',
                    'KOTA PEMATANGSIANTAR',
                    'KOTA SIBOLGA',
                    'KOTA TANJUNG BALAI',
                    'KOTA BINJAI',
                    'KOTA TEBING TINGGI',
                    'KOTA PADANGSIDIMPUAN',
                    'KOTA GUNUNGSITOLI',
                ];
                break;

            case 'Sumatera Barat':
                return [
                    'KAB. PESISIR SELATAN',
                    'KAB. SOLOK',
                    'KAB. SIJUNJUNG',
                    'KAB. TANAH DATAR',
                    'KAB. PADANG PARIAMAN',
                    'KAB. AGAM',
                    'KAB. LIMA PULUH KOTA',
                    'KAB. PASAMAN',
                    'KAB. KEPULAUAN MENTAWAI',
                    'KAB. DHARMASRAYA',
                    'KAB. SOLOK SELATAN',
                    'KAB. PASAMAN BARAT',
                    'KOTA PADANG',
                    'KOTA SOLOK',
                    'KOTA SAWAHLUNTO',
                    'KOTA PADANG PANJANG',
                    'KOTA BUKITTINGGI',
                    'KOTA PAYAKUMBUH',
                    'KOTA PARIAMAN',
                ];
                break;

            case 'Riau':
                return [
                    'KAB. KAMPAR',
                    'KAB. INDRAGIRI HULU',
                    'KAB. BENGKALIS',
                    'KAB. INDRAGIRI HILIR',
                    'KAB. PELALAWAN',
                    'KAB. ROKAN HULU',
                    'KAB. ROKAN HILIR',
                    'KAB. SIAK',
                    'KAB. KUANTAN SINGINGI',
                    'KAB. KEPULAUAN MERANTI',
                    'KOTA PEKANBARU',
                    'KOTA DUMAI',
                ];
                break;

            case "Jambi":
                return [
                    'KAB. KERINCI',
                    'KAB. MERANGIN',
                    'KAB. SAROLANGUN',
                    'KAB. BATANGHARI',
                    'KAB. MUARO JAMBI',
                    'KAB. TANJUNG JABUNG BARAT',
                    'KAB. TANJUNG JABUNG TIMUR',
                    'KAB. BUNGO',
                    'KAB. TEBO',
                    'KOTA JAMBI',
                    'KOTA SUNGAI PENUH',
                ];
                break;

            case 'Sumatera Selatan':
                return [
                    'KAB. OGAN KOMERING ULU',
                    'KAB. OGAN KOMERING ILIR',
                    'KAB. MUARA ENIM',
                    'KAB. LAHAT',
                    'KAB. MUSI RAWAS',
                    'KAB. MUSI BANYUASIN',
                    'KAB. BANYUASIN',
                    'KAB. OGAN KOMERING ULU TIMUR',
                    'KAB. OGAN KOMERING ULU SELATAN',
                    'KAB. OGAN ILIR',
                    'KAB. EMPAT LAWANG',
                    'KAB. PENUKAL ABAB LEMATANG ILIR',
                    'KAB. MUSI RAWAS UTARA',
                    'KOTA PALEMBANG',
                    'KOTA PAGAR ALAM',
                    'KOTA LUBUK LINGGAU',
                    'KOTA PRABUMULIH',
                ];
                break;

            case "Bengkulu":
                return [
                    'KAB. BENGKULU SELATAN',
                    'KAB. REJANG LEBONG',
                    'KAB. BENGKULU UTARA',
                    'KAB. KAUR',
                    'KAB. SELUMA',
                    'KAB. MUKO MUKO',
                    'KAB. LEBONG',
                    'KAB. KEPAHIANG',
                    'KAB. BENGKULU TENGAH',
                    'KOTA BENGKULU',
                ];
                break;

            case "Lampung":
                return [
                    'KAB. LAMPUNG SELATAN',
                    'KAB. LAMPUNG TENGAH',
                    'KAB. LAMPUNG UTARA',
                    'KAB. LAMPUNG BARAT',
                    'KAB. TANGGAMUS',
                    'KAB. LAMPUNG TIMUR',
                    'KAB. WAY KANAN',
                    'KAB. PESISIR BARAT',
                    'KOTA BANDAR LAMPUNG',
                    'KOTA METRO',
                ];
                break;

            case "Kepulauan Bangka Belitung":
                return [
                    'KAB. BANGKA',
                    'KAB. BELITUNG',
                    'KAB. BANGKA SELATAN',
                    'KAB. BANGKA TENGAH',
                    'KAB. BANGKA BARAT',
                    'KAB. BELITUNG TIMUR',
                    'KOTA PANGKAL PINANG',
                ];
                break;

            case "Kepulauan Riau":
                return [
                    'KAB. BINTAN',
                    'KAB. KARIMUN',
                    'KAB. NATUNA',
                    'KAB. LINGGA',
                    'KAB. KEPULAUAN ANAMBAS',
                    'KOTA BATAM',
                    'KOTA TANJUNG PINANG',
                ];
                break;

            case 'DKI Jakarta':
                return [
                    'KAB. ADM. KEP. SERIBU',
                    'KOTA ADM. JAKARTA PUSAT',
                    'KOTA ADM. JAKARTA UTARA',
                    'KOTA ADM. JAKARTA BARAT',
                    'KOTA ADM. JAKARTA SELATAN',
                    'KOTA ADM. JAKARTA TIMUR',
                ];
                break;

            case 'Jawa Barat':
                return [
                    'KAB. BOGOR',
                    'KAB. SUKABUMI',
                    'KAB. CIANJUR',
                    'KAB. BANDUNG',
                    'KAB. GARUT',
                    'KAB. TASIKMALAYA',
                    'KAB. CIAMIS',
                    'KAB. KUNINGAN',
                    'KAB. CIREBON',
                    'KAB. MAJALENGKA',
                    'KAB. SUMEDANG',
                    'KAB. INDRAMAYU',
                    'KAB. SUBANG',
                    'KAB. PURWAKARTA',
                    'KAB. KARAWANG',
                    'KAB. BEKASI',
                    'KAB. BANDUNG BARAT',
                    'KAB. PANGANDARAN',
                    'KOTA BOGOR',
                    'KOTA SUKABUMI',
                    'KOTA BANDUNG',
                    'KOTA CIREBON',
                    'KOTA BEKASI',
                    'KOTA DEPOK',
                    'KOTA CIMAHI',
                    'KOTA TASIKMALAYA',
                    'KOTA BANJAR',
                ];
                break;

            case "Jawa Tengah":
                return [
                    'KAB. CILACAP',
                    'KAB. BANYUMAS',
                    'KAB. PURBALINGGA',
                    'KAB. BANJARNEGARA',
                    'KAB. KEBUMEN',
                    'KAB. PURWOREJO',
                    'KAB. WONOSOBO',
                    'KAB. MAGELANG',
                    'KAB. BOYOLALI',
                    'KAB. KLATEN',
                    'KAB. SUKOHARJO',
                    'KAB. WONOGIRI',
                    'KAB. KARANGANYAR',
                    'KAB. SRAGEN',
                    'KAB. GROBOGAN',
                    'KAB. BLORA',
                    'KAB. REMBANG',
                    'KAB. PATI',
                    'KAB. KUDUS',
                    'KAB. JEPARA',
                    'KAB. DEMAK',
                    'KAB. SEMARANG',
                    'KAB. TEMANGGUNG',
                    'KAB. KENDAL',
                    'KAB. BATANG',
                    'KAB. PEKALONGAN',
                    'KAB. PEMALANG',
                    'KAB. TEGAL',
                    'KAB. BREBES',
                    'KOTA MAGELANG',
                    'KOTA SURAKARTA',
                    'KOTA SALATIGA',
                    'KOTA SEMARANG',
                    'KOTA PEKALONGAN',
                    'KOTA TEGAL',
                ];
                break;

            case "DI Yogyakarta":
                return [
                    'KAB. KULON PROGO',
                    'KAB. BANTUL',
                    'KAB. GUNUNG KIDUL',
                    'KAB. SLEMAN',
                    'KOTA YOGYAKARTA',
                ];
                break;

            case "Jawa Timur":
                return [
                    'KAB. PACITAN',
                    'KAB. PONOROGO',
                    'KAB. TRENGGALEK',
                    'KAB. TULUNGAGUNG',
                    'KAB. BLITAR',
                    'KAB. KEDIRI',
                    'KAB. MALANG',
                    'KAB. LUMAJANG',
                    'KAB. JEMBER',
                    'KAB. BANYUWANGI',
                    'KAB. BONDOWOSO',
                    'KAB. SITUBONDO',
                    'KAB. PROBOLINGGO',
                    'KAB. PASURUAN',
                    'KAB. SIDOARJO',
                    'KAB. MOJOKERTO',
                    'KAB. JOMBANG',
                    'KAB. NGANJUK',
                    'KAB. MADIUN',
                    'KAB. MAGETAN',
                    'KAB. NGAWI',
                    'KAB. BOJONEGORO',
                    'KAB. TUBAN',
                    'KAB. LAMONGAN',
                    'KAB. GRESIK',
                    'KAB. BANGKALAN',
                    'KAB. SAMPANG',
                    'KAB. PAMEKASAN',
                    'KAB. SUMENEP',
                    'KOTA KEDIRI',
                    'KOTA BLITAR',
                    'KOTA MALANG',
                    'KOTA PROBOLINGGO',
                    'KOTA PASURUAN',
                    'KOTA MOJOKERTO',
                    'KOTA MADIUN',
                    'KOTA SURABAYA',
                    'KOTA BATU',
                ];
                break;

            case "Banten":
                return [
                    'KAB. PANDEGLANG',
                    'KAB. LEBAK',
                    'KAB. TANGERANG',
                    'KAB. SERANG',
                    'KOTA TANGERANG',
                    'KOTA CILEGON',
                    'KOTA SERANG',
                    'KOTA TANGERANG SELATAN',
                ];
                break;

            case "Bali":
                return [
                    'KAB. JEMBRANA',
                    'KAB. TABANAN',
                    'KAB. BADUNG',
                    'KAB. GIANYAR',
                    'KAB. KLUNGKUNG',
                    'KAB. BANGLI',
                    'KAB. KARANGASEM',
                    'KAB. BULELENG',
                    'KOTA DENPASAR',
                ];
                break;

            case "Nusa Tenggara Barat":
                return [
                    'KAB. LOMBOK BARAT',
                    'KAB. LOMBOK TENGAH',
                    'KAB. LOMBOK TIMUR',
                    'KAB. SUMBAWA',
                    'KAB. DOMPU',
                    'KAB. BIMA',
                    'KAB. SUMBAWA BARAT',
                    'KAB. LOMBOK UTARA',
                    'KOTA MATARAM',
                    'KOTA BIMA',
                ];
                break;

            case "Nusa Tenggara Timur":
                return [
                    'KAB. KUPANG',
                    'KAB TIMOR TENGAH SELATAN',
                    'KAB. TIMOR TENGAH UTARA',
                    'KAB. BELU',
                    'KAB. ALOR',
                    'KAB. FLORES TIMUR',
                    'KAB. SIKKA',
                    'KAB. ENDE',
                    'KAB. NGADA',
                    'KAB. MANGGARAI',
                    'KAB. SUMBA TIMUR',
                    'KAB. SUMBA BARAT',
                    'KAB. LEMBATA',
                    'KAB. ROTE NDAO',
                    'KAB. MANGGARAI BARAT',
                    'KAB. NAGEKEO',
                    'KAB. SUMBA TENGAH',
                    'KAB. SUMBA BARAT DAYA',
                    'KAB. MANGGARAI TIMUR',
                    'KAB. SABU RAIJUA',
                    'KAB. MALAKA',
                    'KOTA KUPANG',
                ];
                break;

            case "Kalimantan Barat":
                return [
                    'KAB. SAMBAS',
                    'KAB. MEMPAWAH',
                    'KAB. SANGGAU',
                    'KAB. KETAPANG',
                    'KAB. SINTANG',
                    'KAB. KAPUAS HULU',
                    'KAB. BENGKAYANG',
                    'KAB. LANDAK',
                    'KAB. SEKADAU',
                    'KAB. MELAWI',
                    'KAB. KAYONG UTARA',
                    'KAB. KUBU RAYA',
                    'KOTA PONTIANAK',
                    'KOTA SINGKAWANG',
                ];
                break;

            case "Kalimantan Tengah":
                return [
                    'KAB. KOTAWARINGIN BARAT',
                    'KAB. KOTAWARINGIN TIMUR',
                    'KAB. KAPUAS',
                    'KAB. SERUYAN',
                    'KAB. SUKAMARA',
                    'KAB. LAMANDAU',
                    'KAB. GUNUNG MAS',
                    'KAB. MELAWI',
                    'KAB. PULANG PISAU',
                    'KAB. MURUNG RAYA',
                    'KAB. BARITO TIMUR',
                    'KOTA PALANGKARAYA',
                ];
                break;

            case "Kalimantan Selatan":
                return [
                    'KAB. TANAH LAUT',
                    'KAB. KOTABARU',
                    'KAB. BANJAR',
                    'KAB. BARITO KUALA',
                    'KAB. TAPIN',
                    'KAB. HULU SUNGAI SELATAN',
                    'KAB. HULU SUNGAI TENGAH',
                    'KAB. HULU SUNGAI UTARA',
                    'KAB. TABALONG',
                    'KAB. BALANGAN',
                    'KOTA BANJARMASIN',
                    'KOTA BANJARBARU',
                ];
                break;

            case "Kalimantan Timur":
                return [
                    'KAB. PASER',
                    'KAB. KUTAI KARTANEGARA',
                    'KAB. BERAU',
                    'KAB. KUTAI BARAT',
                    'KAB. KUTAI TIMUR',
                    'KAB. PENAJAM PASER UTARA',
                    'KAB. MAHAKAM ULU',
                    'KOTA BALIKPAPAN',
                    'KOTA SAMARINDA',
                    'KOTA BONTANG',
                ];
                break;

            case "Kalimantan Utara":
                return [
                    'KAB. BULUNGAN',
                    'KAB. MALINAU',
                    'KAB. NUNUKAN',
                    'KAB. TANA TIDUNG',
                    'KOTA TARAKAN',
                ];
                break;

            case "Sulawesi Utara":
                return [
                    'KAB. BOLAANG MONGONDOW',
                    'KAB. MINAHASA',
                    'KAB. KEPULAUAN SANGIHE',
                    'KAB. KEPULAUAN TALAUD',
                    'KAB. KEP. SIAU TAGULANDANG BIARO',
                    'KAB. BOLAANG MONGONDOW SELATAN',
                    'KAB. BOLAANG MONGONDOW UTARA',
                    'KAB. BOLAANG MONGONDOW TIMUR',
                    'KAB. MINAHASA SELATAN',
                    'KAB. MINAHASA UTARA',
                    'KAB. MINAHASA TENGGARA',
                    'KOTA MANADO',
                    'KOTA BITUNG',
                    'KOTA TOMOHON',
                    'KOTA KOTAMOBAGU',
                ];
                break;

            case "Sulawesi Tengah":
                return [
                    'KAB. BANGGAI',
                    'KAB. POSO',
                    'KAB. DONGGALA',
                    'KAB. TOLI TOLI',
                    'KAB. BUOL',
                    'KAB. MOROWALI',
                    'KAB. BANGGAI KEPULAUAN',
                    'KAB. PARIGI MOUTONG',
                    'KAB. TOJO UNA UNA',
                    'KAB. SIGI',
                    'KAB. BANGGAI LAUT',
                    'KAB. MOROWALI UTARA',
                    'KOTA PALU',
                ];
                break;


            case "Sulawesi Selatan":
                return [
                    'KAB. KEPULAUAN SELAYAR',
                    'KAB. BULUKUMBA',
                    'KAB. BANTAENG',
                    'KAB. JENEPONTO',
                    'KAB. TAKALAR',
                    'KAB. GOWA',
                    'KAB. SINJAI',
                    'KAB. BONE',
                    'KAB. MAROS',
                    'KAB. PANGKAJENE KEPULAUAN',
                    'KAB. BARRU',
                    'KAB. SOPPENG',
                    'KAB. WAJO',
                    'KAB. SIDENRENG RAPPANG',
                    'KAB. PINRANG',
                    'KAB. ENREKANG',
                    'KAB. LUWU',
                    'KAB. TANA TORAJA',
                    'KAB. LUWU UTARA',
                    'KAB. LUWU TIMUR',
                    'KAB. TORAJA UTARA',
                    'KOTA MAKASSAR',
                    'KOTA PARE PARE',
                    'KOTA PALOPO',
                ];
                break;

            case "Sulawesi Tenggara":
                return [
                    'KAB. KOLAKA',
                    'KAB. KONAWE',
                    'KAB. MUNA',
                    'KAB. BUTON',
                    'KAB. KONAWE SELATAN',
                    'KAB. KONAWE UTARA',
                    'KAB. KOLAKA TIMUR',
                    'KAB. KONAWE KEPULAUAN',
                    'KAB. MUNA BARAT',
                    'KAB. BUTON TENGAH',
                    'KAB. BUTON SELATAN',
                    'KOTA KENDARI',
                    'KOTA BAU BAU',
                ];
                break;

            case "Gorontalo":
                return [
                    'KAB. GORONTALO',
                    'KAB. BOALEMO',
                    'KAB. BONE BOLANGO',
                    'KAB. PAHUWATO',
                    'KAB. GORONTALO UTARA',
                    'KOTA GORONTALO',
                ];
                break;

            case "Sulawesi Barat":
                return [
                    'KAB. PASANGKAYU',
                    'KAB. MAMUJU',
                    'KAB. MAMASA',
                    'KAB. POLEWALI MANDAR',
                    'KAB. MAJENE',
                    'KAB. MAMUJU TENGAH',

                ];
                break;

            case "Maluku":
                return [
                    'KAB. MALUKU TENGAH',
                    'KAB. MALUKU TENGGARA',
                    'KAB. KEPULAUAN TANIMBAR',
                    'KAB. BURU',
                    'KAB. SERAM BAGIAN TIMUR',
                    'KAB. SERAM BAGIAN BARAT',
                    'KAB. KEPULAUAN ARU',
                    'KAB. MALUKU BARAT DAYA',
                    'KAB. BURU SELATAN',
                    'KOTA AMBON',
                    'KOTA TUAL',
                ];
                break;

            case "Maluku Utara":
                return [
                    'KAB. HALMAHERA BARAT',
                    'KAB. HALMAHERA SELATAN',
                    'KAB. KEPULAUAN SULA',
                    'KAB. HALMAHERA TENGAH',
                    'KAB. HALMAHERA UTARA',
                    'KAB. HALMAHERA TIMUR',
                    'KAB. PULAU MOROTAI',
                    'KAB. PULAU TALIABU',
                    'KOTA TERNATE',
                    'KOTA TIDORE KEPULAUAN',
                ];
                break;

            case "Papua":
                return [
                    'KAB. MERAUKE',
                    'KAB. JAYAWIJAYA',
                    'KAB. JAYAPURA',
                    'KAB. NABIRE',
                    'KAB. KEPULAUAN YAPEN',
                    'KAB. BIAK NUMFOR',
                    'KAB. PUNCAK JAYA',
                    'KAB. PANIAI',
                    'KAB. MIMIKA',
                    'KAB. SARMI',
                    'KAB. KEEROM',
                    'KAB. PEGUNUNGAN BINTANG',
                    'KAB. YAHUKIMO',
                    'KAB. TOLIKARA',
                    'KAB. WAROPEN',
                    'KAB. BOVEN DIGOEL',
                    'KAB. MAPPI',
                    'KAB. ASMAT',
                    'KAB. SUPIORI',
                    'KAB. MAMBERAMO RAYA',
                    'KAB. MAMBERAMO TENGAH',
                    'KAB. YALIMO',
                    'KAB. LANNY JAYA',
                    'KAB. NDUGA',
                    'KAB. PUNCAK',
                    'KAB. DOGIYAI',
                    'KAB. INTAN JAYA',
                    'KAB. DEIYAI',
                    'KOTA JAYAPURA',
                ];
                break;

            case "Papua Barat":
                return [
                    'KAB. SORONG',
                    'KAB. MANOKWARI',
                    'KAB. FAK FAK',
                    'KAB. MANOKWARI SELATAN',
                    'KAB. RAJA AMPAT',
                    'KAB. TELUK BINTUNI',
                    'KAB. TELUK WONDAMA',
                    'KAB. KAIMANA',
                    'KAB. TAMBRAUW',
                    'KAB. MAYBRAT',
                    'KAB. SORONG SELATAN',
                    'KOTA SORONG',
                ];
                break;
        }
    }
}
