<?php

namespace WpCyberNext\Modules\Analytics\Rest;

use WpCyberNext\Logger;
use WpCyberNext\Modules\Analytics\Classes\RouteBase;
use WpCyberNext\Modules\Analytics\Database\Analytics_Entry;
use WpCyberNext\Modules\Analytics\Database\Analytics_Table;
use WpCyberNext\Modules\Settings\Classes\Settings;
use Throwable;
use WP_REST_Request;
use WP_REST_Response;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Events extends RouteBase {
	protected $auth = false;
	public string $path = 'events';

	public function get_methods(): array {
		return [ 'POST' ];
	}

	public function get_name(): string {
		return 'events';
	}

	/**
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response
	 */
	public function POST( WP_REST_Request $request ): WP_REST_Response {

		try {
			$raw_data = $request->get_body();
			$events = json_decode( $raw_data, true );
			foreach ( $events as $item ) {
				if ( Analytics_Entry::validate_item( $item['event'] ) ) {
					$value = array_key_exists( 'value', $item ) ? sanitize_text_field( $item['value'] ) : null;
					$analytics_entry = new Analytics_Entry([
						'data' => [
							Analytics_Table::EVENT => $item['event'],
							Analytics_Table::VALUE => $value,
						],
					]);
					$analytics_entry->create();
				}
			}
		} catch ( Throwable $t ) {
			Logger::info( $t->getMessage() );
		}

		return new WP_REST_Response( null, 204 );
	}
}
