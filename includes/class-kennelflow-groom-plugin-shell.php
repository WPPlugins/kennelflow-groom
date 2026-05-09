<?php
/**
 * KennelFlow Groom plugin shell (WordPress.org submission build).
 *
 * @package KennelFlow_Groom
 */

namespace Landtech\KennelFlow\Groom;

defined( 'ABSPATH' ) || exit;

/**
 * Class PluginShell
 */
class PluginShell {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		if ( is_admin() ) {
			AdminShell::init();
		}

		/**
		 * Fires after KennelFlow Groom shell registers primary hooks.
		 *
		 * @since 0.1.0
		 */
		do_action( 'ltkfb_groom_init' );
	}
}
