# Étape 3 – Base commune du code

Avant que chacun code ses fonctionnalités, on construit **une seule fois, pour tout le monde**, ce que toutes les fonctionnalités utilisent : les tables de la base, la connexion et les rôles, le cadre des pages et les données de test. Sinon chacun crée sa propre version dans son coin et plus rien ne marche ensemble au moment de fusionner.

Les six membres commencent **en même temps**. Seule priorité : les tables de Souleyemane (E3-01) sont fusionnées en premier, car tout le reste les utilise. Quand toute l'étape est fusionnée, chacun fait `git pull` puis `php artisan migrate:fresh --seed`, et le Sprint 0 commence.

**6 tâches · environ 28 heures.** Chaque tâche est une issue GitHub ; tout le détail est dans l'issue.

## Vue d'ensemble

| Code | Tâche | Responsable | Estimation | Dépend de |
| --- | --- | --- | --- | --- |
| [E3-01](https://github.com/digigeek221/Project-GL_Team-STALK/issues/14) | Créer les tables de la base (migrations et modèles) | Souleyemane Ndeye Coura Ba | 6 h | – |
| [E3-02](https://github.com/digigeek221/Project-GL_Team-STALK/issues/15) | Connexion, déconnexion et rôles | Mouhamed Dione | 6 h | E3-01 |
| [E3-03](https://github.com/digigeek221/Project-GL_Team-STALK/issues/16) | Gabarit commun des pages (le cadre du site) | Abdoulaye Ndiaye | 4 h | – |
| [E3-04](https://github.com/digigeek221/Project-GL_Team-STALK/issues/17) | Page d'accueil et espaces convoyeur et voyageur | Sérigne Mbaye Diouf | 4 h | E3-02, E3-03 |
| [E3-05](https://github.com/digigeek221/Project-GL_Team-STALK/issues/18) | Données de test côté convoyeur (factories et seeders) | Benimianz | 4 h | E3-01 |
| [E3-06](https://github.com/digigeek221/Project-GL_Team-STALK/issues/19) | Données de test côté voyageur (factories et seeders) | Babacar Ba | 4 h | E3-01, E3-05 |

## Par membre

- **Mouhamed Dione** (6 h) : E3-02 Connexion, déconnexion et rôles
- **Souleyemane Ndeye Coura Ba** (6 h) : E3-01 Créer les tables de la base (migrations et modèles)
- **Benimianz** (4 h) : E3-05 Données de test côté convoyeur (factories et seeders)
- **Babacar Ba** (4 h) : E3-06 Données de test côté voyageur (factories et seeders)
- **Abdoulaye Ndiaye** (4 h) : E3-03 Gabarit commun des pages (le cadre du site)
- **Sérigne Mbaye Diouf** (4 h) : E3-04 Page d'accueil et espaces convoyeur et voyageur

## Détail des tâches

### E3-01 – Créer les tables de la base (migrations et modèles)

**Responsable :** Souleyemane Ndeye Coura Ba · **Estimation :** 6 h · **Cahier des charges :** §9 et votre schéma de base validé le 4 décembre
**Dépend de :** rien, tu peux commencer

**À fusionner en premier : toute l'équipe en a besoin.**

#### Objectif
Transformer le schéma de base validé le 4 décembre en code Laravel, pour que chaque membre obtienne exactement les mêmes tables sur son ordinateur avec `php artisan migrate`.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Dépose le schéma validé (MCD, MLD et export SQL de phpMyAdmin) dans `docs/base-de-donnees/`.
2. Dans phpMyAdmin (XAMPP), crée une base vide `covoiturage_thies`. Dans ton fichier `.env` : `DB_CONNECTION=mysql`, `DB_DATABASE=covoiturage_thies`, `DB_USERNAME=root`, `DB_PASSWORD=` (vide).
3. Table `users` : modifie directement `database/migrations/0001_01_01_000000_create_users_table.php` (c'est la seule exception à la règle « on ne modifie pas une migration fusionnée », car personne ne l'a encore utilisée). Remplace `name` par `prenom` et `nom`, et ajoute `date_naissance`, `telephone` (unique), `adresse` et `role` (`convoyeur`, `voyageur` ou `administrateur`). Le login est celui de votre schéma (email ou téléphone) : dis-le à Mouhamed, il en a besoin pour la connexion.
4. Mets à jour `app/Models/User.php` (`$fillable`, cast `date_naissance` en `date`), `database/factories/UserFactory.php` et `database/seeders/DatabaseSeeder.php` avec ces nouvelles colonnes, sinon `--seed` plantera.
5. Pour chaque autre table du schéma, crée le modèle et sa migration en une commande : `php artisan make:model Voiture -m` (idem pour `Voyage`, `Reservation`, `Wallet`, `Transaction`…). Remplis chaque migration avec les colonnes de votre schéma. Exemple (garde les noms de votre schéma) :
   ```php
   Schema::create('voyages', function (Blueprint $table) {
       $table->id();
       $table->foreignId('convoyeur_id')->constrained('users');
       $table->string('ville_depart')->default('Thiès');
       $table->string('ville_destination');
       $table->dateTime('date_heure_depart');
       $table->boolean('peage');                     // true = péage, false = route nationale
       $table->unsignedInteger('prix_place');
       $table->string('etat')->default('planifie');  // planifie, en_cours, termine, annule
       $table->timestamps();
   });
   ```
6. Le CDC ne fixe pas le prix d'une place : si votre schéma n'a pas de colonne pour le prix, ajoute `prix_place` dans `voyages` et préviens le chef de projet.
7. Dans chaque modèle : `$fillable`, les `casts` (dates, booléens) et les relations. Exemples : un convoyeur `hasMany` voyages ; un voyage `belongsTo` un convoyeur et `hasMany` réservations ; un voyageur `hasOne` wallet.
8. Dans le modèle `Voyage`, ajoute la méthode `placesRestantes()` : nombre de places de la voiture moins le nombre de réservations **confirmées**. La recherche, la réservation et l'acceptation l'utiliseront.
9. Lance `php artisan migrate:fresh` et vérifie dans phpMyAdmin que les tables et les colonnes sont celles du schéma.
10. Si tes noms diffèrent de ceux du tableau « Noms communs » d'`AGENTS.md`, mets ce tableau à jour dans ta Pull Request : toute l'équipe s'en sert.
11. Ouvre ta Pull Request **le plus tôt possible** et préviens l'équipe sur Discord dès qu'elle est fusionnée.

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] `php artisan migrate:fresh` fonctionne sans erreur sur une base vide
- [ ] Toutes les tables et colonnes du schéma validé existent (vérifié dans phpMyAdmin)
- [ ] Chaque lien entre deux tables a sa clé étrangère
- [ ] `php artisan migrate:fresh --seed` ne plante pas
- [ ] `php artisan test` passe

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/souleyemane.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### E3-02 – Connexion, déconnexion et rôles

**Responsable :** Mouhamed Dione · **Estimation :** 6 h · **Cahier des charges :** CONV-00 et VOY-00 (§9) : accès par login et mot de passe
**Dépend de :** #14 (E3-01)

Tu peux commencer la connexion tout de suite ; les rôles ont besoin de la colonne `role` d'E3-01.

#### Objectif
Un convoyeur et un voyageur peuvent se connecter et se déconnecter, et chacun n'accède qu'à son propre espace.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Prépare les routes dans `routes/web.php`. Le nom `login` est important : Laravel y envoie automatiquement les visiteurs non connectés. Les commentaires montrent à chacun où ajouter ses routes (moins de conflits Git).
   ```php
   Route::middleware('guest')->group(function () {
       Route::get('/connexion', [ConnexionController::class, 'create'])->name('login');
       Route::post('/connexion', [ConnexionController::class, 'store'])->name('connexion');
       // CONV-00, VOY-00 (inscriptions) : Souleyemane
   });
   Route::post('/deconnexion', [ConnexionController::class, 'destroy'])->middleware('auth')->name('logout');

   Route::middleware(['auth', 'role:convoyeur'])->prefix('convoyeur')->name('convoyeur.')->group(function () {
       Route::view('/', 'convoyeur.accueil')->name('accueil');
       // CONV-01, CONV-04 : Benimianz — CONV-02, CONV-03, CONV-05 : Babacar
   });
   Route::middleware(['auth', 'role:voyageur'])->prefix('voyageur')->name('voyageur.')->group(function () {
       Route::view('/', 'voyageur.accueil')->name('accueil');
       // VOY-01, VOY-02 : Abdoulaye — VOY-03, VOY-04 : Sérigne
   });
   ```
2. `php artisan make:controller Auth/ConnexionController` avec trois méthodes : `create()` affiche la page `auth.connexion` ; `store()` valide le login et le mot de passe, appelle `Auth::attempt([...])`, puis `$request->session()->regenerate()` et redirige vers `convoyeur.accueil` ou `voyageur.accueil` selon le `role` (sinon retour au formulaire avec l'erreur « Identifiants incorrects ») ; `destroy()` appelle `Auth::logout()`, `$request->session()->invalidate()`, `$request->session()->regenerateToken()` et redirige vers `/`.
3. Middleware des rôles : `php artisan make:middleware VerifierRole`. Dans `handle()`, si `$request->user()->role !== $role`, fais `abort(403)`. Déclare-le dans `bootstrap/app.php` :
   ```php
   ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias(['role' => \App\Http\Middleware\VerifierRole::class]);
   })
   ```
4. Page `resources/views/auth/connexion.blade.php` : login, mot de passe, bouton « Se connecter », erreurs (`@error`), liens « S'inscrire comme convoyeur / voyageur ». Elle utilise le cadre commun (`@extends('layouts.app')`) dès qu'Abdoulaye l'a fusionné (E3-03).
5. Crée deux pages provisoires, `resources/views/convoyeur/accueil.blade.php` et `resources/views/voyageur/accueil.blade.php`, avec juste un titre. Sérigne les remplira (E3-04).
6. Bouton « Se déconnecter » : un formulaire POST vers `route('logout')` avec `@csrf`. Donne le code à Abdoulaye pour le menu.
7. Crée `config/covoiturage.php` avec les montants que le CDC ne fixe pas encore : `penalite_annulation_convoyeur` et `penalite_annulation_voyageur`, avec une valeur provisoire (par exemple 1 000 F) en attendant la réponse du professeur. Les autres les liront avec `config('covoiturage.penalite_annulation_voyageur')`.
8. Écris les tests dans `tests/Feature/ConnexionTest.php` (avec `use RefreshDatabase;`). Ce modèle servira d'exemple à toute l'équipe :
   ```php
   public function test_un_voyageur_ne_peut_pas_ouvrir_l_espace_convoyeur(): void
   {
       $voyageur = User::factory()->create(['role' => 'voyageur']);

       $this->actingAs($voyageur)->get('/convoyeur')->assertForbidden();
   }
   ```

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Bons identifiants → on arrive dans son espace (convoyeur ou voyageur)
- [ ] Mauvais mot de passe → message d'erreur, on reste sur la page de connexion
- [ ] Après la déconnexion → retour à l'accueil, les espaces ne sont plus accessibles
- [ ] Un voyageur qui ouvre `/convoyeur` → erreur 403 (et l'inverse)
- [ ] Un visiteur non connecté qui ouvre `/voyageur` → renvoyé vers la page de connexion

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/mouhamed.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### E3-03 – Gabarit commun des pages (le cadre du site)

**Responsable :** Abdoulaye Ndiaye · **Estimation :** 4 h · **Cahier des charges :** §4.3 (code source) et vos maquettes validées le 4 décembre
**Dépend de :** rien, tu peux commencer

#### Objectif
Toutes les pages du site ont le même en-tête, le même menu, le même pied de page et le même style, d'après les maquettes validées.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Dépose les maquettes validées du parcours voyageur dans `docs/prototype/voyageur/`.
2. Crée `resources/views/layouts/app.blade.php` : le `<head>` avec `@vite(['resources/css/app.css', 'resources/js/app.js'])` et un `<title>`, l'en-tête (logo, nom de la plateforme), le menu (`@include('partials.menu')`), la zone des messages, le contenu de la page (`@yield('contenu')`) et le pied de page.
3. Crée `resources/views/partials/menu.blade.php`. Le menu change selon qui est connecté : visiteur (`@guest`) → Accueil, Se connecter, S'inscrire ; convoyeur → Mon espace, Planifier un voyage, Mes voyages, Réservations reçues, Se déconnecter ; voyageur → Mon espace, Rechercher un voyage, Mes réservations, Ma wallet, Se déconnecter. Pour les pages qui n'existent pas encore, mets `href="#"` : chacun remplacera le lien par sa route au Sprint 0. Pour « Se déconnecter », reprends le formulaire de Mouhamed (E3-02).
4. Ajoute dans le gabarit la zone des messages, que toute l'équipe utilisera :
   ```blade
   @if (session('succes'))
       <div class="...">{{ session('succes') }}</div>
   @endif
   @if (session('erreur'))
       <div class="...">{{ session('erreur') }}</div>
   @endif
   ```
5. Un contrôleur affichera un message avec `return redirect()->route('...')->with('succes', 'Voyage planifié.');`
6. Mets les couleurs et les polices des maquettes dans `resources/css/app.css` (Tailwind).
7. Vérifie le rendu avec `npm run dev` et `php artisan serve`, sur ordinateur et en largeur de téléphone.
8. Ajoute dans `docs/prototype/README.md` comment une page utilise le cadre :
   ```blade
   @extends('layouts.app')

   @section('contenu')
       ... le contenu de la page ...
   @endsection
   ```

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] Une page avec `@extends('layouts.app')` affiche l'en-tête, le menu et le pied de page
- [ ] Le menu est différent pour un visiteur, un convoyeur et un voyageur
- [ ] Un message envoyé avec `->with('succes', '...')` s'affiche en haut de la page
- [ ] L'affichage reste lisible en largeur de téléphone
- [ ] `npm run build` fonctionne sans erreur

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/abdoulaye.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### E3-04 – Page d'accueil et espaces convoyeur et voyageur

**Responsable :** Sérigne Mbaye Diouf · **Estimation :** 4 h · **Cahier des charges :** §4.3 (code source) et vos maquettes validées le 4 décembre
**Dépend de :** #15 (E3-02), #16 (E3-03)

Tu peux préparer le contenu tout de suite ; le branchement final attend le cadre (E3-03) et les routes (E3-02).

#### Objectif
Le visiteur comprend la plateforme dès l'accueil, et chaque utilisateur connecté arrive sur un espace clair qui mène à ses fonctionnalités.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Dépose les maquettes validées du parcours convoyeur dans `docs/prototype/convoyeur/`.
2. Page d'accueil : crée `resources/views/accueil.blade.php` dans le cadre commun et, dans `routes/web.php`, remplace la route `/` par `Route::view('/', 'accueil')->name('accueil');`. Contenu : présentation (covoiturage au départ de Thiès), boutons « Je suis convoyeur : m'inscrire », « Je suis voyageur : m'inscrire », « Se connecter ». Supprime ensuite `resources/views/welcome.blade.php`.
3. Espace convoyeur : remplis `resources/views/convoyeur/accueil.blade.php` (page provisoire créée par Mouhamed) avec « Bonjour {{ auth()->user()->prenom }} » et trois cartes : Planifier un voyage, Mes voyages, Réservations reçues (liens `#` pour l'instant).
4. Espace voyageur : remplis `resources/views/voyageur/accueil.blade.php` avec le bonjour, le solde de la wallet (« 0 F » provisoire si la relation n'existe pas encore) et trois cartes : Rechercher un voyage, Mes réservations, Ma wallet.
5. Respecte les maquettes validées et le cadre commun d'Abdoulaye.
6. Vérifie avec les comptes de démonstration (créés par Benimianz et Babacar, E3-05 et E3-06).

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] `/` affiche l'accueil avec les trois boutons
- [ ] Un convoyeur connecté voit son espace avec son prénom
- [ ] Un voyageur connecté voit son espace avec son prénom
- [ ] Les trois pages utilisent le cadre commun
- [ ] `php artisan test` passe (le test d'exemple vérifie que `/` répond)

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/serigne.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### E3-05 – Données de test côté convoyeur (factories et seeders)

**Responsable :** Benimianz · **Estimation :** 4 h · **Cahier des charges :** §4.3 (cas et rapports de test)
**Dépend de :** #14 (E3-01)

#### Objectif
Toute l'équipe a dans sa base les mêmes faux convoyeurs, voitures et voyages pour essayer le site, et des factories pour écrire les tests.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Dépose les spécifications validées et le diagramme de cas d'utilisation dans `docs/specifications/`.
2. Dans `database/factories/UserFactory.php`, ajoute deux états, `convoyeur()` et `voyageur()`. Toute l'équipe les utilisera dans ses tests : `User::factory()->convoyeur()->create()`.
   ```php
   public function convoyeur(): static
   {
       return $this->state(fn () => ['role' => 'convoyeur']);
   }
   ```
3. Crée les factories `php artisan make:factory VoitureFactory` et `php artisan make:factory VoyageFactory` : destination au hasard parmi Dakar, Saint-Louis, Touba, Mbour, Kaolack et Ziguinchor, date dans le futur, péage oui ou non.
4. Crée `php artisan make:seeder ConvoyeurSeeder` : 5 convoyeurs avec leur voiture, dont un compte de démonstration fixe (par exemple `convoyeur@test.sn`, mot de passe `password`), et une dizaine de voyages qui couvrent **tous les cas** : planifiés dans le futur, un planifié dont l'heure est déjà passée (pour essayer « Démarrer »), un en cours, un terminé, un annulé, avec et sans péage, voiture climatisée ou non, et une voiture de 2 places (Babacar la remplira pour avoir un voyage complet).
5. Appelle `ConvoyeurSeeder` dans `database/seeders/DatabaseSeeder.php`.
6. Crée `docs/base-de-donnees/donnees-de-test.md` avec la liste des comptes de démonstration (Babacar la complétera).
7. Vérifie avec `php artisan migrate:fresh --seed`, puis dans phpMyAdmin.

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] `php artisan migrate:fresh --seed` fonctionne sans erreur
- [ ] Les données apparaissent dans phpMyAdmin
- [ ] Il existe au moins un voyage dans chaque état : planifié, en cours, terminé, annulé
- [ ] `User::factory()->convoyeur()->create()` fonctionne dans un test
- [ ] Aucune vraie donnée personnelle (noms et numéros inventés)

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/benimianz.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne

### E3-06 – Données de test côté voyageur (factories et seeders)

**Responsable :** Babacar Ba · **Estimation :** 4 h · **Cahier des charges :** §4.3 (cas et rapports de test)
**Dépend de :** #14 (E3-01), #18 (E3-05)

#### Objectif
Toute l'équipe a les mêmes faux voyageurs, wallets et réservations pour essayer les fonctionnalités du voyageur et l'acceptation des réservations.

#### Avant de commencer
1. Mets ton projet à jour : `git checkout main`, `git pull`, `composer install`, `php artisan migrate`.
2. Dans cette issue, clique sur **Create a branch** (colonne de droite), puis : `git fetch origin` et `git checkout <nom-de-la-branche>`.

#### Étapes
1. Dépose les diagrammes UML validés (classes, séquences) dans `docs/conception/`.
2. Crée les factories de la wallet et des réservations (`php artisan make:factory ReservationFactory`…), avec des états `envoyee()`, `confirmee()`, `rejetee()` et `annulee()`.
3. Crée `php artisan make:seeder VoyageurSeeder` : 5 voyageurs avec une wallet (soldes différents : 0 F, 5 000 F, 20 000 F…) et quelques recharges dans l'historique, dont un compte de démonstration fixe (par exemple `voyageur@test.sn`, mot de passe `password`).
4. Crée `php artisan make:seeder ReservationSeeder` (après la fusion d'E3-05, car il utilise les voyages) : des réservations dans chaque état, et assez de réservations confirmées sur le voyage de la voiture de 2 places pour qu'il soit **complet**.
5. Appelle tes seeders dans `DatabaseSeeder.php`, **après** `ConvoyeurSeeder`.
6. Complète `docs/base-de-donnees/donnees-de-test.md` avec les comptes voyageurs.

#### À vérifier avant de dire que c'est fini
Essaie chaque cas sur le site, puis écris un test automatique qui le vérifie.
- [ ] `php artisan migrate:fresh --seed` fonctionne sans erreur
- [ ] Il existe une réservation dans chaque état : envoyée, confirmée, rejetée, annulée
- [ ] Un voyage est complet (aucune place restante)
- [ ] Le voyageur de démonstration a une wallet avec un solde
- [ ] `Reservation::factory()->confirmee()->create()` fonctionne dans un test

#### Pour terminer
- [ ] `php artisan test` passe et tu as lancé `./vendor/bin/pint`
- [ ] Une ligne ajoutée dans ton journal : `docs/suivi/journaux/babacar.md`
- [ ] `git push`, puis Pull Request vers `main` avec `Closes #<numéro de cette issue>` ; Mouhamed relit et fusionne
