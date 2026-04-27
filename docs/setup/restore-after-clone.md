# Restaurer le projet après un git clone

Ce document explique comment reprendre LA VIGNE sur une autre machine.

## 1. Cloner et installer

```powershell
git clone URL_DU_DEPOT lavigne
cd lavigne
composer install
```

## 2. Recréer le fichier `.env`

Le fichier `.env` n'est pas versionné, c'est normal.

```powershell
.\scripts\restore-env.ps1
php artisan key:generate
```

Ensuite, vérifier dans `.env` :

```env
APP_NAME="LA VIGNE"
APP_URL=http://localhost:8000
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lavigne
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=fr
```

## 3. Restaurer la base de données

### Option A : reconstruire la structure avec Laravel

À utiliser si tu veux seulement retrouver la structure actuelle du projet.

```powershell
php artisan migrate
```

### Option B : restaurer le dernier état réel de la base

Sur la machine source, créer un dump :

```powershell
.\scripts\backup-database.ps1
```

Si PowerShell bloque l'exécution des scripts :

```powershell
powershell -ExecutionPolicy Bypass -File scripts\backup-database.ps1
```

Si `mysqldump` est introuvable, ajouter le dossier `bin` de MariaDB/MySQL au PATH Windows, puis relancer la commande.

Cela crée :

```text
database/backups/latest.sql
```

Ce fichier est ignoré par Git. Copie-le sur l'autre machine par un moyen privé, puis restaure :

```powershell
.\scripts\restore-database.ps1
php artisan optimize:clear
```

Si PowerShell bloque l'exécution :

```powershell
powershell -ExecutionPolicy Bypass -File scripts\restore-database.ps1
```

## 4. Lancer le projet

```powershell
php artisan serve
```

Puis ouvrir :

```text
http://localhost:8000
```

## Notes importantes

- Ne jamais versionner `.env` dans GitHub public.
- Ne pas versionner les dumps SQL s'ils contiennent des utilisateurs, commandes, contacts, paiements ou données privées.
- Pour les données de démonstration, préférer plus tard des seeders Laravel versionnés.
