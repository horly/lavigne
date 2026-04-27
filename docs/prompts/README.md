# Historique des prompts du projet Lavigne

Ce dossier sert a conserver le contexte important du developpement assiste par IA.
Il peut etre versionne avec GitHub afin de retrouver les prompts, les decisions et les prochaines etapes apres un clone du projet sur une autre machine.

> Important : ne jamais copier ici de secrets, mots de passe, cles API, tokens, ou valeurs sensibles venant du fichier `.env`.

## Comment utiliser ce dossier

Pour chaque session importante, ajouter une entree datee avec :

- le prompt ou le resume du prompt utilise ;
- les reponses, arbitrages ou decisions principales ;
- les fichiers ou zones du projet modifies ;
- les points a reprendre plus tard.

Format conseille pour les nouvelles entrees :

```md
## YYYY-MM-DD - Titre court de la session

### Prompt important

Resume ou copie du prompt utilise.

### Decisions principales

- Decision 1
- Decision 2

### Modifications apportees

- Fichier ou dossier modifie : description courte

### Prochaines taches

- Tache a continuer
- Verification a faire
```

## 2026-04-27 - Mise en place de l'historique des prompts

### Prompts importants

Demande initiale :

```text
J'ai une autre machine a la maison.
Si j'importe ce projet sur GitHub, puis que je le clone ensuite sur mon PC a la maison, est-il possible de creer dans le projet un dossier dedie a l'historique des prompts ?

L'objectif est que, lorsque je recupere le projet sur un autre PC, je puisse aussi retrouver l'historique des prompts utilises, comprendre les decisions prises pendant le developpement, et continuer le travail facilement sans perdre le contexte.
```

Demande d'implementation :

```text
Cree dans mon projet un dossier appele docs/prompts ou project-history/prompts afin d'y sauvegarder l'historique des prompts utilises pendant le developpement.

Dans ce dossier, ajoute un fichier Markdown pour documenter :

les prompts importants utilises ;
les reponses ou decisions principales ;
les modifications apportees au projet ;
les prochaines taches a continuer.

Le but est que ce dossier soit versionne avec GitHub, afin que je puisse cloner le projet sur une autre machine et reprendre le travail avec tout le contexte necessaire.
```

### Reponses et decisions principales

- Creation d'un dossier versionnable dans le projet pour conserver le contexte IA.
- Emplacement retenu : `docs/prompts`.
- Utilisation d'un fichier Markdown principal : `docs/prompts/README.md`.
- Recommendation de ne pas stocker de secrets ni de valeurs sensibles issues de `.env`.
- Le dossier pourra etre suivi par Git et disponible apres un `git clone` sur une autre machine.

### Modifications apportees au projet

- Ajout du dossier `docs/prompts`.
- Ajout du fichier `docs/prompts/README.md`.
- Ajout d'un modele d'entree pour documenter les futures sessions.
- Ajout de la premiere entree d'historique pour expliquer la creation de ce dossier.

### Prochaines taches a continuer

- Initialiser Git si ce n'est pas encore fait : `git init`.
- Verifier que `.env` reste ignore par Git.
- Versionner `.env.example` pour documenter les variables necessaires sans exposer de secrets.
- Ajouter une nouvelle entree dans ce fichier apres chaque session IA importante.
- Pousser le projet sur GitHub, puis le cloner sur l'autre machine.

## 2026-04-27 - Correction de l'erreur de table sessions manquante

### Prompt important

```text
j'ai lance l'application et j'ai cette erreur

Illuminate\Database\QueryException
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'lavigne.sessions' doesn't exist
```

### Decisions principales

- L'application utilise `SESSION_DRIVER=database`.
- Laravel essaie donc de lire et ecrire les sessions dans la table `sessions`.
- La migration de la table `sessions` existait deja dans `database/migrations/0001_01_01_000000_create_users_table.php`.
- Le probleme venait du fait que les migrations n'avaient pas encore ete executees sur la base MariaDB locale `lavigne`.

