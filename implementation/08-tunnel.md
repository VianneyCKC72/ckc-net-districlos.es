# 08 — Tunnel

ES-11 règle la livraison, l’IVA et les tarifs professionnels. ES-12 valide les comptes, les devis, les paiements et les factures sur ces montants. Le périmètre est dans [project-context.md](project-context.md).

## ES-11 — Paramétrer livraison, IVA et espace professionnel

### Objectif

Obtenir les mêmes montants d’article, de transport, de taxe et de total pour un particulier et pour un professionnel.

### Prérequis

ES-02 a la grille transporteurs, le point de départ et les règles d’IVA. Le catalogue pilote d’ES-07 existe. Oney est hors V1.

### Actions

- [ ] Traduire dans le module de frais de port la grille, les codes postaux ou la règle de distance, le point de départ, le poids, les hors gabarit, les seuils et les exceptions. Point de départ : l’entrepôt unique de Valence. Son adresse précise, le rayon de desserte, les transporteurs et le barème sont attendus ; les 200 km évoqués ne sont pas entérinés.
- [ ] Brancher l’estimation avant la validation du panier. Vérifier que le devis estimatif et le tarif final concordent à adresse et panier identiques. Préparer une adresse éligible, une adresse en limite et une adresse hors zone.
- [ ] Configurer l’euro et les règles d’IVA validées, y compris produits, transport, remises et documents. Le cahier client indique 21 % comme hypothèse.
- [ ] Configurer le groupe professionnel, l’accès au catalogue et aux conditions, les prix spécifiques, l’affichage HT et les repères visuels, selon le modèle pro arbitré ci-dessous. Définir l’attribution et le retrait du groupe, ainsi que l’effet sur le devis et la commande. Si le modèle pro évolue, revoir la collecte des prix d’ES-07 et la recette par groupe.
- [ ] Tester un visiteur, un particulier connecté et un professionnel sur une même référence, y compris en promotion. Vérifier les caches après un changement d’identité.

### Recette

Une adresse hors zone reçoit une explication exploitable. Pour le particulier et le professionnel, les montants concordent entre le panier, la commande et la facture. Un particulier ne voit aucun tarif réservé.

### Espace professionnel

Fonctionnement décrit sur l’existant au point du 23/11/2026 : base de prix commune, affichage HT, groupes bronze, argent et or, remises liées au volume annuel. La tranche 0–2 500 € à 5 % est un exemple cité, pas un barème. Ce qui sera activé en Espagne reste à décider, pour une V1 légère.

Tarifs : `ps_specific_price` locale existe et est vide. Les sauvegardes françaises `ps_specific_price_backup_pro` (31 010 lignes) et `ps_specific_price_orphans_backup_20260326` (18 lignes) ne sont pas restaurées et ne constituent pas un tarif ES validé (voir ES-01).

### Décisions ouvertes

Grille transporteurs, règle géographique et règles d’IVA définitives. Mode d’attribution du statut professionnel. Modèle pro : tarif pro HT du cadrage initial, modèle décrit en réunion ou simple catalogue pro, à revoir en janvier dans le contexte Odoo. Place de la boutique technique 2 « Espace pro » dans une seule boutique commerciale.

## ES-12 — Valider comptes, devis, paiements et facturation

### Objectif

Conclure une commande payée, un acompte ou un devis professionnel, avec un seul mouvement de stock et des documents en castillan.

### Prérequis

ES-11 a des totaux cohérents par type de client. Les contrats carte, PayPal et, s’il est retenu, Bizum sont connus. Les essais se font en sandbox.

### Actions

- [ ] Adapter Mi cuenta, Carrito et Pago : création, connexion, réinitialisation, historique, suivi et commandes invitées si elles restent disponibles. Reprendre Ever PS Customer Connect après audit de son usage français. Configurer Social Login avec les applications et les URL de retour espagnoles.
- [ ] Configurer Op’art Devis en front et en back-office, ou la solution de devis retenue en ES-06 : réception, suivi et conversion selon le parcours français retenu. Tester le devis d’un professionnel avec son tarif.
- [ ] Carte : la solution BNP négociée par le groupe est la piste privilégiée, Payplug doit céder la place. Confirmer le produit BNP exact, le contrat, la prise en charge des cartes espagnoles, le module compatible et les accès de test. Si le prestataire carte change encore, revoir le module, les contrats et la recette de paiement.
- [ ] Configurer la carte et PayPal classique en sandbox, puis Bizum si l’offre, le contrat et le module sont compatibles. Valider le succès, le refus, l’annulation, le retour navigateur, la notification asynchrone et la notification répétée.
- [ ] Paramétrer le paiement par téléphone via le prestataire retenu et le paiement par acompte. Définir les états, le montant payé, le solde et les mentions professionnelles. Vérifier les documents natifs, les e-mails et le suivi.
- [ ] Confirmer la marche à suivre SAV pour l’annulation, le retour et le remboursement. Vérifier le parcours sur téléphone sans perdre le panier.

### Recette

Une commande validée produit une seule commande payée et un seul mouvement de stock, y compris après une notification répétée. Un acompte conserve son solde. Les documents et les e-mails sont en castillan.

### Constat

23/11/2026 : aucun dossier Payplug, PayPal ni Op’art Devis dans `modules/` de la copie. Modules présents à rapprocher : `ckc_paywithphone`, `dtc_wirepayment`, `ckc_oney_simulator`, `ets_cfultimate`, `ckc_espacepro`.

### Décisions ouvertes

Activation de Bizum. Prestataire du paiement par téléphone. Règles d’acompte, de solde et de remboursement. Produit et module BNP. Distinguer le paiement courant, Bizum, PayPal en 4 fois et le financement des gros paniers sur 12, 24 ou 48 mois : Oney a été cité, le financement long reste à choisir et Oney reste hors V1 sans décision explicite. Langue des devis, factures et notifications (voir ES-05).