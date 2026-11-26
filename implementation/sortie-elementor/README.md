# Sortie progressive de Creative Elements

Audit du 26/11/2026 sur `C:\laravel\cloture-discount.es`, boutique locale `http://cloture-discount.es.test/`, boutique 1 `Districlos`.

Objectif : remplacer progressivement les blocs Creative Elements de l'accueil et du footer par des templates Smarty maison versionnés. Aucun remplacement n'est inclus dans cette passe.

## Methode et etat

- Depot : branche `dev`, remote `origin` = `https://github.com/VianneyCKC72/ckc-net-districlos.es.git`.
- Etat initial : arbre deja modifie hors audit (`img/`, `implementation/03-preproduction.md`, `implementation/06-configurateur.md`, overrides, theme, traductions, assets). Le diff de cet audit doit rester limite a `implementation/sortie-elementor/`.
- Fiches lues : `implementation/04-theme-cms.md`, `implementation/ES-15-traduction.md`, `implementation/12-performance.md`.
- Module identifie : `creativeelements`, Creative Elements - live Theme & Page Builder, version disque et base `2.12.0`, actif.
- Base locale : `districlos_es_local`, prefixe `ps_`.
- Langues : `es` id 1 active, `en` id 2 active, `fr` id 3 inactive, `ca` id 4 active. Le catalan est une copie castillane sur les themes observes.

Annexe detaillee : [`inventaire-creative-elements.csv`](inventaire-creative-elements.csv).

## Schema et inventaire

Tables confirmees par le code installe (`modules/creativeelements/classes/CEDatabase.php`) et par `SHOW TABLES LIKE 'ps_ce_%'` :

- `ps_ce_template`, bibliotheque de modeles enregistres.
- `ps_ce_theme`, `ps_ce_theme_shop`, `ps_ce_theme_lang`, Theme Builder.
- `ps_ce_content`, `ps_ce_content_shop`, `ps_ce_content_lang`, Content Anywhere. Aucun contenu present dans cette copie.
- `ps_ce_meta`, donnees builder et caches par UID CE.

Effectifs identifies :

- `ps_ce_template` : 70 modeles actifs en base, avant regroupement.
- `ps_ce_theme` : 24 lignes langue/boutique actives, regroupees en 6 groupes visuels publies ou affectes.
- Accueil/footer boutique 1 observes : 6 lignes langue actives (`Home` ES/EN/CA et `footer-site` ES/EN/CA), regroupees en 2 groupes visuels.
- Apres regroupement ES/EN/CA pour le perimetre visible boutique 1 : 1 bloc visuel accueil + 1 bloc visuel footer. EN a un contenu distinct ; CA est identique a ES par hash builder et HTML rendu.
- Templates imbriques : aucun widget `template` ni `template_id` detecte dans `_elementor_data`. Les templates de bibliotheque peuvent donc exister sans etre appeles.

Selection reelle :

- `CE_PAGE_INDEX` global = `1`, donc accueil boutique 1 = theme CE `page-index` ID 1, UID `1170101` en ES, `1170201` en EN, `1170401` en CA.
- `CE_FOOTER` global = `2`, donc footer boutique 1 = theme CE `footer` ID 2, UID `2170101` en ES, `2170201` en EN, `2170401` en CA.
- Boutique 2 a des overrides (`CE_FOOTER` = 3, `CE_PAGE_INDEX` = 6), hors bascule boutique 1.

Terminologie pour les prochaines passes : `Home` ID 1 et `footer-site` ID 2 sont des themes CE complets. Les 18 lignes cartographiees dans le corps de l'accueil sont des emplacements visuels observes a l'interieur du theme CE `Home` ID 1, pas 18 templates CE independants.

Requetes de lecture utiles :

