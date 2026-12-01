# Visuels du header et du hero

Périmètre : `H01`, `H02` et les tuiles `A01a` à `A01d`. Les panneaux de `H03` et le footer sont hors de cette passe. Les chemins de la maquette sont relatifs à `C:\laravel\districlos-preview\`. Cette fiche ne copie aucun média.

## Version mesurée

| Élément | Valeur |
|---|---|
| Clone | `c27dd29d8719bb4506074e71ebfc28065eea1ca5` |
| Page mesurée | https://districlos.vercel.app/ , le 1er décembre 2026 |
| Build servi | `index-2hFxPWJP.css`, `index-DpgEbYxm.js` ; Last-Modified 30 nov. 2026, 17:42:49 GMT |
| `data-version` | vide |
| Écart avec le SHA | aucun sur ces empreintes de build, déjà reliées à `c27dd29` dans le [README](README.md) |

`prototype/dist` du clone est un build plus ancien (`index-Dgc5alaA.js`). Il n'a pas servi.

Mesures à 1440, 1024 et 390 px, hauteur 900, chacune après rechargement, avec `prefers-reduced-motion: reduce`. Les fichiers de `prototype/public/` sont servis tels quels : l'URL compilée est `/images/…`, sans hash Vite. Le champ `transferSize` reste à 300 octets pour chaque ressource ; `encodedBodySize` et un téléchargement des cinq URL confirment les fichiers ci-dessous.

`H01`, `H02` et `A01` n'ont ni `picture`, ni `srcset`, ni image de fond CSS. Les pictogrammes viennent du sprite `prototype/partials/layout/icons.hbs`, appelé par `prototype/partials/components/icon.hbs` (`<use href="#i-…">`) et stylés par l'utilitaire `.ico` (trait `currentColor`, épaisseur 1,6, caps ronds, viewBox 24×24). Le hamburger est un SVG inline dans `prototype/partials/layout/header.hbs`, hors sprite. Les étoiles du bandeau sont le texte `★★★★★`, pas un fichier. Les symboles `#i-sliders` et `#i-wrench` sont dans le DOM avec la classe `hidden` : ils ne sont pas listés.

Aucune image de ces zones ne pointe vers un autre domaine. Au chargement, la page demande aussi `feedback.ckc-net.com` (widget de revue) et `www.cloture-discount.fr` (photos de `H03` et picto de paiement de `A03`).

## Inventaire

