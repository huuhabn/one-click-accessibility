<?php

namespace WpCyberNext\Modules\Analytics\Database;

use WpCyberNext\Database\Constants;
use WpCyberNext\Database\Table;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Analytics_Table extends Table {
	// override base's const:
	const DB_VERSION = '1';
	const DB_VERSION_FLAG_NAME = 'ea11y_analytics_db_version';

	const ID = 'id';
	const EVENT = 'event';
	const VALUE = 'value';
	const CREATED_AT = 'created_at';

	const EVENTS = [
		'bigger-text',
		'bigger-line-height',
		'text-align',
		'readable-font',
		'grayscale',
		'contrast',
		'page-structure',
		'sitemap',
		'reading-mask',
		'hide-images',
		'pause-animations',
		'highlight-links',
		'focus-outline',
		'screen-reader',
		'widget-open',
		'hide-widget',
		'statement',
		'language-selector',
	];

	public static $table_name = 'ea11y_analytics';

	public static function get_columns(): array {
		return [
			self::ID => [
				'type'  => Constants::get_col_type( Constants::INT, 11 ),
				'flags' => Constants::build_flags_string( [
					Constants::UNSIGNED,
					Constants::NOT_NULL,
					Constants::AUTO_INCREMENT,
				] ),
				'key'   => Constants::get_primary_key_string( self::ID ),
			],
			self::EVENT => [
				'type'  => Constants::get_col_type( Constants::VARCHAR, 255 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
					Constants::COMMENT,
					'"' . implode( '|', self::EVENTS ) . '"',
				] ),
			],
			self::VALUE => [
				'type'  => Constants::get_col_type( Constants::VARCHAR, 255 ),
				'flags' => Constants::build_flags_string( [
					Constants::DEFAULT,
					'\'\'',
				] ),
			],
			self::CREATED_AT => [
				'type'  => Constants::get_col_type( Constants::DATETIME ),
				'flags' => Constants::build_flags_string( [
					Constants::NOT_NULL,
					Constants::DEFAULT,
					Constants::CURRENT_TIMESTAMP,
				] ),
			],
		];
	}
}
