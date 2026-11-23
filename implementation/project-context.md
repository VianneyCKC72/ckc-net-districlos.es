# Distvallas — contexte projet

Boutique PrestaShop espagnole indépendante, issue de cloture-discount.fr. Marché initial autour de Valence. Le [README](README.md) indique le prochain lot et le fichier à ouvrir. Le cahier des charges déposé dans le dépôt est [sources/cdc.pdf](sources/cdc.pdf).

## Démarrage

- Dossier local : `C:\laravel\cloture-discount.es`. Son dossier `.git` est indépendant de `C:\laravel\districlos.es`.
- Deux projets, deux dépôts distants. `origin` espagnol doit être un GitHub propre. Il ne doit jamais être `ckc-net/districlos`. Ne pas ajouter le dépôt français comme remote, ni y récupérer ou y pousser.
- Un lot à la fois, en mode Plan, après vérification de l’existant. Noter la recette dans la fiche du lot.

## Périmètre V1

- Marque Distvallas. Vitrine en castillan (es), anglais (en) et catalan (ca), ordre de publication à décider. Le français reste la source de travail interne, non publiée. Tant qu’une langue n’est pas validée, aucun sélecteur ni lien ne mène à une version incomplète ([ES-16](11-langue-seo.md)). Euros.
- Instance dédiée, reprise du code français. Une seule boutique commerciale et un seul entrepôt d’expédition, à Valence. Catalogue, stocks, commandes et factures gérés dans le back-office espagnol.
- La copie technique comporte deux boutiques (1 Districlos, 2 Espace pro). Conserver les protections `id_shop` et les tests d’isolation. La décision d’une boutique commerciale n’entraîne aucune suppression de boutique, de module ou de données.
- Import manuel des nouvelles fiches FR, source en lecture seule. Les prix, stocks et commandes ne se synchronisent pas. Une fiche ES déjà adaptée conserve ses modifications.
- Configurateur général de clôture repris, front et back-office. Portails, pergolas et portes de garage en fiches standard, déclinaisons et champs simples.
- Accueil et CMS sous Creative Elements. Mobile prioritaire après validation des maquettes accueil, catégorie et fiche produit.
- Page éditoriale pose et installation. Dealt, son API, l’import de services et la facturation associée sont exclus.
- Espace professionnel V1 léger. Le cadrage initial prévoit groupes, prix HT, tarifs et conditions professionnels ; le modèle activé en Espagne reste à arbitrer ([ES-11](08-tunnel.md)). Une plateforme B2B complète serait une évolution.
- Carte : la solution BNP négociée par le groupe est la piste privilégiée, Payplug doit céder la place. Rien n’est encore opérationnel ([ES-12](08-tunnel.md)). PayPal classique conservé. Oney exclu sauf décision explicite.
- Back-office : l’administration générale peut rester en français. Les parcours opérationnels de l’équipe espagnole (SAV, commandes, clients) sont en espagnol. La langue de l’interface employé, celle des documents envoyés au client et les langues de la vitrine se décident séparément ([ES-05](03-preproduction.md)).
- Contenus convenus et emplacements administrables. La production, la traduction, le tournage, le montage et la saisie exhaustive des contenus enrichis restent à la charge du client, sauf complément chiffré.

## Hors V1

Flux automatiques ERP, Neo10/Neodis, Divalto, Hotspot et marketplaces. Configurateur avancé sur mesure par fiche. La présence de produits de la gamme Neo10 au catalogue reste possible. Le SEO multilingue suit ES-16.

Différés : CKC Store et extension multistore. Hors plan de livraison Espagne : budget de maintenance 2027 (à recadrer entre Nico, CKC et Kévin, aucun montant approuvé), Store Locator, expérimentations IA et sujets Pakit. Odoo : aucun connecteur ni projet d’intégration défini ; coordination nécessaire avant une montée de version.

## Jalons

- Devis signé le 1er septembre 2026.
- Recette au plus tard le 18 décembre 2026. Sens à confirmer : début de recette ou validation terminée.
- Livraison à la mi-janvier 2027. Jour du passage en production à confirmer. Aucune mise en ligne n’est promise au 1er janvier.
- Mise à disposition pour recette, tests de Kévin, relecture par l’équipe espagnole, corrections, livraison et mise en ligne sont des étapes distinctes ([13-lancement.md](13-lancement.md)).

## Arbitrages ouverts

Ces points concernent plusieurs lots. Une fiche ne les répète que si elle doit les trancher. « À désigner » signale un responsable non nommé. Aucune échéance client n’est fixée.

