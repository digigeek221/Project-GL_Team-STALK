# Sprint 0 – Fonctionnalités P0

> **Mise à jour du 8 décembre 2026 :** les réponses du client changent plusieurs règles (prix calculé selon la distance, pénalités, paiement gardé par la plateforme jusqu'à la fin du voyage…). Chaque issue GitHub a reçu une section « Mise à jour : réponses du client » : **c'est l'issue qui fait foi**, pas le détail ci-dessous. Résumé des règles : [docs/cahier-des-charges](../cahier-des-charges/README.md#réponses-du-client-7-décembre-2026).

Toutes les fonctionnalités P0 du cahier des charges : le CDC exige qu'elles soient livrées à 100 % et que 100 % de leurs tests réussissent (§8). Chacun garde un domaine proche de son rôle.

Le Sprint 0 commence quand la base commune (étape 3) est fusionnée. Mouhamed relit et fusionne les Pull Requests et tient la feuille de suivi.

**10 tâches · environ 43 heures.** Chaque tâche est une issue GitHub ; tout le détail est dans l'issue.

## Vue d'ensemble

| Code | Tâche | Responsable | Estimation | Dépend de |
| --- | --- | --- | --- | --- |
| [S0-01](https://github.com/digigeek221/Project-GL_Team-STALK/issues/20) | CONV-00 Inscription du convoyeur | Souleyemane Ndeye Coura Ba | 4 h | – |
| [S0-02](https://github.com/digigeek221/Project-GL_Team-STALK/issues/21) | VOY-00 Inscription du voyageur | Souleyemane Ndeye Coura Ba | 3 h | S0-01 |
| [S0-03](https://github.com/digigeek221/Project-GL_Team-STALK/issues/22) | CONV-01 Planifier un voyage | Benimianz | 5 h | – |
| [S0-04](https://github.com/digigeek221/Project-GL_Team-STALK/issues/23) | CONV-04 Annuler un voyage planifié | Benimianz | 4 h | S0-03 |
| [S0-05](https://github.com/digigeek221/Project-GL_Team-STALK/issues/24) | CONV-02 et CONV-03 Démarrer et terminer un voyage | Babacar Ba | 4 h | S0-03 |
| [S0-06](https://github.com/digigeek221/Project-GL_Team-STALK/issues/25) | CONV-05 Accepter ou rejeter une réservation | Babacar Ba | 5 h | S0-03 |
| [S0-07](https://github.com/digigeek221/Project-GL_Team-STALK/issues/26) | VOY-01 Recharger sa wallet | Abdoulaye Ndiaye | 4 h | – |
| [S0-08](https://github.com/digigeek221/Project-GL_Team-STALK/issues/27) | VOY-02 Rechercher une destination | Abdoulaye Ndiaye | 5 h | – |
| [S0-09](https://github.com/digigeek221/Project-GL_Team-STALK/issues/28) | VOY-03 Réserver un voyage | Sérigne Mbaye Diouf | 5 h | S0-08 |
| [S0-10](https://github.com/digigeek221/Project-GL_Team-STALK/issues/29) | VOY-04 Annuler une réservation confirmée | Sérigne Mbaye Diouf | 4 h | S0-09 |

## Par membre

- **Mouhamed Dione** : relecture et fusion des Pull Requests, feuille de suivi
- **Souleyemane Ndeye Coura Ba** (7 h) : S0-01 CONV-00 Inscription du convoyeur · S0-02 VOY-00 Inscription du voyageur
- **Benimianz** (9 h) : S0-03 CONV-01 Planifier un voyage · S0-04 CONV-04 Annuler un voyage planifié
- **Babacar Ba** (9 h) : S0-05 CONV-02 et CONV-03 Démarrer et terminer un voyage · S0-06 CONV-05 Accepter ou rejeter une réservation
- **Abdoulaye Ndiaye** (9 h) : S0-07 VOY-01 Recharger sa wallet · S0-08 VOY-02 Rechercher une destination
- **Sérigne Mbaye Diouf** (9 h) : S0-09 VOY-03 Réserver un voyage · S0-10 VOY-04 Annuler une réservation confirmée

## Détail des tâches

### S0-01 – CONV-00 Inscription du convoyeur

**Responsable :** Souleyemane Ndeye Coura Ba · **Estimation :** 4 h · **Cahier des charges :** CONV-00 (§9)
**Dépend de :** la base commune (étape 3) fusionnée

#### Objectif
Un convoyeur peut créer son compte (login et mot de passe) avec toutes les informations demandées par le CDC.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `guest` : `GET /inscription/convoyeur` (nom `inscription.convoyeur`) et `POST /inscription/convoyeur` (nom `inscription.convoyeur.store`).
2. `php artisan make:controller InscriptionConvoyeurController` avec `create()` (affiche le formulaire) et `store()` (enregistre).
3. `php artisan make:request InscriptionConvoyeurRequest`. Règles : prénom, nom et adresse obligatoires ; date de naissance = date passée ; téléphone obligatoire et unique ; login unique ; mot de passe d'au moins 8 caractères avec confirmation ; marque de la voiture obligatoire ; nombre de places = entier d'au moins 1 ; climatisée = oui ou non. Messages d'erreur en français.
4. Dans `store()`, dans un `DB::transaction` : crée l'utilisateur avec `role = convoyeur` et sa voiture, mot de passe haché (`Hash::make` ou cast `hashed` du modèle). Ensuite `Auth::login($user)` et redirection vers `convoyeur.accueil` avec un message de bienvenue.
5. Page `resources/views/inscription/convoyeur.blade.php` d'après la maquette, dans le cadre commun. En cas d'erreur, garde les valeurs saisies avec `old('...')`.
6. Remplace les liens `#` « S'inscrire » du menu et de l'accueil par ta route.
7. Écris un test dans `tests/Feature/InscriptionConvoyeurTest.php` pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Formulaire complet → compte créé, convoyeur connecté et dans son espace
- [ ] Téléphone manquant → refus avec un message en français
- [ ] Login ou téléphone déjà utilisé → refus
- [ ] Nombre de places à 0 → refus
- [ ] Le mot de passe n'apparaît pas en clair dans phpMyAdmin

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/souleyemane.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-02 – VOY-00 Inscription du voyageur

**Responsable :** Souleyemane Ndeye Coura Ba · **Estimation :** 3 h · **Cahier des charges :** VOY-00 (§9)
**Dépend de :** #20 (S0-01) · la base commune (étape 3) fusionnée

Reprends ce que tu as fait pour CONV-00 : c'est presque la même chose.

#### Objectif
Un voyageur peut créer son compte (login et mot de passe) avec les informations demandées par le CDC, et il a une wallet vide.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `guest` : `GET /inscription/voyageur` (nom `inscription.voyageur`) et `POST /inscription/voyageur` (nom `inscription.voyageur.store`).
2. `php artisan make:controller InscriptionVoyageurController` avec `create()` et `store()`.
3. `php artisan make:request InscriptionVoyageurRequest`. Règles : prénom, nom et adresse obligatoires ; date de naissance = date passée ; téléphone obligatoire et unique ; login unique ; mot de passe d'au moins 8 caractères avec confirmation. Messages d'erreur en français.
4. Dans `store()`, dans un `DB::transaction` : crée l'utilisateur avec `role = voyageur` et sa wallet avec un solde de 0. Ensuite `Auth::login($user)` et redirection vers `voyageur.accueil`.
5. Page `resources/views/inscription/voyageur.blade.php` d'après la maquette, dans le cadre commun, avec `old('...')`.
6. Remplace le lien `#` « S'inscrire comme voyageur » par ta route.
7. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Formulaire complet → compte créé, wallet à 0 F, voyageur connecté et dans son espace
- [ ] Un champ obligatoire manquant → refus avec un message en français
- [ ] Login ou téléphone déjà utilisé → refus
- [ ] Le mot de passe n'apparaît pas en clair dans phpMyAdmin

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/souleyemane.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-03 – CONV-01 Planifier un voyage

**Responsable :** Benimianz · **Estimation :** 5 h · **Cahier des charges :** CONV-01 (§9)
**Dépend de :** la base commune (étape 3) fusionnée

#### Objectif
Un convoyeur publie un voyage au départ de Thiès : destination, date, heure, péage ou route nationale.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `convoyeur` : `GET /convoyeur/voyages` (nom `convoyeur.voyages.index`, la page « Mes voyages »), `GET /convoyeur/voyages/creer` (nom `convoyeur.voyages.create`) et `POST /convoyeur/voyages` (nom `convoyeur.voyages.store`).
2. `php artisan make:controller Convoyeur/VoyageController` avec `index()`, `create()` et `store()`.
3. `php artisan make:request PlanifierVoyageRequest`. Règles : destination obligatoire et différente de Thiès ; date et heure obligatoires et dans le futur ; péage ou route nationale obligatoire ; prix de la place = entier supérieur à 0.
4. Dans `store()` : crée le voyage du convoyeur connecté (`$request->user()->voyages()->create([...])`), départ Thiès, état `planifie`. Redirection vers « Mes voyages » avec un message.
5. Formulaire `resources/views/convoyeur/voyages/create.blade.php` d'après la maquette, avec la liste des villes de destination dans un menu déroulant.
6. Page « Mes voyages » `resources/views/convoyeur/voyages/index.blade.php` : les voyages du convoyeur, du plus proche au plus lointain, avec destination, date, heure, péage, places restantes (`placesRestantes()`) et état. **Prévois une colonne « Actions » vide** : tu y ajouteras « Annuler » (S0-04) et Babacar « Démarrer » et « Terminer » (S0-05).
7. Remplace les liens `#` « Planifier un voyage » et « Mes voyages » du menu et de l'espace convoyeur.
8. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Voyage valide → visible dans « Mes voyages », départ Thiès, état planifié
- [ ] Date passée → refus
- [ ] Destination manquante ou égale à Thiès → refus
- [ ] Un convoyeur ne voit que ses propres voyages
- [ ] Un voyageur qui ouvre la page → erreur 403

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/benimianz.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-04 – CONV-04 Annuler un voyage planifié

**Responsable :** Benimianz · **Estimation :** 4 h · **Cahier des charges :** CONV-04 (§9)
**Dépend de :** #22 (S0-03) · la base commune (étape 3) fusionnée

#### Objectif
Un convoyeur peut annuler un voyage planifié, avec une pénalité pour limiter les annulations abusives.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Route `POST /convoyeur/voyages/{voyage}/annuler` (nom `convoyeur.voyages.annuler`) et méthode `annuler()` dans `Convoyeur/VoyageController`.
2. Dans `annuler()`, vérifie que le voyage appartient au convoyeur connecté (sinon `abort(403)`) et qu'il est à l'état `planifie` (sinon retour avec un message d'erreur).
3. Dans un `DB::transaction` : passe le voyage à `annule` et enregistre la pénalité (montant : `config('covoiturage.penalite_annulation_convoyeur')`, créé par Mouhamed), selon votre schéma.
4. Les réservations de ce voyage : le CDC ne dit pas ce qu'elles deviennent (annulées ? remboursées ?). Applique ce que disent vos spécifications validées ; sinon, demande au chef de projet avant de coder.
5. Bouton « Annuler » dans la colonne Actions de « Mes voyages », seulement pour les voyages planifiés, avec une confirmation : `onclick="return confirm('Annuler ce voyage ?')"`.
6. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Voyage planifié → annulé, pénalité enregistrée, message de confirmation
- [ ] Voyage en cours ou terminé → refus
- [ ] Voyage d'un autre convoyeur → erreur 403
- [ ] Le bouton n'apparaît que pour les voyages planifiés

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/benimianz.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-05 – CONV-02 et CONV-03 Démarrer et terminer un voyage

**Responsable :** Babacar Ba · **Estimation :** 4 h · **Cahier des charges :** CONV-02 et CONV-03 (§9)
**Dépend de :** #22 (S0-03) · la base commune (étape 3) fusionnée

#### Objectif
Le convoyeur démarre son voyage à l'heure prévue, puis indique sa fin sur la plateforme.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `convoyeur` : `POST /convoyeur/voyages/{voyage}/demarrer` (nom `convoyeur.voyages.demarrer`) et `POST /convoyeur/voyages/{voyage}/terminer` (nom `convoyeur.voyages.terminer`). Contrôleur : `php artisan make:controller Convoyeur/EtatVoyageController` avec `demarrer()` et `terminer()`.
2. Démarrer : le voyage appartient au convoyeur connecté (sinon `abort(403)`), il est `planifie`, et la date et l'heure de départ sont atteintes (`now() >= $voyage->date_heure_depart`). Le voyage passe alors à `en_cours`.
3. Terminer : le voyage appartient au convoyeur connecté et il est `en_cours`. Il passe alors à `termine`.
4. Boutons dans la colonne Actions de « Mes voyages » (page de Benimianz) : « Démarrer » seulement si le voyage est planifié et que l'heure est atteinte ; « Terminer » seulement s'il est en cours.
5. Pour essayer sans attendre : utilise le voyage des données de test dont l'heure est déjà passée. Dans les tests, `$this->travelTo(...)` change l'heure.
6. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Avant l'heure prévue → impossible de démarrer
- [ ] À l'heure prévue → le voyage passe en cours
- [ ] Voyage en cours → « Terminer » le passe à terminé
- [ ] Impossible de terminer un voyage qui est encore planifié
- [ ] Voyage d'un autre convoyeur → erreur 403

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/babacar.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-06 – CONV-05 Accepter ou rejeter une réservation

**Responsable :** Babacar Ba · **Estimation :** 5 h · **Cahier des charges :** CONV-05 (§9)
**Dépend de :** #22 (S0-03) · la base commune (étape 3) fusionnée

En attendant la fonctionnalité « Réserver » de Sérigne (S0-09), essaie avec les réservations « envoyée » des données de test (E3-06).

#### Objectif
Le convoyeur est prévenu des réservations sur ses voyages et peut les accepter ou les rejeter ; à l'acceptation, le prix est débité de la wallet du voyageur.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `convoyeur` : `GET /convoyeur/reservations` (nom `convoyeur.reservations.index`), `POST /convoyeur/reservations/{reservation}/accepter` (nom `convoyeur.reservations.accepter`) et `POST /convoyeur/reservations/{reservation}/rejeter` (nom `convoyeur.reservations.rejeter`). Contrôleur : `Convoyeur/ReservationController`.
2. Page « Réservations reçues » : les réservations `envoyee` sur les voyages du convoyeur, avec **nom, prénom et âge** du voyageur (âge : `$voyageur->date_naissance->age`), le voyage concerné et deux boutons, Accepter et Rejeter.
3. Notification : affiche le nombre de réservations en attente à côté de « Réservations reçues » dans le menu (une pastille). C'est la notification demandée par le CDC, en version simple.
4. Accepter, dans un `DB::transaction` : la réservation concerne un voyage du convoyeur (sinon `abort(403)`), elle est `envoyee`, il reste une place (`placesRestantes()`) et le solde du voyageur suffit. Alors : état `confirmee`, débit du prix de la place sur la wallet et une ligne dans l'historique des opérations. Si le solde ne suffit pas, le CDC ne dit rien : applique vos spécifications validées, sinon refuse avec un message et demande au chef de projet.
5. Rejeter : état `rejetee`, rien n'est débité.
6. Remplace le lien `#` « Réservations reçues » du menu et de l'espace convoyeur.
7. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Une réservation envoyée apparaît avec le nom, le prénom et l'âge du voyageur
- [ ] Accepter → réservation confirmée, wallet débitée du prix de la place
- [ ] Rejeter → réservation rejetée, la wallet ne bouge pas
- [ ] Voyage complet → impossible d'accepter
- [ ] Réservation sur le voyage d'un autre convoyeur → erreur 403

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/babacar.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-07 – VOY-01 Recharger sa wallet

**Responsable :** Abdoulaye Ndiaye · **Estimation :** 4 h · **Cahier des charges :** VOY-01 (§9)
**Dépend de :** la base commune (étape 3) fusionnée

#### Objectif
Le voyageur recharge sa wallet pour payer ses réservations. Le paiement est simulé, comme le demande le CDC.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `voyageur` : `GET /voyageur/wallet` (nom `voyageur.wallet`) et `POST /voyageur/wallet` (nom `voyageur.wallet.recharger`). Contrôleur : `Voyageur/WalletController` avec `show()` et `recharger()`.
2. Page « Ma wallet » : le solde actuel, un formulaire de recharge (montant et moyen : Wave, Orange Money ou carte, **simulé**) et l'historique des opérations (recharges, paiements, pénalités), de la plus récente à la plus ancienne.
3. Validation : montant entier strictement positif, moyen obligatoire.
4. Dans `recharger()`, dans un `DB::transaction` : ajoute le montant au solde et enregistre une opération de type `recharge`. **Aucun vrai paiement** n'est fait.
5. Remplace les liens `#` « Ma wallet » (menu, espace voyageur) et affiche le vrai solde dans l'espace voyageur.
6. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Recharger 5 000 F → solde augmenté de 5 000 F, opération visible dans l'historique
- [ ] Montant à 0, négatif ou vide → refus
- [ ] Un convoyeur qui ouvre la page → erreur 403
- [ ] Un voyageur ne voit que sa propre wallet

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/abdoulaye.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-08 – VOY-02 Rechercher une destination

**Responsable :** Abdoulaye Ndiaye · **Estimation :** 5 h · **Cahier des charges :** VOY-02 (§9)
**Dépend de :** la base commune (étape 3) fusionnée

#### Objectif
Le voyageur trouve un voyage disponible selon ses critères. Les voyages complets ne s'affichent jamais.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Route, dans le groupe `voyageur` : `GET /voyageur/recherche` (nom `voyageur.recherche`). Contrôleur : `Voyageur/RechercheController` avec `index()`.
2. Formulaire en haut de la page, tous les champs facultatifs : destination, date, heure à partir de, péage ou route nationale, voiture climatisée.
3. Requête : seulement les voyages `planifie` et dans le futur, qui respectent les critères remplis (utilise `->when()` d'Eloquent pour chaque critère), et **avec au moins une place restante**.
4. Résultats : destination, date et heure, prénom du convoyeur, voiture (marque, climatisation), péage ou route nationale, prix, places restantes, et un bouton « Réserver » (il enverra vers la route de Sérigne `voyageur.reservations.store` ; en attendant, laisse-le désactivé).
5. Aucun résultat → un message clair : « Aucun voyage ne correspond à votre recherche ».
6. Remplace le lien `#` « Rechercher un voyage ».
7. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Un voyage planifié qui correspond aux critères apparaît
- [ ] Un voyage complet n'apparaît jamais
- [ ] Les voyages annulés, en cours, terminés ou déjà passés n'apparaissent pas
- [ ] Le filtre « climatisée » ne garde que les voitures climatisées
- [ ] Sans aucun critère → tous les voyages disponibles s'affichent

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/abdoulaye.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-09 – VOY-03 Réserver un voyage

**Responsable :** Sérigne Mbaye Diouf · **Estimation :** 5 h · **Cahier des charges :** VOY-03 (§9)
**Dépend de :** #27 (S0-08) · la base commune (étape 3) fusionnée

#### Objectif
Le voyageur réserve une place sur un voyage trouvé ; la réservation part au convoyeur, qui l'acceptera ou la rejettera.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Route, dans le groupe `voyageur` : `POST /voyageur/voyages/{voyage}/reserver` (nom `voyageur.reservations.store`). Contrôleur : `Voyageur/ReservationController` avec `store()`.
2. Vérifications : le voyage est `planifie` et dans le futur ; il reste au moins une place (`placesRestantes()`) ; le voyageur n'a pas déjà une réservation en cours sur ce voyage (à confirmer avec vos spécifications).
3. Crée la réservation à l'état `envoyee`. **Rien n'est débité maintenant** : le débit se fait quand le convoyeur accepte (CONV-05, Babacar).
4. Redirection avec le message « Réservation envoyée au convoyeur ».
5. Bouton « Réserver » sur les résultats de recherche (page d'Abdoulaye) : un formulaire POST vers ta route, avec `@csrf`. Mettez-vous d'accord, Abdoulaye et toi.
6. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Voyage avec des places → réservation créée à l'état envoyée
- [ ] Voyage complet → refus avec un message
- [ ] Visiteur non connecté → renvoyé vers la page de connexion
- [ ] Convoyeur connecté → erreur 403
- [ ] La wallet n'est pas débitée à ce moment-là

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/serigne.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### S0-10 – VOY-04 Annuler une réservation confirmée

**Responsable :** Sérigne Mbaye Diouf · **Estimation :** 4 h · **Cahier des charges :** VOY-04 (§9)
**Dépend de :** #28 (S0-09) · la base commune (étape 3) fusionnée

#### Objectif
Le voyageur peut annuler une réservation confirmée tant que le voyage n'a pas démarré, avec une pénalité débitée de sa wallet.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Routes, dans le groupe `voyageur` : `GET /voyageur/reservations` (nom `voyageur.reservations.index` : une liste simple de ses réservations avec leur état, qui sera enrichie au Sprint 1 avec VOY-07) et `POST /voyageur/reservations/{reservation}/annuler` (nom `voyageur.reservations.annuler`).
2. Vérifications : la réservation appartient au voyageur connecté (sinon `abort(403)`), elle est `confirmee` et son voyage est encore `planifie` (ni démarré, ni terminé).
3. Dans un `DB::transaction` : état `annulee`, pénalité débitée de la wallet (`config('covoiturage.penalite_annulation_voyageur')`) et opération enregistrée. La place redevient disponible automatiquement si `placesRestantes()` compte les réservations confirmées. Le remboursement du prix payé n'est pas prévu par le CDC : suis vos spécifications validées, sinon demande au chef de projet.
4. Bouton « Annuler » à côté des réservations confirmées dont le voyage est planifié, avec une confirmation.
5. Remplace le lien `#` « Mes réservations ».
6. Écris un test pour chaque point de la liste « À vérifier ».

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Réservation confirmée et voyage planifié → annulée, pénalité débitée, une place se libère
- [ ] Voyage en cours ou terminé → refus
- [ ] Réservation d'un autre voyageur → erreur 403
- [ ] Réservation seulement envoyée → pas de bouton « Annuler » (le CDC parle de réservation confirmée)

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/serigne.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne
