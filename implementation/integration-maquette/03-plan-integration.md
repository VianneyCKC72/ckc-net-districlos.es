# Plan d'intégration par étapes

Maquette auditée : `c27dd29` (voir [README](README.md)). Les repères (`A04`…) sont dans [`01-zoning.md`](01-zoning.md), les règles (`R-xx`) dans [`02-regles-visuelles.md`](02-regles-visuelles.md). Ce plan ne répète ni les zones ni les valeurs : il ordonne le travail.

## Principes

- **Une étape = une demande courte** : « Applique `R-01` (étape `E01`) » ou « Intègre `A04` et `A05` (étape `E08`) ». Chaque étape passe par le mode Plan avant de modifier le code, comme tout lot (`.cursor/rules/lots.mdc`). Une étape ne dépend que de celles listées dans « Prérequis ».
- **Règles globales testées d'abord sur l'accueil.** Un conteneur d'opt-in, proposé sous le nom `.mq` (nom à valider au Plan de `E01`), est posé sur la racine de chaque partial d'accueil intégré. Les jetons, la police, le conteneur, les titres et les boutons de `E01` à `E05` s'écrivent **sous `.mq`** : ils changent seulement les blocs déjà intégrés, jamais l'en-tête, le footer, les catégories ni les fiches produit. L'extension au reste du site est une décision ultérieure, hors de ce plan.
- **Creative Elements** : un bloc migré se bascule selon la procédure déjà documentée (`../sortie-elementor/README.md`, « Pilote Avis clients » et « Déroulé réutilisable ») : retrait de la section CE, inclusion du partial dans le même déploiement, retour arrière prévu. Ce plan ne la recopie pas. La zone `A11` a déjà fait cette bascule.
- **Pas de style statique inline** dans les gabarits : tout le CSS front passe par les sources SCSS du thème (`.cursor/rules/coding-guidelines.mdc`).
- **Mouvement** : le thème ne contient ni GSAP, ni Lenis, ni SplitText (dépendances actuelles de `themes/classic/_dev/package.json` : Bootstrap 4.6, Swiper 8.4, Sass). Chaque étape livre d'abord la mise en page et les états CSS (survols, focus) ; les animations pilotées par JavaScript (entrées au défilement, titres mot à mot, rail à inertie, camion de `A09b`) sont une décision séparée, à prendre après validation du rendu statique. Le mouvement réduit (`R-16`) doit rester respecté.
- **Compilation** : `themes/classic/assets/css/theme.css` est ignoré par Git (`.gitignore`) ; `assets/js/theme.js` et `assets/css/customs.css` sont suivis. Toute étape SCSS demande donc de compiler le thème (`npm run build` dans `themes/classic/_dev`, scripts `build`, `builddev`, `watch`) et le déploiement doit le faire ; à confirmer avec l'étape qui touche le build en premier. Les polices et images importées par Sass sortent en `assets/css/<hash>.<ext>` (règle `asset/resource` de `webpack.config.js`).

## Recette commune

À répéter à chaque étape, en ne reprenant que ce qui concerne la zone :

1. Accueil ES à 1440 px et 390 px ; à 1024 px si la zone change de disposition (`01`, Bascules).
2. Mêmes contrôles en EN et CA (textes plus longs : voir `01`, Particularités).
3. Comparaison à la capture du repère (`captures/`) et aux règles `R-xx` citées, par style calculé et non à l'œil seul.
4. Pages **inchangées** : catégorie 94 (`/94-kit-cloture-rigide-a-sceller`) et fiche 1267 (`/cloture-rigide/1267-panneau-rigide.html`) gardent leur rendu, à 1440 et 390 px. Pour toute étape qui touche un composant partagé (`E09`, `E10`, `E17`, `E18`, `E19`), ces deux pages sont dans le périmètre de recette.
5. Un seul rendu du bloc (pas de doublon CE), aucune erreur console, liens et tracking conservés, boutique 1 seulement.

## Chemins : existant et à créer

Les chemins `.tpl` des zones sont dans la colonne « Cible d'intégration » de `01`. Les fichiers communs et SCSS :

