<?php
/**
 * Controller de Predicciones
 */

require_once __DIR__ . '/../models/Prediction.php';

class PredictionController {
    private $db;
    private $prediction;

    public function __construct($db) {
        $this->db = $db;
        $this->prediction = new Prediction($db);
    }

    public function create() {
        $userData = requireAuth();
        $data = getJsonInput();
        requireFields($data, ['match_id', 'home_score', 'away_score', 'winner', 'confidence']);

        $matchId = (int)$data['match_id'];
        $homeScore = (int)$data['home_score'];
        $awayScore = (int)$data['away_score'];
        $winner = sanitizeInput($data['winner']);
        $confidence = (int)$data['confidence'];

        if (!in_array($winner, ['home', 'draw', 'away'])) {
            jsonError('Winner debe ser: home, draw, o away');
        }

        if ($confidence < 1 || $confidence > 100) {
            jsonError('La confianza debe estar entre 1 y 100');
        }

        $result = $this->prediction->create(
            $userData['user_id'],
            $matchId,
            $homeScore,
            $awayScore,
            $winner,
            $confidence
        );

        if ($result['success']) {
            jsonSuccess(['prediction_id' => $result['prediction_id']], 'Predicción creada exitosamente');
        } else {
            jsonError($result['error']);
        }
    }

    public function myPredictions() {
        $userData = requireAuth();
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

        $predictions = $this->prediction->getByUser($userData['user_id'], $limit);
        jsonSuccess($predictions);
    }

    public function matchStats($matchId) {
        $stats = $this->prediction->getStats($matchId);
        jsonSuccess($stats);
    }

    public function matchPredictions($matchId) {
        $predictions = $this->prediction->getByMatch($matchId);
        jsonSuccess($predictions);
    }

    public function evaluateAll() {
        requireAdmin();

        $pending = $this->prediction->getPendingEvaluation();
        $evaluated = 0;

        foreach ($pending as $p) {
            $result = $this->prediction->evaluate(
                $p['id'],
                $p['home_score'],
                $p['away_score']
            );
            if ($result) {
                $evaluated++;
            }
        }

        jsonSuccess(['evaluated' => $evaluated], "Se evaluaron $evaluated predicciones");
    }
}
