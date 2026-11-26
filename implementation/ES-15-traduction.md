# ES-15 — Préparer et traduire Distvallas en castillan avec CKC Translate

Fiche d’exécution complémentaire à 11 — Langue et SEO. Boutique de travail : cloture-discount.es.test. Domaine de lancement retenu : distvallas.es. L’anglais et le catalan relèvent d’ES-16. Le pilote ES (produit 1267, `product_description`) reste le socle ; sa relecture a relevé des corrections, la validation du corpus ES est en cours.

Constat du 23 novembre 2026, base locale `districlos_es_local`, préfixe `ps_`. **Pilote FR → ES réalisé sur le seul produit 1267** (`product_description`, boutique 1). Le reste du catalogue n’est pas traité : les phases 3 et 5 restent ouvertes. Texte à faire relire par le relecteur hispanophone avant toute extension. Chaque phase peut servir de tâche Cursor indépendante.

## Module vérifié

- Disque et `ps_module` (id 315) : ckctranslate **2.17.8**, actif. Activé sur la boutique **1 Districlos** (`cloture-discount.es.test`) et la boutique **2 Espace pro** (`pro.cloture-discount.es.test`).
- Contrôleur BO : onglet `AdminCkcTranslate` (id 599, actif, parent Modules). La page du module ne fait que lier vers cet onglet. Runner : `CkcTranslateJobRunner`.
- Réglages globaux (`id_shop` vide), communs aux deux boutiques. File de travail : `modules/ckctranslate/var/queues/`, un fichier par job, employé et boutique.

## 1. D’où vient le français

Langues avant le pilote : **1 `es` Español, active, es-ES** ; **2 `en` Anglais, inactive, en-US**, liées aux boutiques 1 et 2. Aucune langue `fr`. Le français du catalogue était dans les lignes étiquetées `es` (`id_lang` 1), boutiques 1 et 2.

Langue de travail créée le 23 novembre 2026 : **3 `fr`, « Français (travail) », fr-FR, inactive**, liée aux boutiques 1 et 2, par `Language::add()` sans pack de traduction. L’ajout a copié par `INSERT IGNORE` les lignes `id_lang` 1 dans les **316 tables `*_lang`** des deux boutiques. La langue 3 est donc une copie datée du 23 novembre 2026 de tout le français de la base, pas seulement du produit 1267. Contrôles : `es` et `en` inchangés (somme CRC produits et catégories identique), `PS_LANG_DEFAULT` = 1, `es` et `fr` identiques sur 1267 pour les deux boutiques. En vitrine : aucun `hreflang`, aucun sélecteur, aucun lien `/fr/` ; `/fr/` et `/en/` répondent 404.

Échantillons. Décision pour `id_lang` 1 avant le pilote : copier le français avant d’écrire la cible. Seul le produit 1267 a ensuite été écrit.

- Boutiques 1 et 2, produit 1267 (actif, catégorie par défaut 3), nom, résumé, description, slug, meta titre. Langue lue : `es` 1, français « Panneau grillage rigide », slug `panneau-rigide`, HTML avec lien `/3-cloture-rigide` et classe `descr_product_distri`. Meta description vide.
- Mêmes champs, langue `en` 2 : anglais « BRICO+ Rigid Wire Mesh Fence Panel Districlos », meta description remplie. Préservé, hors cible.
- Boutiques 1 et 2, catégorie 3 (active, parent 2), nom, description, metas, slug. Langue lue : `es` 1, français « Grillage rigide », slug `cloture-rigide`. Non traitée.
- Catégorie 3, `en` 2 : « Rigid Fence Panels », slug `rigid-fence-panels`, préservé. Boutique 2 : SEO anglais tronqué (`rigid-fenc`, « Rigid Fenc », « Discover d »), à ne pas utiliser comme modèle.

`product_description` n’écrit que `description_short` et `description`. Nom, metas, slug et mots-clés restent intacts.

## 2. Réglage back-office

Réglage appliqué le 23 novembre 2026 (global, donc visible des deux boutiques ; clé API non modifiée, présente depuis avant le pilote et non recopiée ici) :