| Chemin | État | Rôle |
|---|---|---|
| `themes/classic/templates/_partials/home/customer-reviews.tpl` | **existe** (suivi Git) | `A11`, déjà hors CE |
| `themes/classic/plugins/function.ckchomereviews.php` | **existe** | point d'appel du module d'avis |
| `modules/creativeelements/views/templates/front/theme/index.tpl` | **existe** (fichier du module) | point d'inclusion réel de l'accueil ; à reprendre après chaque mise à jour de Creative Elements |
| `themes/classic/templates/index.tpl` | existe | court-circuité tant que `CE_PAGE_INDEX` porte le corps |
| `themes/classic/templates/_partials/header.tpl`, `header-pro.tpl`, `btn-menu.tpl` | existent | `H01`, `H02`, déclencheur de `H03` |
| `themes/classic/templates/_partials/footer.tpl`, `footer-logo-social.tpl`, `footer-nav.tpl`, `footer-bottom.tpl` | existent | gabarits natifs du footer, court-circuités par `CE_FOOTER` |
| `themes/classic/templates/catalog/_partials/miniatures/product.tpl` | existe | carte produit partagée avec les listes (`A06`, `A08`) |
| `themes/classic/templates/_partials/button.tpl`, `round-button.tpl` | **à créer** | boutons de la maquette (noms prévus par les commentaires de `partials/components/button.hbs` et `round-button.hbs`) |
| `themes/classic/templates/_partials/home/<zone>.tpl` | **à créer** sauf `customer-reviews.tpl` | une zone = un partial (noms dans `01`) |
| `themes/classic/_dev/css/theme.scss` | existe | un `@import` par nouveau fichier SCSS |
| `themes/classic/_dev/css/partials/_variables.scss`, `_buttons.scss`, `_titles.scss`, `_header.scss`, `_footer.scss`, `_cards.scss`, `pages/_homepage.scss` | existent | styles actuels du site (`#index`, Bootstrap 4) ; **non modifiés** tant que la règle est sous `.mq` |
| `themes/classic/_dev/css/partials/_mq-tokens.scss`, `_mq-typography.scss`, `_mq-layout.scss`, `_mq-buttons.scss` | **à créer** | fondations (`E01`–`E05`) |
| `themes/classic/_dev/css/pages/home/_<repère>-<nom>.scss` (ex. `_a04-categories.scss`) | **à créer** | styles d'une zone |
| `themes/classic/_dev/css/partials/_mq-header.scss`, `_mq-footer.scss` | **à créer** | styles du header et du footer, sous des classes dédiées (`E17`–`E19`) |
| `themes/classic/_dev/fonts/archivo/*.woff2` | **à créer** (le dossier n'existe pas) | Archivo variable auto-hébergée ; fournie par une copie des fichiers de `@fontsource-variable/archivo` ou par ajout de cette dépendance à `_dev/package.json` (choix à faire au Plan de `E01`) |
| `themes/classic/translations/{es-ES,en-US,ca-ES}/ShopThemeCustommodules.*.xlf` | existent | libellés `{l s='…' d='Shop.Theme.Custommodules'}` |

Aucune nouvelle dépendance ne doit être ajoutée sans l'accord de l'étape concernée.

## Étapes

Ordre = dépendance réelle : décisions, fondations, zones autonomes, zones composées, puis les trois composants partagés par toutes les pages.

| Étape | Contenu | Prérequis |
|---|---|---|
| `E00` | Arbitrages de contenu | aucun |
| `E01` | Police (`R-01`) | aucun |
| `E02` | Jetons de couleur et de forme (`R-10`, `R-11`) | `E01` |
| `E03` | Conteneur et gouttières (`R-07`) | `E01` |
| `E04` | Titres et échelle de texte (`R-02` à `R-06`) | `E01`, `E03` |
| `E05` | Boutons et contrôles (`R-12`, `R-13`) | `E01`, `E02` |
| `E06` | `A11` Avis clients | `E01`–`E04` |
| `E07` | `A12` FAQ | `E01`–`E04` |
| `E08` | `A04` Catégories, `A05` Intro | `E01`–`E05`, `E00` pour `A05` |
| `E09` | `A06` Sélection | `E01`–`E05` |
| `E10` | `A08` Kits | `E09` |
| `E11` | `A02` Réassurance, `A03` Paiement fractionné | `E01`–`E04`, `E00` pour `A03` |
| `E12` | `A10` Service client et Pro | `E01`–`E05`, `E00` |
| `E13` | `A09` Livraison | `E01`–`E05`, `E00` |
| `E14` | `A07` Configurateur | `E01`–`E05` |
| `E15` | `A01` Hero | `E01`–`E05`, `E00`, `E14` pour l'encart |
| `E16` | `A13` Newsletter | `E01`–`E05`, `E00` |
| `E17` | `F01`–`F04` Footer | `E01`–`E05`, `E00` |
| `E18` | `H01`, `H02` En-tête | `E01`–`E05`, `E00` |
| `E19` | `H03` Méga-menu | `E18` |

### E00 — Arbitrages de contenu

- **Objectif** : lever les points de publication qui bloquent le contenu, sans écrire de code.
- **Repères** : `H01`, `A01b`, `A03`, `A05`, `A06`, `A07`, `A09`, `A10`, `A11`, `A13`, `F02`, `F04`.
- **À trancher** (listés dans `01`, Particularités) : promotion Black 2 Weeks pour l'Espagne ; seuils de livraison (999, 1 499, 450 €) ; téléphone et horaires ES ; sort d'Oney (hors V1) ; mentions de la France, de Hénin-Beaumont et des magasins ; texte de livraison de `A09` ; blocs sans équivalent (partenaire FDJ, magasins, service de pose) ; newsletter (module, consentement) ; disposition retenue du hero (`top`, `screen` ou `bento`) ; provenance du prix de départ du configurateur ; ordre final des blocs.
- **Prérequis** : aucun. **Fichiers** : aucun.
- **Portée autres pages** : aucune.
- **Test** : sans objet. **Critère** : chaque point a une réponse écrite (valeur, ou « provisoire, non publié »), consultable par l'étape qui en dépend.

### E01 — Police Archivo (`R-01`)

- **Objectif** : servir Archivo variable depuis le thème et l'appliquer sous `.mq`, sans appel à Google Fonts pour cette police.
- **Repères** : tous les repères `A` à terme ; la première mesure se fait sur `A11`.
- **Prérequis** : aucun.
- **Fichiers** : `themes/classic/_dev/fonts/archivo/*.woff2` (à créer), `themes/classic/_dev/css/partials/_mq-typography.scss` (à créer), `themes/classic/_dev/css/theme.scss` (un `@import`), wrapper `.mq` dans `themes/classic/templates/_partials/home/customer-reviews.tpl` (existant).
- **Portée autres pages** : aucune ; Poppins reste la police du reste du site.
- **Test** : accueil ES à 1440 et 390 px, EN et CA ; catégorie 94 et fiche 1267 inchangées.
- **Critère** : sur l'accueil, la police calculée de `.mq` commence par `"Archivo Variable"` ; `document.fonts.check('600 16px "Archivo Variable"')` est vrai ; le fichier de police est servi par le site (aucune requête d'Archivo vers `fonts.googleapis.com`) ; la police calculée de `body` sur l'accueil, la catégorie 94 et la fiche 1267 reste Poppins.

