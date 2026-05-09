<?php
/**
 * Plugin Name:       KennelFlow Groom
 * Plugin URI:         https://wordpress.org/plugins/kennelflow-groom/
 * Description:        Grooming companion for KennelFlow: Hub entry point and shared pet alignment. Minimal first WordPress.org release; scheduling and groomer tools will ship in later versions.
 * Version:            0.1.0
 * Requires at least:  6.0
 * Requires PHP:       7.4
 * Requires Plugins:   kennelflow-core
 * Author:             Randy Breland
 * Author URI:         https://landtechwebdesigns.com
 * License:            GPL-2.0-or-later
 * License URI:        https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:        kennelflow-groom
 *
 * @package KennelFlow_Groom
 */

defined( 'ABSPATH' ) || exit;

/**
 * WP.org shell: no AJAX, no custom SQL, no front-end assets.
 * Admin screen is read-only GET; authorization uses current_user_can( 'manage_options' ).
 */

define( 'LTKFB_GROOM_VERSION', '0.1.0' );
define( 'LTKFB_GROOM_PLUGIN_FILE', __FILE__ );
define( 'LTKFB_GROOM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LTKFB_GROOM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once LTKFB_GROOM_PLUGIN_DIR . 'includes/functions-kennelflow-groom.php';
require_once LTKFB_GROOM_PLUGIN_DIR . 'includes/class-kennelflow-groom-admin-shell.php';
require_once LTKFB_GROOM_PLUGIN_DIR . 'includes/class-kennelflow-groom-plugin-shell.php';

/**
 * Admin notice when KennelFlow Core is inactive.
 *
 * @return void
 */
function ltkfb_groom_admin_notice_missing_core() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$install_url = admin_url( 'plugin-install.php?s=kennelflow+core&tab=search&type=term' );

	?>
	<div class="notice notice-error">
		<p>
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %s: URL to install plugins search */
					__( '<strong>KennelFlow Groom</strong> requires the <strong>KennelFlow Core</strong> plugin. Please install and activate <a href="%s">KennelFlow Core</a> first.', 'kennelflow-groom' ),
					esc_url( $install_url )
				)
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Bootstrap Groom when Core is available.
 *
 * @return void
 */
function ltkfb_groom_bootstrap() {
	if ( ! ltkfb_groom_is_core_active() ) {
		add_action( 'admin_notices', 'ltkfb_groom_admin_notice_missing_core' );
		return;
	}

	$plugin = new \Landtech\KennelFlow\Groom\PluginShell();
	$plugin->init();
}
add_action( 'plugins_loaded', 'ltkfb_groom_bootstrap', 20 );
