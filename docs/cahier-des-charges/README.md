# Résumé du cahier des charges

Source : *Cahier des charges pour le projet de développement d'une plateforme de covoiturage pour la ville de Thiès*, version brouillon 1 (SUP DE CO Dakar, cours de Projet Génie Logiciel). Le PDF complet est partagé par le chef de projet. Ce résumé ne remplace pas le CDC : en cas de doute, c'est le CDC qui fait foi.

## Ce qu'on construit

Une plateforme web qui met en relation des convoyeurs et des voyageurs pour des trajets **au départ de Thiès** vers une autre ville du Sénégal. Trois acteurs : **convoyeur**, **voyageur**, **administrateur**.

Contrainte (§6) : aucun budget. On utilise des logiciels open source et le matériel personnel ou celui de l'école.

## Vocabulaire (§5)

- **Convoyeur** : le conducteur qui propose de transporter des passagers sur un trajet qu'il fait lui-même, à la date et à l'heure qu'il a choisies.
- **Voyageur** : le passager qui demande une place.
- **Plateforme** : le site qui met en relation convoyeurs et voyageurs.
- **CDC** : cahier des charges.

## Priorités et critères d'acceptation (§7 et §8)

| Priorité | Niveau | À livrer | Pour que le logiciel soit accepté |
| --- | --- | --- | --- |
| P0 | Critique | Sprint 0 | 100 % livré et 100 % des tests d'acceptation réussis |
| P1 | Majeur | Sprint 1 (au plus tard sprint 2) | 100 % livré et plus de 50 % de réussite aux tests |
| P2 | Mineur | Sprint 2 | 75 % livré et plus de 50 % de réussite aux tests |
| P3 | Nice to have | Bonus | Points bonus |

## Fonctionnalités (§9)

| Code | Fonctionnalité | Priorité | Règles à respecter |
| --- | --- | --- | --- |
| CONV-00 | Inscription du convoyeur | P0 | Obligatoire avant toute action. Donne un login et un mot de passe. Infos minimum : prénom, nom, date de naissance, téléphone, adresse, marque de la voiture, nombre de places disponibles, voiture climatisée ou non. |
| CONV-01 | Planifier un voyage | P0 | Ville de destination, date et heure. Péage ou route nationale. |
| CONV-02 | Démarrer un voyage | P0 | Quand la date et l'heure prévues sont arrivées. Le voyage passe « en cours ». |
| CONV-03 | Terminer un voyage | P0 | Le convoyeur indique la fin du voyage sur la plateforme. |
| CONV-04 | Annuler un voyage planifié | P0 | Entraîne des pénalités financières calculées par le système, pour limiter les annulations abusives. |
| CONV-05 | Accepter ou rejeter une réservation | P0 | Le convoyeur reçoit une notification avec au minimum le nom, le prénom et l'âge du voyageur. |
| CONV-06 | Signaler un comportement inapproprié du voyageur | P1 | Pendant ou en fin de voyage : agression, fumer dans le véhicule, arrêt dans un endroit non autorisé… |
| CONV-07 | Statistiques du convoyeur | P2 | Nombre de voyages, kilométrage (semaine, mois, année), gain total, ville la plus visitée. |
| VOY-00 | Inscription du voyageur | P0 | Obligatoire avant toute action. Donne un login et un mot de passe. Infos minimum : prénom, nom, date de naissance, téléphone, adresse. |
| VOY-01 | Recharger sa wallet | P0 | Paiement **simulé** : pas de vraie connexion à Wave, Orange Money ou à une banque. |
| VOY-02 | Rechercher une destination | P0 | Critères : destination, date, heure, péage ou route nationale, voiture climatisée… Seuls les résultats qui correspondent aux critères. **Jamais de voyage complet.** |
| VOY-03 | Réserver un voyage | P0 | Seulement s'il reste une place. Le convoyeur confirme ou rejette. À la confirmation, la contribution est débitée de la wallet du voyageur. |
| VOY-04 | Annuler une réservation confirmée | P0 | Seulement si le voyage est encore planifié (ni démarré, ni terminé). Une pénalité est débitée de la wallet. |
| VOY-05 | Signaler un incident de voyage | P1 | Pendant ou en fin de voyage : panne, accident, conduite dangereuse, comportement du convoyeur, contrôle de police avec amende, conditions non respectées (retard, route nationale au lieu du péage, pas de climatisation…). |
| VOY-06 | Historique des voyages | P1 | Bouton « Mes voyages ». |
| VOY-07 | Mes réservations | P1 | Bouton « Mes réservations », avec l'état de chaque réservation : envoyée, confirmée, rejetée, annulée. |
| VOY-08 | Statistiques du voyageur | P2 | Nombre de voyages, kilométrage (semaine, mois, année), coût total, ville la plus visitée. |

