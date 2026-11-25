<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Ckc_Stores_Stock extends Module
{
    /**
     * Évite l'exception Smarty: "Plugin tag 'checkVictimeSucces' already registered"
     * quand le module est instancié plusieurs fois dans le même request.
     */
    private static bool $smartyPluginRegistered = false;

    public function __construct()
    {
        $this->name = 'ckc_stores_stock';
        $this->tab = 'administration';
        $this->version = '1.0.8';
        $this->author = 'CKC-Net';
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = $this->l('Stocks par magasin');
        $this->description = $this->l('Affiche les stocks par magasin sur la fiche produit.');
        
        // Enregistrer la fonction Smarty dès le constructeur, mais une seule fois par request.
        if (!self::$smartyPluginRegistered && class_exists('Context') && Context::getContext()->smarty) {
            try {
                Context::getContext()->smarty->registerPlugin(
                    'function',
                    'checkVictimeSucces',
                    [$this, 'smartyCheckVictimeSucces']
                );
                self::$smartyPluginRegistered = true;
            } catch (\Throwable $e) {
                // Smarty peut throw en cas de double register : on ignore pour éviter un 500 bloquant.
                self::$smartyPluginRegistered = true;
            }
        }
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('displayHeader')
            && $this->registerHook('displayStockButton')
            && $this->registerHook('displayFooterProduct')
            && $this->registerHook('displayStockCheckout')
            && $this->registerHook('displayAdminOrder');
    }

    public function uninstall()
    {
        return parent::uninstall();
    }

    public function hookDisplayHeader()
    {
        Media::addJsDef([
            'ckcStoresStockAjax' => $this->context->link->getModuleLink('ckc_stores_stock', 'getStock'),
            'ckcStoresStockCheckoutAjax' => $this->context->link->getModuleLink('ckc_stores_stock', 'getStockCheckout'),
            'ckcStoresStockIdLang' => (int) $this->context->language->id,
        ]);
        if (!$this->hidesStoreChoice()) {
            $this->context->controller->addJS($this->_path . 'assets/js/stores_stock.js');
        }
        $this->context->controller->addCSS($this->_path . 'assets/css/stores_stock.css');
    }
    
    /**
     * Fonction Smarty personnalisée pour vérifier le statut "victime de son succès"
     * Usage dans le template : {checkVictimeSucces id_product=$accessory.id_accessory id_product_attribute=$accessory.default_id_product_attribute assign="victime_succes"}
     */
    public function smartyCheckVictimeSucces($params, $smarty)
    {
        $id_product = isset($params['id_product']) ? (int)$params['id_product'] : 0;
        $id_product_attribute = isset($params['id_product_attribute']) ? (int)$params['id_product_attribute'] : 0;
        $assign_var = isset($params['assign']) ? $params['assign'] : 'victime_succes';
        
        $victime_succes = false;
        
        if ($id_product > 0) {
            // Si pas de déclinaison, récupérer la déclinaison par défaut
            if ($id_product_attribute == 0) {
                $id_product_attribute = (int)Product::getDefaultAttribute($id_product);
            }
            
            if ($id_product_attribute > 0) {
                require_once _PS_MODULE_DIR_ . 'ckc_stores_stock/classes/StockManager.php';
                $stockManager = new StockManager();
                $stockData = $stockManager->getStockData($id_product, $id_product_attribute, null);
                $victime_succes = $stockManager->isVictimeSucces($id_product, $id_product_attribute, $stockData);
            }
        }
        
        // Assigner la variable à Smarty
        $smarty->assign($assign_var, $victime_succes);
        
        return '';
    }

    public function hookDisplayAdminOrder($params)
    {
        $order = new Order((int)$params['id_order']);
        $transferDivalto = false;
        $transfer = false;
        $shopOrder = Db::getInstance()->getRow('SELECT * FROM ' . _DB_PREFIX_ . 'orders WHERE id_order = ' . (int)$order->id);
        $shopOrder = $shopOrder['id_store'];
        $shopOrder = Db::getInstance()->getRow('SELECT * FROM ' . _DB_PREFIX_ . 'ckcstockstores_stores WHERE id_store = ' . (int)$shopOrder);

        $ignoreDivalto = in_array($order->current_state, [3, 4, 5, 6, 7, 14, 15, 18, 25, 26, 29, 30, 443, 448]);
        $shopList =  Db::getInstance()->ExecuteS('SELECT * FROM ' . _DB_PREFIX_ . 'ckcstockstores_stores');

        if (Tools::isSubmit('submitOrderToDivalto') && !$ignoreDivalto) {
            include _PS_MODULE_DIR_ . "divaltoInfinityConnec/divaltoOrderCtl.php";
            DivaltoCreateOrder((int)$order->id);
            $transferDivalto = true;
        }

        if (Tools::isSubmit('submitOrderTransfer') && Tools::getValue('shop_transfer')) {
            $this->transferOrderShop((int)$order->id, (int)Tools::getValue('shop_transfer'));
            $transfer = true;
        }

        $this->context->smarty->assign(
            array(
                'transferDivalto' => $transferDivalto,
                'ignoreDivalto' => $ignoreDivalto,
                'transfer' => $transfer,
                'shopOrder' => $shopOrder,
                'shopList' => $shopList,
            )
        );

        return $this->fetch('module:ckc_stores_stock/views/templates/hook/admin-order.tpl');
    }

    public function transferOrderShop($id_order, $id_shop)
    {
        $order = new Order((int) $id_order);

        if (Validate::isLoadedObject($order)) {
            Db::getInstance()->update('orders', array('id_store' => (int)$id_shop), 'id_order = ' . (int)$order->id);

            return true;
        } else {
            return false;
        }
    }

    public function hookDisplayStockButton($params)
    {
        $id_product = (int)$params['product']['id_product'];
        $id_product_attribute = (int)Tools::getValue('id_product_attribute', 0);

        if ($id_product_attribute == 0) {
            $id_product_attribute = (int)$params['product']['id_product_attribute'];
        }

        if ($this->hidesStoreChoice()) {
            return $this->renderNativeShopStock($params);
        }

        require_once _PS_MODULE_DIR_ . 'ckc_stores_stock/classes/StockManager.php';
        $stockManager = new StockManager();
        $stockData = $stockManager->getStockData($id_product, $id_product_attribute, null);

        $this->context->smarty->assign([
            'total_quantity' => $stockData['total_quantity'],
            'platform_stock' => $stockData['platform_stock'],
            'isKit' => $stockData['isKit'],
            'stores' => $stockData['stores'],
            'seuil' => $stockData['seuil'],
            'fin_de_vie' => $stockData['fin_de_vie'],
            'fin_de_vie_national' => isset($stockData['fin_de_vie_national']) ? $stockData['fin_de_vie_national'] : false,
            'victime_succes' => isset($stockData['victime_succes']) ? $stockData['victime_succes'] : false,
            'ui' => isset($stockData['ui']) ? $stockData['ui'] : null,
            'i18n' => isset($stockData['i18n']) ? $stockData['i18n'] : null,
            'show_store_selector' => !$this->hidesStoreChoice(),
        ]);

        return $this->fetch('module:ckc_stores_stock/views/templates/hook/displayStock.tpl');
    }

    public function hookDisplayFooterProduct($params)
    {
        if ($this->hidesStoreChoice()) {
            return '';
        }

        return $this->display(__FILE__, 'views/templates/hook/modal.tpl');
    }

    public function hookDisplayStockCheckout($params)
    {
        if ($this->hidesStoreChoice()) {
            return '';
        }

        require_once _PS_MODULE_DIR_ . 'ckc_stores_stock/classes/StockManager.php';
        $stockManager = new StockManager();

        $stockData = $stockManager->getDelivery($this->context->cart->id_carrier);

        $this->context->smarty->assign($stockData);

        return $this->fetch('module:ckc_stores_stock/views/templates/hook/displayStockCheckout.tpl');
    }

    private function hidesStoreChoice(): bool
    {
        return (int) $this->context->shop->id === 1;
    }

    private function renderNativeShopStock($params)
    {
        $quantity = isset($params['product']['quantity']) ? (int) $params['product']['quantity'] : 0;
        $label = $this->context->getTranslator()->trans('%qty% produits en stock', [], 'Shop.Theme.Customckc');
        $label = strtr($label, ['%qty%' => $quantity]);

        $this->context->smarty->assign([
            'total_quantity' => $quantity,
            'platform_stock' => 0,
            'ui' => [
                'state' => 'normal',
                'title' => '',
                'stock' => $label,
                'subtitle' => '',
                'image' => 'delivery.png',
                'showStoreButton' => false,
            ],
            'show_store_selector' => false,
        ]);

        return $this->fetch('module:ckc_stores_stock/views/templates/hook/displayStock.tpl');
    }

}
