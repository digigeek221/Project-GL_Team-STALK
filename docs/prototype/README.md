# Prototype

**Responsables :** Abdoulaye Ndiaye (parcours voyageur), Sérigne Mbaye Diouf (parcours convoyeur) · validé le 4 décembre 2026 : dépôt dans les issues E3-03 et E3-04

À déposer ici :

- `voyageur/` : les maquettes des écrans du voyageur ;
- `convoyeur/` : les maquettes des écrans du convoyeur.

Un fichier par écran, nommé d'après la fonctionnalité : `voy-02-recherche.png`, `conv-01-planifier-voyage.png`. Les pages Blade qui reprennent ces maquettes sont dans `resources/views/`.
## Comment utiliser le gabarit (cadre) commun

Toutes les pages du site doivent étendre le layout principal pour avoir le même menu, en-tête et pied de page.

```blade
@extends('layouts.app')

@section('contenu')
    <!-- Le contenu spécifique de votre page va ici -->
@endsection

#### 2. Nettoyer le code (Pint)
Dans ton terminal, tape :
```bash
./vendor/bin/pint