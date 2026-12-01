# Footer E17, passe 1

Audit du 1er décembre 2026, boutique locale 1, `http://cloture-discount.es.test/`. Lecture seule : thème, base et configuration Creative Elements inchangés. Maquette de référence : `c27dd29`, zones `F01` à `F04`.

Captures : [`captures/footer-es-1440.png`](captures/footer-es-1440.png), [`captures/footer-es-390.png`](captures/footer-es-390.png).

## Gabarit réellement servi

[`themes/classic/templates/layouts/layout-both-columns.tpl`](../../../themes/classic/templates/layouts/layout-both-columns.tpl) inclut `_partials/footer.tpl`. Creative Elements place `modules/creativeelements/views/templates/front/theme/` en tête des dossiers Smarty. Le fichier servi est donc [`modules/creativeelements/views/templates/front/theme/_partials/footer.tpl`](../../../modules/creativeelements/views/templates/front/theme/_partials/footer.tpl), qui affiche `{$CE_FOOTER|cefilter}`.

Accueil, catégorie 94 (`/94-kit-cloture-rigide-a-sceller`) et fiche 1267 (`/cloture-rigide/1267-panneau-rigide.html`) : HTTP 200, un seul `#footer`, classe `elementor-2170101`, même HTML (MD5 `A7C9EEDE8C65734A00ED05146CA654F9`, 51 134 octets). La classe `footer-inner` du gabarit thème est absente : [`themes/classic/templates/_partials/footer.tpl`](../../../themes/classic/templates/_partials/footer.tpl) n’est pas servi. Le corps d’accueil porte `ce-theme-1`, pas `ce-theme-2`.

## CE_FOOTER par boutique et par langue

| Portée | Valeur | Thème CE | UID rendu |
|---|---|---|---|
| Global, donc boutique 1 | `2` | `footer-site` | ES `2170101`, EN `2170201`, CA `2170401` |
| Boutique 2 | `3` | `footer-site-pro` | hors bascule boutique 1 |

Le HTML stocké ES et CA a le même MD5. EN est distinct. Le footer CA visible reprend les URL de l’espagnol, sans préfixe `/ca/` (exemple : `/content/11-nos-magasins-de-cloture`). Les liens EN sont figés avec de mauvais slugs (`/en/content/2-flexible-mesh-fencing`, `/en/content/11-fence-posts-braces`, `/en/content/21-clotures-agricoles`, `/en/content/1-racine`, `/en/content/20-clotures-sportives`) ; l’identifiant CMS redirige en 302 vers la réécriture canonique (`legal-noti`, `our-stores`, `installer`, `shipping`, `payment-op`).

## Hooks et scripts à conserver

- `displayFooterBefore` reste dans le layout, hors du footer CE (`ps_emailsubscription`, `blockreassurance`). Leur rendu n’apparaît pas juste au-dessus du footer sur l’accueil.
- `displayFooterAfter` est dans le `footer.tpl` du thème, non servi. `blockreassurance` n’est donc pas sous le footer actuel.
- Les modules de `displayFooter` (`ps_linklist`, `ps_customeraccountlinks`, `ps_contactinfo`, `netreviews`, `ets_sociallogin`, `connectif`, `ets_cfultimate`) ne sont pas appelés. CE n’ajoute que la sortie de `blockwishlist`, absente du HTML. Un `{hook h='displayFooter'}` dans le futur gabarit dupliquerait les colonnes.
- Le repli mobile est le `data-toggle="collapse"` déjà dans le HTML CE, ouvert par Bootstrap. À 390 px, « Productos » s’ouvre. Le script de [`footer-nav.tpl`](../../../themes/classic/templates/_partials/footer-nav.tpl) n’est pas dans la page servie.
- Logo blanc et déplacement des réseaux : [`themes/classic/_dev/js/theme.js`](../../../themes/classic/_dev/js/theme.js), seulement si la largeur au chargement est inférieure ou égale à 767 px et si la langue n’est pas EN.

## Liens et actions du footer ES

Source commune : HTML CE UID `2170101`, sauf mention. Langue = `lang` HTML de la page atteinte, puis langue du contenu quand elle diffère. Décision pour l’Espagne.

