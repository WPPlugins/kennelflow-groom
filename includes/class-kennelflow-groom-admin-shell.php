<?php
/**
 * KennelFlow Groom — read-only Hub submenu (shell).
 *
 * @package KennelFlow_Groom
 */

namespace Landtech\KennelFlow\Groom;

defined( 'ABSPATH' ) || exit;

/**
 * Class AdminShell
 */
class AdminShell {

	/**
	 * Submenu slug.
	 */
	const PAGE_SLUG = 'kennelflow-groom';

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 12 );
	}

	/**
	 * Submenu under KennelFlow Core Hub.
	 *
	 * @return void
	 */
	public static function register_menu() {
		$parent = ltkfb_groom_get_hub_menu_slug();
		if ( '' === $parent ) {
			return;
		}

		add_submenu_page(
			$parent,
			__( 'KennelFlow Groom', 'kennelflow-groom' ),
			__( 'Groom', 'kennelflow-groom' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Read-only landing screen (no form POST; capability check only).
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! is_admin() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kennelflow-groom' ), '', array( 'response' => 403 ) );
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'kennelflow-groom' ), '', array( 'response' => 403 ) );
		}

		$pet_type = ltkfb_groom_get_pet_post_type();
		$pets_url = add_query_arg( 'post_type', $pet_type, admin_url( 'edit.php' ) );

		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<p class="description">
				<?php esc_html_e( 'This first release on WordPress.org is intentionally minimal: it confirms that KennelFlow Groom loads with KennelFlow Core and adds a Hub entry point. Scheduling, groomer roles, reports, and integrations will expand in later releases.', 'kennelflow-groom' ); ?>
			</p>
			<p>
				<?php esc_html_e( 'Pets are managed by KennelFlow Core. Grooming features will attach to those shared records in future updates.', 'kennelflow-groom' ); ?>
			</p>
			<p>
				<a class="button button-secondary" href="<?php echo esc_url( $pets_url ); ?>"><?php esc_html_e( 'View pets', 'kennelflow-groom' ); ?></a>
			</p>
		</div>
		<?php
	}
}
