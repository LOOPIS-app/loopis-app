<?php
/**
 * Filters for non-admin users.
 * 
 * Always included in functions.php
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Disable admin bar for non-admin users
 */
if ( ! current_user_can('manage_options') ) {
    add_filter( 'show_admin_bar', '__return_false' );
}


/**
 * Disable wp-admin for non-admin users
 */
add_action( 'admin_init', function() {
    if ( is_admin() && !current_user_can('manage_options') && !wp_doing_ajax() ) {
        wp_redirect( home_url() );
        exit;
    }
} );