### E02 — Jetons de couleur et de forme (`R-10`, `R-11`)

- **Objectif** : exposer les couleurs, rayons et ombres de la maquette comme propriétés CSS sous `.mq`.
- **Prérequis** : `E01` (le conteneur `.mq` existe). **Fichiers** : `themes/classic/_dev/css/partials/_mq-tokens.scss` (à créer), `theme.scss` (un `@import`). Les variables SCSS existantes (`partials/_variables.scss`) ne sont pas modifiées ; les valeurs communes (bleu canard, vert, jaune, rose) sont notées dans `02`.
- **Portée autres pages** : aucune.
- **Test** : style calculé de `.mq` à 1440 px. **Critère** : chaque jeton de `R-10` répond à la valeur de `02` sous `.mq` (par exemple `--color-teal` = `#026473`, `--color-stone` = `#F2EEE7`), et aucun style calculé hors `.mq` n'a changé.

### E03 — Conteneur et gouttières (`R-07`)

- **Objectif** : reproduire `.wrap` (1440 px, marges 40 px puis 20 px) et `--gutter` sous `.mq`, sans toucher au `.container` Bootstrap du thème.
- **Prérequis** : `E01`. **Fichiers** : `_dev/css/partials/_mq-layout.scss` (à créer), `theme.scss`.
- **Portée autres pages** : aucune ; le conteneur actuel (max 1648 px, marges 64 px) reste en place ailleurs.
- **Test** : largeur de contenu de `.wrap` à 1440, 1024 et 390 px. **Critère** : contenu de 1345 px pour un viewport de 1440 px avec barre de défilement de 15 px, `padding-inline` 40 px à 1024 et 20 px à 390 ; `--gutter` vaut 40 px à 1440 et 20 px à 390 ; le contenu des autres blocs ne bouge pas.

