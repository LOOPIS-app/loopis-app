<?php
/**
 * Reset area selections for pending users.
 */

if (!defined('ABSPATH')) {
    exit;
}

function loopis_reset_pending_primary_blog() {
    if (
        !isset($_SERVER['REQUEST_METHOD'], $_POST['loopis_reset_primary_blog']) ||
        $_SERVER['REQUEST_METHOD'] !== 'POST'
    ) {
        return;
    }

    if (!current_user_can('manage_options')) {
        wp_die('You are not allowed to reset area selections.');
    }

    check_admin_referer('loopis_reset_primary_blog');

    $pending_users = get_users([
        'role'    => 'member_pending',
        'blog_id' => get_current_blog_id(),
        'fields'  => 'ID',
    ]);

    $reset_count = 0;
    $failed_count = 0;
    foreach ($pending_users as $user_id) {
        if (!metadata_exists('user', $user_id, 'primary_blog')) {
            continue;
        }

        if (delete_user_meta($user_id, 'primary_blog')) {
            $reset_count++;
        } elseif (metadata_exists('user', $user_id, 'primary_blog')) {
            $failed_count++;
            error_log('Could not reset primary_blog for pending user ID ' . $user_id);
        }
    }

    return [
        'reset' => $reset_count,
        'failed' => $failed_count,
    ];
}
