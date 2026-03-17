<?php

namespace WpCyberNext\Modules\Scanner\Database;

use WpCyberNext\Database\{Constants, Table};

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Class Scans_Table
 */
class Scans_Table extends Table {
	// override base's const:
	const DB_VERSION = '2';
	const DB_VERSION_FLAG_NAME = 'ea11y_scanner_results_db_version';

	const ID = 'id';
	const URL = 'url';
	const RESULTS = 'results';
	const SUMMARY = 'summary';
	const CREATED_AT = 'created_at';
	const UPDATED_AT = 'updated_at';

	public static $table_name = 'ea11y_scanner_results';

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
			self::RESULTS => [
				'type' => Constants::get_col_type( Constants::TEXT ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::SUMMARY => [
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
