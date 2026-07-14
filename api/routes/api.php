<?php
/**
 * Router centralizado de la API
 */

// Obtener la ruta solicitada
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', trim($uri, '/'));

// El primer segmento después de 'api' es el recurso
// Ejemplo: /api/auth/login -> ['api', 'auth', 'login']
$resource = isset($uri[1]) ? $uri[1] : '';
$action = isset($uri[2]) ? $uri[2] : '';
$id = isset($uri[3]) ? $uri[3] : '';

// Cargar configuración y helpers
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/validator.php';

// Conectar a la base de datos
$database = new Database();
$db = $database->getConnection();

// Router
switch ($resource) {
    // ==================== AUTH ====================
    case 'auth':
        require_once __DIR__ . '/../controllers/AuthController.php';
        $controller = new AuthController($db);

        if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } elseif ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } elseif ($action === 'me' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller->me();
        } elseif ($action === 'profile' && $_SERVER['REQUEST_METHOD'] === 'PUT') {
            $controller->updateProfile();
        } elseif ($action === 'leaderboard' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller->leaderboard();
        } else {
            jsonError('Endpoint no encontrado', 404);
        }
        break;

    // ==================== TEAMS ====================
    case 'teams':
        require_once __DIR__ . '/../controllers/TeamController.php';
        $controller = new TeamController($db);

        if (empty($action)) {
            $controller->index();
        } elseif (is_numeric($action)) {
            if ($id === 'compare' && isset($_GET['vs'])) {
                $controller->compare($action, $_GET['vs']);
            } elseif ($id === 'h2h' && isset($_GET['vs'])) {
                $controller->headToHead($action, $_GET['vs']);
            } else {
                $controller->show($action);
            }
        } else {
            jsonError('Endpoint no encontrado', 404);
        }
        break;

    // ==================== MATCHES ====================
    case 'matches':
        require_once __DIR__ . '/../controllers/MatchController.php';
        $controller = new MatchController($db);

        if (empty($action)) {
            $controller->index();
        } elseif (is_numeric($action)) {
            if ($id === 'h2h' && isset($_GET['vs'])) {
                $controller->headToHead($action, $_GET['vs']);
            } elseif ($id === 'form') {
                $controller->form($action);
            } elseif ($id === 'stats') {
                require_once __DIR__ . '/../models/Match.php';
                $match = new Match($db);
                jsonSuccess($match->getStats($action));
            } else {
                $controller->show($action);
            }
        } elseif ($action === 'upcoming') {
            $controller->index();
        } elseif ($action === 'recent') {
            $controller->index();
        } elseif ($action === 'team' && is_numeric($id)) {
            $controller->byTeam($id);
        } elseif ($action === 'standings' && is_numeric($id)) {
            $controller->standings($id);
        } elseif ($action === 'bracket' && is_numeric($id)) {
            $controller->bracket($id);
        } else {
            jsonError('Endpoint no encontrado', 404);
        }
        break;

    // ==================== PREDICTIONS ====================
    case 'predictions':
        require_once __DIR__ . '/../controllers/PredictionController.php';
        $controller = new PredictionController($db);

        if (empty($action) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->create();
        } elseif ($action === 'my') {
            $controller->myPredictions();
        } elseif ($action === 'match' && is_numeric($id)) {
            $controller->matchStats($id);
        } elseif ($action === 'match' && is_numeric($id) && $id === 'predictions') {
            $controller->matchPredictions($id);
        } elseif ($action === 'evaluate' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->evaluateAll();
        } else {
            jsonError('Endpoint no encontrado', 404);
        }
        break;

    // ==================== SIMULATIONS ====================
    case 'simulate':
        require_once __DIR__ . '/../controllers/SimulationController.php';
        $controller = new SimulationController($db);

        if ($action === 'match' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->simulateMatch();
        } elseif ($action === 'tournament' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->simulateTournament();
        } elseif ($action === 'history') {
            $controller->history();
        } elseif ($action === 'recent') {
            $controller->recent();
        } else {
            jsonError('Endpoint no encontrado', 404);
        }
        break;

    // ==================== TOURNAMENTS ====================
    case 'tournaments':
        require_once __DIR__ . '/../models/Tournament.php';
        $tournament = new Tournament($db);

        if (empty($action)) {
            jsonSuccess($tournament->getAll());
        } elseif (is_numeric($action)) {
            jsonSuccess($tournament->getById($action));
        } elseif ($action === 'year' && is_numeric($id)) {
            $result = $tournament->getByYear($id);
            if ($result) {
                jsonSuccess($result);
            } else {
                jsonError('Torneo no encontrado', 404);
            }
        } else {
            jsonError('Endpoint no encontrado', 404);
        }
        break;

    // ==================== HEALTH CHECK ====================
    case 'health':
        jsonSuccess([
            'status' => 'ok',
            'api_version' => '1.0.0',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        break;

    default:
        jsonError('API no encontrada. Usa /api/health para verificar el estado.', 404);
        break;
}
