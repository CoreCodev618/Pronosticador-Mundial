-- ============================================
-- SIMULADOR ESTADÍSTICO DEL MUNDIAL
-- Datos iniciales: Mundial 2026
-- ============================================

USE simulador_mundial;

-- ============================================
-- EQUIPOS DEL MUNDIAL 2026 (48 equipos)
-- ============================================
INSERT INTO teams (name, code, confederation, fifa_ranking, elo_rating, world_cup_titles, best_finish, first_appearance, total_world_cups) VALUES
-- Sudamérica (CONMEBOL)
('Argentina', 'ARG', 'CONMEBOL', 1, 2161.00, 3, 'Campeón', 1930, 18),
('Brasil', 'BRA', 'CONMEBOL', 5, 1851.00, 5, 'Campeón', 1930, 21),
('Colombia', 'COL', 'CONMEBOL', 9, 1726.00, 0, 'Octavos de final', 1962, 7),
('Uruguay', 'URU', 'CONMEBOL', 14, 1639.00, 2, 'Campeón', 1930, 14),
('Paraguay', 'PAR', 'CONMEBOL', 51, 1458.00, 0, 'Cuartos de final', 1930, 9),
('Ecuador', 'ECU', 'CONMEBOL', 44, 1489.00, 0, 'Octavos de final', 2002, 4),

-- Europa (UEFA)
('Francia', 'FRA', 'UEFA', 2, 2019.00, 2, 'Campeón', 1930, 16),
('Inglaterra', 'ENG', 'UEFA', 4, 1889.00, 1, 'Campeón', 1950, 16),
('España', 'ESP', 'UEFA', 3, 1945.00, 1, 'Campeón', 1934, 16),
('Alemania', 'GER', 'UEFA', 6, 1819.00, 4, 'Campeón', 1934, 20),
('Bélgica', 'BEL', 'UEFA', 7, 1781.00, 0, 'Tercer puesto', 1930, 14),
('Países Bajos', 'NED', 'UEFA', 8, 1752.00, 0, 'Subcampeón', 1934, 11),
('Portugal', 'POR', 'UEFA', 10, 1711.00, 0, 'Tercer puesto', 1966, 8),
('Croacia', 'CRO', 'UEFA', 12, 1665.00, 0, 'Subcampeón', 1998, 6),
('Noruega', 'NOR', 'UEFA', 43, 1491.00, 0, 'Octavos de final', 1938, 4),
('Suecia', 'SWE', 'UEFA', 32, 1528.00, 0, 'Subcampeón', 1934, 12),
('Suiza', 'SUI', 'UEFA', 15, 1621.00, 0, 'Cuartos de final', 1934, 12),
('Austria', 'AUT', 'UEFA', 22, 1572.00, 0, 'Tercer puesto', 1934, 8),
('Escocia', 'SCO', 'UEFA', 36, 1508.00, 0, 'Primera ronda', 1954, 9),
('Grecia', 'GRE', 'UEFA', 54, 1441.00, 0, 'Primera ronda', 1994, 3),
('Irán', 'IRN', 'AFC', 20, 1583.00, 0, 'Primera ronda', 1978, 6),

-- Asia (AFC)
('Japón', 'JPN', 'AFC', 18, 1601.00, 0, 'Octavos de final', 1998, 7),
('Corea del Sur', 'KOR', 'AFC', 23, 1563.00, 0, 'Cuartos de final', 1954, 11),
('Arabia Saudita', 'KSA', 'AFC', 49, 1463.00, 0, 'Octavos de final', 1994, 7),
('Australia', 'AUS', 'AFC', 27, 1541.00, 0, 'Octavos de final', 1974, 6),
('Qatar', 'QAT', 'AFC', 37, 1501.00, 0, 'Primera ronda', 2022, 1),
('Irak', 'IRQ', 'AFC', 55, 1438.00, 0, 'Primera ronda', 1986, 2),
('Jordania', 'JOR', 'AFC', 64, 1391.00, 0, 'Primera ronda', 2022, 1),
('Uzbekistán', 'UZB', 'AFC', 58, 1421.00, 0, 'Primera ronda', 2024, 1),

