<?php
/**
 * Plugin Name: WP CyberNext
 * Plugin URI: https://cybernext.dev/
 * Description: CyberNext provides a flexible, modular toolkit for WordPress, allowing you to enable only the features you need.
 * Author: cybernext.dev
 * Author URI: https://cybernext.dev/
 * Version: 1.0.5
 * Text Domain: wp-cybernext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

define( 'WP_CYBERNEXT_CUSTOMIZER_OPTIONS', 'wp_cybernext_customizer_options' );
define( 'WP_CYBERNEXT_VERSION', '1.0.5' );
define( 'WP_CYBERNEXT_MAIN_FILE', __FILE__ );
define( 'WP_CYBERNEXT_BASE', plugin_basename( WP_CYBERNEXT_MAIN_FILE ) );
define( 'WP_CYBERNEXT_PATH', plugin_dir_path( __FILE__ ) );
define( 'WP_CYBERNEXT_URL', plugins_url( '/', __FILE__ ) );
define( 'WP_CYBERNEXT_ASSETS_PATH', WP_CYBERNEXT_PATH . 'assets/' );
define( 'WP_CYBERNEXT_ASSETS_URL', WP_CYBERNEXT_URL . 'assets/' );

final class WpCyberNext {

	/**
	 * @var WpCyberNext The one true WpCyberNext
	 * @since 1.0.0
	 */
	public static $instance = null;

	/**
	 * Throw error on object clone
	 * The whole idea of the singleton design pattern is that there is a single
	 * object therefore, we don't want the object to be cloned.
	 * @return void
	 * @since 1.0.0
	 */
	public function __clone() {
		// Cloning instances of the class is forbidden
		_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'pojo-accessibility' ), '1.0.0' );
	}

	/**
	 * Disable unserializing of the class
	 * @return void
	 * @since 1.0.0
	 */
	public function __wakeup() {
		// Unserializing instances of the class is forbidden
		_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'pojo-accessibility' ), '1.0.0' );
	}

	/**
	 * @return WpCyberNext
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		// Load Composer autoloader
		require_once WP_CYBERNEXT_PATH . 'vendor/autoload.php';

		// CMB2 is not a PSR-4 package — bootstrap it explicitly.
		$cmb2Init = WP_CYBERNEXT_PATH . 'vendor/cmb2/cmb2/init.php';
		if ( file_exists( $cmb2Init ) ) {
			require_once $cmb2Init;
		}

		// Init Plugin
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	/**
	 * Initialize the plugin
	 * Do your Validations here:
	 * for example checks for basic plugin requirements, if one check fail don't continue,
	 * if all check have passed include the plugin class.
	 * Fired by `plugins_loaded` action hook.
	 * @since 1.0.0
	 * @access public
	 */
	public function init() {
		if ( class_exists( \WpCyberNext\Plugin::class ) ) {
			new \WpCyberNext\Plugin();
		}
	}
}

WpCyberNext::instance();
