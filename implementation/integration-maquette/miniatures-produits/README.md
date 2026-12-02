Miniatures produit · Accueil et listes Distvallas
Objectif. Reprendre la carte de la maquette tout en conservant les informations commerciales que PrestaShop et les modules fournissent pour chaque produit. La première intégration concerne l’accueil de la boutique 1. Les listes sont un second périmètre à tester explicitement.

Emplacement proposé dans le dépôt : implementation/integration-maquette/miniatures-produits/README.md.

Relevé du 2 décembre 2026. Maquette `https://districlos.vercel.app/`, feuille `assets/index-2hFxPWJP.css`, clone `C:\laravel\districlos-preview` au SHA `c27dd29`. Boutique locale `http://cloture-discount.es.test/`, boutique 1, langue ES. Style calculé dans le navigateur. Les jetons de couleur, le rayon et les espacements déjà décrits sont dans [02-regles-visuelles.md](../02-regles-visuelles.md) ; ce document ne les répète que pour nommer le sélecteur mesuré.
1. Carte de référence
De haut en bas, la carte « Poste Tempo para malla rígida » se lit ainsi :
Élément	Rendu visible dans la maquette
Surface	Fond général ivoire. Le cadre du visuel, beige légèrement plus foncé et arrondi, occupe presque toute la largeur.
Photo	Référence fournie pour l’image : 441 × 458 px, soit un format légèrement plus haut que large. Le poteau noir est centré horizontalement et rejoint le bord inférieur. Conserver ce ratio comme référence du cadre adaptable. Le mode de recadrage reste à mesurer sur plusieurs produits.
Promotion	Badge compact rose vif en haut à gauche, texte blanc gras « −5 % ».
Nom et avis	Nom sombre en gras, aligné à gauche sous l’image. À la ligne suivante, cinq étoiles dorées, puis « 4,8/5 · 369 opiniones » en petits caractères gris.
Pied	Un espace sépare les avis d’un filet horizontal fin. Dessous, prix remisé rose « 13,34 € », suivi du prix initial « 14,04 € » gris barré. À droite, bouton bleu canard arrondi « Ver el producto », texte blanc gras et flèche.


Les captures complètes font 456 × 618 px pour la maquette et 277 × 561 px pour l’existant. Elles incluent aussi les textes et le bouton. Les prix, avis et pourcentages cités illustrent les états à reproduire.
2. Contrat avec la carte PrestaShop
La carte actuelle du kit Pro+ montre pourquoi une miniature de poteau seule ne suffit pas à valider le composant.
Donnée	Règle à préserver sur l’accueil et les listes
Campagne	La capture affiche « BLACK2WEEKS −5% » en haut à gauche. Identifier le module, le hook ou le partial qui fournit ce badge et ses conditions. Préserver son rendu lorsqu’il est éligible. Si la même remise arrive aussi via le badge natif, définir une seule représentation de cette remise.
Image tag-web-price	Dans l’exemple, un pictogramme rose en forme d’étiquette avec un euro occupe le coin supérieur droit. Retrouver l’image et son émetteur. Conserver sa condition d’affichage, sa ressource et son éventuelle interaction. Tester sa coexistence avec le badge campagne à gauche.
Déclinaisons et hauteur	Quatre pastilles couleur apparaissent au bas du visuel du kit. Conserver la variante sélectionnée et le comportement existant au clic ou au clavier. Sous le nom, prévoir la plage de hauteur quand elle existe.
Prix principal	Le kit affiche « À partir de 64,63 € TTC ». Respecter la devise, la fiscalité, le tarif du groupe client et la condition réelle de prix « à partir de ». N’afficher l’ancien prix barré que si les données le justifient.
Prix au mètre linéaire	Réserver une ligne secondaire sous le prix principal lorsque la source produit la fournit. Exemple de la capture : « Soit 22,02 € / ml ». En ES, un libellé possible est « 22,02 €/m lineal », à harmoniser avec le catalogue. Réutiliser la valeur et l’arrondi existants ; ne jamais déduire ce prix d’une hauteur ou d’une longueur affichée.
Avis et lien produit	Préserver note, nombre d’avis et destination de la fiche dans la langue active. Le bouton doit rester atteignable sur une carte étroite avec nom long, variantes et deux lignes de prix.


