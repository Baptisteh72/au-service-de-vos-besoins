# 🚜 Au Service de Vos Besoins — Site Vitrine & Espace d'Administration

🌐 **Site officiel en ligne :** [https://corentin-bazoge.fr](https://corentin-bazoge.fr)

Application web full-stack réalisée et déployée en production pour un client réel dans le cadre de la préparation au **Titre Professionnel Développeur Web et Web Mobile (DWWM — Niveau 5)**.

Ce projet présente les prestations de la **SARL Corentin Bazoge** (travaux agricoles, nettoyage haute pression de bâtiments agricoles et entretien d'espaces verts en Sarthe) et intègre un back-office sécurisé pour la gestion des demandes de devis avec journalisation d'audit NoSQL.

---

## 🚀 Déploiement & Infrastructure en Production
* **Nom de domaine & Sécurité :** Accessible sur [https://corentin-bazoge.fr](https://corentin-bazoge.fr) avec certificat SSL/TLS (HTTPS) automatique.
* **Application Web (Conteneur Docker) :** Hébergée sur [Render](https://render.com) avec déploiement continu (CI/CD) depuis GitHub.
* **Bases de données (MySQL 8.0 & MongoDB) :** Hébergées au sein de l'Union Européenne sur [Filess.io](https://filess.io).
* **Conformité légale :** Mentions légales conformes à la loi LCEN (SIRET, RCS, capital social) et gestion du consentement RGPD.

---

## 🛠️ Stack Technique
* **Front-End :** HTML5 sémantique, CSS3 (variables natives, approche Mobile-First avec point de rupture à `900px`), JavaScript natif (menu accessible ARIA, carrousel, loupe interactive, Lightbox et validation client + envoi asynchrone via l'API `fetch()`).
* **Back-End :** PHP 8.2 natif, PDO (requêtes préparées), PHPMailer (notifications e-mail via SMTP STARTTLS).
* **Bases de données :**
  * **MySQL 8.0 (InnoDB) :** Gestion des comptes administrateurs (`utilisateurs`) et des demandes de devis (`demandes_contact`) reliées par clé étrangère (`utilisateur_id`).
  * **MongoDB (NoSQL) :** Journalisation des événements de sécurité et d'administration (`logs_audit`).
* **DevOps & Outils :** Docker, Docker Compose, Composer, Git & GitHub.

---

## 🔒 Sécurité Applicative (Recommandations OWASP)
* **Protection contre les injections SQL :** Utilisation systématique de requêtes préparées PDO.
* **Protection contre les failles XSS :** Échappement des sorties HTML via `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
* **Protection contre les failles CSRF :** Génération et vérification en temps constant (`hash_equals`) d'un jeton de session sur les formulaires d'administration.
* **Gestion des sessions et mots de passe :** Hachage Bcrypt (`password_hash` / `password_verify`) et régénération de l'ID de session (`session_regenerate_id(true)`).
* **Isolation des secrets :** Fichier `connexion.php` exclu du dépôt Git (`.gitignore`), configuration par variables d'environnement (`getenv()`) en production et blocage des fichiers sensibles via `.htaccess`.

---

## 💻 Installation en local avec Docker

1. **Cloner le dépôt :**
   ```bash
   git clone https://github.com
   cd au-service-de-vos-besoins
   ```

2. **Configurer les variables locales :**
   ```bash
   cp connexion.example.php connexion.php
   ```
   *(Renseigner vos identifiants SMTP dans `connexion.php` si nécessaire).*

3. **Démarrer les conteneurs Docker et installer les dépendances :**
   ```bash
   docker compose up -d --build
   docker exec -it asvb_web composer install
   ```

4. **Accéder aux services locaux :**
   * **Site public :** `http://localhost:8080`
   * **Espace administration :** `http://localhost:8080/login.php`
   * **phpMyAdmin :** `http://localhost:8081`
   * **Mongo Express :** `http://localhost:8082`

---

## 📁 Structure du projet

```text
au-service-de-vos-besoins/
├── asset/
│   ├── css/
│   │   └── styles.css              # Feuille de style Mobile-First (rupture 900px)
│   └── js/
│       └── script.js               # Carrousel, menu ARIA, loupe/lightbox et API Fetch
├── docker/
│   └── init.sql                    # Script SQL d'initialisation (tables + clé étrangère)
├── img/                            # Ressources visuelles et photographies métiers
├── PHPMailer/                      # Bibliothèque d'envoi d'e-mails SMTP
├── vendor/                         # Dépendances Composer (mongodb/mongodb) [ignoré par Git]
├── .gitignore                      # Fichiers et dossiers exclus du versionnement
├── .htaccess                       # Règles Apache de protection des fichiers sensibles
├── admin.php                       # Tableau de bord Back-Office (CRUD + audit NoSQL)
├── composer.json                   # Déclaration des dépendances PHP
├── connexion.example.php           # Modèle de configuration (MySQL, MongoDB, SMTP)
├── connexion.php                   # Configuration active [ignoré par Git]
├── docker-compose.yml              # Orchestration des 5 services Docker
├── Dockerfile                      # Image personnalisée PHP 8.2 + Apache + ext-mongodb
├── index.php                       # Page d'accueil vitrine (Front-Office)
├── login.php                       # Authentification sécurisée administrateur
├── logout.php                      # Destruction propre de la session
├── mentions-legales.html           # Informations légales (LCEN) et politique RGPD
├── README.md                       # Documentation technique du projet
└── traitement_contact.php          # Endpoint JSON recevant les requêtes Fetch du formulaire
```

---

## 👤 Auteur
* **Baptiste Hucher** — Candidat Titre Professionnel Développeur Web et Web Mobile (Session 2027)