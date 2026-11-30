# 🚜 Au Service de Vos Besoins — Site Vitrine & Espace d'Administration

Application web full-stack réalisée dans le cadre de la préparation au **Titre Professionnel Développeur Web et Web Mobile (DWWM)**. 

Ce projet présente les prestations de la **SARL Corentin Bazoge** (travaux agricoles, nettoyage haute pression de bâtiments agricoles et entretien d'espaces verts en Sarthe) et intègre un back-office sécurisé pour la gestion des demandes de contact avec journalisation d'audit NoSQL.

---

## 🛠️ Stack Technique

* **Front-end :** HTML5, CSS3 (Responsive Design, modale Lightbox, effet loupe), JavaScript Vanilla
* **Back-end :** PHP 8.2 (architecture procédurale structurée, gestion des sessions)
* **Bases de données :**
  * **Relationnelle (SQL) :** MySQL 8.0 via PDO (stockage des demandes de contact et comptes administrateurs)
  * **Orientée Documents (NoSQL) :** MongoDB 7.0 via `mongodb/mongodb` (journalisation des événements de sécurité et d'audit)
* **Services tiers :** PHPMailer (notifications SMTP lors d'une demande de devis)
* **Environnement & Déploiement :** Docker & Docker Compose (Apache/PHP, MySQL, phpMyAdmin, MongoDB, Mongo Express)

---

## 🔒 Fonctionnalités & Sécurité Implémentées

### Espace Public
* Présentation des prestations et galerie interactive.
* Formulaire de contact avec validation côté serveur (`filter_var`), consentement RGPD obligatoire et notification automatique par e-mail via PHPMailer.

### Back-Office Administrateur (`/login.php` & `/admin.php`)
* **Authentification sécurisée :** Hachage des mots de passe (`password_verify`) et régénération d'ID de session (`session_regenerate_id`) à la connexion.
* **Protection contre les failles web :**
  * **Injections SQL :** Utilisation systématique de requêtes préparées PDO.
  * **Failles XSS :** Échappement systématique des sorties HTML via `htmlspecialchars()`.
  * **Failles CSRF :** Génération et vérification (`hash_equals`) d'un jeton unique par session sur toutes les actions sensibles (modification de statut, suppression).
* **Audit & Traçabilité (NoSQL) :** Enregistrement en temps réel dans MongoDB des connexions réussies, des tentatives échouées et des actions CRUD effectuées par les administrateurs (utilisateur, action, détails JSON, adresse IP, horodatage).

---

## 🚀 Installation et Lancement (avec Docker)

### 1. Cloner le dépôt
```bash
git clone https://github.com
cd nom-du-depot
```

### 2. Configurer la connexion aux bases de données
Copiez le fichier modèle de configuration et renseignez vos identifiants locaux :
```bash
cp connexion.example.php connexion.php
```
*(Assurez-vous que les paramètres correspondent à ceux définis dans le fichier `docker-compose.yml`).*

### 3. Démarrer les conteneurs Docker
```bash
docker-compose up -d --build
```

### 4. Installer les dépendances PHP (Driver MongoDB)
```bash
docker exec -it asvb_web composer install
```

---

## 🌐 Accès aux Services Locaux

Une fois les conteneurs démarrés, les différentes interfaces sont accessibles aux adresses suivantes :

| Service | URL locale | Description |
| :--- | :--- | :--- |
| **Site Web** | `http://localhost:8080` | Interface publique et formulaire de contact |
| **Back-office** | `http://localhost:8080/login.php` | Connexion à l'espace administrateur |
| **phpMyAdmin** | `http://localhost:8081` | Gestion de la base relationnelle MySQL |
| **Mongo Express** | `http://localhost:8082` | Visualisation des logs d'audit MongoDB |

---

## 📁 Structure du Projet

```text
├── asset/                  # Feuilles de style CSS et scripts JavaScript
├── docker/                 # Script d'initialisation SQL (init.sql)
├── img/                    # Ressources graphiques et photos
├── PHPMailer/              # Bibliothèque d'envoi d'e-mails SMTP
├── admin.php               # Tableau de bord administrateur (CRUD + lecture logs)
├── composer.json           # Dépendances PHP (mongodb/mongodb)
├── connexion.example.php   # Modèle de configuration BDD versionné
├── docker-compose.yml      # Orchestration des conteneurs (PHP, MySQL, Mongo)
├── Dockerfile              # Configuration de l'image PHP 8.2 + extensions
├── index.php               # Page d'accueil et traitement du formulaire
├── login.php               # Authentification administrateur
└── logout.php              # Déconnexion et destruction de session
```