Tester séparément un produit simple, un kit avec prix au mètre, une promotion et un produit sans avis. Un champ facultatif absent libère sa place. L’alignement des pieds de carte doit aussi être contrôlé entre voisins de hauteurs de texte différentes.
3. Audit à compléter dans le dépôt
- [x] Partir du rail A06, puis relever les autres appels réels sur l’accueil, les catégories 94 et 153, et les résultats de recherche. Pour chacun : partial effectivement servi, module qui fournit les données, différences de balisage et feuille de style chargée. Point de départ : themes/classic/templates/catalog/_partials/miniatures/product.tpl. Vérifier si une carte Creative Elements ou une surcharge de module contourne ce partial.
- [x] Suivre une carte avec campagne et tag-web-price du HTML rendu jusqu’au hook, au template ou au champ source. Identifier de la même façon le prix au mètre linéaire. Consigner les chemins, les conditions et une référence de produit testable. Vérifier la disponibilité des mêmes données dans le rail d’accueil.
- [x] Mesurer sur le prototype le fond de la carte et du cadre, les couleurs des textes et du bouton, les rayons, les marges, le ratio et le positionnement de l’image, la taille et la graisse de chaque texte, l’interligne, le filet et les alignements. Le relevé visuel existant indique 16 px d’écart et 13 px au-dessus du pied de prix ; rattacher chaque valeur au sélecteur réellement concerné.
- [x] Relever les états standard, survol, focus clavier et tactile, toute transition et le comportement en mouvement réduit. Distinguer une animation du rail d’un effet propre à la carte.
- [x] Mesurer au minimum en bureau 1440 px, tablette portrait 768 × 1024, tablette paysage 1024 × 768, mobile portrait 390 × 844 et mobile paysage 844 × 390. Pour chaque largeur : largeur réelle de carte, rail ou grille, taille d’image, lignes du titre, placement des badges et position du CTA avec prix au mètre. Noter les seuils réellement observés.
- [x] Décision écrite : première variante d’accueil sous `.mq`, comme `E09`, sans modifier `product.tpl` en place. Les listes restent hors de cette passe tant que le prix au mètre et les badges n’y arrivent pas par le même contrat.
- [ ] Filtres et pagination après remplacement d’une liste en AJAX. Aucun partial de liste n’a été remplacé dans cette passe.
4. Sélecteurs mesurés sur la maquette
Carte : `article.pc`. Cadre : `.shot`. Photo : `.media` (ratio 720/749, R-14). Nom : `.name`. Avis : `.rate`. Pied : `.price`. Bouton : `.see`. Pastilles : `.tag`.

`article.pc` est transparent. Le beige du cadre est le fond de `.shot` (jeton `tile`, R-10), rayon 10 px. L’écart de 16 px déjà noté en R-09 est le `gap` de `article.pc` (`gap-4`). Les 13 px au-dessus du prix sont le `padding-top` de `.price` (`pt-3.25`), avec un filet `border-top` de 1 px (`line`, R-10) et un écart de 10 px entre le prix et le bouton. Aucun écart avec R-09.

Nom : Archivo, 17 px, graisse 600, interligne 21,76 px, interlettrage −0,255 px, couleur `text`. Écart sous le nom : 7 px. Prix : 24 px, graisse 600 ; le prix remisé prend `promo`, l’ancien prix 14 px, `muted`, barré. Bouton `.see` : 38 px de haut, rayon 8 px, fond `teal`, texte 13 px / 600, marges internes 14 px. Le survol mesuré passe le fond à `teal-dark` et avance la flèche de 3 px, comme R-12. Le focus clavier de `.see` est un contour plein de 2 px `teal`, décalé de 2 px : R-12 consigne 3 px pour `.btn`, le bouton de carte est à 2 px.

Pastilles : coin haut gauche à 12 px, écart 6 px, rayon 6 px, texte 11 px / 600, marges 5 px 8 px.

