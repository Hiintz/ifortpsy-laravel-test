# 🎓 Application de Gestion d'Inscriptions à une Formation

Une application web développée avec **Laravel 11** pour gérer les inscriptions à une formation. Ce projet permet de créer, visualiser, modifier et gérer les inscriptions avec un système de priorité et de filtrage avancé.

## 🚀 Fonctionnalités

### ✨ Gestion des Inscriptions
- **Formulaire d'inscription** avec validation complète
- **Listing dynamique** avec pagination (10 résultats par page)
- **Modification et suppression** des inscriptions

### 🔍 Recherche et Filtrage
- **Recherche en temps réel** par nom ou email
- **Filtrage par statut** : Validée, En attente, Dossier incomplet, Annulée
- **Bouton de réinitialisation** des filtres
- **Conservation des filtres** lors de la navigation

### ⭐ Système de Priorité
- **Marquage prioritaire** via clic sur l'étoile (☆/★)
- **Tri automatique** : inscriptions prioritaires en premier
- **Indicateur visuel** avec style spécifique

## 🛠️ Technologies Utilisées

- **Backend** : Laravel 11, PHP 8.3
- **Base de données** : SQLite
- **Frontend** : Blade Templates, Vanilla JavaScript
- **Styling** : CSS3
- **Build** : Vite
- **Police** : Google Fonts (Poppins)

## 📋 Prérequis

- **PHP 8.3** ou supérieur avec extensions :
  - `pdo_sqlite`
  - `sqlite3`
- **Composer** (gestionnaire de dépendances PHP)
- **Node.js** et **npm** (pour la compilation des assets)
- **Git** (pour cloner le projet)

### Configuration PHP sous Windows
Assurez-vous que les extensions SQLite sont activées dans votre `php.ini` :
```ini
extension=pdo_sqlite
extension=sqlite3
```

## 🚀 Installation

### 1. Cloner le projet
```cmd
git clone https://github.com/Hiintz/ifortpsy-laravel-test.git
cd ifortpsy-laravel-test
```

### 2. Installer les dépendances
```cmd
# Dépendances PHP
composer install

# Dépendances Node.js
npm install
```

### 3. Configuration
```cmd
# Copier le fichier d'environnement
copy .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 4. Base de données
```cmd
# Créer la base de données SQLite
# CMD :
copy NUL database\database.sqlite
# PowerShell :
New-Item -Path database\database.sqlite -ItemType File

# Exécuter les migrations
php artisan migrate

# [Optionnel] Peupler avec des données de test
php artisan db:seed --class=InscriptionSeeder
```

### 5. Compilation des assets
```cmd
# Développement
npm run dev

# Production
npm run build
```

### 6. Lancer l'application
```cmd
php artisan serve
```

L'application sera accessible à l'adresse : `http://127.0.0.1:8000`

## 📊 Structure de la Base de Données

### Table `inscriptions`
| Champ | Type | Description |
|-------|------|-------------|
| `id` | INTEGER | Clé primaire auto-incrémentée |
| `nom` | VARCHAR(255) | Nom du participant |
| `prenom` | VARCHAR(255) | Prénom du participant |
| `email` | VARCHAR(255) | Email unique |
| `telephone` | VARCHAR(20) | Numéro de téléphone |
| `date_naissance` | DATE | Date de naissance |
| `statut` | ENUM | Statut de l'inscription |
| `est_prioritaire` | BOOLEAN | Marquage prioritaire |
| `created_at` | TIMESTAMP | Date de création |
| `updated_at` | TIMESTAMP | Date de modification |

### Statuts disponibles
- `validee` - Inscription validée 
- `en-attente` - En attente de traitement 
- `dossier-incomplet` - Dossier à compléter 
- `annulee` - Inscription annulée 

## 💻 Utilisation

### Navigation principale
- **Page d'accueil** : `/` → Formulaire d'inscription
- **Liste des inscriptions** : `/listing` → Gestion complète

### Fonctionnalités détaillées

#### 📝 Création d'inscription
1. Accéder au formulaire principal
2. Remplir les champs obligatoires (nom, prénom, email)
3. Validation automatique de l'email
4. Soumission et redirection vers le listing

#### 🔍 Recherche et filtrage
1. Utiliser la barre de recherche pour nom/email
2. Sélectionner un statut dans le menu déroulant
3. Cliquer sur 🔄 pour réinitialiser

#### ⭐ Gestion des priorités
1. Cliquer sur l'étoile vide ☆ pour marquer comme prioritaire
2. L'étoile devient pleine ★ et la ligne change de style
3. Les inscriptions prioritaires remontent automatiquement

#### ✏️ Modification
1. Cliquer sur "Modifier" dans le listing
2. Éditer les informations
3. Cocher/décocher la priorité si nécessaire

## 🧪 Données de Test

Le projet inclut un seeder avec 27 inscriptions.

Exécuter : `php artisan db:seed --class=InscriptionSeeder`

## 📁 Structure du Projet

### Structure du projet
```
app\
├── Http\Controllers\
│   └── InscriptionController.php
├── Models\
│   └── Inscription.php
database\
├── migrations\
│   └── create_inscriptions_table.php
├── seeders\
│   └── InscriptionSeeder.php
└── database.sqlite
resources\
├── css\
│   └── style.css
└── views\
    ├── formulaire.blade.php
    ├── listing.blade.php
    └── inscription\
        ├── edit.blade.php
        └── show.blade.php
routes\
└── web.php
```



Ce projet a été développé dans le cadre d'un test technique. Les fonctionnalités principales sont complètes et fonctionnelles.