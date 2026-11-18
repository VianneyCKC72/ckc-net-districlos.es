# 12 — Performances

ES-17 mesure et corrige la boutique une fois les contenus et les modules en place. Le périmètre est dans [project-context.md](project-context.md).

## ES-17 — Optimiser et mesurer les performances

### Objectif

Comparer des mesures reproductibles avant et après correction, sans mélanger les caches des groupes, des langues ou des paniers.

### Prérequis

ES-04 a capturé la référence initiale. Les contenus réels et les modules des lots précédents sont intégrés. Reprendre les mêmes URL, paniers, appareils, données et conditions de cache.

### Actions

- [ ] Reprendre les mesures d’ES-04 sur l’accueil, une catégorie filtrée, une fiche à variantes, le configurateur et le panier.
- [ ] Installer et configurer l’audit de requêtes. Identifier les requêtes lentes ou répétées, les hooks coûteux, le JavaScript et le CSS superflus, les images lourdes et les appels tiers. Corriger d’abord les goulots mesurés.
- [ ] Paramétrer Scalizy. Vérifier l’invalidation après un changement de prix, de stock ou de contenu. Isoler les pages privées et les variantes de cache liées aux groupes, aux langues et aux paniers.
- [ ] Comparer le temps serveur, les requêtes SQL, le poids des pages et les mesures mobiles. Convenir des seuils de recette avec le client à partir de ces mesures.

### Recette

Le tableau avant/après est reproductible. Un changement de prix apparaît comme prévu. Aucun contenu privé, prix professionnel ou panier ne passe d’un client à un autre.

### Décisions ouvertes

Seuils chiffrés de recette, à convenir après les mesures.