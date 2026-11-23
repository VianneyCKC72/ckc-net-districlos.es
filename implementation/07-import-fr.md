# 07 — Import FR

ES-10 ajoute un outil de back-office pour créer à la demande une nouveauté française. Il ne synchronise ni les prix, ni les stocks, ni les commandes. Le périmètre est dans [project-context.md](project-context.md).

## ES-10 — Développer l’import manuel des nouveautés FR

### Objectif

Créer une fiche espagnole depuis une nouveauté française, sans réécrire une fiche déjà adaptée et sans écrire sur la source.

### Prérequis

ES-07 a défini le mapping catégories, attributs, images et déclinaisons. L’accès à la source française est en lecture seule.

### Actions

- [ ] Choisir après audit la source lisible et la clé stable de correspondance. Définir le traitement d’un produit français déjà présent dans la copie initiale.
- [ ] Fournir un écran de back-office qui liste les nouveautés importables et une action explicite « Créer la fiche ». Valider le mapping des catégories, attributs, images, déclinaisons et champs manquants. Convenir du statut initial et des champs à compléter en castillan.
- [ ] Conserver la correspondance FR/ES. Gérer le double clic, les imports simultanés, l’interruption et la nouvelle tentative. Signaler une erreur exploitable sans laisser une fiche partielle en vente.
- [ ] Laisser la fiche éditable dans le back-office espagnol. Écarter toute mise à jour périodique et toute écriture sur la source française.

### Recette

Un produit inédit crée exactement une fiche. Une nouvelle tentative préserve les modifications espagnoles. Une indisponibilité de la source n’affecte ni le catalogue vendu ni le stock espagnol.

### Décisions

Clé durable : `id_product` FR vers `id_product` ES, plus les `id_product_attribute` FR des déclinaisons créées dans la même opération. Elle est écrite au succès de la création. Pour les 1 239 fiches, une fois la copie attestée, l’égalité d’identifiant héritée sera figée avec cette clé. La référence ne classe pas un produit.

L’écran « Nouveautés françaises » classe chaque produit français. Le bouton « Créer la fiche » n’existe qu’au cas 3.

1. Correspondance confirmée. Preuve : correspondance enregistrée, ou `id_product` dans les 1 239 après attestation CKC. L’opérateur voit « Déjà au catalogue » et le lien vers la fiche ES. Bouton absent.
2. Copie initiale, provenance non attestée. Preuve : même `id_product` dans le dump et la base ES, mêmes parents. C’est l’état actuel des 1 239 fiches. L’opérateur voit « Copie initiale, provenance à confirmer ». Bouton absent.
3. Nouveauté établie. Preuve : baseline des 1 239 attestée et datée, lecture FR postérieure, `id_product` absent de cette baseline, aucune correspondance enregistrée. L’opérateur voit « Nouveauté ». Bouton disponible, une seule création.
4. Preuves insuffisantes. Preuve : aucune correspondance enregistrée, et il manque l’attestation, une lecture FR datée, ou les signaux se contredisent. L’opérateur voit « Preuves insuffisantes » et le motif. Bouton absent.

L’attestation CKC fait passer le cas 2 au cas 1. Le cas 4 devient le cas 3 avec les quatre éléments : attestation datée des 1 239, lecture FR postérieure à cette date, `id_product` hors baseline, aucune correspondance enregistrée. Un écart d’identifiant sans attestation reste au cas 4. Si CKC infirme la reprise des identifiants, aucun écart ne devient une nouveauté.

Une référence déjà utilisée sur un cas 3 s’affiche en alerte. La fiche ES existante n’est pas réutilisée. Si le numéro FR est pris par une fiche ES créée après la copie, la création reçoit un nouvel `id_product` ES.

Question à CKC : « Les 1 239 id_product et les 19 322 id_product_attribute de la boutique espagnole sont-ils les identifiants de cloture-discount.fr repris lors de la copie initiale, et à quelle date ? »

### Décisions ouvertes

Source de lecture : webservice ou export daté. Les deux alimentent la même règle. Statut initial de la fiche créée. Tant qu’il n’est pas choisi, une création ne met pas la fiche en vente.

Contrôle dump/local : 1 239 `id_product` et 19 322 `id_product_attribute` concordants, avec les mêmes rattachements parents. La comparaison portait sur les identifiants et les rattachements.
La provenance française de `implementation/sources/districlos_refonte.sql` reste à confirmer.