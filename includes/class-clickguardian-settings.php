<?php
/**
 * Settings storage, defaults, sanitization.
 *
 * @package ClickGuardian
 */

defined( 'ABSPATH' ) || exit;

class Clickguardian_Settings {

	const OPTION_KEY = 'clickguardian_settings';
	const PROJECT_ID_REGEX = '/^proj_[a-zA-Z0-9]{8,16}$/';

	public static function defaults(): array {
		return [
			'project_id'        => '',
			'enabled'           => true,
			'region'            => 'auto',
			'debug'             => false,
			// Beta, and off unless the site owner turns it on. It was on by
			// default in 1.0.0; a site that already saved its settings keeps
			// whatever it saved, because on_activate() stores the full set.
			'lead_detection'    => false,
			'features'          => [
				'mouse'     => true,
				'keyboard'  => true,
				'forms'     => true,
				'technical' => true,
			],
			'exclude_admins'    => true,
			'excluded_roles'    => [],
			'excluded_paths'    => [],
			'forms'             => [
				'gravityforms' => true,
				'wpforms'      => true,
				'cf7'          => true,
			],
			'last_tested_at'    => 0,
			'last_test_success' => false,
		];
	}

	public static function get(): array {
		$stored = get_option( self::OPTION_KEY, [] );
		return is_array( $stored ) ? array_replace_recursive( self::defaults(), $stored ) : self::defaults();
	}

	public static function update( array $patch ): array {
		$merged    = array_replace_recursive( self::get(), $patch );
		$sanitized = self::sanitize( $merged );
		update_option( self::OPTION_KEY, $sanitized, false );
		return $sanitized;
	}

	public static function sanitize( array $input ): array {
		$defaults = self::defaults();

		$project_id = isset( $input['project_id'] ) ? trim( (string) $input['project_id'] ) : '';
		if ( $project_id !== '' && ! preg_match( self::PROJECT_ID_REGEX, $project_id ) ) {
			$project_id = '';
		}

		$region = isset( $input['region'] ) ? (string) $input['region'] : 'auto';
		if ( ! in_array( $region, [ 'auto', 'eu', 'us', 'global' ], true ) ) {
			$region = 'auto';
		}

		$excluded_roles = isset( $input['excluded_roles'] ) && is_array( $input['excluded_roles'] )
			? array_values( array_filter( array_map( 'sanitize_key', $input['excluded_roles'] ) ) )
			: [];

		$excluded_paths = isset( $input['excluded_paths'] ) && is_array( $input['excluded_paths'] )
			? array_values( array_filter( array_map( static fn( $p ) => trim( sanitize_text_field( (string) $p ) ), $input['excluded_paths'] ) ) )
			: [];

		$features_in = isset( $input['features'] ) && is_array( $input['features'] ) ? $input['features'] : [];
		$features    = [];
		foreach ( $defaults['features'] as $key => $default ) {
			$features[ $key ] = isset( $features_in[ $key ] ) ? (bool) $features_in[ $key ] : $default;
		}

		$forms_in = isset( $input['forms'] ) && is_array( $input['forms'] ) ? $input['forms'] : [];
		$forms    = [];
		foreach ( $defaults['forms'] as $key => $default ) {
			$forms[ $key ] = isset( $forms_in[ $key ] ) ? (bool) $forms_in[ $key ] : $default;
		}

		return [
			'project_id'        => $project_id,
			'enabled'           => ! empty( $input['enabled'] ),
			'region'            => $region,
			'debug'             => ! empty( $input['debug'] ),
			'lead_detection'    => ! empty( $input['lead_detection'] ),
			'features'          => $features,
			'exclude_admins'    => ! empty( $input['exclude_admins'] ),
			'excluded_roles'    => $excluded_roles,
			'excluded_paths'    => $excluded_paths,
			'forms'             => $forms,
			'last_tested_at'    => isset( $input['last_tested_at'] ) ? (int) $input['last_tested_at'] : 0,
			'last_test_success' => ! empty( $input['last_test_success'] ),
		];
	}

	public static function is_valid_project_id( string $id ): bool {
		return (bool) preg_match( self::PROJECT_ID_REGEX, $id );
	}

	public static function on_activate(): void {
		if ( get_option( self::OPTION_KEY, null ) === null ) {
			update_option( self::OPTION_KEY, self::defaults(), false );
		}
	}

	public static function on_uninstall(): void {
		delete_option( self::OPTION_KEY );
	}
}
