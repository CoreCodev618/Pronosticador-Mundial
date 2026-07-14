"""
Simulador Estadístico del Mundial - Microservicio FastAPI
Motor de predicciones con Distribución de Poisson, Elo, Forma Reciente e H2H
"""

from fastapi import FastAPI, BackgroundTasks
from fastapi.middleware.cors import CORSMiddleware
from contextlib import asynccontextmanager
import asyncio
from typing import Optional

from models.schemas import PredictionRequest, PredictionResponse, TournamentSimRequest
from core.predictor import predict_match
from core.elo import elo_prediction
from core.poisson import poisson_prediction
from services.cache_service import prediction_cache, background_cleanup


# Background task para limpieza periódica de caché
async def periodic_cleanup():
    """Limpia la caché cada 30 minutos."""
    while True:
        await asyncio.sleep(1800)  # 30 minutos
        background_cleanup()


@asynccontextmanager
async def lifespan(app: FastAPI):
    """Gestiona el ciclo de vida de la aplicación."""
    # Startup
    print("🚀 Iniciando Microservicio de Predicciones...")
    print(f"📊 Caché TTL: {prediction_cache.ttl_seconds} segundos")
    
    # Iniciar tarea de limpieza periódica
    task = asyncio.create_task(periodic_cleanup())
    
    yield
    
    # Shutdown
    task.cancel()
    print("🛑 Microservicio detenido")


# Crear aplicación FastAPI
app = FastAPI(
    title="Simulador Mundial - Motor de Predicciones",
    description="Microservicio para predicciones de partidos de fútbol usando Elo, Poisson, Forma e H2H",
    version="1.0.0",
    lifespan=lifespan
)

# Configurar CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


@app.get("/")
async def root():
    """Endpoint raíz."""
    return {
        "service": "Simulador Mundial - Motor de Predicciones",
        "version": "1.0.0",
        "status": "running",
        "endpoints": {
            "predict": "POST /predict",
            "predict_tournament": "POST /predict/tournament",
            "cache_stats": "GET /cache/stats",
            "health": "GET /health"
        }
    }


@app.get("/health")
async def health_check():
    """Health check del microservicio."""
    return {
        "status": "healthy",
        "cache_stats": prediction_cache.get_stats()
    }


@app.post("/predict", response_model=PredictionResponse)
async def predict(request: PredictionRequest, background_tasks: BackgroundTasks):
    """
    Predicción de un partido de fútbol.
    
    Combina 4 métodos de predicción:
    - Elo Rating (35%): Fuerza relativa histórica
    - Distribución de Poisson (30%): Probabilidad de goles
    - Forma Reciente (20%): Últimos 5-10 partidos
    - Historial Directo (15%): Enfrentamientos previos
    """
    # Verificar caché si está habilitado
    if request.use_cache:
        cached = prediction_cache.get(request.home_team.id, request.away_team.id)
        if cached:
            cached['from_cache'] = True
            return cached
    
    # Calcular predicción
    result = predict_match(
        home_team={
            'id': request.home_team.id,
            'name': request.home_team.name,
            'elo': request.home_team.elo,
            'ranking': request.home_team.ranking,
            'avg_goals_scored': request.home_team.avg_goals_scored,
            'avg_goals_conceded': request.home_team.avg_goals_conceded
        },
        away_team={
            'id': request.away_team.id,
            'name': request.away_team.name,
            'elo': request.away_team.elo,
            'ranking': request.away_team.ranking,
            'avg_goals_scored': request.away_team.avg_goals_scored,
            'avg_goals_conceded': request.away_team.avg_goals_conceded
        }
    )
    
    result['from_cache'] = False
    
    # Almacenar en caché (en background)
    if request.use_cache:
        background_tasks.add_task(
            prediction_cache.set,
            request.home_team.id,
            request.away_team.id,
            result
        )
    
    return result


@app.post("/predict/tournament")
async def predict_tournament(request: TournamentSimRequest):
    """
    Simulación de un torneo completo.
    """
    results = []
    
    # Simular todos los enfrentamientos posibles
    teams = request.teams
    
    for i, home_team in enumerate(teams):
        for away_team in teams[i+1:]:
            prediction = predict_match(
                home_team={
                    'id': home_team.id,
                    'name': home_team.name,
                    'elo': home_team.elo,
                    'ranking': home_team.ranking,
                    'avg_goals_scored': home_team.avg_goals_scored,
                    'avg_goals_conceded': home_team.avg_goals_conceded
                },
                away_team={
                    'id': away_team.id,
                    'name': away_team.name,
                    'elo': away_team.elo,
                    'ranking': away_team.ranking,
                    'avg_goals_scored': away_team.avg_goals_scored,
                    'avg_goals_conceded': away_team.avg_goals_conceded
                }
            )
            
            results.append({
                'home_team': home_team.name,
                'away_team': away_team.name,
                'prediction': prediction
            })
    
    return {
        'tournament_year': request.tournament_year,
        'total_teams': len(teams),
        'total_matches': len(results),
        'predictions': results
    }


@app.get("/predict/simple")
async def predict_simple(
    home_elo: float = 1500,
    away_elo: float = 1500,
    home_name: str = "Local",
    away_name: str = "Visitante"
):
    """
    Predicción simplificada usando solo Elo (para testing rápido).
    """
    result = elo_prediction(home_elo, away_elo)
    
    return {
        'home_team': home_name,
        'away_team': away_name,
        'probabilities': result,
        'method': 'elo_only'
    }


@app.get("/cache/stats")
async def cache_stats():
    """Estadísticas de la caché de predicciones."""
    return prediction_cache.get_stats()


@app.post("/cache/cleanup")
async def cache_cleanup(background_tasks: BackgroundTasks):
    """Limpia la caché manualmente."""
    background_tasks.add_task(background_cleanup)
    return {"message": "Limpieza iniciada en background"}


@app.delete("/cache")
async def clear_cache():
    """Limpia toda la caché."""
    prediction_cache.clear()
    return {"message": "Caché limpiada"}


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8000)
