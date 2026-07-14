"""
Motor de Predicción Combinado
Combina Elo, Poisson, Forma Reciente e Historial Directo
"""

from .elo import elo_prediction
from .poisson import poisson_prediction
from .form import form_prediction, calculate_form_score
from .head_to_head import h2h_prediction


# Pesos para cada método de predicción
WEIGHTS = {
    'elo': 0.35,        # 35% - Fuerza relativa basada en historial largo
    'poisson': 0.30,    # 30% - Probabilidad de goles
    'form': 0.20,       # 20% - Forma reciente
    'h2h': 0.15         # 15% - Historial directo
}


def predict_match(home_team: dict, away_team: dict, 
                  h2h_data: dict = None,
                  home_form: list = None, away_form: list = None,
                  home_goals_for: list = None, home_goals_against: list = None,
                  away_goals_for: list = None, away_goals_against: list = None) -> dict:
    """
    Predicción combinada de un partido de fútbol.
    
    Args:
        home_team: Datos del equipo local (id, name, elo, ranking, etc.)
        away_team: Datos del equipo visitante
        h2h_data: Datos del historial directo
        home_form: Forma reciente del local ['W', 'D', 'L', ...]
        away_form: Forma reciente del visitante
        home_goals_for/goals_against: Goles anotados/recibidos recientes
        away_goals_for/goals_against: Goles anotados/recibidos recientes
    
    Returns:
        dict con predicción completa
    """
    # 1. Predicción Elo
    elo_result = elo_prediction(
        home_team.get('elo', 1500),
        away_team.get('elo', 1500)
    )
    
    # 2. Predicción Poisson
    poisson_result = poisson_prediction(
        home_team.get('elo', 1500),
        away_team.get('elo', 1500),
        home_team.get('avg_goals_scored', 1.5),
        home_team.get('avg_goals_conceded', 1.2),
        away_team.get('avg_goals_scored', 1.3),
        away_team.get('avg_goals_conceded', 1.4)
    )
    
    # 3. Predicción de Forma
    if home_form and away_form:
        form_result = form_prediction(
            home_form, away_form,
            home_goals_for, home_goals_against,
            away_goals_for, away_goals_against
        )
    else:
        form_result = {
            'home_win': 33.33,
            'draw': 33.33,
            'away_win': 33.33,
            'predicted_score': '1-1'
        }
    
    # 4. Predicción Historial Directo
    if h2h_data and h2h_data.get('total_matches', 0) > 0:
        h2h_result = h2h_prediction(h2h_data)
    else:
        h2h_result = {
            'home_win': 33.33,
            'draw': 33.33,
            'away_win': 33.33,
            'predicted_score': '1-1'
        }
    
    # 5. Combinar predicciones con pesos
    final_home_win = (
        elo_result['home_win'] * WEIGHTS['elo'] +
        poisson_result['home_win'] * WEIGHTS['poisson'] +
        form_result['home_win'] * WEIGHTS['form'] +
        h2h_result['home_win'] * WEIGHTS['h2h']
    )
    
    final_draw = (
        elo_result['draw'] * WEIGHTS['elo'] +
        poisson_result['draw'] * WEIGHTS['poisson'] +
        form_result['draw'] * WEIGHTS['form'] +
        h2h_result['draw'] * WEIGHTS['h2h']
    )
    
    final_away_win = (
        elo_result['away_win'] * WEIGHTS['elo'] +
        poisson_result['away_win'] * WEIGHTS['poisson'] +
        form_result['away_win'] * WEIGHTS['form'] +
        h2h_result['away_win'] * WEIGHTS['h2h']
    )
    
    # Normalizar para que sumen 100%
    total = final_home_win + final_draw + final_away_win
    final_home_win = round((final_home_win / total) * 100, 2)
    final_draw = round((final_draw / total) * 100, 2)
    final_away_win = round((final_away_win / total) * 100, 2)
    
    # Ajustar redondeo
    diff = 100 - final_home_win - final_draw - final_away_win
    final_draw += diff
    
    # Predicción de marcador (usando Poisson como base principal)
    predicted_score = poisson_result['predicted_score']
    
    # Calcular confianza
    confidence = calculate_confidence(
        final_home_win, final_draw, final_away_win,
        h2h_data.get('total_matches', 0) if h2h_data else 0
    )
    
    return {
        'home_win': final_home_win,
        'draw': final_draw,
        'away_win': final_away_win,
        'predicted_score': predicted_score,
        'confidence': confidence,
        'elo_prediction': f"{round(home_team.get('elo', 1500))} vs {round(away_team.get('elo', 1500))}",
        'poisson_prediction': poisson_result['predicted_score'],
        'form_prediction': form_result['predicted_score'],
        'h2h_prediction': h2h_result.get('predicted_score', 'N/A'),
        'details': {
            'elo': elo_result,
            'poisson': poisson_result,
            'form': form_result,
            'h2h': h2h_result
        },
        'weights_used': WEIGHTS
    }


def calculate_confidence(home_win: float, draw: float, away_win: float, 
                        h2h_sample_size: int = 0) -> float:
    """
    Calcula el nivel de confianza de la predicción.
    
    Factores:
    - Diferencia entre probabilidades (mayor diff = más confianza)
    - Tamaño de muestra H2H (más datos = más confianza)
    """
    # Factor 1: Diferencia entre probabilidades
    max_prob = max(home_win, draw, away_win)
    min_prob = min(home_win, draw, away_win)
    prob_diff = max_prob - min_prob
    
    # Normalizar diferencia (0-50 puntos de diff = 0-60% confianza)
    diff_confidence = min(60, prob_diff * 1.2)
    
    # Factor 2: Muestra H2H (más datos = más confianza)
    h2h_confidence = min(20, h2h_sample_size * 2)
    
    # Confianza base (20%)
    base_confidence = 20
    
    total_confidence = base_confidence + diff_confidence + h2h_confidence
    
    return round(min(95, max(15, total_confidence)), 2)
