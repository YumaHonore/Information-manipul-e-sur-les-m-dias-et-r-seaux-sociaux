# FakeChecker RDC 🇨🇩
## Plateforme de détection des fausses informations en République Démocratique du Congo

---

## 📌 Description
FakeChecker RDC est une plateforme web complète de vérification des faits et de lutte contre la désinformation en RDC. Elle permet aux citoyens de signaler des informations douteuses vues sur les réseaux sociaux (Facebook, WhatsApp, TikTok...) et à une équipe de vérificateurs de les analyser et publier un verdict documenté.

---

## 🚀 Technologies utilisées
- **Frontend**: HTML5, CSS3, JavaScript (ES6+), Bootstrap 5.3
- **Backend**: PHP 7.4+
- **Base de données**: MySQL 8.0+
- **Bibliothèques**: Chart.js, Font Awesome 6, Google Fonts (Poppins)

---

## 📁 Structure du projet
```
fakechecker-rdc/
├── index.php                  # Page d'accueil
├── database.sql               # Schéma complet MySQL + données initiales
├── README.md                  # Documentation
├── config/
│   └── database.php           # Configuration BDD + classe Database
├── includes/
│   ├── functions.php          # Fonctions utilitaires globales
│   ├── auth.php               # Classe d'authentification
│   ├── header.php             # En-tête HTML avec navigation
│   └── footer.php             # Pied de page
├── pages/
│   ├── informations.php       # Liste des fact-checks avec filtres
│   ├── detail.php             # Détail d'une vérification
│   ├── soumettre.php          # Formulaire de soumission
│   ├── recherche.php          # Recherche avancée
│   ├── statistiques.php       # Statistiques et graphiques
│   ├── sources.php            # Sources fiables
│   ├── categorie.php          # Informations par catégorie
│   ├── login.php              # Connexion
│   ├── register.php           # Inscription
│   ├── profil.php             # Profil utilisateur
│   ├── a-propos.php           # À propos
│   ├── contact.php            # Contact
│   ├── politique.php          # Politique de confidentialité
│   └── cgv.php                # Conditions d'utilisation
├── admin/
│   ├── index.php              # Tableau de bord admin
│   ├── informations.php       # Gestion des informations
│   ├── verifier.php           # Interface de vérification
│   ├── commentaires.php       # Modération commentaires
│   ├── utilisateurs.php       # Gestion utilisateurs
│   ├── parametres.php         # Paramètres du site
│   ├── includes/
│   │   ├── sidebar.php        # Barre latérale admin
│   │   └── topbar.php         # Barre supérieure admin
│   └── api/
│       ├── delete-info.php    # Suppression (AJAX)
│       └── toggle-featured.php # Mettre en avant (AJAX)
├── api/
│   ├── auth.php               # API authentification
│   ├── soumettre.php          # API soumission
│   ├── vote.php               # API vote communautaire
│   ├── commentaire.php        # API commentaires
│   ├── signaler.php           # API signalement
│   └── recherche.php          # API recherche live
└── public/
    ├── css/
    │   └── style.css          # CSS principal
    ├── js/
    │   └── main.js            # JavaScript principal
    ├── images/                # Images statiques
    └── uploads/               # Fichiers uploadés
```

---

## ⚙️ Installation

### Prérequis
- PHP 7.4+ avec extensions : PDO, PDO_MySQL, GD, fileinfo
- MySQL 8.0+
- Serveur web : Apache 2.4+ (avec mod_rewrite) ou Nginx
- XAMPP, WAMP, MAMP ou tout environnement similaire

### Étapes d'installation

**1. Copier les fichiers**
```bash
# Copier le dossier dans votre répertoire web
cp -r fakechecker-rdc/ /var/www/html/
# ou pour XAMPP :
cp -r fakechecker-rdc/ C:/xampp/htdocs/
```

**2. Créer la base de données**
```sql
# Via phpMyAdmin ou MySQL CLI :
mysql -u root -p < database.sql
# ou importer database.sql via phpMyAdmin
```

