<?php

namespace WpCyberNext\Modules\Core;

use WpCyberNext\ModuleBase;
use WpCyberNext\Modules\Core\Components\Customizer;
use WpCyberNext\Modules\Core\Components\Settings;
use WpCyberNext\Modules\Core\Components\Upgrade;
use WpCyberNext\Modules\Connect\Module as Connect;
use WpCyberNext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Module extends ModuleBase {
	public function get_name(): string {
		return 'core';
	}

	public static function component_list() : array {
		return [
			'Frontend',
			'Customizer',
			'Settings',
			'Admin',
			'Upgrade',
		];
	}

	public function backwards_compatibility() {
		if ( false === get_option( WP_CYBERNEXT_CUSTOMIZER_OPTIONS, false ) ) {
			/**
			 * @var Customizer $customizer
			 */
			$customizer = $this->get_components()['Customizer'];
			$customizer_fields = $customizer->get_customizer_fields();
			$options = [];
			$mods = get_theme_mods();
			foreach ( $customizer_fields as $field ) {
				if ( isset( $mods[ $field['id'] ] ) ) {
					$options[ $field['id'] ] = $mods[ $field['id'] ];
				} else {
					$options[ $field['id'] ] = $field['std'];
				}
			}
			update_option( WP_CYBERNEXT_CUSTOMIZER_OPTIONS, $options );
		}
	}

	public function add_elementor_support() {
		$this->register_components( [ 'Elementor'  ] );
	}

	public static function get_settings() {
		/**
		 * @var Settings $settings
		 */
		return Plugin::instance()->modules_manager->get_modules( 'Core' )->get_component( 'Settings' );
	}

	public static function is_active(): bool {
		return true;
	}

	/**
	 * Module constructor.
	 */
	public function __construct() {
		$this->register_components();
		add_action( 'admin_init', [ $this, 'backwards_compatibility' ] );
		add_action( 'elementor/init', [ $this, 'add_elementor_support' ] );
	}
}
