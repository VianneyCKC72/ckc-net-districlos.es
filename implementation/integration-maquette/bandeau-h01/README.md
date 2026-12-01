# H01 — Bandeau d'annonce

Audit de la boutique 1, 1er décembre 2026. Cette fiche ne modifie ni le thème, ni les modules, ni la base. Les chats Header et Menu continuent sur leurs fichiers.

Les textes déjà enregistrés et la date de fin du bandeau soldes sont ceux consignés dans [`../03-plan-integration.md`](../03-plan-integration.md), section `E00`. Les chemins de code ont été revérifiés pour cette fiche.

## Ce qui est servi au-dessus de « Productos »

Deux sorties, dans cet ordre.

1. [`themes/classic/templates/layouts/layout-both-columns.tpl`](../../../themes/classic/templates/layouts/layout-both-columns.tpl) appelle `displayAfterBodyOpeningTag` avant `#header`. Les autres layouts étendent celui-ci. Le module `ckcpromotionbanner` répond par `hookDisplayAfterBodyOpeningTag` et affiche toujours son gabarit, même si l’interrupteur d’affichage est coupé.
2. Le gabarit réellement servi est l’override [`themes/classic/modules/ckcpromotionbanner/views/templates/front/alert.tpl`](../../../themes/classic/modules/ckcpromotionbanner/views/templates/front/alert.tpl) (`#ckcpromobarre`). C’est la barre visible : offre, téléphone, note. Le gabarit du module, [`modules/ckcpromotionbanner/views/templates/front/alert.tpl`](../../../modules/ckcpromotionbanner/views/templates/front/alert.tpl), n’a ni téléphone ni note.
3. À l’intérieur de `#header`, [`themes/classic/templates/_partials/header.tpl`](../../../themes/classic/templates/_partials/header.tpl) ligne 16 et [`header-pro.tpl`](../../../themes/classic/templates/_partials/header-pro.tpl) ligne 3 appellent `displayBandeauSoldes`, immédiatement avant `.header-top` et le bouton « Productos ».
4. Le gabarit réel de ce hook est [`themes/classic/modules/dtc_bandeau_soldes/views/templates/hook/bandeau.tpl`](../../../themes/classic/modules/dtc_bandeau_soldes/views/templates/hook/bandeau.tpl). Il est identique à celui du module. Le hook renvoie une chaîne vide : `DTC_BANDEAU_SOLDES_DATE_END` est le 30 novembre 2026 23:59:59, date dépassée. Une valeur vide de `dtc_bandeau_soldes` retombe sur les défauts français « BONS PLANS » et « PROJET EN FÊTE » (`cfg()`). Ce module est global : `updateGlobalValue`, pas de portée boutique.

Le bandeau soldes porte le texte Black 2 Weeks et le lien `/content/677-black2weeks`. Il n’est pas dans le HTML tant que cette date de fin est dépassée.

## Ce que Kévin édite déjà

Écran de configuration de `ckcpromotionbanner`. La boutique courante y est affichée.

- Liste B2C `CKC_BARREPROMO_TEXTE_I18N` : JSON en base64, forme `{id_langue: ["texte", …]}`, un onglet par langue, enregistrée pour la boutique du contexte back-office.
- Liste PRO `CKC_BARREPROMO_TEXTE_PRO_I18N` : autre clé, autre formulaire. La vitrine B2C ne la lit pas.
- Interrupteur d’affichage, position en bas de page, couleur de fond, date du compte à rebours, couleur du compte à rebours, affichage du compte à rebours. Ces clés suivent le contexte boutique du back-office. Elles n’ont pas de portée langue.

État laissé tel quel :

| Portée | Contenu |
|---|---|
| Boutique 1, langue 1 (es) | `Livraison offerte dès 999€ d'achat*` |
| Boutique 1, langue 2 (en) | `Free delivery on orders over €999*` |
| Boutique 1, langue 4 (ca) | absente de cette clé |
| Ancienne clé boutique 1, `CKC_BARREPROMO_TEXTE` | `Livraison offerte dès 1499€ d'achat*` |
| Boutique 2 | cinq textes, dont `-40% moteur CARDIN + portail alu*` |

Kévin ne saisit pas ici le téléphone, la note, les horaires ni le seuil. Ces champs restent ceux de `E00`, ajoutés au « go réglages ».