```sql
SELECT id_module, name, version, active
FROM ps_module
WHERE name = 'creativeelements';

SHOW TABLES LIKE 'ps_ce_%';
DESCRIBE ps_ce_theme;
DESCRIBE ps_ce_template;
DESCRIBE ps_ce_meta;

SELECT id_shop_group, id_shop, name, value
FROM ps_configuration
WHERE name IN ('CE_PAGE_INDEX', 'CE_FOOTER', 'CE_HEADER')
ORDER BY name, id_shop_group, id_shop;

SELECT t.id_ce_theme, t.type, ts.id_shop, ts.active AS shop_active,
       tl.id_lang, l.iso_code, tl.title, CHAR_LENGTH(tl.content) AS html_chars
FROM ps_ce_theme t
JOIN ps_ce_theme_shop ts ON ts.id_ce_theme = t.id_ce_theme
JOIN ps_ce_theme_lang tl ON tl.id_ce_theme = t.id_ce_theme AND tl.id_shop = ts.id_shop
JOIN ps_lang l ON l.id_lang = tl.id_lang
ORDER BY t.type, t.id_ce_theme, ts.id_shop, tl.id_lang;

WITH RECURSIVE nodes AS (
  SELECT m.id AS uid,
         JSON_UNQUOTE(JSON_EXTRACT(jt.node, '$.widgetType')) AS widget,
         JSON_EXTRACT(jt.node, '$.settings') AS settings,
         JSON_EXTRACT(jt.node, '$.elements') AS children
  FROM ps_ce_meta m
  JOIN JSON_TABLE(m.value, '$[*]' COLUMNS (node JSON PATH '$')) jt
  WHERE m.name = '_elementor_data'
  UNION ALL
  SELECT n.uid,
         JSON_UNQUOTE(JSON_EXTRACT(jt.node, '$.widgetType')),
         JSON_EXTRACT(jt.node, '$.settings'),
         JSON_EXTRACT(jt.node, '$.elements')
  FROM nodes n
  JOIN JSON_TABLE(n.children, '$[*]' COLUMNS (node JSON PATH '$')) jt
  WHERE JSON_TYPE(n.children) = 'ARRAY' AND JSON_LENGTH(n.children) > 0
)
SELECT uid, widget, COUNT(*) AS count,
       GROUP_CONCAT(DISTINCT JSON_UNQUOTE(JSON_EXTRACT(settings, '$.module'))) AS modules
FROM nodes
WHERE widget IS NOT NULL
GROUP BY uid, widget
ORDER BY uid, count DESC;
```

## Carte accueil et footer

Sources de rendu :

- Corps accueil : `modules/creativeelements/views/templates/front/theme/index.tpl`, bloc `content`, variable Smarty `{$CE_PAGE_INDEX|cefilter}`.
- Footer : `modules/creativeelements/views/templates/front/theme/_partials/footer.tpl`, variable Smarty `{$CE_FOOTER|cefilter}`.
- Le theme natif contient aussi `themes/classic/templates/index.tpl` et `themes/classic/templates/_partials/footer.tpl`, mais ils sont court-circuites quand `CE_PAGE_INDEX` ou `CE_FOOTER` sont assignes.

Blocs observes sur `http://cloture-discount.es.test/` en desktop ES, apres defilement complet :

