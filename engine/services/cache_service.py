"""
Servicio de Caché Inteligente con BackgroundTasks
"""

import json
import time
from typing import Optional, Dict, Any
from datetime import datetime, timedelta


class PredictionCache:
    """
    Caché en memoria para predicciones con TTL y BackgroundTasks.
    """
    
    def __init__(self, ttl_seconds: int = 3600):
        """
        Args:
            ttl_seconds: Time-to-live en segundos (default: 1 hora)
        """
        self.cache: Dict[str, Dict[str, Any]] = {}
        self.ttl_seconds = ttl_seconds
        self.stats = {
            'hits': 0,
            'misses': 0,
            'expired': 0,
            'total_calculated': 0
        }
    
    def _generate_key(self, home_team_id: int, away_team_id: int) -> str:
        """Genera una clave única para el enfrentamiento."""
        # Ordenar para que (1,2) y (2,1) sean la misma clave
        min_id = min(home_team_id, away_team_id)
        max_id = max(home_team_id, away_team_id)
        return f"match_{min_id}_{max_id}"
    
    def get(self, home_team_id: int, away_team_id: int) -> Optional[Dict[str, Any]]:
        """
        Obtiene una predicción de la caché si existe y no ha expirado.
        """
        key = self._generate_key(home_team_id, away_team_id)
        
        if key in self.cache:
            entry = self.cache[key]
            
            # Verificar si ha expirado
            if datetime.now() < entry['expires_at']:
                self.stats['hits'] += 1
                entry['hit_count'] += 1
                entry['last_accessed'] = datetime.now()
                return entry['result']
            else:
                # Expirado, eliminar
                del self.cache[key]
                self.stats['expired'] += 1
        
        self.stats['misses'] += 1
        return None
    
    def set(self, home_team_id: int, away_team_id: int, result: Dict[str, Any]) -> None:
        """
        Almacena una predicción en la caché.
        """
        key = self._generate_key(home_team_id, away_team_id)
        
        self.cache[key] = {
            'result': result,
            'created_at': datetime.now(),
            'expires_at': datetime.now() + timedelta(seconds=self.ttl_seconds),
            'last_accessed': datetime.now(),
            'hit_count': 0,
            'home_team_id': home_team_id,
            'away_team_id': away_team_id
        }
        
        self.stats['total_calculated'] += 1
    
    def cleanup_expired(self) -> int:
        """
        Limpia las entradas expiradas de la caché.
        Este método puede ser llamado como BackgroundTask.
        
        Returns:
            Número de entradas eliminadas
        """
        now = datetime.now()
        expired_keys = [
            key for key, entry in self.cache.items()
            if now > entry['expires_at']
        ]
        
        for key in expired_keys:
            del self.cache[key]
            self.stats['expired'] += 1
        
        return len(expired_keys)
    
    def get_stats(self) -> Dict[str, Any]:
        """
        Retorna estadísticas de la caché.
        """
        return {
            **self.stats,
            'current_size': len(self.cache),
            'hit_rate': round(
                (self.stats['hits'] / max(1, self.stats['hits'] + self.stats['misses'])) * 100, 2
            )
        }
    
    def clear(self) -> None:
        """Limpia toda la caché."""
        self.cache.clear()
    
    def get_or_calculate(self, home_team_id: int, away_team_id: int, 
                        calculate_func, *args, **kwargs) -> Dict[str, Any]:
        """
        Obtiene de caché o calcula y almacena.
        
        Args:
            home_team_id: ID del equipo local
            away_team_id: ID del equipo visitante
            calculate_func: Función para calcular si no está en caché
            *args, **kwargs: Argumentos adicionales para la función
        
        Returns:
            Resultado de la predicción
        """
        # Intentar obtener de caché
        cached = self.get(home_team_id, away_team_id)
        if cached:
            return cached
        
        # Calcular nueva predicción
        result = calculate_func(*args, **kwargs)
        
        # Almacenar en caché
        self.set(home_team_id, away_team_id, result)
        
        return result


# Instancia global de caché
prediction_cache = PredictionCache(ttl_seconds=3600)


def background_cleanup():
    """
    Tarea en segundo plano para limpiar la caché.
    Se ejecuta periódicamente.
    """
    removed = prediction_cache.cleanup_expired()
    print(f"[Cache Cleanup] Eliminadas {removed} entradas expiradas")
    print(f"[Cache Stats] {prediction_cache.get_stats()}")
