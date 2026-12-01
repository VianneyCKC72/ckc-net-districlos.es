# Zoning de l'accueil et du footer

Maquette auditée : `c27dd29` (voir [README](README.md)). Les valeurs chiffrées (tailles, couleurs, durées) sont dans [`02-regles-visuelles.md`](02-regles-visuelles.md) ; elles ne sont pas répétées ici. Les chemins de la maquette sont relatifs à `C:\laravel\districlos-preview\`.

## Lire les repères

- `H` en-tête (bandeau, barre, méga-menu), `A` contenu de l'accueil dans l'ordre de lecture, `F` footer, `G` éléments globaux hors flux. Une lettre minuscule désigne une sous-zone (`A01a`).
- Ordre vertical : `H01`, `H02`, `A01` à `A13`, `F01` à `F04`. `H03` est un tiroir ouvert depuis `H02` ; `G01` et `G02` sont fixes à l'écran.
- La page est assemblée dans `prototype/index.html` : `<main>` de fond pierre, coins bas arrondis, qui contient `H01`/`H02` puis `A01` à `A13`, puis le footer qui passe dessous (`F01`–`F04`).
- Dans les captures, chaque repère est en pastille de couleur : bleu `H`, rose `A`, vert `F`, violet `G`, orange pour les sous-zones.

## Captures

Les captures mobiles juxtaposent deux tranches verticales de la page : lire la colonne de gauche, puis celle de droite. Les captures bureau sont à 1440 px de viewport (page de 1425 px de large), les mobiles à 390 px, l'intermédiaire à 1024 px.

| Capture | Largeur | Repères visibles |
|---|---|---|
| [bureau-01-h01-a03.jpg](captures/bureau-01-h01-a03.jpg) | 1440 | `H01`, `H02`, `A01` (a–d), `A02`, `A03`, `G02` |
| [bureau-02-a04-a05.jpg](captures/bureau-02-a04-a05.jpg) | 1440 | `A04`, `A05` |
| [bureau-03-a06-a07.jpg](captures/bureau-03-a06-a07.jpg) | 1440 | `A06`, `A07` |
| [bureau-04-a08-a09.jpg](captures/bureau-04-a08-a09.jpg) | 1440 | `A08`, `A09` (a, b) |
| [bureau-05-a10-a11.jpg](captures/bureau-05-a10-a11.jpg) | 1440 | `A10` (a, b), `A11` (a, b) |
| [bureau-06-a12-a13.jpg](captures/bureau-06-a12-a13.jpg) | 1440 | `A12`, `A13` |
| [bureau-07-f01-f04.jpg](captures/bureau-07-f01-f04.jpg) | 1440 | `F01` à `F04` |
| [h03-mega-bureau.jpg](captures/h03-mega-bureau.jpg) | 1440 | `H03` ouvert, trois volets |
| [intermediaire-1024-h01-a04.jpg](captures/intermediaire-1024-h01-a04.jpg) | 1024 | `H01`, `H02`, `A01` à `A04` |
| [mobile-01-h01-a04.jpg](captures/mobile-01-h01-a04.jpg) | 390 | `H01`, `H02`, `A01` (a–d), `A02`, `A03`, `A04` |
| [mobile-02-a05-a08.jpg](captures/mobile-02-a05-a08.jpg) | 390 | `A05`, `A06`, `A07`, `A08` |
| [mobile-03-a09-a11.jpg](captures/mobile-03-a09-a11.jpg) | 390 | `A09`, `A10`, `A11` |
| [mobile-04-a12-f04.jpg](captures/mobile-04-a12-f04.jpg) | 390 | `A12`, `A13`, `F01` à `F04` |
| [h03-mega-mobile.jpg](captures/h03-mega-mobile.jpg) | 390 | `H03`, niveau 1 (gauche) et niveau 3 (droite) |

`G01` n'est pas annoté : c'est un filet de 3 px qui n'apparaît qu'après défilement.

## Bascules de mise en page

Mesurées dans le navigateur sur la maquette déployée, une même page rechargée à chaque largeur (hauteur de viewport 900 px). Les largeurs de part et d'autre de chaque seuil confirment les valeurs du code.

| Largeur | Ce qui change |
|---|---|
| ≤ 600 | recherche réduite à un bouton-icône de 40 × 40 (elle s'ouvre sur toute la barre au focus) |
| 601 – 860 | recherche en champ ; mobile : bandeau centré sans groupes latéraux, barre de 64 px, bouton « Productos » en icône seule, hero en 2 colonnes, réassurance en 2 × 2, catégories en 2 colonnes, kits en 2 colonnes, toutes les sections en 1 colonne, marges 20 px, marges de section 88 px |
| 861 – 1100 | barre de 76 px, libellé « Productos » visible, groupe gauche du bandeau (livraison) visible ; hero en 12 colonnes mais empilé (titre, promo, puis liquidation + catégorie) ; réassurance en 4 colonnes ; catégories en 3 colonnes sans flèche ronde ; intro et service/avis en 2 colonnes ; kits en 2 colonnes ; configurateur en 1 colonne ; footer en 4 colonnes ; flèches du rail visibles ; marges 40 px, marges de section 140 px |
| 1101 – 1240 | liens rapides de l'en-tête (« Configure su valla », « Servicio de instalación ») ; hero sur la disposition `top` (promo, liquidation, catégorie sur une même ligne) ; catégories en 5 colonnes avec flèche ronde ; kits en 4 colonnes ; configurateur en 2 colonnes |
| ≥ 1241 | groupe droit du bandeau (téléphone, note) et liens de service de l'en-tête (« Tiendas », « Espacio Pro », « Presupuesto », langue) |

Le conteneur `.wrap` plafonne à 1440 px ; au-delà, seules les gouttières des rails (`--gutter`) grandissent.

## Zones de l'en-tête et éléments globaux

### H01 — Bandeau d'annonce

- **Reconnaissance** : bande sombre en haut, « Envío gratis desde 999 € de compra* », étiquette rose « Black2Weeks » + « 75 € de regalo por cada 500 € de compra » + lien « Ver las ofertas », téléphone et « 4,6/5 Avis Vérifiés ». Capture : bureau-01.
- **Source** : `prototype/partials/layout/header.hbs` (`.ann`), `prototype/src/data/site.json`. Dans un bloc collant `#siteTop`, avec `H02` : le bandeau reste visible au défilement.
- **Structure** : trois groupes sur une ligne (livraison, offre centrée, téléphone + note).
- **Bureau / mobile** : trois groupes au-dessus de 1240 px, deux de 861 à 1240 px (sans téléphone ni note), seule l'offre centrée jusqu'à 860 px ; l'offre peut passer sur deux lignes à 390 px.
- **États** : lien souligné ; aucun autre état observé.
- **Contenu PrestaShop** : texte de l'offre et son lien, seuil de livraison, téléphone, note et source des avis.

