# 03 — Préproduction

ES-04 prépare une préproduction restaurable et la montée de version. ES-05 retire les automatismes exclus et rend le back-office autonome. Le périmètre est dans [project-context.md](project-context.md).

## ES-04 — Préparer la préproduction et migrer PrestaShop

### Objectif

Disposer d’une préproduction isolée, sur la version validée, avec une sauvegarde restaurable.

### Prérequis

La version cible est validée dans le contexte projet. ES-01 a une copie locale de référence.

### Actions

- [ ] Prévoir un hébergement du même type que le site français, avec des paramètres et des identifiants propres. Installer une préproduction dédiée, à accès restreint et hors indexation.
- [ ] Inventorier les versions du cœur, du thème, des overrides, des modules, des hooks, des dépendances et des licences. Pour chaque composant, décider de le conserver, l’adapter, le remplacer ou le retirer.
- [ ] Capturer une référence avant changement : pages clés, panier, devis, commande test, facture, temps serveur, ressources front et requêtes SQL. Préparer la sauvegarde fichiers et base, puis tester la restauration.
- [ ] Répéter la montée de version sur une copie. Vérifier le schéma SQL, le back-office, le thème, les modules et les erreurs. Versionner les adaptations et documenter le déploiement.

### Recette

La préproduction est reproductible et restaurable. Le front et le back-office répondent. Les preuves avant/après existent, et chaque incompatibilité restante est affectée à un lot.

### Décisions ouvertes

La version cible, tant que le choix entre le 8.2.0 copié et le 8.2.5 du PDF agence n’est pas validé.

## ES-05 — Nettoyer la copie et rendre le back-office autonome

### Objectif

Traiter une commande espagnole entièrement dans PrestaShop, sans appel aux flux exclus.

### Prérequis

ES-04 a une préproduction restaurable et une référence des parcours avant nettoyage.

### Actions

- [ ] Repérer les modules, hooks, tâches planifiées, commandes CLI, scripts, overrides, liens et paramètres spécifiques à la France ou à l’ancien projet Belgique.
- [ ] Cartographier les dépendances avant de retirer Divalto, l’ERP, Hotspot, les marketplaces, Dealt, Oney et les autres automatismes exclus. Vérifier aussi les actions déclenchées à la création d’une commande.
- [ ] Reprendre dans PrestaShop les opérations utiles à l’équipe : stock, traitement de commande, changement d’état et document commercial. Préserver le configurateur général.
- [ ] Comparer le parcours témoin avant et après. Consigner les retraits et les données conservées.

### Recette

Une commande de test décrémente le stock espagnol et se traite dans le back-office. Le journal d’exécution ne montre aucun appel aux flux exclus.

### Décisions ouvertes

Aucune en plus des exclusions déjà figées dans le contexte projet.