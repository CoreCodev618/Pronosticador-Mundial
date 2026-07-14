<?php
/**
 * Controller de Autenticación
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/validator.php';

class AuthController {
    private $db;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function register() {
        $data = getJsonInput();
        requireFields($data, ['username', 'email', 'password']);

        $username = sanitizeInput($data['username']);
        $email = sanitizeInput($data['email']);
        $password = $data['password'];
        $full_name = isset($data['full_name']) ? sanitizeInput($data['full_name']) : null;

        if (!validateUsername($username)) {
            jsonError('Nombre de usuario inválido (3-50 caracteres, solo letras, números y guiones bajos)');
        }

        if (!validateEmail($email)) {
            jsonError('Email inválido');
        }

        if (!validatePassword($password)) {
            jsonError('La contraseña debe tener al menos 6 caracteres');
        }

        $result = $this->user->register($username, $email, $password, $full_name);

        if ($result['success']) {
            $jwt = getJWT();
            $token = $jwt->generateToken($result['user_id'], $username);
            jsonSuccess([
                'token' => $token,
                'user' => $this->user->getById($result['user_id'])
            ], 'Registro exitoso');
        } else {
            jsonError($result['error']);
        }
    }

    public function login() {
        $data = getJsonInput();
        requireFields($data, ['email', 'password']);

        $email = sanitizeInput($data['email']);
        $password = $data['password'];

        $result = $this->user->login($email, $password);

        if ($result['success']) {
            $jwt = getJWT();
            $token = $jwt->generateToken(
                $result['user']['id'],
                $result['user']['username'],
                $result['user']['role']
            );
            jsonSuccess([
                'token' => $token,
                'user' => [
                    'id' => $result['user']['id'],
                    'username' => $result['user']['username'],
                    'email' => $result['user']['email'],
                    'full_name' => $result['user']['full_name'],
                    'role' => $result['user']['role'],
                    'points' => $result['user']['points'],
                    'accuracy_percentage' => $result['user']['accuracy_percentage']
                ]
            ], 'Login exitoso');
        } else {
            jsonError($result['error'], 401);
        }
    }

    public function me() {
        $userData = requireAuth();
        $user = $this->user->getById($userData['user_id']);

        if (!$user) {
            jsonError('Usuario no encontrado', 404);
        }

        jsonSuccess($user);
    }

    public function updateProfile() {
        $userData = requireAuth();
        $data = getJsonInput();

        $result = $this->user->update($userData['user_id'], $data);

        if ($result) {
            jsonSuccess($this->user->getById($userData['user_id']), 'Perfil actualizado');
        } else {
            jsonError('Error al actualizar perfil');
        }
    }

    public function leaderboard() {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $leaderboard = $this->user->getLeaderboard($limit);
        jsonSuccess($leaderboard);
    }
}
