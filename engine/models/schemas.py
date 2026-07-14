"""
Pydantic schemas para el microservicio de predicciones
"""

from pydantic import BaseModel, Field
from typing import Optional, Dict, Any


class TeamData(BaseModel):
    id: int
    name: str
    elo: float = 1500.0
    ranking: int = 50
    recent_form: Optional[list] = None
    world_cup_titles: int = 0
    avg_goals_scored: float = 1.5
    avg_goals_conceded: float = 1.2


class PredictionRequest(BaseModel):
    home_team: TeamData
    away_team: TeamData
    tournament_year: int = 2026
    use_cache: bool = True


class PredictionResponse(BaseModel):
    home_win: float = Field(..., description="Probabilidad de victoria local (0-100)")
    draw: float = Field(..., description="Probabilidad de empate (0-100)")
    away_win: float = Field(..., description="Probabilidad de victoria visitante (0-100)")
    predicted_score: str = Field(..., description="Marcador predicho")
    confidence: float = Field(..., description="Nivel de confianza (0-100)")
    elo_prediction: Optional[str] = None
    poisson_prediction: Optional[str] = None
    form_prediction: Optional[str] = None
    h2h_prediction: Optional[str] = None


class TournamentSimRequest(BaseModel):
    teams: list[TeamData]
    tournament_year: int = 2026


class CacheEntry(BaseModel):
    key: str
    result: Dict[str, Any]
    hit_count: int = 0
