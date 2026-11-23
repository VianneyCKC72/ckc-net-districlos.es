# 11 — Langue et SEO

ES-15 livre le castillan et le SEO de lancement. ES-16 traite l’anglais et le catalan, chacun prêt à publier à son rythme. Le périmètre est dans [project-context.md](project-context.md). L’exécution ckctranslate d’ES-15 est détaillée dans [ES-15-traduction.md](ES-15-traduction.md).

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

## ES-16 — Activer l’anglais et le catalan

### Objectif

Offrir un parcours équivalent par langue, ou n’en montrer aucun tant qu’elle n’est pas prête. Le français reste la source de travail interne et n’est pas publié.

### Prérequis

Langues confirmées (es, en, ca). Validation du corpus ES en cours : seul le pilote `product_description` du produit 1267 a été exécuté et sa relecture a relevé des corrections. Tant que le corpus ES n’est pas validé, ce lot s’arrête après vérification qu’aucun lien en ou ca incomplet n’est exposé.

### Actions

- [ ] Confirmer les dates et l’ordre de publication des trois langues, le budget (le « +15 jours » historique est à confirmer pour es, en et ca) et le corpus espagnol validé.
- [ ] Un pilote distinct par langue, depuis la source FR (`id_lang` 3) : glossaire natif validé, réglages ckctranslate (cible, pays, prompts, restrictions) et file limitée à un ID vérifiée avant l’appel. Le correctif multiboutique `504f26fda` couvre uniquement `product_description` : contrôler le SEO (`product_seo`, `category_seo`) à part avant tout pilote SEO.
- [ ] Pilote EN, boutique 1, produit 1267 : le contenu anglais existe déjà et `missing_or_same` ferait ignorer le job `product_description`. Comparer d’abord le résumé et la description EN à la source FR, puis décider de les conserver, les corriger ou les retraduire après sauvegarde. Relire de même le nom (mention « BRICO+ ») et les métas.
- [ ] Catégorie 3 EN : en boutique 1, la meta description est vide (à renseigner). En boutique 2, le SEO est tronqué (`rigid-fenc`) : à ne pas réutiliser comme modèle ; correction à traiter à part.
- [ ] Pilote CA, boutique 1, produit 1267, depuis la source FR (`id_lang` 3) : la langue `ca` est absente. Avant toute création, vérifier la locale, les boutiques à associer, la langue dont PrestaShop copiera les contenus et l’effet sur les tables `*_lang`. L’association à la boutique 2 et la copie automatique depuis le FR restent à déterminer. Relever l’identifiant de `ca` après création, puis valider le glossaire avec un relecteur natif.
- [ ] Configurer les langues, les contenus du thème et des modules, le sélecteur, l’URL par langue, les hreflang réciproques, les canoniques, les métadonnées, les sitemaps et les redirections. Décider du traitement du blog WordPress.
- [ ] Vérifier la page équivalente, la devise, le panier, les e-mails transactionnels et le comportement d’une page encore absente dans une langue.

### Recette

Pour chaque langue prête à publier : sélecteur, URL par langue, liens internes, canoniques, hreflang réciproques et sitemap contrôlés, avec un parcours complet depuis son entrée. Une langue non prête n’a ni sélecteur, ni lien, ni hreflang, ni entrée de sitemap.

### Décisions ouvertes

Dates et ordre de publication des trois langues, corpus, relecteurs et validation par langue, locale anglaise (en-US actuelle ou autre), locale du catalan, chiffrage multilingue et traitement du blog. Le résultat du pilote castillan 1267 ne valide pas les autres jobs ni les autres langues.