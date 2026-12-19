<?php
/**
 * Actions handling frontend form submissions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'template_redirect', 'loopis_handle_mail_settings_submission' );


/**
 * Handle mail settings submission for the current user.
 *
 * @return void
 */
function loopis_handle_mail_settings_submission() {
    if (
        ! isset( $_SERVER['REQUEST_METHOD'], $_POST['action'] )
        || 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] )
        || 'loopis_save_mail_settings' !== $_POST['action']
    ) {
        return;
    }

    if ( ! is_user_logged_in() ) {
        wp_die( 'You must be logged in.' );
    }

    check_admin_referer( 'loopis_mail_settings', 'loopis_mail_settings_nonce' );

    $user_id = get_current_user_id();

    if ( isset( $_POST['tips'] ) && 'yes' === sanitize_text_field( wp_unslash( $_POST['tips'] ) ) ) {
        loopis_resubscribe_user( $user_id );
    } else {
        loopis_unsubscribe_user( $user_id );
    }

    // Return to the settings view on this site.
    wp_safe_redirect( home_url( '/activity/?view=settings-subsite&saved=1' ) );
    exit;
}
