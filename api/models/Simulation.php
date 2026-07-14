<?php
/**
 * Modelo de Simulación
 */

class Simulation {
    private $conn;
    private $table = 'simulations';

    public $id;
    public $user_id;
    public $simulation_type;
    public $tournament_year;
    public $home_team_id;
    public $away_team_id;
    public $predicted_winner_id;
    public $win_probability;
    public $draw_probability;
    public $loss_probability;
    public $predicted_score;
    public $elo_prediction;
    public $poisson_prediction;
    public $form_prediction;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table} 
                  (user_id, simulation_type, tournament_year, home_team_id, away_team_id,
                   predicted_winner_id, win_probability, draw_probability, loss_probability,
                   predicted_score, elo_prediction, poisson_prediction, form_prediction)
                  VALUES 
                  (:user_id, :simulation_type, :tournament_year, :home_team_id, :away_team_id,
                   :predicted_winner_id, :win_probability, :draw_probability, :loss_probability,
                   :predicted_score, :elo_prediction, :poisson_prediction, :form_prediction)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':simulation_type', $data['simulation_type']);
        $stmt->bindParam(':tournament_year', $data['tournament_year']);
        $stmt->bindParam(':home_team_id', $data['home_team_id']);
        $stmt->bindParam(':away_team_id', $data['away_team_id']);
        $stmt->bindParam(':predicted_winner_id', $data['predicted_winner_id']);
        $stmt->bindParam(':win_probability', $data['win_probability']);
        $stmt->bindParam(':draw_probability', $data['draw_probability']);
        $stmt->bindParam(':loss_probability', $data['loss_probability']);
        $stmt->bindParam(':predicted_score', $data['predicted_score']);
        $stmt->bindParam(':elo_prediction', $data['elo_prediction']);
        $stmt->bindParam(':poisson_prediction', $data['poisson_prediction']);
        $stmt->bindParam(':form_prediction', $data['form_prediction']);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return ['success' => true, 'simulation_id' => $this->id];
        }
        return ['success' => false, 'error' => 'Error al guardar simulación'];
    }

    public function getByUser($userId, $limit = 20) {
        $query = "SELECT s.*, 
                    ht.name as home_team_name, ht.code as home_team_code,
                    at.name as away_team_name, at.code as away_team_code,
                    pw.name as predicted_winner_name
                  FROM {$this->table} s
                  JOIN teams ht ON s.home_team_id = ht.id
                  JOIN teams at ON s.away_team_id = at.id
                  LEFT JOIN teams pw ON s.predicted_winner_id = pw.id
                  WHERE s.user_id = :user_id
                  ORDER BY s.created_at DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecent($limit = 10) {
        $query = "SELECT s.*, 
                    ht.name as home_team_name, ht.code as home_team_code,
                    at.name as away_team_name, at.code as away_team_code,
                    pw.name as predicted_winner_name,
                    u.username
                  FROM {$this->table} s
                  JOIN teams ht ON s.home_team_id = ht.id
                  JOIN teams at ON s.away_team_id = at.id
                  LEFT JOIN teams pw ON s.predicted_winner_id = pw.id
                  LEFT JOIN users u ON s.user_id = u.id
                  ORDER BY s.created_at DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats($homeTeamId, $awayTeamId) {
        $query = "SELECT 
                    COUNT(*) as total_simulations,
                    AVG(win_probability) as avg_home_win,
                    AVG(draw_probability) as avg_draw,
                    AVG(loss_probability) as avg_away_win
                  FROM {$this->table}
                  WHERE home_team_id = :home AND away_team_id = :away";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':home', $homeTeamId, PDO::PARAM_INT);
        $stmt->bindParam(':away', $awayTeamId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
