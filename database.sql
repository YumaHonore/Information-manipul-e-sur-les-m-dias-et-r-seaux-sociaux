-- =====================================================
-- FAKECHECKER RDC - Base de données MySQL
-- Plateforme de détection des fausses informations
-- =====================================================

CREATE DATABASE IF NOT EXISTS fakechecker_rdc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fakechecker_rdc;

-- =====================================================
-- TABLE: utilisateurs
-- =====================================================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'verificateur', 'admin') DEFAULT 'utilisateur',
    avatar VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    telephone VARCHAR(20) DEFAULT NULL,
    ville VARCHAR(100) DEFAULT NULL,
    province VARCHAR(100) DEFAULT NULL,
    statut ENUM('actif', 'suspendu', 'banni') DEFAULT 'actif',
    email_verifie TINYINT(1) DEFAULT 0,
    token_verification VARCHAR(255) DEFAULT NULL,
    token_reset_password VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME DEFAULT NULL,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_statut (statut)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: categories
-- =====================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT DEFAULT NULL,
    icone VARCHAR(50) DEFAULT 'fas fa-tag',
    couleur VARCHAR(20) DEFAULT '#007bff',
    actif TINYINT(1) DEFAULT 1,
    ordre INT DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: informations (articles soumis)
-- =====================================================
CREATE TABLE IF NOT EXISTS informations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(500) NOT NULL,
    contenu TEXT NOT NULL,
    url_source VARCHAR(1000) DEFAULT NULL,
    image_url VARCHAR(500) DEFAULT NULL,
    image_locale VARCHAR(255) DEFAULT NULL,
    auteur_soumission INT DEFAULT NULL,
    categorie_id INT DEFAULT NULL,
    statut_verification ENUM('en_attente', 'vrai', 'faux', 'trompeur', 'partiellement_vrai', 'non_verifie', 'satire') DEFAULT 'en_attente',
    niveau_gravite ENUM('faible', 'moyen', 'eleve', 'critique') DEFAULT 'moyen',
    verificateur_id INT DEFAULT NULL,
    date_verification DATETIME DEFAULT NULL,
    explication_verification TEXT DEFAULT NULL,
    sources_verification TEXT DEFAULT NULL,
    vues INT DEFAULT 0,
    signalements INT DEFAULT 0,
    slug VARCHAR(600) UNIQUE NOT NULL,
    reseau_social ENUM('Facebook', 'Twitter', 'WhatsApp', 'TikTok', 'YouTube', 'Instagram', 'Autre') DEFAULT 'Autre',
    province_rdc VARCHAR(100) DEFAULT NULL,
    langue ENUM('fr', 'lingala', 'swahili', 'kikongo', 'tshiluba') DEFAULT 'fr',
    date_publication_originale DATE DEFAULT NULL,
    date_soumission DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    featured TINYINT(1) DEFAULT 0,
    FOREIGN KEY (auteur_soumission) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (verificateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_statut (statut_verification),
    INDEX idx_categorie (categorie_id),
    INDEX idx_date (date_soumission),
    INDEX idx_slug (slug),
    FULLTEXT idx_fulltext (titre, contenu)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: commentaires
-- =====================================================
CREATE TABLE IF NOT EXISTS commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    information_id INT NOT NULL,
    utilisateur_id INT DEFAULT NULL,
    nom_invite VARCHAR(100) DEFAULT NULL,
    email_invite VARCHAR(150) DEFAULT NULL,
    contenu TEXT NOT NULL,
    statut ENUM('en_attente', 'approuve', 'rejete') DEFAULT 'en_attente',
    parent_id INT DEFAULT NULL,
    likes INT DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (information_id) REFERENCES informations(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_id) REFERENCES commentaires(id) ON DELETE SET NULL,
    INDEX idx_info (information_id),
    INDEX idx_statut (statut)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: votes
-- =====================================================
CREATE TABLE IF NOT EXISTS votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    information_id INT NOT NULL,
    utilisateur_id INT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    vote ENUM('vrai', 'faux', 'pas_sur') NOT NULL,
    date_vote DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (information_id) REFERENCES informations(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    UNIQUE KEY unique_vote (information_id, utilisateur_id),
    INDEX idx_information (information_id)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: signalements
-- =====================================================
CREATE TABLE IF NOT EXISTS signalements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    information_id INT NOT NULL,
    utilisateur_id INT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    raison ENUM('desinformation', 'discours_haineux', 'violence', 'spam', 'pornographie', 'autre') NOT NULL,
    description TEXT DEFAULT NULL,
    statut ENUM('nouveau', 'traite', 'rejete') DEFAULT 'nouveau',
    date_signalement DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (information_id) REFERENCES informations(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_information (information_id),
    INDEX idx_statut (statut)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: sources_fiables
-- =====================================================
CREATE TABLE IF NOT EXISTS sources_fiables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    url VARCHAR(500) NOT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    type ENUM('media', 'gouvernement', 'ong', 'institution', 'autre') DEFAULT 'media',
    pays VARCHAR(100) DEFAULT 'RDC',
    fiabilite TINYINT(1) DEFAULT 1,
    actif TINYINT(1) DEFAULT 1,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: tags
-- =====================================================
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: information_tags (relation many-to-many)
-- =====================================================
CREATE TABLE IF NOT EXISTS information_tags (
    information_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (information_id, tag_id),
    FOREIGN KEY (information_id) REFERENCES informations(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: notifications
-- =====================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    lien VARCHAR(500) DEFAULT NULL,
    lu TINYINT(1) DEFAULT 0,
    type ENUM('info', 'succes', 'avertissement', 'erreur') DEFAULT 'info',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_lu (lu)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: statistiques_journalieres
-- =====================================================
CREATE TABLE IF NOT EXISTS statistiques_journalieres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_stat DATE NOT NULL UNIQUE,
    total_soumissions INT DEFAULT 0,
    total_verifiees INT DEFAULT 0,
    total_vraies INT DEFAULT 0,
    total_fausses INT DEFAULT 0,
    total_trompeuses INT DEFAULT 0,
    total_utilisateurs_nouveaux INT DEFAULT 0,
    total_vues INT DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: parametres
-- =====================================================
CREATE TABLE IF NOT EXISTS parametres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cle VARCHAR(100) UNIQUE NOT NULL,
    valeur TEXT NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- DONNÉES INITIALES
-- =====================================================

-- Catégories
INSERT INTO categories (nom, slug, description, icone, couleur, ordre) VALUES
('Politique', 'politique', 'Informations liées à la politique congolaise', 'fas fa-landmark', '#dc3545', 1),
('Santé', 'sante', 'Informations sur la santé publique et médicale', 'fas fa-heartbeat', '#28a745', 2),
('Économie', 'economie', 'Informations économiques et financières', 'fas fa-chart-line', '#fd7e14', 3),
('Sécurité', 'securite', 'Informations sur la sécurité et conflits', 'fas fa-shield-alt', '#6f42c1', 4),
('Société', 'societe', 'Informations sociales et culturelles', 'fas fa-users', '#17a2b8', 5),
('Technologie', 'technologie', 'Informations sur la technologie et internet', 'fas fa-laptop-code', '#20c997', 6),
('Religion', 'religion', 'Informations religieuses et spirituelles', 'fas fa-pray', '#e83e8c', 7),
('Sport', 'sport', 'Informations sportives', 'fas fa-futbol', '#ffc107', 8),
('Environnement', 'environnement', 'Informations environnementales et climatiques', 'fas fa-leaf', '#28a745', 9),
('Education', 'education', 'Informations sur l\'éducation', 'fas fa-graduation-cap', '#6c757d', 10);

-- Sources fiables
INSERT INTO sources_fiables (nom, url, description, type, pays) VALUES
('Radio Okapi', 'https://www.radiookapi.net', 'Radio des Nations Unies en RDC', 'media', 'RDC'),
('RFI Afrique', 'https://www.rfi.fr/fr/afrique', 'Radio France Internationale - Afrique', 'media', 'France'),
('Actualité.cd', 'https://actualite.cd', 'Portail d\'information congolais', 'media', 'RDC'),
('7sur7.cd', 'https://7sur7.cd', 'Journal en ligne congolais', 'media', 'RDC'),
('Congo Indépendant', 'https://www.congoindependant.com', 'Site d\'information indépendant', 'media', 'RDC'),
('Gouvernement RDC', 'https://www.gouv.cd', 'Site officiel du Gouvernement de la RDC', 'gouvernement', 'RDC'),
('OMS Congo', 'https://www.afro.who.int/countries/democratic-republic-of-congo', 'Organisation Mondiale de la Santé - RDC', 'institution', 'RDC'),
('UNICEF RDC', 'https://www.unicef.org/drcongo/', 'UNICEF en République Démocratique du Congo', 'ong', 'RDC'),
('Human Rights Watch', 'https://www.hrw.org/fr/africa/democratic-republic-congo', 'Organisation de défense des droits de l\'homme', 'ong', 'International'),
('AFP Fact Check', 'https://factcheck.afp.com', 'Service de vérification des faits de l\'AFP', 'media', 'International');

-- Paramètres du site
INSERT INTO parametres (cle, valeur, description) VALUES
('site_nom', 'FakeChecker RDC', 'Nom du site'),
('site_slogan', 'La vérité contre les mensonges en RDC', 'Slogan du site'),
('site_email', 'contact@fakechecker-rdc.cd', 'Email de contact'),
('site_telephone', '+243 XXX XXX XXX', 'Téléphone de contact'),
('site_adresse', 'Kinshasa, République Démocratique du Congo', 'Adresse du site'),
('articles_par_page', '12', 'Nombre d\'articles par page'),
('moderation_commentaires', '1', 'Modération des commentaires (1=activé)'),
('inscription_ouverte', '1', 'Inscriptions ouvertes (1=activé)'),
('maintenance', '0', 'Mode maintenance (1=activé)'),
('facebook_url', 'https://facebook.com/fakecheckerrdc', 'URL Facebook'),
('twitter_url', 'https://twitter.com/fakecheckerrdc', 'URL Twitter'),
('meta_description', 'Plateforme de vérification des faits et de lutte contre la désinformation en République Démocratique du Congo', 'Meta description');

-- Utilisateur admin par défaut (mot de passe: Admin@2024!)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut, email_verifie, ville, province) VALUES
('Admin', 'FakeChecker', 'admin@fakechecker-rdc.cd', '$2y$12$LKVxcGQMfTjZ1RfP2sJkXe8.RblJ3VlFNhbFJiX6MSTuCmkNzJWPu', 'admin', 'actif', 1, 'Kinshasa', 'Kinshasa'),
('Mukendi', 'Jean-Pierre', 'verificateur@fakechecker-rdc.cd', '$2y$12$LKVxcGQMfTjZ1RfP2sJkXe8.RblJ3VlFNhbFJiX6MSTuCmkNzJWPu', 'verificateur', 'actif', 1, 'Lubumbashi', 'Haut-Katanga'),
('Kabila', 'Marie', 'utilisateur@fakechecker-rdc.cd', '$2y$12$LKVxcGQMfTjZ1RfP2sJkXe8.RblJ3VlFNhbFJiX6MSTuCmkNzJWPu', 'utilisateur', 'actif', 1, 'Goma', 'Nord-Kivu');

-- Tags populaires
INSERT INTO tags (nom, slug) VALUES
('Élections', 'elections'),
('COVID-19', 'covid-19'),
('Corruption', 'corruption'),
('Sécurité', 'securite'),
('FARDC', 'fardc'),
('M23', 'm23'),
('Kinshasa', 'kinshasa'),
('Économie', 'economie'),
('Santé publique', 'sante-publique'),
('Réseaux sociaux', 'reseaux-sociaux'),
('WhatsApp', 'whatsapp'),
('Facebook', 'facebook'),
('Désinformation', 'desinformation'),
('Fact-check', 'fact-check'),
('RDC', 'rdc');

-- Exemples d'informations vérifiées
INSERT INTO informations (titre, contenu, url_source, auteur_soumission, categorie_id, statut_verification, niveau_gravite, verificateur_id, date_verification, explication_verification, sources_verification, slug, reseau_social, province_rdc, featured) VALUES
('Le gouvernement a annoncé la gratuité de l\'enseignement dans toutes les provinces', 
'Une information circule sur WhatsApp affirmant que le Président a signé un décret rendant l\'enseignement entièrement gratuit dans toutes les écoles publiques et privées de la RDC à partir du 1er janvier 2024, y compris les frais de scolarité dans les universités.',
'https://www.facebook.com/exemple/post/123',
3, 1, 'partiellement_vrai', 'moyen', 2, NOW(),
'L\'enseignement primaire public est effectivement gratuit depuis 2019 selon la politique nationale. Cependant, la gratuité ne s\'étend pas aux écoles privées ni aux universités. Des frais annexes restent souvent réclamés malgré la politique officielle.',
'Radio Okapi: https://www.radiookapi.net/education - Décret présidentiel n°2019-xxx',
'gratuité-enseignement-rdc-toutes-provinces', 'WhatsApp', 'Kinshasa', 1),

('Des médecins étrangers arrivent massivement en RDC pour remplacer les docteurs congolais',
'Sur Facebook, une vidéo prétend montrer des convois de médecins chinois et cubains arrivant à l\'aéroport de Ndjili pour « remplacer » les médecins congolais dans les hôpitaux publics.',
'https://www.facebook.com/exemple/post/456',
3, 2, 'faux', 'eleve', 2, NOW(),
'Cette information est totalement fausse. La vidéo montre en réalité une mission humanitaire arrivée en 2021. Il n\'existe aucun programme gouvernemental visant à remplacer les médecins congolais. Il s\'agit d\'une manipulation visant à créer des tensions.',
'Ministère de la Santé: https://www.sante.gouv.cd - AFP Fact Check',
'médecins-étrangers-remplacent-docteurs-congolais', 'Facebook', 'Kinshasa', 1),

('L\'OMS confirme un nouveau virus mortel plus dangereux que Ebola en RDC',
'Un message viral sur WhatsApp et TikTok annonce qu\'un nouveau virus inconnu plus mortel qu\'Ebola a été découvert dans la province du Maniema et que l\'OMS a placé la RDC en état d\'alerte maximale.',
'https://wa.me/exemple',
3, 2, 'faux', 'critique', 2, NOW(),
'L\'OMS n\'a émis aucune alerte de ce type. Il n\'existe aucun rapport officiel confirmant la découverte d\'un nouveau virus dans la province du Maniema. Cette rumeur est typique des paniques sanitaires propagées sur les réseaux sociaux.',
'OMS Congo: https://www.afro.who.int - Ministère de la Santé RDC',
'oms-nouveau-virus-mortel-plus-ebola-rdc', 'WhatsApp', 'Maniema', 1);