### Modifications apportees

- Execution de la commande `php artisan migrate`.
- Creation des tables Laravel initiales en base de donnees, dont `sessions`, `cache` et `jobs`.
- Aucune valeur sensible du fichier `.env` n'a ete ajoutee a l'historique.

### Prochaines taches

- Relancer l'application et verifier que la page `http://127.0.0.1:8000` s'affiche correctement.
- Sur une nouvelle machine, creer la base de donnees locale, configurer `.env`, puis executer `php artisan migrate`.
- Garder `SESSION_DRIVER=database` si les sessions doivent rester en base de donnees.
- Alternative en developpement local : utiliser `SESSION_DRIVER=file` si l'on ne veut pas dependre de la table `sessions`.

## 2026-04-27 - Premiere version de la vitrine publique et connexion admin

### Prompt important

```text
Créer la première version du site web public LA VIGNE avec une page d'accueil professionnelle, moderne et responsive, ainsi qu'une interface de connexion admin moderne avec Bootstrap.

Créer :
- GET / pour la page d'accueil publique
- GET /admin/login pour la connexion admin
- vues Blade, layouts et CSS personnalisé
- aucune authentification réelle, base de données, paiement, panier, commande ou API pour l'instant
```

### Decisions principales

- Utilisation de contrôleurs Laravel simples : `HomeController@index` et `Admin\AdminAuthController@login`.
- Utilisation de Blade avec deux layouts : public et admin auth.
- Utilisation de Bootstrap 5 via CDN et d'un fichier CSS local `public/css/lavigne.css`.
- Données produits, catégories et avantages temporairement définies dans le contrôleur, sans logique base de données.
- Création d'une interface admin uniquement visuelle : formulaire temporaire pointant vers `#`.

### Modifications apportees

- Ajout de `app/Http/Controllers/HomeController.php`.
- Ajout de `app/Http/Controllers/Admin/AdminAuthController.php`.
- Modification de `routes/web.php`.
- Ajout de `resources/views/layouts/public.blade.php`.
- Ajout de `resources/views/layouts/admin-auth.blade.php`.
- Ajout de `resources/views/home.blade.php`.
- Ajout de `resources/views/admin/auth/login.blade.php`.
- Ajout de `public/css/lavigne.css`.
- Mise à jour de `tests/Feature/ExampleTest.php` pour couvrir `/` et `/admin/login`.
- Exécution de `php artisan optimize:clear` après détection d'un cache de routes ancien.

### Prochaines taches

- Remplacer les placeholders visuels par de vraies images produits.
- Ajouter une navigation catalogue réelle quand les pages produits seront créées.
- Créer plus tard l'authentification admin réelle.
- Prévoir les modèles, migrations et relations pour produits, catégories, commandes et paiements dans une prochaine étape.

## 2026-04-27 - Integration du logo officiel

### Prompt important

```text
voici le logo de l'application
```

Logo fourni depuis :

```text
G:/PRESTAVICE/LA VIGNE/LOGO AND TOOLS/LOGO.jpeg
```

### Decisions principales

- Copie du logo dans le projet Laravel afin qu'il soit versionnable et disponible apres un clone GitHub.
- Emplacement retenu : `public/images/logo-lavigne.jpeg`.
- Utilisation de `asset('images/logo-lavigne.jpeg')` dans les vues Blade.
- Remplacement du logo texte par l'image dans le header public, le footer et la page de connexion admin.

### Modifications apportees

- Ajout de `public/images/logo-lavigne.jpeg`.
- Modification de `resources/views/home.blade.php`.
- Modification de `resources/views/admin/auth/login.blade.php`.
- Modification de `public/css/lavigne.css` pour dimensionner le logo selon le contexte.

### Prochaines taches

