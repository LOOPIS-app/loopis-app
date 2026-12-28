<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'LOOPIS_MAINSITE_DIR', dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-mainsite' );

class PrimaryBlogTestDenied extends RuntimeException {}
class PrimaryBlogTestRedirect extends RuntimeException {}

$GLOBALS['primary_blog_test_value'] = '';
$GLOBALS['primary_blog_test_allowed'] = true;
$GLOBALS['primary_blog_test_fail_update'] = false;
$GLOBALS['primary_blog_test_updates'] = array();
$GLOBALS['primary_blog_test_sites'] = array(
    2 => (object) array( 'blog_id' => 2, 'network_id' => 7, 'archived' => 0, 'spam' => 0, 'deleted' => 0 ),
    3 => (object) array( 'blog_id' => 3, 'network_id' => 7, 'archived' => 0, 'spam' => 0, 'deleted' => 0 ),
    4 => (object) array( 'blog_id' => 4, 'network_id' => 7, 'archived' => 1, 'spam' => 0, 'deleted' => 0 ),
    5 => (object) array( 'blog_id' => 5, 'network_id' => 8, 'archived' => 0, 'spam' => 0, 'deleted' => 0 ),
    6 => (object) array( 'blog_id' => 6, 'network_id' => 7, 'archived' => 0, 'spam' => 0, 'deleted' => 0 ),
);

