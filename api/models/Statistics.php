<?php
/**
 * Modelo de Estadísticas
 */

class Statistics {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getTournamentStats($tournamentId) {
        $query = "SELECT 
                    COUNT(*) as total_matches,
                    SUM(home_score + away_score) as total_goals,
                    AVG(home_score + away_score) as avg_goals_per_match,
                    MAX(home_score + away_score) as highest_scoring_match,
                    SUM(CASE WHEN home_score > away_score THEN 1 ELSE 0 END) as home_wins,
                    SUM(CASE WHEN home_score = away_score THEN 1 ELSE 0 END) as draws,
                    SUM(CASE WHEN home_score < away_score THEN 1 ELSE 0 END) as away_wins
                  FROM matches
                  WHERE tournament_id = :tournament_id
                  AND status = 'finished'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tournament_id', $tournamentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTopScorers($tournamentId, $limit = 10) {
        $query = "SELECT p.name, t.name as team_name, t.code as team_code,
                    SUM(pms.goals) as total_goals,
                    SUM(pms.assists) as total_assists,
                    COUNT(DISTINCT pms.match_id) as matches_played
                  FROM player_match_stats pms
                  JOIN players p ON pms.player_id = p.id
                  JOIN teams t ON p.team_id = t.id
                  WHERE pms.match_id IN (
                      SELECT id FROM matches WHERE tournament_id = :tournament_id AND status = 'finished'
                  )
                  GROUP BY p.id, p.name, t.name, t.code
                  ORDER BY total_goals DESC, total_assists DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tournament_id', $tournamentId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTeamStats($teamId, $tournamentId = null) {
        $query = "SELECT 
                    COUNT(*) as matches_played,
                    SUM(CASE 
                        WHEN (home_team_id = :team_id AND home_score > away_score) OR 
                             (away_team_id = :team_id2 AND away_score > home_score) 
                        THEN 1 ELSE 0 
                    END) as wins,
                    SUM(CASE WHEN home_score = away_score THEN 1 ELSE 0 END) as draws,
                    SUM(CASE 
                        WHEN (home_team_id = :team_id3 AND home_score < away_score) OR 
                             (away_team_id = :team_id4 AND away_score < home_score) 
                        THEN 1 ELSE 0 
                    END) as losses,
                    SUM(CASE 
                        WHEN home_team_id = :team_id5 THEN home_score 
                        ELSE away_score 
                    END) as goals_scored,
                    SUM(CASE 
                        WHEN home_team_id = :team_id6 THEN away_score 
                        ELSE home_score 
                    END) as goals_conceded
                  FROM matches
                  WHERE (home_team_id = :team_id7 OR away_team_id = :team_id8)
                  AND status = 'finished'";
        $params = [
            ':team_id' => $teamId, ':team_id2' => $teamId,
            ':team_id3' => $teamId, ':team_id4' => $teamId,
            ':team_id5' => $teamId, ':team_id6' => $teamId,
            ':team_id7' => $teamId, ':team_id8' => $teamId
        ];

        if ($tournamentId) {
            $query .= " AND tournament_id = :tournament_id";
            $params[':tournament_id'] = $tournamentId;
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        // Calcular promedios
        if ($stats['matches_played'] > 0) {
            $stats['avg_goals_scored'] = round($stats['goals_scored'] / $stats['matches_played'], 2);
            $stats['avg_goals_conceded'] = round($stats['goals_conceded'] / $stats['matches_played'], 2);
            $stats['win_rate'] = round(($stats['wins'] / $stats['matches_played']) * 100, 2);
            $stats['points'] = ($stats['wins'] * 3) + $stats['draws'];
        } else {
            $stats['avg_goals_scored'] = 0;
            $stats['avg_goals_conceded'] = 0;
            $stats['win_rate'] = 0;
            $stats['points'] = 0;
        }

        return $stats;
    }

    public function getMatchStats($matchId) {
        $query = "SELECT 
                    SUM(pms.goals) as total_goals,
                    SUM(pms.assists) as total_assists,
                    SUM(pms.yellow_cards) as total_yellows,
                    SUM(pms.red_cards) as total_reds,
                    SUM(pms.minutes_played) as total_minutes,
                    SUM(pms.shots_on_target) as total_shots,
                    COUNT(DISTINCT pms.player_id) as players_involved
                  FROM player_match_stats pms
                  WHERE pms.match_id = :match_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getHistoricalComparison($team1Id, $team2Id) {
        $query = "SELECT 
                    COUNT(*) as total_matches,
                    SUM(CASE 
                        WHEN (home_team_id = :team1 AND home_score > away_score) OR 
                             (away_team_id = :team1 AND away_score > home_score) 
                        THEN 1 ELSE 0 
                    END) as team1_wins,
                    SUM(CASE WHEN home_score = away_score THEN 1 ELSE 0 END) as draws,
                    SUM(CASE 
                        WHEN (home_team_id = :team2 AND home_score > away_score) OR 
                             (away_team_id = :team2 AND away_score > home_score) 
                        THEN 1 ELSE 0 
                    END) as team2_wins,
                    SUM(CASE 
                        WHEN home_team_id = :team1b THEN home_score 
                        ELSE away_score 
                    END) as team1_goals,
                    SUM(CASE 
                        WHEN home_team_id = :team2b THEN home_score 
                        ELSE away_score 
                    END) as team2_goals
                  FROM matches
                  WHERE ((home_team_id = :team1c AND away_team_id = :team2c)
                      OR (home_team_id = :team2d AND away_team_id = :team1d))
                  AND status = 'finished'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':team1', $team1Id, PDO::PARAM_INT);
        $stmt->bindParam(':team2', $team2Id, PDO::PARAM_INT);
        $stmt->bindParam(':team1b', $team1Id, PDO::PARAM_INT);
        $stmt->bindParam(':team2b', $team2Id, PDO::PARAM_INT);
        $stmt->bindParam(':team1c', $team1Id, PDO::PARAM_INT);
        $stmt->bindParam(':team2c', $team2Id, PDO::PARAM_INT);
        $stmt->bindParam(':team2d', $team2Id, PDO::PARAM_INT);
        $stmt->bindParam(':team1d', $team1Id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
