<?php
/**
 * Modelo de Usuario
 */

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $username;
    public $email;
    public $password_hash;
    public $full_name;
    public $avatar_url;
    public $role;
    public $total_predictions;
    public $correct_predictions;
    public $accuracy_percentage;
    public $points;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($username, $email, $password, $full_name = null) {
        // Verificar si el usuario ya existe
        $query = "SELECT id FROM {$this->table} WHERE username = :username OR email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'error' => 'Usuario o email ya existe'];
        }

        // Crear usuario
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO {$this->table} (username, email, password_hash, full_name) 
                  VALUES (:username, :email, :password_hash, :full_name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password_hash', $password_hash);
        $stmt->bindParam(':full_name', $full_name);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return ['success' => true, 'user_id' => $this->id];
        }
        return ['success' => false, 'error' => 'Error al registrar usuario'];
    }

    public function login($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return ['success' => false, 'error' => 'Credenciales inválidas'];
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'error' => 'Credenciales inválidas'];
        }

        return ['success' => true, 'user' => $user];
    }

    public function getById($id) {
        $query = "SELECT id, username, email, full_name, avatar_url, role, 
                         total_predictions, correct_predictions, accuracy_percentage, points, created_at 
                  FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStats($userId, $isCorrect) {
        $query = "UPDATE {$this->table} 
                  SET total_predictions = total_predictions + 1,
                      correct_predictions = correct_predictions + :correct,
                      accuracy_percentage = (correct_predictions + :correct2) / (total_predictions + 1) * 100,
                      points = points + :points
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $correct = $isCorrect ? 1 : 0;
        $points = $isCorrect ? 3 : 0;
        $stmt->bindParam(':correct', $correct, PDO::PARAM_INT);
        $stmt->bindParam(':correct2', $correct, PDO::PARAM_INT);
        $stmt->bindParam(':points', $points, PDO::PARAM_INT);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getLeaderboard($limit = 10) {
        $query = "SELECT id, username, full_name, avatar_url, total_predictions, 
                         correct_predictions, accuracy_percentage, points
                  FROM {$this->table}
                  WHERE total_predictions > 0
                  ORDER BY points DESC, accuracy_percentage DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];

        foreach (['full_name', 'avatar_url'] as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $query = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }
}
