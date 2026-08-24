<?php
/**
 * REST API routes for the admin UI: settings read/write + ingest test.
 *
 * @package ClickGuardian
 */

defined( 'ABSPATH' ) || exit;

class Clickguardian_Rest {

	const NAMESPACE = 'clickguardian/v1';

	public function boot(): void {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
	}

	public function register_routes(): void {
		register_rest_route( self::NAMESPACE, '/settings', [
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_settings' ],
				'permission_callback' => [ $this, 'permission_check' ],
			],
			[
				'methods'             => WP_REST_Server::EDITABLE,
				'callback'            => [ $this, 'save_settings' ],
				'permission_callback' => [ $this, 'permission_check' ],
			],
		] );

		register_rest_route( self::NAMESPACE, '/test', [
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => [ $this, 'test_project_id' ],
			'permission_callback' => [ $this, 'permission_check' ],
			'args'                => [
				'project_id' => [
					'required' => true,
					'type'     => 'string',
				],
			],
		] );

		register_rest_route( self::NAMESPACE, '/environment', [
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => [ $this, 'get_environment' ],
			'permission_callback' => [ $this, 'permission_check' ],
		] );
	}

	public function permission_check(): bool {
		return current_user_can( 'manage_options' );
	}

	public function get_settings(): WP_REST_Response {
		return new WP_REST_Response( Clickguardian_Settings::get() );
	}

	public function save_settings( WP_REST_Request $request ): WP_REST_Response {
		$body = $request->get_json_params();
		if ( ! is_array( $body ) ) {
			$body = [];
		}
		return new WP_REST_Response( Clickguardian_Settings::update( $body ) );
	}

	public function test_project_id( WP_REST_Request $request ) {
		$project_id = trim( (string) $request->get_param( 'project_id' ) );
		if ( ! Clickguardian_Settings::is_valid_project_id( $project_id ) ) {
			return new WP_Error( 'clickguardian_invalid_project_id', __( 'Invalid project ID format.', 'clickguardian' ), [ 'status' => 400 ] );
		}

		$payload = [
			'tid'     => $project_id,
			'sid'     => 'wp-test-' . wp_generate_uuid4(),
			'ts'      => (int) ( microtime( true ) * 1000 ),
			'type'    => 'pageview',
			'pv'      => 0,
			'source'  => 'wp-plugin-test',
		];

		$response = wp_remote_post( CLICKGUARDIAN_INGEST_URL, [
			'timeout' => 8,
			'headers' => [ 'Content-Type' => 'application/json' ],
			'body'    => wp_json_encode( $payload ),
		] );

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'clickguardian_test_failed', $response->get_error_message(), [ 'status' => 502 ] );
		}

		$status  = (int) wp_remote_retrieve_response_code( $response );
		$body    = wp_remote_retrieve_body( $response );
		$parsed  = json_decode( $body, true );
		$success = $status >= 200 && $status < 300 && ( ! isset( $parsed['status'] ) || $parsed['status'] !== 'dropped' );

		Clickguardian_Settings::update( [
			'last_tested_at'    => time(),
			'last_test_success' => $success,
		] );

		return new WP_REST_Response( [
			'ok'        => $success,
			'status'    => $status,
			'ingest'    => $parsed,
		] );
	}

	public function get_environment(): WP_REST_Response {
		global $wp_version;
		return new WP_REST_Response( [
			'plugin_version' => CLICKGUARDIAN_VERSION,
			'variant'        => CLICKGUARDIAN_VARIANT,
			'wp_version'     => $wp_version,
			'php_version'    => PHP_VERSION,
			'dashboard_url'  => CLICKGUARDIAN_DASHBOARD_URL,
			'form_plugins'   => [
				'gravityforms' => class_exists( 'GFForms' ),
				'wpforms'      => function_exists( 'wpforms' ),
				'cf7'          => defined( 'WPCF7_VERSION' ),
			],
			'roles'          => $this->list_roles(),
		] );
	}

	private function list_roles(): array {
		if ( ! function_exists( 'wp_roles' ) ) {
			return [];
		}
		$out = [];
		foreach ( wp_roles()->roles as $slug => $role ) {
			$out[] = [ 'slug' => $slug, 'name' => $role['name'] ?? $slug ];
		}
		return $out;
	}
}
