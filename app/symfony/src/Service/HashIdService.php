<?php

namespace App\Service;

class HashIdService
{
    public function __construct()
    {
    }

    public function encode(int $id): string
    {
        $hash = hash('sha256', (string) $id);
        $token = base64_encode($id.'|'.substr($hash, 0, 16));

        return rtrim(strtr($token, '+/', '-_'), '=');
    }

    public function decode(string $hash): ?int
    {
        try {
            $token = base64_decode(str_pad(strtr($hash, '-_', '+/'), strlen($hash) % 4, '='));

            [$id, $checkHash] = explode('|', $token);

            $expectedHash = substr(hash('sha256', $id), 0, 16);

            if ($checkHash === $expectedHash) {
                return (int) $id;
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