-- África (CAF)
('Marruecos', 'MAR', 'CAF', 13, 1655.00, 0, 'Cuartos de final', 1970, 6),
('Senegal', 'SEN', 'CAF', 17, 1609.00, 0, 'Cuartos de final', 2002, 3),
('Camerún', 'CMR', 'CAF', 39, 1495.00, 0, 'Cuartos de final', 1982, 8),
('Costa de Marfil', 'CIV', 'CAF', 34, 1512.00, 0, 'Octavos de final', 2006, 3),
('Nigeria', 'NGA', 'CAF', 28, 1537.00, 0, 'Octavos de final', 1994, 6),
('Egipto', 'EGY', 'CAF', 33, 1515.00, 0, 'Primera ronda', 1934, 3),
('Sudáfrica', 'RSA', 'CAF', 56, 1434.00, 0, 'Primera ronda', 1998, 3),
('Ghana', 'GHA', 'CAF', 38, 1498.00, 0, 'Cuartos de final', 2006, 4),
('RD Congo', 'COD', 'CAF', 42, 1491.00, 0, 'Primera ronda', 1974, 2),
('Cabo Verde', 'CPV', 'CAF', 66, 1385.00, 0, 'Primera ronda', 2022, 1),

-- Norte y Centro América (CONCACAF)
('México', 'MEX', 'CONCACAF', 16, 1613.00, 0, 'Cuartos de final', 1930, 17),
('Estados Unidos', 'USA', 'CONCACAF', 11, 1694.00, 0, 'Tercer puesto', 1930, 11),
('Canadá', 'CAN', 'CONCACAF', 40, 1493.00, 0, 'Primera ronda', 1986, 2),
('Costa Rica', 'CRC', 'CONCACAF', 45, 1485.00, 0, 'Cuartos de final', 1990, 6),
('Panamá', 'PAN', 'CONCACAF', 57, 1428.00, 0, 'Octavos de final', 2018, 2),
('Haití', 'HAI', 'CONCACAF', 83, 1339.00, 0, 'Primera ronda', 1974, 2),
('Honduras', 'HON', 'CONCACAF', 68, 1378.00, 0, 'Primera ronda', 1982, 3),
('Jamaica', 'JAM', 'CONCACAF', 53, 1443.00, 0, 'Primera ronda', 1998, 2),

-- Oceanía (OFC)
('Nueva Zelanda', 'NZL', 'OFC', 93, 1301.00, 0, 'Primera ronda', 1982, 2),

-- Europa extra
('Italia', 'ITA', 'UEFA', 12, 1676.00, 4, 'Campeón', 1934, 18),
('Dinamarca', 'DEN', 'UEFA', 19, 1593.00, 0, 'Cuartos de final', 1958, 6),
('Serbia', 'SRB', 'UEFA', 24, 1557.00, 0, 'Primera ronda', 2010, 3),
('República Checa', 'CZE', 'UEFA', 38, 1498.00, 0, 'Tercer puesto', 1934, 6),
('Polonia', 'POL', 'UEFA', 26, 1545.00, 0, 'Tercer puesto', 1938, 9),
('Gales', 'WAL', 'UEFA', 29, 1532.00, 0, 'Primera ronda', 1958, 2),
('Bosnia y Herzegovina', 'BIH', 'UEFA', 62, 1401.00, 0, 'Primera ronda', 2014, 1),
('Eslovenia', 'SVN', 'UEFA', 48, 1470.00, 0, 'Primera ronda', 2002, 2),
('Rumanía', 'ROU', 'UEFA', 46, 1476.00, 0, 'Cuartos de final', 1934, 7),
('Ucrania', 'UKR', 'UEFA', 25, 1553.00, 0, 'Cuartos de final', 2006, 1),
('Hungría', 'HUN', 'UEFA', 31, 1525.00, 2, 'Campeón', 1934, 9),
('Turquía', 'TUR', 'UEFA', 35, 1510.00, 0, 'Tercer puesto', 1954, 2);

