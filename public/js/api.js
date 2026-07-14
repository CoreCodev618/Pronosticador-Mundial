/**
 * API.JS - Wrapper para peticiones API
 */

/**
 * Petición API genérica
 */
async function apiRequest(method, endpoint, data = null, useAuth = false) {
    const headers = {
        'Content-Type': 'application/json'
    };
    
    if (useAuth && authToken) {
        headers['Authorization'] = `Bearer ${authToken}`;
    }
    
    const options = {
        method,
        headers
    };
    
    if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(`${CONFIG.API_BASE}${endpoint}`, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, error: 'Error de conexión con el servidor' };
    }
}

/**
 * Petición al microservicio FastAPI
 */
async function fastAPIRequest(endpoint, data = null) {
    const headers = {
        'Content-Type': 'application/json'
    };
    
    const options = {
        method: data ? 'POST' : 'GET',
        headers
    };
    
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(`${CONFIG.FASTAPI_URL}${endpoint}`, options);
        return await response.json();
    } catch (error) {
        console.error('FastAPI Error:', error);
        return null;
    }
}

/**
 * Obtener todos los equipos
 */
async function getTeams(confederation = null) {
    let endpoint = CONFIG.ENDPOINTS.TEAMS;
    if (confederation) {
        endpoint += `?confederation=${confederation}`;
    }
    return await apiRequest('GET', endpoint);
}

/**
 * Obtener equipo por ID
 */
async function getTeam(id) {
    return await apiRequest('GET', CONFIG.ENDPOINTS.TEAM(id));
}

/**
 * Comparar dos equipos
 */
async function compareTeams(team1Id, team2Id) {
    return await apiRequest('GET', CONFIG.ENDPOINTS.COMPARE(team1Id, team2Id));
}

/**
 * Obtener historial directo
 */
async function getHeadToHead(team1Id, team2Id) {
    return await apiRequest('GET', CONFIG.ENDPOINTS.H2H(team1Id, team2Id));
}

/**
 * Obtener partidos próximos
 */
async function getUpcomingMatches(limit = 10) {
    return await apiRequest('GET', `${CONFIG.ENDPOINTS.UPCOMING}&limit=${limit}`);
}

/**
 * Obtener partidos recientes
 */
async function getRecentMatches(limit = 10) {
    return await apiRequest('GET', `${CONFIG.ENDPOINTS.RECENT}&limit=${limit}`);
}

/**
 * Obtener partido por ID
 */
async function getMatch(id) {
    return await apiRequest('GET', CONFIG.ENDPOINTS.MATCH(id));
}

/**
 * Obtener posiciones del torneo
 */
async function getStandings(tournamentId, group = null) {
    let endpoint = CONFIG.ENDPOINTS.STANDINGS(tournamentId);
    if (group) {
        endpoint += `?group=${group}`;
    }
    return await apiRequest('GET', endpoint);
}

/**
 * Simular partido usando FastAPI
 */
async function simulateMatchFastAPI(homeTeam, awayTeam) {
    const data = {
        home_team: {
            id: homeTeam.id,
            name: homeTeam.name,
            elo: parseFloat(homeTeam.elo_rating) || 1500,
            ranking: homeTeam.fifa_ranking || 50,
            avg_goals_scored: 1.5,
            avg_goals_conceded: 1.2
        },
        away_team: {
            id: awayTeam.id,
            name: awayTeam.name,
            elo: parseFloat(awayTeam.elo_rating) || 1500,
            ranking: awayTeam.fifa_ranking || 50,
            avg_goals_scored: 1.3,
            avg_goals_conceded: 1.4
        }
    };
    
    return await fastAPIRequest('/predict', data);
}

/**
 * Simular partido usando el backend PHP
 */
async function simulateMatchPHP(homeTeamId, awayTeamId) {
    return await apiRequest('POST', CONFIG.ENDPOINTS.SIMULATE_MATCH, {
        home_team_id: homeTeamId,
        away_team_id: awayTeamId
    }, true);
}

/**
 * Guardar predicción
 */
async function savePredictionAPI(matchId, homeScore, awayScore, winner, confidence) {
    return await authRequest('POST', CONFIG.ENDPOINTS.CREATE_PREDICTION, {
        match_id: matchId,
        home_score: homeScore,
        away_score: awayScore,
        winner: winner,
        confidence: confidence
    });
}

/**
 * Obtener mis predicciones
 */
async function getMyPredictions(limit = 50) {
    return await authRequest('GET', `${CONFIG.ENDPOINTS.MY_PREDICTIONS}?limit=${limit}`);
}

/**
 * Obtener leaderboard
 */
async function getLeaderboard(limit = 10) {
    return await apiRequest('GET', `${CONFIG.ENDPOINTS.LEADERBOARD}?limit=${limit}`);
}

/**
 * Obtener historial de simulaciones
 */
async function getSimulationHistory() {
    return await authRequest('GET', CONFIG.ENDPOINTS.SIMULATION_HISTORY);
}

/**
 * Obtener torneos
 */
async function getTournaments() {
    return await apiRequest('GET', CONFIG.ENDPOINTS.TOURNAMENTS);
}

/**
 * Obtener torneo por año
 */
async function getTournamentByYear(year) {
    return await apiRequest('GET', CONFIG.ENDPOINTS.TOURNAMENT_YEAR(year));
}