La ligne « Equivale a … / m lineal » fait 13 px au-dessus de 861 px et 12 px en dessous. Le libellé « Desde » du kit fait 12 px, couleur `muted`.

Le rail `A06` est le flex `.scroller` (`selection.hbs`, glisser dans `selection.js`). La grille `A08` est `.kits`, la même carte avec le drapeau `kit`. La maquette n’a pas de page catégorie.
5. Largeurs mesurées

Les media queries suivent le viewport émulé. Avec une barre de défilement, `documentElement.clientWidth` est d’environ 15 px de moins : un viewport de 1440 donne un contenu de 1425 px sur la boutique. Les seuils maquette 601, 861, 1101 et 1241 (R-08) ont été revérifiés : à 860 px le rail passe en 76 vw et en écart 12 ; à 861 px il revient au `clamp` et à l’écart 20 ; les kits passent à 4 colonnes quand `min-width: 1101px` correspond.

### Rail A06, carte « Poste Tempo »

| Viewport | Carte | Image `.shot` | Titre | Prix et bouton | Rail |
|---|---|---|---|---|---|
| 1440 × 900 | 374,4 px (`--spacing-card`) | 374,4 × 389,5 | 17 px, 1 ligne | 24 px, 137,9 × 38, texte visible | écart 20, marge 40, `pt` 80 |
| 1024 × 768 | 266,2 px (26 vw, plancher 264) | 266,2 × 277 | 17 px | 24 px, texte visible | écart 20, marge 40, `pt` 80 |
| 844 × 390 | 641,4 px (76 vw) | non remesurée | règles `max-md` | texte visible | écart 12, marge 20, `pt` 56 |
| 768 × 1024 | 583,7 px (76 vw) | 583,7 × 607,2 | 17 px | 24 px, texte visible | écart 12, marge 20, `pt` 56 |
| 390 × 844 | 296,4 px (76 vw) | 296,4 × 308,3 | 17 px | 24 px, texte visible, sans chevauchement | écart 12, marge 20 |

`--spacing-card` calculé : `clamp(16.5rem, 26vw, 26.25rem)`. À 1440, un badge « −5 % » de 42 px.

### Grille kits A08

| Viewport | Carte | Image | Titre | Prix, ligne au mètre, bouton | Grille |
|---|---|---|---|---|---|
| 1440 × 900 | 324,3 px | 324,3 × 337,3 | 17 px, 2 lignes | prix 24 px encre, ligne 13 px, bouton 137,9 × 38 avec texte | 4 colonnes, écart 16 |
| 1024 × 768 | 456,5 px | non remesurée | 17 px | prix 24 px, ligne 13 px, bouton avec texte | 2 colonnes, écart 16 |
| 844 × 390 | 397 px | non remesurée | 14 px | prix 19 px, ligne 12 px, bouton 38 × 38 | 2 colonnes, écart 10 / 24 |
| 768 × 1024 | 351,5 px | non remesurée | 14 px, 1 ligne | prix 19 px, ligne 12 px, bouton 38 × 38, libellé masqué | 2 colonnes, écart 10 / 24, `gap` de carte 10 |
| 390 × 844 | 170 px | 170 × 176,8 | 14 px, 2 lignes | prix 19 px, ligne 12 px sur 2 lignes dans 118 px, bouton 38 × 38 | 2 colonnes, écart 10 / 24 |

À 390 px, les pastilles « Kit » et « Configurable » tiennent sur 136 px dans un cadre de 170 px. Le prix et le bouton ne se chevauchent pas. Le texte « Equivale a 19,08 € / m lineal » reste entier. C’est la carte maquette la plus étroite.

### Boutique servie

L’accueil est `{$HOOK_HOME}` dans `themes/classic/templates/index.tpl`, construit par Creative Elements (`ce-theme-1`). Les cartes visibles viennent des widgets `product-box` (6) et `product-carousel` (5). Chacune est `article.product-miniature.js-product-miniature`. Aucune `elementor-product-miniature`. Le dossier Creative Elements ne contient pas de `product-*.tpl` généré : l’aiguillage `modules/creativeelements/views/templates/front/theme/catalog/_partials/miniatures/product.tpl` retombe sur `themes/classic/templates/catalog/_partials/miniatures/product.tpl`. Le rail A06 n’existe pas encore. Feuille d’accueil : `theme-74794b13175.css`, plus `home-seo-fences.css`.

