# Base de données

**Responsable :** Souleyemane Ndeye Coura Ba · schéma validé le 4 décembre 2026 : dépôt et migrations dans l'issue E3-01

À déposer ici :

- le [**MCD — diagramme de classes**](diagramme-de-classes.md) et le [**MLD — diagramme relationnel (ERD)**](diagramme-ERD.md) ;
- les images [diagramme de classes initial](diagramme-de-classes-schema-initial.webp) et [ERD initial](diagramme-ERD-schema-initial.webp), conservées comme versions du schéma validé le 4 décembre ;
- l'**export SQL** de la base `covoiturage_thies` (phpMyAdmin → Exporter).

Les migrations Laravel (le code qui crée les tables) sont dans `database/migrations/`. Le schéma de ce dossier et les migrations doivent toujours correspondre ; en cas de différence, ce sont les migrations qui font foi.

À la suite de la revue de la PR #32, les diagrammes courants représentent la table `users` avec `adresse_domicile` et `email` (unique), sans colonne `login`. Le choix de l'identifiant et le fonctionnement de la connexion seront définis séparément.

Les comptes de démonstration sont listés dans `donnees-de-test.md` (créé dans les issues E3-05 et E3-06).

**Règles pour toute l'équipe** (personne ne modifie les tables à la main, `php artisan migrate` après chaque `git pull`…) : voir [AGENTS.md, section 4](../../AGENTS.md#4-base-de-données--les-règles).