**3. Configurer la connexion**
Éditer `config/database.php` :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Votre utilisateur MySQL
define('DB_PASS', '');              // Votre mot de passe MySQL
define('DB_NAME', 'fakechecker_rdc');
define('SITE_URL', 'http://localhost/fakechecker-rdc'); // URL de votre site
```

**4. Créer le dossier uploads**
```bash
mkdir -p public/uploads/informations
mkdir -p public/uploads/avatars
chmod 755 public/uploads
```

**5. Accéder au site**
- Site public : `http://localhost/fakechecker-rdc`
- Administration : `http://localhost/fakechecker-rdc/admin`

---

## 🔑 Comptes par défaut

| Rôle         | Email                           | Mot de passe   |
|-------------|--------------------------------|----------------|
| Administrateur | admin@fakechecker-rdc.cd      | Admin@2024!    |
| Vérificateur  | verificateur@fakechecker-rdc.cd | Admin@2024!   |
| Utilisateur   | utilisateur@fakechecker-rdc.cd  | Admin@2024!   |

> ⚠️ **Important**: Changez ces mots de passe en production !

---

## 🎯 Fonctionnalités

### Public
- ✅ Consultation des fact-checks avec filtres avancés
- ✅ Recherche en temps réel
- ✅ Vote communautaire (Vrai/Faux/Pas sûr)
- ✅ Soumission d'informations à vérifier
- ✅ Signalement de contenu
- ✅ Commentaires avec modération
- ✅ Statistiques et graphiques interactifs
- ✅ Filtrage par province, catégorie, réseau social, gravité
- ✅ Partage sur réseaux sociaux

### Administration
- ✅ Tableau de bord avec statistiques temps réel
- ✅ Interface de vérification (attribution de verdict)
- ✅ Gestion des informations (CRUD)
- ✅ Modération des commentaires
- ✅ Gestion des utilisateurs et rôles
- ✅ Gestion des sources fiables
- ✅ Gestion des catégories
- ✅ Paramètres du site
- ✅ Signalements

### Verdicts disponibles
| Verdict | Description |
|---------|-------------|
| ✅ Vrai | Information vérifiée et confirmée |
| ❌ Faux | Information fausse et démentie |
| ⚠️ Trompeur | Partiellement exact mais présenté de façon trompeuse |
| 🔵 Partiellement vrai | Contient des éléments vrais et faux |
| ❓ Non vérifié | Vérification impossible faute de preuves |
| 🎭 Satire | Contenu humoristique/satirique |

---

## 🗄️ Base de données

### Tables principales
| Table | Description |
|-------|-------------|
| `utilisateurs` | Comptes utilisateurs |
| `informations` | Articles/informations à vérifier |
| `categories` | Catégories d'informations |
| `commentaires` | Commentaires des utilisateurs |
| `votes` | Votes communautaires |
| `signalements` | Signalements de contenu |
| `sources_fiables` | Sources médias fiables |
| `tags` | Tags et mots-clés |
| `information_tags` | Relation informations ↔ tags |
| `notifications` | Notifications utilisateurs |
| `parametres` | Paramètres du site |

---

## 🔒 Sécurité
- Mots de passe hashés avec BCrypt (coût 12)
- Protection CSRF sur tous les formulaires
- Préparation des requêtes SQL (PDO prepared statements)
- Validation et nettoyage de toutes les entrées utilisateur
- Contrôle d'accès basé sur les rôles (RBAC)
- Validation des types de fichiers uploadés

---

## 📱 Responsive Design
Le site est entièrement responsive et adapté aux :
- Ordinateurs (1200px+)
- Tablettes (768px - 1199px)
- Smartphones (< 768px)

---

## 🌍 Localisation
- **Langue principale**: Français
- **Provinces RDC**: 26 provinces incluses
- **Langues d'informations**: Français, Lingala, Swahili, Kikongo, Tshiluba
- **Réseaux sociaux**: Facebook, WhatsApp, Twitter, TikTok, YouTube, Instagram

---

## 📧 Contact
- **Email**: contact@fakechecker-rdc.cd
- **Site**: http://www.fakechecker-rdc.cd

---

## 📄 Licence
© 2024 FakeChecker RDC — Tous droits réservés
