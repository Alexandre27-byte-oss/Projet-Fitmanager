# FitManager 🏋️

Application web de gestion d'une salle de musculation, développée dans le cadre du BTS SIO option SLAM.

---

## 📋 Prérequis

| Composant  | Version minimale           |
| ---------- | -------------------------- |
| PHP        | 8.2+                       |
| MySQL      | 8.0+                       |
| Apache     | 2.4+ (mod_rewrite activé)  |
| Navigateur | Chrome/Firefox/Edge récent |

> Compatible avec XAMPP 8.2, WAMP 3.3 ou un serveur Linux Ubuntu 22.04.

---

## ⚡ Installation

### 1. Cloner / copier le projet

```bash
# Placer le dossier dans la racine du serveur web
cp -r fitmanager/ /var/www/html/
# ou sous XAMPP :
cp -r fitmanager/ C:/xampp/htdocs/
```

### 2. Configurer la base de données

```sql
-- Dans phpMyAdmin ou MySQL CLI :
CREATE DATABASE fitmanager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Importer le fichier SQL fourni :

```bash
mysql -u root -p fitmanager < database.sql
```

### 3. Configurer l'application

Éditer `Config/config.php` :

```php
define('DB_HOST', 'localhost');   // hôte MySQL
define('DB_NAME', 'fitmanager');  // nom de la base
define('DB_USER', 'root');        // utilisateur MySQL
define('DB_PASS', '');            // mot de passe MySQL

define('APP_DEBUG', true);        // false en production
define('APP_URL', 'http://localhost/fitmanager');
```

### 4. Vérifier la réécriture Apache

Le fichier `.htaccess` est inclus et redirige toutes les requêtes vers `public/index.php`.

Vérifier que `mod_rewrite` est activé :

```bash
# Linux :
sudo a2enmod rewrite && sudo systemctl restart apache2

# XAMPP : décommenter "LoadModule rewrite_module" dans httpd.conf
```

S'assurer que `AllowOverride All` est défini pour le répertoire du projet.

### 5. Créer le dossier d'uploads

```bash
mkdir -p public/img/uploads
chmod 775 public/img/uploads   # Linux uniquement
```

---

## 🔑 Comptes de test

| Rôle     | Email                         | Mot de passe |
| -------- | ----------------------------- | ------------ |
| Coach    | sophie.marchand@fitmanager.fr | secret       |
| Coach    | thomas.lefebvre@fitmanager.fr | secret       |
| Adhérent | lucas.dupont@email.fr         | secret       |
| Adhérent | emma.bernard@email.fr         | secret       |
| Adhérent | maxime.girard@email.fr        | secret       |

---

## 🗂 Structure du projet

```
fitmanager/
├── Config/
│   └── config.php          # Constantes de configuration
├── Core/
│   ├── Database.php        # Singleton PDO
│   ├── Session.php         # Gestion sessions + CSRF
│   └── Router.php          # Routeur front controller
├── Model/
│   ├── BaseModel.php       # Classe abstraite (pagination…)
│   ├── UserModel.php       # Authentification
│   ├── MemberModel.php     # CRUD adhérents
│   ├── SessionModel.php    # Séances d'entraînement
│   ├── NutritionModel.php  # Plans nutritionnels
│   └── PerformanceModel.php# Performances (workflow draft→validé)
├── Controller/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── MemberController.php
│   ├── WorkoutController.php
│   ├── NutritionController.php
│   └── PerformanceController.php
├── View/
│   ├── layout/             # header.php, footer.php
│   ├── auth/               # login.php
│   ├── coach/              # dashboard, members, workouts, nutrition
│   ├── member/             # dashboard, workouts, nutrition, performances
│   └── shared/             # error.php, pagination.php
├── public/
│   ├── index.php           # Point d'entrée unique
│   ├── css/app.css
│   ├── js/app.js
│   ├── js/charts.js        # Chart.js : weight, reps, feeling
│   └── img/uploads/        # Photos adhérents
├── logs/
│   └── app.log             # Logs d'erreurs
├── database.sql            # Script SQL + données de démonstration
├── .htaccess               # Réécriture Apache
└── README.md
```

---

## 🔀 Routing

Le routing est géré via paramètre GET dans `public/index.php` :

```
?page=<module>&action=<action>&id=<id>
```

| URL                           | Description                         |
| ----------------------------- | ----------------------------------- |
| `?page=dashboard`             | Tableau de bord (rôle auto-détecté) |
| `?page=members`               | Liste adhérents (coach)             |
| `?page=members&action=create` | Créer adhérent                      |
| `?page=workouts`              | Séances                             |
| `?page=performances`          | Performances                        |
| `?page=nutrition`             | Plans nutritionnels                 |
| `?page=logout`                | Déconnexion                         |

---

## 🛡 Sécurité

- **Sessions PHP** sécurisées : régénération d'ID à la connexion, durée limitée
- **Mots de passe** : hashés avec `password_hash()` (bcrypt coût 12)
- **Requêtes SQL** : toutes préparées via PDO (pas d'injection SQL possible)
- **Tokens CSRF** : vérification sur toutes les requêtes POST (`hash_equals`)
- **Contrôle d'accès** : chaque route vérifie le rôle avant exécution
- **Logs** : erreurs tracées dans `logs/app.log` (jamais affichées en production)

---

## 🔧 Dépendances externes (CDN)

Chargées depuis les CDN publics — aucune installation npm requise.

| Bibliothèque    | Version | Usage                  |
| --------------- | ------- | ---------------------- |
| Bootstrap       | 5.3     | UI responsive          |
| Bootstrap Icons | 1.11    | Icônes                 |
| Chart.js        | 4.x     | Graphiques progression |

---

## 📝 Licence

Projet réalisé à des fins pédagogiques dans le cadre du BTS SIO SLAM.
