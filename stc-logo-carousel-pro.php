<?php
/**
 * Plugin Name:       STC Logo Carousel Pro
 * Plugin URI:        https://example.com/stc-logo-carousel-pro
 * Description:       A premium Elementor widget that displays client logos, partner logos, certifications, brands and affiliations in a Swiper-powered carousel with advanced grayscale / color hover effects, reverse-hover system, style presets and full responsive controls.
 * Version:           1.0.0
 * Author:            STC Widgets
 * Author URI:        https://example.com
 * Text Domain:       stc-logo-carousel-pro
 * Domain Path:       /languages
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Elementor tested up to: 3.25.0
 * Elementor Pro tested up to: 3.25.0
 *
 * @package STC_Logo_Carousel_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Core plugin constants.
 */
define( 'STC_LCP_VERSION', '1.0.0' );
define( 'STC_LCP_FILE', __FILE__ );
define( 'STC_LCP_PATH', plugin_dir_path( __FILE__ ) );
define( 'STC_LCP_URL', plugin_dir_url( __FILE__ ) );
define( 'STC_LCP_ASSETS_URL', STC_LCP_URL . 'assets/' );

// Minimum requirements.
define( 'STC_LCP_MIN_ELEMENTOR_VERSION', '3.7.0' );
define( 'STC_LCP_MIN_PHP_VERSION', '8.1' );

require_once STC_LCP_PATH . 'includes/class-stc-logo-carousel-pro.php';

/**
 * Boot the plugin once all plugins are loaded.
 *
 * @return void
 */
function stc_lcp_bootstrap() {
	\STC_LCP\Plugin::instance();
}
add_action( 'plugins_loaded', 'stc_lcp_bootstrap' );
