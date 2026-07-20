{*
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
 *}

<div class="panel"
     id="cptn-panel"
     data-ajax-url="{$cptn_ajax_url|escape:'htmlall':'UTF-8'}"
     data-product-id="{$cptn_product_id|intval}"
     data-token="{$cptn_token|escape:'htmlall':'UTF-8'}">
    <div class="panel-heading">
        <i class="icon-star"></i>
        {l s='Reset Product to New' mod='changeproducttonew'}
    </div>
    <div class="panel-body">
        <div class="form-group">
            <label class="control-label col-lg-3">
                {l s='Current date_add' mod='changeproducttonew'}
            </label>
            <div class="col-lg-9">
                <input
                    type="text"
                    id="cptn-date-display"
                    class="form-control"
                    value="{$cptn_date_add|escape:'htmlall':'UTF-8'}"
                    readonly="readonly"
                />
                <p class="help-block">
                    {l s='This date determines whether the product appears in the "New products" section.' mod='changeproducttonew'}
                </p>
            </div>
        </div>
        <div class="form-group">
            <div class="col-lg-9 col-lg-offset-3">
                <div id="cptn-message"></div>
                <button type="button" id="cptn-reset-btn" class="btn btn-primary">
                    <i class="icon-refresh"></i>
                    {l s='Reset to now' mod='changeproducttonew'}
                </button>
            </div>
        </div>
    </div>
</div>
<script src="{$cptn_js_url|escape:'htmlall':'UTF-8'}"></script>
