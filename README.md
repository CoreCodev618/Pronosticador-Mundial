# Simulador Estadístico del Mundial 2026

Predicciones matemáticas de partidos de fútbol usando **Distribución de Poisson**, **Elo Rating**, **Forma Reciente** e **Historial Directo**.

## Algoritmo de Predicción

| Método | Peso | Descripción |
|--------|------|-------------|
| Elo Rating | 35% | Fuerza relativa histórica entre equipos |
| Distribución de Poisson | 30% | Probabilidad de goles por marcador |
| Forma Reciente | 20% | Últimos 5-10 partidos con peso decreciente |
| Historial Directo | 15% | Enfrentamientos previos entre los dos equipos |

## Mundial 2026

- **48 equipos** clasificados
- **104 partidos** en total
- **16 estadios** en 3 países sede: Estados Unidos, Canadá y México

## Stack Tecnológico

- **Frontend:** HTML, CSS, JavaScript vanilla
- **Backend API:** PHP vanilla (sin framework)
- **Microservicio:** Python FastAPI (motor de predicciones)
- **Base de datos:** MySQL (TiDB Cloud)
- **Auth:** JWT personalizado (sin librerías externas)

## Estructura del Proyecto

```
/
├── api/                    # Backend PHP
│   ├── config/             # Database, CORS, API keys
│   ├── controllers/        # Auth, Team, Match, Prediction, Simulation
│   ├── helpers/            # JWT, Response, Validator
│   ├── models/             # User, Team, Tournament, Match, Prediction, Simulation, Statistics
│   ├── routes/             # Router REST
│   └── index.php           # Entry point
├── database/               # Schema y datos
│   ├── schema.sql          # 13 tablas con índices y foreign keys
│   └── seed.sql            # 48 equipos, estadios, Mundial 2026
├── engine/                 # Microservicio FastAPI
│   ├── core/               # Predictor, Poisson, Elo, Form, H2H
│   ├── models/             # Schemas Pydantic
│   ├── services/           # Cache con BackgroundTasks
│   └── app.py              # Entry point
├── public/                 # Frontend
│   ├── css/                # Design system completo
│   ├── js/                 # Config, Auth, API client, Match sim
│   ├── index.html          # Landing page
│   ├── match.html          # Simulador de partido
│   ├── tournament.html     # Simulación de torneo
│   ├── compare.html        # Comparación de equipos
│   ├── history.html        # Historial y leaderboard
│   ├── dashboard.html      # Panel de usuario
│   ├── login.html          # Inicio de sesión
│   └── register.html       # Registro
└── README.md
```

## API Endpoints

### Autenticación
- `POST /api/auth/register` — Registrar usuario
- `POST /api/auth/login` — Iniciar sesión
- `GET /api/auth/me` — Obtener perfil
- `GET /api/auth/leaderboard` — Tabla de posiciones

### Equipos
- `GET /api/teams` — Listar equipos
- `GET /api/teams/:id` — Detalle de equipo
- `GET /api/teams/:id/compare?vs=:id2` — Comparar equipos
- `GET /api/teams/:id/h2h?vs=:id2` — Historial directo

### Partidos
- `GET /api/matches` — Listar partidos
- `GET /api/matches/:id` — Detalle de partido
- `GET /api/matches/standings/:tournamentId` — Clasificación
- `GET /api/matches/bracket/:tournamentId` — Llave del torneo

### Predicciones
- `POST /api/predictions` — Crear predicción
- `GET /api/predictions/my` — Mis predicciones
- `GET /api/predictions/match/:matchId` — Predicciones de un partido

### Simulación
- `POST /api/simulate/match` — Simular partido
- `POST /api/simulate/tournament` — Simular torneo completo
- `GET /api/simulate/history` — Historial de simulaciones

### Microservicio FastAPI
- `POST /predict` — Predicción completa (4 métodos)
- `GET /predict/simple` — Predicción rápida (solo Elo)
- `GET /docs` — Documentación Swagger

## Diseño

Paleta **Sports Analytics Premium**: Deep Royal Blue + Championship Gold. Dark mode completo. Responsive para móvil, tablet y escritorio.

## Licencia

Proyecto universitario.
