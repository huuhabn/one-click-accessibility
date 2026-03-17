<?php

namespace WpCyberNext\Modules\Remediation;

use WpCyberNext\ModuleBase;
use WpCyberNext\Modules\Connect\Module as Connect;
use WpCyberNext\Modules\Remediation\Database\Global_Remediation_Relationship_Table;
use WpCyberNext\Modules\Remediation\Database\Page_Table;
use WpCyberNext\Modules\Remediation\Database\Remediation_Table;
use WpCyberNext\Modules\Core\Module as LegacyModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Module extends ModuleBase {

	public function get_name(): string {
		return 'remediation';
	}

	public static function is_active(): bool {

		if ( LegacyModule::is_active() ) {
			return false;
		}
		
		return Connect::is_connected();
	}

	public static function routes_list(): array {
		return [
			'Register',
			'Set_Alt_Text',
			'Items',
			'Item',
			'Global_Item',
			'Global_Items',
			'Global_Items_Group',
			'Trigger_Save',
			'Heading_Level',
			'Dismiss_Heading_Issue',
			'Clear_Cache',
		];
	}

	public static function component_list(): array {
		return [
			'Remediation_Runner',
			'Cache_Cleaner',
		];
	}

	public function run_migrations() {
		Page_Table::install();
		Remediation_Table::install();
		Global_Remediation_Relationship_Table::install();
	}

	public function __construct() {
		$this->run_migrations();
		$this->register_routes();
		$this->register_components();
	}
}
