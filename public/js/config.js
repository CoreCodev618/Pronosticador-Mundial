/**
 * CONFIG.JS - Configuración de la aplicación
 */

const CONFIG = {
    // URLs de la API PHP
    API_BASE: 'http://localhost/Simulador-Estadistico-Mundial/api',
    
    // URLs del microservicio Python
    FASTAPI_URL: 'http://localhost:8000',
    
    // Endpoints
    ENDPOINTS: {
        // Auth
        REGISTER: '/auth/register',
        LOGIN: '/auth/login',
        ME: '/auth/me',
        LEADERBOARD: '/auth/leaderboard',
        
        // Teams
        TEAMS: '/teams',
        TEAM: (id) => `/teams/${id}`,
        COMPARE: (id1, id2) => `/teams/${id1}/compare?vs=${id2}`,
        H2H: (id1, id2) => `/teams/${id1}/h2h?vs=${id2}`,
        
        // Matches
        MATCHES: '/matches',
        MATCH: (id) => `/matches/${id}`,
        UPCOMING: '/matches?status=upcoming',
        RECENT: '/matches?status=recent',
        STANDINGS: (tournamentId) => `/matches/standings/${tournamentId}`,
        BRACKET: (tournamentId) => `/matches/bracket/${tournamentId}`,
        
        // Predictions
        CREATE_PREDICTION: '/predictions',
        MY_PREDICTIONS: '/predictions/my',
        MATCH_PREDICTIONS: (matchId) => `/predictions/match/${matchId}`,
        
        // Simulations
        SIMULATE_MATCH: '/simulate/match',
        SIMULATE_TOURNAMENT: '/simulate/tournament',
        SIMULATION_HISTORY: '/simulate/history',
        RECENT_SIMULATIONS: '/simulate/recent',
        
        // Tournaments
        TOURNAMENTS: '/tournaments',
        TOURNAMENT_YEAR: (year) => `/tournaments/year/${year}`
    },
    
    // Configuración de predicciones
    PREDICTION: {
        METHODS: ['elo', 'poisson', 'form', 'h2h'],
        WEIGHTS: {
            elo: 0.35,
            poisson: 0.30,
            form: 0.20,
            h2h: 0.15
        }
    },
    
    // Mundial 2026
    WORLD_CUP_2026: {
        YEAR: 2026,
        HOSTS: ['Estados Unidos', 'Canadá', 'México'],
        TEAMS: 48,
        MATCHES: 104,
        GROUPS: 12
    },
    
    // Confederaciones
    CONFEDERATIONS: [
        { code: 'CONMEBOL', name: 'CONMEBOL', countries: ['Argentina', 'Brasil', 'Colombia', 'Uruguay', 'Paraguay', 'Ecuador'] },
        { code: 'UEFA', name: 'UEFA', countries: ['Francia', 'Inglaterra', 'España', 'Alemania', 'Bélgica', 'Países Bajos', 'Portugal', 'Croacia', 'Noruega', 'Suecia', 'Suiza', 'Austria'] },
        { code: 'AFC', name: 'AFC', countries: ['Japón', 'Corea del Sur', 'Arabia Saudita', 'Australia', 'Qatar', 'Irán'] },
        { code: 'CAF', name: 'CAF', countries: ['Marruecos', 'Senegal', 'Camerún', 'Costa de Marfil', 'Nigeria', 'Egipto', 'Sudáfrica', 'Ghana'] },
        { code: 'CONCACAF', name: 'CONCACAF', countries: ['México', 'Estados Unidos', 'Canadá', 'Costa Rica', 'Panamá', 'Haití'] },
        { code: 'OFC', name: 'OFC', countries: ['Nueva Zelanda'] }
    ],
    
    // Colores de las confederaciones
    CONFEDERATION_COLORS: {
        'CONMEBOL': '#34a853',
        'UEFA': '#1a73e8',
        'AFC': '#ea4335',
        'CAF': '#fbbc04',
        'CONCACAF': '#ff6d01',
        'OFC': '#46bdc6'
    }
};

// Exportar configuración
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CONFIG;
}
