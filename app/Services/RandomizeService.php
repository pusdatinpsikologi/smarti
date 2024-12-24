<?php

namespace App\Services;
use App\Models\User;
use Visus\Cuid2\Cuid2;

class RandomizeService
{
    public function generateUserCode(): string
    {
        $latest_code = User::query()
            ->whereLike('code', '%' . 'SMR' . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $latest_code_without_random_number = substr($latest_code, 0, -4);
            $number = (int) substr($latest_code_without_random_number, 3);
            $incremental_number = str_pad($number + 1, 2, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '01';
        }
        return 'SMR' . $incremental_number . random_int(1000, 9999);
    }

    public function setVerificationCode()
    {
        return random_int(100000, 999999);
    }

    public function setVoucherCode($length = 6)
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public function setRandomCharacter($length = 6)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public function setCuid2($length)
    {
        $cuid = new Cuid2($length);
        return $cuid->toString();
    }

    public function getBillerPasswordHash(): string
    {
        $hashed_password = hash('sha256', env('BILLER_PASSWORD'));
        $current_date = date('Ymd');
        $full_hashed_password = hash('sha256', $hashed_password . $current_date);

        return $full_hashed_password;
    }
}
