=== Design Cart Omnibus Price History for WooCommerce ===
Contributors: giraffex, designcart
Tags: woocommerce, omnibus, price, history, compliance
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows the lowest product price from the last 30 days for the Omnibus directive, stored in flat files.

== Description ==

Design Cart Omnibus Price History for WooCommerce records WooCommerce product prices in text files and displays the lowest price from the retention period on simple products and variations.

Author: [Paweł Nosko](https://pawelnosko.pl/)

Project page: [Displaying the lowest price from the last 30 days in WooCommerce — a ready-made solution for OMNIBUS](https://www.designcart.pl/laboratorium/269-pokazywanie-najnizszej-ceny-z-ostatnich-30-dni-w-woocommerce-gotowe-rozwiazanie-dla-omnibus.html)

**Features:**

* Saves the price when a product or variation is saved
* Omnibus notice on the product page, and optionally on catalog listings
* Separate text for simple products and variations, with a `{price}` placeholder
* Retention from 1 to 365 days (30 by default)
* Catalog scan from WooCommerce → Omnibus

== Installation ==

1. Upload the `design-cart-omnibus-price-history-for-woocommerce` folder to `/wp-content/plugins/`.
2. Activate the plugin through the Plugins menu.
3. Make sure WooCommerce is active.
4. Open WooCommerce → Omnibus and save the settings.
5. On a store with an existing catalog, run the product scan.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

Yes. Price history is recorded only while WooCommerce is active.

= Where is the price history stored? =

In `wp-content/uploads/design-cart-omnibus-history/`. Each product has its own `price-{id}.txt` file.

= Does the plugin connect to external services? =

No. Styles, scripts, and icons are bundled with the plugin. Nothing is loaded from a CDN.

== Changelog ==

= 1.3.3 =
* Rename the bootstrap file to design-cart-omnibus-price-history-for-woocommerce.php and drop the Woo shortcut from internal file names.

= 1.3.2 =
* Show the Omnibus notice on discounted products even when no price history has been recorded yet. The regular price is used until a lower price is stored.

= 1.3.1 =
* Rename the plugin to Design Cart Omnibus Price History for WooCommerce. WooCommerce is named only after "for", to show this is an independent integration.
* Set the text domain to design-cart-omnibus-price-history-for-woocommerce.

= 1.3.0 =
* Rename the plugin slug, functions, classes, hooks, options, and asset handles from the short dc- prefix to design-cart-.

= 1.2.1 =
* Declare GPLv2 or later in the plugin header.
* Add readme.txt.
* Replace the Font Awesome CDN with local icons.
* Count products for the scan without a direct tax_query, and verify the AJAX nonce in the same function.
* Prefix the logo variable in the settings view.

= 1.2.0 =
* Settings screen and catalog scan.

== Upgrade Notice ==

= 1.3.2 =
Discounted products show the lowest price before the reduction without running the catalog scan first.

= 1.3.1 =
Public name and text domain now follow the WordPress.org trademark pattern. Package the plugin in the design-cart-omnibus-price-history-for-woocommerce folder.

= 1.3.0 =
Prefix rename to design-cart-. Reactivate the plugin after updating.

= 1.2.1 =
Plugin Check compatibility fixes. Reload the Omnibus settings screen after updating.
