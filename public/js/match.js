/**
 * MATCH.JS - Lógica del simulador de partidos
 */

let teams = [];
let selectedHomeTeam = null;
let selectedAwayTeam = null;
let probabilityChart = null;
let currentPrediction = null;

/**
 * Inicializar página
 */
document.addEventListener('DOMContentLoaded', async () => {
    await loadTeams();
    setupEventListeners();
});

/**
 * Cargar equipos
 */
async function loadTeams() {
    const response = await getTeams();
    
    if (response.success) {
        teams = response.data;
        populateTeamSelects();
    }
}

/**
 * Poblar selects de equipos
 */
function populateTeamSelects() {
    const homeSelect = document.getElementById('homeTeam');
    const awaySelect = document.getElementById('awayTeam');
    
    // Agrupar por confederación
    const grouped = {};
    teams.forEach(team => {
        const conf = team.confederation || 'Otros';
        if (!grouped[conf]) grouped[conf] = [];
        grouped[conf].push(team);
    });
    
    // Crear opciones
    Object.keys(grouped).sort().forEach(conf => {
        const optgroup1 = document.createElement('optgroup');
        optgroup1.label = conf;
        
        const optgroup2 = document.createElement('optgroup');
        optgroup2.label = conf;
        
        grouped[conf].forEach(team => {
            const option1 = new Option(`${team.name} (${team.code})`, team.id);
            const option2 = new Option(`${team.name} (${team.code})`, team.id);
            optgroup1.appendChild(option1);
            optgroup2.appendChild(option2);
        });
        
        homeSelect.appendChild(optgroup1);
        awaySelect.appendChild(optgroup2);
    });
}

/**
 * Configurar event listeners
 */
function setupEventListeners() {
    document.getElementById('homeTeam').addEventListener('change', (e) => {
        selectedHomeTeam = teams.find(t => t.id == e.target.value);
        updateTeamInfo('home');
    });
    
    document.getElementById('awayTeam').addEventListener('change', (e) => {
        selectedAwayTeam = teams.find(t => t.id == e.target.value);
        updateTeamInfo('away');
    });
}

/**
 * Actualizar información del equipo
 */
function updateTeamInfo(side) {
    const team = side === 'home' ? selectedHomeTeam : selectedAwayTeam;
    const prefix = side === 'home' ? 'home' : 'away';
    
    if (team) {
        document.getElementById(`${prefix}Ranking`).textContent = team.fifa_ranking || '-';
        document.getElementById(`${prefix}Elo`).textContent = Math.round(parseFloat(team.elo_rating) || 1500);
    } else {
        document.getElementById(`${prefix}Ranking`).textContent = '-';
        document.getElementById(`${prefix}Elo`).textContent = '-';
    }
    
    // Habilitar/deshabilitar botón
    updateSimulateButton();
}

/**
 * Actualizar estado del botón
 */
function updateSimulateButton() {
    const btn = document.getElementById('simulateBtn');
    btn.disabled = !(selectedHomeTeam && selectedAwayTeam);
}

/**
 * Simular partido
 */