| Libellé | Source | Destination | Langue atteinte | Décision ES |
|---|---|---|---|---|
| Logo Districlos | image CE, puis JS ≤ 767 px | `/` | es-ES | Reprendre |
| Facebook | lien figé | `https://www.facebook.com/districlos/` | compte marque France | Bloque : pas de compte ES |
| X | lien figé | `https://x.com/Districlos` | compte marque France | Bloque : pas de compte ES |
| YouTube | lien figé | `https://www.youtube.com/@cloture-districlos` | compte marque France | Bloque : pas de compte ES |
| Instagram | lien figé | `https://www.instagram.com/cloture_districlos/` | compte marque France | Bloque : pas de compte ES |
| TikTok | lien figé | `https://www.tiktok.com/@districlos` | compte marque France | Bloque : pas de compte ES |
| Pinterest | lien figé | `https://fr.pinterest.com/cloturediscount/` | Pinterest France | Bloque : pas de compte ES |
| Agencia web ckc-net | lien figé | `https://www.ckc-net.com/` | site de l’agence | Absent de `F04` : ne pas reprendre |
| Crear una cuenta | lien figé | `/inscription` | es-ES, titre « Inscription » | Reprendre |
| Seguimiento de pedido | lien figé | `/suivi-commande-invite` | es-ES | Reprendre |
| Aviso legal | lien figé | `/content/2-mentions-legales` | es-ES, contenu français | Bloque |
| Condiciones generales de venta | lien figé | `/content/3-conditions-generales-de-ventes` | es-ES, contenu français | Bloque |
| Blog | lien figé | `https://www.cloture-discount.fr/distriblog/` | français, site FR | Bloque |
| Nuestras tiendas | lien figé | `/content/11-nos-magasins-de-cloture` | es-ES, titre « Nos magasins », corps = bloc Pro français (04 22 53 10 34) | Bloque : pas une liste de magasins ES |
| Mapa de instaladores | lien figé | `/content/21-carte-des-installateurs-partenaires` | es-ES, titre français, contenu CMS vide, pas de carte | Bloque |
| Política de privacidad y de cookies | lien figé | `/content/489-politique-de-confidentialite` | es-ES, contenu français | Bloque |
| Quiénes somos | lien figé | `/content/490-a-propos` | es-ES, titre « À Propos » | Bloque |
| Las ofertas de Districlos | lien figé | `/content/647-les-offres-districlos` | es-ES, contenu français | Bloque |
| Socio del equipo ciclista Groupama FDJ | lien figé | `/content/654-districlos-entre-dans-la-course-` | es-ES, contenu français | Bloque ; absent de la maquette |
| Ofertas de empleo | lien figé | `/offres-emploi` | es-ES, titre « Ofertas de empleo » | Reprendre |
| Malla rígida | lien figé | `/3-cloture-rigide` | es-ES | Reprendre |
| Malla flexible | lien figé | `/2-grillage-souple` | es-ES | Reprendre |
| Portones y puertas | lien figé | `/4-portillon-portail` | es-ES | Reprendre |
| Cubrevistas y ocultación | lien figé | `/6-brise-vue` | es-ES | Reprendre |
| Gaviones | lien figé | `/100-gabion` | es-ES | Reprendre |
| Configurador | lien figé | `/configurateur` | es-ES, HTTP 404 | Bloque |
| Promoción | lien figé | `/promotions` | es-ES | Reprendre |
| FAQ - Preguntas frecuentes | lien figé | `/content/469-faq-foire-aux-questions` | es-ES, contenu français | Bloque |
| Igualdad entre mujeres y hombres en el trabajo en Districlos | lien figé | `https://www.cloture-discount.fr/distriblog/actualites/egalite-hommes-femmes-au-travail-chez-districlos/` | français, site FR | Bloque |
| Medios de pago | lien figé | `/content/20-moyens-de-paiement` | es-ES, contenu français | Bloque |
| Guías de vallado | lien figé | `/content/395-guides-cloture` | es-ES, contenu français | Bloque |
| Cómo elegir bien su valla: guía completa | lien figé | `/content/672-bien-choisir-sa-cloture-le-guide-complet` | es-ES, contenu français | Bloque |
| Contáctenos | lien figé | `/contactez-nous` | es-ES | Reprendre |
| Tutoriales de Districlos | lien figé | `/content/609-tutoriels-districlos` | es-ES, titre français | Bloque |
| Catálogo de Districlos | lien figé | `/content/608-catalogue-districlos` | es-ES, titre français | Bloque |
| Entrega | lien figé | `/content/1-livraison` | es-ES, contenu français | Bloque |
| Sus realizaciones | lien figé | `/vos-realisations` | es-ES, titre de page « Sus realizaciones » | Reprendre |
| Modificar sus preferencias de cookies | `javascript:openAxeptioCookies()` | widget Axeptio | français, texte citant `cloture-discount.fr` | Bloque |

