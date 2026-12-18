# MLD — diagramme relationnel (ERD)

Les champs de `users` reflètent la revue de la PR #32 : le champ `login` est retiré, `adresse` devient `adresse_domicile` et `email` est ajouté avec une contrainte unique. Les migrations restent la référence pour les types et les contraintes.

```mermaid
erDiagram
    users {
        int id PK
        enum role
        varchar prenom
        varchar nom
        date date_naissance
        varchar telephone UK
        varchar adresse_domicile
        varchar email UK
        varchar mot_de_passe_hash
        datetime date_creation
    }

    voiture {
        int id PK
        int convoyeur_id FK
        varchar marque
        tinyint nombre_places
        boolean climatisee
    }

    voyage {
        int id PK
        int convoyeur_id FK
        int voiture_id FK
        varchar ville_destination
        datetime date_heure
        enum type_route
        decimal prix_par_place
        int distance_km
        tinyint places_restantes
        enum statut
        datetime date_creation
    }

    reservation {
        int id PK
        int voyage_id FK
        int voyageur_id FK
        datetime date_reservation
        decimal montant
        enum statut
    }

    wallet {
        int id PK
        int utilisateur_id FK
        decimal solde
    }

    transaction_wallet {
        int id PK
        int wallet_id FK
        int reservation_id FK
        enum type
        decimal montant
        datetime date_transaction
    }

    notification {
        int id PK
        int destinataire_id FK
        varchar message
        boolean lue
        datetime date_notification
    }

    incident {
        int id PK
        int voyage_id FK
        int signale_par FK
        int traite_par FK
        enum type
        text description
        enum statut
        text decision, nullable
        datetime date_signalement
    }

    parametre {
        varchar cle PK
        varchar valeur
        varchar description
    }

    users ||--o{ voiture : possede
    users ||--o{ voyage : planifie
    voiture ||--o{ voyage : utilise
    users ||--o{ reservation : effectue
    voyage ||--o{ reservation : porte
    users ||--o| wallet : possede
    wallet ||--o{ transaction_wallet : historique
    reservation o|--o{ transaction_wallet : concerne
    users ||--o{ notification : recoit
    voyage ||--o{ incident : concerne
    users ||--o{ incident : signale
    users o|--o{ incident : traite
```

Valeurs enum utilisées par les migrations :

- `users.role` : `convoyeur`, `voyageur`, `administrateur`.
- `voyage.type_route` : `PEAGE`, `NATIONALE` ; `voyage.statut` : `planifie`, `en_cours`, `termine`, `annule`.
- `reservation.statut` : `envoyee`, `confirmee`, `rejetee`, `annulee`.
- `transaction_wallet.type` : `RECHARGE`, `PAIEMENT`, `PENALITE`, `REMBOURSEMENT`, `GAIN`.
- `incident.type` : `PANNE`, `ACCIDENT`, `CONDUITE_DANGEREUSE`, `COMPORTEMENT_INAPPROPRIE`, `CONTROLE_POLICE`, `NON_RESPECT_CONDITIONS` ; `incident.statut` : `SIGNALE`, `EN_TRAITEMENT`, `CLOTURE`.

Contraintes : `users.telephone`, `users.email` et `wallet.utilisateur_id` sont uniques. `transaction_wallet.reservation_id`, `incident.traite_par` et `incident.decision` sont facultatifs.
