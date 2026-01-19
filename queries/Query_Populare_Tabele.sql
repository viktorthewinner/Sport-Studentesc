INSERT INTO Universitate (id, abreviere, rector)
VALUES 
(1, 'UPB', 'Mihnea Costoiu'),
(2, 'UB', 'Marian Preda'),
(3, 'ASE', 'Nicolae Istudor'),
(4, 'UMF', 'Viorel Jinga');

---

INSERT INTO Facultate (id, nume, decan, id_universitate)
VALUES 
(101, 'Automatica', 'Popescu I.', 1),
(102, 'Electronica', 'Ionescu A.', 1),
(201, 'Drept', 'Vasilescu C.', 2),
(301, 'Cibernetica', NULL, 3),
(401, 'Medicina', 'Dr. Popa', 4);

---

INSERT INTO Echipa (id, nume, antrenor, numar_jucatori, rating, sport, id_facultate)
VALUES 
(1, 'AC Dragons', 'Vlad M.', 12, 4.5, 'Baschet', 101),
(2, 'ETI Spikers', 'Elena D.', 10, 3.9, 'Volei', 102),
(3, 'Juristii United', 'Marius N.', 11, 4.1, 'Fotbal', 201),
(4, 'CSIE Ballers', 'Andrei B.', 14, 4.8, 'Baschet', 301),
(5, 'MediTech', 'Dragan I.', 10, 4.2, 'Volei', 401),
(6, 'RoboCoders', 'Stancu L.', 13, 4.7, 'Baschet', 101),
(7, 'ElectroShocks', 'Dinu S.', 9, 3.5, 'Handbal', 102),
(8, 'Lex Force', 'Ciobanu C.', 10, 4.0, 'Volei', 201),
(9, 'Statistikos', 'Neagu P.', 15, 4.6, 'Fotbal', 301),
(10, 'Cardiaci', NULL, 12, 4.3, 'Handbal', 401),
(11, 'Algoritmicii', 'Miron O.', 11, 4.4, 'Baschet', 101),
(12, 'Telecomm', 'Badea R.', 10, 3.8, 'Volei', 102),
(13, 'Penali', 'Gheorghe M.', 9, 4.0, 'Tenis', 201),
(14, 'InfoStars', 'Oprea F.', 13, 4.9, 'Baschet', 301),
(15, 'Urgenta', 'Toma A.', 11, NULL, 'Handbal', 401);

---

INSERT INTO Jucator (id, cnp, nume, varsta, an_facultate)
VALUES 
(1, 1980101410001, 'Popa Radu', 27, 4),
(2, 2990505410002, 'Georgescu Iulia', 24, 3),
(3, 5010606410003, 'Tudor Alex', 21, 2),
(4, 1970707410004, 'Vasile Ion', 29, 5),
(5, 6000808410005, 'Dinu Andreea', 23, 3),
(6, 1960909410006, 'Matei Andrei', 30, 5),
(7, 5020101410007, 'Petrescu Rares', 20, 1),
(8, 2950202410008, 'Gheorghe C.', 31, 5),
(9, 6030303410009, 'Ionescu George', 22, 3),
(10, 1990404410010, 'Luca Bogdan', 26, NULL),
(11, 2940505410011, 'Muresan Diana', 32, 5),
(12, 5020606410012, 'Sandu Daniel', 21, 2),
(13, 1950707410013, 'Cristian L.', 31, 5),
(14, 6030808410014, 'Nistor Anca', 20, NULL),
(15, 1980909410015, 'Florescu M.', 27, 4),
(16, 5011010410016, 'Marin Adrian', 22, 3),
(17, 2961111410017, 'Popoviciu V.', 30, 5),
(18, 1971212410018, 'Stan Radu', 29, 4),
(19, 6000113410019, 'Toma Roxana', 23, 3),
(20, 5020214410020, 'Titu Andrei', 21, NULL),
(21, 1940315410021, 'Alexandru N.', 33, 5),
(22, 2970416410022, 'Barbu Mirela', 28, 4),
(23, 5030517410023, 'Ciobanu L.', 20, 1),
(24, 6010618410024, 'Dinescu D.', NULL, 3),
(25, 1980719410025, 'Enache Mihai', 27, 4),
(26, 2990820410026, 'Filip Teodora', 25, 3),
(27, 5020921410027, 'Horia Tudor', 21, 2),
(28, 1961022410028, 'Iancu Ionut', 30, 5),
(29, 6001123410029, 'Jianu Alex', 23, 3),
(30, 5011224410030, 'Lazăr Ștefan', 22, 3),
(31, 2950125410031, 'Marinescu V.', 31, 5),
(32, 1990226410032, 'Neagu Cristi', 26, 4),
(33, 6030327410033, 'Olaru Mihnea', 20, 1),
(34, 5000428410034, 'Preda Andrei', 24, 3),
(35, 1970529410035, 'Rotaru Adrian', 29, 5),
(36, 2980630410036, 'Simion D.', 26, 4),
(37, 5020701410037, 'Stanciu R.', NULL, 2),
(38, 6000802410038, 'Tofan Claudia', 23, 3),
(39, 1990903410039, 'Udrea Florin', 26, 4),
(40, 5031004410040, 'Vornicu V.', 20, 1),
(41, 2951105410041, 'Zaharia N.', 31, 5),
(42, 1981206410042, 'Apostol D.', 27, 4),
(43, 6010107410043, 'Badescu M.', NULL, 3),
(44, 5000208410044, 'Cazacu S.', NULL, 3),
(45, 1960309410045, 'Dumitru O.', 30, 5),
(46, 2990410410046, 'Ene Iuliana', 25, 3),
(47, 5020511410047, 'Florea T.', 21, 2),
(48, 6030612410048, 'Ganea Luciana', 20, 1),
(49, 1970713410049, 'Hancu Adrian', 29, 5),
(50, 1940814410050, 'Iliescu Mircea', 32, 5);