-- ============================================
-- MUNDIAL 2026
-- ============================================
INSERT INTO tournaments (year, host_country, total_teams, total_matches) VALUES
(2026, 'Estados Unidos, Canadá, México', 48, 104);

-- ============================================
-- ESTADIOS DEL MUNDIAL 2026
-- ============================================
INSERT INTO stadiums (name, city, country, capacity, year_built) VALUES
('Estadio Azteca', 'Ciudad de México', 'México', 87523, 1966),
('Estadio BBVA', 'Guadalupe', 'México', 53500, 2015),
('Estadio Akron', 'Zapopan', 'México', 49850, 2010),
('MetLife Stadium', 'East Rutherford', 'Estados Unidos', 82500, 2010),
('SoFi Stadium', 'Inglewood', 'Estados Unidos', 70240, 2020),
('AT&T Stadium', 'Arlington', 'Estados Unidos', 80000, 2009),
('Hard Rock Stadium', 'Miami Gardens', 'Estados Unidos', 64767, 1987),
('Mercedes-Benz Stadium', 'Atlanta', 'Estados Unidos', 71000, 2017),
('NRG Stadium', 'Houston', 'Estados Unidos', 72220, 2002),
('Lincoln Financial Field', 'Filadelfia', 'Estados Unidos', 69796, 2003),
('Gillette Stadium', 'Foxborough', 'Estados Unidos', 65878, 2002),
('Arrowhead Stadium', 'Kansas City', 'Estados Unidos', 76416, 1972),
('Levi\'s Stadium', 'Santa Clara', 'Estados Unidos', 68500, 2014),
('Lumen Field', 'Seattle', 'Estados Unidos', 68740, 2002),
('BMO Field', 'Toronto', 'Canadá', 28000, 2007),
('BC Place', 'Vancouver', 'Canadá', 54320, 1983);

-- ============================================
-- MUNDIALES HISTÓRICOS (1930-2022)
-- ============================================
INSERT INTO tournaments (year, host_country, champion_id, runner_up_id, third_place_id, total_goals, total_matches, total_teams) VALUES
(1930, 'Uruguay', (SELECT id FROM teams WHERE code='URU'), (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='USA'), 70, 18, 13),
(1934, 'Italia', (SELECT id FROM teams WHERE code='ITA'), (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='AUT'), 70, 17, 16),
(1938, 'Francia', (SELECT id FROM teams WHERE code='ITA'), (SELECT id FROM teams WHERE code='HUN'), (SELECT id FROM teams WHERE code='BRA'), 84, 18, 15),
(1950, 'Brasil', (SELECT id FROM teams WHERE code='URU'), (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='SWE'), 88, 22, 13),
(1954, 'Suiza', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='HUN'), (SELECT id FROM teams WHERE code='AUT'), 140, 26, 16),
(1958, 'Suecia', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='SWE'), (SELECT id FROM teams WHERE code='FRA'), 126, 35, 16),
(1962, 'Chile', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='CZE'), (SELECT id FROM teams WHERE code='CHI'), 89, 32, 16),
(1966, 'Inglaterra', (SELECT id FROM teams WHERE code='ENG'), (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='POR'), 89, 32, 16),
(1970, 'México', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='ITA'), (SELECT id FROM teams WHERE code='GER'), 95, 32, 16),
(1974, 'Alemania', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='NED'), (SELECT id FROM teams WHERE code='POL'), 97, 38, 16),
(1978, 'Argentina', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='NED'), (SELECT id FROM teams WHERE code='BRA'), 102, 38, 16),
(1982, 'España', (SELECT id FROM teams WHERE code='ITA'), (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='POL'), 146, 52, 24),
(1986, 'México', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='FRA'), 132, 52, 24),
(1990, 'Italia', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='ITA'), 115, 52, 24),
(1994, 'Estados Unidos', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='ITA'), (SELECT id FROM teams WHERE code='SWE'), 141, 52, 24),
(1998, 'Francia', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='CRO'), 171, 64, 32),
(2002, 'Corea del Sur/Japón', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='KOR'), 161, 64, 32),
(2006, 'Alemania', (SELECT id FROM teams WHERE code='ITA'), (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='GER'), 147, 64, 32),
(2010, 'Sudáfrica', (SELECT id FROM teams WHERE code='ESP'), (SELECT id FROM teams WHERE code='NED'), (SELECT id FROM teams WHERE code='URU'), 145, 64, 32),
(2014, 'Brasil', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='NED'), 171, 64, 32),
(2018, 'Rusia', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='CRO'), (SELECT id FROM teams WHERE code='BEL'), 169, 64, 32),
(2022, 'Qatar', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='CRO'), 172, 64, 32);

