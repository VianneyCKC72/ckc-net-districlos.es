<?php
/**
 * Corps Creative Elements de l'accueil.
 * cefilter fait un echo. Ce plugin retourne le HTML pour que les partials
 * d'accueil puissent suivre, dans l'ordre, avant les avis.
 */
function smarty_function_homece($params, $smarty)
{
    $html = $smarty->getTemplateVars('CE_PAGE_INDEX');

    return is_string($html) ? $html : '';
}
