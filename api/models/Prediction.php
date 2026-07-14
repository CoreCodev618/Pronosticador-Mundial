<?php
/**
 * Modelo de Predicción
 */

class Prediction {
    private $conn;
    private $table = 'predictions';

    public $id;
    public $user_id;
    public $match_id;
    public $predicted_home_score;
    public $predicted_away_score;
    public $predicted_winner;
    public $confidence_level;
    public $created_at;
    public $actual_result;
    public $points_earned;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($userId, $matchId, $homeScore, $awayScore, $winner, $confidence) {
        // Verificar si ya existe una predicción para este usuario y partido
        $query = "SELECT id FROM {$this->table} WHERE user_id = :user_id AND match_id = :match_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'error' => 'Ya tienes una predicción para este partido'];
        }

        // Verificar que el partido esté programado
        $query = "SELECT status FROM matches WHERE id = :match_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->execute();
        $match = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$match || $match['status'] !== 'scheduled') {
            return ['success' => false, 'error' => 'No se puede predecir este partido'];
        }

        $query = "INSERT INTO {$this->table} 
                  (user_id, match_id, predicted_home_score, predicted_away_score, predicted_winner, confidence_level)
                  VALUES (:user_id, :match_id, :home_score, :away_score, :winner, :confidence)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->bindParam(':home_score', $homeScore, PDO::PARAM_INT);
        $stmt->bindParam(':away_score', $awayScore, PDO::PARAM_INT);
        $stmt->bindParam(':winner', $winner);
        $stmt->bindParam(':confidence', $confidence, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return ['success' => true, 'prediction_id' => $this->id];
        }
        return ['success' => false, 'error' => 'Error al crear predicción'];
    }

    public function getByUser($userId, $limit = 50) {
        $query = "SELECT p.*, 
                    m.home_score as actual_home_score, m.away_score as actual_away_score,
                    m.status as match_status, m.stage, m.`group`,
                    ht.name as home_team_name, ht.code as home_team_code,
                    at.name as away_team_name, at.code as away_team_code,
                    t.year as tournament_year
                  FROM {$this->table} p
                  JOIN matches m ON p.match_id = m.id
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN tournaments t ON m.tournament_id = t.id
                  WHERE p.user_id = :user_id
                  ORDER BY p.created_at DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByMatch($matchId) {
        $query = "SELECT p.*, u.username, u.avatar_url
                  FROM {$this->table} p
                  JOIN users u ON p.user_id = u.id
                  WHERE p.match_id = :match_id
                  ORDER BY p.confidence_level DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function evaluate($predictionId, $actualHomeScore, $actualAwayScore) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $predictionId, PDO::PARAM_INT);
        $stmt->execute();
        $prediction = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$prediction) {
            return false;
        }

        // Determinar resultado real
        if ($actualHomeScore > $actualAwayScore) {
            $actualWinner = 'home';
        } elseif ($actualHomeScore < $actualAwayScore) {
            $actualWinner = 'away';
        } else {
            $actualWinner = 'draw';
        }

        // Calcular puntos
        $points = 0;
        $result = 'incorrect';

        // Predicción exacta del ganador = 3 puntos
        if ($prediction['predicted_winner'] === $actualWinner) {
            $points = 3;
            $result = 'partial';

            // Predicción exacta del marcador = 5 puntos
            if ($prediction['predicted_home_score'] == $actualHomeScore && 
                $prediction['predicted_away_score'] == $actualAwayScore) {
                $points = 5;
                $result = 'correct';
            }
            // Predicción de goles correcta = 4 puntos
            elseif ($prediction['predicted_home_score'] == $actualHomeScore || 
                    $prediction['predicted_away_score'] == $actualAwayScore) {
                $points = 4;
            }
        }

        // Actualizar predicción
        $query = "UPDATE {$this->table} 
                  SET actual_result = :result, points_earned = :points
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':result', $result);
        $stmt->bindParam(':points', $points, PDO::PARAM_INT);
        $stmt->bindParam(':id', $predictionId, PDO::PARAM_INT);
        $stmt->execute();

        // Actualizar estadísticas del usuario
        $isCorrect = $points > 0;
        $this->conn->exec("UPDATE users SET 
            total_predictions = total_predictions + 1,
            correct_predictions = correct_predictions + " . ($isCorrect ? 1 : 0) . ",
            points = points + $points
            WHERE id = {$prediction['user_id']}");

        return ['points' => $points, 'result' => $result];
    }

    public function getStats($matchId) {
        $query = "SELECT 
                    COUNT(*) as total_predictions,
                    SUM(CASE WHEN predicted_winner = 'home' THEN 1 ELSE 0 END) as home_votes,
                    SUM(CASE WHEN predicted_winner = 'draw' THEN 1 ELSE 0 END) as draw_votes,
                    SUM(CASE WHEN predicted_winner = 'away' THEN 1 ELSE 0 END) as away_votes,
                    AVG(predicted_home_score) as avg_home_score,
                    AVG(predicted_away_score) as avg_away_score,
                    AVG(confidence_level) as avg_confidence
                  FROM {$this->table}
                  WHERE match_id = :match_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPendingEvaluation() {
        $query = "SELECT p.*, m.home_score, m.away_score
                  FROM {$this->table} p
                  JOIN matches m ON p.match_id = m.id
                  WHERE p.actual_result = 'pending'
                  AND m.status = 'finished'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
