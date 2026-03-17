<?php

namespace WpCyberNext\Exceptions;

use Exception;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class QuotaAPIError extends Exception {
	protected $message = 'Quota API error';
}
