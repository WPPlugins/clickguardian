<?php
/**
 * Top-level bootstrap. Wires subsystems on plugins_loaded.
 *
 * @package ClickGuardian
 */

defined( 'ABSPATH' ) || exit;

class Clickguardian_Plugin {

	private static ?Clickguardian_Plugin $instance = null;

	public static function instance(): Clickguardian_Plugin {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function boot(): void {
		// Translations: WordPress 4.6+ auto-loads by plugin slug for
		// wp.org-hosted plugins, so no load_plugin_textdomain() call.
		( new Clickguardian_Tracker() )->boot();
		( new Clickguardian_Forms() )->boot();

		if ( is_admin() ) {
			( new Clickguardian_Admin() )->boot();
		}

		( new Clickguardian_Rest() )->boot();

		if ( file_exists( CLICKGUARDIAN_DIR . 'includes/class-clickguardian-updater.php' ) ) {
			require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-updater.php';
			if ( class_exists( 'Clickguardian_Updater' ) ) {
				( new Clickguardian_Updater() )->boot();
			}
		}
		if ( file_exists( CLICKGUARDIAN_DIR . 'includes/class-clickguardian-license.php' ) ) {
			require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-license.php';
			if ( class_exists( 'Clickguardian_License' ) ) {
				( new Clickguardian_License() )->boot();
			}
		}
	}
}
