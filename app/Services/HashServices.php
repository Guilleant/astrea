<?php

namespace App\Services;

class HashServices
{
    public static function getHashids()
    {
        return new \Hashids\Hashids(env('HASHIDS_SALT'), env('HASHIDS_LENGTH'));
    }

    public static function encodedId($id)
    {
        return self::getHashids()->encode($id);
    }

    public static function decodeId($hash)
    {
        return self::getHashids()->decode($hash)[0];
    }
}