| Sujet | Décision attendue | Responsable | Lots | Peut continuer |
|---|---|---|---|---|
| Domaine | Canonique `distvallas.es` retenu. Confirmer `www`, alias, propriétaire, DNS, e-mails et callbacks. | Kévin | ES-04, ES-19 | Développement sur `http://cloture-discount.es.test/`. |
| Préproduction | Principe du même serveur retenu. Confirmer l’hôte exact, le DNS, le rôle de districlos.es et le devenir de l’ancienne page. Non déployée. | Kévin ; Vianney pour le déploiement | ES-04 | Préparation du déploiement. |
| Version | Code local 8.2.0, cible 8.2.5 documentée, PrestaShop 9 écarté. Branche 8.2 évoquée en réunion, « 8.2.8 » transcrit à vérifier. Coordination Odoo avant montée. | À désigner | ES-04 | Travail sur la copie 8.2.0. |
| Logistique | Entrepôt unique à Valence confirmé. Adresse précise (Fuente del Jarro / Paterna envisagé), rayon de desserte, transporteurs des produits longs, barème, horaires. Les 200 km évoqués ne sont pas entérinés. | Kévin | ES-02, ES-11 | IVA, groupes, catalogue. |
| Contacts et SAV | Contacts publics, téléphone, horaires, délai de réponse, contact SAV. | Kévin | ES-06 | Pages avec emplacements. |
| Notifications | Destinataires des commandes, devis et notifications. | Kévin | ES-06, ES-12 | Essais vers des boîtes de test. |
| Juridique | Textes espagnols fournis ou validés par le client et ses conseils. | Kévin | ES-06 | Gabarits des pages. |
| Textes et langues | Désigner qui fournit, relit et valide chaque famille et chaque langue. Ordre de publication et corpus des trois langues. Seul le pilote castillan `product_description` du produit 1267 a été exécuté ; sa relecture a relevé des corrections. | À désigner | ES-15, ES-16 | Cartographie des jobs, pilotes isolés. |
| Modèle pro et tarifs | Tarif pro HT du cadrage initial, modèle décrit en réunion ou simple catalogue pro. Tarifs ES. Revue en janvier dans le contexte Odoo. | Kévin | ES-07, ES-11 | Collecte du pilote, essais visiteur et particulier. |
| Paiements | Produit BNP, contrat, cartes espagnoles, module, accès de test. Bizum selon l’offre. Financement long à choisir ; un paiement fractionné est hors estimation. Contrats et commissions à la charge du client. | Kévin, avec le groupe | ES-12 | PayPal sandbox, états de commande. |
| Formulaire et devis | Conserver ou remplacer Contact Form Ultimate par le module maison, après inventaire et comparaison. | Vianney | ES-06, ES-15 | Formulaires actuels en place. |
| Configuration en fiche | Quels produits configurer dans leur fiche (fonctionnement NEO10 cité), différence avec le configurateur général. | Kévin | ES-07, ES-09 | Configurateur général. |
| Marketplaces | Flux espagnols depuis le site français ou le site espagnol. Aucun connecteur avant arbitrage. | Kévin | ES-05 | Nettoyage des autres flux. |
| Connectif | Boutique Connectif adaptée au nouveau site. Bloque seulement la configuration et la recette Connectif. | Kévin | ES-13 | Autres lots. |
| Catalogue pilote | Lignes réelles du catalogue pilote dans le modèle de collecte. | Kévin | ES-07 | Mapping des catégories. |
| Back-office ES | Parcours en espagnol, profil SAV, langue des devis, factures et notifications. | Kévin ; CKC pour les profils | ES-05, ES-12 | Administration en français. |
| Jalons | Sens du 18 décembre, jour du passage en production. | Kévin et CKC | ES-18, ES-19 | Tous les lots. |

## Chiffrage

Le PDF agence, pages 11 à 13, indique 78 jours-personne, plus 15 jours si l’option multilingue est retenue. Les 93 jours cités au cahier des charges et ce « +15 jours » restent des chiffres historiques : unité, portée et applicabilité aux trois langues es, en et ca à vérifier. La ligne Dealt de 5 jours est exclue. Ne pas additionner ce chiffrage aux lots des fiches. Les dates suivent la section Jalons.

## Sources

Les fiches ont été rédigées à partir du cahier client Distvallas ES et du PDF agence « Cloture-discount — nouveau pays (Espagne) », puis mises à jour avec les décisions du point client du 23 novembre 2026. Le fichier [sources/cdc.pdf](sources/cdc.pdf) est le cahier des charges déposé dans le dépôt. Jusqu’à une décision écrite contraire, le périmètre V1 et le tableau ci-dessus font foi.
