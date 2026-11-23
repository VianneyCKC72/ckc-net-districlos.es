# 06 — Configurateur

ES-09 adapte le configurateur général de clôture. Le mini-configurateur avancé par fiche est hors V1. Le périmètre est dans [project-context.md](project-context.md).

## ES-09 — Adapter le configurateur général de clôture

### Objectif

Rejouer une configuration espagnole jusqu’au panier, avec les mêmes montants au récapitulatif et dans le panier.

### Prérequis

ES-07 a le catalogue disponible en Espagne, dont les gammes, matériaux, coloris et tarifs utilisés par le configurateur. ES-05 a préservé le module. Les produits Neo10 standard restent dans ES-07.

### Actions

- [ ] Reconstituer le parcours français et ses règles de back-office. Mapper les étapes type, dimensions, gamme, matériaux et coloris, options, quantités et récapitulatif sur les produits disponibles en Espagne.
- [ ] Adapter textes, visuels, unités, compatibilités, disponibilité et tarifs. Vérifier le recalcul lorsqu’on revient sur une étape. Faire valider des configurations de référence avec quantités et montants attendus.
- [ ] Contrôler le passage au panier, les changements de quantité, l’indisponibilité et l’affichage selon le groupe client. Tester sur mobile. Vérifier qu’une règle modifiée en back-office se voit côté client.

### Constat

Candidat `d685672`. Parcours 2 → 4 → 1 → 8, hauteur 650 « 0m53 ». Produit 2224 sans référence : zéro attribut correspondant en espagnol (`id_lang` 1).

Après déblocage d’ES-01, comparer la présence du produit 2224, sa déclinaison et sa quantité entre le récapitulatif et le panier, puis la cohérence du total. Cet essai reste à exécuter.

### Recette

Rejouer un cas simple, un cas avec options, une incompatibilité et une référence indisponible. Les lignes et les totaux du panier concordent avec le récapitulatif.

### Décisions ouvertes

Jeux de configurations de référence et montants attendus, à fournir par l’équipe métier.

Configuration en fiche : le fonctionnement NEO10 a été cité au point du 23/11/2026. Faire préciser quels produits doivent être configurables dans leur fiche et en quoi cela diffère de ce configurateur général. Tant qu’un changement n’est pas arbitré, le configurateur sur mesure par fiche reste hors V1 et les portails, pergolas et portes de garage restent en fiches standard. Si des produits configurables en fiche entrent en V1, revoir le périmètre de ce lot, le champ `dans_configurateur` du modèle de collecte d’ES-07 et le chiffrage.