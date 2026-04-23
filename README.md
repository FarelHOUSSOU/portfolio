# Portfolio — HOUSSOU Farel

Portfolio professionnel Full Stack Developer avec système de gestion de contacts en PHP/MySQL (architecture MVC).

---

## Fonctionnalités

### Site public
- Présentation des services, projets et compétences
- Formulaire de contact avec validation côté client et serveur
- Insertion en base de données à chaque soumission
- Notification email automatique à l'administrateur

### Espace admin (`/admin`)
- Authentification sécurisée (bcrypt, session, CSRF, anti brute-force)
- Dashboard avec statistiques en temps réel (total, nouveaux, lus, répondus, archivés)
- Liste des messages avec filtrage par statut et recherche
- Vue détail avec historique des réponses
- Réponse par email directement depuis l'interface (PHPMailer + SMTP)
- Archivage et suppression des messages

---

## Stack technique

| Couche | Technologies |
|---|---|
| Frontend public | HTML5, CSS3, JavaScript (Vanilla), Bootstrap 5, AOS |
| Backend | PHP 8.1+ (architecture MVC maison) |
| Base de données | MySQL 8 / MariaDB |
| Email | PHPMailer 6 (SMTP Gmail) |
| Gestion dépendances | Composer |

---

## Structure du projet

```
Portfolio/
├── index.html                  # Page d'accueil
├── contact.html                # Formulaire de contact
├── projets.html                # Page projets
├── contact-handler.php         # Endpoint API formulaire de contact
├── schema.sql                  # Schéma de la base de données
│
├── config/
│   ├── config.example.php      # Modèle de configuration (à copier)
│   └── config.php              # Configuration réelle (ignorée par git)
│
├── admin/                      # Application MVC admin
│   ├── index.php               # Front controller
│   └── app/
│       ├── core/               # Router, Controller, Model, Database
│       ├── controllers/        # Auth, Dashboard, Message, Reply
│       ├── models/             # Contact, ReponseContact, Admin
│       ├── services/           # MailService (PHPMailer)
│       └── views/              # Vues PHP + layouts
│
├── assets/                     # CSS et JS du site public
├── vendor/                     # Dépendances Composer (ignoré par git)
└── composer.json
```

---

## Installation locale

### Prérequis
- WAMP / XAMPP / Laragon (PHP 8.1+, MySQL, Apache)
- Composer

### Étapes

**1. Cloner le dépôt**
```bash
git clone https://github.com/votre-username/Portfolio.git
cd Portfolio
```

**2. Installer les dépendances**
```bash
composer install
```

**3. Configurer l'application**
```bash
cp config/config.example.php config/config.php
```
Puis éditer `config/config.php` avec vos valeurs (voir section ci-dessous).

**4. Créer la base de données**
```bash
# Dans phpMyAdmin ou MySQL console :
mysql -u root -p < schema.sql
```

**5. Créer le compte administrateur**
```bash
# Éditer setup_admin.php avec vos identifiants, puis :
php setup_admin.php

# Supprimer le fichier après usage :
rm setup_admin.php
```

**6. Accéder au projet**

| URL | Description |
|---|---|
| `http://localhost/Portfolio` | Site public |
| `http://localhost/Portfolio/admin` | Espace admin |

---

## Configuration — config.php

| Constante | Description | Exemple |
|---|---|---|
| `DB_NAME` | Nom de la base MySQL | `portfolio` |
| `DB_USER` | Utilisateur MySQL | `root` |
| `DB_PASS` | Mot de passe MySQL | _(vide sur WAMP)_ |
| `APP_URL` | URL de base du projet | `http://localhost/Portfolio` |
| `ADMIN_NAME` | Votre nom (affiché dans l'admin) | `John Doe` |
| `SMTP_USER` | Email Gmail d'envoi | `you@gmail.com` |
| `SMTP_PASS` | App Password Gmail 16 caractères | `xxxx xxxx xxxx xxxx` |

### Obtenir un App Password Gmail
1. Activer la validation en 2 étapes sur votre compte Google
2. Aller sur [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords)
3. Créer un mot de passe pour **Mail**
4. Copier les 16 caractères dans `SMTP_PASS`

---

## Sécurité

- Mots de passe hashés avec `bcrypt` (cost 12)
- Protection CSRF sur tous les formulaires POST
- Requêtes PDO préparées (anti SQL injection)
- Session avec expiration par inactivité (1h)
- `session_regenerate_id()` après login
- Honeypot anti-spam sur le formulaire public
- Accès direct aux fichiers MVC bloqué via `.htaccess`

---

## Auteur

**HOUSSOU Farel** — Full Stack Developer  
[houssoufarel@gmail.com](mailto:houssoufarel@gmail.com) · [GitHub](https://github.com/FarelHOUSSOU)
