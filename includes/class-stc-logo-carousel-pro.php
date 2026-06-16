<?php
/**
 * Main plugin class.
 *
 * @package STC_Logo_Carousel_Pro
 */

namespace STC_LCP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Plugin
 *
 * Handles dependency checks, asset registration and widget registration.
 */
final class Plugin {

	/**
	 * Single instance of the class.
	 *
	 * @var Plugin|null
	 */
	private static ?Plugin $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'init' ), 20 );
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain( 'stc-logo-carousel-pro', false, dirname( plugin_basename( STC_LCP_FILE ) ) . '/languages' );
	}

	/**
	 * Initialise the plugin once requirements are validated.
	 *
	 * @return void
	 */
	public function init(): void {
		if ( ! $this->is_compatible() ) {
			return;
		}

		// Register assets.
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_frontend_scripts' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_frontend_styles' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue_frontend' ) );

		// Editor preview assets.
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'enqueue_editor_styles' ) );

		// Register the widget category and widget.
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	/**
	 * Check that Elementor and PHP requirements are satisfied.
	 *
	 * @return bool
	 */
	public function is_compatible(): bool {
		// Elementor must be installed and active.
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor' ) );
			return false;
		}

		// Elementor version check.
		if ( ! version_compare( ELEMENTOR_VERSION, STC_LCP_MIN_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_minimum_elementor_version' ) );
			return false;
		}

		// PHP version check.
		if ( version_compare( PHP_VERSION, STC_LCP_MIN_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_minimum_php_version' ) );
			return false;
		}

		return true;
	}

	/**
	 * Register the "STC Widgets" Elementor category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 * @return void
	 */
	public function register_category( $elements_manager ): void {
		$elements_manager->add_category(
			'stc-widgets',
			array(
				'title' => esc_html__( 'STC Widgets', 'stc-logo-carousel-pro' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Register Elementor widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ): void {
		require_once STC_LCP_PATH . 'includes/class-widget-logo-carousel.php';
		$widgets_manager->register( new \STC_LCP\Widget_Logo_Carousel() );
	}

	/**
	 * Register frontend scripts.
	 *
	 * Elementor already bundles Swiper and registers it under the "swiper" handle,
	 * so we depend on it instead of shipping our own copy or hitting a CDN.
	 *
	 * @return void
	 */
	public function register_frontend_scripts(): void {
		wp_register_script(
			'stc-logo-carousel',
			STC_LCP_ASSETS_URL . 'js/stc-logo-carousel.js',
			array( 'jquery', 'elementor-frontend', 'swiper' ),
			STC_LCP_VERSION,
			true
		);
	}

	/**
	 * Register frontend styles.
	 *
	 * @return void
	 */
	public function register_frontend_styles(): void {
		wp_register_style(
			'stc-logo-carousel',
			STC_LCP_ASSETS_URL . 'css/stc-logo-carousel.css',
			array(),
			STC_LCP_VERSION
		);
	}

	/**
	 * Make sure assets are available on the front-end even outside the Elementor lifecycle.
	 *
	 * @return void
	 */
	public function maybe_enqueue_frontend(): void {
		// Styles are lightweight, enqueue so non-cached pages always have them.
		if ( wp_style_is( 'stc-logo-carousel', 'registered' ) ) {
			wp_enqueue_style( 'stc-logo-carousel' );
		}
	}

	/**
	 * Editor styles for a nicer preview.
	 *
	 * @return void
	 */
	public function enqueue_editor_styles(): void {
		if ( wp_style_is( 'stc-logo-carousel', 'registered' ) ) {
			wp_enqueue_style( 'stc-logo-carousel' );
		}
	}

	/**
	 * Admin notice: Elementor missing.
	 *
	 * @return void
	 */
	public function notice_missing_elementor(): void {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			esc_html__( 'STC Logo Carousel Pro requires Elementor to be installed and activated.', 'stc-logo-carousel-pro' )
		);
	}

	/**
	 * Admin notice: Elementor version too low.
	 *
	 * @return void
	 */
	public function notice_minimum_elementor_version(): void {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
				/* translators: %s: Minimum Elementor version. */
				esc_html__( 'STC Logo Carousel Pro requires Elementor version %s or greater.', 'stc-logo-carousel-pro' ),
				esc_html( STC_LCP_MIN_ELEMENTOR_VERSION )
			)
		);
	}

	/**
	 * Admin notice: PHP version too low.
	 *
	 * @return void
	 */
	public function notice_minimum_php_version(): void {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
				/* translators: %s: Minimum PHP version. */
				esc_html__( 'STC Logo Carousel Pro requires PHP version %s or greater.', 'stc-logo-carousel-pro' ),
				esc_html( STC_LCP_MIN_PHP_VERSION )
			)
		);
	}
}
