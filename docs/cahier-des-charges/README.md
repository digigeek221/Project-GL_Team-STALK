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

## Questions ouvertes (à poser au professeur)

- Montant des pénalités d'annulation (CONV-04, VOY-04) et prix d'une place.
- Rôle et fonctionnalités de l'administrateur : il est cité au §9, mais aucune fonctionnalité ne le concerne.
- Calcul du kilométrage pour les statistiques (CONV-07, VOY-08).
- Le §9 est un brouillon : une version finale du CDC est annoncée. Ce résumé sera mis à jour à sa sortie.
