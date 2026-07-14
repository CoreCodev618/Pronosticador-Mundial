<?php
/**
 * Helper para respuestas JSON
 */

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError($message, $statusCode = 400) {
    jsonResponse(['success' => false, 'error' => $message], $statusCode);
}

function jsonSuccess($data, $message = 'Operación exitosa') {
    jsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}
