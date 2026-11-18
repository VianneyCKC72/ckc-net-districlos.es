# 08 — Tunnel

ES-11 règle la livraison, l’IVA et les tarifs professionnels. ES-12 valide les comptes, les devis, les paiements et les factures sur ces montants. Le périmètre est dans [project-context.md](project-context.md).

## ES-11 — Paramétrer livraison, IVA et espace professionnel

### Objectif

Obtenir les mêmes montants d’article, de transport, de taxe et de total pour un particulier et pour un professionnel.

### Prérequis

ES-02 a la grille transporteurs, le point de départ et les règles d’IVA. Le catalogue pilote d’ES-07 existe. Oney est hors V1.

### Actions

- [ ] Traduire dans le module de frais de port la grille, les codes postaux ou la règle de distance, le point de départ, le poids, les hors gabarit, les seuils et les exceptions.
- [ ] Brancher l’estimation avant la validation du panier. Vérifier que le devis estimatif et le tarif final concordent à adresse et panier identiques. Préparer une adresse éligible, une adresse en limite et une adresse hors zone.
- [ ] Configurer l’euro et les règles d’IVA validées, y compris produits, transport, remises et documents. Le cahier client indique 21 % comme hypothèse.
- [ ] Configurer le groupe professionnel, l’accès au catalogue et aux conditions, les prix spécifiques, l’affichage HT et les repères visuels. Définir l’attribution et le retrait du groupe, ainsi que l’effet sur le devis et la commande.
- [ ] Tester un visiteur, un particulier connecté et un professionnel sur une même référence, y compris en promotion. Vérifier les caches après un changement d’identité.

### Recette

Une adresse hors zone reçoit une explication exploitable. Pour le particulier et le professionnel, les montants concordent entre le panier, la commande et la facture. Un particulier ne voit aucun tarif réservé.

### Décisions ouvertes

Grille transporteurs, règle géographique et règles d’IVA définitives. Mode d’attribution du statut professionnel.

## ES-12 — Valider comptes, devis, paiements et facturation

### Objectif

Conclure une commande payée, un acompte ou un devis professionnel, avec un seul mouvement de stock et des documents en castillan.

### Prérequis

ES-11 a des totaux cohérents par type de client. Les contrats carte, PayPal et, s’il est retenu, Bizum sont connus. Les essais se font en sandbox.

### Actions

- [ ] Adapter Mi cuenta, Carrito et Pago : création, connexion, réinitialisation, historique, suivi et commandes invitées si elles restent disponibles. Reprendre Ever PS Customer Connect après audit de son usage français. Configurer Social Login avec les applications et les URL de retour espagnoles.
- [ ] Configurer Op’art Devis en front et en back-office : réception, suivi et conversion selon le parcours français retenu. Tester le devis d’un professionnel avec son tarif.
- [ ] Configurer la carte et PayPal en sandbox, puis Bizum si le contrat et le module sont compatibles. Valider le succès, le refus, l’annulation, le retour navigateur, la notification asynchrone et la notification répétée.
- [ ] Paramétrer le paiement par téléphone via le prestataire retenu et le paiement par acompte. Définir les états, le montant payé, le solde et les mentions professionnelles. Vérifier les documents natifs, les e-mails et le suivi.
- [ ] Confirmer la marche à suivre SAV pour l’annulation, le retour et le remboursement. Vérifier le parcours sur téléphone sans perdre le panier.

### Recette

Une commande validée produit une seule commande payée et un seul mouvement de stock, y compris après une notification répétée. Un acompte conserve son solde. Les documents et les e-mails sont en castillan.

### Décisions ouvertes

Activation de Bizum. Prestataire du paiement par téléphone. Règles d’acompte, de solde et de remboursement.