### E04 — Titres et échelle de texte (`R-02` à `R-06`)

- **Objectif** : poser, sous `.mq`, le style des titres de section, l'échelle fluide et les étiquettes, avec le niveau HTML de chaque titre noté dans `R-05`.
- **Prérequis** : `E01`, `E03`. **Fichiers** : `_dev/css/partials/_mq-typography.scss` (déjà créé en `E01`, complété).
- **Portée autres pages** : aucune.
- **Test** : style calculé d'un titre de section à 1440, 1024 et 390 px. **Critère** : taille calculée du titre de section 60,48 / 43,01 / 36 px, graisse 600, interlettrage `-.04em` ; seconde partie en graisse 300 ; les valeurs fluides de `R-04` se retrouvent aux trois largeurs.

### E05 — Boutons et contrôles (`R-12`, `R-13`)

- **Objectif** : gabarits et styles des boutons d'action (plein, contour, vert, jaune), du bouton de carte, du bouton rond et du segmented ; états de survol et de focus ; sans mouvement JavaScript.
- **Prérequis** : `E01`, `E02`. **Fichiers** : `themes/classic/templates/_partials/button.tpl` et `round-button.tpl` (à créer), `_dev/css/partials/_mq-buttons.scss` (à créer), `theme.scss`. Les boutons actuels (`partials/_buttons.scss`, `.btn-primary`) ne sont pas modifiés.
- **Portée autres pages** : aucune tant que les classes sont sous `.mq`. Les boutons des pages partagées gardent leur rendu actuel (pilule de 44 px).
- **Test** : un bouton de chaque variante dans un partial d'accueil intégré, repos et survol, clavier. **Critère** : hauteur 48 px, rayon 10 px, 14 px / 600 pour `btn` ; bordure et fond au survol conformes aux valeurs d'états de `R-12` ; contour de focus visible ; les variantes `.see`, lien d'en-tête, envoi et rond gardent leurs propres hauteurs (38, 36, 52, 48 px).

### E06 — `A11` Avis clients

- **Objectif** : donner à l'accueil la mise en page de `A11` à partir du partial existant et du module d'avis, sans doubler le bloc.
- **Repères** : `A11`, `A11a`, `A11b`.
- **Prérequis** : `E01`–`E04` (et `E05` pour les boutons ronds). **État de départ** : `customer-reviews.tpl` est en place, un seul `#ckcproductreviews` sur l'accueil dev. Au Plan : décider si la présentation se pose en SCSS sur le balisage du module ou si le module fournit un balisage adapté ; ne pas modifier un module tiers si le thème suffit.
- **Fichiers** : `themes/classic/templates/_partials/home/customer-reviews.tpl` (existant), `themes/classic/plugins/function.ckchomereviews.php` (existant), `_dev/css/pages/home/_a11-avis.scss` (à créer), `theme.scss`.
- **Portée autres pages** : aucune (le partial ne s'affiche que sur l'accueil, boutique 1).
- **Test** : ES, EN, CA, bureau et mobile ; carrousel et lien Avis Vérifiés fonctionnels. **Critère** : note en `text-score` (158,4 px à 1440), citation en 33,12 px, pastilles `01`–`10` de 34 px avec l'active en bleu canard ; un seul bloc d'avis ; aucun doublon avec CE.

### E07 — `A12` FAQ

- **Objectif** : accordéon à la mise en page de `A12` avec le texte SEO d'accueil.
- **Repères** : `A12`. **Prérequis** : `E01`–`E04`. **Contenu** : textes des blocs SEO actuels (`01`), à valider en ES, EN et CA.
- **Fichiers** : `_dev/css/pages/home/_a12-faq.scss` (à créer) ; gabarit `_partials/home/faq-seo.tpl` (cible de `01`, à créer). Utiliser `details`/`summary` natifs ; niveau de titre des questions à décider (`R-05`).
- **Portée autres pages** : aucune.
- **Test** : ouverture et fermeture au clavier, une seule question ouverte si le comportement est conservé, 390 et 1440 px. **Critère** : questions à 28 px / 600 à 1440, bouton `+`/`−` de 40 px, première question ouverte par défaut ; le texte reste présent dans le HTML.

