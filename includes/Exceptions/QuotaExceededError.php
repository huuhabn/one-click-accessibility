<?php

namespace WpCyberNext\Exceptions;

use Exception;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class QuotaExceededError extends Exception {
	protected $message = 'Quota exceeded';
}
