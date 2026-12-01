{**
 * SEO brise-vue et portails de l'accueil, boutique 1.
 * ES et CA affichent encore le texte francais qui etait dans Creative Elements.
 * Liens : categories 6, 42, 125, 130 et 4.
 *}
{if isset($page.page_name) && $page.page_name == 'index' && isset($shop.id) && $shop.id == 1}
<link rel="stylesheet" href="{$urls.theme_assets}css/home-seo-fences.css" media="all">
{assign var='seoPrivacyUrl' value=$link->getCategoryLink(6)|escape:'html':'UTF-8'}
{assign var='seoHedgeUrl' value=$link->getCategoryLink(42)|escape:'html':'UTF-8'}
{assign var='seoHeatherUrl' value=$link->getCategoryLink(125)|escape:'html':'UTF-8'}
{assign var='seoPedestrianUrl' value=$link->getCategoryLink(130)|escape:'html':'UTF-8'}
{assign var='seoGateUrl' value=$link->getCategoryLink(4)|escape:'html':'UTF-8'}
<section class="home-seo-privacy" id="bloc-seo-privacy">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-12 col-md-6">
                <h2>{l s='Brise-vue et occultation' d='Shop.Theme.Homeseo'}</h2>
                {capture assign='seoPrivacyScreens'}{l s='Districlos met à votre disposition une vaste gamme de [1]brise-vues[/1] pour préserver votre intimité et embellir vos espaces extérieurs. Découvrez nos solutions en PVC, [2]haies artificielles[/2], toiles ou encore des brise-vues naturels tels que les canisses, [3]brandes de bruyère[/3] et osier. Chaque modèle est spécialement sélectionné pour sa qualité et son esthétique.' sprintf=['[1]' => '<a href="'|cat:$seoPrivacyUrl|cat:'">', '[/1]' => '</a>', '[2]' => '<a href="'|cat:$seoHedgeUrl|cat:'">', '[/2]' => '</a>', '[3]' => '<a href="'|cat:$seoHeatherUrl|cat:'">', '[/3]' => '</a>'] d='Shop.Theme.Homeseo'}{/capture}
                <p>{$seoPrivacyScreens nofilter}</p>
            </div>
            <div class="col-12 col-md-6 home-seo-privacy__next">
                <h2>{l s='Portails et portillons : la touche finale à votre clôture' d='Shop.Theme.Homeseo'}</h2>
                {capture assign='seoPrivacyGates'}{l s="Pour compléter votre grillage clôture, Districlos vous offre une grande variété de portails et [1]portillons[/1] battants ou coulissants. Fabriqués en acier galvanisé, aluminium ou PVC, nos [2]portails et portillons[/2] sont conçus pour résister aux intempéries et sécuriser votre résidence. N'oubliez pas les accessoires essentiels pour fixer et sceller vos poteaux et autres éléments de clôture." sprintf=['[1]' => '<a href="'|cat:$seoPedestrianUrl|cat:'">', '[/1]' => '</a>', '[2]' => '<a href="'|cat:$seoGateUrl|cat:'">', '[/2]' => '</a>'] d='Shop.Theme.Homeseo'}{/capture}
                <p>{$seoPrivacyGates nofilter}</p>
            </div>
        </div>
    </div>
</section>
{/if}