---

INSERT INTO EchipaJucator (id_echipa, id_jucator, vechime, nr_tricou, pozitie)
VALUES 
(1, 1, 5, 10, 'Centru'),
(1, 6, 1, 12, 'Fundas'),
(1, 11, 3, 15, 'Pivot'),
(1, 16, 2, 7, NULL),
(1, 21, 0, 8, 'Fundas'),
(1, 26, 3, 4, 'Pivot'),
(1, 31, 4, 9, 'Centru'),
(2, 2, 3, 5, 'Atacant'),
(2, 7, 2, 6, 'Ridicator'),
(2, 12, 1, 1, NULL),
(2, 17, 3, 14, NULL),
(2, 22, 1, 11, 'Ridicator'),
(2, 27, 0, 2, 'Libero'),
(2, 32, 4, 3, 'Atacant'),
(3, 3, 1, 9, 'Mijlocas'),
(3, 8, 4, 1, 'Fundas'),
(3, 13, 3, 18, 'Atacant'),
(3, 18, 5, 19, 'Mijlocas'),
(3, 23, 2, 17, 'Fundas'),
(3, 28, 7, 21, 'Atacant'),
(3, 33, 0, 22, 'Mijlocas'),
(4, 4, 2, 15, 'Fundas'),
(4, 9, 0, 4, 'Centru'),
(4, 14, 0, 6, 'Fundas'),
(4, 19, 2, 13, 'Centru'),
(4, 24, 0, 10, 'Fundas'),
(4, 29, 2, 5, 'Centru'),
(4, 34, 3, 16, 'Fundas'),
(5, 5, 3, 8, 'Ridicator'),
(5, 10, 4, 11, 'Atacant'),
(5, 15, 5, 14, 'Libero'),
(5, 20, 1, 1, NULL),
(5, 25, 3, 2, 'Atacant'),
(5, 30, 1, 3, 'Libero'),
(5, 35, 6, 7, 'Ridicator'),
(6, 36, 4, 10, 'Pivot'),
(7, 37, 0, 8, 'Extrema'),
(8, 38, 1, 15, 'Atacant'),
(9, 39, 4, 9, 'Mijlocas'),
(10, 40, 0, 1, 'Portar'),
(11, 41, 4, 11, 'Centru'),
(11, 46, 3, 12, 'Fundas'),
(12, 42, 0, 5, 'Libero'),
(12, 47, 1, 6, 'Atacant'),
(13, 43, 1, 9, 'Singles'),
(13, 48, 0, 1, 'Doubles'),
(14, 44, 2, 15, NULL),
(14, 49, 6, 4, 'Centru'),
(15, 45, 7, 8, 'Inter'),
(15, 50, 9, 10, 'Pivot');

---

INSERT INTO Turneu (id, nume, premiu, sport, data_inceput, data_sfarsit)
VALUES 
(1, 'Cupa Decanului - B', 5000.00, 'Baschet', '2025-10-01', '2025-10-05'),
(2, 'Campionatul Univers', 12000.00, 'Volei', '2025-11-15', '2025-11-20'),
(3, 'Liga de Toamna', 7500.50, 'Fotbal', '2025-09-01', '2025-12-01'),
(4, 'Turneu Iarna', 3000.00, 'Handbal', '2026-01-10', '2026-01-15'),
(5, 'Cupa Primavera', 1500.00, 'Tenis', '2026-03-20', '2026-03-22');

