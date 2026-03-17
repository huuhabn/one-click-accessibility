<?php

namespace WpCyberNext\Modules\Dashboard;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use WpCyberNext\ModuleBase;
use WpCyberNext\Modules\Dashboard\Widgets\Stats;

class Module extends ModuleBase {
	public function get_name(): string {
		return 'dashboard';
	}

	/**
	 * Module constructor.
	 */
	public function __construct() {
		// Add Ally dashboard widget
		Stats::init();
	}
}