Lecture actuelle du front (`loadTextsMap` puis `hookDisplayAfterBodyOpeningTag`) : ligne de la boutique, puis repli global ; langue courante, sinon langue par défaut (id 1). Si aucune langue n’a de texte, copie de l’ancienne clé dans la boutique courante. Cette ancienne lecture peut prendre une autre boutique (`ORDER BY id_shop DESC`). Effacer la liste ne tient donc pas : la lecture suivante réécrit l’ancienne phrase. Le texte est affiché avec `nofilter`.

Lecture retenue pour H01, déjà fixée dans `E00` : `CKC_BARREPROMO_TEXTE_I18N` de la boutique courante et de la langue courante, dans l’ordre enregistré. Liste vide ou langue absente : l’offre est masquée. Pas de repli vers une autre langue, la clé PRO, l’ancienne clé, une autre boutique, ni `dtc_bandeau_soldes`. Plusieurs textes restent affichés un par un, dans cet ordre. Le texte est affiché échappé.

## Origine du téléphone, de l’offre et de la note française

- **Téléphone.** `04 22 53 10 34` est écrit en dur dans l’override `alert.tpl`, lignes 77 et 91 (`tel:0422531034`). Le même numéro est aussi dans `header.tpl`, `header-pro.tpl` et l’override du mégamenu. « Des questions ? » est traduit en espagnol ; le numéro ne l’est pas. `E00` le remplace plus tard par `CKC_HEADER_PHONE` : champ vide, emplacement masqué.
- **Offre affichée.** Phrase B2C de la boutique et de la langue, donc en espagnol `Livraison offerte dès 999€ d'achat*`. Le bandeau soldes n’ajoute rien tant que sa date de fin est dépassée.
- **Note française.** L’override `alert.tpl` appelle `displaySkeepersRating` dans `.clients`. Le gabarit servi est [`themes/classic/modules/dtc_skeepers/views/templates/hook/display_rating.tpl`](../../../themes/classic/modules/dtc_skeepers/views/templates/hook/display_rating.tpl). Le libellé est `trans()` de `DTC_SKEEPERS_FALLBACK_TEXT`, source « Nos clients sont satisfaits », domaine `Shop.Theme.Customdtc`. Cette source est absente de [`themes/classic/translations/es-ES/ShopThemeCustomdtc.es-ES.xlf`](../../../themes/classic/translations/es-ES/ShopThemeCustomdtc.es-ES.xlf) : la vitrine espagnole affiche le français. Le chiffre vient du cache API Skeepers, sinon le repli `4.8/5`. Le « 4,6/5 Avis Vérifiés » de la maquette est dans `prototype/src/data/site.json` du clone de prévisualisation. Il ne vient pas de ce hook. `E00` masque la note. [`themes/classic/templates/_partials/skeepers-avis-i18n.tpl`](../../../themes/classic/templates/_partials/skeepers-avis-i18n.tpl) ne réécrit que les widgets `.avis-verifie-logo`.

Le bandeau H01 est rendu si l’offre, le téléphone ou le seuil est affichable. Les horaires ne le maintiennent pas à eux seuls.

## Raccordement au sticky H02 et à l’ouverture H03

### Maquette

`#siteTop` (`sticky`, `top: 0`) contient `.ann` (H01) puis `#header .hdr-bar` (H02). La hauteur du bandeau est libre (`min-h-10`, retour à la ligne autorisé). Jusqu’à 860 px, seule l’offre centrée est visible ; à 390 px elle peut passer sur deux lignes. Le bloc grandit, les deux barres restent visibles ensemble au défilement.

Le bouton « Productos » porte `data-menu="top"`. `prototype/src/js/modules/menu.js` mesure le bas de `#header .hdr-bar` et pose `--mega-top`. Le tiroir et le voile sont `position: fixed`, de ce haut jusqu’en bas de l’écran. Une seconde ligne décale le menu sans hauteur codée en dur. `header.js` ne fait que poser `data-compact` sur `#header` après 24 px de défilement.

### Thème actuel

