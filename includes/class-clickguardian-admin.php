<?php
/**
 * Admin menu + React settings page enqueues.
 *
 * @package ClickGuardian
 */

defined( 'ABSPATH' ) || exit;

class Clickguardian_Admin {

	const MENU_SLUG = 'clickguardian';

	public function boot(): void {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
		add_filter( 'plugin_action_links_' . plugin_basename( CLICKGUARDIAN_FILE ), [ $this, 'action_links' ] );
	}

	public function register_menu(): void {
		add_menu_page(
			__( 'ClickGuardian', 'clickguardian' ),
			__( 'ClickGuardian', 'clickguardian' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_page' ],
			$this->menu_icon_data_uri(),
			58
		);
	}

	public function render_page(): void {
		echo '<div class="wrap"><div id="clickguardian-admin-root"></div></div>';
	}

	public function enqueue( string $hook ): void {
		if ( $hook !== 'toplevel_page_' . self::MENU_SLUG ) {
			return;
		}

		$asset_file = CLICKGUARDIAN_DIR . 'admin/build/index.asset.php';
		$asset      = file_exists( $asset_file )
			? require $asset_file
			: [ 'dependencies' => [ 'wp-element', 'wp-components', 'wp-api-fetch', 'wp-i18n' ], 'version' => CLICKGUARDIAN_VERSION ];

		wp_enqueue_script(
			'clickguardian-admin',
			CLICKGUARDIAN_URL . 'admin/build/index.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_enqueue_style(
			'clickguardian-admin',
			CLICKGUARDIAN_URL . 'admin/build/index.css',
			[ 'wp-components' ],
			$asset['version']
		);

		wp_localize_script( 'clickguardian-admin', 'clickguardianAdmin', [
			'restUrl'      => esc_url_raw( rest_url( Clickguardian_Rest::NAMESPACE ) ),
			'nonce'        => wp_create_nonce( 'wp_rest' ),
			'dashboardUrl' => CLICKGUARDIAN_DASHBOARD_URL,
			'assetsUrl'    => CLICKGUARDIAN_URL . 'assets/',
			'variant'      => CLICKGUARDIAN_VARIANT,
			'version'      => CLICKGUARDIAN_VERSION,
		] );

		wp_set_script_translations( 'clickguardian-admin', 'clickguardian' );
	}

	public function action_links( array $links ): array {
		$settings_url = admin_url( 'admin.php?page=' . self::MENU_SLUG );
		array_unshift( $links, '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'clickguardian' ) . '</a>' );
		return $links;
	}

	private function menu_icon_data_uri(): string {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5 3 4.2v5.1c0 4 2.9 7.7 7 9.2 4.1-1.5 7-5.2 7-9.2V4.2L10 1.5Zm-.7 12.2L5.6 10l1.4-1.4 2.3 2.3 4.7-4.7 1.4 1.4-6.1 6.1Z"/></svg>';
		return 'data:image/svg+xml;base64,' . base64_encode( $svg );
	}
}