| Pos. | Repere visuel | Source reelle | Categorie | Donnees a preserver | Preuve | Chemin propose |
|---:|---|---|---|---|---|---|
| 1 | Emplacement promo vide `promo_frenchdays` | CE Home ID 1, widget `html` | origine a confirmer | Compte a rebours/promo si reactif | `.elementor-1170101 .elementor-element-1442cf8` | chemin propose `themes/classic/templates/_partials/home/promo-countdown.tpl` |
| 2 | Hero slider + CTA configurateur | CE + `tm_imageslider` + HTML lien `/configurateur` | bloc mixte | Slider, CTA, liens par langue | `.elementor-element-1458001a`, module `tm_imageslider` | chemin propose `themes/classic/templates/_partials/home/hero-configurator.tpl` |
| 3 | Reassurance services | CE + module `blockreassurance` | bloc mixte | Promesses, pictos, textes traduits | `#elm-banner-services` | chemin propose `themes/classic/templates/_partials/home/reassurance.tpl` |
| 4 | Paiement en plusieurs fois | CE `text-editor` | rendu par CE | Texte credit/paiement, legal | `.elementor-element-5791992a` | chemin propose `themes/classic/templates/_partials/home/payment-installments.tpl` |
| 5 | Intro SEO accueil | CE `heading` + `text-editor` | rendu par CE | Texte SEO, liens internes | `#bloc_text_seo_home` | chemin propose `themes/classic/templates/_partials/home/intro-seo.tpl` |
| 6 | Cartes categories desktop/mobile | CE `image`, `icon-box`, `call-to-action` | rendu par CE | Images, remises, liens categories | `.elementor-element-8151445`, mobile `.elementor-element-289e4d04` | chemin propose `themes/classic/templates/_partials/home/category-shortcuts.tpl` |
| 7 | Titre Notre selection | CE `text-editor` | rendu par CE | Titre/sous-titre | `.elementor-element-35e26a94` | chemin propose `themes/classic/templates/_partials/home/selection-heading.tpl` |
| 8 | Produits Notre selection | CE `product-box` | bloc mixte | Produits, prix, avis, promotions | `.elementor-element-d756b0a` | chemin propose `themes/classic/templates/_partials/home/selection-products.tpl` |
| 9 | Banniere partenaire FDJ | CE `html` | rendu par CE | Images responsives, lien CMS | `.elementor-element-22ade95` | chemin propose `themes/classic/templates/_partials/home/fdj-banner.tpl` |
| 10 | Titre kits prets a poser | CE `text-editor` | rendu par CE | Titre/sous-titre | `.elementor-element-40cfdd49` | chemin propose `themes/classic/templates/_partials/home/kits-heading.tpl` |
| 11 | Carousel kits | CE `product-carousel` | bloc mixte | Produits, prix, avis, promotions | `.elementor-element-597a68ca` | chemin propose `themes/classic/templates/_partials/home/kits-carousel.tpl` |
| 12 | Magasins en France | CE `html` + `text-editor` | rendu par CE | Image de fond, lien magasins, textes | `.elementor-element-65813dcb` | chemin propose `themes/classic/templates/_partials/home/stores-card.tpl` |
| 13 | Titre service de pose | CE `text-editor` | rendu par CE | Texte promo | `.elementor-element-1770ca9` | chemin propose `themes/classic/templates/_partials/home/installation-promo-title.tpl` |
| 14 | Service de pose | CE `icon`, `text-editor`, `button` | rendu par CE | CTA, conditions, blocs mobile | `.elementor-element-96ae77e`, mobile `.elementor-element-df09043` | chemin propose `themes/classic/templates/_partials/home/installation-service.tpl` |
| 15 | Service client + espace Pro | CE `text-editor`, `button`, `html` | rendu par CE | Telephone, horaires, lien pro, tracking | `#section-service-client` | chemin propose `themes/classic/templates/_partials/home/customer-service-pro.tpl` |
| 16 | SEO clotures/grillages | CE `text-editor` | rendu par CE | Texte SEO, liens internes | `#bloc-seo-footer` | chemin propose `themes/classic/templates/_partials/home/seo-fences.tpl` |
| 17 | SEO brise-vue/portails | CE `text-editor` | rendu par CE | Texte SEO, liens internes | `.elementor-element-eb0aa4d` | chemin propose `themes/classic/templates/_partials/home/seo-privacy-gates.tpl` |
| 18 | Avis clients | CE + module `ckcproductreviews` | bloc mixte | Widget avis, carrousel, liens avis | `.elementor-element-826041c`, module `ckcproductreviews` | chemin propose `themes/classic/templates/_partials/home/customer-reviews.tpl` |
| 19 | Footer principal | CE Footer ID 2 | rendu par CE | Logo, texte, reseaux, listes, liens cookies | `footer .elementor-2170101` | chemin propose `themes/classic/templates/_partials/footer-main.tpl` |

Raccordement propose : les chemins `themes/classic/templates/_partials/home/*.tpl` seront appeles depuis un override theme de `modules/creativeelements/views/templates/front/theme/index.tpl` pendant la transition, puis depuis `themes/classic/templates/index.tpl` quand `CE_PAGE_INDEX` ne portera plus le corps d'accueil. Le chemin `themes/classic/templates/_partials/footer-main.tpl` sera appele depuis `themes/classic/templates/_partials/footer.tpl` apres desactivation ou remplacement de `CE_FOOTER` pour la boutique 1.

Observation mobile 390 x 844 : l'ordre visuel reste identique, avec variantes CE mobiles pour les categories, le service de pose et des hauteurs tres differentes. A verifier a nouveau a chaque bascule.

Arbitrage contenu avant creation de templates : `Magasins en France`, la banniere partenaire FDJ et le paiement fractionne contiennent encore des mentions France/FR ou des contraintes commerciales/legales. Ces blocs ne doivent pas etre figes en Smarty avant validation du contenu ES/EN/CA a conserver.

Variantes langues :

- EN : meme theme Home ID 1, UID `1170201`, contenu distinct et partiellement traduit.
- CA : UID `1170401`, hash identique a ES pour le builder et le HTML rendu ; contenu castillan/francais copie.
- Footer CA : UID `2170401`, hash identique a ES.

Footer hors accueil :

- Categorie 94 `http://cloture-discount.es.test/94-kit-cloture-rigide-a-sceller` : meme footer `footer .elementor-2170101`.
- Produit 1267 `http://cloture-discount.es.test/cloture-rigide/1267-panneau-rigide.html` : meme footer `footer .elementor-2170101`.
- Conclusion : pour la boutique 1, le footer est un composant partage via `CE_FOOTER=2`, pas un simple duplicat visuel de l'accueil.

## Mesure de depart

Accueil ES `http://cloture-discount.es.test/`, desktop, viewport DevTools `2074x1166`, DPR 1, cache navigateur desactive via CDP, page defilee jusqu'au footer.