## États à gérer

- **Voyage** : planifié → en cours → terminé, ou planifié → annulé.
- **Réservation** : envoyée → confirmée ou rejetée, puis confirmée → annulée.

## Réponses du client (7 décembre 2026)

Réponses de M. Fall au questionnaire de l'équipe DEV (fichier `Questions_client_equipe_DEV-reponses-client.docx`, partagé par le chef de projet). C'est le même client et le même cahier des charges : ces règles s'appliquent à notre projet. Le numéro entre parenthèses renvoie à la question. Les valeurs chiffrées sont dans `config/covoiturage.php`, et les calculs dans `App\Support\Tarif`.

| Sujet | Règle donnée par le client |
| --- | --- |
| Soutenance | Le 4 janvier 2027 (Q1). Une démonstration en local suffit (Q6). |
| Rapports | En Word ou en PDF, envoyés par e-mail au professeur, à la fréquence choisie par l'équipe ; le respect de cette fréquence est noté (Q2, Q3). |
| Méthode | Libre parmi celles du cours, mais une seule, appliquée jusqu'au bout (Q4). |
| Produit attendu | Un site web ; une application mobile serait un bonus (Q5). La version finale du CDC ajoutera des fonctionnalités, les P0 ne changent pas (Q8). |
| Comptes | Un convoyeur qui veut voyager crée un second compte, voyageur (Q10). Login au choix, mais unique (Q11). Pas d'âge minimum (Q12), pas de validation du convoyeur par un administrateur (Q14). |
| Convoyeur | Une seule voiture (Q13). Un lieu de départ permanent, indiqué à l'inscription (Q18). Une wallet où arrivent ses gains (Q24). |
| Prix d'une place | Calculé par la plateforme selon la distance depuis Thiès (Q15). Au moins 5 villes, avec une table fixe des distances (Q16, Q35). Pas d'étapes intermédiaires (Q17). |
| Voyage | Pas de modification : on annule et on en crée un nouveau (Q19). Démarrer avant l'heure prévue est interdit (Q20). |
| Annulation par le convoyeur | Pénalité de 500 F, débitée de sa wallet ; les voyageurs confirmés sont remboursés sans compensation. Un récidiviste voit sa note baisser et peut être suspendu (Q21, Q22). |
| Recharge de la wallet | Simulée : le voyageur indique seulement le montant. La plateforme peut offrir un montant de départ entre 500 et 5 000 F à chaque inscrit (Q23). |
| Paiement | À la confirmation, le prix est prélevé chez le voyageur et gardé par la plateforme ; il est versé au convoyeur à la fin du voyage (Q25). Commission : 20 % pour la plateforme, 80 % pour le convoyeur (Q26). |
| Réservation | Une seule place par réservation (Q27). Le solde doit couvrir le prix avant d'envoyer la demande, sinon la plateforme invite à recharger (Q28). Pas de délai de réponse pour le convoyeur (Q29). |
| Annulation par le voyageur | Coûte 20 % du prix du voyage, partagés 80 % pour le convoyeur et 20 % pour la plateforme (Q30). |
| Notifications | Dans l'application ; l'e-mail et le SMS viendront plus tard (Q31). Après la confirmation, chacun voit le téléphone de l'autre (Q32). |
| Administrateur | Il voit des statistiques générales : voyages par jour et par mois, villes les plus demandées, voyageurs transportés… (Q33). |
| Signalements | Ils font baisser la note : blâme, puis suspension temporaire, puis exclusion, selon des seuils (Q34). |

## Questions encore ouvertes

- **Tarif au kilomètre** : le client dit « selon la distance » sans donner de tarif. Valeur provisoire de 30 F/km dans `config/covoiturage.php`, à fixer par le chef de projet.
- **Pénalité du convoyeur si sa wallet ne suffit pas** : solde négatif autorisé, ou annulation refusée ?
- **Annulation par le voyageur** : nous comprenons qu'il récupère les 80 % restants du prix payé. À confirmer.
- **Seuils de la note** (blâme, suspension, exclusion) : à définir pour le Sprint 1.
- Le §9 est un brouillon : une version finale du CDC est annoncée. Ce résumé sera mis à jour à sa sortie.