-- ============================================
-- PARTIDOS DEL MUNDIAL 2026 - GRUPOS
-- ============================================
-- Grupo A: México, Sudáfrica, Corea del Sur, República Checa
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'A', 1, '2026-06-11 19:00:00', (SELECT id FROM teams WHERE code='MEX'), (SELECT id FROM teams WHERE code='RSA'), 2, 0, (SELECT id FROM stadiums WHERE name='Estadio Azteca'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'A', 1, '2026-06-12 02:00:00', (SELECT id FROM teams WHERE code='KOR'), (SELECT id FROM teams WHERE code='CZE'), 2, 1, (SELECT id FROM stadiums WHERE name='Estadio Akron'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'A', 2, '2026-06-18 16:00:00', (SELECT id FROM teams WHERE code='CZE'), (SELECT id FROM teams WHERE code='RSA'), 1, 1, (SELECT id FROM stadiums WHERE name='Mercedes-Benz Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'A', 2, '2026-06-18 23:00:00', (SELECT id FROM teams WHERE code='MEX'), (SELECT id FROM teams WHERE code='KOR'), 1, 0, (SELECT id FROM stadiums WHERE name='Estadio Akron'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'A', 3, '2026-06-24 23:00:00', (SELECT id FROM teams WHERE code='CZE'), (SELECT id FROM teams WHERE code='MEX'), 0, 0, (SELECT id FROM stadiums WHERE name='Estadio Azteca'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'A', 3, '2026-06-24 23:00:00', (SELECT id FROM teams WHERE code='RSA'), (SELECT id FROM teams WHERE code='KOR'), 0, 0, (SELECT id FROM stadiums WHERE name='Estadio BBVA'), 'finished');

-- Grupo B: Canadá, Suiza, Qatar, Bosnia y Herzegovina
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'B', 1, '2026-06-13 00:00:00', (SELECT id FROM teams WHERE code='CAN'), (SELECT id FROM teams WHERE code='BIH'), 1, 0, (SELECT id FROM stadiums WHERE name='BMO Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'B', 1, '2026-06-13 20:00:00', (SELECT id FROM teams WHERE code='SUI'), (SELECT id FROM teams WHERE code='QAT'), 2, 0, (SELECT id FROM stadiums WHERE name='BC Place'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'B', 2, '2026-06-19 00:00:00', (SELECT id FROM teams WHERE code='QAT'), (SELECT id FROM teams WHERE code='BIH'), 1, 2, (SELECT id FROM stadiums WHERE name='BMO Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'B', 2, '2026-06-19 03:00:00', (SELECT id FROM teams WHERE code='CAN'), (SELECT id FROM teams WHERE code='SUI'), 0, 1, (SELECT id FROM stadiums WHERE name='BC Place'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'B', 3, '2026-06-25 00:00:00', (SELECT id FROM teams WHERE code='SUI'), (SELECT id FROM teams WHERE code='BIH'), 1, 1, (SELECT id FROM stadiums WHERE name='BMO Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'B', 3, '2026-06-25 00:00:00', (SELECT id FROM teams WHERE code='CAN'), (SELECT id FROM teams WHERE code='QAT'), 2, 0, (SELECT id FROM stadiums WHERE name='BC Place'), 'finished');

-- Grupo C: Brasil, Marruecos, Escocia, Haití
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'C', 1, '2026-06-13 03:00:00', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='SCO'), 3, 1, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'C', 1, '2026-06-13 20:00:00', (SELECT id FROM teams WHERE code='MAR'), (SELECT id FROM teams WHERE code='HAI'), 2, 0, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'C', 2, '2026-06-19 03:00:00', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='MAR'), 2, 1, (SELECT id FROM stadiums WHERE name='SoFi Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'C', 2, '2026-06-19 20:00:00', (SELECT id FROM teams WHERE code='SCO'), (SELECT id FROM teams WHERE code='HAI'), 4, 0, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'C', 3, '2026-06-25 03:00:00', (SELECT id FROM teams WHERE code='MAR'), (SELECT id FROM teams WHERE code='SCO'), 1, 0, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'C', 3, '2026-06-25 03:00:00', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='HAI'), 4, 0, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished');

-- Grupo D: Estados Unidos, Paraguay, Australia, Turquía
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'D', 1, '2026-06-13 03:00:00', (SELECT id FROM teams WHERE code='USA'), (SELECT id FROM teams WHERE code='PAR'), 2, 1, (SELECT id FROM stadiums WHERE name='SoFi Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'D', 1, '2026-06-13 23:00:00', (SELECT id FROM teams WHERE code='AUS'), (SELECT id FROM teams WHERE code='TUR'), 1, 2, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'D', 2, '2026-06-19 20:00:00', (SELECT id FROM teams WHERE code='USA'), (SELECT id FROM teams WHERE code='AUS'), 3, 0, (SELECT id FROM stadiums WHERE name='Mercedes-Benz Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'D', 2, '2026-06-19 23:00:00', (SELECT id FROM teams WHERE code='TUR'), (SELECT id FROM teams WHERE code='PAR'), 2, 0, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'D', 3, '2026-06-25 03:00:00', (SELECT id FROM teams WHERE code='PAR'), (SELECT id FROM teams WHERE code='AUS'), 1, 1, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'D', 3, '2026-06-25 03:00:00', (SELECT id FROM teams WHERE code='USA'), (SELECT id FROM teams WHERE code='TUR'), 1, 1, (SELECT id FROM stadiums WHERE name='SoFi Stadium'), 'finished');

-- Grupo E: Alemania, Ecuador, Costa de Marfil, Curazao
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'E', 2, '2026-06-14 00:00:00', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='CUW'), 7, 1, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'E', 2, '2026-06-14 20:00:00', (SELECT id FROM teams WHERE code='ECU'), (SELECT id FROM teams WHERE code='CIV'), 0, 1, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'E', 3, '2026-06-20 00:00:00', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='ECU'), 2, 1, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'E', 3, '2026-06-20 20:00:00', (SELECT id FROM teams WHERE code='CIV'), (SELECT id FROM teams WHERE code='CUW'), 3, 0, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'E', 4, '2026-06-26 00:00:00', (SELECT id FROM teams WHERE code='ECU'), (SELECT id FROM teams WHERE code='CUW'), 2, 0, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'E', 4, '2026-06-26 00:00:00', (SELECT id FROM teams WHERE code='GER'), (SELECT id FROM teams WHERE code='CIV'), 2, 2, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished');

-- Grupo F: Países Bajos, Japón, Suecia, Túnez
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'F', 2, '2026-06-14 03:00:00', (SELECT id FROM teams WHERE code='NED'), (SELECT id FROM teams WHERE code='TUN'), 3, 1, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'F', 2, '2026-06-14 23:00:00', (SELECT id FROM teams WHERE code='JPN'), (SELECT id FROM teams WHERE code='SWE'), 2, 2, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'F', 3, '2026-06-20 03:00:00', (SELECT id FROM teams WHERE code='NED'), (SELECT id FROM teams WHERE code='JPN'), 2, 2, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'F', 3, '2026-06-20 23:00:00', (SELECT id FROM teams WHERE code='SWE'), (SELECT id FROM teams WHERE code='TUN'), 5, 1, (SELECT id FROM stadiums WHERE name='Estadio BBVA'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'F', 4, '2026-06-26 03:00:00', (SELECT id FROM teams WHERE code='NED'), (SELECT id FROM teams WHERE code='SWE'), 1, 0, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'F', 4, '2026-06-26 03:00:00', (SELECT id FROM teams WHERE code='JPN'), (SELECT id FROM teams WHERE code='TUN'), 3, 0, (SELECT id FROM stadiums WHERE name='Estadio BBVA'), 'finished');

-- Grupo G: Bélgica, Egipto, Irán, Nueva Zelanda
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'G', 2, '2026-06-14 20:00:00', (SELECT id FROM teams WHERE code='BEL'), (SELECT id FROM teams WHERE code='NZL'), 2, 0, (SELECT id FROM stadiums WHERE name='Mercedes-Benz Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'G', 2, '2026-06-14 23:00:00', (SELECT id FROM teams WHERE code='EGY'), (SELECT id FROM teams WHERE code='IRN'), 1, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'G', 3, '2026-06-20 20:00:00', (SELECT id FROM teams WHERE code='BEL'), (SELECT id FROM teams WHERE code='EGY'), 2, 2, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'G', 3, '2026-06-20 23:00:00', (SELECT id FROM teams WHERE code='IRN'), (SELECT id FROM teams WHERE code='NZL'), 1, 0, (SELECT id FROM stadiums WHERE name='Mercedes-Benz Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'G', 4, '2026-06-26 20:00:00', (SELECT id FROM teams WHERE code='BEL'), (SELECT id FROM teams WHERE code='IRN'), 1, 0, (SELECT id FROM stadiums WHERE name='Mercedes-Benz Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'G', 4, '2026-06-26 20:00:00', (SELECT id FROM teams WHERE code='EGY'), (SELECT id FROM teams WHERE code='NZL'), 3, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished');

-- Grupo H: España, Uruguay, Arabia Saudita, Cabo Verde
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'H', 3, '2026-06-15 00:00:00', (SELECT id FROM teams WHERE code='ESP'), (SELECT id FROM teams WHERE code='CPV'), 3, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'H', 3, '2026-06-15 03:00:00', (SELECT id FROM teams WHERE code='URU'), (SELECT id FROM teams WHERE code='KSA'), 2, 1, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'H', 4, '2026-06-21 00:00:00', (SELECT id FROM teams WHERE code='ESP'), (SELECT id FROM teams WHERE code='URU'), 1, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'H', 4, '2026-06-21 03:00:00', (SELECT id FROM teams WHERE code='KSA'), (SELECT id FROM teams WHERE code='CPV'), 2, 0, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'H', 5, '2026-06-27 00:00:00', (SELECT id FROM teams WHERE code='ESP'), (SELECT id FROM teams WHERE code='KSA'), 2, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'H', 5, '2026-06-27 00:00:00', (SELECT id FROM teams WHERE code='URU'), (SELECT id FROM teams WHERE code='CPV'), 3, 0, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished');

-- Grupo I: Francia, Senegal, Noruega, Irak
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'I', 3, '2026-06-15 03:00:00', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='IRQ'), 3, 0, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'I', 3, '2026-06-15 20:00:00', (SELECT id FROM teams WHERE code='SEN'), (SELECT id FROM teams WHERE code='NOR'), 1, 2, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'I', 4, '2026-06-21 03:00:00', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='SEN'), 2, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'I', 4, '2026-06-21 20:00:00', (SELECT id FROM teams WHERE code='NOR'), (SELECT id FROM teams WHERE code='IRQ'), 5, 1, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'I', 5, '2026-06-27 03:00:00', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='NOR'), 2, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'I', 5, '2026-06-27 03:00:00', (SELECT id FROM teams WHERE code='SEN'), (SELECT id FROM teams WHERE code='IRQ'), 2, 0, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished');

