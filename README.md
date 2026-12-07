# Plateforme de covoiturage – Thiès

Projet Génie Logiciel · Licence 3 · SUP DE CO Dakar · **Équipe A – Team STALK**

> **Avant de commencer :** lis ce fichier en entier, puis [AGENTS.md](AGENTS.md). Ils contiennent les règles de l'équipe.
> Si tu utilises un assistant IA (Claude Code, Copilot, Cursor, Codex…), demande-lui de lire `AGENTS.md` avant toute modification.

## Le projet

Une plateforme web qui met en relation des **convoyeurs** (conducteurs) et des **voyageurs** pour des trajets au départ de Thiès vers les autres villes du Sénégal. Les fonctionnalités et leurs priorités sont résumées dans [docs/cahier-des-charges](docs/cahier-des-charges/README.md).

Le cahier des charges le dit clairement : **la méthode compte plus que le produit fini**. On avance donc par étapes, et chaque tâche a un responsable, une issue GitHub, une branche et un livrable.

## L'équipe

| Membre | Rôle |
| --- | --- |
| Mouhamed Dione | Chef de projet : environnement, GitHub, déploiement, planning et suivi |
| Souleyemane Ndeye Coura Ba | Base de données |
| Benimianz | Spécifications et conception UML |
| Babacar Ba | Spécifications et conception UML |
| Abdoulaye Ndiaye | Prototype et interfaces |
| Sérigne Mbaye Diouf | Prototype et interfaces |

## Où en est-on ?

- Feuille de route : [docs/planning/roadmap.md](docs/planning/roadmap.md)
- Étape en cours : [Étape 3 – Base commune du code](docs/planning/etape-3-base-commune.md), puis le [Sprint 0](docs/planning/sprint-0.md). Le détail de chaque tâche est dans son issue (onglet **Issues**).
- Avancement : [docs/suivi/feuille-de-suivi.md](docs/suivi/feuille-de-suivi.md)

## Installer le projet (une seule fois)

Il te faut : **Git**, **PHP 8.3 ou plus** (vérifie avec `php -v`), **Composer**, **Node.js 20 ou plus** et **XAMPP** (pour MySQL et phpMyAdmin).

1. Récupère le projet :

   ```bash
   git clone https://github.com/digigeek221/Project-GL_Team-STALK.git
   cd Project-GL_Team-STALK
   ```

2. Installe les dépendances :

   ```bash
   composer install
   npm install
   ```

3. Crée ton fichier de configuration (sous Windows, remplace `cp` par `copy`) :

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Démarre **MySQL** dans XAMPP, puis crée une base vide nommée `covoiturage_thies` dans phpMyAdmin.

5. Crée les tables et les données de test :

   ```bash
   php artisan migrate --seed
   ```

6. Lance le site, puis ouvre http://localhost:8000 :

   ```bash
   npm run build
   php artisan serve
   ```

## Travailler sur une tâche

Avant chaque nouvelle tâche, mets-toi à jour : `git checkout main`, `git pull`, puis `php artisan migrate`.

1. Sur GitHub, ouvre l'onglet **Issues** et trouve ta tâche (elle porte ton nom dans « Assignees »).
2. Dans l'issue, clique sur **Create a branch** (colonne de droite), puis récupère la branche :

   ```bash
   git fetch origin
   git checkout <nom-de-ta-branche>
   ```

3. Travaille et enregistre régulièrement :

   ```bash
   git add .
   git commit -m "#<numéro-issue> Ce que j'ai fait"
   ```

4. Ajoute une ligne dans ton journal : `docs/suivi/journaux/<ton-prenom>.md`.
5. Envoie ta branche sur GitHub : `git push`
6. Sur GitHub, ouvre une **Pull Request** vers `main` et écris `Closes #<numéro-issue>` dans la description.
7. Le chef de projet relit et fusionne. Ta tâche est terminée quand la Pull Request est fusionnée.

## Les règles d'or

- On ne pousse **jamais** directement sur `main`.
- Une tâche = une issue = une branche = une Pull Request.
- On ne met **jamais** le fichier `.env` ni le dossier `vendor/` sur GitHub (ils sont déjà ignorés).
- Chaque document va dans son dossier : voir [docs/README.md](docs/README.md).
- On ne touche pas aux tables dans phpMyAdmin : seule la personne responsable de la base (Souleyemane) modifie leur structure, par des migrations. Les règles sont dans [AGENTS.md](AGENTS.md#4-base-de-données--les-règles).
- On remplit son journal à chaque séance de travail.
- Bloqué depuis plus d'une heure ? On le dit sur Discord, dans l'issue ou au chef de projet.

## Commandes utiles

| Commande | À quoi elle sert |
| --- | --- |
| `php artisan serve` | Lancer le site sur http://localhost:8000 |
| `npm run dev` | Recompiler le CSS et le JS automatiquement pendant le développement |
| `php artisan migrate:fresh --seed` | Recréer toutes les tables avec les données de test |
| `php artisan test` | Lancer les tests |
| `./vendor/bin/pint` (Windows : `vendor\bin\pint`) | Remettre le code PHP au bon format |
