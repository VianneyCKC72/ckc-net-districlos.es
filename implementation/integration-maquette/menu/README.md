# Mégamenu de la boutique 1

Relevé du 1/12/2026 sur `http://cloture-discount.es.test/`, boutique 1, langue `es`. Lecture seule : aucun gabarit, aucune feuille de style et aucune ligne de menu n’ont été modifiés. Le cache ETS de la boutique 1 est resté daté du 2/12/2026 14:29. Une visite peut avoir ajouté une ligne de connexion PrestaShop.

La maquette de référence est `H03` dans [../01-zoning.md](../01-zoning.md).

## Version servie

Le vhost Herd `cloture-discount.es` est une jonction vers `C:\laravel\cloture-discount-es-h02`, pas vers ce dépôt.

| Élément | Valeur |
|---|---|
| Branche servie | `integration/e18-header-h02` |
| HEAD servi | `a68e08fc2` (1/12/2026, « feat(theme): appliquer la barre H02 sur la boutique 1 ») |
| Preuve | SHA-256 de `/themes/classic/assets/js/theme.js` : `90072459aaaebe87db8c233ea9c07dae3287e335f2b6d64c05336ca653324515`, identique au clone servi |
| Dépôt de travail | `dev`, HEAD `92924bcce` |
| Boutique | 1 `Districlos`, `id_lang` 1 (`es`), `ETS_MM_HOOK_TO` = `default` |

Le clone servi appartient au chat Header. Il n’est pas modifié ici. `menu-html.tpl` est identique dans les deux arbres. Le clone servi ajoute `id="mq-mega"` dans `megamenu.tpl` et branche le clic sur tout `.ybc-menu-toggle`. Ce dépôt a encore le `<div>` « Nos » + « produits » et un clic limité à l’icône, au libellé et au filtre.

## Ouverture

Le bouton est rendu par le clone servi, `themes/classic/templates/_partials/btn-menu.tpl` : `<button type="button" class="ybc-menu-toggle">`, libellé `{l s='Produits' d='Shop.Theme.Customglobal'}`, cible ES `Productos`, `aria-expanded` et `aria-controls="mq-mega"`.

`header.tpl` appelle `{hook h='displayNavFullWidth'}`. `modules/ets_megamenu/ets_megamenu.php` (`hookDisplayNavFullWidth`) sert le menu parce que le réglage n’est pas `customhook`. Gabarits, dans l’ordre : `megamenu.tpl` (enveloppe `#mq-mega`), `menu-html.tpl` (univers, onglets, colonnes), `block.tpl` (titre et contenu de chaque bloc).

Le clic ajoute `opened` sur le bouton, `menu-opened` sur `body`, `active` sur `.mm_menus_ul`, et passe `aria-expanded` à `true`. Les données viennent de `ps_ets_mm_menu` / `_lang` / `_shop`, `ps_ets_mm_tab` / `_lang`, `ps_ets_mm_column`, `ps_ets_mm_block` / `_lang`, filtrées par la boutique courante. Les quatre menus sont verticaux : les onglets sont chargés même quand `ps_ets_mm_tab.enabled` vaut 0, car `MM_Tab::getTabs()` ne filtre pas cet indicateur.

## Niveaux observés

Bureau mesuré à 2074 px. Le premier clic sur `Productos` ouvre un seul volet de 390 px, calé à gauche. La flèche d’une ligne ouvre le volet suivant, encore de 390 px. Le libellé visible est la valeur en base passée en capitales par CSS.

| Visible | Source | Action observée | Destination |
|---|---|---|---|
| `Productos` | `Shop.Theme.Customglobal`, source `Produits` | clic : ouvre ou ferme le premier volet | `#mq-mega` |
| `Vallas` | `ps_ets_mm_menu_lang` 14, `title` | flèche : ouvre le volet 2 ; le `href` reste un lien | `/3-cloture-rigide` |
| `Cubrevistas` | menu 15 | même schéma | `/6-brise-vue` |
| `Portones Y Puertas` | menu 12, titre en base `Portones y puertas` | même schéma | `/4-portail-et-portillon` |
| `Exterior Y Jardín` | menu 18, titre en base `Exterior y jardín` | même schéma | `/305-amenagement-exterieur` |
| `BLACK2WEEKS` | lien du gabarit, hors des quatre menus | lien | `/content/677-black2weeks` |

Volet 2 de `Vallas`, lu à l’écran. Une ligne avec flèche ouvre le volet 3. Le `href` est le lien de la rubrique.

| Visible | Source `ps_ets_mm_tab_lang` | Destination |
|---|---|---|
| `Valla rígida` + pastille `Promo -5%` | onglet 31 | `/3-cloture-rigide` |
| `Grillage souple` + `Promo -5%` | onglet 32 | `/2-grillage-souple` |
| `Clôture aluminium` + `Promo -5%` | onglet 33 | `/215-cloture-aluminium` |
| `Clôture composite` + `Promo -5%` | onglet 77 | `/438-cloture-composite` |
| `Clôture agricole` | onglet 34 | `/128-cloture-agricole` |
| `Clôture en bois` | onglet 35 | `/250-cloture-en-bois` |
| `Clôture piscine` | onglet 36 | `/60-cloture-piscine` |
| `Clôture barreaudée` | onglet 37 | `/18-cloture-barreaudee` |
| `Gabions` | onglet 38 | `/100-gabion` |
| `Voir toutes nos clôtures` | onglet 71 | `/3-cloture-rigide` |