function add_action( $hook, $callback ) { $GLOBALS['primary_blog_test_hook'] = array( $hook, $callback ); }
function get_user_meta( $user_id, $key, $single ) { return $GLOBALS['primary_blog_test_value']; }
function current_user_can( $capability, $user_id = null ) {
    return $GLOBALS['primary_blog_test_allowed']
        && ( 'manage_options' === $capability || ( 'edit_user' === $capability && 42 === $user_id ) );
}
function get_current_network_id() { return 7; }
function get_sites( $args ) {
    $GLOBALS['primary_blog_test_query'] = $args;
    return array( $GLOBALS['primary_blog_test_sites'][2], $GLOBALS['primary_blog_test_sites'][3], $GLOBALS['primary_blog_test_sites'][6] );
}
function get_site( $site_id ) { return $GLOBALS['primary_blog_test_sites'][ $site_id ] ?? null; }
function is_user_member_of_blog( $user_id, $site_id ) { return 42 === $user_id && in_array( $site_id, array( 2, 6 ), true ); }
function get_blog_option( $site_id, $key ) { return array( 2 => 'North & East', 3 => 'South', 6 => 'West' )[ $site_id ]; }
function wp_unslash( $value ) { return $value; }
function wp_verify_nonce( $nonce, $action ) { return 'valid' === $nonce && 'loopis_primary_blog_42' === $action; }
function wp_die( $message ) { throw new PrimaryBlogTestDenied( $message ); }
function update_user_meta( $user_id, $key, $value ) {
    $GLOBALS['primary_blog_test_updates'][] = array( $user_id, $key, $value );
    if ( $GLOBALS['primary_blog_test_fail_update'] ) {
        return false;
    }
    $GLOBALS['primary_blog_test_value'] = (string) $value;
    return true;
}
function wp_get_referer() { return 'https://example.test/author/profile/'; }
function wp_safe_redirect( $url ) { throw new PrimaryBlogTestRedirect( $url ); }
function get_author_posts_url( $user_id ) { return 'https://example.test/author/profile/'; }
function admin_url( $path ) { return 'https://example.test/wp-admin/' . $path; }
function selected( $actual, $expected ) {
    if ( (string) $actual === (string) $expected ) {
        echo 'selected="selected"';
    }
}
function esc_html( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $value ) { return esc_html( $value ); }
function esc_url( $value ) { return esc_html( $value ); }
function wp_nonce_field( $action, $name ) { echo '<input name="' . esc_attr( $name ) . '" value="valid">'; }
function render_primary_blog_editor() {
    $user_id = 42;
    ob_start();
    try {
        include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-primary-blog-edit.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}
function assert_contains_primary_blog( $needle, $haystack ) {
    if ( strpos( $haystack, $needle ) === false ) {
        throw new RuntimeException( 'Missing output: ' . $needle );
    }
}
function submit_primary_blog() {
    try {
        loopis_handle_primary_blog_edit();
        throw new RuntimeException( 'Expected a redirect.' );
    } catch ( PrimaryBlogTestRedirect $redirect ) {
        if ( 'https://example.test/author/profile/' !== $redirect->getMessage() ) {
            throw new RuntimeException( 'The profile redirect was incorrect.' );
        }
    }
}
function reject_primary_blog( $message ) {
    try {
        loopis_handle_primary_blog_edit();
        throw new RuntimeException( 'Expected a rejected request.' );
    } catch ( PrimaryBlogTestDenied $denied ) {
        if ( $message !== $denied->getMessage() ) {
            throw new RuntimeException( 'Unexpected error: ' . $denied->getMessage() );
        }
    }
}

require dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-subsite/includes/webmaster/primary-blog-edit.php';
if ( $GLOBALS['primary_blog_test_hook'] !== array( 'admin_post_loopis_primary_blog_edit', 'loopis_handle_primary_blog_edit' ) ) {
    throw new RuntimeException( 'The submission handler was not registered.' );
}
$output = render_primary_blog_editor();
assert_contains_primary_blog( '<option value="" selected="selected">Ej valt (empty)</option>', $output );
assert_contains_primary_blog( '<option value="1" >Väntar... (1)</option>', $output );
assert_contains_primary_blog( '>North &amp; East (2)</option>', $output );
assert_contains_primary_blog( '>West (6)</option>', $output );
if ( strpos( $output, 'South' ) !== false ) {
    throw new RuntimeException( 'Sites where the profile user is not a member must not be selectable.' );
}
assert_contains_primary_blog( 'action="https://example.test/wp-admin/admin-post.php"', $output );
assert_contains_primary_blog( 'onchange="this.form.submit()"', $output );
if ( strpos( $output, '<button' ) !== false ) {
    throw new RuntimeException( 'Changing the dropdown should not require a save button.' );
}
if ( $GLOBALS['primary_blog_test_query'] !== array(
    'network_id' => 7, 'archived' => 0, 'spam' => 0, 'deleted' => 0,
    'site__not_in' => array( 1 ), 'number' => 0,
) ) {
    throw new RuntimeException( 'The selector must query all active sites in the current network.' );
}

$_POST = array( 'user_id' => '42', 'loopis_primary_blog' => '2', 'loopis_primary_blog_nonce' => 'valid' );
submit_primary_blog();
assert_contains_primary_blog( '<option value="2" selected="selected">North &amp; East (2)</option>', render_primary_blog_editor() );
if ( end( $GLOBALS['primary_blog_test_updates'] ) !== array( 42, 'primary_blog', 2 ) ) {
    throw new RuntimeException( 'The selected site was not saved for the profile user.' );
}
foreach ( array( '1' => 1, '' => '' ) as $submitted => $expected ) {
    $_POST['loopis_primary_blog'] = (string) $submitted;
    submit_primary_blog();
    if ( end( $GLOBALS['primary_blog_test_updates'] ) !== array( 42, 'primary_blog', $expected ) ) {
        throw new RuntimeException( 'The pending or empty selection was not saved.' );
    }
}
$update_count = count( $GLOBALS['primary_blog_test_updates'] );
submit_primary_blog();
if ( count( $GLOBALS['primary_blog_test_updates'] ) !== $update_count ) {
    throw new RuntimeException( 'An unchanged selection must not cause an update.' );
}
foreach ( array( '0', '02', '3', '4', '5', '99', array( '2' ) ) as $invalid ) {
    $_POST['loopis_primary_blog'] = $invalid;
    reject_primary_blog( 'Ogiltigt område.' );
}
$_POST['loopis_primary_blog'] = '2';
$_POST['loopis_primary_blog_nonce'] = 'invalid';
reject_primary_blog( 'Säkerhetskontrollen misslyckades.' );
$_POST['loopis_primary_blog_nonce'] = 'valid';
$GLOBALS['primary_blog_test_allowed'] = false;
reject_primary_blog( 'Du har inte behörighet att ändra användaren.' );
if ( '' !== render_primary_blog_editor() || count( $GLOBALS['primary_blog_test_updates'] ) !== $update_count ) {
    throw new RuntimeException( 'Unauthorized users must not edit or save the primary blog.' );
}
$GLOBALS['primary_blog_test_allowed'] = true;
$GLOBALS['primary_blog_test_fail_update'] = true;
reject_primary_blog( 'Kunde inte spara området.' );
$GLOBALS['primary_blog_test_value'] = '99';
assert_contains_primary_blog( 'Ej tillgängligt (ID 99)', render_primary_blog_editor() );
$GLOBALS['primary_blog_test_value'] = '3';
assert_contains_primary_blog( 'value="3" selected disabled>Ej tillgängligt (ID 3)', render_primary_blog_editor() );

echo "Primary blog editor test passed.\n";
