<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jwt_lib
{
    private $secret = 'bribooks_ci3_jwt_secret_change_in_production';

    public function encode($payload, $ttl = 7200)
    {
        $header = array('typ' => 'JWT', 'alg' => 'HS256');
        $payload['iat'] = time();
        $payload['exp'] = time() + $ttl;

        $segments = array(
            $this->base64url_encode(json_encode($header)),
            $this->base64url_encode(json_encode($payload))
        );

        $signature = hash_hmac('sha256', implode('.', $segments), $this->secret, true);
        $segments[] = $this->base64url_encode($signature);

        return implode('.', $segments);
    }

    public function decode($token)
    {
        $parts = explode('.', (string) $token);
        if (count($parts) !== 3) {
            return false;
        }

        list($header, $payload, $signature) = $parts;
        $valid_signature = $this->base64url_encode(
            hash_hmac('sha256', $header.'.'.$payload, $this->secret, true)
        );

        if (!hash_equals($valid_signature, $signature)) {
            return false;
        }

        $decoded = json_decode($this->base64url_decode($payload), true);
        if (!$decoded || !isset($decoded['exp']) || $decoded['exp'] < time()) {
            return false;
        }

        return $decoded;
    }

    private function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64url_decode($data)
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
