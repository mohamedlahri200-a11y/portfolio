CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

CREATE TABLE profile (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL DEFAULT 'Mohamed Lahri',
    title VARCHAR(200) NOT NULL DEFAULT 'Étudiant Ingénieur en Génie Informatique',
    bio TEXT,
    email VARCHAR(255) DEFAULT 'mohamed.lahri200@gmail.com',
    linkedin VARCHAR(255) DEFAULT 'https://www.linkedin.com/in/mohamed-lahri-52067a322',
    github VARCHAR(255) DEFAULT 'https://github.com/mohamedlahri200-a11y',
    avatar_url VARCHAR(255) DEFAULT 'img/photo.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    tech_stack VARCHAR(500),
    image_url VARCHAR(255),
    github_url VARCHAR(255),
    live_url VARCHAR(255),
    featured TINYINT(1) DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'Autre',
    level INT DEFAULT 80,
    display_order INT DEFAULT 0
);

CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Données de départ
INSERT INTO profile (name, title, bio) VALUES (
    'MOHAMED LAHRI',
'Élève Ingénieur en Génie Informatique',
'Spécialisation : Génie Logiciel & Intelligence Artificielle (ENSA Oujda)',
'Passionné par la conception d''architectures logicielles robustes et l''exploration des modèles d''intelligence artificielle. Actuellement en 1ère année du cycle ingénieur à l''ENSA Oujda, je m''efforce de transformer des problématiques complexes en solutions numériques innovantes, alliant performance algorithmique et expérience utilisateur optimisée.'
);

INSERT INTO projects (title, description, tech_stack, featured, display_order) VALUES
('APOGEE', 'Système de gestion académique complet avec gestion des notes, des étudiants et des modules.', 'Java,MySQL,JDBC', 1, 1),
('IA Reports', 'Génération automatique de rapports grâce au traitement du langage naturel.', 'Python,NLP,Flask', 1, 2),
('Snake Game', 'Jeu Snake classique avec interface graphique et système de scores.', 'Python,Tkinter', 1, 3),
('TaskFlow', 'Application web de gestion de tâches avec drag & drop.', 'JavaScript,HTML,CSS', 0, 4),
('E-commerce', 'Plateforme de commerce en ligne avec panier et paiement.', 'PHP,MySQL,Bootstrap', 0, 5),
('Crypto Dashboard', 'Tableau de bord temps réel des cryptomonnaies.', 'React,API,Chart.js', 0, 6);

INSERT INTO skills (name, category, level, display_order) VALUES
('Python', 'Langages', 90, 1),
('Java', 'Langages', 85, 2),
('JavaScript', 'Langages', 80, 3),
('C', 'Langages', 75, 4),
('HTML/CSS', 'Langages', 90, 5),
('SQL', 'Langages', 85, 6),
('React', 'Frameworks & Outils', 75, 7),
('Git/GitHub', 'Frameworks & Outils', 85, 8),
('Flask', 'Frameworks & Outils', 70, 9),
('Machine Learning', 'IA & Data', 75, 10),
('NLP', 'IA & Data', 70, 11),
('Problem Solving', 'Soft Skills', 90, 12),
('Travail d''équipe', 'Soft Skills', 85, 13),
('Communication', 'Soft Skills', 80, 14);
