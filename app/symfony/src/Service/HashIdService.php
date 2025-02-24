<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class HashIdService
{
    private string $salt;

    public function __construct(
        private readonly ParameterBagInterface $params
    ) {
        $this->salt = $this->params->get('kernel.secret');
    }

    public function encode(int $id): string
    {
        $data = $id . $this->salt;
        $hash = hash('sha256', $data);
        
        $token = base64_encode($id . '|' . substr($hash, 0, 16));
        
        return rtrim(strtr($token, '+/', '-_'), '=');
    }

    public function decode(string $hash): ?int
    {
        try {
            $token = base64_decode(str_pad(strtr($hash, '-_', '+/'), strlen($hash) % 4, '='));
            
            [$id, $checkHash] = explode('|', $token);
            
            $expectedHash = substr(hash('sha256', $id . $this->salt), 0, 16);
            
            if ($checkHash === $expectedHash) {
                return (int) $id;
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
