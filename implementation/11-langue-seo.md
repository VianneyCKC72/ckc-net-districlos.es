# 11 — Langue et SEO

ES-15 livre le castillan et le SEO de lancement. ES-16 n’est traité que si l’option anglaise est commandée. Le périmètre est dans [project-context.md](project-context.md).

## ES-15 — Livrer le castillan et le SEO de lancement

### Objectif

Couvrir les textes visibles et les URL canoniques, sans ouvrir l’indexation publique avant le lancement.

### Prérequis

ES-02 a désigné qui fournit et valide les textes. Les pages, modules et e-mails des lots précédents existent. La liste SEO des facettes vient d’ES-08.

### Actions

- [ ] Établir un glossaire natif par famille. Valider un échantillon avant le traitement par lots. Attribuer la validation finale des contenus réels.
- [ ] Couvrir produits, catégories, attributs, filtres, menu, pied de page, accueil, CMS, blog, configurateur, thème, modules, erreurs, formulaires, paiements, compte, e-mails, devis et factures. Contrôler les champs du back-office et les chaînes codées dans les templates ou le JavaScript.
- [ ] Configurer Ever PS Content SEO, les titres, descriptions, H1, slugs, le maillage, les canoniques, le sitemap, robots et les redirections utiles. Paramétrer CKC Obfuscation pour les liens convenus, en préservant les pages utiles au catalogue.
- [ ] Parcourir la préproduction. Rechercher les textes français résiduels, les liens vers la France ou la Belgique, les 404, les facettes dupliquées et les domaines incorrects. Faire relire un parcours complet et les pages à fort trafic.

### Recette

La matrice de couverture est renseignée et relue. Les URL canoniques sont cohérentes. Le sitemap ne contient que les pages prévues. L’indexation publique reste fermée jusqu’au lancement.

### Décisions ouvertes

Responsable de la validation native et méthode de traduction, tant qu’ES-02 ne les a pas fixés.

## ES-16 — Activer l’anglais si l’option est commandée

### Objectif

Offrir un parcours anglais équivalent, ou n’en montrer aucun tant que l’option n’est pas prête.

### Prérequis

L’option est commandée et le corpus espagnol d’ES-15 est validé. Sinon, ce lot s’arrête après vérification qu’aucun lien anglais incomplet n’est exposé.

### Actions

- [ ] Confirmer le lancement immédiat ou différé, le budget et le corpus espagnol validé. Réutiliser les travaux anglais du site français après contrôle de leur adéquation à l’offre espagnole.
- [ ] Configurer les langues, les contenus du thème et des modules, le sélecteur, l’URL par langue, les hreflang réciproques, les canoniques, les métadonnées, les sitemaps et les redirections. Décider du traitement du blog WordPress.
- [ ] Vérifier la page équivalente, la devise, le panier, les e-mails transactionnels et le comportement d’une page anglaise encore absente.

### Recette

Deux parcours complets fonctionnent depuis les entrées espagnole et anglaise. Si seul l’espagnol est lancé, aucun sélecteur ni lien ne mène à une version anglaise incomplète.

### Décisions ouvertes

Commande de l’option, et traitement anglais du blog.