### H02 — En-tête

- **Reconnaissance** : logo « DISTRICLOS » avec la ligne « Vallas · Mallas · Puertas », bouton « Productos », champ « ¿Qué buscas? », bouton « Configure su valla », liens, icônes compte et panier. Capture : bureau-01, intermediaire-1024, mobile-01.
- **Source** : `layout/header.hbs` (`.hdr`, `.hdr-bar`), `prototype/src/js/modules/header.js` (pose `data-compact` au défilement), `prototype/src/css/sections/header.css`.
- **Structure** : une seule barre : logo, bouton menu, recherche extensible, liens rapides (mise en avant du premier), liens de service plus petits (avec sélecteur de langue), compte, panier avec pastille de quantité.
- **Bureau / mobile** : voir Bascules. Sous 861 px : logo sans ligne de signature, menu et recherche en icônes, aucun lien texte.
- **États** : barre réduite au défilement (hauteur, logo et ombre changent, signature masquée) ; bouton menu plein (bleu canard) au survol et menu ouvert ; liens en bleu canard au survol ; icônes sur fond clair au survol ; contour de la recherche renforcé au focus ; au focus sur mobile ≤ 600 px, la recherche couvre la barre.
- **Contenu PrestaShop** : logo, recherche, sélecteur de langue, compte, panier et quantité, liens de menu et de service.

### H03 — Méga-menu

- **Reconnaissance** : tiroir sous l'en-tête, à gauche, en trois volets (univers, sous-catégories sur fond bleu canard avec pastille « Promo −5 % », détail avec photo) et encart « BLACK2WEEKS ». Captures : h03-mega-bureau, h03-mega-mobile.
- **Source** : `layout/mega.hbs`, `prototype/src/css/sections/mega.css`, `prototype/src/js/modules/menu.js`, `prototype/src/data/mega.json`.
- **Structure** : quatre univers (Vallas, Ocultación, Puertas y puertas peatonales, Acondicionamiento exterior), chacun avec ses sous-catégories et leurs groupes de liens ; voile sombre derrière.
- **Bureau / mobile** : bureau, les volets s'ouvrent côte à côte (au survol, au clic ou au clavier) ; photo du détail masquée sous 1101 px ; sous 861 px, un seul volet plein écran à la fois, le suivant glisse par la droite, avec bouton de retour.
- **États** : ligne active, flèche qui avance au survol, ouverture d'un volet par découpe animée, apparition du contenu par glissement.
- **Contenu PrestaShop** : arbre de catégories, liens, pastilles promo, pictogrammes et photos (les médias de la maquette viennent du site FR).

