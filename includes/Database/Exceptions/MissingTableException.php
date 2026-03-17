<?php

namespace WpCyberNext\Database\Exceptions;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Class MissingTableException
 *
 * represent the exception thrown when the Entry's get_helper_class() function is not properly overridden
 * to return the Table-derivative class which represents the Entry's database representation.
 */
class MissingTableException extends \Exception {
	protected $message = 'You must provide a PlatformCommon\Database\Table in extending class';
	protected $code = 'missing_table';
}
