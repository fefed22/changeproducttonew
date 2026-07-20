<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an Open Source software
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 *
 * @author    PrestaShop Module Developer
 * @copyright Since 2024
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Module ChangeProductToNew
 * Allows merchants to reset a product date_add to now, making it appear as a new product.
 */
class ChangeProductToNew extends Module
{
    public function __construct()
    {
        $this->name = 'changeproducttonew';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'PrestaShop Module Developer';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '1.6.0.0',
            'max' => '9.99.99',
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Change Product to New');
        $this->description = $this->l('Allows you to reset a product date to now, making it appear as a new product again.');
    }

    /**
     * @return bool
     */
    public function install()
    {
        return parent::install()
            && $this->registerHook('displayAdminProductsExtra')
            && $this->installTab();
    }

    /**
     * @return bool
     */
    public function uninstall()
    {
        return parent::uninstall()
            && $this->uninstallTab();
    }

    /**
     * Registers the hidden admin tab used for AJAX requests.
     *
     * @return bool
     */
    private function installTab()
    {
        $tab = new Tab();
        $tab->active = 1;
        $tab->class_name = 'AdminChangeProductToNew';
        $tab->name = [];

        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = 'Change Product To New';
        }

        $tab->id_parent = -1;
        $tab->module = $this->name;

        return (bool) $tab->add();
    }

    /**
     * Removes the hidden admin tab on uninstall.
     *
     * @return bool
     */
    private function uninstallTab()
    {
        $idTab = (int) Tab::getIdFromClassName('AdminChangeProductToNew');

        if ($idTab) {
            $tab = new Tab($idTab);

            return (bool) $tab->delete();
        }

        return true;
    }

    /**
     * Hook executed in the product admin form (PS 1.6 to 9).
     * Displays the current date_add and a button to reset it to now.
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayAdminProductsExtra($params)
    {
        $controllerName = isset($this->context->controller->controller_name)
            ? $this->context->controller->controller_name
            : '';

        if ($controllerName && $controllerName !== 'AdminProducts') {
            return '';
        }

        $productId = isset($params['id_product'])
            ? (int) $params['id_product']
            : (int) Tools::getValue('id_product');

        if (!$productId) {
            return '';
        }

        $product = new Product($productId);

        if (!Validate::isLoadedObject($product)) {
            return '';
        }

        $idTab = (int) Tab::getIdFromClassName('AdminChangeProductToNew');
        $token = Tools::getAdminToken(
            'AdminChangeProductToNew' . $idTab . (int) $this->context->employee->id
        );

        $this->context->controller->addJS($this->_path . 'views/js/admin.js');

        $this->context->smarty->assign([
            'cptn_product_id' => $productId,
            'cptn_date_add' => $product->date_add,
            'cptn_ajax_url' => $this->context->link->getAdminLink('AdminChangeProductToNew'),
            'cptn_token' => $token,
        ]);

        return $this->display(__FILE__, 'views/templates/admin/product_panel.tpl');
    }
}
