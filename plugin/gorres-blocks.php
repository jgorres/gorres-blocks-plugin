<?php
/**
 * Plugin Name:       Gorres Blocks
 * Plugin URI:        https://github.com/jgorres/gorres-blocks-plugin
 * Description:       A collection of lightweight blocks for the block editor that can be enabled individually.
 * Version:           1.4.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            Jörn Gorres
 * Author URI:        https://joern.gorres.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gorres-blocks
 * Domain Path:       /languages
 *
 * @package Gorres_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin constants.
 *
 * JGOR_GBLK_VERSION must be kept in sync with the "Version" header above on
 * every release. The block assets take their cache-busting version from the
 * "version" field of each block.json, which has to be raised as well.
 */
define( 'JGOR_GBLK_VERSION', '1.4.0' );
define( 'JGOR_GBLK_MIN_PHP', '8.1' );
define( 'JGOR_GBLK_FILE', __FILE__ );
define( 'JGOR_GBLK_PATH', plugin_dir_path( __FILE__ ) );
define( 'JGOR_GBLK_URL', plugin_dir_url( __FILE__ ) );

/**
 * Includes the module files from includes/.
 *
 * Add new modules here; every file covers exactly one area of responsibility.
 * The file_exists() check keeps a partial deployment from fataling the site.
 *
 * @return void
 */
function jgor_gblk_includes() {
	$files = array(
		'blocks.php',
		'admin.php',
		'class-jgor-gblk-review-notice.php',
	);

	foreach ( $files as $file ) {
		$path = JGOR_GBLK_PATH . 'includes/' . $file;
		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}
}
jgor_gblk_includes();

/*
 * Review notice (shared module): asks administrators for a review on
 * WordPress.org once the plugin has been active for 14 days. Shown on the
 * dashboard, the plugin list and the plugin's own settings screen only.
 * JGOR_GBLK_SETTINGS_PAGE comes from includes/admin.php; without that file
 * there is no settings screen and the notice is not set up either.
 */
if ( class_exists( 'JGOR_GBLK_Review_Notice' ) && defined( 'JGOR_GBLK_SETTINGS_PAGE' ) ) {
	JGOR_GBLK_Review_Notice::init(
		array(
			'name'    => 'Gorres Blocks',
			'screens' => array( 'settings_page_' . JGOR_GBLK_SETTINGS_PAGE ),
		)
	);
}

/**
 * Runs on plugin activation.
 *
 * WordPress already honours the "Requires PHP" header, the explicit check is a
 * second layer for installations that bypass the plugin screen (WP-CLI, code).
 * After that the installation timestamp of the review notice is stored; an
 * existing timestamp is kept, so reactivating does not restart its waiting
 * period.
 *
 * @return void
 */
function jgor_gblk_activate() {
	if ( version_compare( PHP_VERSION, JGOR_GBLK_MIN_PHP, '<' ) ) {
		deactivate_plugins( plugin_basename( __FILE__ ) );
		wp_die(
			esc_html(
				sprintf(
					/* translators: %s: required PHP version */
					__( 'This plugin requires PHP %s or newer.', 'gorres-blocks' ),
					JGOR_GBLK_MIN_PHP
				)
			),
			esc_html__( 'Plugin activation stopped', 'gorres-blocks' ),
			array( 'back_link' => true )
		);
	}

	if ( class_exists( 'JGOR_GBLK_Review_Notice' ) ) {
		JGOR_GBLK_Review_Notice::activate();
	}
}
register_activation_hook( __FILE__, 'jgor_gblk_activate' );