- Verifier le rendu visuel dans le navigateur sur desktop et mobile.
- Ajouter plus tard une version optimisee du logo si necessaire : WebP, favicon, ou variante transparente.
- Remplacer les placeholders produits par de vraies images produit quand elles seront disponibles.

## 2026-04-27 - Refonte visuelle inspiree des references liquor store

### Prompt important

```text
Inspire toi de ses images pour le design
```

References visuelles fournies :

- Hero sombre type liquor store, avec produit premium tres visible.
- Bande promotionnelle "deal of the week" avec compte a rebours.
- Categories circulaires.
- Grille produits e-commerce avec badges, prix, note et bouton.
- Grands blocs promotionnels visuels.
- Section "why shop" sur fond clair.
- Footer sombre avec colonnes de liens et informations de contact.

### Decisions principales

- Refonte de la page d'accueil pour se rapprocher d'une experience e-commerce premium.
- Conservation de Bootstrap 5 et Blade, sans package externe supplementaire.
- Utilisation de visuels temporaires en CSS pour simuler bouteilles, banners et categories en attendant de vraies images produits.
- Conservation des routes existantes : `/` et `/admin/login`.
- Conservation de la page admin existante, avec ajustements CSS globaux coherents.

### Modifications apportees

- Modification de `resources/views/home.blade.php`.
- Modification de `public/css/lavigne.css`.
- Enrichissement des donnees temporaires dans `app/Http/Controllers/HomeController.php`.
- Execution de `vendor/bin/pint`.
- Verification avec `php artisan test`.

### Prochaines taches

- Ajouter de vraies images hero, categories, promotions et produits.
- Optimiser les images en WebP pour le web.
- Verifier visuellement le rendu mobile, tablette et desktop dans le navigateur.
- Prevoir plus tard les pages catalogue, detail produit, panier et commande.

## 2026-04-27 - Workflow de restauration après git clone

### Prompt important

```text
lorsque je ferai git-clone à la maison je n'aurai plus mon fichier .env, ni ba base de données existance.
Trouve moi un moyen lorsque je ferai git clone à la maison et je te demande de me restaurer mon fichier .env et de récupérer l'état de la dernière base de données
```

### Decisions principales

- Ne pas versionner `.env`, car il peut contenir des secrets.
- Utiliser `.env.example` comme modèle propre pour recréer `.env`.
- Ne pas versionner les dumps SQL réels, car une base peut contenir des données privées.
- Ajouter des scripts PowerShell pour sauvegarder et restaurer MariaDB localement.
- Documenter la procédure complète dans `docs/setup/restore-after-clone.md`.

### Modifications apportées

- Mise à jour de `.env.example` avec `APP_NAME="LA VIGNE"` et `APP_URL=http://localhost:8000`.
- Ajout de `scripts/restore-env.ps1`.
- Ajout de `scripts/backup-database.ps1`.
- Ajout de `scripts/restore-database.ps1`.
- Ajout de `database/backups/.gitignore`.
- Ajout de `database/backups/README.md`.
- Ajout de `docs/setup/restore-after-clone.md`.

### Prochaines tâches

- Ajouter MariaDB/MySQL au PATH Windows pour rendre `mysqldump` accessible.
- Créer un dump avec `powershell -ExecutionPolicy Bypass -File scripts\backup-database.ps1`.
- Copier `database/backups/latest.sql` via un moyen privé vers la machine maison.
- Après `git clone`, recréer `.env`, restaurer le dump, puis lancer `php artisan optimize:clear`.

## 2026-04-27 - Redesign professionnel de la page login admin

### Prompt important

```text
parfait mais lapage login admin elle bonne garde les couleurs mais redisgn encore de manière pro
```

### Decisions principales

- Conservation des couleurs existantes : bordeaux, dore, noir doux et blanc.
- Conservation du logo officiel LA VIGNE.
- Refonte de `/admin/login` en composition professionnelle a deux panneaux sur desktop.
- Aucun traitement d'authentification reel ajoute pour l'instant.