-- Grupo J: Argentina, Austria, Argelia, Jordania
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'J', 3, '2026-06-15 20:00:00', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='JOR'), 3, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'J', 3, '2026-06-15 23:00:00', (SELECT id FROM teams WHERE code='AUT'), (SELECT id FROM teams WHERE code='ALG'), 2, 0, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'J', 4, '2026-06-21 20:00:00', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='AUT'), 2, 0, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'J', 4, '2026-06-21 23:00:00', (SELECT id FROM teams WHERE code='ALG'), (SELECT id FROM teams WHERE code='JOR'), 2, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'J', 5, '2026-06-27 20:00:00', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='ALG'), 2, 0, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'J', 5, '2026-06-27 20:00:00', (SELECT id FROM teams WHERE code='AUT'), (SELECT id FROM teams WHERE code='JOR'), 1, 0, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished');

-- Grupo K: Portugal, Colombia, RD Congo, Uzbekistán
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'K', 4, '2026-06-16 00:00:00', (SELECT id FROM teams WHERE code='POR'), (SELECT id FROM teams WHERE code='UZB'), 2, 0, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'K', 4, '2026-06-16 03:00:00', (SELECT id FROM teams WHERE code='COL'), (SELECT id FROM teams WHERE code='COD'), 3, 1, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'K', 5, '2026-06-22 00:00:00', (SELECT id FROM teams WHERE code='POR'), (SELECT id FROM teams WHERE code='COL'), 1, 1, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'K', 5, '2026-06-22 03:00:00', (SELECT id FROM teams WHERE code='COD'), (SELECT id FROM teams WHERE code='UZB'), 2, 0, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'K', 6, '2026-06-28 00:00:00', (SELECT id FROM teams WHERE code='COL'), (SELECT id FROM teams WHERE code='UZB'), 2, 0, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'K', 6, '2026-06-28 00:00:00', (SELECT id FROM teams WHERE code='POR'), (SELECT id FROM teams WHERE code='COD'), 2, 0, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished');

