<?php
/**
 * Helper JWT para autenticación
 */

class JWT {
    private $secret = 'MnD2xk9$vR7pLq4Wz8Jf3Bn6Yt1cH';
    private $algo = 'HS256';

    public function generateToken($userId, $username, $role = 'user') {
        $payload = [
            'iss' => 'simulador_mundial',
            'iat' => time(),
            'exp' => time() + (24 * 60 * 60), // 24 horas
            'user_id' => $userId,
            'username' => $username,
            'role' => $role
        ];
        return $this->encode($payload);
    }

    public function validateToken($token) {
        try {
            $payload = $this->decode($token);
            if ($payload['exp'] < time()) {
                return false;
            }
            return $payload;
        } catch (Exception $e) {
            return false;
        }
    }

    private function encode($payload) {
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => $this->algo]));
        $payload = $this->base64UrlEncode(json_encode($payload));
        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $this->secret, true)
        );
        return "$header.$payload.$signature";
    }

    private function decode($token) {
        list($header, $payload, $signature) = explode('.', $token);
        $validSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $this->secret, true)
        );
        if ($signature !== $validSignature) {
            throw new Exception('Invalid signature');
        }
        return json_decode($this->base64UrlDecode($payload), true);
    }

    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}

function getJWT() {
    return new JWT();
}

function getAuthorizationHeader() {
    $headers = getallheaders();
    return $headers['Authorization'] ?? $headers['authorization'] ?? null;
}

function getUserFromToken() {
    $authHeader = getAuthorizationHeader();
    if (!$authHeader) {
        return null;
    }
    
    $token = str_replace('Bearer ', '', $authHeader);
    $jwt = getJWT();
    return $jwt->validateToken($token);
}

function requireAuth() {
    $user = getUserFromToken();
    if (!$user) {
        jsonError('Token no válido o expirado', 401);
    }
    return $user;
}

function requireAdmin() {
    $user = requireAuth();
    if ($user['role'] !== 'admin') {
        jsonError('Acceso no autorizado', 403);
    }
    return $user;
}