Les catégories passent par `catalog/listing/product-list.tpl`, qui donne `productClass="col-xs-6 col-sm-6 col-md-4 col-lg-3 col-xl-3"` à `products.tpl`. La recherche est `catalog/listing/search.tpl` (Creative Elements ne fait qu’étendre ce fichier) et demande `col-xs-12 col-sm-6 col-xl-3` : c’est le HTML renvoyé par le serveur. Au chargement, `themes/classic/_dev/js/pages/category.js` (entrée globale du thème) réécrit `#js-product-list .js-product` en `col-xs-6 col-sm-6 col-md-4 col-lg-3 col-xl-3` tant que le cookie `show_list` n’est pas posé. Feuille catégorie et recherche : `theme-7189e613175.css`.

Seuils Bootstrap observés : 576, 768, 992, 1200. Le titre passe à 12 px sous 477 px (`_category.scss`). Le prix de liste est à 22 px entre 768 et 1341, à 20 px entre 768 et 1100, et mesuré à 18 px à 390. Ces seuils sont ceux du thème ; ils ne remplacent pas 601, 861, 1101 et 1241.

| Viewport (contenu) | Accueil, cartes visibles | Grille 94, kit 1164 | Grille 153 |
|---|---|---|---|
| 1440 (1425) | carrousel 291 px ; boîte 265 px | 218,8 px, image 214,8 × 223,5, titre 16 px / 3 lignes, prix 25 px, bouton 141,7 × 40,3 | 218,8 px, poteau 1223, mêmes classes |
| 1024 (1009) | carrousel 267,7 px | 166,8 px, image 162,8 × 169,4, titre 16 px / 3 lignes, prix 20 px, bouton 141,7 × 40,3 | même gabarit de colonnes, largeurs intermédiaires non remesurées |
| 844 × 390 | carrousel 223,3 px | 170 px, image 166 × 172,7, titre 16 px / 3 lignes, prix 20 px, bouton 141,7 × 40,3 | idem |
| 768 (753) | carrousel 186 à 193 px, prix 20 px | 149,8 px, image 145,8 × 151,6, titre 16 px / 5 lignes, prix 20 px, bouton 129,7 × 40,3 | idem |
| 390 × 844 | carrousel 182,5 px, titre 12 px, prix 18 px, bouton 121,7 × 40,3 | 174 px, image 170 × 176,8, titre 12 px / 3 lignes, prix 18 px, bouton 121,7 × 40,3 | 174 px, mêmes métriques |

La carte servie la plus étroite est la grille de catégorie à 768 × 1024 : 149,8 px. Le bouton occupe presque toute la largeur et reste sous le prix, sans chevauchement. L’image est dans `.thumbnail-top` (ratio 1/1, bordure 2 px, rayon 4 px). Le bouton servi est une pilule (`border-radius` 999 px), fond `rgb(2, 100, 115)`, texte « Ver producto », environ 40 px de haut.

Recherche `/recherche?s=poste` : 50 `article.product-miniature`, titre en `div` (la page n’est pas une catégorie), pagination présente. Après le script, 174 px à 390 et 301,8 px à 1440. La zone produits y est plus large que sur la catégorie 94.
6. États
Maquette, repos : photo d’ambiance `.media img.alt` en `clip-path: inset(0 50%)`. Survol, seulement dans `@media (hover: hover)` : ouverture `inset(0)` en 0,9 s, zoom 1,06 en 1,3 s, flèche `translate: 3px` en 0,5 s, fond du bouton en 0,3 s. Focus clavier sur `.see` : contour 2 px, décalage 2 px. L’émulation `(hover: none)` n’a pas pris dans le navigateur (`matchMedia('(hover: hover)')` est resté vrai) ; l’absence d’ouverture tactile se lit dans la règle `@media (hover: hover)` de `prototype/src/css/sections/product-card.css`. Mouvement réduit : durées à 0 s, l’image arrive quand même à l’état ouvert ; au rechargement, `<html>` n’a plus `anim` ni `lenis` et garde `rail-js`. Le glisser du rail est le script `selection.js`, distinct de l’ouverture de la photo.

