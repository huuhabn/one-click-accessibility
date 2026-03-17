<?php

namespace WpCyberNext\Modules\Remediation\Database;

use WpCyberNext\Database\{Constants, Table};

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Remediation_Table extends Table {
	// override base's const:
	const DB_VERSION = '3';
	const DB_VERSION_FLAG_NAME = 'ea11y_remediation_db_version';

	const ID = 'id';
	const URL = 'url';
	const CATEGORY = 'category';
	const RULE = 'rule';
	const GROUP = 'group';
	const CONTENT = 'content';
	const ACTIVE = 'active';
	const GLOBAL = 'global';
	const CREATED_AT = 'created_at';
	const UPDATED_AT = 'updated_at';

	public static $table_name = 'ea11y_pages_remediation';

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
			self::URL => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 2048 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
				'key' => Constants::build_key_string( Constants::KEY, self::URL ),
			],
			self::CATEGORY => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 3 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::RULE => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 128 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::GROUP => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 128 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::CONTENT => [
				'type' => Constants::get_col_type( Constants::TEXT ),
			],
			self::ACTIVE => [
				'type' => Constants::get_col_type( Constants::BOOLEAN ),
			],
			self::GLOBAL => [
				'type' => Constants::get_col_type( Constants::BOOLEAN ),
				'flags' => Constants::build_flags_string( [
					Constants::NOT_NULL,
					Constants::DEFAULT,
					'0',
				] ),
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