- Source `fr` (id 3), cible `es` (id 1), pays « España (castellano de España) », mots-clés pays vidés (les anciens étaient en anglais).
- Modèle `gpt-4.1` conservé, température 0,25, jetons max 15 000, champs manquants seulement 1, **lot 1**, filtre **`ids` = `1267`**.
- Prompt global : texte de la fiche en castillan. Prompt du job : traduction fidèle du résumé et de la description, HTML, liens, classes, mesures et références conservés. Restrictions : ne pas traduire références, codes RAL, valeurs ni unités ; ne rien inventer ; laisser tels quels les mentions de la France, du réseau de dépôts et des offres locales. Glossaire provisoire non validé : panneau rigide → panel rígido, poteau → poste, hauteur → altura.
- Ancien réglage (avant pilote) : source 1, cible 2, pays US, mots-clés anglais, filtre `all`, lot 10. Il aurait traité tous les produits actifs.

**À remettre à jour avant tout autre lancement** : le filtre `ids` = `1267` et la source `fr` restent enregistrés. Un lancement par le BO avec ces valeurs reprendrait le produit 1267 ; avec un autre filtre, il toucherait d’autres contenus.

Fonctionnement vérifié dans le runner pour `product_description` :

- Filtre `ids` : `getFilteredSql` ajoute `id_product IN (...)` seulement si le type est `ids` et la liste non vide ; sinon tout le catalogue actif (720 produits). Ce SQL ne sert qu’à créer `product_desc_e{employé}_s{boutique}_items.json`. Un fichier présent n’est pas recalculé sans réinitialisation. Le lot et le rechargement automatique enchaînent toute la file : seule une file vérifiée à un élément borne l’essai.
- Champs manquants seulement : la file retient le produit si `description` ou `description_short` est vide ou identique à la source ; il n’est ignoré que si les deux champs sont remplis et différents après `strip_tags`. L’écriture remplace les deux champs : un résumé déjà en castillan serait écrasé si la description est encore française. Aucun historique de succès ne protège ce job.
- La langue cible n’est nommée nulle part dans le code : elle vient du prompt global, du prompt du job et du pays. Les réglages d’origine (US, mots-clés anglais) risquaient de produire de l’anglais.
- Défaut corrigé : l’`UPDATE` de `product_lang` n’était pas filtré par `id_shop` et aurait modifié aussi la ligne es de la boutique 2. Correctif d’une ligne dans `runProductDescription`, intégré sur `dev` au commit `504f26fda` (branche `feature/es-15-ckctranslate-shop-scope`). Les autres jobs gardent le défaut (par exemple `product_seo`).

Ton, glossaire et prompt global restent à faire valider par le relecteur hispanophone. Contrôler le résultat après normalisation.

Proposition de prompt global à relire :

Traduce del francés al español de España para Distvallas. Utiliza el glosario aprobado y un tono claro, preciso y natural. Conserva las referencias comerciales, los códigos RAL, los valores numéricos, las unidades, las variables y la estructura HTML o JSON solicitada. Respeta las claves y los marcadores. Mantén el significado técnico. No inventes prestaciones, precios, plazos, cobertura de entrega ni garantías. Devuelve únicamente el JSON con los campos solicitados por el trabajo.

Glossaire de départ à arbitrer : « panneau rigide » → « panel rígido », « poteau » → « poste », « hauteur » → « altura ». Faire préciser en contexte « grillage », « soubassement » et « scellement ». Garder un exemple validé par famille. Signaler pour adaptation commerciale les mentions France, les réseaux de dépôts et les offres locales.

## 3. Cartographier les jobs et les contenus restants

Pour chaque ligne, relever le propriétaire du contenu, le volume, les champs écrits, le filtre pris en charge et le statut : applicable, déjà relu, absent de la V1 ou à traiter séparément. Phase non faite.

