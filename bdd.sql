CREATE DATABASE IF NOT EXISTS dailymunch CHARSET UTF8MB4;

USE dailymunch;

CREATE TABLE IF NOT EXISTS role_access(
    id_role_access INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    name VARCHAR(50) NOT NULL UNIQUE
)ENGINE=INNODB;

CREATE TABLE IF NOT EXISTS user_identification(
    id_user_identification INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    height INT NOT NULL,
    weight INT NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    pass VARCHAR(100) NOT NULL,
    id_role_access INT NOT NULL,
    CONSTRAINT fk_user_identification_role_access
	   FOREIGN KEY(id_role_access)
	    REFERENCES role_access(id_role_access)
)ENGINE=INNODB;

CREATE TABLE IF NOT EXISTS log_weight(
    id_log_weight INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    date_created DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
    weight INT NOT NULL,
    id_user_identification INT NOT NULL,
    CONSTRAINT fk_record_user
   	    FOREIGN KEY(id_user_identification)
		REFERENCES user_identification(id_user_identification)
)ENGINE=INNODB;

-- Aliment basé sur le retour d'OPEN FOOD FACTS
CREATE TABLE IF NOT EXISTS food(
    code VARCHAR(20) PRIMARY KEY NOT NULL,
    name VARCHAR(150) NOT NULL,
    kcal_100g DECIMAL(6,2) NOT NULL
)ENGINE=INNODB;

INSERT INTO role_access(id_role_access, name) VALUES
    (1, 'ROLE_ADMIN'),
    (2, 'ROLE_USER');

INSERT INTO food (code, name, kcal_100g) VALUES 
    (000000, 'Pomme', 52),
    (000001, 'Banane', 89),
    (000002, 'Flocons d''avoine', 389),
    (000003, 'Poire', 46),
    (000004, 'Orange', 47),
    (000005, 'Carotte', 41),
    (000006, 'Brocoli', 34),
    (000007, 'Tomate', 18),
    (000008, 'Avocat', 160),
    (000009, 'Noix de pécan', 650),
    (000010, 'Noix de Grenoble', 680),
    (000011, 'Amandes', 579),
    (000012, 'Quinoa', 368),
    (000013, 'Riz brun', 123),
    (000014, 'Saumon', 208),
    (000015, 'Poulet', 165),
    (000016, 'Lentilles', 352),
    (000017, 'Œuf', 155),
    (000018, 'Pain complet', 265),
    (000019, 'Fromage, Cheddar', 401),
    (000020, 'Lait', 42),
    (000021, 'Yaourt nature', 60),
    (000022, 'Miel', 304),
    (000023, 'Moutarde', 40),
    (000024, 'Graines de chia', 486),
    (000025, 'Quinoa sucré', 395),
    (000026, 'Courge', 40),
    (000027, 'Épinards', 23),
    (000028, 'Maïs', 94),
    (000029, 'Pâtes', 350),
    (000030, 'Bœuf maigre', 250),
    (000031, 'Poisson blanc', 99),
    (000032, 'Farine de riz', 360),
    (000033, 'Beurre', 717),
    (000034, 'Chocolat noir', 560),
    (000035, 'Légumes verts', 20),
    (000036, 'Farine d''avoine', 389),
    (000037, 'Graines de lin', 488),
    (000038, 'Raisins', 69),
    (000039, 'Mangue', 79),
    (000040, 'Kiwi', 62),
    (000041, 'Pois chiches', 164),
    (000042, 'Chou-fleur', 25),
    (000043, 'Poireau', 24),
    (000044, 'Ail', 14),
    (000045, 'Céleri', 16),
    (000046, 'Betterave cuite', 43),
    (000047, 'Haricots rouges', 130),
    (000048, 'Pois verts', 41),
    (000049, 'Pêche', 39),
    (000050, 'Cerise', 47),
    (000051, 'Mûre', 57),
    (000052, 'Fraise', 32),
    (000053, 'Fraise Andalouse', 220),
    (000054, 'Lait Frais', 60),
    (000055, 'Confiture de fraise', 220);

SHOW DATABASES;
SELECT * FROM user_identification;
SELECT * FROM role_access;
SELECT * FROM log_weight;
SELECT * FROM food;