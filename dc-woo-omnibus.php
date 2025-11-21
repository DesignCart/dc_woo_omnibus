<?php
/**
 * Plugin Name: DC Woo Omnibus
 * Plugin URI: https://designcart.pl
 * Description: Ultra-lightweight handling of the Omnibus Directive based on flat files. Zero SQL.
 * Version: 1.0.0
 * Author: Design Cart
 * Author URI: https://designcart.pl
 * Text Domain: dc-woo-omnibus
 */

if (!defined('ABSPATH')) {
    exit; 
}

class DC_Woo_Omnibus {

    private $storage_dir;
    private $retention_days = 30;

    public function __construct() {
        $upload_dir = wp_upload_dir();
        $this->storage_dir = $upload_dir['basedir'] . '/dc-omnibus-history/';

        if (!file_exists($this->storage_dir)) {
            wp_mkdir_p($this->storage_dir);
        
            file_put_contents($this->storage_dir . '.htaccess', 'Deny from all');
            file_put_contents($this->storage_dir . 'index.php', '<?php // Silence is golden');
        }

        add_action('woocommerce_update_product', [$this, 'handle_product_save'], 10, 2);
        add_action('woocommerce_save_product_variation', [$this, 'handle_variation_save'], 10, 2);

        add_filter('woocommerce_get_price_html', [$this, 'display_omnibus_info'], 20, 2);
        add_filter('woocommerce_available_variation', [$this, 'add_variation_data'], 10, 3);
    }

    public function handle_product_save($product_id, $product) {
        if (!$product instanceof WC_Product) {
            return;
        }
        
        if ($product->is_type('variable')) {
            return;
        }

        $this->log_price($product_id, $product->get_price());
    }

    public function handle_variation_save($variation_id, $i) {
        $variation = wc_get_product($variation_id);
        if ($variation) {
            $this->log_price($variation_id, $variation->get_price());
        }
    }

    private function log_price($id, $price) {
        if (empty($price)) return;

        $file = $this->storage_dir . 'price-' . $id . '.txt';
        $current_data = [];
        $now = time();
        $cutoff = $now - ($this->retention_days * 24 * 60 * 60);

        if (file_exists($file)) {
            $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode('|', $line);
                if (count($parts) === 2) {
                    $timestamp = (int)$parts[0];
                    if ($timestamp >= $cutoff) {
                        $current_data[] = $line;
                    }
                }
            }
        }

        $should_save = true;
        if (!empty($current_data)) {
            $last_entry = end($current_data);
            list($last_time, $last_price) = explode('|', $last_entry);
            if ((float)$last_price === (float)$price) {
                $should_save = false;
            }
        }

        if ($should_save) {
            $current_data[] = $now . '|' . $price;
            file_put_contents($file, implode("\n", $current_data), LOCK_EX);
        } elseif (file_exists($file)) {
            file_put_contents($file, implode("\n", $current_data), LOCK_EX);
        }
    }

    private function get_lowest_price_30_days($id) {
        $file = $this->storage_dir . 'price-' . $id . '.txt';
        if (!file_exists($file)) return false;

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (empty($lines)) return false;

        $prices = [];
        $cutoff = time() - ($this->retention_days * 24 * 60 * 60);

        foreach ($lines as $line) {
            list($timestamp, $price) = explode('|', $line);
            if ((int)$timestamp >= $cutoff) {
                $prices[] = (float)$price;
            }
        }

        if (empty($prices)) return false;
        return min($prices);
    }

    public function display_omnibus_info($price_html, $product) {
        if (is_admin()) return $price_html;

        if ($product->is_type('variable')) {
            return $price_html;
        }

        $lowest_price = $this->get_lowest_price_30_days($product->get_id());

        if ($lowest_price !== false) {
            $formatted_price = wc_price($lowest_price);
            $info_html = sprintf(
                '<div class="dc-omnibus-info" style="font-size: 0.85em; color: #555; margin-top: 5px;">' .
                'Najniższa cena z 30 dni przed obniżką: <strong>%s</strong>' .
                '</div>',
                $formatted_price
            );
            return $price_html . $info_html;
        }

        return $price_html;
    }

    public function add_variation_data($data, $product, $variation) {
        $lowest_price = $this->get_lowest_price_30_days($variation->get_id());
        
        if ($lowest_price !== false) {
            $data['omnibus_price'] = wc_price($lowest_price);
            $data['price_html'] .= sprintf(
                '<div class="dc-omnibus-info woocommerce-variation-omnibus" style="font-size: 0.85em; color: #555; margin-top: 5px;">' .
                'Najniższa cena z 30 dni: <strong>%s</strong>' .
                '</div>',
                wc_price($lowest_price)
            );
        }
        return $data;
    }
}

new DC_Woo_Omnibus();