Cookies, essai réel : après fermeture du bandeau, `openAxeptioCookies()` rouvre le widget. Boutons du bandeau : « Continuer sans accepter », « Paramétrer mes préférences », « Accepter et Poursuivre ». Le texte d’accueil cite `cloture-discount.fr`. « Paramétrer mes préférences » ouvre l’étape « Décidez comment Google utilise vos données », encore en français. La fonction n’est pas dans le thème ; elle est posée par le SDK Axeptio (`axeptioSDK.openCookies` ouvre le même bandeau).

Le gabarit thème non servi ajoute en plus le CMS 655 « Règlement tirage au sort », absent du footer visible. Ne pas le réintroduire.

## F01 à F04

Maquette (`prototype/partials/layout/footer.hbs`, `prototype/src/data/footer.json`) : fond sombre, 4 colonnes dès 861 px, 1 colonne en dessous, logo blanc 190 px, logotype géant « DISTRICLOS », ligne légale séparée (« © 2026 Districlos · Cloture-Discount & Districlos » et « * Ver condiciones · Precios con IVA incluido »).

À 1440 px, rechargement dédié : footer clair, 433 px de haut, largeur utile 1 425 px. Colonne marque 278 px, puis trois colonnes de liens d’environ 279 px. Logo `/img/logo-1744701147.svg` affiché 178×48 (mot sombre, picto vert). Phrase, six réseaux et copyright dans la colonne de gauche. Pas de logotype géant, pas de ligne IVA. Le fond teal ne s’applique qu’en dessous de 1 024 px, dans [`themes/classic/_dev/css/partials/_footer.scss`](../../../themes/classic/_dev/css/partials/_footer.scss).

À 390 px : une colonne, fond teal, accordéon. Si le chargement a lieu à 767 px ou moins, hors EN, le JS remplace le logo par `/img/logo-text-white.svg`, affiché 191×50 (picto `#7CBA49`, mot blanc).

Logo blanc disponible : `img/logo-text-white.svg`. Même famille que `logo_white.svg` de la maquette (191×50, même dessin), hash différent. Ne pas utiliser `{$shop.logo}` (`logo-1744701147.svg`) sur le fond sombre : le mot y est sombre.

Traductions réutilisables : domaine `Shop.Theme.Customglobal`, catalogues `themes/classic/translations/es-ES/ShopThemeCustomglobal.es-ES.xlf`, `en-US` et `ca-ES`. Les libellés castillans du footer visible y sont déjà (colonnes, liens, phrase d’expert, droits réservés, agence).

Gabarits Smarty présents mais non servis : `footer.tpl`, `footer-logo-social.tpl`, `footer-nav.tpl`, `footer-bottom.tpl`. Ils portent les `{l}` et des `{$link->getCMSLink(...)}` qui suivraient la langue, contrairement au HTML CE figé. Ils ne reproduisent ni `F03` ni `F04`, et ils ajoutent le CMS 655.

## Recommandation

Le layout appelle déjà `_partials/footer.tpl`. Le futur footer boutique 1 doit vivre dans [`themes/classic/templates/_partials/footer.tpl`](../../../themes/classic/templates/_partials/footer.tpl), limité à `shop.id == 1`, par un include de `_partials/footer-main.tpl` (à créer). Ne pas en faire le fichier permanent du module : une mise à jour de Creative Elements écraserait `modules/creativeelements/views/templates/front/theme/_partials/footer.tpl`.

Essai avant de retirer CE, sans modifier `CE_FOOTER` : dans le `footer.tpl` du module, si `mq_footer=1` et boutique 1, inclure le partial thème à la place de `{$CE_FOOTER}`. Vérifier l’accueil, la catégorie 94 et la fiche 1267, à 1440 et 390 px, en ES. Un seul footer, pas de second `elementor-2170101`.

Bascule ensuite : une valeur de configuration propre à la boutique 1 qui désactive le thème CE 2. Laisser l’override boutique 2 (`CE_FOOTER=3`). Le footer de commande lit la même variable (`checkout/_partials/footer.tpl` du module) : le contrôler dans la même fenêtre.

Ne pas figer le footer tant que les décisions bloquantes ci-dessus restent ouvertes : magasins, installateurs, blog et article FR, pages légales en français, réseaux, panneau cookies, configurateur en 404, ligne légale et logotype géant.