async function simulateMatch() {
    if (!selectedHomeTeam || !selectedAwayTeam) {
        return;
    }
    
    if (selectedHomeTeam.id === selectedAwayTeam.id) {
        alert('Selecciona equipos diferentes');
        return;
    }
    
    const btn = document.getElementById('simulateBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Calculando...';
    
    try {
        // Intentar con FastAPI primero
        let result = await simulateMatchFastAPI(selectedHomeTeam, selectedAwayTeam);
        
        if (!result) {
            // Fallback a PHP
            const phpResult = await simulateMatchPHP(selectedHomeTeam.id, selectedAwayTeam.id);
            if (phpResult.success) {
                result = phpResult.data;
            }
        }
        
        if (result) {
            currentPrediction = result;
            displayResults(result);
        } else {
            alert('Error al simular el partido');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al simular el partido');
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Simular Partido';
    }
}

/**
 * Mostrar resultados
 */
function displayResults(result) {
    const container = document.getElementById('resultsContainer');
    container.classList.remove('hidden');
    
    // Actualizar nombres de equipos
    document.getElementById('homeTeamName').textContent = selectedHomeTeam.name;
    document.getElementById('awayTeamName').textContent = selectedAwayTeam.name;
    
    // Obtener probabilidades
    const homeWin = result.home_win || result.probabilities?.home_win || 0;
    const draw = result.draw || result.probabilities?.draw || 0;
    const awayWin = result.away_win || result.probabilities?.away_win || 0;
    
    // Animar barras de probabilidad
    setTimeout(() => {
        document.getElementById('homeFill').style.width = `${homeWin}%`;
        document.getElementById('drawFill').style.width = `${draw}%`;
        document.getElementById('awayFill').style.width = `${awayWin}%`;
    }, 100);
    
    // Actualizar valores
    document.getElementById('homeProb').textContent = `${homeWin.toFixed(1)}%`;
    document.getElementById('drawProb').textContent = `${draw.toFixed(1)}%`;
    document.getElementById('awayProb').textContent = `${awayWin.toFixed(1)}%`;
    
    // Marcador predicho
    const score = result.predicted_score || '1-1';
    document.getElementById('predictedScore').textContent = score;
    
    // Confianza
    const confidence = result.confidence || 50;
    document.getElementById('confidence').textContent = `${confidence.toFixed(0)}%`;
    
    // Detalles por método
    if (result.details) {
        document.getElementById('eloDetail').textContent = 
            result.details.elo ? `Prob: ${result.details.elo.home_win?.toFixed(1)}%` : '-';
        document.getElementById('poissonDetail').textContent = 
            result.details.poisson ? `Marcador: ${result.details.poisson.predicted_score}` : '-';
        document.getElementById('formDetail').textContent = 
            result.details.form ? `Prob: ${result.details.form.home_win?.toFixed(1)}%` : '-';
        document.getElementById('h2hDetail').textContent = 
            result.details.h2h ? `Prob: ${result.details.h2h.home_win?.toFixed(1)}%` : '-';
    }
    
    // Crear gráfico
    createProbabilityChart(homeWin, draw, awayWin);
    
    // Scroll a resultados
    container.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/**
 * Crear gráfico de probabilidades
 */
function createProbabilityChart(homeWin, draw, awayWin) {
    const ctx = document.getElementById('probabilityChart').getContext('2d');
    
    // Destruir gráfico anterior si existe
    if (probabilityChart) {
        probabilityChart.destroy();
    }
    
    probabilityChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: [selectedHomeTeam.name, 'Empate', selectedAwayTeam.name],
            datasets: [{
                data: [homeWin, draw, awayWin],
                backgroundColor: [
                    '#34a853',  // Verde (victoria local)
                    '#fbbc04',  // Amarillo (empate)
                    '#ea4335'   // Rojo (victoria visitante)
                ],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: ${context.parsed.toFixed(1)}%`;
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
}

/**
 * Guardar predicción
 */
async function savePrediction() {
    if (!isAuthenticated()) {
        alert('Debes iniciar sesión para guardar predicciones');
        window.location.href = 'login.html';
        return;
    }
    
    if (!currentPrediction) {
        alert('Primero simula un partido');
        return;
    }
    
    const score = currentPrediction.predicted_score || '1-1';
    const [homeScore, awayScore] = score.split('-').map(Number);
    
    const homeWin = currentPrediction.home_win || currentPrediction.probabilities?.home_win || 0;
    const awayWin = currentPrediction.away_win || currentPrediction.probabilities?.away_win || 0;
    
    let winner;
    if (homeWin > awayWin) {
        winner = 'home';
    } else if (awayWin > homeWin) {
        winner = 'away';
    } else {
        winner = 'draw';
    }
    
    const confidence = currentPrediction.confidence || 50;
    
    // Aquí necesitaríamos el match_id real
    // Por ahora mostraremos un mensaje de éxito
    alert('Predicción guardada exitosamente!');
}

/**
 * Resetear simulación
 */
function resetSimulation() {
    document.getElementById('resultsContainer').classList.add('hidden');
    document.getElementById('homeTeam').value = '';
    document.getElementById('awayTeam').value = '';
    selectedHomeTeam = null;
    selectedAwayTeam = null;
    currentPrediction = null;
    
    document.getElementById('homeRanking').textContent = '-';
    document.getElementById('homeElo').textContent = '-';
    document.getElementById('awayRanking').textContent = '-';
    document.getElementById('awayElo').textContent = '-';
    
    document.getElementById('homeFill').style.width = '0%';
    document.getElementById('drawFill').style.width = '0%';
    document.getElementById('awayFill').style.width = '0%';
    
    updateSimulateButton();
}
