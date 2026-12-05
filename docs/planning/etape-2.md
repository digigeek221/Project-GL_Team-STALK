# Étape 2 – Organisation (séance 2 du CDC)

L'étape 2 compte **13 tâches** pour environ **45 heures** de travail. Chaque tâche est une issue GitHub du jalon « Étape 2 – Organisation » : une tâche = une branche = une Pull Request.

Cette étape suit le compte rendu du 2 décembre 2026 : fusionner la conception UML et la base de données, préparer le dépôt GitHub, affecter les tâches et créer une branche par tâche pour suivre la progression.

## Vue d'ensemble

| Code | Tâche | Responsable(s) | Estimation | Dépend de |
| --- | --- | --- | --- | --- |
| [E2-01](https://github.com/digigeek221/Project-GL_Team-STALK/issues/1) | Mise en place du dépôt GitHub | Mouhamed Dione | 2 h | – |
| [E2-02](https://github.com/digigeek221/Project-GL_Team-STALK/issues/2) | WBS final et estimation des coûts | Mouhamed Dione | 4 h | – |
| [E2-03](https://github.com/digigeek221/Project-GL_Team-STALK/issues/3) | Modèle de processus, diagramme PERT et planning | Mouhamed Dione | 4 h | E2-02 |
| [E2-04](https://github.com/digigeek221/Project-GL_Team-STALK/issues/4) | Feuille de suivi et analyse de la valeur acquise | Mouhamed Dione | 2 h | – |
| [E2-05](https://github.com/digigeek221/Project-GL_Team-STALK/issues/5) | Fusion UML et base de données : diagramme de classes | Babacar Ba, Souleyemane Ndeye Coura Ba | 4 h | – |
| [E2-06](https://github.com/digigeek221/Project-GL_Team-STALK/issues/6) | Schéma de la base de données (MCD/MLD) et script SQL | Souleyemane Ndeye Coura Ba | 3 h | E2-05 |
| [E2-07](https://github.com/digigeek221/Project-GL_Team-STALK/issues/7) | Migrations Laravel, modèles et données de test | Souleyemane Ndeye Coura Ba | 4 h | E2-06 |
| [E2-08](https://github.com/digigeek221/Project-GL_Team-STALK/issues/8) | Cahier des spécifications fonctionnelles | Benimianz | 4 h | – |
| [E2-09](https://github.com/digigeek221/Project-GL_Team-STALK/issues/9) | Diagramme de cas d'utilisation | Benimianz | 3 h | – |
| [E2-10](https://github.com/digigeek221/Project-GL_Team-STALK/issues/10) | Diagrammes de séquence des fonctionnalités clés | Babacar Ba | 3 h | E2-05 |
| [E2-11](https://github.com/digigeek221/Project-GL_Team-STALK/issues/11) | Maquettes du parcours voyageur | Abdoulaye Ndiaye | 4 h | – |
| [E2-12](https://github.com/digigeek221/Project-GL_Team-STALK/issues/12) | Maquettes du parcours convoyeur | Sérigne Mbaye Diouf | 4 h | – |
| [E2-13](https://github.com/digigeek221/Project-GL_Team-STALK/issues/13) | Gabarit commun des pages (Blade) | Abdoulaye Ndiaye, Sérigne Mbaye Diouf | 4 h | E2-11, E2-12 |

## Tâches par membre

- **Mouhamed Dione** (12 h) : E2-01 Mise en place du dépôt GitHub · E2-02 WBS final et estimation des coûts · E2-03 Modèle de processus, diagramme PERT et planning · E2-04 Feuille de suivi et analyse de la valeur acquise
- **Souleyemane Ndeye Coura Ba** (11 h) : E2-05 Fusion UML et base de données : diagramme de classes · E2-06 Schéma de la base de données (MCD/MLD) et script SQL · E2-07 Migrations Laravel, modèles et données de test
- **Benimianz** (7 h) : E2-08 Cahier des spécifications fonctionnelles · E2-09 Diagramme de cas d'utilisation
- **Babacar Ba** (7 h) : E2-05 Fusion UML et base de données : diagramme de classes · E2-10 Diagrammes de séquence des fonctionnalités clés
- **Abdoulaye Ndiaye** (8 h) : E2-11 Maquettes du parcours voyageur · E2-13 Gabarit commun des pages (Blade)
- **Sérigne Mbaye Diouf** (8 h) : E2-12 Maquettes du parcours convoyeur · E2-13 Gabarit commun des pages (Blade)

## Détail des tâches

### E2-01 – Mise en place du dépôt GitHub

**Responsable(s) :** Mouhamed Dione · **Estimation :** 2 h · **Dépend de :** aucune

#### Objectif
Le code et les règles de l'équipe sont sur GitHub, et chaque membre y a accès.

#### À faire
- [ ] Pousser le projet Laravel sur la branche `main`
- [ ] Protéger `main` : Pull Request obligatoire avant toute fusion
- [ ] Inviter les 5 membres comme collaborateurs
- [ ] Créer les labels et les jalons (étape 2, sprints 0 à 2, soutenance)
- [ ] Vérifier que chaque membre a cloné le projet et lu `README.md` et `AGENTS.md`

#### Livrable
Dépôt prêt, avec `README.md`, `AGENTS.md` et `CLAUDE.md`

#### Référence
Cahier des charges : §4.1 (organisation du projet)

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/mouhamed.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-02 – WBS final et estimation des coûts

**Responsable(s) :** Mouhamed Dione · **Estimation :** 4 h · **Dépend de :** aucune

#### Objectif
Tout le projet est découpé en tâches, et chaque tâche a une durée estimée.

#### À faire
- [ ] Lister les livrables du CDC (§4.3) et les fonctionnalités (§9)
- [ ] Les découper en tâches organisées hiérarchiquement (WBS)
- [ ] Estimer le temps de chaque tâche, en heures
- [ ] Faire valider le WBS par l'équipe

#### Livrable
`docs/gestion-projet/` : WBS et estimation des coûts (.md, .xlsx ou .pdf)

#### Référence
Cahier des charges : §4.1 séances 1 et 2, §4.3

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/mouhamed.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-03 – Modèle de processus, diagramme PERT et planning

**Responsable(s) :** Mouhamed Dione · **Estimation :** 4 h · **Dépend de :** E2-02 (WBS final et estimation des coûts)

#### Objectif
On sait dans quel ordre faire les tâches, qui les fait et à quelle séance.

#### À faire
- [ ] Décrire l'enchaînement des tâches et leurs livrables (modèle de processus)
- [ ] En déduire le diagramme PERT (dépendances, chemin critique)
- [ ] Planifier les séances 3 à 6 et affecter chaque tâche à un membre
- [ ] Mettre à jour `docs/planning/roadmap.md` si le planning change

#### Livrable
`docs/gestion-projet/` : modèle de processus, PERT et planning

#### Référence
Cahier des charges : §4.1 séance 2, §4.3

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/mouhamed.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-04 – Feuille de suivi et analyse de la valeur acquise

**Responsable(s) :** Mouhamed Dione · **Estimation :** 2 h · **Dépend de :** aucune

#### Objectif
À la fin de chaque séance, on sait où en est chaque tâche et si le projet est en avance ou en retard.

#### À faire
- [ ] Vérifier que chaque membre remplit son journal dans `docs/suivi/journaux/`
- [ ] Consolider `docs/suivi/feuille-de-suivi.md` à la fin de chaque séance
- [ ] Calculer la valeur acquise dans `docs/suivi/valeur-acquise.md`
- [ ] Commenter les retards ou les avances

#### Livrable
`docs/suivi/feuille-de-suivi.md` et `docs/suivi/valeur-acquise.md` (à mettre à jour à chaque séance)

#### Référence
Cahier des charges : §4.1 séances 3 à 6, §4.3

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/mouhamed.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-05 – Fusion UML et base de données : diagramme de classes

**Responsable(s) :** Babacar Ba, Souleyemane Ndeye Coura Ba · **Estimation :** 4 h · **Dépend de :** aucune

#### Objectif
Le diagramme de classes et la base de données décrivent exactement les mêmes données.

#### À faire
- [ ] Comparer le diagramme de classes et le schéma de la base faits à l'étape 1
- [ ] Se mettre d'accord sur les noms des entités et de leurs attributs (utilisateur, convoyeur, voyageur, voiture, voyage, réservation, wallet, signalement…)
- [ ] Corriger les deux documents pour qu'ils correspondent
- [ ] Déposer le diagramme de classes final (image + fichier source)

#### Livrable
`docs/conception/diagramme-de-classes` (image + fichier source)

#### Référence
Cahier des charges : §4.3 (conception UML), §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/babacar.md`, `docs/suivi/journaux/souleyemane.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-06 – Schéma de la base de données (MCD/MLD) et script SQL

**Responsable(s) :** Souleyemane Ndeye Coura Ba · **Estimation :** 3 h · **Dépend de :** E2-05 (Fusion UML et base de données : diagramme de classes)

#### Objectif
La base de données de référence est prête et partagée avec toute l'équipe.

#### À faire
- [ ] Mettre à jour le MCD et le MLD selon le diagramme de classes validé
- [ ] Créer la base `covoiturage_thies` dans phpMyAdmin (XAMPP)
- [ ] Exporter le script SQL depuis phpMyAdmin
- [ ] Déposer le MCD, le MLD et le script SQL

#### Livrable
`docs/base-de-donnees/` : MCD, MLD et export `.sql`

#### Référence
Cahier des charges : §4.3, §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/souleyemane.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-07 – Migrations Laravel, modèles et données de test

**Responsable(s) :** Souleyemane Ndeye Coura Ba · **Estimation :** 4 h · **Dépend de :** E2-06 (Schéma de la base de données (MCD/MLD) et script SQL)

#### Objectif
Chaque membre peut créer la base sur son ordinateur avec une seule commande.

#### À faire
- [ ] Créer une migration Laravel par table (`php artisan make:migration`)
- [ ] Créer les modèles Eloquent et leurs relations (`php artisan make:model`)
- [ ] Créer des seeders avec quelques données de test (convoyeurs, voyageurs, voyages)
- [ ] Vérifier que `php artisan migrate:fresh --seed` fonctionne

#### Livrable
`database/migrations/`, `database/seeders/`, `app/Models/`

#### Référence
Cahier des charges : §4.3 (code source)

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/souleyemane.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-08 – Cahier des spécifications fonctionnelles

**Responsable(s) :** Benimianz · **Estimation :** 4 h · **Dépend de :** aucune

#### Objectif
Chaque fonctionnalité du CDC est décrite précisément, avec ses règles et ses cas d'erreur.

#### À faire
- [ ] Reprendre chaque fonctionnalité du CDC (§9) : CONV-00 à CONV-07 et VOY-00 à VOY-08
- [ ] Pour chacune : acteur, description, règles de gestion, cas d'erreur
- [ ] Lister les questions à poser au professeur (montant des pénalités, prix d'une place, rôle de l'administrateur…)
- [ ] Faire relire par Babacar

#### Livrable
`docs/specifications/` : cahier des spécifications fonctionnelles (.md ou .pdf)

#### Référence
Cahier des charges : §4.2, §4.3, §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/benimianz.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-09 – Diagramme de cas d'utilisation

**Responsable(s) :** Benimianz · **Estimation :** 3 h · **Dépend de :** aucune

#### Objectif
On voit d'un coup d'œil qui fait quoi sur la plateforme.

#### À faire
- [ ] Acteurs : convoyeur, voyageur, administrateur
- [ ] Un cas d'utilisation par fonctionnalité du CDC, avec son code (CONV-xx, VOY-xx)
- [ ] Déposer l'image et le fichier source

#### Livrable
`docs/specifications/cas-utilisation` (image + fichier source)

#### Référence
Cahier des charges : §4.3 (spécifications UML), §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/benimianz.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-10 – Diagrammes de séquence des fonctionnalités clés

**Responsable(s) :** Babacar Ba · **Estimation :** 3 h · **Dépend de :** E2-05 (Fusion UML et base de données : diagramme de classes)

#### Objectif
Les échanges les plus complexes sont décrits avant d'être codés.

#### À faire
- [ ] Réserver un voyage (VOY-03)
- [ ] Accepter ou rejeter une réservation (CONV-05)
- [ ] Recharger sa wallet (VOY-01)
- [ ] Déposer les images et les fichiers sources

#### Livrable
`docs/conception/sequences/` (images + fichiers sources)

#### Référence
Cahier des charges : §4.3 (conception UML), §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/babacar.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-11 – Maquettes du parcours voyageur

**Responsable(s) :** Abdoulaye Ndiaye · **Estimation :** 4 h · **Dépend de :** aucune

#### Objectif
Tous les écrans du voyageur sont dessinés et validés avant le code.

#### À faire
- [ ] Écrans : inscription (VOY-00), connexion, recherche et résultats (VOY-02), réservation (VOY-03), wallet (VOY-01), mes réservations (VOY-07), historique (VOY-06)
- [ ] Faire valider les maquettes par l'équipe
- [ ] Exporter les maquettes en images (PNG ou PDF)

#### Livrable
`docs/prototype/voyageur/`

#### Référence
Cahier des charges : §4.3, §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/abdoulaye.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-12 – Maquettes du parcours convoyeur

**Responsable(s) :** Sérigne Mbaye Diouf · **Estimation :** 4 h · **Dépend de :** aucune

#### Objectif
Tous les écrans du convoyeur sont dessinés et validés avant le code.

#### À faire
- [ ] Écrans : inscription (CONV-00), connexion, planifier un voyage (CONV-01), mes voyages avec démarrer, terminer et annuler (CONV-02 à CONV-04), réservations reçues (CONV-05)
- [ ] Faire valider les maquettes par l'équipe
- [ ] Exporter les maquettes en images (PNG ou PDF)

#### Livrable
`docs/prototype/convoyeur/`

#### Référence
Cahier des charges : §4.3, §9

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/serigne.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description

### E2-13 – Gabarit commun des pages (Blade)

**Responsable(s) :** Abdoulaye Ndiaye, Sérigne Mbaye Diouf · **Estimation :** 4 h · **Dépend de :** E2-11 (Maquettes du parcours voyageur), E2-12 (Maquettes du parcours convoyeur)

#### Objectif
Toutes les futures pages partagent le même en-tête, le même menu et le même style.

#### À faire
- [ ] Créer le gabarit `resources/views/layouts/app.blade.php` (en-tête, menu, pied de page)
- [ ] Abdoulaye : page d'accueil et menu du voyageur
- [ ] Sérigne : pages de connexion et d'inscription (affichage seulement) et menu du convoyeur
- [ ] Respecter les maquettes validées

#### Livrable
`resources/views/`

#### Référence
Cahier des charges : §4.3 (code source)

#### Pour terminer la tâche
- [ ] Branche créée depuis cette issue (bouton **Create a branch**, à droite)
- [ ] Journal de suivi mis à jour : `docs/suivi/journaux/abdoulaye.md`, `docs/suivi/journaux/serigne.md`
- [ ] Pull Request ouverte vers `main`, avec `Closes #<numéro de cette issue>` dans la description
