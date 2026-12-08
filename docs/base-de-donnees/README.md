# Base de données

**Responsable :** Souleyemane Ndeye Coura Ba · schéma validé le 4 décembre 2026 : dépôt et migrations dans l'issue E3-01

À déposer ici :

- le **MCD** (`diagramme-de-classes.webp`) et le **MLD/ERD** (`diagramme-ERD.webp`) ;
- l'**export SQL** de la base `covoiturage_thies` (phpMyAdmin → Exporter).

Les diagrammes affichent les valeurs métier en majuscules ; le code utilise les formes en minuscules définies dans le tableau « Noms communs » d'`AGENTS.md`. Les migrations Laravel (le code qui crée les tables) sont dans `database/migrations/`. Le schéma de ce dossier et les migrations doivent toujours correspondre ; en cas de différence, ce sont les migrations qui font foi.

Les comptes de démonstration sont listés dans `donnees-de-test.md` (créé dans les issues E3-05 et E3-06).

**Règles pour toute l'équipe** (personne ne modifie les tables à la main, `php artisan migrate` après chaque `git pull`…) : voir [AGENTS.md, section 4](../../AGENTS.md#4-base-de-données--les-règles).