- Caractéristiques et attributs — `features`, `attributes`. Conserver IDs, codes et mesures. Coordonner avec ES-09 : le configurateur peut rechercher un attribut par son libellé localisé.
- Produits et catégories — `product_description`, `category_description`, puis `product_seo`, `category_seo`. Descriptions HTML, noms, métas et slugs. Identifier les URL affectées avant les jobs SEO.
- Pages et accueil — `cms`, `system_pages`, `creative_elements`, `ce_meta`, `evercontentseo`. Séparer texte visible, métas et données Elementor. Préserver clés JSON, widgets, médias et liens. Pages juridiques soumises à validation client avant publication.
- Parcours client — `reassurance`, `carrier_delays`, `order_states`, `ets_cfu`. Valider délais et statuts commerciaux, champs, messages, variables et e-mails de formulaire. Prévisualiser avec des données fictives. Avant de traduire en masse les formulaires `ets_cfu` et leurs e-mails, identifier ceux qui resteront en service et les contenus à reprendre dans le module maison de formulaire (ES-06).
- Modules éditoriaux — `brand_reviews`, `ckc_labels`, `ckc_realisation`, `responsivegallery`, `hellowork_jobs`. Vérifier installation et pertinence V1. Écarter les données personnelles de l’envoi IA. Faire valider l’usage des avis avant traitement.
- Aide produit — `product_faq`, `product_guide`. Vérifier les tables présentes. Ces jobs peuvent créer des tables de langue ; prévoir cette opération avant de les tester.
- Sans job confirmé — thème Classic, modules, JavaScript, mégamenu, pied de page, images avec texte, blog, configurateur, filtres, erreurs, paiement, compte, devis, factures et e-mails transactionnels. Identifier la vraie source : catalogue de traductions PrestaShop, BO du module, template, JS, média ou CMS externe. Exemple déjà observé : bouton « Add to cart ».

## 4. Piloter sur un seul contenu

**Pilote réalisé le 23 novembre 2026 à 11:19, produit 1267, boutique 1, job `product_description`.**

- Sauvegardes hors dépôt avant écriture : `ps_product_lang`, `ps_product` et `ps_product_shop` du produit 1267, `ps_lang`, `ps_lang_shop`, clés `CKCTRANSLATE_*` modifiées (sans la clé API), plus grand `id` de l’historique (25 352), empreintes et sommes CRC de référence. Dossier `es15-pilot-20261123-111110` du dossier de fichiers de l’agent. Pas de sauvegarde SQL dans Git.
- Exécution : script PHP jetable hors dépôt, contexte boutique 1, **un seul appel** de `run('product_description')`, sans rechargement automatique. Classes du module chargées depuis le worktree pour inclure le correctif. Pas de passage par le BO, donc file d’employé 0 et non celle d’un employé réel.
- File vérifiée avant l’appel : `product_desc_e0_s1_items.json` = `[1267]`, total 1, restant 1 ; liste d’IDs éligibles du SQL exactement `[1267]` ; 0 après. Fichier de file supprimé.
- Statut : succès. Historique `ckctranslate_history` n° 25353, `product_description`, produit 1267, `success`, modèle `gpt-4.1`, « Translated successfully ». Coût estimé du module : **0,3000** par élément, valeur fixe, non mesurée. L’usage réel de l’API n’est pas enregistré.
- Avant → après, résumé : `<!-- Description courte PRO --> <p>Nos panneaux de <a href="/3-cloture-rigide">grillage rigide</a> disposent d'un <strong> système de fixation sans supports</strong>…` devient `<!-- Descripción corta PRO --> <p>Nuestros <a href="/3-cloture-rigide">paneles de malla rígida</a> cuentan con un <strong>sistema de fijación sin soportes</strong>…`.
- Avant → après, description : `…installez une clôture grillage rigide de <strong>qualité professionnelle</strong>. Le panneau de clôture délimite votre terrain…` devient `Para reforzar la seguridad de sus espacios exteriores, instale una valla de malla rígida de <strong>calidad profesional</strong>. El panel de valla delimita su terreno…`.
- Structure : description, 78 balises avant et après, séquence identique ; résumé, 12 balises avant et après, seule différence le commentaire HTML traduit. Nombres identiques (5 dans la description, 0 dans le résumé). Liens identiques, y compris leurs URL françaises. Aucun caractère typiquement français dans le texte espagnol. Longueurs : résumé 449 → 434, description 2847 → 2744 caractères.
- Vitrine : `/cloture-rigide/1267-panneau-rigide.html` répond 200, texte en castillan, classe `descr_product_distri` présente, aucun reste des phrases françaises. Pas de `hreflang`.
- Intégrité : boutique 2 (es), langue 3 `fr` et langue 2 `en` identiques à la référence par empreinte ; nom, metas et slug de 1267 inchangés ; seules les sommes CRC es des produits ont bougé, rien d’autre en catégories. `product.date_upd` de 1267 est passé du 17 novembre 2026 15:55:47 au 23 novembre 2026 11:19:27 ; `product_shop.date_upd` n’a pas changé.
- Retour arrière ciblé, sans restaurer la base : réappliquer sur les lignes es de 1267 le résumé, la description et `date_upd` de la sauvegarde ; remettre les clés `CKCTRANSLATE_*` sauvegardées ; supprimer les lignes d’historique au-dessus de l’`id` 25352 ; si la langue de travail est abandonnée, supprimer les lignes `id_lang` 3 des 316 tables, puis `ps_lang_shop` et `ps_lang`, et remettre l’auto-incrément à 3.

