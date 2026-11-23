# 04 — Thème et CMS

ES-06 intègre les maquettes validées, l’accueil et les pages de contenu. Le périmètre est dans [project-context.md](project-context.md).

## ES-06 — Intégrer le thème, l’accueil et les CMS

### Objectif

Rendre l’accueil et les pages CMS modifiables par un administrateur, avec les contacts et les textes validés.

### Prérequis

ES-03 a les trois maquettes approuvées. ES-05 a une copie nettoyée. La page pose reste éditoriale : Dealt est hors V1.

### Actions

- [ ] Intégrer les trois maquettes dans le thème existant et ses composants réutilisés. Vérifier mobile, tablette, desktop et les textes longs. Décliner l’en-tête, le pied de page, le compte et le tunnel.
- [ ] Configurer Creative Elements pour l’accueil et les CMS : catalogue, campagnes, promesses de livraison, pose si elle est disponible, avis et appels au configurateur.
- [ ] Créer Instalación / Montaje, Opiniones de clientes, Contacto / Atención al cliente et les pages légales. Afficher le téléphone, l’e-mail, les horaires, le délai de réponse validé et les modalités de réclamation.
- [ ] Inventorier le devis actuel avant toute décision sur Contact Form Ultimate : champs conditionnels, parcours, destinataires, notifications, tracking et besoins multilingues.
- [ ] Module maison de formulaire et devis, porté par Vianney. Vérifier la disponibilité du développement de La Belle Bouteille envisagé en réutilisation. Comparer les deux solutions sur un devis représentatif avant la bascule. Si le formulaire est remplacé, revoir les contenus traduits (ES-15), le tracking et les notifications. Une duplication sur le site français reste une possibilité ultérieure.
- [ ] Mettre en place, pour les formulaires retenus, Contact Form Ultimate ou le module maison selon la comparaison. Vérifier destinataires, confirmation et erreurs. Intégrer les textes validés : CGV, mentions société, confidentialité, cookies, retours et rétractation. Soumettre au client les références RGPD/LOPD et le délai de 14 jours évoqués dans le cahier client.

### Constat devis

- Demande libre depuis l’en-tête, le menu mobile ou la colonne CMS : le lien `opartdevis/simplequotation` affiche un Typeform intégré par le thème (`themes/classic/modules/opartdevis/views/templates/front/ps17/simplequotation.tpl`). La route Op’art répond en 404 en local : module inscrit en base, fichiers absents. Définition du formulaire à obtenir.
- Devis créé depuis le panier au paiement : option « Créer un devis » visible dans `checkout/_partials/steps/payment.tpl` et `_dev/js/modules/opartdevis.js`. Traitement PHP à vérifier. Reprise dans le module maison à arbitrer.
- « Contactez-nous » : formulaire distinct, seul formulaire d’`ets_cfultimate`.
- Les réglages d’e-mail et de PDF relevés (`OPARTDEVIS_*`, e-mails fr et en du thème) sont ceux d’Op’art. Le destinataire réel du Typeform, ses notifications, ses intégrations et son tracking restent inconnus.

### Recette

Un administrateur modifie un bloc de l’accueil et une page CMS. Un message de test arrive au destinataire prévu. Les contenus et les contacts affichés correspondent aux validations.

- Demande libre : rejouer un même devis dans l’aperçu Typeform et dans le module maison ; comparer les questions, les champs obligatoires et les embranchements.
- Devis panier, si ce parcours est retenu : partir d’un même panier ; comparer le produit, la déclinaison et la quantité repris dans le devis.

### Décisions ouvertes

Téléphone, e-mail, horaires, délai de réponse et destinataires, attendus de Kévin. Application exacte des mentions RGPD/LOPD et du délai de rétractation, à faire valider par le client. Bascule éventuelle vers le module maison de formulaire.