| Repère et usage | Source exacte | Format, dimensions, poids | Variante bureau/mobile | Disponibilité dans PrestaShop | Chemin cible proposé | Décision |
|---|---|---|---|---|---|---|
| `H02` logo | `prototype/public/images/logo_icon.svg`, URL `/images/logo_icon.svg`, balise `img` de `layout/header.hbs` | SVG 42×43 ; 2 888 o déployés (SHA-256 `CDCFFB693DB17F57461EB482525A167EE871956033DAE66C150E05996D486D1E`) | Même fichier aux trois largeurs, affiché 38×39. La ligne « Vallas · Mallas · Puertas » est du texte, masquée sous 861 px | Identique à `img/logo-mobile.svg` (même SHA-256, même blob Git `121c3e013ef1e246ff1d4af493b4fcbbe2b72b3d`). Les 2 893 o du clone sont le CRLF de Windows | `img/logo-mobile.svg` | Réutiliser ce fichier. Ne pas recopier la maquette. Le logotype blanc est le footer, hors passe |
| `H01` livraison | Symbole `#i-truck` dans `partials/layout/icons.hbs`, via `components/icon.hbs` | SVG au trait, viewBox 24×24, affiché 16 px, épaisseur 1,6. Pas de fichier | Visible à 1440 et 1024, masqué à 390 (groupe masqué) | Disponible uniquement dans la maquette. `themes/classic/assets/img/services/delivery.svg` est un camion illustré sur pastille, pas ce trait | `themes/classic/templates/_partials/icon.tpl` | Reprendre le symbole. Ne pas réutiliser `delivery.svg` |
| `H01` téléphone | Symbole `#i-phone`, même sprite | SVG au trait, viewBox 24×24, affiché 16 px. Pas de fichier | Visible à 1440 seulement | Disponible uniquement dans la maquette. `img/menu-mobile-phone.svg` est un casque rempli, 29×27 | `themes/classic/templates/_partials/icon.tpl` | Reprendre le symbole. Ne pas réutiliser le casque |
| `H02` menu | SVG inline dans `partials/layout/header.hbs`, chemin `M4 7h16M4 12h16M4 17h10` | SVG au trait, sans viewBox, affiché 20 px. Pas de fichier | Visible aux trois largeurs | Disponible uniquement dans la maquette. `templates/_partials/btn-menu.tpl` a trois traits égaux, viewBox 60×40 | `themes/classic/templates/_partials/header.tpl` | Reprendre ce tracé. Ne pas garder le hamburger actuel |
| `H02` recherche | Symbole `#i-search`, même sprite | SVG au trait, viewBox 24×24, affiché 18 px. Pas de fichier | Visible aux trois largeurs (bouton icône sous 601 px) | Équivalent à valider : Lucide déjà inline dans `themes/classic/modules/ps_searchbar/ps_searchbar.tpl` (cercle r=8, trait jusqu'à 21 ; la maquette a r=7 et un trait jusqu'à 20) | `themes/classic/modules/ps_searchbar/ps_searchbar.tpl` | Garder le Lucide seulement si l'écart de tracé est accepté ; sinon reprendre `#i-search` |
| `H02` langue | Symbole `#i-chevron`, même sprite | SVG au trait, viewBox 24×24, affiché 14 px, épaisseur 2. Pas de fichier | Visible à 1440 seulement | Équivalent à valider : même tracé `M6 9l6 6 6-6` déjà inline dans `themes/classic/modules/ps_languageselector/ps_languageselector.tpl`, affiché là en 10 px, épaisseur 2,5 | `themes/classic/modules/ps_languageselector/ps_languageselector.tpl` | Réutiliser ce tracé. Ajuster la taille au rendu de la maquette |
| `H02` compte | Symbole `#i-user`, même sprite | SVG au trait, viewBox 24×24, affiché 22 px. Pas de fichier | Visible aux trois largeurs | Équivalent à valider : `themes/classic/assets/img/ico-compte.svg`, remplissage `#282828`, 17×20 | `themes/classic/assets/img/ico-compte.svg` | Ne pas le poser tel quel si le trait de la maquette est exigé. Sinon, réutiliser ce fichier |
| `H02` panier | Symbole `#i-bag`, même sprite | SVG au trait, viewBox 24×24, affiché 22 px. Pas de fichier | Visible aux trois largeurs | Équivalent à valider : `themes/classic/assets/img/ico-panier.svg` est un chariot à roues, 22×18, remplissage `#282828` | `themes/classic/assets/img/ico-panier.svg` | Même choix que le compte : le dessin n'est pas celui de la maquette |
| `A01a`, `A01b`, `A01c`, `A01d` flèche | Symbole `#i-arrow`, même sprite. Une seule source pour le bouton du configurateur, le bouton de la promo et les deux ronds | SVG au trait, viewBox 24×24, affiché 18 px, épaisseur 2. Pas de fichier | Boutons visibles aux trois largeurs. Ronds de `A01c` et `A01d` visibles à 1440 et 1024, masqués à 390 | Disponible uniquement dans la maquette | `themes/classic/templates/_partials/icon.tpl` | Reprendre le symbole une fois |
| `A01a` encart configurateur | `prototype/public/images/config.webp`, URL `/images/config.webp`, `img` de `sections/hero.hbs` | WebP 491×351, 7 068 o, opaque (SHA-256 `96D76AEC847B4AE10F42CC69F2F13AB204FE1D8DE0FAF2B711FB88A880FD5D3D`). Fond sarcelle dans l'image, pas de texte | Même fichier et même cadre aux trois largeurs : 92×68, `object-cover`, environ 8 px coupés de chaque côté, hauteur entière | Disponible uniquement dans la maquette. Aucune empreinte identique dans le thème, les modules ou `img/` | `themes/classic/assets/img/img_home/hero-config.webp` | Copier plus tard, sans conversion dans cette passe. Le clone ne prouve pas les droits |
| `A01b` promo | `prototype/public/images/k_proplus.webp`, URL `/images/k_proplus.webp` | WebP 720×749, 45 660 o, sans alpha (SHA-256 `AEAAFF36FB9D23A8E33C4EB46027A8638091BD5E04BB812EDD3B4601D33E5FA5`). Fond blanc, aucun texte | Pas de second fichier. 1440 : image 284×296 dans une tuile 667×420, entière, `mix-blend-mode: multiply`. 1024 : image 396×412 dans une tuile 929×412, entière. 390 : masquée (`display: none` sur `.b-promo-media`) mais téléchargée (45 660 o) | Disponible uniquement dans la maquette. Même empreinte que `prototype/public/images/k_pro.webp` | `themes/classic/assets/img/img_home/hero-promo.webp` | Réutilisable hors offre Black 2 Weeks : la photo ne porte pas l'offre. Elle ne distingue pas le Pro du Pro+ (l'alt du hero dit Pro+, `kits.json` dit Pro). Un visuel Pro+ distinct est à fournir si l'offre doit le montrer |
| `A01c` liquidation | `prototype/public/images/p_portails.webp`, URL `/images/p_portails.webp` | WebP 572×504, 21 462 o, opaque (SHA-256 `3266740E6EDC6D27F4DEE559695A91348F8B172505BA00EA62A8C3685835A61E`). Aucun texte | Même fichier. `object-cover`, opacité 0,7, zoom de repos 1,02, dégradé CSS. 1440 : tuile 327×420, coupe environ 94 px à gauche et à droite. 1024 : tuile 537×300, coupe environ 96 px en haut et en bas. 390 : tuile 162×240, coupe environ 119 px sur les côtés | Disponible uniquement dans la maquette. `img/cms/auth/portail.webp` est une autre photo (portail coulissant vert) | `themes/classic/assets/img/img_home/hero-liquidation.webp` | Copier plus tard. Le même fichier sert aussi la carte Puertas, hors de cette passe |
| `A01d` catégorie | `prototype/public/images/hero_rigide.jpg`, URL `/images/hero_rigide.jpg` | JPEG 961×1000, 234 577 o (SHA-256 `1412D72546BAB890D99FB2AB7E5476A4CB849F74455E58439CEEEDC5300FED9A`). Aucun texte | Même fichier. `object-cover`, zoom de repos 1,02. 1440 : tuile 327×420, coupe environ 99 px sur les côtés. 1024 : tuile 380×300, coupe environ 128 px en haut et en bas. 390 : tuile 162×240, coupe environ 150 px sur les côtés | Disponible uniquement dans la maquette. `img/cms/grillage_rigide.webp` est un détail sur fond noir, pas cette photo | `themes/classic/assets/img/img_home/hero-categorie.jpg` | Copier plus tard. Le JPEG est lourd pour sa taille. Le même fichier sert l'ambiance d'un kit, hors de cette passe |