Limites et suites :

- Relecture en castillan par le relecteur ES non faite. Le glossaire est provisoire. Les URL internes (`/3-cloture-rigide`) et le slug du produit restent en français : traitement SEO à part.
- Reprise avec le même périmètre non testée. D’après le runner, 1267 n’est plus éligible : les deux champs cibles sont remplis et différents de la source, donc hors file et ignoré s’il y était. Confirmé en rejouant le SQL d’éligibilité du runner : 0 ligne. Une description laissée vide ou identique au français serait retraitée, et le résumé relu avec elle.
- Correctif intégré sur `dev` au commit `504f26fda`. Le pilote a été exécuté en CLI sur la boutique 1. Le lancement depuis le BO reste à tester.
- Valider séparément une catégorie et un job SEO avant d’élargir.

Désigner le relecteur ES et choisir une copie de recette isolée des autres chats avant la vague suivante. Après accord, lancer d’abord la reprise du même périmètre, puis une catégorie et un job SEO.

## 5. Traiter les vagues validées et réceptionner

Regrouper les IDs par famille ou type de contenu. Confirmer la portée réelle du filtre pour chaque job. Pour un job global, tester sur copie isolée et relever toute la file avant lancement. Un opérateur suit la file jusqu’à son terme.

Pour chaque vague, garder un bilan court : job, IDs ou filtre, éligibles, succès, ignorés, erreurs, coût estimé, relecteur, corrections et reprise. Contrôler quelques cibles déjà adaptées et les sources FR témoins.

Vérifier les hooks en vitrine : URL produit et variante en fiche et listing, formulaires ETS CFU, carrousels Creative Elements. Examiner les traitements historiques anglais de CkcMenuCategoryUrls et CkcTranslateSlugRepair avant toute exécution ou adaptation.

Rejouer accueil → mégamenu → catégorie → produit → déclinaison → panier, puis les formulaires et le configurateur. Chercher les résidus FR/EN, images textuelles et liens vers FR/BE. Valider les URL, slugs uniques, redirections, canoniques, maillage et sitemap avec la fiche ES-15. Garder l’indexation publique fermée avant lancement.

Obtenir la validation native et commerciale des pages prioritaires, et celle des textes juridiques par le client. Documenter les exceptions et leur responsable. Versionner uniquement les documents et corrections de code explicitement validés, dans des commits ciblés.

## Recette

23 novembre 2026 : ckctranslate 2.17.8 actif sur les boutiques 1 et 2 ; langue de travail `fr` (id 3, inactive, 404 en vitrine) ; produit 1267 traduit en castillan, file à un élément, un appel, statut `success`, rendu 200 sans reste français, boutique 2, `fr` et `en` intactes. Non fait : relecture native, reprise, passage BO, catégorie et SEO.

