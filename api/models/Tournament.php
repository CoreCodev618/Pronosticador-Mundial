<?php
/**
 * Modelo de Mundial
 */

class Tournament {
    private $conn;
    private $table = 'tournaments';

    public $id;
    public $year;
    public $host_country;
    public $champion_id;
    public $runner_up_id;
    public $third_place_id;
    public $total_goals;
    public $total_matches;
    public $total_teams;
    public $total_attendance;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT t.*, 
                    ch.name as champion_name, ch.code as champion_code,
                    ru.name as runner_up_name, ru.code as runner_up_code,
                    th.name as third_name, th.code as third_code
                  FROM {$this->table} t
                  LEFT JOIN teams ch ON t.champion_id = ch.id
                  LEFT JOIN teams ru ON t.runner_up_id = ru.id
                  LEFT JOIN teams th ON t.third_place_id = th.id
                  ORDER BY t.year DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT t.*, 
                    ch.name as champion_name, ch.code as champion_code,
                    ru.name as runner_up_name, ru.code as runner_up_code,
                    th.name as third_name, th.code as third_code
                  FROM {$this->table} t
                  LEFT JOIN teams ch ON t.champion_id = ch.id
                  LEFT JOIN teams ru ON t.runner_up_id = ru.id
                  LEFT JOIN teams th ON t.third_place_id = th.id
                  WHERE t.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByYear($year) {
        $query = "SELECT t.*, 
                    ch.name as champion_name, ch.code as champion_code,
                    ru.name as runner_up_name, ru.code as runner_up_code,
                    th.name as third_name, th.code as third_code
                  FROM {$this->table} t
                  LEFT JOIN teams ch ON t.champion_id = ch.id
                  LEFT JOIN teams ru ON t.runner_up_id = ru.id
                  LEFT JOIN teams th ON t.third_place_id = th.id
                  WHERE t.year = :year";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getMatches($tournamentId, $stage = null, $group = null) {
        $query = "SELECT m.*, 
                    ht.name as home_team_name, ht.code as home_team_code, ht.flag_url as home_flag,
                    at.name as away_team_name, at.code as away_team_code, at.flag_url as away_flag,
                    s.name as stadium_name, s.city as stadium_city
                  FROM matches m
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN stadiums s ON m.stadium_id = s.id
                  WHERE m.tournament_id = :tournament_id";
        $params = [':tournament_id' => $tournamentId];

        if ($stage) {
            $query .= " AND m.stage = :stage";
            $params[':stage'] = $stage;
        }

        if ($group) {
            $query .= " AND m.`group` = :group";
            $params[':group'] = $group;
        }

        $query .= " ORDER BY m.match_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStandings($tournamentId, $group = null) {
        $query = "SELECT 
                    t.id, t.name, t.code, t.flag_url,
                    COALESCE(SUM(CASE 
                        WHEN (m.home_team_id = t.id AND m.home_score > m.away_score) OR 
                             (m.away_team_id = t.id AND m.away_score > m.home_score) 
                        THEN 3 
                        WHEN m.home_score = m.away_score THEN 1 
                        ELSE 0 
                    END), 0) as points,
                    COUNT(m.id) as played,
                    SUM(CASE 
                        WHEN (m.home_team_id = t.id AND m.home_score > m.away_score) OR 
                             (m.away_team_id = t.id AND m.away_score > m.home_score) 
                        THEN 1 ELSE 0 
                    END) as wins,
                    SUM(CASE WHEN m.home_score = m.away_score THEN 1 ELSE 0 END) as draws,
                    SUM(CASE 
                        WHEN (m.home_team_id = t.id AND m.home_score < m.away_score) OR 
                             (m.away_team_id = t.id AND m.away_score < m.home_score) 
                        THEN 1 ELSE 0 
                    END) as losses,
                    SUM(CASE 
                        WHEN m.home_team_id = t.id THEN m.home_score 
                        ELSE m.away_score 
                    END) as goals_for,
                    SUM(CASE 
                        WHEN m.home_team_id = t.id THEN m.away_score 
                        ELSE m.home_score 
                    END) as goals_against,
                    (SUM(CASE 
                        WHEN m.home_team_id = t.id THEN m.home_score 
                        ELSE m.away_score 
                    END) - SUM(CASE 
                        WHEN m.home_team_id = t.id THEN m.away_score 
                        ELSE m.home_score 
                    END)) as goal_difference
                  FROM teams t
                  JOIN matches m ON (m.home_team_id = t.id OR m.away_team_id = t.id)
                  WHERE m.tournament_id = :tournament_id AND m.stage = 'group'
                  AND m.status = 'finished'";
        $params = [':tournament_id' => $tournamentId];

        if ($group) {
            $query .= " AND m.`group` = :group";
            $params[':group' ] = $group;
        }

        $query .= " GROUP BY t.id, t.name, t.code, t.flag_url
                    ORDER BY points DESC, goal_difference DESC, goals_for DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBracket($tournamentId) {
        $stages = ['round_of_32', 'round_of_16', 'quarter_final', 'semi_final', 'third_place', 'final'];
        $bracket = [];

        foreach ($stages as $stage) {
            $matches = $this->getMatches($tournamentId, $stage);
            $bracket[$stage] = $matches;
        }

        return $bracket;
    }
}
