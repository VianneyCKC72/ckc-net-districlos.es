# 03 — Préproduction

ES-04 prépare une préproduction restaurable et la montée de version. ES-05 retire les automatismes exclus et rend le back-office autonome. Le périmètre est dans [project-context.md](project-context.md).

## ES-04 — Préparer la préproduction et migrer PrestaShop

### Objectif

Disposer d’une préproduction isolée, sur la version validée, avec une sauvegarde restaurable.

### Prérequis

La version cible est validée dans le contexte projet. ES-01 a une copie locale de référence.

### Actions

- [ ] Préparer le déploiement de la préproduction (Vianney) selon le principe retenu du même serveur, avec des paramètres et des identifiants propres. Faire confirmer l’hôte exact, le DNS, le rôle de districlos.es et le devenir de l’ancienne page. Installer une préproduction dédiée, à accès restreint et hors indexation. Elle n’est pas encore déployée.
- [ ] Avant d’ouvrir la préproduction, contrôler l’isolation de ses données, les e-mails sortants, les paiements en mode test, la fermeture à l’indexation et les services tiers (callbacks, webhooks, clés). Si l’hôte change, revoir le DNS, les callbacks et les URL déclarées chez les services tiers.
- [ ] Inventorier les versions du cœur, du thème, des overrides, des modules, des hooks, des dépendances et des licences. Pour chaque composant, décider de le conserver, l’adapter, le remplacer ou le retirer.
- [ ] Capturer une référence avant changement : pages clés, panier, devis, commande test, facture, temps serveur, ressources front et requêtes SQL. Préparer la sauvegarde fichiers et base, puis tester la restauration.
- [ ] Répéter la montée de version sur une copie. Vérifier le schéma SQL, le back-office, le thème, les modules et les erreurs. Versionner les adaptations et documenter le déploiement.

### Recette

La préproduction est reproductible et restaurable. Le front et le back-office répondent. Les preuves avant/après existent, et chaque incompatibilité restante est affectée à un lot.

### Décisions ouvertes

La version cible, tant que le choix entre le 8.2.0 copié et le 8.2.5 du PDF agence n’est pas validé. La branche 8.2 a été évoquée au point du 23/11/2026 ; le « 8.2.8 » transcrit est à vérifier avant de changer la cible. Coordonner toute montée de version avec Odoo, sans connecteur défini à ce stade.

Hôte exact de la préproduction et DNS, voir le tableau d’arbitrages du contexte projet.

## ES-05 — Nettoyer la copie et rendre le back-office autonome

### Objectif

Traiter une commande espagnole entièrement dans PrestaShop, sans appel aux flux exclus.

### Prérequis

ES-04 a une préproduction restaurable et une référence des parcours avant nettoyage.

### Actions

- [ ] Repérer les modules, hooks, tâches planifiées, commandes CLI, scripts, overrides, liens et paramètres spécifiques à la France ou à l’ancien projet Belgique.
- [ ] Cartographier les dépendances avant de retirer Divalto, l’ERP, Hotspot, les marketplaces, Dealt, Oney et les autres automatismes exclus. Vérifier aussi les actions déclenchées à la création d’une commande.
- [ ] Reprendre dans PrestaShop les opérations utiles à l’équipe : stock, traitement de commande, changement d’état et document commercial. Préserver le configurateur général. Configurer un seul entrepôt d’expédition, sans supprimer de module ni de données.
- [ ] Langues du back-office : l’administration générale peut rester en français ; les parcours SAV, commandes et clients sont en espagnol pour l’équipe espagnole. Fixer séparément la langue de l’interface de chaque employé et celle des devis, factures et notifications envoyés au client.
- [ ] Créer un profil opérationnel SAV pour Antonio, après vérification de l’existence de son compte. Il réalise les opérations convenues ; les modules et réglages techniques restent réservés aux profils habilités. Aucun accès super-administrateur par défaut.
- [ ] Comparer le parcours témoin avant et après. Consigner les retraits et les données conservées.

### Recette

Une commande de test décrémente le stock espagnol et se traite dans le back-office. Le journal d’exécution ne montre aucun appel aux flux exclus. Le profil SAV traite une commande et un client en espagnol, et n’accède ni aux modules ni aux réglages techniques.

25 novembre 2026, boutique 1 : le sélecteur de magasin et le résumé magasin du tunnel ne sont plus rendus par ckc_stores_stock (module laissé actif, calcul de stock conservé). PNX172BV s’ajoute sans magasin ; PNX102BG reste « Producto agotado » ; le tunnel n’affiche pas le bloc magasin du module et un prix de livraison est calculé pour le 75001. La boutique 2 n’est pas touchée.

26 novembre 2026, recette technique locale close sur `e86dc71cd`. Boutique 1 : choix du magasin retiré, disponibilité et panier sur le stock natif. Vente hors stock bloquée : avec 3 disponibles, le passage de 2 à 4 est refusé avant écriture ; le passage suivant à 3 réussit et efface l’alerte. Ces deux comportements sont livrés dans Git. Le transporteur 1842 est dissocié de la boutique 1 seulement dans la base locale ; l’association boutique 2 est conservée. À 46001 Valencia, la recette ne propose plus le magasin de Muret, et aucun transporteur ne dessert encore ce panneau. Ce réglage n’est pas versionné : à vérifier lors de la préparation de la préproduction. Restent ouverts : la source des quantités de Valence, la règle commerciale des fins de série et la grille de livraison.

### Décisions ouvertes

Usages linguistiques des devis, factures et notifications. Marketplaces : faire arbitrer si les flux espagnols partent du site français ou du site espagnol. Si c’est le site espagnol, revoir le retrait des modules marketplaces de ce lot et chiffrer le connecteur à part.