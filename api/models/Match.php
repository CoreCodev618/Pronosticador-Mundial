<?php
/**
 * Modelo de Partido
 */

class Match {
    private $conn;
    private $table = 'matches';

    public $id;
    public $tournament_id;
    public $stage;
    public $group;
    public $match_day;
    public $match_date;
    public $home_team_id;
    public $away_team_id;
    public $home_score;
    public $away_score;
    public $home_ht_score;
    public $away_ht_score;
    public $home_penalties;
    public $away_penalties;
    public $stadium_id;
    public $referee_id;
    public $attendance;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getById($id) {
        $query = "SELECT m.*, 
                    ht.name as home_team_name, ht.code as home_team_code, 
                    ht.flag_url as home_flag, ht.elo_rating as home_elo,
                    ht.fifa_ranking as home_ranking,
                    at.name as away_team_name, at.code as away_team_code, 
                    at.flag_url as away_flag, at.elo_rating as away_elo,
                    at.fifa_ranking as away_ranking,
                    s.name as stadium_name, s.city as stadium_city,
                    t.year as tournament_year
                  FROM {$this->table} m
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN stadiums s ON m.stadium_id = s.id
                  LEFT JOIN tournaments t ON m.tournament_id = t.id
                  WHERE m.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUpcoming($limit = 10) {
        $query = "SELECT m.*, 
                    ht.name as home_team_name, ht.code as home_team_code, ht.flag_url as home_flag,
                    at.name as away_team_name, at.code as away_team_code, at.flag_url as away_flag,
                    s.name as stadium_name, t.year as tournament_year
                  FROM {$this->table} m
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN stadiums s ON m.stadium_id = s.id
                  LEFT JOIN tournaments t ON m.tournament_id = t.id
                  WHERE m.status = 'scheduled'
                  ORDER BY m.match_date ASC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecent($limit = 10) {
        $query = "SELECT m.*, 
                    ht.name as home_team_name, ht.code as home_team_code, ht.flag_url as home_flag,
                    at.name as away_team_name, at.code as away_team_code, at.flag_url as away_flag,
                    s.name as stadium_name, t.year as tournament_year
                  FROM {$this->table} m
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN stadiums s ON m.stadium_id = s.id
                  LEFT JOIN tournaments t ON m.tournament_id = t.id
                  WHERE m.status = 'finished'
                  ORDER BY m.match_date DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByTeam($teamId, $limit = 10) {
        $query = "SELECT m.*, 
                    ht.name as home_team_name, ht.code as home_team_code, ht.flag_url as home_flag,
                    at.name as away_team_name, at.code as away_team_code, at.flag_url as away_flag,
                    t.year as tournament_year
                  FROM {$this->table} m
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN tournaments t ON m.tournament_id = t.id
                  WHERE (m.home_team_id = :team_id OR m.away_team_id = :team_id2)
                  AND m.status = 'finished'
                  ORDER BY m.match_date DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':team_id', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':team_id2', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHeadToHead($team1Id, $team2Id, $limit = 10) {
        $query = "SELECT m.*, 
                    ht.name as home_team_name, ht.code as home_team_code,
                    at.name as away_team_name, at.code as away_team_code,
                    t.year as tournament_year
                  FROM {$this->table} m
                  JOIN teams ht ON m.home_team_id = ht.id
                  JOIN teams at ON m.away_team_id = at.id
                  LEFT JOIN tournaments t ON m.tournament_id = t.id
                  WHERE ((m.home_team_id = :team1 AND m.away_team_id = :team2)
                      OR (m.home_team_id = :team2 AND m.away_team_id = :team1))
                  AND m.status = 'finished'
                  ORDER BY m.match_date DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':team1', $team1Id, PDO::PARAM_INT);
        $stmt->bindParam(':team2', $team2Id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateScore($id, $homeScore, $awayScore, $homeHt = null, $awayHt = null) {
        $query = "UPDATE {$this->table} 
                  SET home_score = :home_score, away_score = :away_score,
                      home_ht_score = :home_ht, away_ht_score = :away_ht,
                      status = 'finished'
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':home_score', $homeScore, PDO::PARAM_INT);
        $stmt->bindParam(':away_score', $awayScore, PDO::PARAM_INT);
        $stmt->bindParam(':home_ht', $homeHt);
        $stmt->bindParam(':away_ht', $awayHt);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getStats($id) {
        $query = "SELECT * FROM player_match_stats WHERE match_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getForm($teamId, $matches = 5) {
        $query = "SELECT m.*, 
                    CASE 
                        WHEN m.home_team_id = :team_id THEN 
                            CASE WHEN m.home_score > m.away_score THEN 'W'
                                 WHEN m.home_score = m.away_score THEN 'D'
                                 ELSE 'L' END
                        ELSE
                            CASE WHEN m.away_score > m.home_score THEN 'W'
                                 WHEN m.home_score = m.away_score THEN 'D'
                                 ELSE 'L' END
                    END as result,
                    CASE 
                        WHEN m.home_team_id = :team_id2 THEN m.home_score
                        ELSE m.away_score
                    END as goals_for,
                    CASE 
                        WHEN m.home_team_id = :team_id3 THEN m.away_score
                        ELSE m.home_score
                    END as goals_against
                  FROM {$this->table} m
                  WHERE (m.home_team_id = :team_id4 OR m.away_team_id = :team_id5)
                  AND m.status = 'finished'
                  ORDER BY m.match_date DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':team_id', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':team_id2', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':team_id3', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':team_id4', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':team_id5', $teamId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $matches, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
