<?php
/**
 * Design Cart Omnibus Price History for WooCommerce — panel ustawień (admin)
 *
 * Autor: Paweł Nosko
 * Firma: Design Cart
 * Adres strony firmowej: https://www.designcart.pl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Design_Cart_Omnibus_Admin {

	/** @var self|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_ajax_design_cart_omnibus_scan_start', array( $this, 'ajax_scan_start' ) );
		add_action( 'wp_ajax_design_cart_omnibus_scan_batch', array( $this, 'ajax_scan_batch' ) );
	}

	public function register_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Design Cart Omnibus Price History for WooCommerce', 'design-cart-omnibus-price-history-for-woocommerce' ),
			__( 'Omnibus', 'design-cart-omnibus-price-history-for-woocommerce' ),
			'manage_woocommerce',
			'design-cart-omnibus-price-history-for-woocommerce',
			array( $this, 'render_page' )
		);
	}

	public function register_settings() {
		register_setting(
			'design_cart_omnibus',
			DESIGN_CART_OMNIBUS_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => Design_Cart_Omnibus::default_settings(),
			)
		);
	}

	/**
	 * @param mixed $input Raw POST.
	 * @return array<string,mixed>
	 */
	public function sanitize_settings( $input ) {
		$defaults = Design_Cart_Omnibus::default_settings();
		if ( ! is_array( $input ) ) {
			$input = array();
		}

		$out = array();
		$out['enabled']        = ! empty( $input['enabled'] ) ? 1 : 0;
		$out['show_on_shop']   = ! empty( $input['show_on_shop'] ) ? 1 : 0;
		$out['retention_days'] = max( 1, min( 365, absint( $input['retention_days'] ?? $defaults['retention_days'] ) ) );
		$out['label_text']     = sanitize_text_field( $input['label_text'] ?? $defaults['label_text'] );
		$out['variation_text'] = sanitize_text_field( $input['variation_text'] ?? $defaults['variation_text'] );

		if ( '' === $out['label_text'] ) {
			$out['label_text'] = $defaults['label_text'];
		}
		if ( '' === $out['variation_text'] ) {
			$out['variation_text'] = $defaults['variation_text'];
		}

		return $out;
	}

	/**
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		if ( 'woocommerce_page_design-cart-omnibus-price-history-for-woocommerce' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'design-cart-interface',
			DESIGN_CART_OMNIBUS_URL . 'assets/css/design-cart-interface.css',
			array(),
			DESIGN_CART_OMNIBUS_VERSION
		);

		wp_enqueue_style(
			'design-cart-omnibus-price-history-for-woocommerce-admin',
			DESIGN_CART_OMNIBUS_URL . 'assets/css/design-cart-omnibus-admin.css',
			array( 'design-cart-interface' ),
			DESIGN_CART_OMNIBUS_VERSION
		);

		wp_enqueue_script(
			'design-cart-interface',
			DESIGN_CART_OMNIBUS_URL . 'assets/js/design-cart-interface.js',
			array(),
			DESIGN_CART_OMNIBUS_VERSION,
			true
		);

		wp_enqueue_script(
			'design-cart-omnibus-price-history-for-woocommerce-admin',
			DESIGN_CART_OMNIBUS_URL . 'assets/js/design-cart-omnibus-admin.js',
			array( 'design-cart-interface' ),
			DESIGN_CART_OMNIBUS_VERSION,
			true
		);

		wp_localize_script(
			'design-cart-omnibus-price-history-for-woocommerce-admin',
			'design_cart_omnibus_admin',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'design_cart_omnibus_scan' ),
				'batchSize' => 25,
				'i18n'      => array(
					'preparing'  => __( 'Przygotowywanie skanu…', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'scanning'   => __( 'Skanowanie produktów…', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'done'       => __( 'Skan zakończony.', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'error'      => __( 'Wystąpił błąd podczas skanu.', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'progress'   => __( '{done} / {total} produktów', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'logged'     => __( 'Zapisano nowych wpisów: {count}', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'close'      => __( 'Zamknij', 'design-cart-omnibus-price-history-for-woocommerce' ),
					'empty'      => __( 'Brak produktów do skanowania.', 'design-cart-omnibus-price-history-for-woocommerce' ),
				),
			)
		);
	}

	public function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$settings = Design_Cart_Omnibus::get_settings();
		include DESIGN_CART_OMNIBUS_DIR . 'admin/views/settings.php';
	}

	/**
	 * Start skanu — zwraca liczbę produktów.
	 */
	public function ajax_scan_start() {
		check_ajax_referer( 'design_cart_omnibus_scan', 'nonce' );
		$this->assert_scan_capability();

		if ( ! function_exists( 'wc_get_products' ) ) {
			wp_send_json_error( array( 'message' => 'woocommerce' ), 400 );
		}

		$result = wc_get_products(
			array(
				'status'   => array( 'publish', 'private' ),
				'limit'    => 1,
				'paginate' => true,
				'return'   => 'ids',
				'orderby'  => 'ID',
				'order'    => 'ASC',
				'type'     => array( 'simple', 'variable', 'external' ),
			)
		);

		$total = ( is_object( $result ) && isset( $result->total ) ) ? (int) $result->total : 0;

		wp_send_json_success(
			array(
				'total' => $total,
			)
		);
	}

	/**
	 * Jedna paczka skanu.
	 */
	public function ajax_scan_batch() {
		check_ajax_referer( 'design_cart_omnibus_scan', 'nonce' );
		$this->assert_scan_capability();

		if ( ! function_exists( 'wc_get_products' ) ) {
			wp_send_json_error( array( 'message' => 'woocommerce' ), 400 );
		}

		$offset = isset( $_POST['offset'] ) ? absint( wp_unslash( $_POST['offset'] ) ) : 0;
		$limit  = isset( $_POST['limit'] ) ? absint( wp_unslash( $_POST['limit'] ) ) : 25;
		$limit  = max( 1, min( 100, $limit ) );

		$ids = wc_get_products(
			array(
				'status' => array( 'publish', 'private' ),
				'limit'  => $limit,
				'offset' => $offset,
				'orderby' => 'ID',
				'order'   => 'ASC',
				'return' => 'ids',
				'type'   => array( 'simple', 'variable', 'external' ),
			)
		);

		$core     = Design_Cart_Omnibus::instance();
		$scanned  = 0;
		$logged   = 0;
		$products = 0;

		foreach ( (array) $ids as $product_id ) {
			$product = wc_get_product( $product_id );
			if ( ! $product ) {
				continue;
			}
			$products++;
			$batch = $core->scan_product( $product );
			$scanned += (int) $batch['scanned'];
			$logged  += (int) $batch['logged'];
		}

		$processed = $offset + count( (array) $ids );

		wp_send_json_success(
			array(
				'offset'    => $offset,
				'processed' => $processed,
				'batch'     => count( (array) $ids ),
				'products'  => $products,
				'scanned'   => $scanned,
				'logged'    => $logged,
				'done'      => count( (array) $ids ) < $limit,
			)
		);
	}

	/**
	 * Uprawnienie do skanu katalogu.
	 */
	private function assert_scan_capability() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( array( 'message' => 'forbidden' ), 403 );
		}
	}
}