Thème : au survol de `.thumbnail.product-thumbnail.hover-images`, la première image passe à l’opacité 0 et la seconde en `display: block` (0,3 s). Les pastilles `.highlighted-informations` sont en `top: 100%` jusqu’au survol du cadre, puis remontent. Sous 576 px, `.product-miniature .highlighted-informations { display: none }` (`_base.scss`). Le focus du bouton servi est le contour du navigateur, `auto 1px rgb(229, 151, 0)`, fond inchangé. Aucune règle `prefers-reduced-motion` sur la miniature (la seule du thème est dans `_a01-hero.scss`).
7. Données, du HTML jusqu’à la source

Références, boutique 1 :

- Kit : id 1164, « Kit de valla rígida para hormigonar Pro+ (Ø 5/5mm) », catégorie 94 `/94-kit-cloture-rigide-a-sceller`, fiche `/kit-cloture-rigide-a-sceller/1164-11769762-kit-de-grillage-rigide-a-sceller-pro-o-55mm.html`. Pack `pm_advancedpack`, `ml_choose = 1`.
- Poteau : id 1223, « Poste Tempo para malla rígida », catégorie 153 `/153-grillage-rigide-au-detail`, fiche `/poteau-grillage-rigide/1223-11786957-poteau-grillage-rigide.html`. Absent de `ps_pm_advancedpack`.

### Prix au mètre

Calcul dans `displayPackPriceContainer` de `modules/pm_advancedpack/pm_advancedpack.php` : affiché si `getPackMlChoose` est vrai et `AdvancedPack::$frontMl` est strictement positif. `ensureFrontMlFromRequest` lit `quantity_ml`. Gabarit `themes/classic/templates/catalog/_partials/product-prices/price-dual-ml.tpl`, inclus par `price.tpl` quand `showPackMlDualPrice` est vrai. Libellés de `price-ml-col.tpl` : « TTC/Prix total » et « TTC/Prix au mL ».

Sur la fiche 1164, le champ `#quantity_ml` est vide et le script `pack-17.js` envoie 1 mètre quand la valeur est vide ou nulle : les deux colonnes affichent 67,77 €. En saisissant 10, le total passe à 214,58 € et la colonne au mètre à 21,46 €. La miniature `product.tpl` ne contient pas cette ligne. Le texte est absent du HTML de l’accueil, des catégories 94 et 153 et de la recherche.

### Badges

Le prix remisé de liste viendrait de `hookActionPresentProductListing` dans `modules/ckcadcampaignconfigurator/ckcadcampaignconfigurator.php`, lu par la miniature si `campaign_discount.active` et s’il n’y a pas de remise native. Le texte de fiche passe par `displayPromoProductDescription` (`promo_content_product.tpl`), branché sur la fiche et le pack, pas sur la miniature. `getActiveProductPromos` exige une campagne en dates, active, et le groupe client. Les campagnes BLACK2WEEKS (listes 75 et 76) se terminent le 30 novembre 2026 : le 2 décembre, aucun prix campagne ni HTML promo de ce module sur les cartes ni sur la fiche 1164. Le ruban « BLACK2WEEKS » encore visible vient de `ckc_shipping_estimator`, pas de la carte.

Les pastilles de liste viennent de `displayCustomProductLabel` (`modules/ckc_label/ckc_label.php`, `views/templates/hook/product_labels.tpl`) : `.discount_type_flag.ckc-label-flag`. Le libellé 81, « BLACK2WEEKS −5% », est lié à 1164 et 1223, actif, du 16 au 30 novembre 2026 : hors dates le jour du relevé, donc absent des cartes. Le même hook peint « FIN DE SÉRIE » (libellé 17, encore en dates) sur le produit 1408, trois fois dans le HTML d’accueil. Deux pastilles en dates simultanées n’existent que sur 2622 et 2755, hors des pages auditées. Règle de représentation à tenir le jour où la campagne redevient active : une seule remise, soit la pastille `ckc_label`, soit le prix `campaign_discount`, pas les deux.

