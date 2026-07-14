<?php
/**
 * Modelo de Equipo
 */

class Team {
    private $conn;
    private $table = 'teams';

    public $id;
    public $name;
    public $code;
    public $flag_url;
    public $confederation;
    public $fifa_ranking;
    public $elo_rating;
    public $world_cup_titles;
    public $best_finish;
    public $first_appearance;
    public $total_world_cups;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY fifa_ranking ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByCode($code) {
        $query = "SELECT * FROM {$this->table} WHERE code = :code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByConfederation($confederation) {
        $query = "SELECT * FROM {$this->table} WHERE confederation = :confederation ORDER BY fifa_ranking ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':confederation', $confederation);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search($search) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE name LIKE :search OR code LIKE :search 
                  ORDER BY fifa_ranking ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':search', "%$search%");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats($teamId, $tournamentId = null) {
        $query = "SELECT * FROM team_tournament_stats WHERE team_id = :team_id";
        $params = [':team_id' => $teamId];

        if ($tournamentId) {
            $query .= " AND tournament_id = :tournament_id";
            $params[':tournament_id'] = $tournamentId;
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHeadToHead($team1Id, $team2Id) {
        $query = "SELECT * FROM head_to_head 
                  WHERE (team1_id = :team1 AND team2_id = :team2)
                     OR (team1_id = :team2 AND team2_id = :team1)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':team1', $team1Id, PDO::PARAM_INT);
        $stmt->bindParam(':team2', $team2Id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Normalizar para que team1 siempre sea el equipo solicitado
        if ($result && $result['team1_id'] != $team1Id) {
            $result = [
                'team1_id' => $team1Id,
                'team2_id' => $team2Id,
                'total_matches' => $result['total_matches'],
                'team1_wins' => $result['team2_wins'],
                'draws' => $result['draws'],
                'team2_wins' => $result['team1_wins'],
                'team1_goals' => $result['team2_goals'],
                'team2_goals' => $result['team1_goals'],
                'last_meeting_date' => $result['last_meeting_date'],
                'last_meeting_tournament' => $result['last_meeting_tournament']
            ];
        }

        return $result;
    }

    public function compare($team1Id, $team2Id) {
        $team1 = $this->getById($team1Id);
        $team2 = $this->getById($team2Id);
        $h2h = $this->getHeadToHead($team1Id, $team2Id);

        // Estadísticas recientes
        $stats1 = $this->getStats($team1Id);
        $stats2 = $this->getStats($team2Id);

        // Calcular promedios de los últimos mundiales
        $avg1 = $this->calculateAverages($stats1);
        $avg2 = $this->calculateAverages($stats2);

        return [
            'team1' => $team1,
            'team2' => $team2,
            'head_to_head' => $h2h,
            'team1_averages' => $avg1,
            'team2_averages' => $avg2
        ];
    }

    private function calculateAverages($stats) {
        if (empty($stats)) {
            return [
                'matches_played' => 0,
                'wins' => 0,
                'draws' => 0,
                'losses' => 0,
                'goals_scored' => 0,
                'goals_conceded' => 0,
                'win_rate' => 0,
                'avg_goals_scored' => 0,
                'avg_goals_conceded' => 0
            ];
        }

        $total = count($stats);
        $totals = array_reduce($stats, function($carry, $item) {
            $carry['matches_played'] += $item['matches_played'];
            $carry['wins'] += $item['wins'];
            $carry['draws'] += $item['draws'];
            $carry['losses'] += $item['losses'];
            $carry['goals_scored'] += $item['goals_scored'];
            $carry['goals_conceded'] += $item['goals_conceded'];
            return $carry;
        }, [
            'matches_played' => 0, 'wins' => 0, 'draws' => 0,
            'losses' => 0, 'goals_scored' => 0, 'goals_conceded' => 0
        ]);

        $totals['win_rate'] = $totals['matches_played'] > 0 
            ? round(($totals['wins'] / $totals['matches_played']) * 100, 2) 
            : 0;
        $totals['avg_goals_scored'] = $totals['matches_played'] > 0 
            ? round($totals['goals_scored'] / $totals['matches_played'], 2) 
            : 0;
        $totals['avg_goals_conceded'] = $totals['matches_played'] > 0 
            ? round($totals['goals_conceded'] / $totals['matches_played'], 2) 
            : 0;

        return $totals;
    }

    public function updateElo($id, $newRating) {
        $query = "UPDATE {$this->table} SET elo_rating = :rating WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':rating', $newRating);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
