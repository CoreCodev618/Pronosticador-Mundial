"""
Módulo de Sistema Elo Rating para predicción de partidos
"""

import math


# Constantes del sistema Elo
K_FACTOR = 32
HOME_ADVANTAGE = 100  # Puntos extra por jugar en casa


def calculate_expected_score(rating_a: float, rating_b: float) -> float:
    """
    Calcula el score esperado de un equipo contra otro.
    
    Args:
        rating_a: Rating Elo del equipo A
        rating_b: Rating Elo del equipo B
    
    Returns:
        Score esperado (0-1)
    """
    return 1 / (1 + math.pow(10, (rating_b - rating_a) / 400))


def calculate_elo_probabilities(home_elo: float, away_elo: float) -> dict:
    """
    Calcula probabilidades de victoria/empate/derrota basándose en Elo.
    
    El sistema Elo original predice solo victoria/derrota.
    Agregamos una probabilidad de empate basada en la diferencia de ratings.
    """
    # Ajustar Elo por ventaja de local
    adjusted_home_elo = home_elo + HOME_ADVANTAGE
    
    # Score esperado (probabilidad de que el local gane)
    expected_home = calculate_expected_score(adjusted_home_elo, away_elo)
    expected_away = calculate_expected_score(away_elo, adjusted_home_elo)
    
    # Estimar probabilidad de empate
    # Basado en la diferencia de ratings: más parejos = más empates
    elo_diff = abs(adjusted_home_elo - away_elo)
    
    # Función logística para probabilidad de empate
    # Empates son más probables cuando los equipos son similares
    draw_base = 0.25  # Base de empates en fútbol
    draw_adjustment = max(0, 0.15 - (elo_diff / 2000))
    draw_probability = draw_base + draw_adjustment
    
    # Normalizar para que sumen 100%
    remaining = 1 - draw_probability
    home_win = expected_home * remaining * 100
    away_win = expected_away * remaining * 100
    draw = draw_probability * 100
    
    # Redondear
    total = home_win + draw + away_win
    home_win = round(home_win * 100 / total, 2)
    draw = round(draw * 100 / total, 2)
    away_win = round(away_win * 100 / total, 2)
    
    return {
        'home_win': home_win,
        'draw': draw,
        'away_win': away_win
    }


def elo_prediction(home_elo: float, away_elo: float) -> dict:
    """
    Predicción completa usando sistema Elo.
    """
    probabilities = calculate_elo_probabilities(home_elo, away_elo)
    
    return {
        'home_win': probabilities['home_win'],
        'draw': probabilities['draw'],
        'away_win': probabilities['away_win'],
        'elo_home': round(home_elo),
        'elo_away': round(away_elo),
        'elo_diff': round(home_elo + HOME_ADVANTAGE - away_elo)
    }


def update_elo(winner_elo: float, loser_elo: float, is_draw: bool = False, 
               k_factor: int = K_FACTOR) -> tuple:
    """
    Actualiza los ratings Elo después de un partido.
    
    Returns:
        tuple: (nuevo_elo_ganador, nuevo_elo_perdedor)
    """
    if is_draw:
        expected_winner = calculate_expected_score(winner_elo, loser_elo)
        expected_loser = calculate_expected_score(loser_elo, winner_elo)
        
        new_winner_elo = winner_elo + k_factor * (0.5 - expected_winner)
        new_loser_elo = loser_elo + k_factor * (0.5 - expected_loser)
    else:
        expected_winner = calculate_expected_score(winner_elo, loser_elo)
        expected_loser = calculate_expected_score(loser_elo, winner_elo)
        
        new_winner_elo = winner_elo + k_factor * (1 - expected_winner)
        new_loser_elo = loser_elo + k_factor * (0 - expected_loser)
    
    return round(new_winner_elo, 2), round(new_loser_elo, 2)
