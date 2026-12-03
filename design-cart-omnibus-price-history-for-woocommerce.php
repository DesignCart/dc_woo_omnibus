<?php
/**
 * Plugin Name: Design Cart Omnibus Price History for WooCommerce
 * Description: Lekka obsługa dyrektywy Omnibus na plikach płaskich. Zero SQL.
 * Version: 1.3.3
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Paweł Nosko
 * Author URI: https://pawelnosko.pl/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: design-cart-omnibus-price-history-for-woocommerce
 * Requires Plugins: woocommerce
 *
 * Autor: Paweł Nosko
 * Firma: Design Cart
 * Adres strony firmowej: https://www.designcart.pl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DESIGN_CART_OMNIBUS_VERSION', '1.3.3' );
define( 'DESIGN_CART_OMNIBUS_FILE', __FILE__ );
define( 'DESIGN_CART_OMNIBUS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DESIGN_CART_OMNIBUS_URL', plugin_dir_url( __FILE__ ) );
define( 'DESIGN_CART_OMNIBUS_OPTION', 'design_cart_omnibus_settings' );

require_once DESIGN_CART_OMNIBUS_DIR . 'includes/class-omnibus.php';
require_once DESIGN_CART_OMNIBUS_DIR . 'includes/class-omnibus-admin.php';

/**
 * Bootstrap pluginu.
 */
function design_cart_omnibus_init() {
	Design_Cart_Omnibus::instance();

	if ( is_admin() ) {
		Design_Cart_Omnibus_Admin::instance();
	}
}
add_action( 'plugins_loaded', 'design_cart_omnibus_init' );
