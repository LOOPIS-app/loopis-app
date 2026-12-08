<?php
/**
* Plugin Name:  LOOPIS Mailer
* Plugin URI:   https://github.com/LOOPIS-app/loopis-mailer
* Description:  Plugin for configuring mail and mail templates in LOOPIS.app
* Version:      0.02
* Author:       The Develoopers
* Author URI:   https://loopis.org
* License:      GPL-3.0-or-later
* License URI:  https://www.gnu.org/licenses/gpl-3.0.html
* Text Domain:  loopis-mailer
*/

/*
 * Copyright (C) 2026 LOOPIS
 * 
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

// Prevent direct access
if (!defined('ABSPATH')) { 
    exit; 
}

// Define plugin version
define('LOOPIS_MAILER_VERSION', '0.02');
// Define paths
define('LOOPIS_MAILER_DIR', plugin_dir_path(__FILE__));     // Server-side path to /wp-content/plugins/loopis-config/
define('LOOPIS_MAILER_URI', plugin_dir_url(__FILE__));      // Client-side path to https://site.com/wp-content/plugins/loopis-config/
// Fetches the mailing 
function loopis_get_mail(){
    $absolute_path = LOOPIS_MAILER_DIR . '/includes/functions';
    if (is_dir($absolute_path)) {
        foreach (glob($absolute_path . '/*.php') as $file) {
            include_once $file;
        }
    } else {
        error_log("LOOPIS mailer failed to include folder: {$folder_name} ({$base_theme_dir})");
    }
    //Templates
    include_once  LOOPIS_MAILER_DIR . '/includes/templates/loopis-mail-footer.php';
    include_once  LOOPIS_MAILER_DIR . '/includes/templates/loopis-mail-template.php';
    include_once  LOOPIS_MAILER_DIR . '/includes/templates/loopis-mail-headers.php';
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
    loopis_update_setting( 'unsubscribed_mail_ids', $unsubscribed_ids);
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
