# TP-PROJET-DEVOPS — Task Manager PHP

> **TP DevOps · S8 SIIA** — Application de gestion de tâches développée en PHP avec MySQL.

## 📁 Structure du projet

```
TP-PROJET-DEVOPS/
├── app/
│   ├── index.php        # Page principale (liste des tâches)
│   ├── add_task.php     # Traitement ajout d'une tâche
│   ├── delete_task.php  # Traitement suppression d'une tâche
│   ├── db.php           # Connexion PDO à MySQL
│   └── style.css        # Design CSS moderne (dark theme)
├── docs/
│   └── setup.sql        # Script de création de la base de données
└── README.md
```

## ⚙️ Prérequis

- PHP >= 7.4 (avec extension PDO_MySQL)
- MySQL / MariaDB
- Git

## 🚀 Installation & Lancement

### 1. Créer la base de données

Dans phpMyAdmin ou le terminal MySQL :

```sql
SOURCE docs/setup.sql;
```

### 2. Configurer la connexion (si nécessaire)

Modifier `app/db.php` selon vos paramètres :

```php
$host   = 'localhost';
$dbname = 'tasks';
$user   = 'root';
$pass   = '';
```

### 3. Lancer le serveur PHP intégré

```bash
cd app
php -S localhost:8000
```

Accéder à l'application : **http://localhost:8000**

## 🔧 Commandes Git utilisées

```bash
# Initialisation
git init
git status

# Premier commit
git add .
git commit -m "Initial PHP task app"

# Gestion des branches
git checkout -b develop
git checkout -b feature/add-style
git add .
git commit -m "Add modern CSS design"
git checkout develop
git merge feature/add-style
```

## 🏗️ Cycle DevOps appliqué

| Étape     | Action réalisée                        |
|-----------|----------------------------------------|
| **Code**  | Écriture PHP/CSS de l'application      |
| **Build** | `php -S localhost:8000`                |
| **Test**  | Test manuel de l'interface             |
| **Scan**  | Validation HTML + sécurité (PDO)       |
| **Package** | Structure versionnable sur Git       |
| **Deploy**| Lancement serveur local / production   |
| **Monitor** | Vérification logs PHP                |

---
*Master SIIA · S8 · Module DevOps*
