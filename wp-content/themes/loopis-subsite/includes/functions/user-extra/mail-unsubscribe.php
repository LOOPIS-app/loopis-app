<?php
/**
 * Handle unsubscribe links before the page is rendered.
 */

function loopis_unsubscribe_link_data() {
    $user_id = $_GET['uid'] ?? $_POST['uid'] ?? '';
    $token = $_GET['token'] ?? $_POST['token'] ?? '';

    if ( ! is_scalar( $user_id ) || ! is_string( $token ) ) {
        wp_die( 'This link is invalid.', '', array( 'response' => 400 ) );
    }

    $user_id = absint( $user_id );
    $token = sanitize_text_field( wp_unslash( $token ) );

    if ( ! $user_id || ! $token || ! hash_equals( loopis_unsubscribe_token( $user_id ), $token ) ) {
        wp_die( 'This link is invalid.', '', array( 'response' => 400 ) );
    }

    return array( $user_id, $token );
}

function loopis_handle_unsubscribe_submission() {
    if ( ! loopis_is_unsubscribe_page() || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
        return;
    }

    list( $user_id, $token ) = loopis_unsubscribe_link_data();
    $nonce = $_POST['_wpnonce'] ?? '';

    if ( ! is_string( $nonce ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'loopis_unsubscribe_' . $user_id ) ) {
        wp_die( 'The unsubscribe request could not be verified.', '', array( 'response' => 403 ) );
    }

    if ( ! get_userdata( $user_id ) ) {
        wp_die( 'This link is invalid.', '', array( 'response' => 400 ) );
    }

    if ( ! loopis_unsubscribe_user( $user_id ) ) {
        wp_die( 'Could not update your mail settings. Please try again.', '', array( 'response' => 500 ) );
    }

    wp_safe_redirect( add_query_arg(
        array(
            'uid' => $user_id,
            'token' => $token,
            'mail_unsubscribed' => '1',
        ),
        get_permalink( get_queried_object_id() )
    ) );
    exit;
}