### E08 — `A04` Catégories et `A05` Intro

- **Objectif** : grille de dix cartes et paragraphe d'introduction, dans l'ordre de la maquette (catégories puis intro).
- **Repères** : `A04`, `A05`. **Prérequis** : `E01`–`E05` ; `E00` pour le texte de `A05`.
- **Fichiers** : `_partials/home/category-shortcuts.tpl`, `_partials/home/intro-seo.tpl` (à créer) ; `_dev/css/pages/home/_a04-categories.scss` (à créer). Images : les photos d'ambiance de la maquette sont à copier dans le thème, pas à appeler depuis `cloture-discount.fr`.
- **Portée autres pages** : aucune. Les catégories actuelles (bloc 6 de CE) sont retirées selon la procédure CE.
- **Test** : 1440, 1024 et 390 px. **Critère** : 5, 3 et 2 colonnes à 1440, 1024 et 390 px ; photos en 4/5 ; zoom au survol à 1,09 ; paragraphe d'intro à 28,08 px à 1440 et 21 px à 1024 et 390 ; textes d'`A05` conformes à `E00`.

### E09 — `A06` Sélection

- **Objectif** : en-tête, rail aimanté et carte produit de la maquette ; vue « Producto / Instalado » en CSS si possible.
- **Repères** : `A06`. **Prérequis** : `E01`–`E05`.
- **Fichiers** : `_partials/home/selection-products.tpl` (à créer) ; `_dev/css/pages/home/_a06-selection.scss` (à créer). La carte produit actuelle (`catalog/_partials/miniatures/product.tpl`) est partagée avec les listes : ne pas la modifier en place ; créer une variante d'accueil sous `.mq`, ou n'activer le style que depuis le partial de l'accueil.
- **Portée autres pages** : `catalog/_partials/miniatures/product.tpl` est utilisé par les catégories ; recette de la catégorie 94 obligatoire.
- **Test** : produits réels (prix, ancien prix, note, drapeaux) en ES, EN, CA ; défilement tactile à 390 px. **Critère** : cartes de 374,4 px à 1440 et 76 vw à 390 px, ratio 720/749, prix à 24 px / 600, remise en `#FF144E` ; rail qui déborde jusqu'au bord de l'écran avec une marge égale à `--gutter` ; la catégorie 94 est inchangée.

### E10 — `A08` Kits

- **Objectif** : grille de quatre cartes de kit, réutilisant la carte de `E09`.
- **Repères** : `A08`. **Prérequis** : `E09`.
- **Fichiers** : `_partials/home/kits-grid.tpl` (à créer) ; `_dev/css/pages/home/_a08-kits.scss` (à créer). Le prix de départ « Desde » et le prix au mètre linéaire viennent du catalogue ; la source du calcul est à confirmer (`E00`).
- **Portée autres pages** : aucune en plus de `E09`.
- **Test** : 1440, 1024, 390 px. **Critère** : 4 colonnes à 1440, 2 à 1024 et 390 px ; sur mobile, bouton de carte carré de 38 px sans texte ; étiquettes « Kit » et « Configurable » présentes.

### E11 — `A02` Réassurance et `A03` Paiement fractionné

- **Objectif** : ligne de quatre promesses ; bandeau de paiement fractionné **seulement si E00 le valide**.
- **Repères** : `A02`, `A03`. **Prérequis** : `E01`–`E04` ; `E00` (Oney hors V1).
- **Fichiers** : `_partials/home/reassurance.tpl`, `_partials/home/payment-installments.tpl` (à créer) ; `_dev/css/pages/home/_a02-a03-reassurance.scss` (à créer). Le module de réassurance existe (`blockreassurance`, avec un override de thème) ; ses pictogrammes et textes traduits sont conservés.
- **Portée autres pages** : le module de réassurance peut s'afficher ailleurs ; ne pas changer son rendu hors accueil.
- **Test** : 1440 et 390 px (2 × 2), ES, EN, CA. **Critère** : 4 cellules avec filets à 1440, 2 × 2 à 390 ; texte à 15 px / 500 ; `A03` absent ou conforme à la décision de `E00` (aucun service de paiement branché).

