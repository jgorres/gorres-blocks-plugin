<?php
/**
 * Uninstall: removes every piece of data created by the plugin.
 *
 * Only executed when the plugin is deleted from the admin screen. Block content
 * lives in the posts themselves and is deliberately left untouched. Removed
 * are the plugin options and the data of the review notice (installation
 * timestamp per site, per-user decisions). On multisite every site of the
 * network is cleaned.
 *
 * @package Gorres_Blocks
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/*
 * The review notice class knows its own option and user meta keys; the
 * file_exists() check keeps a partial deployment from fataling the uninstall.
 */
$jgor_gblk_review_notice_file = __DIR__ . '/includes/class-jgor-gblk-review-notice.php';
if ( file_exists( $jgor_gblk_review_notice_file ) ) {
	require_once $jgor_gblk_review_notice_file;
}

/**
 * Removes the data of the current site.
 *
 * Called once on single sites and once per site inside the switch_to_blog()
 * loop on multisite.
 *
 * Every option key starts with jgor_gblk_ and is listed here explicitly.
 * jgor_gblk_disabled_blocks holds the folder names of the blocks switched
 * off in the settings screen.
 *
 * @return void
 */
function jgor_gblk_uninstall_site() {
	$options = array(
		'jgor_gblk_disabled_blocks',
	);

	foreach ( $options as $option ) {
		delete_option( $option );
		delete_site_option( $option );
	}

	if ( class_exists( 'JGOR_GBLK_Review_Notice' ) ) {
		JGOR_GBLK_Review_Notice::uninstall();
	}
}

if ( is_multisite() ) {
	// 'number' => 0 lifts the default limit of 100 sites.
	$jgor_gblk_sites = get_sites(
		array(
			'fields'     => 'ids',
			'number'     => 0,
			'network_id' => get_current_network_id(),
		)
	);

	foreach ( $jgor_gblk_sites as $jgor_gblk_site_id ) {
		switch_to_blog( (int) $jgor_gblk_site_id );
		jgor_gblk_uninstall_site();
		restore_current_blog();
	}
} else {
	jgor_gblk_uninstall_site();
}
