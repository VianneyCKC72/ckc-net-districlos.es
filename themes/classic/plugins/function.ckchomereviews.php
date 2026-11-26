<?php
/**
 * Avis clients de l'accueil.
 * Creative Elements retire displayhome du cache hook_idsbyname quand CE_PAGE_INDEX
 * est actif, donc {hook h='displayHome'} ne s'execute pas.
 * Cet appel reprend le widget CE : Hook::coreCallHook(..., 'hookdisplayHome').
 */
function smarty_function_ckchomereviews($params, $smarty)
{
    $module = Module::getInstanceByName('ckcproductreviews');
    if (!$module || empty($module->active) || !method_exists($module, 'hookDisplayHome')) {
        return '';
    }

    if (Group::isFeatureActive()) {
        $context = Context::getContext();
        $groups = Customer::getGroupsStatic((int) $context->customer->id);
        $allowed = (bool) Db::getInstance()->getValue(
            'SELECT 1 FROM `' . _DB_PREFIX_ . 'module_group`
            WHERE `id_module` = ' . (int) $module->id . '
            AND `id_shop` = ' . (int) $context->shop->id . '
            AND `id_group` IN (' . implode(', ', array_map('intval', $groups)) . ')'
        );
        if (!$allowed) {
            return '';
        }
    }

    try {
        return (string) Hook::coreCallHook($module, 'hookdisplayHome', []);
    } catch (Exception $exception) {
        return '';
    } catch (Error $exception) {
        return '';
    }
}