23 novembre 2026 : aperçu ES du parcours accueil, mégamenu, catégorie 153, fiche 1267 ; libellés de thème dans `themes/classic/translations/es-ES/`, mégamenu, catégories 153 et 3, nom et méta du produit 1267 et réassurance mis à jour en base ; boutique 2, `fr`, `en` et description ES du 1267 inchangées (empreintes avant/après identiques).

23 novembre 2026 : lot 2 ES ; XLF es-ES complétés (livraison, stock par magasin, avis, assistant, pied de page, caractéristiques du thème), gabarit « Besoin spécifique ? », accueil et pied de page Creative Elements (données et cache CE), caractéristiques et valeurs du 1267, groupes et valeurs d'attributs, libellés des filtres des recherches 1 et 14, script A/B `abclos` désactivé en local (`ABCLOS_ENABLED` 0, global) ; boutique 2, `fr`, `en` et recherches 61/72 inchangées (empreintes identiques) ; attributs et caractéristiques partagés avec la boutique 2. Restent en français : promotions et mentions françaises (TVA, crédit, horaires), textes SEO de l'accueil, contenu complet du mégamenu hors parcours, guide de mesure, noms des autres produits (en attente de validation), configurateur, images, bannière Axeptio. Non fait : relecture native des termes.
23 novembre 2026 : sélecteur de langue ES / EN / CA ; langue `ca` (ca-ES) créée en base avec copie du contenu espagnol (id 4, boutiques 1 et 2), `en` activée ; XLF `themes/classic/translations/ca-ES/` copiés de es-ES (le catalan s'affiche en castillan jusqu'à traduction) ; données Creative Elements dupliquées vers la langue 4 (598 lignes) ; préfixes `/en/` et `/ca/` actifs, `es` reste sans préfixe ; contrôlé boutique 1 (accueil, catégorie 153, fiche 1267, liens du sélecteur, hreflang) ; boutique 2 non testée en HTTP (hôte local absent) ; retour arrière SQL conservé hors dépôt. Non fait : traduction catalane, contrôle de la boutique 2 dans le navigateur.
25 novembre 2026 : navigation 153 ; libellé du mégamenu (`ets_mm_block_lang` 126, es) et nom de la catégorie 153 (`ps_category_lang`, boutique 1, es) passés de « al detalle » à « Malla rígida por piezas » (fil d'Ariane, H1 et lien du menu alignés, `link_rewrite` et lien du bloc inchangés) ; titre du panneau mobile « Menu » rendu traduisible dans `themes/classic/modules/ets_megamenu/views/templates/hook/menu-html.tpl` (« Menú » en es-ES et ca-ES) ; contrôlé bureau (clic sur le lien du menu, URL `/153-grillage-rigide-au-detail`, H1 identique, 20 cartes) et mobile 390 px (libellé, lien, H1 et fil d'Ariane lus dans le DOM, ouverture tactile du panneau non reproduite dans l'outil) ; les 20 vignettes produit renvoient 404 en local. Non fait : métas, description de la catégorie, valeurs de filtre et autres libellés du panneau (Accessoires, Kits) restent en « al detalle » ou en français ; boutique 2 non concernée.

26 novembre 2026 : filtres couleur des kits 94–97 clos. Noms de langue 1 des attributs 28, 480623 et 480657 passés à « Galvanizado », « Madera clara » et « Gris claro » ; langues 2, 3 et 4, codes couleur et identifiants inchangés. Réindexation limitée aux critères 1236 (recherche 11) et 1271, 1275 (recherche 13) : les trois libellés restent castillans, les URL `galvanise`, `bois_clair` et `gris_clair` aussi. Sélections inchangées : 1236 → 1172, 1173, 1270 ; 1271 → 1956, 2248 ; 1275 → 2248 ; témoin « Verde 6005 » (critère 1389, catégorie 94) → 1164, 1269, 1186. Le nom espagnol est partagé avec la boutique 2. Les autres copies de ces attributs, dans les recherches 10 et 12, restent en français.