- Reponse HTML brute par `curl.exe` : HTTP 200, `962016` octets, `text/html; charset=utf-8`.
- DOM apres rendu/scroll : `7025` noeuds, `1052966` octets pour `document.documentElement.outerHTML`.
- CSS/JS exposes par Performance API : 25 ressources, `1303596` octets transferes, `1300896` octets encodes, `4771791` octets decodes.
- Ressources CSS/JS attribuables directement a Creative Elements : 0 fichier separe expose. Le module passe par le cache combine du theme.
- Fichiers combines charges : `/themes/classic/assets/cache/theme-6de63713173.css` (`294454` octets transferes) et `/themes/classic/assets/cache/bottom-41bf5813172.js` (`612727` octets transferes).
- Inline CE visible : `ceFrontendConfig`, 627 caracteres. Le HTML rendu contient les marqueurs `ce-theme-1`, `elementor-1170101` et `elementor-2170101`.

Interpretation : remplacer un bloc peut baisser le poids HTML et le nombre de noeuds, mais ne prouvera pas a lui seul le retrait des CSS/JS CE tant que `creativeelements` reste charge globalement et que les assets sont combines.

## Ordre de migration propose

1. Migrer le dernier bloc d'accueil `Avis clients`, car il est autonome, facile a comparer, en fin de flux, et le module `ckcproductreviews` peut rester la source dynamique.
2. Migrer les blocs statiques de bas d'accueil (`seo-fences`, `seo-privacy-gates`) une fois les textes valides en ES/EN/CA.
3. Migrer les blocs statiques simples de haut d'accueil (`payment-installments`, titres de sections).
4. Migrer les blocs mixtes produits/categories en preservant les donnees catalogue et avis.
5. Traiter le footer comme composant partage boutique 1, seulement apres validation de sa portee sur les pages principales.

Fiche premier candidat :

- Bloc : `Avis clients`.
- Source actuelle : CE Home ID 1, UID ES `1170101`, section `.elementor-element-826041c`, widget `ps-widget-module`, module `ckcproductreviews`, hook `displayHome`.
- Chemin propose : `themes/classic/templates/_partials/home/customer-reviews.tpl`.
- Appel propose en transition : override theme du template module `themes/classic/modules/creativeelements/views/templates/front/theme/index.tpl`, juste apres `{$CE_PAGE_INDEX|cefilter}`, pendant que la section avis est retiree du JSON CE. A terme, appel depuis `themes/classic/templates/index.tpl` quand `CE_PAGE_INDEX` n'est plus utilise pour le corps d'accueil.
- Donnees a conserver : widget avis, carousel, libelles traduits, liens vers avis, scripts eventuels du module.
- Retour arriere : restaurer le rendu CE d'origine pour les trois UIDs Home, desactiver le rendu Smarty du partial, vider/regenerer les caches concernes, puis verifier qu'un seul bloc avis apparait. Ne pas toucher au module `ckcproductreviews`.

## Deroule reutilisable

- [ ] Identifier le template source, ses dependances et ses traductions existantes.
- [ ] Relever les textes, liens, medias et comportements a conserver.
- [ ] Creer le `.tpl` maison et raccorder ses donnees au mecanisme existant.
- [ ] Rendre les libelles traduisibles avec la convention Smarty du theme : exemple verifie `{l s='Vous trouvez moins cher ailleurs ? Nous vous remboursons la différence.' d='Shop.Theme.Custommodules'}` dans `themes/classic/templates/_partials/ce-templates/left-column-12.tpl`. Catalogues concernes : `themes/classic/translations/es-ES/ShopThemeCustommodules.es-ES.xlf`, `themes/classic/translations/en-US/ShopThemeCustommodules.en-US.xlf`, `themes/classic/translations/ca-ES/ShopThemeCustommodules.ca-ES.xlf`.
- [ ] Generer les liens internes avec `$link` et la langue courante, exemple verifie `{$link->getModuleLink('opartdevis', 'simplequotation', [], true, $language.id)}` dans `themes/classic/templates/_partials/ce-templates/left-column-12.tpl`.
- [ ] Basculer uniquement ce bloc, avec retour a l'ancien rendu.
- [ ] Verifier ES/EN/CA, desktop/mobile, liens, tracking, absence de double rendu et portee boutique 1.
- [ ] Comparer affichage et mesures avant/apres.

Origines encore a confirmer : le role exact de l'emplacement `promo_frenchdays`, les reglages internes des widgets CE `product-box` et `product-carousel`, le tracking lie aux CTA, et la part exacte de Creative Elements dans les fichiers CSS/JS combines du theme.
