-- ============================================
-- SIMULADOR ESTADÍSTICO DEL MUNDIAL
-- Base de datos: simulador_mundial
-- ============================================

CREATE DATABASE IF NOT EXISTS simulador_mundial
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE simulador_mundial;

-- ============================================
-- 1. USUARIOS
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    avatar_url VARCHAR(255) DEFAULT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    total_predictions INT DEFAULT 0,
    correct_predictions INT DEFAULT 0,
    accuracy_percentage DECIMAL(5,2) DEFAULT 0.00,
    points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB;

-- ============================================
-- 2. EQUIPOS
-- ============================================
CREATE TABLE IF NOT EXISTS teams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) UNIQUE,
    flag_url VARCHAR(255),
    confederation VARCHAR(50),
    fifa_ranking INT,
    elo_rating DECIMAL(7,2) DEFAULT 1500.00,
    world_cup_titles INT DEFAULT 0,
    best_finish VARCHAR(50),
    first_appearance INT,
    total_world_cups INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ranking (fifa_ranking),
    INDEX idx_confederation (confederation)
) ENGINE=InnoDB;

-- ============================================
-- 3. MUNDIALES
-- ============================================
CREATE TABLE IF NOT EXISTS tournaments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    year INT UNIQUE NOT NULL,
    host_country VARCHAR(100),
    champion_id INT,
    runner_up_id INT,
    third_place_id INT,
    total_goals INT DEFAULT 0,
    total_matches INT DEFAULT 0,
    total_teams INT DEFAULT 0,
    total_attendance BIGINT DEFAULT 0,
    golden_ball VARCHAR(100),
    golden_boot VARCHAR(100),
    golden_boot_goals INT,
    FOREIGN KEY (champion_id) REFERENCES teams(id) ON DELETE SET NULL,
    FOREIGN KEY (runner_up_id) REFERENCES teams(id) ON DELETE SET NULL,
    FOREIGN KEY (third_place_id) REFERENCES teams(id) ON DELETE SET NULL,
    INDEX idx_year (year)
) ENGINE=InnoDB;

-- ============================================
-- 4. ESTADIOS
-- ============================================
CREATE TABLE IF NOT EXISTS stadiums (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    city VARCHAR(100),
    country VARCHAR(100),
    capacity INT,
    year_built INT,
    matches_hosted INT DEFAULT 0
) ENGINE=InnoDB;

-- ============================================
-- 5. ÁRBITROS
-- ============================================
CREATE TABLE IF NOT EXISTS referees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    nationality VARCHAR(100),
    fifa_badge_year INT,
    total_matches INT DEFAULT 0,
    total_yellows INT DEFAULT 0,
    total_reds INT DEFAULT 0
) ENGINE=InnoDB;

-- ============================================
-- 6. PARTIDOS
-- ============================================
CREATE TABLE IF NOT EXISTS matches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tournament_id INT,
    stage ENUM('group', 'round_of_32', 'round_of_16', 'quarter_final', 'semi_final', 'third_place', 'final') NOT NULL,
    `group` VARCHAR(5),
    match_day INT,
    match_date DATETIME,
    home_team_id INT,
    away_team_id INT,
    home_score INT,
    away_score INT,
    home_ht_score INT,
    away_ht_score INT,
    home_penalties INT DEFAULT NULL,
    away_penalties INT DEFAULT NULL,
    stadium_id INT,
    referee_id INT,
    attendance INT,
    status ENUM('scheduled', 'live', 'finished', 'postponed') DEFAULT 'scheduled',
    FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE,
    FOREIGN KEY (home_team_id) REFERENCES teams(id),
    FOREIGN KEY (away_team_id) REFERENCES teams(id),
    FOREIGN KEY (stadium_id) REFERENCES stadiums(id),
    FOREIGN KEY (referee_id) REFERENCES referees(id),
    INDEX idx_tournament (tournament_id),
    INDEX idx_stage (stage),
    INDEX idx_date (match_date),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ============================================
-- 7. RENDIMIENTO POR EQUIPO POR MUNDIAL
-- ============================================
CREATE TABLE IF NOT EXISTS team_tournament_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team_id INT,
    tournament_id INT,
    matches_played INT DEFAULT 0,
    wins INT DEFAULT 0,
    draws INT DEFAULT 0,
    losses INT DEFAULT 0,
    goals_scored INT DEFAULT 0,
    goals_conceded INT DEFAULT 0,
    goal_difference INT DEFAULT 0,
    clean_sheets INT DEFAULT 0,
    avg_possession DECIMAL(5,2),
    avg_shots_on_target DECIMAL(5,2),
    final_position VARCHAR(50),
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE,
    UNIQUE KEY unique_team_tournament (team_id, tournament_id)
) ENGINE=InnoDB;

