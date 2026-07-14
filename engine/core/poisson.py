"""
Módulo de Distribución de Poisson para predicción de goles
"""

import numpy as np
from scipy.stats import poisson


def calculate_poisson_probability(lambda_home: float, lambda_away: float, max_goals: int = 8) -> dict:
    """
    Calcula la probabilidad de victoria, empate y derrota usando Poisson.
    
    Args:
        lambda_home: Goles esperados del equipo local
        lambda_away: Goles esperados del equipo visitante
        max_goals: Máximo número de goles a considerar
    
    Returns:
        dict con probabilidades de home_win, draw, away_win
    """
    home_win = 0.0
    draw = 0.0
    away_win = 0.0
    
    for i in range(max_goals + 1):
        for j in range(max_goals + 1):
            prob = poisson.pmf(i, lambda_home) * poisson.pmf(j, lambda_away)
            if i > j:
                home_win += prob
            elif i == j:
                draw += prob
            else:
                away_win += prob
    
    return {
        'home_win': home_win * 100,
        'draw': draw * 100,
        'away_win': away_win * 100
    }


def predict_score(lambda_home: float, lambda_away: float) -> str:
    """
    Predice el marcador más probable.
    """
    home_goals = round(lambda_home)
    away_goals = round(lambda_away)
    return f"{home_goals}-{away_goals}"


def calculate_lambdas(home_elo: float, away_elo: float, 
                      home_avg_scored: float = 1.5, home_avg_conceded: float = 1.2,
                      away_avg_scored: float = 1.3, away_avg_conceded: float = 1.4) -> tuple:
    """
    Calcula los lambda (goles esperados) para cada equipo.
    
    Basado en:
    - Rating Elo relativo
    - Promedio de goles anotados/recibidos
    - Factor de localía
    """
    # Factor de ventaja de local (aprox 1.15 goles)
    home_advantage = 0.3
    
    # Calcular fuerza relativa basada en Elo
    elo_diff = home_elo - away_elo
    elo_factor = elo_diff / 400
    
    # Lambda del equipo local
    lambda_home = home_avg_scored * (1 + elo_factor * 0.1) + home_advantage
    
    # Lambda del equipo visitante
    lambda_away = away_avg_scored * (1 - elo_factor * 0.1)
    
    # Asegurar valores mínimos
    lambda_home = max(0.5, min(4.0, lambda_home))
    lambda_away = max(0.3, min(3.5, lambda_away))
    
    return lambda_home, lambda_away


def poisson_prediction(home_elo: float, away_elo: float,
                       home_avg_scored: float = 1.5, home_avg_conceded: float = 1.2,
                       away_avg_scored: float = 1.3, away_avg_conceded: float = 1.4) -> dict:
    """
    Predicción completa usando distribución de Poisson.
    """
    lambda_home, lambda_away = calculate_lambdas(
        home_elo, away_elo,
        home_avg_scored, home_avg_conceded,
        away_avg_scored, away_avg_conceded
    )
    
    probabilities = calculate_poisson_probability(lambda_home, lambda_away)
    score = predict_score(lambda_home, lambda_away)
    
    return {
        'home_win': probabilities['home_win'],
        'draw': probabilities['draw'],
        'away_win': probabilities['away_win'],
        'predicted_score': score,
        'lambda_home': round(lambda_home, 3),
        'lambda_away': round(lambda_away, 3)
    }
