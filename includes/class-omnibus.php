<?php
/**
 * Design Cart Omnibus Price History for WooCommerce — logika frontu i historii cen
 *
 * Autor: Paweł Nosko
 * Firma: Design Cart
 * Adres strony firmowej: https://www.designcart.pl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Design_Cart_Omnibus {

	/** @var self|null */
	private static $instance = null;

	/** @var string */
	private $storage_dir;

	/** @var array<string,mixed> */
	private $settings;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Domyślne ustawienia pluginu.
	 *
	 * @return array<string,mixed>
	 */
	public static function default_settings() {
		return array(
			'enabled'        => 1,
			'retention_days' => 30,
			'show_on_shop'   => 0,
			'label_text'     => 'Najniższa cena z 30 dni przed obniżką: {price}',
			'variation_text' => 'Najniższa cena z 30 dni: {price}',
		);
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get_settings() {
		$saved = get_option( DESIGN_CART_OMNIBUS_OPTION, null );
		if ( null === $saved ) {
			$legacy = get_option( 'design_cart_woo_omnibus_settings', null );
			if ( is_array( $legacy ) ) {
				update_option( DESIGN_CART_OMNIBUS_OPTION, $legacy );
				$saved = $legacy;
			}
		}
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, self::default_settings() );
	}

	private function __construct() {
		$this->settings = self::get_settings();

		$upload_dir         = wp_upload_dir();
		$this->storage_dir  = trailingslashit( $upload_dir['basedir'] ) . 'design-cart-omnibus-history/';

		if ( ! file_exists( $this->storage_dir ) ) {
			wp_mkdir_p( $this->storage_dir );
			file_put_contents( $this->storage_dir . '.htaccess', 'Deny from all' );
			file_put_contents( $this->storage_dir . 'index.php', '<?php // Silence is golden' );
		}

		add_action( 'woocommerce_update_product', array( $this, 'handle_product_save' ), 10, 2 );
		add_action( 'woocommerce_save_product_variation', array( $this, 'handle_variation_save' ), 10, 2 );

		if ( ! empty( $this->settings['enabled'] ) ) {
			add_filter( 'woocommerce_get_price_html', array( $this, 'display_omnibus_info' ), 20, 2 );
			add_filter( 'woocommerce_available_variation', array( $this, 'add_variation_data' ), 10, 3 );
		}
	}

	/**
	 * @return int
	 */
	private function retention_days() {
		$days = (int) $this->settings['retention_days'];
		return $days > 0 ? $days : 30;
	}

	/**
	 * @param int        $product_id Product ID.
	 * @param WC_Product $product    Product object.
	 */
	public function handle_product_save( $product_id, $product ) {
		if ( ! $product instanceof WC_Product ) {
			return;
		}

		if ( $product->is_type( 'variable' ) ) {
			return;
		}

		$this->log_price( $product_id, $product->get_price() );
	}

	/**
	 * @param int $variation_id Variation ID.
	 * @param int $i            Loop index.
	 */
	public function handle_variation_save( $variation_id, $i ) {
		$variation = wc_get_product( $variation_id );
		if ( $variation ) {
			$this->log_price( $variation_id, $variation->get_price() );
		}
	}

	/**
	 * Zapis ceny do historii (pliki płaskie).
	 *
	 * @param int   $id    Product/variation ID.
	 * @param mixed $price Price.
	 * @return bool True gdy dopisano nowy wpis.
	 */
	public function log_price( $id, $price ) {
		if ( '' === $price || null === $price ) {
			return false;
		}

		$file         = $this->storage_dir . 'price-' . (int) $id . '.txt';
		$current_data = array();
		$now          = time();
		$cutoff       = $now - ( $this->retention_days() * DAY_IN_SECONDS );

		if ( file_exists( $file ) ) {
			$lines = file( $file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
			foreach ( $lines as $line ) {
				$parts = explode( '|', $line );
				if ( count( $parts ) === 2 ) {
					$timestamp = (int) $parts[0];
					if ( $timestamp >= $cutoff ) {
						$current_data[] = $line;
					}
				}
			}
		}

		$should_save = true;
		if ( ! empty( $current_data ) ) {
			$last_entry = end( $current_data );
			list( $last_time, $last_price ) = explode( '|', $last_entry );
			if ( (float) $last_price === (float) $price ) {
				$should_save = false;
			}
		}

		if ( $should_save ) {
			$current_data[] = $now . '|' . $price;
			file_put_contents( $file, implode( "\n", $current_data ), LOCK_EX );
			return true;
		}

		if ( file_exists( $file ) ) {
			file_put_contents( $file, implode( "\n", $current_data ), LOCK_EX );
		}

		return false;
	}

	/**
	 * Cena do zainicjowania historii przy skanie istniejącego katalogu.
	 * Przy aktywnej promocji zapisujemy cenę regularną (baza Omnibus).
	 *
	 * @param WC_Product $product Product or variation.
	 * @return mixed
	 */
	public function get_scan_seed_price( $product ) {
		if ( ! $product instanceof WC_Product ) {
			return null;
		}

		if ( $product->is_on_sale() ) {
			$regular = $product->get_regular_price();
			if ( '' !== $regular && null !== $regular ) {
				return $regular;
			}
		}

		return $product->get_price();
	}

	/**
	 * Skanuje jeden produkt (lub warianty produktu zmiennego).
	 *
	 * @param WC_Product $product Product.
	 * @return array{scanned:int,logged:int}
	 */
	public function scan_product( $product ) {
		$result = array(
			'scanned' => 0,
			'logged'  => 0,
		);

		if ( ! $product instanceof WC_Product ) {
			return $result;
		}

		if ( $product->is_type( 'variable' ) ) {
			$children = $product->get_children();
			foreach ( $children as $variation_id ) {
				$variation = wc_get_product( $variation_id );
				if ( ! $variation ) {
					continue;
				}
				$result['scanned']++;
				if ( $this->log_price( $variation_id, $this->get_scan_seed_price( $variation ) ) ) {
					$result['logged']++;
				}
			}
			return $result;
		}

		$result['scanned']++;
		if ( $this->log_price( $product->get_id(), $this->get_scan_seed_price( $product ) ) ) {
			$result['logged']++;
		}

		return $result;
	}

	/**
	 * Cena Omnibus do pokazania przy obniżce.
	 * Historia ma pierwszeństwo. Bez historii zostaje cena regularna.
	 *
	 * @param WC_Product $product Product or variation.
	 * @return float|false
	 */
	private function resolve_omnibus_price( $product ) {
		if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
			return false;
		}

		$lowest = $this->get_lowest_price( $product->get_id() );
		if ( false !== $lowest ) {
			return $lowest;
		}

		$regular = $product->get_regular_price();
		if ( '' === $regular || null === $regular ) {
			return false;
		}

		return (float) $regular;
	}

	/**
	 * @param int $id Product/variation ID.
	 * @return float|false
	 */
	private function get_lowest_price( $id ) {
		$file = $this->storage_dir . 'price-' . (int) $id . '.txt';
		if ( ! file_exists( $file ) ) {
			return false;
		}

		$lines = file( $file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
		if ( empty( $lines ) ) {
			return false;
		}

		$prices = array();
		$cutoff = time() - ( $this->retention_days() * DAY_IN_SECONDS );

		foreach ( $lines as $line ) {
			list( $timestamp, $price ) = explode( '|', $line );
			if ( (int) $timestamp >= $cutoff ) {
				$prices[] = (float) $price;
			}
		}

		if ( empty( $prices ) ) {
			return false;
		}

		return min( $prices );
	}

	/**
	 * @param string     $template Text with {price}.
	 * @param float|int  $price    Lowest price.
	 * @return string
	 */
	private function format_info_html( $template, $price ) {
		$formatted = wc_price( $price );
		$text      = str_replace( '{price}', '<strong>' . $formatted . '</strong>', $template );

		return '<span class="design-cart-omnibus-info" style="display:block;font-size:0.85em;font-weight:400;color:#555;margin-top:5px;">'
			. wp_kses_post( $text )
			. '</span>';
	}

	/**
	 * @param string     $price_html Price HTML.
	 * @param WC_Product $product    Product.
	 * @return string
	 */
	public function display_omnibus_info( $price_html, $product ) {
		if ( is_admin() ) {
			return $price_html;
		}

		if ( empty( $this->settings['show_on_shop'] ) && ! is_product() ) {
			return $price_html;
		}

		if ( $product->is_type( 'variable' ) || ! $product->is_on_sale() ) {
			return $price_html;
		}

		$lowest_price = $this->resolve_omnibus_price( $product );
		if ( false === $lowest_price ) {
			return $price_html;
		}

		$template = (string) $this->settings['label_text'];
		return $price_html . $this->format_info_html( $template, $lowest_price );
	}

	/**
	 * @param array                $data      Variation data.
	 * @param WC_Product           $product   Parent product.
	 * @param WC_Product_Variation $variation Variation.
	 * @return array
	 */
	public function add_variation_data( $data, $product, $variation ) {
		$lowest_price = $this->resolve_omnibus_price( $variation );

		if ( false !== $lowest_price ) {
			$template              = (string) $this->settings['variation_text'];
			$data['omnibus_price'] = wc_price( $lowest_price );
			$data['price_html']   .= $this->format_info_html( $template, $lowest_price );
		}

		return $data;
	}
}