### G01 — Barre de progression de lecture

Filet vert de 3 px, fixe en haut (`<div class="progress">` dans `prototype/index.html`, animé par `prototype/src/js/modules/reveal.js`) ; sa largeur suit le défilement. Décoratif ; à reprendre seulement si le client le garde.

### G02 — Sélecteur de disposition du hero

Barre sombre fixe en bas à droite (≥ 1101 px) avec trois choix : « 1 · Titre en haut », « 2 · Capture », « 3 · Actuelle » (`partials/components/demo-switch.hbs`, `prototype/src/js/modules/demo-switch.js`). Outil de démonstration à retirer ; **ne pas intégrer**. Il pose `data-layout` sur le hero ; la valeur par défaut du HTML est `top`.

## Zones de l'accueil

### A01 — Hero en bento

Source commune : `prototype/partials/sections/hero.hbs`, `prototype/src/css/sections/hero.css`, `prototype/src/js/modules/hero.js`, `prototype/src/data/hero.json`. Grille de 12 colonnes qui range quatre tuiles. Disposition par défaut `top` ≥ 1101 px : titre sur toute la largeur, puis promo (6 colonnes), liquidation (3) et catégorie (3) sur une ligne. De 861 à 1100 px : tuiles empilées, la promo pleine largeur, liquidation et catégorie côte à côte. Jusqu'à 860 px : 2 colonnes, titre et promo pleine largeur, liquidation et catégorie côte à côte. Les dispositions `screen` et `bento` du sélecteur `G02` ne sont pas retenues par défaut : à confirmer avec le client. Captures : bureau-01, intermediaire-1024, mobile-01.

Entrée animée au chargement (tuiles qui se découvrent par le bas) et sortie au défilement (les tuiles tournent légèrement et s'estompent) : elles ne s'appliquent que si le mouvement est autorisé.

- **A01a — Titre et configurateur** : pastille verte + « Precios bajos y entrega rápida », h1 « Districlos, tu experto en vallas, puertas y ocultaciones desde hace más de 15 años. » avec les mots clés en bleu canard, encart gris (photo, phrase, bouton « Configuro mi valla »). Bureau : titre à gauche et encart à droite ; mobile : empilés, bouton sous la phrase. Contenu PrestaShop : texte et lien du configurateur par langue.
- **A01b — Promo du moment** : tuile rose, étiquette « Black 2 Weeks », dates « Del 16 al 30 de noviembre », grand « 75 € », « de regalo por cada 500 € de compra », mention « Envío GRATIS desde 999 € », bouton blanc « Ver las ofertas », photo de clôture détourée à droite. Photo masquée sous 861 px. Survol : photo qui se soulève et s'incline, bouton qui passe au bleu canard. Contenu : promotion, dates, seuil, lien, visuel (tuile pensée pour changer d'offre sans toucher au reste).
- **A01c — Liquidation** : photo de portail sombre, étiquette rose « Liquidación masiva », « Hasta −40 % en una selección de vallas, puertas y ocultaciones », rond blanc à flèche (masqué sous 861 px). Survol : photo qui zoome, flèche qui avance. Contenu : taux, texte, lien, photo.
- **A01d — Catégorie mise en avant** : photo de malla rígida, étiquette « Más vendido », nom « Mallas rígidas », rond vert à flèche (masqué sous 861 px). Mêmes survols. Contenu : catégorie choisie, étiquette, photo.

### A02 — Réassurance

- **Reconnaissance** : ligne de quatre promesses à pictogrammes entre deux filets : « Fabricación europea », « Facilidades de pago », « Garantía 10 años anticorrosión », « Entrega a domicilio o recogida en tienda ». Capture : bureau-01, mobile-01.
- **Source** : `prototype/partials/sections/reassurance.hbs`, `prototype/src/data/reassurance.json`.
- **Structure** : quatre cellules séparées par des filets verticaux, contenu centré. Mobile : 2 × 2, contenu aligné à gauche.
- **États** : entrée échelonnée au défilement ; aucun survol.
- **Contenu PrestaShop** : pictogrammes et textes traduits (module de réassurance déjà présent).

### A03 — Bandeau paiement en plusieurs fois

- **Reconnaissance** : bandeau bleu pleine largeur « Paga en varios plazos [3x 4x 10x 12x] con tarjeta, sin intereses » et mention légale du crédit. Capture : bureau-01, mobile-01.
- **Source** : même partial que `A02`, bloc `.oney`, images des plans de paiement (`partials/components/oney-plans.hbs`).
- **Structure** : bandeau centré sur deux lignes ; mobile : retours à la ligne, marges réduites.
- **États** : aucun.
- **Contenu PrestaShop** : texte, plans proposés, mention légale. Voir Particularités : Oney est hors V1.

