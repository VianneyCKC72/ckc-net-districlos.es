{**
 * SEO clotures et grillages de l'accueil, boutique 1.
 * ES et CA affichent encore le texte francais qui etait dans Creative Elements.
 * Les deux liens sont les categories 3 et 2.
 *}
{if isset($page.page_name) && $page.page_name == 'index' && isset($shop.id) && $shop.id == 1}
<link rel="stylesheet" href="{$urls.theme_assets}css/home-seo-fences.css" media="all">
{assign var='seoRigidUrl' value=$link->getCategoryLink(3)|escape:'html':'UTF-8'}
{assign var='seoSoftUrl' value=$link->getCategoryLink(2)|escape:'html':'UTF-8'}
<section class="home-seo-fences" id="bloc-seo-footer">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-12 col-md-6">
                <h2>{l s='Cloture Discount : votre expert en clôtures et grillages' d='Shop.Theme.Homeseo'}</h2>
                <p>{l s='Depuis plus de 15 ans, Cloture Discount est la boutique de référence pour tous vos besoins en clôtures et grillages. Nous proposons un large choix de clôtures pour délimiter et protéger vos espaces extérieurs. Notre savoir-faire en matière de clôtures et grillages vous permet de protéger vos proches, délimiter votre terrain et sécuriser vos animaux. Découvrez les produits Districlos adaptés aux besoins des particuliers comme des professionnels.' d='Shop.Theme.Homeseo'}</p>
            </div>
            <div class="col-12 col-md-6 home-seo-fences__next">
                <h2>{l s='Notre gamme de clôtures et grillages' d='Shop.Theme.Homeseo'}</h2>
                {capture assign='seoFencesRange'}{l s='Notre sélection de clôtures et grillages est composée de produits résistants et esthétiques pour sécuriser et embellir votre propriété. Grand choix de produits : du [1]grillage rigide[/1] au [2]grillage souple[/2], des panneaux rigides en acier galvanisé en passant par les grillages en rouleau simple ou triple torsion, nos différents types de grillages sont disponibles au meilleur prix et se déclinent en plusieurs couleurs, matériaux et dimensions.' sprintf=['[1]' => '<a href="'|cat:$seoRigidUrl|cat:'">', '[/1]' => '</a>', '[2]' => '<a href="'|cat:$seoSoftUrl|cat:'">', '[/2]' => '</a>'] d='Shop.Theme.Homeseo'}{/capture}
                <p>{$seoFencesRange nofilter}</p>
            </div>
        </div>
    </div>
</section>
{/if}
