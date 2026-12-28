# Smart SEO — Meta Tags for OpenCart 3

**Status: v0.1.0, early development. Test on a staging store first.**

Smart SEO dynamically fills **only empty** Meta Title and Meta Description on product and category pages. Existing manually filled fields stay unchanged. Product/category records in the database are **never updated** by the generator.

## v0.1.0

- Separate Title and Description masks for products and categories.
- Variables: `{h1}` = `meta_h1` if returned by the model, otherwise `name`; `{name}` = product/category name.
- OpenCart model **Events**; no core controller edits.
- Russian and English admin settings, disabled by default.
- Self-contained `.ocmod.zip` installer package.

**Not implemented yet:** selective/global SEO metadata cleanup, backups, restore, live preview, multi-store settings, language-specific masks and integration testing on an installed shop.

## Build and tests

```sh
php tests/resolver_test.php
find src/upload -name '*.php' -print0 | xargs -0 -n1 php -l
python3 tools/build.py
```

Output: `dist/smart_metatags_oc3_v0.1.0.ocmod.zip`.

In OpenCart **3**, `.ocmod.zip` is the package filename convention. Its root contains `upload/` with the module files. There is intentionally **no `install.xml`**: all hooks are registered with Events in the module's `install()` method. `install.xml` would be needed only for code modification.

## Install on a test copy

1. Back up files and database.
2. Admin → **Extensions → Installer** → upload `smart_metatags_oc3_v0.1.0.ocmod.zip`.
3. Admin → **Extensions → Extensions → Modules** → find Smart SEO and click **Install**.
4. Check your admin group can **access and modify** `extension/module/smart_metatags` (System → Users → User Groups).
5. **Edit** the module, set four masks, switch **Status** to Enabled, then **Save**.
6. Verify HTML `<title>` and `<meta name="description">` on product/category pages with empty fields; also verify pages with manually filled tags remain unchanged.
7. For shops using a third-party SEO extension, test for conflicting Events and page caching.

## Compatibility

Target: stock OpenCart **3.0.3.x**, initially checked against **3.0.3.8 source**. No live-shop integration test performed yet. ocStore **3.x** and custom SEO themes require integration tests, especially when H1 is read from a custom field.

OpenCart 3 stock uses the record's `name` for the page H1; some ocStore builds use `meta_h1`. The module only consumes `meta_h1` when the model already returns that field. In v0.1.0, masks apply from the default store configuration.

## Planned cleanup component

Cleanup is **not part of v0.1.0**. Its planned separate admin screen supports choosing products/categories; selecting a category or **All**; optional ID filters and exclusions; fields to clean; preview; mandatory typed confirmation; recoverable backup; operation log; restore. Nothing is cleared without these safeguards.

See [architecture notes](docs/architecture.md).