### A04 — Catégories

- **Reconnaissance** : titre « **Nuestras** categorías », lien « Ver todo el catálogo », dix cartes photo avec nom et rond à flèche. Capture : bureau-02, mobile-01, intermediaire-1024.
- **Source** : `prototype/partials/sections/categories.hbs`, `partials/components/category-card.hbs`, `prototype/src/css/sections/categories.css`, `prototype/src/js/modules/categories.js`, `prototype/src/data/categories.json`.
- **Structure** : en-tête de section (titre à gauche, lien à droite), grille de cartes (photo en 4/5, pied avec nom et flèche).
- **Bureau / mobile** : 5 colonnes, 3 de 861 à 1100 px (flèche ronde masquée), 2 sous 861 px ; nom plus petit sur mobile. Les photos sont des ambiances (plus de produit détouré).
- **États** : survol : photo qui zoome, rond à flèche en bleu canard, flèche qui avance ; titre découpé mot à mot à l'arrivée.
- **Contenu PrestaShop** : dix catégories (nom, lien, photo) ; lien vers le catalogue.

### A05 — Intro des catégories

- **Reconnaissance** : en colonne gauche une petite ligne de présentation (« Districlos, tu experto en vallas, puertas y ocultaciones desde hace más de 15 años »), en colonne droite un grand paragraphe « Districlos, experto en vallas, mallas, puertas, ocultaciones y cerramientos… ». Capture : bureau-02, mobile-02.
- **Source** : fin de `categories.hbs` (`.intro`), `categories.js`, texte dans `categories.json`.
- **Structure** : deux colonnes de proportion 4 / 8 ; le petit texte est un `h2` au style d'étiquette, le grand est un paragraphe.
- **Bureau / mobile** : une colonne sous 861 px.
- **États** : les mots du paragraphe passent du gris à l'encre au défilement (remplissage mot à mot).
- **Contenu PrestaShop** : texte SEO d'accueil, éditable (voir Particularités : mentions de la France).

### A06 — Sélection (rail)

- **Reconnaissance** : titre « **Nuestra** selección », phrase d'introduction, bascule « Producto / Instalado », flèches, rail horizontal débordant jusqu'au bord de l'écran avec une tuile rose « Liquidación masiva » puis les cartes produit, barre de position et compteur « 01 / 08 ». Capture : bureau-03, mobile-02.
- **Source** : `prototype/partials/sections/selection.hbs`, `partials/components/product-card.hbs`, `partials/components/story.hbs`, `partials/components/round-button.hbs`, `prototype/src/css/sections/selection.css`, `product-card.css`, `prototype/src/js/modules/selection.js`, `prototype/src/data/selection.json`.
- **Structure** : en-tête (titre + phrase, commandes), rail aimanté, pied avec barre et compteur. Carte produit : tuile teintée avec produit détouré et étiquette, nom, note, prix (barré si remisé), bouton « Ver el producto ».
- **Bureau / mobile** : sur mobile, cartes de 76 % de la largeur, flèches rondes masquées, bascule plus basse.
- **États** : glisser avec inertie à la souris, défilement tactile aimanté, compteur qui défile, bascule « Instalado » (photo d'ambiance qui s'ouvre par le centre), survol de carte (même ouverture), tuile rose qui s'assombrit au survol avec flèche qui pivote, flèche grisée en début et fin de rail.
- **Contenu PrestaShop** : produits sélectionnés (nom, prix, ancien prix, note et nombre d'avis, drapeaux, image, photo d'ambiance, lien) ; tuile promotionnelle éditable.

### A07 — Configurateur

