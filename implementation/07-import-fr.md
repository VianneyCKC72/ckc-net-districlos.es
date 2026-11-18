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

### Décisions ouvertes

Source de lecture, clé de correspondance et statut initial de la fiche créée.