Le conteneur sticky de H02 est `#header`. [`themes/classic/_dev/js/composents/header.js`](../../../themes/classic/_dev/js/composents/header.js) ajoute la classe `sticky` à `#header` et à `#ckcpromobarre`. [`themes/classic/_dev/css/partials/_stickybar.scss`](../../../themes/classic/_dev/css/partials/_stickybar.scss) cale `#header.sticky` à `top: 45px`, `59px` sous 1299 px et `34px` sous 550 px. Ces valeurs alignent l’en-tête sous `#ckcpromobarre`, qui est hors de `#header` et épinglé à `top: 0` avec les mêmes hauteurs fixes dans [`themes/classic/_dev/css/partials/_header.scss`](../../../themes/classic/_dev/css/partials/_header.scss). Une annonce sur deux lignes à 390 px ne tient pas dans les 34 px : elle est rognée ou passe sous la barre Productos.

L’ouverture H03 est le `<div class="ybc-menu-toggle">` de [`themes/classic/templates/_partials/btn-menu.tpl`](../../../themes/classic/templates/_partials/btn-menu.tpl), inclus dans `header.tpl` en bureau et en mobile. L’écoute est dans [`themes/classic/modules/ets_megamenu/views/js/megamenu.js`](../../../themes/classic/modules/ets_megamenu/views/js/megamenu.js), sur `.ybc-menu-toggle .ybc-menu-button-toggle_icon`, `.ybc-menu-toggle .main_menu_label` et `.ybc-menu-toggle .mm_modal_filter`. Le clic bascule `closed` / `opened`, ajoute `menu-opened` sur `body` et `active` sur `.mm_menus_ul`.

Le correctif `--soldes-menu-top` ne mesure le bas de `.header-top` que si `.bandeau-soldes` est présent et si la largeur est d’au moins 991 px (`header.js` et `_header.scss`). Sous 768 px, le panneau du mégamenu est `position: fixed; top: 0` ([`themes/classic/modules/ets_megamenu/views/css/megamenu.css`](../../../themes/classic/modules/ets_megamenu/views/css/megamenu.css), media `max-width: 768px`) et recouvre les deux barres.

### Intégration

- H01 est le premier enfant de `#header`, à la place de `{hook h='displayBandeauSoldes'}`, dans le même bloc sticky que la barre Productos. `#header.sticky` reste à `top: 0`. Pas de second calage fixe, pas d’offsets 45 / 59 / 34 px. Hauteur automatique, sans hauteur maximale : à 390 px, les deux lignes restent visibles et la barre du dessous suit.
- Le haut du mégamenu est le bas réel de `.header-top`, mesuré à l’ouverture et au redimensionnement, y compris à 390 px, que H01 soit présent ou non. Le chat Menu conserve le handler de clic. Le module `ets_megamenu` n’est pas modifié.
- Message vide : aucun nœud H01 si l’offre, le téléphone et le seuil sont tous vides. Les horaires seuls ne maintiennent pas la barre. Une offre vide masque seulement l’offre. Aucun repli vers le français, une autre langue, la clé PRO, l’ancienne clé ou `dtc_bandeau_soldes`.
- Remplacement : ne plus appeler `displayBandeauSoldes` dans `header.tpl` ni `header-pro.tpl`. `dtc_bandeau_soldes` reste installé. L’override `alert.tpl` ne doit plus émettre `#ckcpromobarre`, sinon l’ancienne barre reste devant `#header` sur toutes les pages qui étendent `layout-both-columns.tpl`.

## Premier fichier et test

Premier fichier à modifier : [`themes/classic/templates/_partials/header.tpl`](../../../themes/classic/templates/_partials/header.tpl), remplacement du hook `displayBandeauSoldes` à la ligne 16.

Test, boutique 1, espagnol, 390 px :

1. Message d’offre assez long pour tenir sur deux lignes. Au défilement, le bandeau et la barre Productos restent visibles ensemble ; la seconde ligne n’est pas rognée.
2. Ouverture par le bouton Productos : le panneau commence sous `.header-top`, et ne recouvre ni le bandeau ni la barre.
3. Liste ES vidée dans `ckcpromotionbanner`, puis rechargement : l’offre est absente. « Livraison offerte », « Nos clients sont satisfaits » et « BONS PLANS » ne reviennent pas. Le DOM ne contient ni `#ckcpromobarre` ni `.bandeau-soldes`.
