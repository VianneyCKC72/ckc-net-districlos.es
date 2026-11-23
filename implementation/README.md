# Distvallas Espagne

Boutique PrestaShop indépendante, issue de cloture-discount.fr. Les règles stables sont dans [project-context.md](project-context.md). Le détail d’un lot est dans sa fiche.

## État vérifié

Le 18/11/2026, `C:\laravel\cloture-discount.es` est sur `dev`, qui suit `origin/dev`. `main` et `dev` pointent sur `94f2a65a` (17/11/2026, « Merge pull request #126 from ckc-net/dev »). Remote : https://github.com/VianneyCKC72/ckc-net-districlos.es.git. Le dépôt français ckc-net/districlos n’est pas configuré. Le code suivi est PrestaShop 8.2.0. `composer.json`, `vendor/` et `parameters.php` sont absents.

Le 23/11/2026, `dev` a 10 commits locaux non poussés sur `origin/dev`. La boutique locale `http://cloture-discount.es.test/` a répondu lors des contrôles d’ES-01, qui reste ouvert ; les limites sont dans sa fiche.

ES-00 est terminé. Décisions du point client du 23/11/2026 et jalons : [project-context.md](project-context.md).

## Prochain lot

ES-01, dans [01-socle.md](01-socle.md).

En parallèle, sans attendre les maquettes : suivi et arbitrages (ES-02), inventaire du formulaire de devis (ES-06), préparation de la préproduction (ES-04), corpus castillan (ES-15).

Les numéros de fichier ne sont pas des numéros de lot : citer le lot par son identifiant ES et son intitulé.

## Quel fichier ouvrir

| Fichier | Lots ES | Quand le lire |
|---|---|---|
| [project-context.md](project-context.md) | — | Avant un lot dont le périmètre ou une exclusion n’est pas évident. |
| [01-socle.md](01-socle.md) | ES-00, ES-01 | Dépôt GitHub et boutique locale. |
| [02-cadrage.md](02-cadrage.md) | ES-02, ES-03 | Accès, données et maquettes. |
| [03-preproduction.md](03-preproduction.md) | ES-04, ES-05 | Préproduction, version, retrait des flux exclus. |
| [04-theme-cms.md](04-theme-cms.md) | ES-06 | Thème, accueil et CMS. |
| [05-catalogue.md](05-catalogue.md) | ES-07, ES-08 | Catalogue, menu, recherche et facettes. |
| [06-configurateur.md](06-configurateur.md) | ES-09 | Configurateur général de clôture. |
| [07-import-fr.md](07-import-fr.md) | ES-10 | Import manuel des nouveautés FR. |
| [08-tunnel.md](08-tunnel.md) | ES-11, ES-12 | Livraison, IVA, pros, devis, paiements et factures. |
| [09-marketing.md](09-marketing.md) | ES-13 | Campagnes, consentements et avis. |
| [10-blog.md](10-blog.md) | ES-14 | Blog WordPress. |
| [11-langue-seo.md](11-langue-seo.md) | ES-15, ES-16 | Castillan et SEO ; anglais et catalan. Exécution ckctranslate : [ES-15-traduction.md](ES-15-traduction.md). |
| [12-performance.md](12-performance.md) | ES-17 | Mesures et corrections. |
| [13-lancement.md](13-lancement.md) | ES-18, ES-19, ES-20 | Recette, production et stabilisation. |

## Exemple de prompt

> Lis implementation/01-socle.md et traite uniquement ES-01. Vérifie les prérequis réels du dépôt. Propose le plan pour une boutique locale isolée. N’écris pas sur le dépôt français. Arrête-toi avant toute modification.
