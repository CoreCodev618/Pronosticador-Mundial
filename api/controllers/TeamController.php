<?php
/**
 * Controller de Equipos
 */

require_once __DIR__ . '/../models/Team.php';

class TeamController {
    private $db;
    private $team;

    public function __construct($db) {
        $this->db = $db;
        $this->team = new Team($db);
    }

    public function index() {
        $confederation = isset($_GET['confederation']) ? $_GET['confederation'] : null;
        $search = isset($_GET['search']) ? $_GET['search'] : null;

        if ($search) {
            $teams = $this->team->search($search);
        } elseif ($confederation) {
            $teams = $this->team->getByConfederation($confederation);
        } else {
            $teams = $this->team->getAll();
        }

        jsonSuccess($teams);
    }

    public function show($id) {
        $team = $this->team->getById($id);

        if (!$team) {
            jsonError('Equipo no encontrado', 404);
        }

        // Obtener estadísticas en mundiales
        $stats = $this->team->getStats($id);
        $team['tournament_stats'] = $stats;

        jsonSuccess($team);
    }

    public function compare($team1Id, $team2Id) {
        $comparison = $this->team->compare($team1Id, $team2Id);
        jsonSuccess($comparison);
    }

    public function headToHead($team1Id, $team2Id) {
        $h2h = $this->team->getHeadToHead($team1Id, $team2Id);

        if (!$h2h) {
            jsonSuccess([
                'team1_id' => $team1Id,
                'team2_id' => $team2Id,
                'total_matches' => 0,
                'team1_wins' => 0,
                'draws' => 0,
                'team2_wins' => 0,
                'team1_goals' => 0,
                'team2_goals' => 0
            ]);
        }

        jsonSuccess($h2h);
    }
}
