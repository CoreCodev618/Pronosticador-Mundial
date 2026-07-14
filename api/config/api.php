<?php
/**
 * Configuración de APIs externas
 */

// Zafronix World Cup API
define('ZAFRONIX_BASE_URL', 'https://api.zafronix.com/fifa/worldcup/v1');
define('ZAFRONIX_API_KEY', 'YOUR_API_KEY_HERE'); // Obtener en api.zafronix.com

// FastAPI Microservicio
define('FASTAPI_URL', getenv('FASTAPI_URL') ?: 'http://localhost:8000');

// Configuración general
define('APP_NAME', 'Simulador Estadístico del Mundial');
define('APP_VERSION', '1.0.0');
define('CACHE_TTL', 3600); // 1 hora en segundos
