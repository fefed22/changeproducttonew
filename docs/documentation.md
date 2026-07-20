# Change Product to New — Documentation

## Overview

The **changeproducttonew** module adds a panel to the product editing form in the
PrestaShop back office. It allows any administrator with edit access to reset the
product's `date_add` field to the current date and time, making the product eligible
to appear in "New products" blocks or listings again.

## How PrestaShop determines "new" products

PrestaShop uses the configuration value `PS_NB_DAYS_NEW_PRODUCT` (default: 20 days)
to decide whether a product is considered "new". Any product whose `date_add` is
within the last N days is flagged as new.

By resetting `date_add` to `NOW()`, you effectively restart that countdown, causing
the product to be treated as freshly added.

## Module structure

```
changeproducttonew/
├── changeproducttonew.php                Main module class
├── index.php                             Directory protection
├── .htaccess                             Blocks direct PHP access via Apache
├── .gitignore
├── LICENSE.md
├── README.md
├── phpunit.xml
├── controllers/
│   └── admin/
│       └── AdminChangeProductToNewController.php   AJAX endpoint
├── docs/
│   └── documentation.md                 This file
├── tests/
│   └── Unit/
│       └── ChangeProductToNewTest.php   PHPUnit unit tests
├── upgrade/
│   └── index.php
└── views/
    ├── js/
    │   └── admin.js                     Front-end AJAX logic
    └── templates/
        └── admin/
            └── product_panel.tpl        Smarty template for the panel
```

## AJAX security

The AJAX endpoint (`AdminChangeProductToNew`) is protected by:

1. **PrestaShop token** — `getAdminLink()` generates a signed URL. The
   `ModuleAdminController` parent class validates the token automatically on every
   request via its `init()` method.
2. **Permission check** — `$this->access('edit')` ensures the logged-in employee
   has edit rights before any database write occurs.
3. **Input sanitization** — the product ID is cast to `(int)` and verified with
   `Validate::isUnsignedInt()` and `Validate::isLoadedObject()`.

## Database impact

Only two native tables are modified (no schema changes):

| Table | Column updated |
|---|---|
| `ps_product` | `date_add` |
| `ps_product_shop` | `date_add` |

No new tables are created. No native columns are added or removed.

## Compatibility

The module is tested and designed for PrestaShop 1.6.0.0 through 9.x. The
`displayAdminProductsExtra` hook is the most portable hook for adding content to the
product admin form across all these versions.

For PrestaShop 8.1+ with the experimental new product page enabled, the hook is
dispatched by the Symfony form layer and the panel will render inside the "Extra"
tab of the product form.
