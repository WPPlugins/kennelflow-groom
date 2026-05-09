<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * This shell release does not persist options. Future releases may delete
 * `ltkfb_groom_%` keys here if stored.
 *
 * @package KennelFlow_Groom
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
