<?php
/**
 * Enqueues the tracker script on the front end.
 *
 * @package ClickGuardian
 */

defined( 'ABSPATH' ) || exit;

class Clickguardian_Tracker {

	const HANDLE = 'clickguardian-tracker';

	public function boot(): void {
		add_action( 'init', [ $this, 'register_script' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_script' ] );
		add_filter( 'script_loader_tag', [ $this, 'filter_script_tag' ], 10, 2 );
	}

	/**
	 * Registered on init — before wp_enqueue_scripts — because
	 * Clickguardian_Forms attaches wp_add_inline_script() data from form
	 * submission hooks (wp / template_redirect), and inline data can only be
	 * attached to an already-registered handle. Nothing prints unless the
	 * handle is also enqueued.
	 */
	public function register_script(): void {
		wp_register_script(
			self::HANDLE,
			CLICKGUARDIAN_CDN_URL,
			[],
			null, // The CDN versions track.js; keep the URL query-free so it stays cacheable.
			[
				'in_footer' => false,
				'strategy'  => 'async',
			]
		);
	}

	public function enqueue_script(): void {
		if ( $this->should_track( Clickguardian_Settings::get() ) ) {
			wp_enqueue_script( self::HANDLE );
		}
	}

	public function should_track( array $settings ): bool {
		if ( ! $settings['enabled'] ) {
			return false;
		}
		if ( ! Clickguardian_Settings::is_valid_project_id( $settings['project_id'] ) ) {
			return false;
		}
		if ( $this->is_excluded_user( $settings ) ) {
			return false;
		}
		if ( $this->is_excluded_path( $settings['excluded_paths'] ) ) {
			return false;
		}
		return true;
	}

	/**
	 * track.js reads its configuration from data-cg-* attributes on its own
	 * script tag, so the attributes are injected into the enqueued tag here.
	 */
	public function filter_script_tag( string $tag, string $handle ): string {
		if ( self::HANDLE !== $handle ) {
			return $tag;
		}

		$attrs = '';
		foreach ( $this->data_attributes( Clickguardian_Settings::get() ) as $name => $value ) {
			$attrs .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $value ) . '"';
		}

		$pos = strpos( $tag, ' src=' );
		if ( false !== $pos ) {
			$tag = substr_replace( $tag, $attrs, $pos, 0 );
		}
		return $tag;
	}

	public function data_attributes( array $settings ): array {
		$attrs = [
			'data-cg-track' => $settings['project_id'],
		];

		if ( $settings['region'] !== 'auto' ) {
			$attrs['data-cg-region'] = $settings['region'];
		}
		if ( $settings['lead_detection'] ) {
			$attrs['data-cg-lead-detection'] = 'true';
		}
		if ( $settings['debug'] ) {
			$attrs['data-cg-debug'] = 'true';
		}

		$defaults = Clickguardian_Settings::defaults()['features'];
		if ( $settings['features'] !== $defaults ) {
			$attrs['data-cg-features'] = wp_json_encode( $settings['features'] );
		}

		return $attrs;
	}

	private function is_excluded_user( array $settings ): bool {
		if ( ! is_user_logged_in() ) {
			return false;
		}
		$user = wp_get_current_user();
		if ( ! $user || ! $user->ID ) {
			return false;
		}
		if ( $settings['exclude_admins'] && in_array( 'administrator', (array) $user->roles, true ) ) {
			return true;
		}
		if ( ! empty( $settings['excluded_roles'] ) && array_intersect( (array) $user->roles, $settings['excluded_roles'] ) ) {
			return true;
		}
		return false;
	}

	private function is_excluded_path( array $patterns ): bool {
		if ( empty( $patterns ) ) {
			return false;
		}
		$path = wp_parse_url( add_query_arg( [] ), PHP_URL_PATH ) ?: '/';
		foreach ( $patterns as $pattern ) {
			$regex = '#^' . str_replace( [ '\*', '\?' ], [ '.*', '.' ], preg_quote( $pattern, '#' ) ) . '$#i';
			if ( preg_match( $regex, $path ) ) {
				return true;
			}
		}
		return false;
	}
}