Les coupes sont centrées (`object-position: 50% 50%`), au repos. L'entrée animée (zoom 1,25) ne joue pas quand le mouvement est réduit.

Élément LCP observé : à 1440, la photo de `A01c` (`p_portails.webp`, 116 ms) ; à 1024, la photo de `A01b` (`k_proplus.webp`, 120 ms) ; à 390, le `h1`, pas une image.

Aucune de ces photos n'a de variante de langue à prévoir : le texte des offres, des dates et de « Avis Vérifiés » est du HTML.

## Pour Header

Utilisables tout de suite :

- Logo : `img/logo-mobile.svg` (identique au fichier déployé).
- Chevron : tracé déjà inline dans `themes/classic/modules/ps_languageselector/ps_languageselector.tpl`.
- Recherche : Lucide déjà inline dans `themes/classic/modules/ps_searchbar/ps_searchbar.tpl`, à valider (r=8 au lieu de r=7).

Compte et panier existants, seulement si le trait n'est pas exigé : `themes/classic/assets/img/ico-compte.svg`, `themes/classic/assets/img/ico-panier.svg`.

À reprendre du sprite `prototype/partials/layout/icons.hbs`, pas des SVG actuels : `#i-truck`, `#i-phone`, `#i-arrow`, et le hamburger inline de `prototype/partials/layout/header.hbs`. Les étoiles restent du texte.

## Pour Hero

- `A01a` : `prototype/public/images/config.webp`. Même fichier aux trois largeurs, cadre 92×68, environ 8 px coupés de chaque côté. Cible `themes/classic/assets/img/img_home/hero-config.webp`.
- `A01b` : `prototype/public/images/k_proplus.webp`. Image entière, fond blanc en `multiply`. 284×296 à 1440, 396×412 à 1024. À 390 le bloc est masqué et le fichier est quand même téléchargé : le `display: none` ne suffit pas. Même octets que `k_pro.webp`. Réutilisable sans l'offre Black 2 Weeks. Un visuel vraiment Pro+ est à fournir si la tuile doit le montrer. Cible `themes/classic/assets/img/img_home/hero-promo.webp`.
- `A01c` : `prototype/public/images/p_portails.webp`. Cover centré, opacité 0,7. Coupe latérale à 1440 et 390, coupe haute et basse à 1024. Cible `themes/classic/assets/img/img_home/hero-liquidation.webp`.
- `A01d` : `prototype/public/images/hero_rigide.jpg`. Même logique de coupe que `A01c`. Cible `themes/classic/assets/img/img_home/hero-categorie.jpg`.

Pas de fichier mobile séparé. Pas de texte incrusté. La présence de ces fichiers dans le clone ne confirme pas les droits.