### Modifications apportees

- Modification de `resources/views/admin/auth/login.blade.php`.
- Modification de `public/css/lavigne.css`.
- Ajout d'un panneau de contexte back-office : catalogue, commandes, livraison.
- Amelioration de la carte formulaire : hierarchie, champs, options, note de securite et responsive mobile.
- Verification avec `php artisan test`.

### Prochaines taches

- Verifier le rendu dans le navigateur sur desktop et mobile.
- Ajouter plus tard l'authentification Laravel reelle.
- Prevoir les messages d'erreur de validation quand le traitement login sera implemente.

## 2026-04-27 - Remplacement du logo par la version PNG transparente

### Prompt important

```text
change le logo , utilise ce logo que je viens de mettre qui n'a pas d'arrier plan
```

Nouveau logo fourni depuis :

```text
G:/PRESTAVICE/LA VIGNE/LOGO AND TOOLS/LOGOpng.png
```

### Decisions principales

- Utilisation de la version PNG sans arriere-plan pour un rendu plus propre sur les fonds sombres.
- Copie du fichier dans `public/images/logo-lavigne.png`.
- Mise a jour des vues Blade pour utiliser le nouveau logo.

### Modifications apportees

- Ajout de `public/images/logo-lavigne.png`.
- Modification de `resources/views/home.blade.php`.
- Modification de `resources/views/admin/auth/login.blade.php`.
- Verification avec `php artisan test`.

### Prochaines taches

- Verifier visuellement la taille du logo dans la navbar, le footer et la page admin.
- Supprimer plus tard l'ancien fichier `public/images/logo-lavigne.jpeg` si la version JPEG n'est plus utile.

## 2026-04-27 - Mise en place UTF-8 et multilingue FR/EN

### Prompt important

```text
Utilise UTF-8 pour l'accentuation des textes et je souhaite que la plateforme soit multi langue français et anglais.

Propose le changement de langue sur toutes les pages même la page login.

sur la page login utilise une illustration de vin en arriere plan si possible utilise meme undraw
```

### Decisions principales

- Mise en place d'une base multilingue Laravel avec fichiers de traduction `lang/fr/site.php` et `lang/en/site.php`.
- Locale par defaut definie sur `fr`, fallback sur `en`.
- Ajout d'une route de changement de langue : `/langue/{locale}`.
- Ajout d'un middleware `SetLocale` qui lit la langue depuis la session.
- Ajout d'un switch de langue visible sur la page d'accueil et sur la page login admin.
- Remplacement des textes visibles par des cles de traduction afin de mieux gerer l'UTF-8 et les accents.
- Illustration vin locale en CSS sur la page login, inspiree d'un style simple type undraw, sans dependance externe.

### Modifications apportees

- Ajout de `app/Http/Middleware/SetLocale.php`.
- Modification de `bootstrap/app.php`.
- Modification de `routes/web.php`.
- Modification de `config/app.php`.
- Modification de `.env` et `.env.example` pour utiliser `APP_LOCALE=fr`.
- Ajout de `lang/fr/site.php`.
- Ajout de `lang/en/site.php`.
- Modification de `app/Http/Controllers/HomeController.php`.
- Modification de `resources/views/layouts/public.blade.php`.
- Modification de `resources/views/layouts/admin-auth.blade.php`.
- Modification de `resources/views/home.blade.php`.
- Modification de `resources/views/admin/auth/login.blade.php`.
- Modification de `public/css/lavigne.css`.
- Mise a jour de `tests/Feature/ExampleTest.php`.

### Prochaines taches

- Ajouter plus tard un switch de langue dans un layout partage si d'autres pages sont creees.
- Completer les traductions quand les pages catalogue, panier, commande et admin reel seront ajoutees.
- Remplacer l'illustration CSS par une illustration officielle si une direction graphique precise est fournie.
