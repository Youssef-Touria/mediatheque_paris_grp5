-- Schéma de base de données pour l'application PHP MVC
-- Exécutez ce script dans votre base de données MySQL

CREATE DATABASE IF NOT EXISTS mediatheque CHARACTER SET utf8 COLLATE utf8_general_ci;
USE mediatheque;

-- Table des utilisateurs
CREATE TABLE users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	nom VARCHAR(100) NOT NULL,
	prenom VARCHAR(100) NOT NULL,
	email VARCHAR(150) NOT NULL UNIQUE,
	role enum('user','admin', 'superadmin') NOT NULL,
	password VARCHAR(255) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Index pour optimiser les recherches
CREATE INDEX idx_users_email ON users(email);

-- Données de test (optionnel)
-- Mot de passe : "password123"
INSERT INTO users (nom, prenom, email, password) VALUES 
('John', 'Doe', 'john@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6'),
('Jane', 'Smith', 'jane@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6'),
('Admin', 'User', 'admin@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6');

-- Table de messages de contact (exemple d'extension)
CREATE TABLE contact_messages (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	email VARCHAR(150) UNIQUE NOT NULL,
	message TEXT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	read_at TIMESTAMP NULL
);

-- Table des médias
CREATE TABLE medias (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	genre VARCHAR(255) NOT NULL,
	year INT,
	type enum('book','movie','videogame') NOT NULL,
	cover_image VARCHAR(255),
	stock INT DEFAULT 1,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE INDEX idx_medias_title ON medias(title);
CREATE INDEX idx_medias_type ON medias(type);
CREATE INDEX idx_medias_genre ON medias(genre);

-- Table des films
CREATE TABLE movies (
	id INT AUTO_INCREMENT PRIMARY KEY,
	media_id INT NOT NULL,
	director VARCHAR(255) NOT NULL,
	duration INT NOT NULL, -- durée en minutes
	rating enum('general','-12','-16','-18') NOT NULL,
	synopsis TEXT NOT NULL,
	FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);
CREATE INDEX idx_movies_director ON movies(director);
CREATE INDEX idx_movies_rating ON movies(rating);

-- Table des livres
create TABLE books (
	id INT AUTO_INCREMENT PRIMARY KEY,
	media_id INT NOT NULL,
	author VARCHAR(255) NOT NULL,
	isbn VARCHAR(20) UNIQUE,
	pages INT NOT NULL,
	summary TEXT NOT NULL,
	FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);
CREATE INDEX idx_books_author ON books(author);
CREATE INDEX idx_books_isbn ON books(isbn);

-- Table des jeux vidéo
CREATE TABLE videogames (
	id INT AUTO_INCREMENT PRIMARY KEY,
	media_id INT NOT NULL,
	publisher VARCHAR(255) NOT NULL,
	platform VARCHAR(255) NOT NULL,
	min_age enum('3','7','12','16','18') NOT NULL,
	description TEXT NOT NULL,
	FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);
CREATE INDEX idx_videogames_platform ON videogames(platform);
CREATE INDEX idx_videogames_min_age ON videogames(min_age);
CREATE INDEX idx_videogames_publisher ON videogames(publisher);

-- Table des emprunts
CREATE TABLE loans (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_id INT NOT NULL,
	media_id INT NOT NULL,
	loan_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	return_date TIMESTAMP NULL,
	status enum('ongoing','returned') DEFAULT 'ongoing',
	FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
	FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);
CREATE INDEX idx_loans_user ON loans(user_id);
CREATE INDEX idx_loans_media ON loans(media_id);
CREATE INDEX idx_loans_status ON loans(status);
CREATE INDEX idx_loans_loan_date ON loans(loan_date);
CREATE INDEX idx_loans_return_date ON loans(return_date);

-- Table de paramètres de configuration
CREATE TABLE settings (
	id INT AUTO_INCREMENT PRIMARY KEY,
	key_name VARCHAR(100) NOT NULL UNIQUE,
	value TEXT,
	description TEXT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Paramètres par défaut
INSERT INTO settings (key_name, value, description) VALUES 
('site_name', 'Mediathèque', 'Nom du site web'),
('maintenance_mode', '0', 'Mode maintenance (0 = désactivé, 1 = activé)'),
('max_login_attempts', '5', 'Nombre maximum de tentatives de connexion'),
('session_timeout', '7200', 'Timeout de session en secondes');

-- Vue pour les statistiques
CREATE VIEW user_stats AS
SELECT 
	COUNT(*) as total_users,
	COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_users_30d,
	COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as new_users_7d
FROM users; 