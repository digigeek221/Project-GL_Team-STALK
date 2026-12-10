# AGENTS.md – Règles de l'équipe (membres et assistants IA)

> Ce fichier s'adresse à **chaque membre** de la Team STALK et à **tout assistant IA** (Claude Code, Copilot, Cursor, Codex…) qui travaille sur ce dépôt. Lis-le en entier avant de modifier quoi que ce soit.

## 1. Le projet en bref

- Plateforme web de covoiturage au départ de Thiès (Sénégal) : des **convoyeurs** proposent des voyages, des **voyageurs** les réservent et paient avec une **wallet** (paiement simulé).
- C'est un projet de **génie logiciel** (Licence 3, SUP DE CO Dakar) : la méthode, la traçabilité et la documentation comptent plus que le nombre de fonctionnalités (CDC §3).
- La phase théorique (spécifications, UML, base de données, maquettes) a été validée le 4 décembre 2026. On est maintenant dans la phase **code**, étape par étape : voir [docs/planning/roadmap.md](docs/planning/roadmap.md).
- Fonctionnalités, priorités et règles métier : [docs/cahier-des-charges/README.md](docs/cahier-des-charges/README.md). **À lire avant de coder une fonctionnalité.**

## 2. Comment on travaille

1. Chaque travail part d'une **issue GitHub** assignée à un membre. Pas d'issue = on ne commence pas (demande au chef de projet). L'issue détaille les étapes et ce qu'il faut vérifier.
2. Une issue = une branche = une Pull Request. Nom de branche : celui que propose GitHub avec le bouton **Create a branch** (`<numéro>-<titre>`).
3. Commits courts, en français, qui commencent par le numéro de l'issue : `#20 Ajoute le formulaire d'inscription du convoyeur`.
4. On ne pousse jamais sur `main`. Le chef de projet relit et fusionne les Pull Requests.
5. À chaque séance de travail, on ajoute une ligne dans son journal `docs/suivi/journaux/<prenom>.md` (date, tâche, ce qui a été fait, temps passé, avancement).
6. Les documents vont dans `docs/` (voir [docs/README.md](docs/README.md)), le code dans les dossiers Laravel habituels.

## 3. Pile technique

- Laravel 13 (PHP 8.3 ou plus), vues Blade, Tailwind CSS 4 compilé avec Vite.
- Base de données : MySQL avec XAMPP en local (base `covoiturage_thies`). Les tests utilisent SQLite en mémoire (déjà configuré dans `phpunit.xml`) : ils ne touchent pas à ta base.
- Langue de l'interface : français.

## 4. Base de données : les règles

Chaque membre a sa propre base sur son ordinateur. Pour qu'elles restent toutes identiques, **la structure des tables vit dans le code (les migrations), pas dans phpMyAdmin**.

1. **Souleyemane Ndeye Coura Ba est la seule personne qui crée ou modifie la structure des tables**, par des migrations. Personne ne crée ni ne modifie de table à la main dans phpMyAdmin : phpMyAdmin sert seulement à regarder les données.
2. Chacun crée dans XAMPP une base vide `covoiturage_thies`, puis la remplit avec `php artisan migrate --seed` (les tables + les mêmes données de test pour tous).
3. **Après chaque `git pull`**, on lance `php artisan migrate` pour récupérer les nouvelles tables ou colonnes.
4. Besoin d'une nouvelle table ou colonne ? On le demande à Souleyemane dans son issue ou sur Discord. Souleyemane ajoute une **nouvelle** migration, ouvre une Pull Request, et tout le monde fait `git pull` puis `php artisan migrate`.
5. On ne modifie jamais une migration déjà fusionnée : on en ajoute une nouvelle. (Seule exception : la migration `users` d'origine, adaptée une fois dans E3-01.)
6. Base cassée ou en désordre : `php artisan migrate:fresh --seed` recrée tout. Cela efface les données locales, qui ne sont que des données de test.
7. Le schéma validé (MCD, MLD, export SQL) est dans `docs/base-de-donnees/` comme référence ; ce sont les migrations qui font foi.

## 5. Noms communs (à utiliser par tous)

| Élément | Nom à utiliser |
| --- | --- |
| Rôles (`users.role`) | `convoyeur`, `voyageur`, `administrateur` |
| Identifiant à la connexion | l'e-mail ou le téléphone saisi dans le même champ du formulaire ; rechercher dans `users.email` ou `users.telephone` |
| Téléphone (`users.telephone`) | 9 chiffres sans espaces ni indicatif (`771234567`) : toujours enregistrer `App\Support\Telephone::normaliser($numero)` |
| E-mail (`users.email`) | unique |
| Voyage (table `voyage`) | `statut` : `planifie`, `en_cours`, `termine`, `annule` ; `date_heure`, `type_route` (`PEAGE` ou `NATIONALE`), `ville_destination`, `distance_km`, `prix_par_place` |
| Réservation (table `reservation`) | `statut` : `envoyee`, `confirmee`, `rejetee`, `annulee` ; `montant` |
| Opérations de wallet (table `transaction_wallet`) | `type` : `RECHARGE`, `PAIEMENT`, `PENALITE`, `REMBOURSEMENT`, `GAIN` |
| Modèles | `User`, `Voiture`, `Voyage`, `Reservation`, `Wallet`, `Transaction`, `Notification`, `Incident`, `Parametre` |
| Places restantes d'un voyage | `$voyage->placesRestantes()` |
| Règles de prix (réponses du client) | valeurs dans `config/covoiturage.php` ; calculs avec `App\Support\Tarif` : `villes()`, `distance($ville)`, `prixPlace($ville, $peage, $climatisee)`, `partConvoyeur($montant)`, `partPlateforme($montant)`, `penaliteAnnulationVoyageur($montant)` |
| Pénalité du convoyeur | `config('covoiturage.penalite_annulation_convoyeur')` (500 F) |
| Wallet de la plateforme | `Wallet::plateforme()` (issue #36) : elle garde l'argent entre la confirmation et la fin du voyage |
| Routes | `login`, `logout`, `convoyeur.*` (préfixe `/convoyeur`), `voyageur.*` (préfixe `/voyageur`) |
| Cadre des pages | `@extends('layouts.app')` et `@section('contenu')` |
| Messages à l'utilisateur | `->with('succes', '...')` et `->with('erreur', '...')` |

Si le schéma validé utilise d'autres noms, Souleyemane met ce tableau à jour (issue E3-01) et tout le monde suit le tableau.

## 6. Commandes

| Commande | Usage |
| --- | --- |
| `composer install` puis `npm install` | Installer les dépendances |
| `php artisan migrate --seed` | Créer les tables et les données de test |
| `php artisan migrate:fresh --seed` | Tout recréer depuis zéro |
| `php artisan serve` | Lancer le site (http://localhost:8000) |
| `npm run dev` | Compiler le CSS et le JS pendant le développement |
| `php artisan test` | Lancer les tests |
| `./vendor/bin/pint` | Formater le code PHP |

## 7. Conventions de code

- Suivre les conventions Laravel : contrôleurs dans `app/Http/Controllers`, modèles dans `app/Models`, validation des formulaires avec des Form Requests (`php artisan make:request`).
- Chaque fonctionnalité garde son code du CDC (CONV-xx, VOY-xx) dans le titre de la Pull Request et dans le nom de son test.
- Chaque point de la liste « À vérifier » de l'issue a un test dans `tests/Feature/` (exemple : impossible de réserver un voyage complet).
- Les opérations qui modifient plusieurs tables (réservation + wallet, par exemple) se font dans un `DB::transaction`.
- Textes affichés en français. Pas de données personnelles réelles dans les seeders.
- Code formaté avec Pint avant d'ouvrir la Pull Request.

## 8. Règles pour les assistants IA

- Lire ce fichier, puis l'issue concernée, puis `docs/cahier-des-charges/README.md` avant de proposer du code.
- Rester dans le périmètre de l'issue : ne pas modifier les fichiers d'une autre tâche, ne pas « améliorer » le reste du projet au passage.
- Ne pas créer ni modifier de migration, sauf dans une issue de Souleyemane (voir la section 4).
- Ne jamais pousser sur `main`, ne jamais fusionner une Pull Request, ne jamais committer `.env`, un mot de passe ou une clé.
- Ne pas installer de paquet Composer ou npm, ni d'outil global (Laravel Boost compris), sans l'accord du chef de projet.
- Si le CDC est flou ou muet (exemple : montant des pénalités), ne pas inventer : poser la question et la noter dans l'issue.
- Expliquer simplement ce qui a été fait : chaque membre doit pouvoir présenter son travail seul, car la soutenance comporte des questions individuelles (CDC §4.1).
- Répondre en français.

## 9. Une tâche est terminée quand…

- [ ] tous les points « À vérifier » de l'issue sont essayés sur le site et ont leur test ;
- [ ] `php artisan test` passe et Pint a été lancé ;
- [ ] le journal de suivi est à jour ;
- [ ] la Pull Request (avec `Closes #<numéro>`) est relue et fusionnée par le chef de projet.

## 10. Contacts

- Chef de projet : Mouhamed Dione (GitHub, revues, planning).
- Base de données : Souleyemane Ndeye Coura Ba.
- Questions d'équipe : le serveur Discord de la Team STALK.
