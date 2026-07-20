# Change Product to New

## Description

**changeproducttonew** is a PrestaShop module (compatible with versions 1.6 to 9) that allows
back-office users to instantly reset a product's creation date (`date_add`) to the current
date and time. This makes the product appear as a "new product" again in any listing or
block that relies on `date_add` and the `PS_NB_DAYS_NEW_PRODUCT` configuration setting.

## Prerequisites

- PrestaShop 1.6.0.0 or later (up to 9.x)
- PHP 7.1 or later (PHP 8.x recommended)
- MySQL 5.6+ / MariaDB 10.1+

## Installation

1. Download or clone this repository.
2. Zip the `changeproducttonew/` folder.
3. In the PrestaShop back office, go to **Modules > Module Manager**.
4. Click **Upload a module** and select the zip file.
5. Click **Install**.

Alternatively, copy the `changeproducttonew/` folder directly into your PrestaShop
`modules/` directory and install it from the Module Manager.

## Configuration

This module requires no global configuration. All actions are performed directly from
the product editing form.

## Usage

1. Go to **Catalog > Products** and open any product.
2. Scroll to the **Reset Product to New** panel (added as a tab or section by the module).
3. The **Current date_add** field shows the product's current creation date.
4. Click **Reset to now** to update `date_add` to the current date and time.
5. A success message confirms the update, and the date field refreshes immediately.

## How it works

The module registers the `displayAdminProductsExtra` hook, which is supported across
PrestaShop 1.6, 1.7, 8.x, and 9.x. When the button is clicked, a secure AJAX request
is sent to the hidden `AdminChangeProductToNew` controller, which:

- Validates the employee's edit permission.
- Casts and validates the product ID.
- Updates `ps_product.date_add` and `ps_product_shop.date_add` to `NOW()`.
- Returns a JSON response consumed by the front-end JavaScript.

## Compatibility notes

| PrestaShop | Hook used | Status |
|---|---|---|
| 1.6.x | `displayAdminProductsExtra` | Adds a tab in the product form |
| 1.7.x | `displayAdminProductsExtra` | Adds a section in the product form |
| 8.x (classic page) | `displayAdminProductsExtra` | Adds a section in the product form |
| 8.x / 9.x (new product page) | `displayAdminProductsExtra` | Rendered via Symfony form hooks |

## Uninstallation

Uninstalling the module from the Module Manager will automatically remove the
hidden admin tab. No database tables are created by this module, so no data cleanup
is needed.

## Running tests

```bash
composer require --dev phpunit/phpunit:^9.5
./vendor/bin/phpunit
```

## License

This module is licensed under the Academic Free License version 3.0.
See [LICENSE.md](LICENSE.md) for the full text.
