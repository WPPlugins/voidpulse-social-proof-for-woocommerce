<?php
/**
 * Stable shared hook points.
 *
 * @package VoidPulse
 */

namespace VoidPulse\Shared;

defined( 'ABSPATH' ) || exit;

final class Hooks {
	/**
	 * Register lifecycle notifications.
	 *
	 * @return void
	 */
	public function register() {
		// Hook class intentionally registers only stable integration timing.
		do_action( 'voidpulse_shared_loaded' );
	}
}