---

INSERT INTO Meci (id, data, locatie, ora, faza_turneu, stare_meci, id_turneu)
VALUES 
(1, '2025-10-01', 'Sala Polivalenta', '10:00:00', 'Grupe', 'Finalizat', 1),
(2, '2025-10-01', 'Sala Polivalenta', '12:00:00', 'Grupe', 'Finalizat', 1),
(3, '2025-10-01', 'Teren 1', '14:00:00', 'Grupe', 'Finalizat', 1),
(4, '2025-10-01', 'Teren 1', '16:00:00', 'Grupe', 'Finalizat', 1),
(5, '2025-10-02', 'Sala Polivalenta', '10:00:00', 'Grupe', 'Finalizat', 1),
(6, '2025-10-02', 'Sala Polivalenta', '12:00:00', 'Grupe', 'Finalizat', 1),
(7, '2025-10-02', 'Teren 1', '14:00:00', 'Grupe', 'Finalizat', 1),
(8, '2025-10-02', 'Teren 1', '16:00:00', 'Sferturi', 'Finalizat', 1),
(9, '2025-10-03', 'Sala Polivalenta', '10:00:00', 'Sferturi', 'Finalizat', 1),
(10, '2025-10-03', 'Sala Polivalenta', '14:00:00', 'Semifinale', 'Finalizat', 1),
(11, '2025-10-05', 'Arena Nationala', '19:00:00', 'Finala', 'Finalizat', 1),
(12, '2025-11-15', 'Sala Sporturilor', '11:00:00', 'Grupe', 'Programat', 2),
(13, '2025-11-15', 'Sala Sporturilor', '13:00:00', 'Grupe', 'Programat', 2),
(14, '2025-11-15', 'Teren 2', '15:00:00', 'Grupe', 'Programat', 2),
(15, '2025-11-16', 'Sala Sporturilor', '11:00:00', 'Grupe', 'Programat', 2),
(16, '2025-11-16', 'Sala Sporturilor', '13:00:00', 'Sferturi', 'Programat', 2),
(17, '2025-11-17', 'Sala Sporturilor', '11:00:00', 'Semifinale', 'Programat', 2),
(18, '2025-11-17', 'Sala Sporturilor', '15:00:00', 'Finala', 'Programat', 2),
(19, '2025-10-03', 'Teren 1', '16:00:00', 'Sferturi', 'Finalizat', 1),
(20, '2025-11-16', 'Teren 2', '15:00:00', 'Sferturi', 'Programat', 2);

---

INSERT INTO EchipaMeci (id_meci, id_echipa, scor, castigator)
VALUES 
(1, 1, '78-75', 'DA'), (1, 2, '75-78', 'NU'),
(2, 3, '2-1', 'DA'), (2, 4, '1-2', 'NU'),
(3, 5, '3-0', 'DA'), (3, 6, '0-3', 'NU'),
(4, 7, '25-23', 'DA'), (4, 8, '23-25', 'NU'),
(5, 9, '5-2', 'DA'), (5, 10, '2-5', 'NU'),
(6, 11, '88-60', 'DA'), (6, 12, '60-88', 'NU'),
(7, 1, '1-0', 'DA'), (7, 3, '0-1', 'NU'),
(8, 5, '3-1', 'DA'), (8, 7, '1-3', 'NU'),
(9, 9, '2-0', 'DA'), (9, 11, '0-2', 'NU'),
(10, 1, '68-65', 'DA'), (10, 5, '65-68', 'NU'),
(11, 9, '92-88', 'DA'), (11, 1, '88-92', 'NU'),
(12, 13, NULL, NULL), (12, 14, NULL, NULL),
(13, 15, NULL, NULL), (13, 2, NULL, NULL),
(14, 4, NULL, NULL), (14, 6, NULL, NULL),
(15, 8, NULL, NULL), (15, 10, NULL, NULL),
(16, 12, NULL, NULL), (16, 1, NULL, NULL),
(17, 3, NULL, NULL), (17, 5, NULL, NULL),
(18, 7, NULL, NULL), (18, 9, NULL, NULL),
(19, 11, NULL, NULL), (19, 13, NULL, NULL),
(20, 15, NULL, NULL), (20, 1, NULL, NULL);