-- Grupo L: Inglaterra, Croacia, Ghana, Panamá
INSERT INTO matches (tournament_id, stage, `group`, match_day, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'group', 'L', 4, '2026-06-16 03:00:00', (SELECT id FROM teams WHERE code='ENG'), (SELECT id FROM teams WHERE code='PAN'), 2, 0, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'L', 4, '2026-06-16 20:00:00', (SELECT id FROM teams WHERE code='CRO'), (SELECT id FROM teams WHERE code='GHA'), 2, 1, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'L', 5, '2026-06-22 03:00:00', (SELECT id FROM teams WHERE code='ENG'), (SELECT id FROM teams WHERE code='CRO'), 1, 1, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'L', 5, '2026-06-22 20:00:00', (SELECT id FROM teams WHERE code='GHA'), (SELECT id FROM teams WHERE code='PAN'), 3, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'L', 6, '2026-06-28 03:00:00', (SELECT id FROM teams WHERE code='ENG'), (SELECT id FROM teams WHERE code='GHA'), 2, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'group', 'L', 6, '2026-06-28 03:00:00', (SELECT id FROM teams WHERE code='CRO'), (SELECT id FROM teams WHERE code='PAN'), 3, 0, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished');

-- ============================================
-- PARTIDOS - OCTAVOS DE FINAL (Round of 32)
-- ============================================
INSERT INTO matches (tournament_id, stage, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-06-30 16:00:00', (SELECT id FROM teams WHERE code='MEX'), (SELECT id FROM teams WHERE code='SUI'), 2, 1, (SELECT id FROM stadiums WHERE name='Estadio Azteca'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-06-30 20:00:00', (SELECT id FROM teams WHERE code='BRA'), (SELECT id FROM teams WHERE code='TUR'), 3, 1, (SELECT id FROM stadiums WHERE name='SoFi Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-06-30 20:00:00', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='PAR'), 4, 1, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-01 00:00:00', (SELECT id FROM teams WHERE code='NOR'), (SELECT id FROM teams WHERE code='RSA'), 5, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-01 03:00:00', (SELECT id FROM teams WHERE code='USA'), (SELECT id FROM teams WHERE code='CIV'), 1, 0, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-01 16:00:00', (SELECT id FROM teams WHERE code='MEX'), (SELECT id FROM teams WHERE code='ENG'), 2, 3, (SELECT id FROM stadiums WHERE name='Estadio Azteca'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-02 00:00:00', (SELECT id FROM teams WHERE code='POR'), (SELECT id FROM teams WHERE code='ESP'), 0, 1, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-02 03:00:00', (SELECT id FROM teams WHERE code='USA'), (SELECT id FROM teams WHERE code='BEL'), 1, 4, (SELECT id FROM stadiums WHERE name='MetLife Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-02 16:00:00', (SELECT id FROM teams WHERE code='NOR'), (SELECT id FROM teams WHERE code='BRA'), 2, 1, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-02 20:00:00', (SELECT id FROM teams WHERE code='MAR'), (SELECT id FROM teams WHERE code='AUT'), 3, 1, (SELECT id FROM stadiums WHERE name='Lincoln Financial Field'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-03 00:00:00', (SELECT id FROM teams WHERE code='COL'), (SELECT id FROM teams WHERE code='ARG'), 1, 3, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-03 03:00:00', (SELECT id FROM teams WHERE code='ENG'), (SELECT id FROM teams WHERE code='CRO'), 2, 1, (SELECT id FROM stadiums WHERE name='Mercedes-Benz Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-03 16:00:00', (SELECT id FROM teams WHERE code='ESP'), (SELECT id FROM teams WHERE code='ITA'), 2, 0, (SELECT id FROM stadiums WHERE name='SoFi Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-03 20:00:00', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='KOR'), 3, 1, (SELECT id FROM stadiums WHERE name='NRG Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-04 00:00:00', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='EGY'), 3, 2, (SELECT id FROM stadiums WHERE name='AT&T Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'round_of_32', '2026-07-04 03:00:00', (SELECT id FROM teams WHERE code='SUI'), (SELECT id FROM teams WHERE code='COL'), 0, 0, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished');

-- ============================================
-- PARTIDOS - CUARTOS DE FINAL
-- ============================================
INSERT INTO matches (tournament_id, stage, match_date, home_team_id, away_team_id, home_score, away_score, stadium_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'quarter_final', '2026-07-09 20:00:00', (SELECT id FROM teams WHERE code='FRA'), (SELECT id FROM teams WHERE code='MAR'), NULL, NULL, (SELECT id FROM stadiums WHERE name='Gillette Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'quarter_final', '2026-07-10 15:00:00', (SELECT id FROM teams WHERE code='ESP'), (SELECT id FROM teams WHERE code='BEL'), NULL, NULL, (SELECT id FROM stadiums WHERE name='SoFi Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'quarter_final', '2026-07-11 17:00:00', (SELECT id FROM teams WHERE code='NOR'), (SELECT id FROM teams WHERE code='ENG'), NULL, NULL, (SELECT id FROM stadiums WHERE name='Hard Rock Stadium'), 'finished'),
((SELECT id FROM tournaments WHERE year=2026), 'quarter_final', '2026-07-11 21:00:00', (SELECT id FROM teams WHERE code='ARG'), (SELECT id FROM teams WHERE code='SUI'), NULL, NULL, (SELECT id FROM stadiums WHERE name='Arrowhead Stadium'), 'finished');

-- ============================================
-- PARTIDOS PENDIENTES - SEMIFINALES
-- ============================================
INSERT INTO matches (tournament_id, stage, match_date, home_team_id, away_team_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'semi_final', '2026-07-14 15:00:00', NULL, NULL, 'scheduled'),
((SELECT id FROM tournaments WHERE year=2026), 'semi_final', '2026-07-15 15:00:00', NULL, NULL, 'scheduled');

-- ============================================
-- PARTIDOS PENDIENTES - TERCER PUESTO
-- ============================================
INSERT INTO matches (tournament_id, stage, match_date, home_team_id, away_team_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'third_place', '2026-07-18 17:00:00', NULL, NULL, 'scheduled');

-- ============================================
-- PARTIDOS PENDIENTES - FINAL
-- ============================================
INSERT INTO matches (tournament_id, stage, match_date, home_team_id, away_team_id, status) VALUES
((SELECT id FROM tournaments WHERE year=2026), 'final', '2026-07-19 15:00:00', NULL, NULL, 'scheduled');
