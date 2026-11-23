# 05 — Catalogue

ES-07 construit le catalogue et le merchandising. ES-08 ajoute le menu, la recherche et les facettes sur ce catalogue. Le périmètre est dans [project-context.md](project-context.md).

## ES-07 — Construire le catalogue et le merchandising

### Objectif

Permettre de choisir une variante, son guide et ses accessoires, puis de les retrouver dans le panier.

### Prérequis

ES-06 a le thème intégré. L’assortiment, les tarifs et les médias autorisés viennent d’ES-02. Les produits Neo10 standard se traitent ici, pas dans le configurateur.

### Actions

- [ ] Mapper les catégories françaises vers Vallas y paneles rígidos, Mallas de simple/triple torsión, Postes, Puertas y portillos et Accesorios. Placer les portails, pergolas et portes de garage retenus. Faire valider le menu et les libellés.
- [ ] Préparer un échantillon par famille avant la reprise en volume. Contrôler références, attributs, dimensions, unités, RAL, matériaux, prix, stock, images, catégories et déclinaison par défaut. Le catalogue pilote réel est attendu de Kévin dans le modèle de collecte `es-07-catalogue-pilote.xlsx` (fichier local, non versionné à ce jour). Si le modèle pro évolue (ES-11), revoir les colonnes `prix_pro_ht_eur` et `groupe_client`.
- [ ] Intégrer schémas, PDF, notices, tutoriels, conseils, FAQ produits et guide produit en panneau latéral. Vérifier le rendu lorsqu’un contenu manque.
- [ ] Configurer Advanced Pack, Multi Accessoires Pro et Produits dynamiques. Documenter les associations. Tester quantité, disponibilité et détail des lignes panier.
- [ ] Faire valider le lot pilote, puis contrôler volumes, doublons, produits orphelins et médias après l’intégration globale.

### Recette

Depuis une catégorie, un client choisit une variante disponible, consulte son guide, ajoute le produit et ses accessoires, et retrouve références, prix et quantités dans le panier.

### Décisions ouvertes

Arborescence et libellés définitifs, à valider avec le client sur l’échantillon. Produits à configurer dans leur fiche : voir ES-09.

## ES-08 — Mettre en place menu, recherche et facettes

### Objectif

Rendre le catalogue pilote trouvable par le menu, Motive et les facettes.

### Prérequis

Le lot pilote d’ES-07 est validé.

### Actions

- [ ] Configurer Mega Menu PRO d’après l’arborescence espagnole. Vérifier les sous-familles, la mise en avant commerciale et la navigation tactile.
- [ ] Indexer le catalogue dans Motive. Tester des recherches en castillan : termes métier, références et requêtes sans résultat.
- [ ] Configurer Advanced Search 5 Pro par famille : type, hauteur, budget, usage particulier ou professionnel. Décider quelles combinaisons de facettes ont une page SEO.
- [ ] Vérifier les résultats après une mise à jour produit, la remise à zéro des filtres et le comportement mobile.

### Recette

Des recherches préparées renvoient les résultats attendus. Une combinaison de filtres renvoie les articles attendus. Les URL indexables correspondent à la liste SEO validée.

### Décisions ouvertes

Liste des combinaisons de facettes qui méritent une page SEO.