### tag-web-price

Image fixe `/themes/classic/assets/img/tag-price.svg`, sans condition Smarty, dans la miniature, dans `product-cover-thumbnails.tpl` et dans `product-cover-thumbnails-pack.tpl`. Sur la carte : `img.tag-web-price.tag-web-price-miniature`, affichée, 35 px, coin haut droit à 10 px (`_product-sheet.scss`). Le bloc « moins cher du web » de `catalog/product.tpl` est un second usage, masqué si `$pro.env` ; sur la fiche il fait 65 px. Présent sur les 23 miniatures du DOM d’accueil, sur les grilles 94 et 153, et sur les 50 résultats de recherche. Aucun script ne le retire. À 390 px il reste dans le cadre de l’image.

### Pastilles et hauteur

Couleurs : `main_variants` vers `catalog/_partials/variant-links.tpl`, pastilles `span.color`. Quatre sur 1164 et sur 1223, à l’accueil (carrousel) comme en liste. Au-dessus de 576 px elles sont sous le cadre jusqu’au survol ; en dessous, le bloc est en `display: none`.

La plage de hauteur n’est pas dans la miniature. Sur la fiche du kit, la hauteur est un groupe d’attributs du pack (`select.ap5-attribute-select`, groupe Altura : 1,03 m à 1,93 m pour le panneau, 1,27 m à 2,47 m pour le poteau). Il n’y a pas de `#quantity_hauteur`. Le prix de liste est un montant unique, 67,77 € pour le kit et 14,04 € pour le poteau, sans préfixe « À partir de » et sans prix barré le jour du relevé.

### Accueil

Le carrousel contient le kit 1164 : `tag-web-price`, pastilles couleur, prix, bouton. Pas de `ckc-label-flag`, pas de `campaign_discount` visible, pas de prix au mètre. Le poteau 1223 est trois fois dans le HTML, chaque fois dans une section `elementor-hidden-phone elementor-hidden-tablet elementor-hidden-desktop` : aucune boîte de mise en page à 1440, 768 ni 390.
8. Recette

Carte la plus étroite observée : grille catégorie, 768 × 1024, 149,8 px.

| Élément | Poteau 1223 | Kit 1164 | Sur 149,8 px |
|---|---|---|---|
| Pastille campagne | absente (libellé 81 hors dates) | absente | les quatre ne sont jamais réunis |
| `tag-web-price` | 35 px, dans l’image | 35 px, dans l’image | lisible, dans le cadre |
| Prix au mètre | le produit n’est pas un pack | présent sur la fiche seulement | absent de la miniature |
| Bouton | « Ver producto », sous le prix | idem | 129,7 × 40,3, sans chevaucher le prix |

Limite pour la future variante `.mq` : tant que la miniature ne reçoit pas le prix au mètre, et tant que la pastille campagne est absente, on ne peut pas vérifier que les deux badges, la ligne au mètre et le bouton tiennent ensemble. La maquette, elle, les réunit sur la carte kit de 170 px à 390 sans débordement. Cette passe ne corrige pas la carte.
9. Décision

Variante d’accueil sous `.mq`, comme `E09` dans [03-plan-integration.md](../03-plan-integration.md) : partial de rail à créer, sans modifier `themes/classic/templates/catalog/_partials/miniatures/product.tpl` en place. La catégorie 94 reste la recette de non-régression. Les listes (94, 153, recherche) restent hors de cette passe : le prix au mètre n’arrive pas dans leur miniature, et le badge campagne n’y est peint que lorsque `ckc_label` a un libellé en dates. Le jour où ces deux données passeront par le même contrat que la fiche, la variante pourra être étendue aux listes. Les filtres et la pagination AJAX se vérifient à ce moment-là.
