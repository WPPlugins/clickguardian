<?php
/**
 * Plugin Name:       ClickGuardian — Click Fraud Protection
 * Plugin URI:        https://clickguardian.ai/integrations
 * Description:       Detect and block click fraud on your PPC campaigns. Paste your Project ID to start protecting your ad spend.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Tested up to:      7.0
 * Requires PHP:      7.4
 * Author:            ClickGuardian
 * Author URI:        https://clickguardian.ai
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       clickguardian
 * Domain Path:       /languages
 *
 * @package ClickGuardian
 */
defined( 'ABSPATH' ) || exit;

define( 'CLICKGUARDIAN_VERSION', '1.0.0' );
define( 'CLICKGUARDIAN_FILE', __FILE__ );
define( 'CLICKGUARDIAN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CLICKGUARDIAN_URL', plugin_dir_url( __FILE__ ) );
define( 'CLICKGUARDIAN_SLUG', 'clickguardian' );
define( 'CLICKGUARDIAN_CDN_URL', 'https://cdn.clickguardian.ai/v1/track.js' );
define( 'CLICKGUARDIAN_INGEST_URL', 'https://ingest.clickguardian.ai/v1/ingest' );
define( 'CLICKGUARDIAN_DASHBOARD_URL', 'https://app.clickguardian.ai' );
define( 'CLICKGUARDIAN_VARIANT', 'wp-org' );

require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-settings.php';
require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-tracker.php';
require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-forms.php';
require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-admin.php';
require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-rest.php';
require_once CLICKGUARDIAN_DIR . 'includes/class-clickguardian-plugin.php';

register_activation_hook( __FILE__, [ 'Clickguardian_Settings', 'on_activate' ] );
register_uninstall_hook( __FILE__, [ 'Clickguardian_Settings', 'on_uninstall' ] );

add_action( 'plugins_loaded', static function () {
	Clickguardian_Plugin::instance()->boot();
} );