- **Reconnaissance** : section sombre pleine largeur « Configura tu valla *a medida* », trois étapes, bouton vert « Configuro mi valla », « Desde 54,30 € », aperçu d'une porte qui change toute seule. Capture : bureau-03, mobile-02.
- **Source** : `prototype/partials/sections/configurator.hbs`, `partials/components/gate-preview.hbs`, `prototype/src/css/sections/configurator.css`, `prototype/src/js/modules/configurator.js` et `gate-preview.js`, `prototype/src/data/configurator.json`.
- **Structure** : deux colonnes (texte, puis carte d'aperçu en 6/5) ; la section s'élargit jusqu'aux bords à l'arrivée.
- **Bureau / mobile** : une colonne sous 1101 px, étapes empilées sous 861 px, aperçu en 16/10.
- **États** : aperçu animé (largeur, hauteur, couleur), non cliquable ; seul le bouton mène au configurateur.
- **Contenu PrestaShop** : lien du configurateur par langue, prix de départ et prix au mètre linéaire (valeurs à confirmer), textes des étapes.

### A08 — Kits

- **Reconnaissance** : titre « **Nuestros kits** listos para instalar », phrase, bouton « Ver todos los kits », quatre cartes de kit avec étiquettes « Kit » et « Configurable ». Capture : bureau-04, mobile-02.
- **Source** : `prototype/partials/sections/kits.hbs`, `partials/components/product-card.hbs` (variante `kit`), `prototype/src/data/kits.json`.
- **Structure** : en-tête, grille de cartes ; prix « Desde », « Equivale a … / m lineal ».
- **Bureau / mobile** : 4 colonnes, 2 sous 1101 px ; sur mobile, le bouton de carte devient un carré à flèche seule et les textes réduisent.
- **États** : ceux des cartes de `A06`.
- **Contenu PrestaShop** : produits de la catégorie kits, prix de départ, prix au mètre linéaire (calcul propre au module de packs côté FR).

### A09 — Livraison

Source commune : `prototype/partials/sections/stores.hbs` (le fichier a gardé son nom d'origine « magasins »), `prototype/src/js/modules/stores-pose.js`, `prototype/src/data/stores.json`. Les textes sont proposés par l'agence et à faire valider. Ancre `#tiendas`.

- **A09a — En-tête et arguments** : h2 « Entrega rápida, al mejor precio. », phrase, trois arguments à pictogrammes, bouton « Ver las condiciones de envío ». Bureau : titre à gauche, arguments à droite ; mobile : empilés. Capture : bureau-04, mobile-03.
- **A09b — Étapes de commande** : bloc sombre « Así de sencillo », frise avec camion, trois étapes « Compra / Pago / Entrega » illustrées. Frise masquée sous 861 px, où les étapes sont numérotées dans une pastille verte. Animation au défilement : le camion avance, la route se trace, chaque étape s'allume quand il l'atteint. Le HTML est à l'état final sans JavaScript.
- **Contenu PrestaShop** : textes de livraison et lien des conditions (CMS ou bloc éditable).

### A10 — Service client et espace Pro

Source commune : `prototype/partials/sections/service.hbs`, `prototype/src/data/service.json` et `site.json`. Deux colonnes (5 / 7), une sous 861 px. Capture : bureau-05, mobile-03.

- **A10a — Service client** : filet, h2 « Un servicio de atención al cliente a tu escucha », horaires, grand numéro de téléphone, lien « o contáctanos ».
- **A10b — Espace Pro** : carte sombre sur photo, étiquette verte « Pro », quatre avantages en deux colonnes (une sous 861 px), bouton jaune « Accedo a mi espacio PRO ». Photo en léger décalage au défilement.
- **Contenu PrestaShop** : téléphone, horaires, lien de contact, avantages Pro (seuils), lien de l'espace Pro.

### A11 — Avis clients

Source commune : `prototype/partials/sections/reviews.hbs`, `prototype/src/css/sections/reviews.css`, `prototype/src/js/modules/reviews.js`, `prototype/src/data/reviews.json`. Deux colonnes (4 / 8), une sous 861 px. Capture : bureau-05, mobile-03.

- **A11a — Note** : « Opiniones de clientes », « 4,6 » en très grand, cinq étoiles, « Basado en 338 opiniones… », logo Avis Vérifiés, lien « Ver todas las opiniones ». Valeur en grand fluide.
- **A11b — Citations** : carte claire avec une citation à la fois, auteur avec initiale dans un rond vert, pastilles `01`–`10` et deux flèches rondes. Défilement automatique ; sur mobile, les pastilles sont plus petites et passent sur deux lignes.
- **Contenu PrestaShop** : note, nombre d'avis, citations, lien, badge Avis Vérifiés (module `ckcproductreviews`).

### A12 — FAQ en accordéon

- **Reconnaissance** : titre « **Preguntas** frecuentes » et quatre questions séparées par des filets, la première ouverte, bouton `+` / `−` rond. Capture : bureau-06, mobile-04.
- **Source** : `prototype/partials/sections/seo.hbs`, `prototype/src/css/sections/seo.css`, `prototype/src/js/modules/seo.js`, `prototype/src/data/seo.json`.
- **Structure** : liste d'éléments `details`/`summary` ; chaque question est un `h2`, la réponse un paragraphe.
- **États** : une seule question ouverte, hauteur animée, bouton plein au bleu canard quand ouvert, voile léger au survol. Texte toujours présent dans la page.
- **Contenu PrestaShop** : textes SEO d'accueil (blocs 16 et 17 de l'inventaire Creative Elements).

### A13 — Newsletter

- **Reconnaissance** : filet, titre « Newsletter », phrase, champ « Tu dirección de email », bouton « Suscribirme », case de consentement. Capture : bureau-06, mobile-04.
- **Source** : `prototype/partials/sections/newsletter.hbs`, `prototype/src/js/modules/newsletter.js` (ne fait que simuler l'envoi), `prototype/src/data/newsletter.json`.
- **Structure** : deux colonnes ; une sous 861 px.
- **États** : anneau vert de 3 px au focus du champ ; bouton plus foncé au survol ; message de confirmation masqué.
- **Contenu PrestaShop** : aucun bloc équivalent sur l'accueil dev. Voir Particularités.

### F01 à F04 — Footer

Source commune : `prototype/partials/layout/footer.hbs`, `prototype/src/css/sections/footer.css`, `prototype/src/js/modules/footer.js`, `prototype/src/data/footer.json`. Fond sombre, remontant sous le bas arrondi de la page. Grille à quatre colonnes (marque, puis trois colonnes de liens) ; une colonne sous 861 px. Quand le footer tient dans l'écran et que le mouvement est autorisé, il est fixé en bas et se dévoile quand la page défile (classe `foot-reveal`). Captures : bureau-07, mobile-04.

- **F01 — Marque et réseaux** : logo blanc, phrase « Vallas, puertas y ocultaciones desde hace más de 15 años. », puces Facebook, X, YouTube, Instagram, TikTok, Pinterest (fond blanc au survol).
- **F02 — Colonnes de liens** : « Información », « Productos », « Ayuda » (titres verts) ; liens qui passent au blanc au survol.
- **F03 — Logotype géant** : « DISTRICLOS » très grand, à 7 % d'opacité, sur une ligne. Sur mobile il est rogné à droite (« DISTRICLO »).
- **F04 — Ligne légale** : « © 2026 Districlos · Cloture-Discount & Districlos » à gauche, « * Ver condiciones · Precios con IVA incluido » à droite.
- **Contenu PrestaShop** : logo, texte, réseaux, trois listes de liens (compte, suivi de commande, mentions, CGV, confidentialité et cookies, blog, magasins, carte des installateurs, offres d'emploi, FAQ, moyens de paiement, guides, tutoriels, catalogue, livraison, projets clients), année et raison sociale.

## Correspondance avec Distvallas

Les numéros de bloc renvoient au tableau « Carte accueil et footer » de [`../sortie-elementor/README.md`](../sortie-elementor/README.md). Les blocs de l'accueil ES actuel sont rendus par Creative Elements (CE) ; l'état d'avancement de leur sortie est dans ce README. Les chemins cibles `_partials/home/*.tpl` reprennent ceux déjà proposés quand ils existent. « Existe » signifie « fichier présent dans le dépôt », pas « fichier utilisé ».

| Repère | Bloc actuel | Source actuelle | Contenu à conserver | Cible d'intégration |
|---|---|---|---|---|
| `H01` | bandeau et haut d'en-tête du thème | `themes/classic/templates/_partials/header.tpl` (hook `displayBandeauSoldes`, à rattacher à son module à l'étape) | offre, téléphone, note | `header.tpl` existe ; nouveau partial `_partials/header-announce.tpl` à créer |
| `H02` | en-tête natif | `_partials/header.tpl`, `header-pro.tpl`, `btn-menu.tpl` (existent) ; modules `ps_searchbar`, `ps_languageselector`, `ps_customersignin`, `ps_shoppingcart` | recherche, langue, compte, panier, liens | `header.tpl` existe, à modifier ; commun à toutes les pages |
| `H03` | méga-menu | module `ets_megamenu` (présent), déclenché par `btn-menu.tpl` | arbre de catégories, pastilles, visuels | styles dans le thème, pas de modification du module |
| `A01` | blocs 1 et 2 : emplacement promo vide `promo_frenchdays`, hero slider + CTA configurateur | CE Home ID 1, module `tm_imageslider` | slider remplacé par quatre tuiles ; lien et texte du configurateur par langue | `_partials/home/hero-configurator.tpl` à créer (proposé par la sortie CE) |
| `A02` | bloc 3 : réassurance | CE + module `blockreassurance` (présent) | promesses, pictogrammes, textes traduits | `_partials/home/reassurance.tpl` à créer |
| `A03` | bloc 4 : paiement en plusieurs fois | CE `text-editor` | texte de crédit et mention légale | `_partials/home/payment-installments.tpl` à créer ; décision de publication d'abord |
| `A04` | bloc 6 : cartes catégories (versions bureau et mobile distinctes) | CE `image`, `icon-box`, `call-to-action` | catégories, images, liens | `_partials/home/category-shortcuts.tpl` à créer |
| `A05` | bloc 5 : intro SEO accueil (placée **avant** les catégories sur le site actuel) | CE `heading` + `text-editor` (`#bloc_text_seo_home`) | texte et liens internes | `_partials/home/intro-seo.tpl` à créer ; l'ordre `A04` puis `A05` est celui de la maquette |
| `A06` | blocs 7 et 8 : titre et produits « Notre sélection » | CE `text-editor` + `product-box` | produits, prix, avis, promotions | `_partials/home/selection-products.tpl` à créer ; carte produit : `catalog/_partials/miniatures/product.tpl` existe et sert aux listes |
| `A07` | aucun (le CTA configurateur est dans le hero actuel) | page `/configurateur`, module `ckcconfigurateurdistriclos` (présent) | lien par langue | `_partials/home/configurator-cta.tpl` à créer |
| `A08` | blocs 10 et 11 : titre et carrousel de kits | CE `text-editor` + `product-carousel` | produits, prix, avis | `_partials/home/kits-grid.tpl` à créer (remplace `kits-carousel.tpl` proposé) |
| `A09` | bloc 12 « Magasins en France » (remplacé dans la maquette), blocs 13 et 14 « Service de pose » (sans équivalent) | CE `html` + `text-editor`, `icon`, `button` | à arbitrer : mentions France et service de pose | `_partials/home/delivery.tpl` à créer ; contenu à valider d'abord |
| `A10` | bloc 15 : service client + espace Pro | CE `text-editor`, `button`, `html` (`#section-service-client`) ; module `ckc_espacepro` (présent) | téléphone, horaires, lien Pro, suivi des clics | `_partials/home/customer-service-pro.tpl` à créer |
| `A11` | bloc 18 : Avis clients (pilote déjà hors CE) | module `ckcproductreviews`, plugin `themes/classic/plugins/function.ckchomereviews.php` | widget, carrousel, lien Avis Vérifiés | `_partials/home/customer-reviews.tpl` **existe** (voir ci-dessous) |
| `A12` | blocs 16 et 17 : textes SEO | CE `text-editor` (`#bloc-seo-footer`) | textes et liens internes | `_partials/home/seo-fences.tpl` et `seo-privacy-gates.tpl` (proposés) à fusionner en `_partials/home/faq-seo.tpl` à créer |
| `A13` | aucun | aucun bloc newsletter sur l'accueil dev, aucun module d'inscription dans `modules/` | consentement, destinataire | `_partials/home/newsletter.tpl` à créer ; décision préalable |
| `F01`–`F04` | bloc 19 : footer principal, partagé | CE Footer ID 2 (`CE_FOOTER`, `.elementor-2170101`) ; gabarits natifs `_partials/footer.tpl`, `footer-logo-social.tpl`, `footer-nav.tpl`, `footer-bottom.tpl` (existent, court-circuités par CE) | logo, texte, réseaux, listes, liens cookies | gabarits natifs à auditer, puis `_partials/footer-main.tpl` (proposé) ; `F03` à créer |

Blocs actuels sans équivalent dans la maquette : 1 (promo vide), 9 (bannière partenaire FDJ), 12 (« Magasins en France ») et 13–14 (service de pose). Leur sort est à décider avant l'étape de la zone voisine ; ils ne sont pas supprimés par cette documentation.

Ordre : le site actuel place l'intro SEO avant les catégories, la FAQ SEO avant les avis, et le service de pose après les kits ; la maquette place catégories puis intro, avis puis FAQ, et ne garde pas le service de pose.

### Avis clients (`A11`) : état réel sur dev

Vérifié pendant cette passe sur `http://cloture-discount.es.test/` (ES, rendu navigateur) : un seul `#ckcproductreviews`, dans `#content`, après le contenu CE (`elementor-1170101`) ; le footer CE est présent (`elementor-2170101`) ; le partial est suivi par Git (commit `bbb7e32b6`, aucune modification locale). Le raccordement est un `{include file='_partials/home/customer-reviews.tpl'}` placé dans `modules/creativeelements/views/templates/front/theme/index.tpl`, fichier du module qu'une mise à jour de Creative Elements écraserait (procédure de reprise dans le README de sortie CE). Le partial n'affiche rien hors accueil ou hors boutique 1.

Réutilisation prévue : garder le partial et le point d'appel `{ckchomereviews}` comme source de données. Le rendu actuel (widget du module) n'a pas la mise en page de `A11` (grand chiffre, citation unique, pastilles numérotées) : l'étape décide si le style se pose en SCSS sur le balisage du module ou si le module fournit un balisage adapté. Elle ne duplique pas le bloc. Les rendus EN et CA n'ont pas été revérifiés dans cette passe (recette du pilote du 26/11 : ES, EN, CA conformes).

### Footer partagé

Le même footer CE sert la boutique 1 : accueil, catégorie 94 (`/94-kit-cloture-rigide-a-sceller`) et fiche produit 1267 (`/cloture-rigide/1267-panneau-rigide.html`), selon la sortie CE. La recette de `F01`–`F04` doit donc couvrir ces trois pages (bureau et mobile), pas seulement l'accueil. Le footer actuel de l'accueil dev fait 433 px de haut en bureau ; son contenu observé : phrase de présentation, six réseaux (Facebook, X, YouTube, Instagram, TikTok, Pinterest), liens de compte, suivi, mentions, CGV, blog, magasins, carte des installateurs, confidentialité, ligne de droits « © Cloture-Discount & Districlos Todos los derechos reservados - Agencia web ckc-net ». La mention de l'agence n'est pas dans la maquette.

## Particularités à traiter avant l'intégration

### Contenus dynamiques et langues (ES, EN, CA)

- Dynamiques : produits, prix, anciens prix, notes, drapeaux (`A06`, `A08`) ; panier et compte (`H02`) ; avis (`A11`) ; arbre de catégories (`H03`, `A04`) ; téléphone et seuils. Aucune de ces valeurs ne doit être figée dans un `.tpl`.
- Les textes fixes de la maquette sont en castillan. Pour EN et CA, les libellés passent par la convention du thème `{l s='…' d='Shop.Theme.Custommodules'}` avec les catalogues `themes/classic/translations/{es-ES,en-US,ca-ES}/ShopThemeCustommodules.*.xlf` ; les liens par `$link` (`getModuleLink`). Le contenu CA actuel est une copie du contenu ES.
- **Textes plus longs** : l'anglais et le catalan peuvent dépasser le castillan sur les éléments à largeur contrainte : bouton « Productos » et liens de l'en-tête (`H02`), bandeau (`H01`), segmented « Producto / Instalado » (`A06`), boutons à hauteur fixe de 48 px (`A01a`, `A07`, `A08`, `A09a`), étiquettes (`A01`), pastilles « Promo −5 % » du méga-menu, bouton de carte « Ver el producto ». À tester par langue lors de chaque étape ; les largeurs fixes de la maquette ne sont pas à reprendre telles quelles.

### Contenu France ou à valider pour l'Espagne

Ce sont des décisions de publication, distinctes de l'apparence. Le visuel peut être intégré avec un contenu provisoire ; la publication attend la décision. Rien n'est décidé ici.

- `A03` : le bandeau est un crédit Oney (« design imposé par Oney », visuels des plans pris sur le site FR). Oney est **hors V1** : intégrer l'apparence seulement si un contenu de paiement fractionné valide existe pour l'Espagne, sans brancher de service.
- `A05` : « su red de tiendas presente en toda Francia ». `A09` : textes de livraison proposés par l'agence, à valider. `A11` : citation citant la boutique de Hénin-Beaumont et chiffres Avis Vérifiés (338 avis sur 12 mois, 6 917 depuis 2015). `F02` : « Tiendas », « Mapa de instaladores », « Ofertas de empleo ».
- Promotion Black 2 Weeks (`H01`, `A01b`, `A06`, `H03`) : dates du 16 au 30 novembre, « 75 € de regalo por cada 500 € », « BLACK2WEEKS » ; à ne reprendre que si une promotion équivalente existe pour l'Espagne.
- Seuils de livraison **incohérents dans la maquette** : 999 € (`H01`, `A01b`), 1 499 € (`A06`), 450 € (`A10b`). À arbitrer avant de les coder.
- Téléphone : la maquette contient le marqueur `+34 [TELÉFONO ES]` ; l'accueil dev affiche aujourd'hui `04 22 53 10 34` en en-tête. Horaires de `A10a` à confirmer.
- `A07` : prix de départ et prix au mètre linéaire à confirmer (source du calcul).
- Mentions « Cloture-Discount & Districlos » et « Precios con IVA incluido » (`F04`) à confirmer.
- Médias : 25 URL de la maquette pointent vers `https://www.cloture-discount.fr` (pictogrammes du méga-menu, photos, logos de paiement) ; à copier ou remplacer, jamais à appeler depuis le thème ES.
- Hors V1, non repris : ERP, Divalto, Neo10, Hotspot, marketplaces, Dealt, Oney (voir `A03`), configurateur sur mesure par fiche.

### Creative Elements

Les blocs rendus par CE ne se remplacent pas par un simple ajout : un bloc migré demande de retirer la section CE correspondante et d'inclure le nouveau gabarit dans la même fenêtre, avec retour arrière. La procédure est dans `../sortie-elementor/README.md` (« Pilote Avis clients » et « Déroulé réutilisable ») ; ce dossier ne la répète pas. L'accueil réel est rendu par `modules/creativeelements/views/templates/front/theme/index.tpl` : un override de `themes/classic/templates/index.tpl` n'est pas servi tant que `CE_PAGE_INDEX` porte le corps de page.