-- ============================================
-- 8. HISTORIAL ENFRENTAMIENTOS
-- ============================================
CREATE TABLE IF NOT EXISTS head_to_head (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team1_id INT,
    team2_id INT,
    total_matches INT DEFAULT 0,
    team1_wins INT DEFAULT 0,
    draws INT DEFAULT 0,
    team2_wins INT DEFAULT 0,
    team1_goals INT DEFAULT 0,
    team2_goals INT DEFAULT 0,
    last_meeting_date DATE,
    last_meeting_tournament VARCHAR(100),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (team1_id) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (team2_id) REFERENCES teams(id) ON DELETE CASCADE,
    UNIQUE KEY unique_matchup (team1_id, team2_id)
) ENGINE=InnoDB;

-- ============================================
-- 9. JUGADORES
-- ============================================
CREATE TABLE IF NOT EXISTS players (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    team_id INT,
    position ENUM('goalkeeper', 'defender', 'midfielder', 'forward'),
    date_of_birth DATE,
    club VARCHAR(100),
    jersey_number INT,
    total_caps INT DEFAULT 0,
    total_goals INT DEFAULT 0,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL,
    INDEX idx_team (team_id),
    INDEX idx_position (position)
) ENGINE=InnoDB;

-- ============================================
-- 10. ESTADÍSTICAS JUGADOR POR PARTIDO
-- ============================================
CREATE TABLE IF NOT EXISTS player_match_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    player_id INT,
    match_id INT,
    goals INT DEFAULT 0,
    assists INT DEFAULT 0,
    yellow_cards INT DEFAULT 0,
    red_cards INT DEFAULT 0,
    minutes_played INT DEFAULT 0,
    shots_on_target INT DEFAULT 0,
    passes_completed INT DEFAULT 0,
    FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
    UNIQUE KEY unique_player_match (player_id, match_id)
) ENGINE=InnoDB;

-- ============================================
-- 11. PREDICCIONES DE USUARIOS
-- ============================================
CREATE TABLE IF NOT EXISTS predictions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    match_id INT,
    predicted_home_score INT NOT NULL,
    predicted_away_score INT NOT NULL,
    predicted_winner ENUM('home', 'draw', 'away') NOT NULL,
    confidence_level INT CHECK (confidence_level BETWEEN 1 AND 100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actual_result ENUM('correct', 'incorrect', 'partial', 'pending') DEFAULT 'pending',
    points_earned INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_prediction (user_id, match_id),
    INDEX idx_user (user_id),
    INDEX idx_match (match_id),
    INDEX idx_result (actual_result)
) ENGINE=InnoDB;

-- ============================================
-- 12. SIMULACIONES REALIZADAS
-- ============================================
CREATE TABLE IF NOT EXISTS simulations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    simulation_type ENUM('single_match', 'tournament') NOT NULL,
    tournament_year INT,
    home_team_id INT,
    away_team_id INT,
    predicted_winner_id INT,
    win_probability DECIMAL(6,3),
    draw_probability DECIMAL(6,3),
    loss_probability DECIMAL(6,3),
    predicted_score VARCHAR(10),
    elo_prediction VARCHAR(10),
    poisson_prediction VARCHAR(10),
    form_prediction VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (home_team_id) REFERENCES teams(id),
    FOREIGN KEY (away_team_id) REFERENCES teams(id),
    FOREIGN KEY (predicted_winner_id) REFERENCES teams(id),
    INDEX idx_user (user_id),
    INDEX idx_type (simulation_type)
) ENGINE=InnoDB;

-- ============================================
-- 13. CACHÉ DE PREDICCIONES
-- ============================================
CREATE TABLE IF NOT EXISTS prediction_cache (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cache_key VARCHAR(255) UNIQUE NOT NULL,
    home_team_id INT,
    away_team_id INT,
    result_json TEXT NOT NULL,
    elo_used DECIMAL(7,2),
    poisson_lambda_home DECIMAL(6,3),
    poisson_lambda_away DECIMAL(6,3),
    form_home DECIMAL(4,2),
    form_away DECIMAL(4,2),
    h2h_total_matches INT,
    calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    hit_count INT DEFAULT 0,
    FOREIGN KEY (home_team_id) REFERENCES teams(id),
    FOREIGN KEY (away_team_id) REFERENCES teams(id),
    INDEX idx_cache_key (cache_key),
    INDEX idx_expires (expires_at),
    INDEX idx_teams (home_team_id, away_team_id)
) ENGINE=InnoDB;
