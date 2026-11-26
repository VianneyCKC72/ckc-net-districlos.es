{**
 * Avis clients de l'accueil, boutique 1.
 * Les avis, les liens et les libelles viennent du module ckcproductreviews.
 *}
{if isset($page.page_name) && $page.page_name == 'index' && isset($shop.id) && $shop.id == 1}
    {ckchomereviews}
{/if}
