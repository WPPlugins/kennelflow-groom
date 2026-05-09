<?php
/**
 * KennelFlow Groom (WordPress.org shell) — helpers.
 *
 * @package KennelFlow_Groom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Namespace-prefixed KennelFlow Core API (WP.org and full Core builds).
 */
const LTKFB_GROOM_CORE_API_NS = 'Landtech\\KennelFlow\\Core\\';

/**
 * Whether KennelFlow Core is loaded.
 *
 * @return bool
 */
function ltkfb_groom_is_core_active() {
	return defined( 'LTKF_CORE_VERSION' );
}

/**
 * Hub menu parent slug (matches KennelFlow Core).
 *
 * @return string
 */
function ltkfb_groom_get_hub_menu_slug() {
	$cb = LTKFB_GROOM_CORE_API_NS . 'ltkf_get_hub_menu_slug';
	if ( function_exists( $cb ) ) {
		return (string) call_user_func( $cb );
	}
	if ( function_exists( 'ltkf_get_hub_menu_slug' ) ) {
		return (string) ltkf_get_hub_menu_slug();
	}

	return (string) apply_filters( 'ltkfb_groom_hub_menu_slug_fallback', 'kennelflow-hub' );
}

/**
 * Shared pet post type slug from Core when available.
 *
 * @return string
 */
function ltkfb_groom_get_pet_post_type() {
	$cb = LTKFB_GROOM_CORE_API_NS . 'ltkf_get_pet_post_type';
	if ( function_exists( $cb ) ) {
		return (string) call_user_func( $cb );
	}
	if ( function_exists( 'ltkf_get_pet_post_type' ) ) {
		return (string) ltkf_get_pet_post_type();
	}

	return 'ltkf_pet';
}
