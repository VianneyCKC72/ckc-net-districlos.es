# Règles visuelles de la maquette

Maquette auditée : `c27dd29` (voir [README](README.md)). Les repères (`A04`…) sont définis dans [`01-zoning.md`](01-zoning.md).

## Lire ce document

- Chaque règle `R-xx` est applicable seule. Elle donne la valeur **du code** (unité d'origine : `rem`, `%`, `clamp()`, variable) et, quand elle est fluide, la valeur **calculée dans le navigateur** à 390, 1024 et 1440 px de viewport. Les styles calculés viennent de la maquette déployée, mesurés élément par élément ; les valeurs fixes de `app.css` ont été recoupées avec ces mesures.
- Convention de la maquette : 1 rem = 16 px. Tailwind écrit les espacements en multiples de 4 px (`p-8` = 32 px, `gap-3` = 12 px) ; la colonne « px » les convertit.
- **Les variantes sont conservées telles quelles**, sans harmonisation (trois pavés « bleu canard » de hauteurs différentes, deux familles de rayons…). Un écart est noté « variante », pas corrigé. Les tailles de texte sont des classes nommées par leur valeur en px (`text-17` = 17 px) ; les demi-tailles ont un nom d'usage.
- Source des jetons : `prototype/src/css/app.css` (bloc `@theme`). Sources de comportement : `prototype/src/css/sections/*.css`.

## Typographie

### R-01 Police

- Famille : `"Archivo Variable", Archivo, system-ui, sans-serif` (`--font-sans`), police variable auto-hébergée (`@fontsource-variable/archivo`, axe des graisses). `--font-mono` pointe vers la même famille : les « étiquettes » (classe `mono`) sont de l'Archivo.
- Corps : 16 px (`--text-16`), interligne 1,5, couleur `--color-text`, lissage `antialiased`, `overflow-x: hidden`.
- Graisses utilisées : 300 (second mot des titres), 400, 500, 600 (titres, boutons, étiquettes), 700 (logo, `DISTRICLOS` géant, texte Oney).

### R-02 Style des titres de section

- Classe `text-title`, graisse 600, `leading-none` (interligne 1), interlettrage `-.04em`, couleur encre `--color-ink` (blanc sur fond sombre).
- Le titre est souvent en deux temps : première partie en 600, seconde en `<i>` de graisse 300 sans italique (`font-style: normal`). Sur `A07` la seconde partie prend la couleur `--color-leaf`. Les titres sont découpés mot à mot et animés à l'arrivée (`data-split`) sauf `A13`.
- Variantes de titre : hero (`text-hero-bento`, 600, interligne 1,04, interlettrage `-.045em`) ; service (`text-help`, 600, interligne 1,02, `-.04em`) ; accordéon (`text-seo`, 600, `-.03em`).

### R-03 Échelle de tailles fixes

Tailles nommées d'après leur valeur (en `rem`), à reprendre telles quelles. Le décompte donne le nombre d'usages dans les partials ; « 0 » = jeton défini mais non utilisé par la page actuelle (ne pas importer).

| Jeton | rem | px | Usages | Emploi principal |
|---|---|---|---:|---|
| `text-micro` | 0.59375 | 9,5 | 1 | signature du logo |
| `text-10` | 0.625 | 10 | 2 | note des cartes kit sur mobile |
| `text-11` | 0.6875 | 11 | 5 | étiquettes, note de carte |
| `text-12` | 0.75 | 12 | 7 | « Desde », titres de colonne du footer, pastilles d'avis, cadeau de la tuile promo |
| `text-small` | 0.78125 | 12,5 | 5 | étiquettes larges, mentions (consentement, ligne légale) |
| `text-13` | 0.8125 | 13 | 21 | bandeau, étiquettes, bouton de carte, compteur |
| `text-caption` | 0.84375 | 13,5 | 1 | pied de tuile promo |
| `text-14` | 0.875 | 14 | 18 | boutons, liens de navigation, textes secondaires |
| `text-body-sm` | 0.90625 | 14,5 | 3 | liens du footer, lien « Ver todas las opiniones » |
| `text-15` | 0.9375 | 15 | 10 | réassurance, lien de section |
| `text-16` | 1 | 16 | 7 | corps, champ |
| `text-17` | 1.0625 | 17 | 9 | phrases d'introduction, nom de produit |
| `text-18` | 1.125 | 18 | 3 | nom de catégorie, avantages Pro |
| `text-19` | 1.1875 | 19 | 2 | nom de catégorie du hero (mobile) |
| `text-20` | 1.25 | 20 | 1 | encart du méga-menu |
| `text-21` | 1.3125 | 21 | 3 | logo, texte de la promo, phrase de livraison |
| `text-22` | 1.375 | 22 | 1 | étoiles de la note |
| `text-24` | 1.5 | 24 | 3 | prix, titre d'étape |
| `text-26` | 1.625 | 26 | 1 | nom de la catégorie du hero |
| `text-28` | 1.75 | 28 | 1 | « /5 » |
| `text-30` | 1.875 | 30 | 1 | titre du méga-menu |
| `text-32` | 2 | 32 | 1 | montant du cadeau de la tuile promo |
| `text-note`, `text-34`, `text-40`, `text-44`, `text-stores`, `text-stores-label` | | | 0 | non utilisés |

### R-04 Tailles fluides

Chaque jeton est `clamp(min, préférée en vw, max)`. Valeurs calculées pour un viewport de 390, 1024 et 1440 px (le vw compte la barre de défilement ; la page mesure 15 px de moins en bureau). « Plafond » : largeur à partir de laquelle le maximum est atteint.

| Jeton | Code | 390 | 1024 | 1440 | Plafond | Emploi |
|---|---|---:|---:|---:|---:|---|
| `text-title` | `clamp(2.25rem, 4.2vw, 4rem)` | 36 | 43,01 | 60,48 | 1524 | titres de section |
| `text-hero-bento` | `clamp(2rem, 3.3vw, 3.25rem)` | 32 | 33,79 | 47,52 | 1576 | h1 du hero |
| `text-offer-bento` | `clamp(4.5rem, 7vw, 7rem)` | 72 | 72 | 100,8 | 1600 | « 75 € » de la promo |
| `text-banner` | `clamp(2.125rem, 3.5vw, 3.25rem)` | 34 | 35,84 | 50,4 | 1486 | « −40 % » de la liquidation |
| `text-intro` | `clamp(1.3125rem, 1.95vw, 1.8125rem)` | 21 | 21 | 28,08 | 1487 | paragraphe d'intro |
| `text-story` | `clamp(2.5rem, 3.7vw, 3.5rem)` | 40 | 40 | 53,28 | 1514 | titre de la tuile du rail |
| `text-help` | `clamp(1.875rem, 3vw, 2.75rem)` | 30 | 30,72 | 43,2 | 1467 | titre du service client |
| `text-phone` | `clamp(2.125rem, 3.6vw, 3.375rem)` | 34 | 36,86 | 51,84 | 1500 | téléphone |
| `text-score` | `clamp(6.875rem, 11vw, 10.625rem)` | 110 | 112,64 | 158,4 | 1545 | note « 4,6 » |
| `text-quote` | `clamp(1.375rem, 2.3vw, 2.125rem)` | 22 | 23,55 | 33,12 | 1478 | citation d'avis |
| `text-quote-long` | `clamp(1.125rem, 1.55vw, 1.375rem)` | 18 | 18 | 22 | 1419 | citation longue |
| `text-seo` | `clamp(1.25rem, 2vw, 1.75rem)` | 20 | 20,48 | 28 | 1400 | questions de la FAQ |
| `text-giant` | `clamp(3rem, 15.6vw, 14.75rem)` | 60,84 | 159,74 | 224,64 | 1513 | « DISTRICLOS » du footer |
| `--spacing-card` | `clamp(16.5rem, 26vw, 26.25rem)` | 264 (mobile : `76vw` = 296,4) | 266,24 | 374,4 | 1615 | largeur des cartes du rail |

Interlignes et interlettrages associés (mesurés) : `text-title` interligne 1 et `-.04em` ; `text-score` interligne `.8` et `-.07em` ; `text-giant` interligne `.8` et `-.06em` ; `text-offer-bento` interligne `.86` et `-.055em` ; `text-banner` interligne `.95` et `-.05em` ; `text-story` interligne `.94` et `-.05em` ; `text-intro` interligne 1,32 et `-.02em` (graisse 500) ; `text-quote` interligne 1,22 et `-.03em` (graisse 500).

### R-05 Niveau HTML et style visuel

Le niveau de balise ne suit pas toujours le style : à conserver, ou à corriger consciemment à l'intégration.

| Repère | Balise | Style visuel |
|---|---|---|
| `A01a` | `h1` (seul de la page) | `text-hero-bento` 600 ; mots clés (`.kw`) en `--color-teal`, `<i>` en graisse 300 |
| `A04`, `A06`, `A07`, `A08`, `A09a`, `A12`, `A13` | `h2` | `text-title` (R-02) |
| `A05` colonne gauche | `h2` | **étiquette** : 13 px, graisse 600, interligne 1,6, couleur `--color-muted`, au-dessus d'un filet |
| `A05` colonne droite | `p` | `text-intro` 500 |
| `A10a` | `h2` | `text-help` ; le téléphone est un lien `a` en `text-phone` |
| `A11a` | `span` | `text-score` (pas de titre) |
| `A11b` | `blockquote` | `text-quote` ou `text-quote-long` |
| `A12` questions | `h2` dans `summary` | `text-seo` : **même niveau que leur titre de section** ; à passer en `h3` à l'intégration si le référencement le demande |
| `A01b`, `A01c`, `A01d`, `A04` noms, prix | `b` ou `span` | titres visuels sans balise de titre |
| `F02` titres de colonne | `h3` | étiquette 12 px, 600, vert `--color-lime` |
| `H03` | `h3` (volet 3), `h4` (groupes) | 30 px 700 ; 15 px 600 en bleu canard |

### R-06 Étiquettes et liens soulignés

- Classe `mono` : Archivo 600, chiffres tabulaires, interlettrage 0, taille posée à part (13 px en général, 11 px dans les cartes produit, 12 px dans les pastilles d'avis). Le nom vient de l'ancienne police DM Mono.
- Classe `link-u` : graisse 600, soulignement avec décalage de 4 px (`underline-offset: 4px`) ; le lien de `A04` la surcharge en 500 (mesuré 500, 15 px) ; `H01` utilise un décalage de 3 px.
- Les textes secondaires sont en `--color-muted` ; le texte courant en `--color-text`, les titres en `--color-ink`.

## Mise en page

### R-07 Conteneur et gouttières

- `.wrap` : `max-width: 1440px`, centré, `padding-inline: 40px`, 20 px sous 861 px. Contenu mesuré : 1345 px à 1440 de viewport (page de 1425 px).
- `--gutter` : `max(40px, calc((100vw - 1440px) / 2 + 40px))`, 20 px sous 861 px. Elle donne la marge des rails qui débordent jusqu'au bord de l'écran (`A06`) pour qu'ils restent alignés sur le conteneur : 40 px à 1440, 280 px à 1920.
- La page tient dans `<main>` : fond `--color-stone`, bas arrondi à 24 px, marge basse 140 px (88 px sous 861 px). Le footer passe dessous avec un recouvrement de 24 px.

### R-08 Grilles par zone

| Zone | ≥ 1101 | 861 – 1100 | ≤ 860 |
|---|---|---|---|
| `A01` | 12 colonnes, écart 12 ; disposition `top` : titre en 12, promo 6 + liquidation 3 + catégorie 3 ; rangée de tuiles `clamp(340px, 100svh − 480px, 420px)` | 12 colonnes empilées : titre 12, promo 12, liquidation 7 + catégorie 5 (hauteur mini 300 px) | 2 colonnes : titre 2, promo 2, liquidation 1 + catégorie 1 (hauteur mini 240 px) |
| `A02` | 4 colonnes, filets verticaux | 4 colonnes | 2 colonnes |
| `A04` | 5 colonnes, écart 16 | 3 colonnes | 2 colonnes, écart 12 |
| `A05` | 4fr / 8fr, écart 64 | 4fr / 8fr | 1 colonne, écart 20 |
| `A06` | rail, écart 20, carte `--spacing-card` | idem | écart 12, carte 76 vw |
| `A07` | 2 colonnes 1fr, écart 64 | 1 colonne, écart 40 | 1 colonne, étapes empilées |
| `A08` | 4 colonnes, écart 16 | 2 colonnes | 2 colonnes, écart 10 en x et 24 en y |
| `A09a`, `A09b` | 7fr / 5fr, écart 64 ; étapes en 3 colonnes (écart 32) | idem | 1 colonne, écart 28 ; étapes 1 colonne (écart 28) |
| `A10` | 5fr / 7fr, écart 64 | idem | 1 colonne, écart 32 |
| `A11` | 4fr / 8fr, écart 64 | idem | 1 colonne, écart 32 |
| `A12`, `A13` | `A13` 2 colonnes écart 64 ; `A12` pleine largeur | idem | 1 colonne |
| `F` | 4fr + 3 × 2,6fr, écart 40 | idem | 1 colonne, écart 32 |

Points de rupture : `sm` 601, `md` 861, `lg` 1101, `xl` 1241 px (`max-md` = ≤ 860, `max-lg` = ≤ 1100, `max-xl` = ≤ 1240). Les bascules mesurées sont dans `01`.

### R-09 Espacements

| Usage | Valeur | px |
|---|---|---|
| Marge haute de section `sec` | `--spacing-sec` 8.75rem ; mobile `--spacing-sec-m` 5.5rem | 140 ; 88 |
| `A06` marge haute | `pt-20` ; mobile `pt-14` | 80 ; 56 |
| Bloc sombre `A07` | marge haute `mt-35` (mobile `mt-22`) ; marges internes `py-20` (mobile `py-14`) | 140 (88) ; 80 (56) |
| En-tête de section (titre + lien ou bouton) | `mb-10` ; `A04` et le titre de `A12` : mobile `mb-7` ; `A09a` : `mb-12`, mobile `mb-8` | 40 ; 28 ; 48 (32) |
| Phrase sous un titre | `mt-3.5` | 14 |
| Hero | marge haute `pt-4` (mobile `pt-3`), basse `pb-5`, écart `gap-3` | 16 (12), 20, 12 |
| Tuiles du hero | titre `p-8` (mobile `p-5`) ; promo `p-8` (mobile `p-5`) ; liquidation `p-6` (mobile `p-4`) ; catégorie `p-5` (mobile `p-4`) | 32 (20) ; 32 (20) ; 24 (16) ; 20 (16) |
| Réassurance | cellule `px-5 py-5.5` ; bandeau Oney `mt-8` (mobile `mt-6`), `px-5 py-3` | 20/22 ; 32 (24) ; 20/12 |
| Carte catégorie | pied `px-4 py-3.5` (mobile `p-3`) | 16/14 (12) |
| Carte produit | écart `gap-4` ; pied de prix `pt-3.25` | 16 ; 13 |
| Intro `A05` | `mt-16` (mobile `mt-10`) | 64 (40) |
| Bloc « étapes » `A09b` | `px-10 pt-9 pb-12` (mobile `px-5 pt-6 pb-8`) | 40/36/48 (20/24/32) |
| Avis `A11b` | `px-11 pt-10 pb-7` (mobile `px-5 pt-6 pb-4.5`) ; hauteur mini `min-h-110` | 44/40/28 (20/24/18) ; 440 |
| Footer | `pt-20 pb-27.5` ; écart de colonnes `gap-10` ; logotype `mt-16` ; ligne légale `mt-2 pt-5` | 80/110 ; 40 ; 64 ; 8/20 |
| En-tête | barre `h-19` (compacte `h-15`) ; mobile `h-16` (compacte `h-14`) ; bandeau `min-h-10`, `py-1.25` | 76 (60) ; 64 (56) ; 40, 5 |

### R-10 Couleurs

Jetons de `@theme` (valeurs identiques en code et en style calculé). `--color-lime`, `--color-green` et `--color-leaf` ont la même valeur ; les noms sont conservés.

| Jeton | Valeur | Usage |
|---|---|---|
| `stone` | `#F2EEE7` | fond de page, fond de l'encart configurateur du hero |
| `paper` | `#FBFAF7` | cartes, champs, tuile titre du hero |
| `ink` | `#10201F` | texte fort, fonds sombres, bordures de boutons |
| `ink-2` | `#0B1817` | roues du camion |
| `text` | `#18211F` | texte courant (couleur du `body`) |
| `muted` | `#56615F` | texte secondaire |
| `line` | `rgba(16, 32, 31, .16)` | filets et bordures |
| `line-dark` | `rgba(255, 255, 255, .16)` | filets sur fond sombre |
| `tile` | `#E6E0D6` | tuile des produits détourés |
| `sand` | `#E9E3D8` | fond des photos de catégorie |
| `teal` | `#026473` | couleur Districlos : boutons pleins, liens actifs, mots clés |
| `teal-dark` | `#013841` | survol des boutons bleu canard |
| `oney` | `#065968` | bandeau de paiement |
| `green`, `lime`, `leaf` | `#7CBA49` | vert Districlos : puces, CTA configurateur, pastilles d'étape, titres du footer |
| `pink`, `promo` | `#FF144E` | promotions, remises, prix remisé |
| `pink-light` | `#FF5C85` | rose sur fond sombre |
| `star` | `#D9951A` | étoiles |
| `amber` | `#FFA400` | bouton « Accedo a mi espacio PRO » |
| `mist` | `#D5E0DD` | texte du bandeau |
| `sage` | `#B7C6C3` | texte secondaire sur fond sombre |
| `fog` | `#A9B9B6` | étiquettes sur fond sombre |
| `slate` | `#93A6A2` | ligne légale du footer |
| `ash` | `#B9BDB6` | mots de l'intro avant remplissage |
| `foot` | `#C2D0CD` | texte du footer |
| `night` | `#111111` | tuile Black 2 Weeks du rail |
| `deep` | `#0E3A40` | survol de cette tuile |
| `white`, `black` | `#FFFFFF`, `#000000` | |

Dégradés : tuile liquidation `from-ink` → `via-ink/40` → transparent (vers le haut) sur photo à 70 % d'opacité ; tuile catégorie `from-ink/70` → transparent jusqu'à 60 % ; carte Pro : photo à 40 % d'opacité sous un voile `linear-gradient(90deg, rgba(16,32,31,.96), rgba(16,32,31,.6))`.
### R-11 Surfaces, rayons, ombres

- Rayons : `--radius-card` **10 px** (cartes, boutons, champs, tuiles), `--radius-panel` **14 px** (encart configurateur du hero), **8 px** (`rounded-lg` : bouton de carte, lien mis en avant de l'en-tête, pastilles sociales, pastilles d'avis, cadeau de la tuile), **6 px** (`rounded-md` : étiquettes), **7 px** (curseur du segmented), 5 px (pastille du méga-menu), rond (`rounded-full` : flèches, avatar, boutons ronds), 24 px (bas de `<main>`).
- Bordures : 1 px `--color-line` (cartes, bandeaux) ; **1,5 px** `--color-ink` (boutons, champs, bouton rond, segmented) rendue 1 px à un DPR de 1.
- Ombres : `--shadow-hdr` `0 14px 30px -24px rgba(16,32,31,.4)` (en-tête réduit, recherche mobile au focus) ; `--shadow-mega` `0 40px 80px -30px rgba(16,32,31,.45)` (tiroir) ; `--shadow-tile` `0 24px 40px -28px rgba(16,32,31,.5)` ; `--shadow-cur` `0 10px 24px -12px rgba(16,32,31,.5)` ; `--shadow-fly` `0 24px 44px -22px rgba(16,32,31,.55)` (miniature qui s'envole vers le panier) ; `--shadow-video` `0 30px 60px -20px rgba(0,0,0,.45)` ; volet 3 du méga-menu `30px 0 60px -30px rgba(16,32,31,.35)`.
- Cartes : fond `paper`, bordure 1 px `line`, rayon 10 px. Tuiles sombres : fond `ink` sans bordure.

## Boutons et liens

### R-12 Boutons : variantes et états

Mesures sur la maquette (bureau). Hauteurs : `h-12` = 48, `h-11` = 44, `h-13` = 52, `h-9.5` = 38, `h-9` = 36 px.

| Variante | Où | Taille (hauteur, texte) | Rayon | Couleurs (repos) | Survol |
|---|---|---|---|---|---|
| Bouton d'action `btn` plein (`solid`) | `A01a`, `A09a` | 48 px ; 14 px / 600, interlettrage `.01em` ; marges `pl-5.5 pr-4.5` (22/18) ; bordure 1,5 px | 10 | fond et bordure `teal`, texte blanc | bordure `teal-dark` ; fond `teal-dark` qui monte en vague |
| `btn` contour (`outline`) | `A08` « Ver todos los kits » | idem | 10 | texte et bordure `ink`, fond transparent | fond `teal` qui monte, bordure `teal`, texte blanc |
| `btn` vert (`lime`) | `A07` | idem | 10 | fond et bordure `lime`, texte `ink` | fond blanc qui monte, bordure blanche |
| `btn` jaune (`amber`) | `A10b` | idem | 10 | fond et bordure `amber`, texte `ink` | fond blanc qui monte, bordure blanche |
| `btn` clair (`light`) | défini, non utilisé sur l'accueil | idem | 10 | bordure et texte blancs | fond blanc, texte `ink` |
| CTA de la promo (`.b-cta`) | `A01b` | 48 px ; 14 px / 600 ; `px-5` (20) | 10 | fond blanc, texte `ink` | fond `teal`, texte blanc (300 ms) |
| Bouton de carte (`.see`) | `A06`, `A08` | **38 px** ; 13 px / 600 ; `px-3.5` (14) | **8** | fond `teal`, texte blanc | fond `teal-dark` (300 ms), flèche qui avance de 3 px ; sur mobile des kits : carré 38 px sans texte |
| Lien mis en avant de l'en-tête | `H02` « Configure su valla » | **36 px** ; 14 px / **500** ; `px-3.5` | **8** | fond `teal`, texte blanc | fond `teal-dark` (250 ms) |
| Bouton menu | `H02` « Productos » | **44 px** (compact 40) ; 14 px / 600 ; `px-4` ; bordure 1,5 px | 10 | transparent, bordure et texte `ink` | fond et bordure `teal`, texte blanc ; idem menu ouvert |
| Bouton d'envoi | `A13` « Suscribirme » | **52 px** ; 16 px / 600 ; `px-6` ; sans bordure | 10 | fond `teal`, texte blanc | fond `teal-dark` (300 ms) |
| Bouton rond | `A06`, `A11b` | 48 × 48 ; bordure 1,5 px | rond | transparent, bordure `ink` | fond et bordure `teal`, texte blanc ; désactivé : opacité 28 % |
| Flèche ronde de carte | `A04` | 34 × 34 ; bordure 1,5 px | rond | transparent, bordure `ink` | fond et bordure `teal`, texte blanc |
| Flèche ronde du hero | `A01c`, `A01d` | 44 × 44 | rond | blanc (`A01c`), `lime` (`A01d`), texte `ink` | flèche qui avance de 3 px |
| Bouton `+` / `−` | `A12` | 40 × 40 ; bordure 1,5 px | rond | bordure et `+` `teal` | voile `teal` à 10 % ; ouvert : fond `teal`, `−` blanc |
| Pastille d'avis | `A11b` | 34 × 34 ; 12 px / 600 | 8 | transparente, texte `muted` | bordure `line` ; active : fond `teal`, texte blanc |
| Pastille sociale | `F01` | 35,5 px ; 13 px ; `px-3 py-1.75` ; bordure 1 px `line-dark` | 8 | transparente, texte blanc | fond blanc, texte `ink` |
| Segmented | `A06` « Producto / Instalado » | 48 px, rayon 10, bordure 1,5 px `ink`, marge interne 3 ; boutons 14 px / 600 | 10 (curseur 7) | curseur `teal` qui glisse (600 ms) | texte actif blanc |

Mécanique du bouton `btn` (`prototype/src/css/sections/button.css`) : un fond (`::before`) découpé par `clip-path: inset(100% 0 0 0 round 50% 50% 0 0)` monte du bas en vague au survol (`inset(0)`, 650 ms, `cubic-bezier(.55, 0, .15, 1)`) ; couleur et bordure changent en 500 ms sur la même courbe ; le libellé roule de 100 % vers le haut (copie dans `data-label`, 550 ms, `--ease-brand`) ; la flèche sort à droite puis revient par la gauche (animation `btn-arrow`, 600 ms : 0 % neutre, 45 % `translateX(130%)`, 46 % `translateX(-130%)`, 100 % neutre). Focus clavier : contour de 2 px `teal`, décalage 3 px. Aucun état « désactivé » défini pour `btn`.

Valeurs d'état vérifiées par forçage `:hover` dans le navigateur : `btn` plein → bordure et fond `#013841` ; `btn` contour → fond et bordure `#026473`, texte blanc ; bouton menu → fond et bordure `#026473`, texte blanc ; `.see` → fond `#013841` ; `.b-cta` → fond `#026473`, texte blanc ; image de promo → `translateY(-6px) rotate(-2deg)` en 1 s ; image de carte catégorie → `scale(1.09)` en 1,1 s ; rond de carte catégorie → fond et bordure `#026473`, texte blanc.

### R-13 Liens et champs

- Liens de navigation de l'en-tête : 14 px / 500, bleu canard au survol (250 ms) ; liens de service 13 px, couleur `muted`, mêmes transitions. Liens du footer : 14,5 px, `foot` puis blanc au survol (250 ms).
- Lien de section (`link-u`, `A04`, `A10a`, `A11a`) : souligné (R-06).
- Champs : recherche de l'en-tête et champ de `A13` en `paper`, bordure 1 px `line` (recherche) ou 1,5 px `ink` (newsletter), rayon 10 px ; hauteurs 44 px (compact 40) et 52 px. Focus recherche : bordure `ink`. Focus newsletter : anneau de 3 px `lime` (`box-shadow`). Marqueur de remplissage `#757575`.
- Case de consentement : 16 px, `accent-color: teal`.

## Images, effets et mouvement

### R-14 Images et ratios

| Élément | Règle |
|---|---|
| Photo de carte catégorie | ratio 4/5, `object-fit: cover`, fond `sand` ; zoom initial 1,02, au survol 1,09 (1,1 s) |
| Tuile produit (`A06`, `A08`) | ratio 720/749, fond `tile`, produit détouré en `mix-blend-mode: multiply` ; photo d'ambiance masquée au centre (`clip-path: inset(0 50% 0 50%)`) qui s'ouvre au survol ou en vue « Instalado » (0,9 s) avec un zoom de 1,06 (variable `--z`) |
| Tuile promo du hero | photo détourée à 96 % de la largeur de sa colonne, `mix-blend-mode: multiply`, masquée sous 861 px |
| Tuiles liquidation et catégorie | photo en fond (`object-fit: cover`, `inset: 0`), zoom 1,02 → 1,08 (1,2 s) ; liquidation à 70 % d'opacité |
| Encart configurateur du hero | photo 92 × 68 px, `object-fit: cover`, rayon 8 px |
| Aperçu `A07` | carte en ratio 6/5 (16/10 sous 1101 px), fond `tile`, porte dessinée animée |
| Carte Pro `A10b` | photo à 40 % d'opacité sous voile, hauteur mini 500 px, décalage de parallaxe |
| Logo | pictogramme 39 px de haut (32 px en barre compacte) ; version blanche de 190 px dans le footer |

### R-15 Mouvement

- Courbe de marque `--ease-brand: cubic-bezier(.2, .7, .2, 1)`, utilisée 15 fois ; courbe par défaut des transitions `ease`.
- Durées CSS fréquentes : 250 ms (couleurs de liens), 300 ms (fonds de boutons), 400 ms, 500 ms (flèches, barre d'en-tête), 600 ms (curseur du segmented). Tuiles : photo 1,2 s, promo 1 s, carte catégorie 1,1 s, ouverture de photo de carte 0,9 s + zoom 1,3 s, tuile du rail 0,9 s (fond qui monte).
- En-tête : hauteur et ombre en 500 ms ; logo en 500 ms.
- Méga-menu : ouverture d'un volet par `clip-path` en 0,55 s, contenu en fondu glissé 0,4 s ; mobile : glissement de 0,45 s.
- Au défilement (GSAP + ScrollTrigger, Lenis pour le défilement doux) : entrée des tuiles du hero (découpe par le bas), sortie du hero (rotation et opacité, `scrub .6`), titres mot à mot (SplitText), filets qui se tracent, apparitions, parallaxe, ouverture du configurateur, camion de `A09b`, lettres du logotype géant du footer qui montent, barre de progression `G01`. Les durées GSAP détaillées sont dans `prototype/src/js/modules/*.js` et n'ont pas été relevées une à une.
- Rail `A06` : glisser avec inertie à la souris (classe `rail-js`, pointeur fin), défilement natif aimanté ailleurs.
- Avis `A11b` : défilement automatique des citations, mouvement coupé si le mouvement est réduit.

### R-16 Mouvement réduit et états de `<html>`

- `prefers-reduced-motion: reduce` : une règle CSS globale coupe toute `animation` et toute `transition` (`!important`). Côté JavaScript, `main.js` ne pose pas la classe `anim`, ne démarre ni Lenis, ni le hero animé, ni les entrées au défilement, ni le défilement automatique des avis, ni l'effet de dévoilement du footer. Les interactions (menu, FAQ, rail, en-tête compact, bascule « Instalado ») restent actives. La page doit rester complète et lisible : les tuiles du hero ne sont masquées (`clip-path`) que si `html.anim` est présent.
- Classes de `<html>` : `anim` (mouvement autorisé), `rail-js` (souris fine), `foot-reveal` (présente quand la hauteur du footer est inférieure ou égale à celle de la fenêtre ; recalculée au redimensionnement), `lenis` (défilement doux actif).
- Écrans tactiles : variante `touch` (`@media (hover: none)`) ; l'ouverture de la photo d'ambiance au survol n'existe qu'avec `@media (hover: hover)`.

### R-17 Style général

La maquette est un catalogue de clôtures sobre et lumineux : fond pierre chaud, cartes papier à bords de 10 px, texte encre quasi noir à base d'Archivo variable en graisse 600 et titres serrés qui passent à 300 sur le second mot. Les contrastes forts viennent de deux couleurs de marque, le bleu canard (`#026473`, actions et mots clés) et le rose (`#FF144E`, promotions), avec le vert du logo en ponctuation et le jaune réservé à l'espace Pro. Les blocs sombres (configurateur, étapes de commande, carte Pro, footer) rythment la page. Le mouvement est généreux mais discret : tuiles qui se découvrent, boutons à fond qui monte, photos qui s'ouvrent, texte qui se remplit mot à mot.

## Point de départ : thème actuel (mesuré sur l'accueil ES dev, 1440 px)

À comparer avant chaque étape de `03`. Valeurs calculées dans le navigateur, sans toucher au thème.

| Sujet | Thème actuel | Maquette |
|---|---|---|
| Police | Poppins, importée de Google Fonts (`themes/classic/_dev/css/theme.scss`, ligne 1), corps 16 px / interligne 24 px | Archivo variable auto-hébergée |
| Conteneur | `.container` : max 1648 px, marges 64 px ; `#content` de 1297 px dans la page mesurée de 1425 px | `.wrap` : max 1440 px, marges 40 px ; contenu de 1345 px |
| `h1` | présent mais de taille 0 × 0 sur l'accueil actuel (style calculé : 45 px, graisse 800, interligne 48 px) | 47,52 px à 1440, graisse 600, interligne 1,04, visible |
| Premier `h2` de l'accueil (bloc CE) | 26 px, graisse 800, interligne 31,2 px | 60,48 px à 1440 (`text-title`), graisse 600 |
| Bouton principal (`.btn-primary`) | pilule (rayon 999 px), 13 px / 600, `13 px 20 px`, hauteur 44 px, fond `rgb(2, 100, 115)` | rayon 10 px, 14 px / 600 + `.01em`, hauteur 48 px, montée de fond en vague |
| Fond de page | blanc | `stone` `#F2EEE7` |
| En-tête | `#header` de 122 px de haut | bandeau 40 px + barre 76 px |
| Variables SCSS existantes (`partials/_variables.scss`) | `$primary-color #026473`, `$primary-light-color #008397`, `$secondary-color #7CBA49`, `$pro-color #ffa400`, `$sand-color #DCD6CD`, `$sand-light-color #F6F2EB`, `$gray #DBE6E8`, `$red #FF144E`, `$redLink #FF0946`, `$ink #1b1b1b` | identiques pour le bleu canard, le vert, le jaune et le rose ; autres valeurs différentes |
| CSS servi | `/themes/classic/assets/cache/theme-<hash>.css` (agrégat PrestaShop de `theme.css` et `customs.css`) | `app.css` compilé |
