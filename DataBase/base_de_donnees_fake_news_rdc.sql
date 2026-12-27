-- =========================================================
-- BASE DE DONNÉES : PLATEFORME WEB DE DÉTECTION DES FAUSSES INFORMATIONS
-- Sujet : Plateforme web de détection des fausses informations
-- ou des informations truquées sur les réseaux sociaux en RDC
-- SGBD : MySQL / MariaDB
-- =========================================================

CREATE DATABASE IF NOT EXISTS fake_news_rdc;
USE fake_news_rdc;

CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    postnom VARCHAR(100),
    prenom VARCHAR(100),
    sexe ENUM('Masculin', 'Feminin') DEFAULT 'Masculin',
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    mot_de_passe VARCHAR(255) NOT NULL,
    photo_profil VARCHAR(255),
    role ENUM('Administrateur', 'Analyste', 'Utilisateur') DEFAULT 'Utilisateur',
    statut ENUM('Actif', 'Inactif', 'Suspendu') DEFAULT 'Actif',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reseaux_sociaux (
    id_reseau INT AUTO_INCREMENT PRIMARY KEY,
    nom_reseau VARCHAR(100) NOT NULL,
    description TEXT,
    url_site VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE publications (
    id_publication INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT,
    id_reseau INT,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    image VARCHAR(255),
    lien_source VARCHAR(255),
    auteur_publication VARCHAR(150),
    date_publication DATETIME,
    langue VARCHAR(50) DEFAULT 'Français',
    statut_analyse ENUM('En attente', 'Analyse en cours', 'Analyse terminée') DEFAULT 'En attente',
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_publication_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,

    CONSTRAINT fk_publication_reseau
        FOREIGN KEY (id_reseau)
        REFERENCES reseaux_sociaux(id_reseau)
        ON DELETE SET NULL
);

CREATE TABLE categories_fausses_infos (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom_categorie VARCHAR(100) NOT NULL,
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE analyses (
    id_analyse INT AUTO_INCREMENT PRIMARY KEY,
    id_publication INT NOT NULL,
    id_analyste INT,
    id_categorie INT,
    score_fiabilite DECIMAL(5,2) DEFAULT 0.00,
    niveau_risque ENUM('Faible', 'Moyen', 'Élevé') DEFAULT 'Faible',
    resultat ENUM('Vraie Information', 'Fausse Information', 'Information Truquée', 'Information Douteuse') NOT NULL,
    commentaire TEXT,
    recommandations TEXT,
    date_analyse TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_analyse_publication
        FOREIGN KEY (id_publication)
        REFERENCES publications(id_publication)
        ON DELETE CASCADE,

    CONSTRAINT fk_analyse_analyste
        FOREIGN KEY (id_analyste)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE SET NULL,

    CONSTRAINT fk_analyse_categorie
        FOREIGN KEY (id_categorie)
        REFERENCES categories_fausses_infos(id_categorie)
        ON DELETE SET NULL
);

CREATE TABLE commentaires (
    id_commentaire INT AUTO_INCREMENT PRIMARY KEY,
    id_publication INT NOT NULL,
    id_utilisateur INT NOT NULL,
    contenu_commentaire TEXT NOT NULL,
    date_commentaire TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_commentaire_publication
        FOREIGN KEY (id_publication)
        REFERENCES publications(id_publication)
        ON DELETE CASCADE,

    CONSTRAINT fk_commentaire_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE
);

CREATE TABLE signalements (
    id_signalement INT AUTO_INCREMENT PRIMARY KEY,
    id_publication INT NOT NULL,
    id_utilisateur INT NOT NULL,
    motif TEXT NOT NULL,
    statut ENUM('En attente', 'Traité', 'Rejeté') DEFAULT 'En attente',
    date_signalement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_signalement_publication
        FOREIGN KEY (id_publication)
        REFERENCES publications(id_publication)
        ON DELETE CASCADE,

    CONSTRAINT fk_signalement_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE
);

CREATE TABLE historiques_connexion (
    id_historique INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    adresse_ip VARCHAR(100),
    navigateur VARCHAR(255),
    systeme_exploitation VARCHAR(255),
    date_connexion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_historique_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE
);

CREATE TABLE notifications (
    id_notification INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    statut ENUM('Lu', 'Non lu') DEFAULT 'Non lu',
    date_notification TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_notification_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE
);

CREATE TABLE statistiques (
    id_statistique INT AUTO_INCREMENT PRIMARY KEY,
    total_publications INT DEFAULT 0,
    total_fausses_infos INT DEFAULT 0,
    total_infos_verifiees INT DEFAULT 0,
    total_utilisateurs INT DEFAULT 0,
    date_mise_a_jour TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO reseaux_sociaux (nom_reseau, description, url_site)
VALUES
('Facebook', 'Réseau social Facebook', 'https://www.facebook.com'),
('WhatsApp', 'Application de messagerie WhatsApp', 'https://www.whatsapp.com'),
('Twitter/X', 'Plateforme Twitter/X', 'https://www.x.com'),
('TikTok', 'Plateforme de vidéos TikTok', 'https://www.tiktok.com'),
('Instagram', 'Réseau social Instagram', 'https://www.instagram.com');

INSERT INTO categories_fausses_infos (nom_categorie, description)
VALUES
('Manipulation Politique', 'Informations manipulées à caractère politique'),
('Désinformation Sanitaire', 'Fausses informations liées à la santé'),
('Arnaque Numérique', 'Publications frauduleuses ou trompeuses'),
('Faux Médias', 'Images ou vidéos truquées'),
('Rumeurs Sociales', 'Propagation de rumeurs sur les réseaux sociaux');

CREATE VIEW vue_publications_analysees AS
SELECT
    p.id_publication,
    p.titre,
    p.contenu,
    r.nom_reseau,
    a.resultat,
    a.score_fiabilite,
    a.niveau_risque,
    a.date_analyse
FROM publications p
LEFT JOIN analyses a ON p.id_publication = a.id_publication
LEFT JOIN reseaux_sociaux r ON p.id_reseau = r.id_reseau;

CREATE INDEX idx_email_utilisateur
ON utilisateurs(email);

CREATE INDEX idx_publication_statut
ON publications(statut_analyse);

CREATE INDEX idx_resultat_analyse
ON analyses(resultat);
