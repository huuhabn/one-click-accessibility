<?php

namespace WpCyberNext\Modules\Remediation\Database;

use WpCyberNext\Database\{Constants, Table};

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Global_Remediation_Relationship_Table extends Table {
	// override base's const:
	const DB_VERSION = '1';
	const DB_VERSION_FLAG_NAME = 'ea11y_global_remediation_relationship_db_version';

	const ID = 'id';
	const PAGE_URL = 'page_url';
	const REMEDIATION_ID = 'remediation_id';
	const ACTIVE = 'active';
	const CREATED_AT = 'created_at';
	const UPDATED_AT = 'updated_at';

	public static $table_name = 'ea11y_global_remediation_relationship';

	public static function get_columns(): array {
		return [
			self::ID => [
				'type' => Constants::get_col_type( Constants::INT, 11 ),
				'flags' => Constants::build_flags_string( [
					Constants::UNSIGNED,
					Constants::NOT_NULL,
					Constants::AUTO_INCREMENT,
				] ),
				'key' => Constants::get_primary_key_string( self::ID ),
			],
			self::PAGE_URL => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 2048 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
				'key' => Constants::build_key_string( Constants::KEY, self::PAGE_URL ),
			],
			self::REMEDIATION_ID => [
				'type' => Constants::get_col_type( Constants::INT, 11 ),
				'flags' => Constants::build_flags_string( [
					Constants::NOT_NULL,
				] ),
				'key' => Constants::build_key_string( Constants::KEY, self::REMEDIATION_ID ),
			],
			self::ACTIVE => [
				'type' => Constants::get_col_type( Constants::BOOLEAN ),
			],
			self::CREATED_AT => [
				'type' => Constants::get_col_type( Constants::DATETIME ),
				'flags' => Constants::build_flags_string( [
					Constants::NOT_NULL,
					Constants::DEFAULT,
					Constants::CURRENT_TIMESTAMP,
				] ),
			],
			self::UPDATED_AT => [
				'type' => Constants::get_col_type( Constants::DATETIME ),
				'flags' => Constants::build_flags_string( [
					Constants::NOT_NULL,
					Constants::DEFAULT,
					Constants::CURRENT_TIMESTAMP,
					Constants::ON_UPDATE,
					Constants::CURRENT_TIMESTAMP,
				] ),
			],
		];
	}
}
