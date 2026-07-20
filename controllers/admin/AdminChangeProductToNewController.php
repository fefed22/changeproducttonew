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
 * Admin controller for AJAX requests from the ChangeProductToNew module.
 * This controller is hidden from the back-office menu (id_parent = -1).
 */
class AdminChangeProductToNewController extends ModuleAdminController
{
    public function __construct()
    {
        $this->bootstrap = true;

        parent::__construct();
    }

    /**
     * Resets the product date_add to the current date and time.
     * Called via AJAX with action=resetDate.
     *
     * @return void
     */
    public function ajaxProcessResetDate()
    {
        if (!$this->access('edit')) {
            header('Content-Type: application/json; charset=utf-8');
            die(json_encode([
                'success' => false,
                'message' => $this->l('Access denied.'),
            ]));
        }

        $idProduct = (int) Tools::getValue('id_product');

        if (!$idProduct || !Validate::isUnsignedInt($idProduct)) {
            header('Content-Type: application/json; charset=utf-8');
            die(json_encode([
                'success' => false,
                'message' => $this->l('Invalid product ID.'),
            ]));
        }

        $product = new Product($idProduct);

        if (!Validate::isLoadedObject($product)) {
            header('Content-Type: application/json; charset=utf-8');
            die(json_encode([
                'success' => false,
                'message' => $this->l('Product not found.'),
            ]));
        }

        $now = date('Y-m-d H:i:s');

        $updatedProduct = Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'product`
            SET `date_add` = \'' . pSQL($now) . '\'
            WHERE `id_product` = ' . (int) $idProduct
        );

        if ($updatedProduct) {
            Db::getInstance()->execute(
                'UPDATE `' . _DB_PREFIX_ . 'product_shop`
                SET `date_add` = \'' . pSQL($now) . '\'
                WHERE `id_product` = ' . (int) $idProduct
            );
        }

        header('Content-Type: application/json; charset=utf-8');

        if ($updatedProduct) {
            die(json_encode([
                'success' => true,
                'message' => $this->l('Product date has been reset to now.'),
                'new_date' => $now,
            ]));
        }

        die(json_encode([
            'success' => false,
            'message' => $this->l('Failed to update the product date.'),
        ]));
    }
}
