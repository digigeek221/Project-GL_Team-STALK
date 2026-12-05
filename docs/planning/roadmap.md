# Feuille de route

> **Proposition du chef de projet, à valider en équipe.** Les dates et l'ordre exact des tâches seront fixés par le PERT et le planning (tâche E2-03). Le CDC est encore en brouillon : cette feuille de route sera ajustée quand la version finale sortira.

## Les étapes du projet

Le CDC prévoit 6 séances de 4 heures, puis une soutenance (§4.1). Chaque étape correspond à un jalon GitHub.

| Étape | Séances du CDC | Contenu | Jalon GitHub |
| --- | --- | --- | --- |
| Étape 1 – Démarrage | Séance 1 | Lecture du CDC, rôles, environnement, base de données, UML, prototype | – |
| Étape 2 – Organisation | Séance 2 | WBS, coûts, PERT, planning, fusion UML et base de données, maquettes | Étape 2 – Organisation |
| Sprint 0 | Séances 3 et 4 | Toutes les fonctionnalités P0 | Sprint 0 – Fonctionnalités P0 |
| Sprint 1 | Séance 5 | Fonctionnalités P1 | Sprint 1 – Fonctionnalités P1 |
| Sprint 2 | Séance 6 | Fonctionnalités P2, rapports de test, manuel utilisateur | Sprint 2 – P2, tests et manuel |
| Soutenance | Après la séance 6 | Démonstration et questions individuelles | Soutenance |

Les tâches de l'étape 2 sont détaillées dans [etape-2.md](etape-2.md). Les issues des sprints seront créées au début de chaque sprint, pas avant : on avance pas à pas.

## Répartition proposée des fonctionnalités

Chacun garde un domaine proche de son rôle de départ, pour ne pas repartir de zéro.

### Sprint 0 – P0

| Fonctionnalité | Responsable |
| --- | --- |
| Connexion, déconnexion et rôles (convoyeur, voyageur) | Mouhamed Dione |
| CONV-00 Inscription du convoyeur · VOY-00 Inscription du voyageur | Souleyemane Ndeye Coura Ba |
| CONV-01 Planifier un voyage · CONV-04 Annuler un voyage planifié | Benimianz |
| CONV-02 Démarrer · CONV-03 Terminer · CONV-05 Accepter ou rejeter une réservation | Babacar Ba |
| VOY-01 Recharger sa wallet · VOY-02 Rechercher une destination | Abdoulaye Ndiaye |
| VOY-03 Réserver un voyage · VOY-04 Annuler une réservation confirmée | Sérigne Mbaye Diouf |

Dépendances à surveiller : VOY-03 (réserver) a besoin de CONV-01 (voyages planifiés) et de VOY-01 (wallet) ; CONV-05 (accepter) a besoin de VOY-03.

### Sprint 1 – P1

| Fonctionnalité ou livrable | Responsable |
| --- | --- |
| VOY-05 Signaler un incident de voyage | Abdoulaye Ndiaye |
| CONV-06 Signaler un comportement inapproprié du voyageur | Babacar Ba |
| VOY-06 Historique des voyages | Sérigne Mbaye Diouf |
| VOY-07 Mes réservations | Benimianz |
| Plan de test et rapports de test | Souleyemane Ndeye Coura Ba |
| Déploiement d'une version de démonstration | Mouhamed Dione |

### Sprint 2 – P2

| Fonctionnalité ou livrable | Responsable |
| --- | --- |
| VOY-08 Statistiques du voyageur | Souleyemane Ndeye Coura Ba |
| CONV-07 Statistiques du convoyeur | Mouhamed Dione |
| Manuel utilisateur | Benimianz, Babacar Ba |
| Finitions de l'interface (bonus P3) | Abdoulaye Ndiaye, Sérigne Mbaye Diouf |

## À chaque séance, pour tout le monde

- Remplir son journal dans `docs/suivi/journaux/`.
- Écrire les tests de ses propres fonctionnalités.
- Signaler tout retard tôt : le CDC demande d'analyser les écarts entre le planning et la réalité, pas de les cacher.
