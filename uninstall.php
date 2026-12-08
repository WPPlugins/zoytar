<?php
/* Deleting the plugin removes the one setting it keeps: your Zoytar site's address. */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'zoytar_site' );