### E12 — `A10` Service client et Pro

- **Objectif** : deux blocs côte à côte : contact téléphonique et carte Pro.
- **Repères** : `A10`, `A10a`, `A10b`. **Prérequis** : `E01`–`E05` ; `E00` pour le téléphone, les horaires et les avantages Pro.
- **Fichiers** : `_partials/home/customer-service-pro.tpl` (à créer) ; `_dev/css/pages/home/_a10-service-pro.scss` (à créer). Garder le lien de l'espace Pro et son suivi.
- **Portée autres pages** : aucune.
- **Test** : 1440 et 390 px. **Critère** : grille 5/7 à 1440, une colonne à 390 ; téléphone à 51,84 px à 1440 ; bouton jaune `#FFA400` ; lien Pro et tracking actuels conservés.

### E13 — `A09` Livraison

- **Objectif** : en-tête de livraison et bloc « Así de sencillo » ; HTML à l'état final, animation du camion reportée.
- **Repères** : `A09`, `A09a`, `A09b`. **Prérequis** : `E01`–`E05` ; `E00` pour les textes et les conditions d'envoi.
- **Fichiers** : `_partials/home/delivery.tpl` (à créer) ; `_dev/css/pages/home/_a09-livraison.scss` (à créer). Illustrations des étapes : à copier ou redessiner (pas d'appel au site FR).
- **Portée autres pages** : aucune. Remplace les blocs 12 à 14 de CE selon `E00`.
- **Test** : 1440 et 390 px. **Critère** : 7/5 à 1440, une colonne à 390 ; bloc sombre avec trois étapes en 3 colonnes à 1440 et empilées avec pastille numérotée à 390 ; frise masquée à 390.

### E14 — `A07` Configurateur

- **Objectif** : section sombre d'appel vers le configurateur existant.
- **Repères** : `A07`. **Prérequis** : `E01`–`E05`.
- **Fichiers** : `_partials/home/configurator-cta.tpl` (à créer) ; `_dev/css/pages/home/_a07-configurateur.scss` (à créer). Le lien vise la page `/configurateur` par langue ; l'aperçu animé est décoratif (image ou CSS, pas de JavaScript du configurateur).
- **Portée autres pages** : aucune ; ne pas modifier `ckcconfigurateurdistriclos`.
- **Test** : 1440, 1024, 390 px. **Critère** : 2 colonnes à 1440, 1 colonne à 1024 et 390 ; titre à 60,48 px avec seconde partie en `#7CBA49` ; bouton vert de 48 px qui mène à `/configurateur` dans la langue courante.

### E15 — `A01` Hero

- **Objectif** : hero en bento (titre + encart, promo, liquidation, catégorie) dans la disposition décidée en `E00`.
- **Repères** : `A01`, `A01a` à `A01d`. **Prérequis** : `E01`–`E05`, `E00` ; `E14` si l'encart reprend le bouton du configurateur.
- **Fichiers** : `_partials/home/hero-configurator.tpl` (à créer) ; `_dev/css/pages/home/_a01-hero.scss` (à créer). La promo doit se changer sans toucher aux autres tuiles. Remplace les blocs 1 et 2 de CE (slider `tm_imageslider` et emplacement promo). Le sélecteur `G02` n'est pas intégré.
- **Portée autres pages** : aucune.
- **Test** : 1440, 1024, 390 px, ES, EN, CA. **Critère** : disposition conforme à `R-08` (12 colonnes à 1440 avec promo 667 px, liquidation et catégorie 327 px de large pour 420 px de haut avec une fenêtre d'au moins 900 px de haut ; empilée à 1024 ; 2 colonnes à 390) ; h1 à 47,52 px à 1440 ; un seul `h1` sur la page.

### E16 — `A13` Newsletter

- **Objectif** : formulaire d'inscription, **seulement si E00 désigne un module et un consentement valides**.
- **Repères** : `A13`. **Prérequis** : `E01`–`E05`, `E00`. Aucun module d'inscription n'est présent dans `modules/` ; aucun bloc ne l'est sur l'accueil dev.
- **Fichiers** : `_partials/home/newsletter.tpl`, `_dev/css/pages/home/_a13-newsletter.scss` (à créer). Aucune écriture vers un service externe en local (`.cursor/rules/coding-guidelines.mdc`).
- **Portée autres pages** : aucune.
- **Test** : 1440 et 390 px, focus clavier. **Critère** : champ de 52 px, anneau `lime` de 3 px au focus, bouton `teal` de 52 px ; case de consentement présente et libellé conforme à `E00`.

### E17 — `F01`–`F04` Footer

- **Objectif** : footer sombre à quatre colonnes avec logotype géant et ligne légale.
- **Repères** : `F01`, `F02`, `F03`, `F04`. **Prérequis** : `E01`–`E05`, `E00` (liens, mentions France, ligne légale).
- **Fichiers** : gabarits natifs existants (`footer.tpl`, `footer-logo-social.tpl`, `footer-nav.tpl`, `footer-bottom.tpl`, à auditer avant réutilisation), `_partials/footer-main.tpl` (proposé par la sortie CE, à créer) et `F03` à créer ; `_dev/css/partials/_mq-footer.scss` (à créer), sous une classe dédiée au footer. Bascule depuis `CE_FOOTER` selon la procédure CE.
- **Portée autres pages** : **le footer est partagé** par l'accueil, la catégorie 94 et la fiche 1267. La recette couvre les trois pages à 1440 et 390 px.
- **Test** : les trois pages, ES, EN, CA. **Critère** : 4 colonnes à 1440, 1 colonne à 390 ; logotype à 224,64 px à 1440 ; liens et réseaux conformes à `E00` ; un seul footer rendu (pas de `elementor-2170101` en doublon) sur les trois pages.

### E18 — `H01`, `H02` Bandeau et en-tête

- **Objectif** : bandeau d'annonce et barre d'en-tête de la maquette, avec réduction au défilement.
- **Repères** : `H01`, `H02`. **Prérequis** : `E01`–`E05`, `E00` (promotion, téléphone, note). Modules à brancher, sans les modifier : recherche, sélecteur de langue, compte, panier (`ps_searchbar`, `ps_languageselector`, `ps_customersignin`, `ps_shoppingcart`).
- **Fichiers** : `_partials/header.tpl` (existant, à modifier), éventuellement `_partials/header-announce.tpl` (à créer), `_dev/css/partials/_mq-header.scss` (à créer), sous une classe dédiée à l'en-tête.
- **Portée autres pages** : **l'en-tête est partagé par toutes les pages**, y compris le tunnel de commande et l'espace Pro (`header-pro.tpl`). Recette sur accueil, catégorie 94, fiche 1267, panier et connexion.
- **Test** : 1440, 1024, 390 px ; recherche, panier et langue fonctionnels ; défilement. **Critère** : barre de 76 px (60 px réduite) à 1440 et 64 px (56 px réduite) à 390 ; bandeau de 40 px ; liens de service visibles à partir de 1241 px ; panier et compte accessibles à 390 px.

### E19 — `H03` Méga-menu

- **Objectif** : aligner l'apparence du menu « Nos produits » sur la maquette.
- **Repères** : `H03`. **Prérequis** : `E18`. Le module `ets_megamenu` est présent : ne pas le modifier, ajuster seulement le style depuis le thème et fournir les contenus (arbre de catégories, pictogrammes, photos) depuis le thème ES.
- **Fichiers** : `_dev/css/partials/_mq-header.scss` (complété). Pas de nouveau gabarit tant que le module suffit.
- **Portée autres pages** : le menu est global.
- **Test** : ouverture au clavier et au survol à 1440 px ; volet unique plein écran à 390 px. **Critère** : trois volets de 390 px / 390 px / `min(660px, 100vw − 780px)` à 1440 px ; un volet à la fois à 390 px avec bouton de retour ; aucun média appelé depuis `cloture-discount.fr`.

## Suivi

Cocher ici chaque étape une fois sa recette faite, avec la date et le renvoi à la recette (une ligne). Aucune étape n'est cochée à ce stade : cette passe n'a modifié ni le thème ni la base.

- [ ] `E00` · [ ] `E01` · [ ] `E02` · [ ] `E03` · [ ] `E04` · [ ] `E05`
- [ ] `E06` · [ ] `E07` · [ ] `E08` · [ ] `E09` · [ ] `E10` · [ ] `E11` · [ ] `E12`
- [ ] `E13` · [ ] `E14` · [ ] `E15` · [ ] `E16` · [ ] `E17` · [ ] `E18` · [ ] `E19`
