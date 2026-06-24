# RH Manager

RH Manager est une application simple de gestion des ressources humaines
réalisée avec Laravel, Blade, CSS et MySQL.

L'application permet à un administrateur de gérer les départements et les
employés de l'entreprise.

## Fonctionnalités

- connexion et déconnexion de l'administrateur ;
- protection des pages avec le middleware `auth` ;
- ajout, affichage, modification et suppression des départements ;
- ajout, affichage, modification et suppression des employés ;
- association d'un employé à un département avec Eloquent ;
- upload et affichage de la photo d'un employé ;
- validation des formulaires avec des messages en français ;
- tableau de bord avec quelques statistiques.

## Technologies

- PHP 8.3 ou une version supérieure ;
- Laravel 13 ;
- MySQL ;
- Blade ;
- CSS classique.

Le projet n'utilise pas npm pour son interface. Le CSS se trouve directement
dans `public/css/style.css`.

## Prérequis

Avant de commencer, vérifier que les outils suivants sont installés :

```bash
php -v
composer --version
mysql --version
```

Les extensions PHP `pdo_mysql` et `fileinfo` doivent aussi être activées.

## Installation

### 1. Ouvrir le dossier du projet

```bash
cd /chemin/vers/exam
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Créer le fichier d'environnement

Sous Linux ou macOS :

```bash
cp .env.example .env
```

Sous Windows :

```powershell
copy .env.example .env
```

### 4. Générer la clé Laravel

```bash
php artisan key:generate
```

### 5. Configurer MySQL

Créer une base de données appelée `rh_manager` :

```sql
CREATE DATABASE rh_manager
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Vérifier ensuite la configuration dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=rh_manager
DB_USERNAME=root
DB_PASSWORD=root123
```

Dans cet environnement, le conteneur MySQL utilise le port `3307`. Si MySQL
est installé directement sur la machine, le port est généralement `3306`.

### 6. Créer les tables et le compte administrateur

```bash
php artisan migrate --seed
```

Pour supprimer les anciennes tables et recommencer depuis zéro :

```bash
php artisan migrate:fresh --seed
```

Attention : `migrate:fresh` supprime toutes les données de la base.

### 7. Créer le lien pour les photos

```bash
php artisan storage:link
```

### 8. Démarrer l'application

```bash
php artisan serve
```

Ouvrir ensuite :

```text
http://127.0.0.1:8000
```

Pour utiliser le port 8001 :

```bash
php artisan serve --port=8001
```

## Compte administrateur

Le seeder crée automatiquement ce compte :

```text
E-mail       : admin@rh-manager.ma
Mot de passe : password
```

## Commandes utiles

Afficher les routes :

```bash
php artisan route:list
```

Supprimer les caches Laravel :

```bash
php artisan optimize:clear
```

Relancer uniquement le seeder :

```bash
php artisan db:seed
```

## Problèmes fréquents

### Erreur `Connection refused`

Vérifier que MySQL est démarré et que le port du fichier `.env` est correct.

Pour ce projet :

```env
DB_PORT=3307
```

Après une modification du fichier `.env`, supprimer le cache :

```bash
php artisan config:clear
```

### Les photos ne s'affichent pas

Exécuter :

```bash
php artisan storage:link
```

Vérifier également que le dossier `storage` peut être écrit par PHP.

### La table `users` n'existe pas

Exécuter les migrations et le seeder :

```bash
php artisan migrate --seed
```

## Structure principale

```text
app/Http/Controllers/    Contrôleurs
app/Http/Requests/       Validation des formulaires
app/Models/              Modèles Eloquent
database/migrations/     Création des tables
database/seeders/        Création du compte administrateur
resources/views/         Pages Blade
public/css/style.css     Style de l'application
routes/web.php           Routes web
```
