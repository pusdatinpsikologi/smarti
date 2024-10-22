<?php

namespace App\Services;
use Visus\Cuid2\Cuid2;

class RandomizeService
{
    public function setVerificationCode()
    {
        return random_int(100000, 999999);
    }

    public function setUniqueCode($length = 10)
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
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
}
