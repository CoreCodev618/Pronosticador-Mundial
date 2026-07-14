<?php
/**
 * Controller de Partidos
 */

require_once __DIR__ . '/../models/Match.php';
require_once __DIR__ . '/../models/Tournament.php';

class MatchController {
    private $db;
    private $match;
    private $tournament;

    public function __construct($db) {
        $this->db = $db;
        $this->match = new Match($db);
        $this->tournament = new Tournament($db);
    }

    public function index() {
        $tournamentId = isset($_GET['tournament_id']) ? (int)$_GET['tournament_id'] : null;
        $stage = isset($_GET['stage']) ? $_GET['stage'] : null;
        $group = isset($_GET['group']) ? $_GET['group'] : null;
        $status = isset($_GET['status']) ? $_GET['status'] : null;

        if ($tournamentId) {
            $matches = $this->tournament->getMatches($tournamentId, $stage, $group);
            if ($status) {
                $matches = array_filter($matches, function($m) use ($status) {
                    return $m['status'] === $status;
                });
            }
        } elseif ($status === 'upcoming') {
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $matches = $this->match->getUpcoming($limit);
        } elseif ($status === 'recent') {
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $matches = $this->match->getRecent($limit);
        } else {
            $matches = $this->match->getUpcoming(20);
        }

        jsonSuccess(array_values($matches));
    }

    public function show($id) {
        $match = $this->match->getById($id);

        if (!$match) {
            jsonError('Partido no encontrado', 404);
        }

        // Agregar estadísticas si el partido terminó
        if ($match['status'] === 'finished') {
            $match['stats'] = $this->match->getStats($id);
        }

        jsonSuccess($match);
    }

    public function headToHead($team1Id, $team2Id) {
        $matches = $this->match->getHeadToHead($team1Id, $team2Id);
        jsonSuccess($matches);
    }

    public function byTeam($teamId) {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $matches = $this->match->getByTeam($teamId, $limit);
        jsonSuccess($matches);
    }

    public function form($teamId) {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $form = $this->match->getForm($teamId, $limit);
        jsonSuccess($form);
    }

    public function standings($tournamentId) {
        $group = isset($_GET['group']) ? $_GET['group'] : null;
        $standings = $this->tournament->getStandings($tournamentId, $group);
        jsonSuccess($standings);
    }

    public function bracket($tournamentId) {
        $bracket = $this->tournament->getBracket($tournamentId);
        jsonSuccess($bracket);
    }
}
