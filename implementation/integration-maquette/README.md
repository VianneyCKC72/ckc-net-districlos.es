# Intégration de la maquette Distvallas (accueil et footer)

Première passe **documentaire** : cartographier la maquette Vercel de l'accueil, relever ses règles visuelles, puis découper l'intégration dans le thème `themes/classic` en étapes indépendantes. Aucun fichier du thème, du module ni de la base n'est modifié par cette passe.

Usage visé : un prompt court qui applique **une règle** (`02`, identifiant `R-xx`) ou intègre **une zone** (`01`, repère `A04`, étape `E08` du `03`). Chaque étape passe par le mode Plan avant de toucher au code.

## Version de référence

| Élément | Valeur |
|---|---|
| Clone local | `C:\laravel\districlos-preview` (dépôt indépendant du dépôt ES) |
| Remote | `https://github.com/ckc-net/districlos-preview.git`, branche `main` |
| SHA audité | `c27dd29d8719bb4506074e71ebfc28065eea1ca5` (30/11/2026, « Catégories : grille de 10 cartes conservée, pistes de test et leur sélecteur retirés ») |
| Mise à jour | le clone était sur `a431342` (24/11), 60 commits en retard ; avancé en fast-forward par `git fetch` + `git merge --ff-only origin/main` |
| Modifications locales | seulement `.idea/` et `LocalValetDriver.php`, non suivis, non lus, laissés en place |
| Tags utiles | `integracion-v1`, `integracion-v2` (anciennes versions de l'accueil) |
| Déploiement | https://districlos.vercel.app/ ; projet Vercel avec racine `prototype` ; en-tête `X-Robots-Tag: noindex` |
| Correspondance déploiement ↔ SHA | **prouvée par empreinte de build**, pas par métadonnée Vercel : un `vite build` local de `c27dd29` produit les mêmes fichiers `index-2hFxPWJP.css` et `index-DpgEbYxm.js` que ceux servis. Le HTML ne diffère que par l'attribut `data-version` du script de retours de revue injecté au build. Le SHA réellement déployé n'est pas lisible directement. |

Un déploiement ne part que sur un commit contenant `[deploy]` ou `[deploy-prod]`, ou par lancement manuel du workflow : la maquette en ligne peut être en retard sur `main`. Au moment de l'audit, elle est identique à `c27dd29`.

### Source réelle de l'accueil

- **Page assemblée** : `prototype/index.html`, qui inclut les partials Handlebars de `prototype/partials/` (`layout/`, `sections/`, `components/`) et lit les textes dans `prototype/src/data/*.json`. Un plugin Vite maison (`prototype/build/vite-plugin-partials.js`) les assemble ; les commentaires de chaque partial donnent l'équivalent PrestaShop prévu.
- **Styles** : Tailwind CSS 4.3 dans les classes des partials ; jetons et utilitaires dans `prototype/src/css/app.css` ; mécaniques animées dans `prototype/src/css/sections/*.css`.
- **Comportements** : `prototype/src/js/main.js` et `prototype/src/js/modules/*.js` (GSAP 3.15.1 avec ScrollTrigger et SplitText, Lenis 1.3.27).
- **Police** : `@fontsource-variable/archivo` (Archivo variable, graisses 100–900), auto-hébergée. Aucune autre police n'est chargée ; Barlow Semi Condensed a été retirée le 25/11.
- **`prototype/accueil-v2-2.html` n'est pas la version déployée** : fichier historique, encore en Archivo + Barlow, sans hero en bento. Ne pas l'utiliser comme source.
- **Dépendance externe** : 25 appels vers `https://www.cloture-discount.fr` (pictogrammes et photos du méga-menu, logos de paiement, etc.). Ces médias sont à copier dans le thème ES (voir `01`, section Particularités).

### Mécanisme responsive

Rupture par `min-width`/`max-width` Tailwind : `sm` 601, `md` 861, `lg` 1101, `xl` 1241 px (« max-md » = 860 px et moins, « max-lg » = 1100, « max-xl » = 1240). Conteneur `.wrap` de 1440 px, marges 40 px (20 px sous 861). L'animation est conditionnée par des classes posées sur `<html>` (`anim`, `rail-js`, `foot-reveal`, `lenis`) et `prefers-reduced-motion` coupe toute animation et transition CSS. Détail dans `02`.

## Périmètre et captures

- **Zones documentées** : toute la page d'accueil, du bandeau d'annonce (`H01`) au dernier élément du footer (`F04`), plus le méga-menu (`H03`). La maquette ne contient pas d'autre page.
- **Hors périmètre** : le widget de retours de revue injecté par `vite.config.js` (`ckcFeedback`) ; les sauvegardes `prototype/sauvegardes/` ; le sélecteur de disposition du hero (`G02`), qui est un outil de démonstration à retirer.
- **Largeurs observées** : 1440 px (bureau, contenu de 1425 px à cause de la barre de défilement), 1024 px (intermédiaire, entre `md` 861 et `lg` 1101, sous le point de bascule 1101), 390 px (mobile). Les bascules ont aussi été mesurées à 600, 601, 860, 861, 1100, 1101, 1240 et 1241 px (`01`, section Bascules).
- **Captures** : `captures/`, annotées avec les repères du zoning (voir `01`, section Captures).

## Index

| Fichier | Contenu |
|---|---|
| [`01-zoning.md`](01-zoning.md) | Repères `H`/`G`/`A`/`F`, rôle et structure de chaque zone, différences bureau/mobile, états observés, correspondance avec les blocs actuels, particularités ES |
| [`02-regles-visuelles.md`](02-regles-visuelles.md) | Règles `R-xx` : typographie, mise en page, espacements, couleurs, boutons, images et mouvement, écarts avec le thème actuel |
| [`03-plan-integration.md`](03-plan-integration.md) | Étapes `E00`…`E19`, recette commune, chemins `.tpl`/SCSS existants ou à créer |
| [`captures/`](captures/) | 14 captures annotées (bureau, intermédiaire, mobile, méga-menu) |

Le zoning renvoie aux règles ; le plan renvoie aux zones. Une valeur chiffrée n'est écrite que dans `02`.

## Première étape recommandée

`E01` : police Archivo auto-hébergée, appliquée d'abord sur un conteneur d'opt-in `.mq` (`R-01`). Elle ne dépend d'aucune zone, se vérifie en une mesure de style calculé sur l'accueil et laisse intactes les autres pages. Voir `03`.

## Décisions à prendre avant certaines zones

Ce sont des choix de publication en Espagne, pas des choix d'apparence. Ils sont détaillés dans `01` (section Particularités) et bloquent seulement les étapes concernées : bandeau Oney `A03` (Oney est hors V1), contenu France de `A05`, `A09`, `A11` et du footer, seuils de livraison et promotion Black 2 Weeks, téléphone ES, newsletter `A13` (aucun module d'inscription trouvé), disposition retenue du hero `A01`.
