# 01 — Socle

ES-00 crée le dépôt espagnol. ES-01 rend la boutique utilisable en local. Le périmètre est dans [project-context.md](project-context.md).

## ES-00 — Créer le dépôt espagnol et la branche dev

### Objectif

Publier `main` et `dev` sur un GitHub privé indépendant, puis laisser le dossier local sur `dev`.

### Prérequis

Le code suivi est déjà présent. `main` et `dev` locales pointent sur `94f2a65a`. Aucun remote n’est configuré.

### Actions

- [x] Vérifier la racine, l’index, HEAD, les branches et les remotes. Le dépôt est autonome. Commit de départ : `94f2a65a`, issu de `main` du dépôt français.
- [x] Confirmer le propriétaire GitHub et le nom du dépôt, indépendamment du domaine. Remote : https://github.com/VianneyCKC72/ckc-net-districlos.es.git.
- [x] Créer le dépôt privé. Vérifier l’historique publié et les workflows hérités, en particulier un déploiement déclenché par un push. Le dépôt existait déjà et était vide. Aucun workflow dans .github/workflows.
- [x] Ajouter `origin`, afficher son URL et refuser toute destination qui vise le dépôt français.
- [x] Pousser `main` et `dev`, régler le suivi de `dev`, laisser le dossier sur `dev`.
- [x] Noter l’URL du dépôt et le SHA de départ dans le README.

### Recette

Les fichiers suivis sont présents. `main` et `dev` existent sur le GitHub espagnol. Le dossier local est sur `dev` et suit `origin/dev`. Le remote ne pointe pas vers le dépôt français.

### Décisions ouvertes

Le nom du dossier local peut rester `cloture-discount.es`.

## ES-01 — Obtenir une boutique locale fonctionnelle

### Objectif

Ouvrir la boutique et le back-office sur une base locale dédiée, sans toucher aux services de production.

### Prérequis

ES-00 terminé : le dossier est sur `dev` et suit le dépôt espagnol. Valider ce socle avec Vianney avant les adaptations métier.

### Actions

- [ ] Relever les versions réellement requises : PHP, extensions, SQL, serveur web, Composer, Node et gestionnaire de paquets. Identifier le thème actif, les modules privés, les médias et les ressources absentes de Git.
- [ ] Obtenir un export exploitable et minimisé du catalogue et de la configuration, plus les médias nécessaires. Créer une base locale dédiée. Isoler paramètres, domaine, chemins, caches et secrets. Écarter les données personnelles de production.
- [ ] Avant le premier démarrage, neutraliser dans cette copie les e-mails sortants, les paiements réels, les crons, les webhooks, l’ERP, le marketing et les anciens scripts de déploiement. Prévoir des boîtes de test et les connecteurs sandbox utiles.
- [ ] Installer les dépendances selon les fichiers verrouillés, compiler le thème si nécessaire, configurer l’hôte local et vérifier les réécritures d’URL et les images. Consigner les commandes Windows et l’URL testée.
- [ ] Créer un client et un produit de test si nécessaire. Charger l’accueil, une catégorie, une fiche, le panier et le back-office. Relever les erreurs préexistantes avant tout changement métier. `3-cloture-rigide` répond en HTTP 200 après création de `ps_specific_price` vide. Limite : tarifs spécifiques non restaurés ; recette tarifaire en attente.

### Recette

Un développeur repart des prérequis documentés et ouvre la boutique et le back-office locaux. Une action sur le catalogue local reste locale.

Mégamenu : « Grillage Rigide au détail » → `/153-grillage-rigide-au-detail`, HTTP 200, H1 « Grillage rigide au détail », 20 produits. L’entrée exacte « Grillage rigide » est absente. Panier : une unité de PNX172BV (produit 1267, Brico+, Vert 6005, 1m73) à 31,40 € TTC sur la fiche et au panier. Back-office : formulaire AdminLogin affiché ; consultation de PNX172BV encore à faire.

### Décisions ouvertes

Emplacement du dump et des médias. Origine de `composer.json` et de `composer.lock`, absents du commit copié.
