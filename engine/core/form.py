"""
Módulo de Análisis de Forma Reciente
"""


# Pesos para cada resultado reciente (más reciente = mayor peso)
FORM_WEIGHTS = {
    'W': 1.0,    # Victoria
    'D': 0.4,    # Empate
    'L': 0.0     # Derrota
}

# Pesos por posición en la secuencia (más reciente = mayor peso)
RECENCY_WEIGHTS = [1.0, 0.85, 0.7, 0.55, 0.4, 0.3, 0.2, 0.15, 0.1, 0.05]


def calculate_form_score(results: list) -> float:
    """
    Calcula un score de forma basado en resultados recientes.
    
    Args:
        results: Lista de resultados ['W', 'D', 'L', ...] (más reciente primero)
    
    Returns:
        Score de forma (0-100)
    """
    if not results:
        return 50.0  # Valor por defecto si no hay datos
    
    total_score = 0
    total_weight = 0
    
    for i, result in enumerate(results[:10]):  # Últimos 10 partidos
        form_weight = FORM_WEIGHTS.get(result, 0.5)
        recency_weight = RECENCY_WEIGHTS[i] if i < len(RECENCY_WEIGHTS) else 0.05
        
        total_score += form_weight * recency_weight
        total_weight += recency_weight
    
    if total_weight == 0:
        return 50.0
    
    # Normalizar a 0-100
    normalized_score = (total_score / total_weight) * 100
    return round(normalized_score, 2)


def calculate_goals_trend(goals_for: list, goals_against: list) -> dict:
    """
    Analiza la tendencia de goles en los últimos partidos.
    
    Args:
        goals_for: Lista de goles anotados (más reciente primero)
        goals_against: Lista de goles recibidos (más reciente primero)
    
    Returns:
        dict con promedios y tendencias
    """
    if not goals_for or not goals_against:
        return {
            'avg_scored': 1.3,
            'avg_conceded': 1.2,
            'trend': 'stable'
        }
    
    # Promedio de los últimos 5 partidos
    recent_scored = goals_for[:5]
    recent_conceded = goals_against[:5]
    
    avg_scored = sum(recent_scored) / len(recent_scored)
    avg_conceded = sum(recent_conceded) / len(recent_conceded)
    
    # Tendencia (comparar últimos 3 vs anteriores 3)
    if len(goals_for) >= 6:
        recent_3_scored = sum(goals_for[:3]) / 3
        previous_3_scored = sum(goals_for[3:6]) / 3
        
        if recent_3_scored > previous_3_scored * 1.2:
            trend = 'improving'
        elif recent_3_scored < previous_3_scored * 0.8:
            trend = 'declining'
        else:
            trend = 'stable'
    else:
        trend = 'stable'
    
    return {
        'avg_scored': round(avg_scored, 2),
        'avg_conceded': round(avg_conceded, 2),
        'trend': trend
    }


def form_prediction(home_form: list, away_form: list,
                    home_goals_for: list = None, home_goals_against: list = None,
                    away_goals_for: list = None, away_goals_against: list = None) -> dict:
    """
    Predicción basada en la forma reciente de ambos equipos.
    """
    home_score = calculate_form_score(home_form)
    away_score = calculate_form_score(away_form)
    
    # Calcular tendencias de goles
    home_trend = calculate_goals_trend(
        home_goals_for or [], home_goals_against or []
    )
    away_trend = calculate_goals_trend(
        away_goals_for or [], away_goals_against or []
    )
    
    # Ventaja de forma
    form_advantage = (home_score - away_score) / 100
    
    # Probabilidades basadas en forma
    base_home = 0.45 + form_advantage * 0.3
    base_away = 0.30 - form_advantage * 0.3
    base_draw = 0.25
    
    # Ajustar por tendencias de goles
    if home_trend['trend'] == 'improving':
        base_home += 0.05
    elif home_trend['trend'] == 'declining':
        base_home -= 0.05
    
    if away_trend['trend'] == 'improving':
        base_away += 0.05
    elif away_trend['trend'] == 'declining':
        base_away -= 0.05
    
    # Normalizar
    total = base_home + base_draw + base_away
    base_home = max(0.1, base_home / total)
    base_draw = max(0.15, base_draw / total)
    base_away = max(0.1, base_away / total)
    
    total = base_home + base_draw + base_away
    home_win = round((base_home / total) * 100, 2)
    draw = round((base_draw / total) * 100, 2)
    away_win = round((base_away / total) * 100, 2)
    
    # Predicción de goles
    predicted_home_goals = round((home_trend['avg_scored'] + away_trend['avg_conceded']) / 2)
    predicted_away_goals = round((away_trend['avg_scored'] + home_trend['avg_conceded']) / 2)
    
    return {
        'home_win': home_win,
        'draw': draw,
        'away_win': away_win,
        'predicted_score': f"{max(0, predicted_home_goals)}-{max(0, predicted_away_goals)}",
        'home_form_score': home_score,
        'away_form_score': away_score,
        'home_trend': home_trend['trend'],
        'away_trend': away_trend['trend']
    }
