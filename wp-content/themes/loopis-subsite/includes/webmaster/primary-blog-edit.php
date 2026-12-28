<?php
/**
 * Handle primary blog changes from profile pages.
 * 
 * Created by CoPilot (promted by JH)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function loopis_handle_primary_blog_edit() {
    if ( ! isset( $_POST['user_id'], $_POST['loopis_primary_blog'], $_POST['loopis_primary_blog_nonce'] )
        || ! is_string( $_POST['user_id'] ) || ! ctype_digit( $_POST['user_id'] ) ) {
        wp_die( 'Ogiltig förfrågan.' );
    }

    $user_id = (int) $_POST['user_id'];
    if ( $user_id < 1 || ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_user', $user_id ) ) {
        wp_die( 'Du har inte behörighet att ändra användaren.' );
    }
    if ( ! is_string( $_POST['loopis_primary_blog_nonce'] )
        || ! wp_verify_nonce( wp_unslash( $_POST['loopis_primary_blog_nonce'] ), 'loopis_primary_blog_' . $user_id ) ) {
        wp_die( 'Säkerhetskontrollen misslyckades.' );
    }

    $requested = wp_unslash( $_POST['loopis_primary_blog'] );
    if ( ! is_string( $requested ) || ( '' !== $requested && '1' !== $requested
        && ( ! ctype_digit( $requested ) || (int) $requested < 2 || (string) (int) $requested !== $requested ) ) ) {
        wp_die( 'Ogiltigt område.' );
    }
    if ( '' !== $requested && '1' !== $requested ) {
        $site = get_site( (int) $requested );
        if ( ! $site || (int) $site->network_id !== (int) get_current_network_id()
            || $site->archived || $site->spam || $site->deleted
            || ! is_user_member_of_blog( $user_id, (int) $requested ) ) {
            wp_die( 'Ogiltigt område.' );
        }
    }

    $current = (string) get_user_meta( $user_id, 'primary_blog', true );
    if ( $requested !== $current ) {
        $value = '' === $requested ? '' : (int) $requested;
        if ( false === update_user_meta( $user_id, 'primary_blog', $value ) ) {
            wp_die( 'Kunde inte spara området.' );
        }
    }

    wp_safe_redirect( wp_get_referer() ?: get_author_posts_url( $user_id ) );
    exit;
}
add_action( 'admin_post_loopis_primary_blog_edit', 'loopis_handle_primary_blog_edit' );
