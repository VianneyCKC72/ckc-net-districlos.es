# 13 — Lancement

ES-18 recette la préproduction. ES-19 met en production la version acceptée. ES-20 suit les premières semaines. Le périmètre est dans [project-context.md](project-context.md).

## ES-18 — Recetter en préproduction

### Objectif

Rejouer les parcours de vente sur un jeu stable et obtenir le feu vert de l’agence et du client.

### Prérequis

ES-11 et ES-12 ont des totaux et des paiements de test. ES-15 a le castillan relu. ES-17 a les mesures de référence. Les scénarios ci-dessous s’appuient sur ces lots.

### Actions

- [ ] Dater séparément la mise à disposition pour recette, les tests de Kévin, la relecture par l’équipe espagnole et les corrections. Recette au plus tard le 18/12/2026, sens du jalon à confirmer (voir Jalons dans le contexte projet).
- [ ] Préparer un jeu stable de références, comptes, adresses, règles, paiements de test et totaux attendus. Affecter à chaque scénario un responsable, un résultat, une preuve et un ticket en cas d’écart.
- [ ] Rejouer la matrice ci-dessous, d’abord sur mobile, puis sur desktop. Vérifier les actions administratives après chaque achat.
- [ ] Classer les défauts qui bloquent une vente, un paiement, un document ou la confidentialité. Corriger, puis retester le scénario et ses dépendances. Recueillir le feu vert sur la version candidate.

| Scénario | Point à constater |
|---|---|
| Visiteur, recherche, filtre, variante, panier | Article, RAL, quantités, prix et accessoires conservés. |
| Configurateur, retour arrière, modification, panier | Compatibilités, recalcul et récapitulatif corrects. |
| Adresse livrable, en limite, hors zone, produit volumineux | Tarif conforme à la grille, estimation cohérente ou blocage explicite. |
| Professionnel, devis, acompte, solde, facture | Prix HT, IVA, mentions, solde et documents concordants. |
| Carte, PayPal, Bizum si activé, succès et échec | État, stock, paiement, notification, e-mail et back-office cohérents. |
| Paiement par téléphone, puis annulation ou remboursement | Procédure SAV réalisable et traçable. |
| Compte particulier et compte pro, puis déconnexion | Accès, catalogue, tarifs et historique propres à chaque session. |
| Import d’un nouveau produit, erreur source, seconde tentative | Une seule fiche, modifiable localement, reprise possible. |
| Campagne, opt-in, avis, formulaires | Audiences, consentements, destinataires, affichage et dates corrects. |
| Blog, CMS, e-mails, documents, SEO et responsive | Castillan relu, liens et domaines espagnols, documents téléchargeables, affichage lisible. |
| Administration d’une commande sans ERP | Stock, suivi, facture et SAV gérés dans PrestaShop. |

### Recette

Chaque scénario a une preuve. Les défauts bloquants sont corrigés et retestés. L’agence et le client ont donné leur feu vert.

### Décisions ouvertes

Aucune nouvelle. Un scénario dont le prestataire n’est pas retenu, comme Bizum, se note explicitement comme hors parcours.

## ES-19 — Mettre en production

### Objectif

Ouvrir la version Git acceptée sur le domaine espagnol, avec des clés et des paramètres propres.

### Prérequis

ES-18 a le feu vert. Le domaine, le DNS, l’entrepôt, les transporteurs, le SAV, les contrats de paiement, le juridique et le catalogue de départ sont confirmés.

### Actions

- [ ] Confirmer le domaine, le DNS et le TLS, la disponibilité logistique, les contrats de paiement, le contenu juridique, le catalogue, les prix, le stock de départ et la version Git livrée.
- [ ] Sauvegarder, prévoir la restauration et les critères de retour arrière. Séparer les paramètres et les données de test. Préparer les e-mails, l’expéditeur, les tâches planifiées utiles, les accès au back-office et la supervision.
- [ ] Déployer. Configurer les callbacks et les clés de production propres à l’Espagne. Vérifier les pages clés et le paiement selon la procédure du prestataire. Examiner tout de suite les journaux, la commande, la facture, le stock et la réception des e-mails.
- [ ] Vérifier le domaine canonique, robots, l’absence de noindex sur les pages publiques, le sitemap et le maintien hors index de la préproduction. Transmettre la procédure d’exploitation.

### Recette

La commande de contrôle convenue est traitée dans le back-office et ses notifications sont vérifiées. La date de mise en ligne, la version, la personne de permanence et la procédure d’incident sont renseignées.

### Décisions ouvertes

Date d’ouverture et personne de permanence, au moment du feu vert logistique et commercial. La livraison est visée à la mi-janvier 2027 ; le jour du passage en production reste distinct et à confirmer, sans engagement au 1er janvier.

## ES-20 — Stabiliser et suivre les résultats

### Objectif

Rendre l’équipe autonome sur une commande complète et suivre les indicateurs convenus.

### Prérequis

ES-19 est en production. Les offres non vendues, comme la pose, ne deviennent un indicateur que si elles sont réellement mesurables.

### Actions

- [ ] Suivre les erreurs applicatives, les paiements en anomalie, les abandons aux frais de port, les recherches sans résultat, les liens cassés, l’indexation et les performances mobiles.
- [ ] Définir la source, le propriétaire et la périodicité de chaque indicateur : trafic qualifié, conversion, panier moyen, volume et note des avis, retours et réclamations. N’ajouter le taux de commande avec pose que si une offre de pose vendue existe.
- [ ] Vérifier les premières opérations de l’équipe : ajout manuel d’un produit, campagne, devis, acompte, facture, réponse SAV et publication éditoriale.
- [ ] Prioriser les corrections de lancement. Placer l’extension nationale, le sur-mesure par fiche, les interconnexions éventuelles et une langue publiée après le lancement dans une liste d’évolutions, avec une décision et un chiffrage propres.

### Recette

Les anomalies sont attribuées et suivies. L’équipe traite une commande complète. Les indicateurs sont exploitables et le bilan de stabilisation est partagé.

### Décisions ouvertes

Liste d’évolutions et leur chiffrage, après le bilan de lancement.