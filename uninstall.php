<?php
/**
 * Removes everything this plugin stores.
 *
 * That is the per-user preference, the GitHub rate-limit note, and the update
 * checker's saved state, temporary error list and scheduled check.
 *
 * @package DisableOtherPluginNotices
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_metadata( 'user', 0, 'dopn_group_notices', '', true );

delete_site_option( 'external_updates-disable-other-plugin-notices' );
delete_site_transient( 'dopn_github_limit' );
delete_site_transient( 'puc_manual_check_errors-disable-other-plugin-notices' );
wp_clear_scheduled_hook( 'puc_cron_check_updates-disable-other-plugin-notices' );
