<?php
/**
 * Controller de Simulaciones
 */

require_once __DIR__ . '/../models/Simulation.php';
require_once __DIR__ . '/../models/Team.php';
require_once __DIR__ . '/../models/Match.php';
require_once __DIR__ . '/../config/api.php';

class SimulationController {
    private $db;
    private $simulation;
    private $team;
    private $match;

    public function __construct($db) {
        $this->db = $db;
        $this->simulation = new Simulation($db);
        $this->team = new Team($db);
        $this->match = new Match($db);
    }

    public function simulateMatch() {
        $data = getJsonInput();
        requireFields($data, ['home_team_id', 'away_team_id']);

        $homeTeamId = (int)$data['home_team_id'];
        $awayTeamId = (int)$data['away_team_id'];

        $homeTeam = $this->team->getById($homeTeamId);
        $awayTeam = $this->team->getById($awayTeamId);

        if (!$homeTeam || !$awayTeam) {
            jsonError('Equipo no encontrado', 404);
        }

        // Llamar al microservicio FastAPI para predicción
        $prediction = $this->callFastAPI('/predict', [
            'home_team' => [
                'id' => $homeTeam['id'],
                'name' => $homeTeam['name'],
                'elo' => (float)$homeTeam['elo_rating'],
                'ranking' => (int)$homeTeam['fifa_ranking']
            ],
            'away_team' => [
                'id' => $awayTeam['id'],
                'name' => $awayTeam['name'],
                'elo' => (float)$awayTeam['elo_rating'],
                'ranking' => (int)$awayTeam['fifa_ranking']
            ]
        ]);

        if (!$prediction) {
            // Fallback: predicción basada solo en Elo
            $prediction = $this->calculateEloPrediction($homeTeam, $awayTeam);
        }

        // Determinar ganador predicho
        $probs = [
            'home' => $prediction['home_win'],
            'draw' => $prediction['draw'],
            'away' => $prediction['away_win']
        ];
        $predictedWinner = array_search(max($probs), $probs);
        $predictedWinnerId = $predictedWinner === 'home' ? $homeTeamId : 
                            ($predictedWinner === 'away' ? $awayTeamId : null);

        // Guardar simulación
        $userData = getUserFromToken();
        $simData = [
            'user_id' => $userData ? $userData['user_id'] : null,
            'simulation_type' => 'single_match',
            'tournament_year' => 2026,
            'home_team_id' => $homeTeamId,
            'away_team_id' => $awayTeamId,
            'predicted_winner_id' => $predictedWinnerId,
            'win_probability' => $prediction['home_win'],
            'draw_probability' => $prediction['draw'],
            'loss_probability' => $prediction['away_win'],
            'predicted_score' => $prediction['predicted_score'] ?? '1-0',
            'elo_prediction' => $prediction['elo_prediction'] ?? null,
            'poisson_prediction' => $prediction['poisson_prediction'] ?? null,
            'form_prediction' => $prediction['form_prediction'] ?? null
        ];

        $this->simulation->create($simData);

        jsonSuccess([
            'home_team' => $homeTeam,
            'away_team' => $awayTeam,
            'probabilities' => [
                'home_win' => round($prediction['home_win'], 2),
                'draw' => round($prediction['draw'], 2),
                'away_win' => round($prediction['away_win'], 2)
            ],
            'predicted_score' => $prediction['predicted_score'] ?? '1-0',
            'predicted_winner' => $predictedWinner,
            'details' => [
                'elo' => $prediction['elo_prediction'] ?? null,
                'poisson' => $prediction['poisson_prediction'] ?? null,
                'form' => $prediction['form_prediction'] ?? null
            ]
        ]);
    }

    public function simulateTournament() {
        $data = getJsonInput();
        $year = isset($data['year']) ? (int)$data['year'] : 2026;

        $tournament = new Tournament($this->db);
        $tournamentData = $tournament->getByYear($year);

        if (!$tournamentData) {
            jsonError('Torneo no encontrado', 404);
        }

        // Obtener todos los equipos del torneo
        $matches = $tournament->getMatches($tournamentData['id'], 'group');
        $teamIds = [];
        foreach ($matches as $m) {
            $teamIds[$m['home_team_id']] = true;
            $teamIds[$m['away_team_id']] = true;
        }

        $teams = [];
        foreach (array_keys($teamIds) as $id) {
            $teams[] = $this->team->getById($id);
        }

        // Simular todos los partidos de grupos
        $groupResults = [];
        foreach ($matches as $m) {
            if ($m['status'] === 'finished') {
                $groupResults[] = [
                    'match_id' => $m['id'],
                    'home_team' => $m['home_team_name'],
                    'away_team' => $m['away_team_name'],
                    'home_score' => $m['home_score'],
                    'away_score' => $m['away_score'],
                    'status' => 'already_played'
                ];
            } else {
                $prediction = $this->callFastAPI('/predict', [
                    'home_team' => ['id' => $m['home_team_id'], 'elo' => 1500],
                    'away_team' => ['id' => $m['away_team_id'], 'elo' => 1500]
                ]);

                $groupResults[] = [
                    'match_id' => $m['id'],
                    'home_team' => $m['home_team_name'],
                    'away_team' => $m['away_team_name'],
                    'home_score' => $prediction['predicted_score'] ?? '1-1',
                    'away_score' => $prediction['predicted_score'] ?? '1-1',
                    'status' => 'simulated'
                ];
            }
        }

        jsonSuccess([
            'tournament_year' => $year,
            'total_teams' => count($teams),
            'group_matches' => $groupResults
        ]);
    }

    public function history() {
        $userData = requireAuth();
        $simulations = $this->simulation->getByUser($userData['user_id']);
        jsonSuccess($simulations);
    }

    public function recent() {
        $simulations = $this->simulation->getRecent(10);
        jsonSuccess($simulations);
    }

    private function callFastAPI($endpoint, $data) {
        $url = FASTAPI_URL . $endpoint;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            return json_decode($response, true);
        }
        return null;
    }

    private function calculateEloPrediction($homeTeam, $awayTeam) {
        $homeElo = (float)$homeTeam['elo_rating'];
        $awayElo = (float)$awayTeam['elo_rating'];
        $advantage = 100; // Ventaja de local

        $expectedHome = 1 / (1 + pow(10, (($awayElo - $homeElo - $advantage) / 400)));
        $expectedAway = 1 - $expectedHome;

        // Estimar goles esperados (aproximación)
        $avgGoals = 2.5;
        $homeGoals = $expectedHome * $avgGoals;
        $awayGoals = $expectedAway * $avgGoals;

        // Probabilidad de empate (aproximación)
        $drawProb = 0.25;

        return [
            'home_win' => ($expectedHome * (1 - $drawProb)) * 100,
            'draw' => $drawProb * 100,
            'away_win' => ($expectedAway * (1 - $drawProb)) * 100,
            'predicted_score' => round($homeGoals) . '-' . round($awayGoals),
            'elo_prediction' => round($homeElo) . ' vs ' . round($awayElo)
        ];
    }
}
