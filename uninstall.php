<?php
/**
 * Removes plugin options when the plugin is deleted from the Plugins screen.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$cf_email_options = array(
	'cf_email_account_id',
	'cf_email_api_token',
	'cf_email_from_address',
	'cf_email_from_name',
	'cf_email_reply_to',
	'cf_email_reply_to_override',
	'cf_email_copy_enabled',
	'cf_email_copy_addresses',
	'cf_email_copy_method',
	'cf_email_copy_scope',
	'cf_email_copy_exclude_plugins',
	'cf_email_debug_mode',
	'cf_email_debug_email',
	'cf_email_last_error',
);

foreach ( $cf_email_options as $cf_email_option ) {
	delete_option( $cf_email_option );
}
