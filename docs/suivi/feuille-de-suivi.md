# Feuille de suivi

Elle récapitule l'avancement de chaque tâche : qui est intervenu et combien de temps il a passé (CDC §4.3). Le chef de projet la met à jour à la fin de chaque séance à partir des journaux de `docs/suivi/journaux/`.

Statuts possibles : À faire · En cours · En revue · Terminé · Bloqué.

Dernière mise à jour : 8 décembre 2026.

## Étape 3 – Base commune du code

| Code | Tâche | Responsable | Estimé (h) | Passé (h) | Avancement | Statut |
| --- | --- | --- | --- | --- | --- | --- |
| E3-01 | Créer les tables de la base (migrations et modèles) | Souleyemane Ndeye Coura Ba | 6 | 3,5 | 100 % | Terminé |
| E3-02 | Connexion, déconnexion et rôles | Mouhamed Dione | 6 | à compléter | 100 % | Terminé |
| E3-03 | Gabarit commun des pages (le cadre du site) | Abdoulaye Ndiaye | 4 | 4 | 100 % | Terminé |
| E3-04 | Page d'accueil et espaces convoyeur et voyageur | Mouhamed Dione (repris de Sérigne) | 4 | à compléter | 100 % | En revue (PR #35) |
| E3-05 | Données de test côté convoyeur (factories et seeders) | Benimianz | 4 | 0 | 0 % | Bloqué |
| E3-06 | Données de test côté voyageur (factories et seeders) | Babacar Ba | 4 | 0 | 0 % | À faire |
| **Total** | | | **28** | **7,5** (+ E3-02) | | |

Remarques :

- E3-02 et E3-04 : temps passé à compléter par Mouhamed dans son journal.
- E3-04 : reprise par Mouhamed le 8 décembre pour débloquer l'étape 3 ; Sérigne garde VOY-03 et VOY-04 (#28, #29) et doit déposer les maquettes du parcours convoyeur.
- E3-03 : deux restes à nettoyer : renommer les captures d'écran de `docs/prototype/voyageur/`, retirer la route `/test-layout` et la page `test.blade.php`.
- E3-05 : bloquée tant que Benimianz n'a pas accepté l'invitation au dépôt ; personne ne peut encore être assigné.
- E3-06 : les réservations de test dépendent des voyages créés dans E3-05.
- Journaux remplis : Mouhamed, Souleyemane, Abdoulaye. À remplir : Sérigne, Benimianz, Babacar.

## Sprint 0 – Fonctionnalités P0

| Code | Tâche | Responsable | Estimé (h) | Passé (h) | Avancement | Statut |
| --- | --- | --- | --- | --- | --- | --- |
| S0-01 | CONV-00 Inscription du convoyeur | Souleyemane Ndeye Coura Ba | 4 | 0 | 0 % | À faire |
| S0-02 | VOY-00 Inscription du voyageur | Souleyemane Ndeye Coura Ba | 3 | 0 | 0 % | À faire |
| S0-03 | CONV-01 Planifier un voyage | Benimianz | 5 | 0 | 0 % | À faire |
| S0-04 | CONV-04 Annuler un voyage planifié | Benimianz | 4 | 0 | 0 % | À faire |
| S0-05 | CONV-02 et CONV-03 Démarrer et terminer un voyage | Babacar Ba | 4 | 0 | 0 % | À faire |
| S0-06 | CONV-05 Accepter ou rejeter une réservation | Babacar Ba | 5 | 0 | 0 % | À faire |
| S0-07 | VOY-01 Recharger sa wallet | Abdoulaye Ndiaye | 4 | 0 | 0 % | À faire |
| S0-08 | VOY-02 Rechercher une destination | Abdoulaye Ndiaye | 5 | 0 | 0 % | À faire |
| S0-09 | VOY-03 Réserver un voyage | Sérigne Mbaye Diouf | 5 | 0 | 0 % | À faire |
| S0-10 | VOY-04 Annuler une réservation confirmée | Sérigne Mbaye Diouf | 4 | 0 | 0 % | À faire |
| **Total** | | | **43** | **0** | | |
