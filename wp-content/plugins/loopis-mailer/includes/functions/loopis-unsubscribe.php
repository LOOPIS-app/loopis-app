<?php
/**
 * Mail subscription helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function loopis_unsubscribe_token( int $user_id ): string {
    return hash_hmac(
        'sha256',
        'unsubscribe:' . $user_id,
        wp_salt( 'auth' )
    );
}

function loopis_unsubscribe_user(int $user_id){
    if ( ! get_userdata( $user_id ) ) {
        return false;
    }
    $unsubscribed_ids = loopis_get_setting( 'unsubscribed_mail_ids', [] );

    if ( ! is_array( $unsubscribed_ids ) ) {
        $unsubscribed_ids = [];
    }
    $unsubscribed_ids[] = $user_id;
    $unsubscribed_ids = array_values( array_unique( array_map( 'absint', $unsubscribed_ids ) ) );
    require_once LOOPIS_SUBSITE_DIR . '/includes/functions/admin-extra/update-setting.php';
    return (bool) loopis_update_setting( 'unsubscribed_mail_ids', $unsubscribed_ids);
}

function loopis_resubscribe_user( int $user_id ): void {
    $unsubscribed_ids =  loopis_get_setting( 'unsubscribed_mail_ids', [] );

    if ( ! is_array( $unsubscribed_ids ) ) {
        return;
    }
    $unsubscribed_ids = array_values(
        array_filter(
            array_map( 'absint', $unsubscribed_ids ),
            static fn( $id ) => $id !== $user_id
        )
    );
    require_once LOOPIS_SUBSITE_DIR . '/includes/functions/admin-extra/update-setting.php';
    loopis_update_setting( 'unsubscribed_mail_ids', $unsubscribed_ids);
}