Volet 3 de `Valla rígida` : titres de `ps_ets_mm_block_lang`, liens enfants dans le HTML du bloc (`block.tpl`, type `HTML`). Le titre est un lien de catégorie ; la flèche déplie les liens du HTML.

- `Kits listos para instalar` (bloc 124) → `/93-kits-prets-a-poser`. Enfants : `/94-kit-cloture-rigide-a-sceller`, `/95-kit-cloture-rigide-sur-platine`, `/96-kit-de-cloture-rigide-avec-soubassement`, `/97-kit-cloture-rigide-avec-occultation`.
- `Malla rígida por piezas` (bloc 126) → `/153-grillage-rigide-au-detail`. Enfants : panneau, barreaudage décoratif, double fil, poteau, soubassement, platine.
- `Accesorios` (bloc 127) → `/29-accessoires`.
- `Ver todas nuestras vallas rígidas` (bloc 315) → `/3-cloture-rigide`.

Les trois autres univers gardent des intitulés de volet 2 en français (`Portail battant`, `Lame brise-vue`, `Aménagement de jardin`, etc.), sur le même modèle : flèche = volet, `href` = catégorie.

## Deux parcours

Bureau, menu ouvert jusqu’au volet 3 de `Valla rígida`.

- `Malla rígida por piezas` → `http://cloture-discount.es.test/153-grillage-rigide-au-detail`. Page catégorie, H1 `Malla rígida por piezas`, fil `Vallas rígidas` / `Malla rígida por piezas`. Le `<title>` reste `Malla rígida al detalle de calidad profesional`.
- `Kit de valla rígida para hormigonar` → `http://cloture-discount.es.test/94-kit-cloture-rigide-a-sceller`. H1 identique au libellé, fil `Vallas rígidas` / `Kits de valla rígida listos para instalar` / `Kit de valla rígida para hormigonar`.

## Clavier

À 2074 px, le bouton a le focus.

- Échap ferme le menu et laisse le focus sur `Productos`. Le listener est dans le clone servi, `themes/classic/_dev/js/composents/header.js` : il déclenche le clic du bouton ouvert puis `focus`. Ce dépôt n’a pas ce listener.
- Entrée et Tab injectés n’ont pas ouvert le menu ni déplacé le focus. L’outil envoie l’événement sans l’action par défaut du navigateur. Le bouton est bien un `<button>`, donc l’activation native Entrée ou Espace reste à confirmer au clavier réel.

## 390 px

`innerWidth` 390. Le nom accessible est `Productos` ; le texte visible du bouton est vide (icône seule). Le premier clic ouvre le volet 1.

- Le premier clic sur la flèche `Vallas` ouvre le volet 2 et laisse l’URL sur `/`.
- Le premier clic sur le libellé `Cubrevistas` ouvre son volet 2 (`Lame brise-vue`, etc.) et laisse l’URL sur `/`.
- Le clic sur `.menu-arrow-back-container` referme ce volet et réaffiche les quatre univers.

Le geste tactile n’a pas été produit : seul le clic dans le viewport de 390 px a été observé.

## Écarts avec H03

- Quatre univers de la maquette : `Vallas`, `Ocultación`, `Puertas y puertas peatonales`, `Acondicionamiento exterior`. À l’écran : `Vallas`, `Cubrevistas`, `Portones Y Puertas`, `Exterior Y Jardín`, plus la ligne `BLACK2WEEKS`.
- La maquette ouvre trois volets côte à côte, le troisième en `min(660px, 100vw − 780px)`. Ici chaque volet mesure 390 px et s’ajoute au clic sur la flèche.
- Le volet 2 de `Vallas` n’a que `Valla rígida` en castillan. Le reste de ce volet, et les volets 2 des autres univers, sont en français.
- `text-transform: capitalize` force la capitale sur `y` et `Y` des titres de premier niveau.

## Plus petit changement suivant

Retirer `text-transform: capitalize !important` de `.distri_megamenu .mm_menu_content_title`.

Fichier : [themes/classic/modules/ckcpromotionbanner/views/css/front.css](../../../themes/classic/modules/ckcpromotionbanner/views/css/front.css), ligne 139. La même règle est dans le clone servi ; ce dépôt est celui à modifier. Ne pas toucher au bouton H02 ni aux `.xlf` déjà traduits.

Recette : à une largeur de bureau, ouvrir `Productos`. La troisième ligne se lit `Portones y puertas`, avec un `y` minuscule, comme `ps_ets_mm_menu_lang.title` du menu 12. `Exterior y jardín` suit la même règle.
