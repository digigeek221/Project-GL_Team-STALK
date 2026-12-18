# MCD — diagramme de classes

Ce diagramme reflète les colonnes de la migration `users` après les corrections demandées dans la revue de la PR #32 : `adresse_domicile` et `email`, sans colonne `login`. Le choix du mécanisme de connexion entre l’e-mail et le téléphone reste à traiter dans l’issue consacrée à la connexion.

```mermaid
classDiagram
direction LR

class Utilisateur {
  +int id
  +string role
  +string prenom
  +string nom
  +date date_naissance
  +string telephone
  +string adresse_domicile
  +string email
  +string mot_de_passe_hash
  +datetime date_creation
}

class Convoyeur
class Voyageur
class Administrateur

class Voiture {
  +int id
  +int convoyeur_id
  +string marque
  +int nombre_places
  +bool climatisee
}

class Voyage {
  +int id
  +int convoyeur_id
  +int voiture_id
  +string ville_destination
  +datetime date_heure
  +TypeRoute type_route
  +decimal prix_par_place
  +int distance_km
  +int places_restantes
  +StatutVoyage statut
  +datetime date_creation
  +int placesRestantes()
}

class Reservation {
  +int id
  +int voyage_id
  +int voyageur_id
  +datetime date_reservation
  +decimal montant
  +StatutReservation statut
}

class Wallet {
  +int id
  +int utilisateur_id
  +decimal solde
}

class Transaction {
  +int id
  +int wallet_id
  +int reservation_id
  +TypeTransaction type
  +decimal montant
  +datetime date_transaction
}

class Notification {
  +int id
  +int destinataire_id
  +string message
  +bool lue
  +datetime date_notification
}

class Incident {
  +int id
  +int voyage_id
  +int signale_par
  +int traite_par
  +TypeIncident type
  +text description
  +StatutIncident statut
  +text decision
  +datetime date_signalement
}

class Parametre {
  +string cle
  +string valeur
  +string description
}

class TypeRoute {
  PEAGE
  NATIONALE
}
class StatutVoyage {
  planifie
  en_cours
  termine
  annule
}
class StatutReservation {
  envoyee
  confirmee
  rejetee
  annulee
}
class TypeTransaction {
  RECHARGE
  PAIEMENT
  PENALITE
  REMBOURSEMENT
  GAIN
}
class TypeIncident {
  PANNE
  ACCIDENT
  CONDUITE_DANGEREUSE
  COMPORTEMENT_INAPPROPRIE
  CONTROLE_POLICE
  NON_RESPECT_CONDITIONS
}
class StatutIncident {
  SIGNALE
  EN_TRAITEMENT
  CLOTURE
}

Utilisateur <|-- Convoyeur
Utilisateur <|-- Voyageur
Utilisateur <|-- Administrateur
Convoyeur "1" --> "0..*" Voiture : possède
Convoyeur "1" --> "0..*" Voyage : planifie
Voiture "1" --> "0..*" Voyage : utilisée pour
Voyage "1" --> "0..*" Reservation : reçoit
Voyageur "1" --> "0..*" Reservation : effectue
Voyageur "1" --> "1" Wallet : possède
Wallet "1" --> "0..*" Transaction : historique
Transaction "0..*" --> "0..1" Reservation : concerne
Utilisateur "1" --> "0..*" Notification : reçoit
Voyage "1" --> "0..*" Incident : concerne
Utilisateur "1" --> "0..*" Incident : signale
Administrateur "0..1" --> "0..*" Incident : traite
```
