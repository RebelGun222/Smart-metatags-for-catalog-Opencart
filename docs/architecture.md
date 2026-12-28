# Smart SEO architecture (OpenCart 3.x)

## Components

- `SmartMetatagsResolver` (system library) is pure calculation: no OpenCart, SQL, file IO, or global state.
- Catalog event controller is an adapter: limit event handling to the current product/category; call resolver.
- Admin module controller manages settings and Event installation/removal.
- Twig and language files render settings without business logic.
- Cleanup will be a **separate** admin subsystem in a later version.

## Verified source hooks (OpenCart 3.0.3.8)

| Registered event | Handler |
| --- | --- |
| `catalog/model/catalog/product/getProduct/after` | `extension/module/smart_metatags/productAfter` |
| `catalog/model/catalog/category/getCategory/after` | `extension/module/smart_metatags/categoryAfter` |

`catalog/controller/startup/event.php` strips the `catalog/` prefix when registering; `system/engine/loader.php` passes `(&$route, &$args, &$output)` for the model's after event. The controllers consume modified model metadata before rendering.

Sources: [loader.php](https://github.com/opencart/opencart/blob/3.0.3.8/upload/system/engine/loader.php), [product.php](https://github.com/opencart/opencart/blob/3.0.3.8/upload/catalog/controller/product/product.php), [category.php](https://github.com/opencart/opencart/blob/3.0.3.8/upload/catalog/controller/product/category.php), [install.php](https://github.com/opencart/opencart/blob/3.0.3.8/upload/admin/controller/marketplace/install.php).

## OCMOD policy

`.ocmod.zip` is the **extension installer format**. `install.xml` is optional, and not used in v0.1. We prefer OpenCart Events to literal search-and-replace modification. Optional OCMOD compatibility patches may be developed later for a proven incompatibility.

## Cleaner safety contract (future)

- A separate, admin-only, POST/permission-protected workflow.
- No default `All` choice. `All` must be manually selected.
- Choose products or categories, fields, optional ID restrictions and exclusions.
- Preview actual selection and counts; changes invalidate the preview.
- Mandatory typed confirmation for **every** deletion, including limited scopes.
- Make a recoverable, durable snapshot before the first database update; abort if backup fails.
- Batch updates and record operation status, audit log, and restore procedure.
- Clear only selected *field values*, never product/category rows.
- Explicitly account for language-specific fields and store-sharing effects.
