<?php

namespace WpCyberNext\Modules\Remediation\Database;

use WpCyberNext\Database\{Constants, Table};

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Page_Table extends Table {
	// override base's const:
	const DB_VERSION = '2';
	const DB_VERSION_FLAG_NAME = 'ea11y_page_scanned_db_version';

	const ID = 'id';
	const URL = 'url';
	const TITLE = 'title';
	const OBJECT_ID = 'object_id';
	const OBJECT_TYPE = 'object_type';
	const OBJECT_TYPE_NAME = 'object_type_name';
	const HASH = 'hash';
	const FULL_HTML = 'full_html';
	const VIOLATIONS = 'violations';
	const RESOLVED = 'resolved';
	const STATUS = 'status';
	const CREATED_AT = 'created_at';
	const UPDATED_AT = 'updated_at';

	const STATUSES = [
		'ACTIVE' => 'active',
		'DISABLED' => 'disabled',
	];

	public static $table_name = 'ea11y_page_scanned';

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
			self::TITLE => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 255 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::OBJECT_ID => [
				'type' => Constants::get_col_type( Constants::INT, 11 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					0,
				] ),
			],
			self::OBJECT_TYPE => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 255 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::OBJECT_TYPE_NAME => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 255 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::HASH => [
				'type' => Constants::get_col_type( Constants::VARCHAR, 255 ),
				'flags' => Constants::build_flags_string( [
					Constants::NOT_NULL,
				] ),
				'key' => Constants::build_key_string( Constants::KEY, self::HASH ),
			],
			self::FULL_HTML => [
				'type' => Constants::get_col_type( Constants::LONGTEXT ),
			],
			self::VIOLATIONS => [
				'type' => Constants::get_col_type( Constants::INT, 11 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					0,
				] ),
			],
			self::RESOLVED => [
				'type' => Constants::get_col_type( Constants::INT, 11 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					0,
				] ),
			],
			self::STATUS => [
				'type' => Constants::get_col_type( Constants::TEXT ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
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
