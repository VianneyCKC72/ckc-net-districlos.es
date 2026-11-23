# Distvallas — contexte projet

Boutique PrestaShop espagnole indépendante, issue de cloture-discount.fr. Marché initial autour de Valence. Le [README](README.md) indique le prochain lot et le fichier à ouvrir. Le cahier des charges déposé dans le dépôt est [sources/cdc.pdf](sources/cdc.pdf).

## Démarrage

- Dossier local : `C:\laravel\cloture-discount.es`. Son dossier `.git` est indépendant de `C:\laravel\districlos.es`.
- Deux projets, deux dépôts distants. `origin` espagnol doit être un GitHub propre. Il ne doit jamais être `ckc-net/districlos`. Ne pas ajouter le dépôt français comme remote, ni y récupérer ou y pousser.
- Un lot à la fois, en mode Plan, après vérification de l’existant. Noter la recette dans la fiche du lot.

## Périmètre V1

- Marque Distvallas. Castillan au lancement. Euros. Livraison autour de Valence. Tarifs HT pour le groupe professionnel.
- Instance dédiée, reprise du code français. Catalogue, stocks, commandes et factures gérés dans le back-office espagnol.
- Import manuel des nouvelles fiches FR, source en lecture seule. Les prix, stocks et commandes ne se synchronisent pas. Une fiche ES déjà adaptée conserve ses modifications.
- Configurateur général de clôture repris, front et back-office. Portails, pergolas et portes de garage en fiches standard, déclinaisons et champs simples.
- Accueil et CMS sous Creative Elements. Mobile prioritaire après validation des maquettes accueil, catégorie et fiche produit.
- Page éditoriale pose et installation. Dealt, son API, l’import de services et la facturation associée sont exclus.
- Groupes, prix HT, tarifs et conditions professionnels dès la V1. Une plateforme B2B complète serait une évolution.
- Carte et PayPal via les modules standards retenus. Oney exclu.
- Contenus convenus et emplacements administrables. La production, la traduction, le tournage, le montage et la saisie exhaustive des contenus enrichis restent à la charge du client, sauf complément chiffré.

## Hors V1

Flux automatiques ERP, Neo10/Neodis, Divalto, Hotspot et marketplaces. Configurateur avancé sur mesure par fiche. La présence de produits de la gamme Neo10 au catalogue reste possible. Le SEO multilingue suit ES-16.

## Arbitrages ouverts

Ces points concernent plusieurs lots. Une fiche ne les répète que si elle doit les trancher.

| Sujet | État |
|---|---|
| Domaine | Le domaine canonique retenu est `distvallas.es`. Le préfixe `www`, les alias, le propriétaire, le DNS, les e-mails et les callbacks restent à confirmer. Le développement continue dans `C:\laravel\cloture-discount.es`, sur `http://cloture-discount.es.test/`. |
| Version | Le code copié est PrestaShop 8.2.0. Le PDF agence vise 8.2.5 et écarte PrestaShop 9. Faire valider la cible avant la migration. |
| Logistique | Le dépôt Fuente del Jarro / Paterna est envisagé, avec un périmètre d’environ 200 km. Transporteurs des produits longs, barèmes, SAV, horaires, date d’ouverture et extensions nationales restent à confirmer. |
| Textes | Désigner qui fournit, relit et valide chaque famille. Les textes juridiques espagnols sont fournis ou validés par le client et ses conseils. |
| Paiements | Bizum dépend de la banque et d’un module compatible. Un paiement fractionné, son module et sa configuration sont hors estimation. Les contrats, commissions et abonnements prestataires sont à la charge du client. |
| Langues | Décision confirmée : distvallas.es proposera le castillan (es), l’anglais (en) et le catalan (ca). Le français reste la source de travail interne. Validation du corpus ES en cours : seul le pilote `product_description` du produit 1267 a été exécuté, et sa relecture a relevé des corrections. Dates et ordre de publication des trois langues à confirmer. Tant qu’une langue n’est pas validée, aucun sélecteur ni lien ne mène à une version incomplète. |

## Chiffrage

Le PDF agence, pages 11 à 13, indique 78 jours-personne, plus 15 jours si l’option multilingue est retenue (chiffrage historique ; son applicabilité aux trois langues es, en et ca reste à confirmer). La ligne Dealt de 5 jours est exclue. Ne pas additionner ce chiffrage aux lots des fiches. Le planning client (cadrage, développement, recette, lancement) reste indicatif et se cale sur les validations, les textes, les transporteurs et les accès bancaires.

## Sources

Les fiches ont été rédigées à partir du cahier client Distvallas ES et du PDF agence « Cloture-discount — nouveau pays (Espagne) ». Le fichier [sources/cdc.pdf](sources/cdc.pdf) est le cahier des charges déposé dans le dépôt. Jusqu’à une décision écrite contraire, le périmètre V1 et le tableau ci-dessus font foi.