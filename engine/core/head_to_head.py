"""
Módulo de Análisis de Historial Directo (Head-to-Head)
"""


def h2h_prediction(h2h_data: dict) -> dict:
    """
    Predicción basada en el historial directo entre dos equipos.
    
    Args:
        h2h_data: Diccionario con estadísticas del historial
            - total_matches: Total de partidos jugados
            - team1_wins: Victorias del equipo local
            - draws: Empates
            - team2_wins: Victorias del equipo visitante
            - team1_goals: Goles del equipo local
            - team2_goals: Goles del equipo visitante
    
    Returns:
        dict con probabilidades y análisis
    """
    if not h2h_data or h2h_data.get('total_matches', 0) == 0:
        return {
            'home_win': 33.33,
            'draw': 33.33,
            'away_win': 33.33,
            'confidence': 0,
            'sample_size': 0,
            'analysis': 'Sin historial disponible'
        }
    
    total = h2h_data['total_matches']
    team1_wins = h2h_data.get('team1_wins', 0)
    draws = h2h_data.get('draws', 0)
    team2_wins = h2h_data.get('team2_wins', 0)
    team1_goals = h2h_data.get('team1_goals', 0)
    team2_goals = h2h_data.get('team2_goals', 0)
    
    # Calcular probabilidades históricas
    home_win_pct = (team1_wins / total) * 100
    draw_pct = (draws / total) * 100
    away_win_pct = (team2_wins / total) * 100
    
    # Calcular confianza basada en número de partidos
    # Más partidos = mayor confianza
    confidence = min(100, total * 5)  # Máximo confianza con 20+ partidos
    
    # Calcular promedio de goles
    avg_total_goals = (team1_goals + team2_goals) / total if total > 0 else 2.5
    avg_home_goals = team1_goals / total if total > 0 else 1.2
    avg_away_goals = team2_goals / total if total > 0 else 1.0
    
    # Predicción de marcador
    predicted_home = round(avg_home_goals)
    predicted_away = round(avg_away_goals)
    
    # Análisis cualitativo
    if team1_wins > team2_wins * 1.5:
        analysis = f'Dominio histórico del equipo local ({team1_wins}v vs {team2_wins}v)'
    elif team2_wins > team1_wins * 1.5:
        analysis = f'Dominio histórico del equipo visitante ({team2_wins}v vs {team1_wins}v)'
    elif abs(team1_wins - team2_wins) <= 2:
        analysis = 'Enfrentamiento equilibrado históricamente'
    else:
        analysis = 'Historial competitivo'
    
    return {
        'home_win': round(home_win_pct, 2),
        'draw': round(draw_pct, 2),
        'away_win': round(away_win_pct, 2),
        'predicted_score': f"{predicted_home}-{predicted_away}",
        'confidence': confidence,
        'sample_size': total,
        'avg_total_goals': round(avg_total_goals, 2),
        'analysis': analysis
    }


def analyze_h2h_trends(h2h_matches: list) -> dict:
    """
    Analiza tendencias en los enfrentamientos recientes.
    
    Args:
        h2h_matches: Lista de partidos recientes entre los equipos
    
    Returns:
        dict con análisis de tendencias
    """
    if not h2h_matches:
        return {
            'recent_dominant': None,
            'trend': 'unknown',
            'avg_goals': 2.5
        }
    
    # Analizar últimos 5 enfrentamientos
    recent = h2h_matches[:5]
    team1_recent_wins = 0
    team2_recent_wins = 0
    total_goals = 0
    
    for match in recent:
        home_score = match.get('home_score', 0)
        away_score = match.get('away_score', 0)
        total_goals += home_score + away_score
        
        if home_score > away_score:
            team1_recent_wins += 1
        elif away_score > home_score:
            team2_recent_wins += 1
    
    avg_goals = total_goals / len(recent) if recent else 2.5
    
    if team1_recent_wins > team2_recent_wins:
        dominant = 'home'
        trend = 'home_dominant'
    elif team2_recent_wins > team1_recent_wins:
        dominant = 'away'
        trend = 'away_dominant'
    else:
        dominant = None
        trend = 'balanced'
    
    return {
        'recent_dominant': dominant,
        'trend': trend,
        'team1_recent_wins': team1_recent_wins,
        'team2_recent_wins': team2_recent_wins,
        'avg_goals': round(avg_goals, 2)
    }
