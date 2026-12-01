<?php
/**
 * Corps Creative Elements de l'accueil.
 * Remplace {$CE_PAGE_INDEX|cefilter} : cefilter fait un echo, ce plugin retourne le HTML.
 * Le bloc SEO clotures est insere juste avant la derniere section CE de premier niveau,
 * la ou se trouvait #bloc-seo-footer, avant le second texte SEO encore rendu par CE.
 */
function smarty_function_homece($params, $smarty)
{
    $html = $smarty->getTemplateVars('CE_PAGE_INDEX');
    if (!is_string($html) || $html === '') {
        return '';
    }

    $context = Context::getContext();
    if (!$context || !isset($context->shop) || (int) $context->shop->id !== 1) {
        return $html;
    }

    $page = $smarty->getTemplateVars('page');
    if (!is_array($page) || ($page['page_name'] ?? '') !== 'index') {
        return $html;
    }

    $slot = $smarty->fetch('_partials/home/seo-fences.tpl');
    if ($slot === '') {
        return $html;
    }

    $pos = strrpos($html, 'elementor-top-section');
    if ($pos === false) {
        return $slot . $html;
    }

    $start = strrpos(substr($html, 0, $pos), '<');
    if ($start === false) {
        return $slot . $html;
    }

    return substr($html, 0, $start) . $slot . substr($html, $start);
}
