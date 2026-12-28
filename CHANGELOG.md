# Changelog

## Version 1.4.2

- Reduced filter sidebar HTML and initial DOM size by storing hidden attribute and brand filter options in compact JSON (`<script type="application/json" data-element="hidden-options-data">`) and lazily rendering their DOM nodes on first click of "Pokaż więcej".
- Switched `LinkFilter` and `AttributeFilter` to event delegation so lazily rendered checkboxes work without re-binding listeners.
- Compacted markup for visible filter options in `filters-attributes.php` and `filters-brand.php` and rebuilt `dist/netivo-woocommerce-filters.js`.

## Version 1.4.1

- Optimized `get_term_count()` to use `SELECT COUNT(DISTINCT ...)` with `$wpdb->get_var()` instead of fetching all matching product IDs into PHP memory.
- Added short-lived object cache (`wp_cache`, group `netivo_filters`, 5-minute TTL) for category term counts, availability counts, brand term counts, and filtered price range queries.
- Hoisted `get_current_page_url()`, `remove_query_arg()`, `get_current_term_slug()`, and query parameter parsing outside the attribute terms loop in `get_attribute_filter()`.

## Version 1.4.0

- Added a brand filter (`product_brand` taxonomy, WooCommerce core Brands). Enable it with the new "Marki" option in the widget settings. Products are filtered by WooCommerce itself via the `filter_product_brand` query arg (comma separated term IDs); the widget builds options, links and per-brand product counts scoped to the current listing (category, search, other filters).
- The brand filter is hidden on brand archives and on AlternateCategories "category + manufacturer" pages.
- `filter_product_brand` is now preserved in links of other filters.
- New template `widget/filters-brand.php` (overridable by the theme) and new hooks: `netivo/widget/filters/brand-options`, `netivo/widget/filters/brand-visible-count`, `brand_filter_title`.

## Version 1.3.3

- Fixed promotion filter giving zero results for variable products: `wc_product_meta_lookup.onsale` only reflects a variable product's own sale fields, not its variations', so the filter now uses `wc_get_product_ids_on_sale()` (which correctly resolves variable parents with an on-sale variation) instead of the raw lookup column.
- Added the per-option product count to the availability filter, which the template requires now that it actually renders (see 1.3.2).

## Version 1.3.2

- Fixed the promotion filter not actually filtering products (`filter_promotion` was never wired into the product query).
- Fixed a PHP warning in the availability filter template caused by a data-shape mismatch with `print_availability_filter()`.

## Version 1.3.1

- Added support for the Woo product visibility field.

## Version 1.3

- Implemented price filter independent of jquery-ui
- Fixed warning with defer script loading

## Version 1.2.3

- Claude.md and agents support
- Fixed the attribute filter for nested categories.

## Version 1.2.2

- Added filter for the parent object in the category filter

## Version 1.2.1

- Added availability filter query modification

## Version 1.2

- Added support for a new alternate category function from Module

## Version 1.1.2

- Added WCAG support
- Added js actions to filters

## Version 1.1.1

- Fix for promotion and category filter

## Version 1.1

- Added templates and styles for filters.

## Version 1.0.1

- Dependencies versioning

## Version 1.0

- Added filters widget
- Added settings page