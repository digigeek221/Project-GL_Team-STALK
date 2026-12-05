# AGENTS.md – Règles de l'équipe (membres et assistants IA)

> Ce fichier s'adresse à **chaque membre** de la Team STALK et à **tout assistant IA** (Claude Code, Copilot, Cursor, Codex…) qui travaille sur ce dépôt. Lis-le en entier avant de modifier quoi que ce soit.

## 1. Le projet en bref

- Plateforme web de covoiturage au départ de Thiès (Sénégal) : des **convoyeurs** proposent des voyages, des **voyageurs** les réservent et paient avec une **wallet** (paiement simulé).
- C'est un projet de **génie logiciel** (Licence 3, SUP DE CO Dakar) : la méthode, la traçabilité et la documentation comptent plus que le nombre de fonctionnalités (CDC §3).
- Fonctionnalités, priorités et règles métier : [docs/cahier-des-charges/README.md](docs/cahier-des-charges/README.md). **À lire avant de coder une fonctionnalité.**

## 2. Comment on travaille

1. Chaque travail part d'une **issue GitHub** assignée à un membre. Pas d'issue = on ne commence pas (demande au chef de projet).
2. Une issue = une branche = une Pull Request. Nom de branche : celui que propose GitHub avec le bouton **Create a branch** (`<numéro>-<titre>`).
3. Commits courts, en français, qui commencent par le numéro de l'issue : `#12 Ajoute le formulaire d'inscription du convoyeur`.
4. On ne pousse jamais sur `main`. Le chef de projet relit et fusionne les Pull Requests.
5. À chaque séance de travail, on ajoute une ligne dans son journal `docs/suivi/journaux/<prenom>.md` (date, tâche, ce qui a été fait, temps passé, avancement).
6. Les documents vont dans `docs/` (voir [docs/README.md](docs/README.md)), le code dans les dossiers Laravel habituels.

## 3. Pile technique

- Laravel 13 (PHP 8.3 ou plus), vues Blade, Tailwind CSS 4 compilé avec Vite.
- Base de données : MySQL avec XAMPP en local (base `covoiturage_thies`). Les tests utilisent SQLite en mémoire (déjà configuré dans `phpunit.xml`).
- Langue de l'interface : français.

## 4. Commandes

| Commande | Usage |
| --- | --- |
| `composer install` puis `npm install` | Installer les dépendances |
| `php artisan migrate:fresh --seed` | Recréer la base avec les données de test |
| `php artisan serve` | Lancer le site (http://localhost:8000) |
| `npm run dev` | Compiler le CSS et le JS pendant le développement |
| `php artisan test` | Lancer les tests |
| `./vendor/bin/pint` | Formater le code PHP |

## 5. Conventions de code

- Suivre les conventions Laravel : contrôleurs dans `app/Http/Controllers`, modèles dans `app/Models`, une migration par changement de table, validation des formulaires avec des Form Requests ou `$request->validate()`.
- Noms des modèles, tables et colonnes : ceux du schéma validé dans `docs/base-de-donnees/` (tâche E2-06). Pas de nouvelle table sans l'accord de Souleyemane (base de données) et du chef de projet.
- Chaque fonctionnalité garde son code du CDC (CONV-xx, VOY-xx) dans le titre de la Pull Request et dans le nom de son test.
- Chaque fonctionnalité a au moins un test dans `tests/Feature/` qui vérifie ses règles (exemple : impossible de réserver un voyage complet).
- Textes affichés en français. Pas de données personnelles réelles dans les seeders.
- Code formaté avec Pint avant d'ouvrir la Pull Request.

## 6. Règles pour les assistants IA

- Lire ce fichier, puis l'issue concernée, puis `docs/cahier-des-charges/README.md` avant de proposer du code.
- Rester dans le périmètre de l'issue : ne pas modifier les fichiers d'une autre tâche, ne pas « améliorer » le reste du projet au passage.
- Ne jamais pousser sur `main`, ne jamais fusionner une Pull Request, ne jamais committer `.env`, un mot de passe ou une clé.
- Ne pas installer de paquet Composer ou npm, ni d'outil global (Laravel Boost compris), sans l'accord du chef de projet.
- Si le CDC est flou ou muet (exemple : montant des pénalités), ne pas inventer : poser la question et la noter dans l'issue.
- Expliquer simplement ce qui a été fait : chaque membre doit pouvoir présenter son travail seul, car la soutenance comporte des questions individuelles (CDC §4.1).
- Répondre en français.

## 7. Une tâche est terminée quand…

- [ ] le livrable est dans le bon dossier ;
- [ ] pour du code : `php artisan test` passe et Pint a été lancé ;
- [ ] le journal de suivi est à jour ;
- [ ] la Pull Request (avec `Closes #<numéro>`) est relue et fusionnée par le chef de projet.

## 8. Contacts

- Chef de projet : Mouhamed Dione (GitHub, revues, planning).
- Questions d'équipe : le serveur Discord de la Team STALK.
