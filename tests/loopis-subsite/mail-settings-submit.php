<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'LOOPIS_SUBSITE_DIR', dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-subsite' );

class MailSettingsTestRedirect extends RuntimeException {
    public $url;

    public function __construct( $url ) {
        $this->url = $url;
    }
}

function add_action( $hook, $callback, ...$args ) {
    $GLOBALS['mail_settings_test_actions'][ $hook ][] = $callback;
}

function add_filter( $hook, $callback, ...$args ) {}
function is_user_logged_in() { return true; }
function check_admin_referer( $action, $name ) {
    $GLOBALS['mail_settings_test_nonce_check'] = array( $action, $name );
}
function get_current_user_id() { return 42; }
function sanitize_text_field( $value ) { return $value; }
function wp_unslash( $value ) { return $value; }
function loopis_resubscribe_user( $user_id ) {
    $GLOBALS['mail_settings_test_saved'] = array( 'subscribe', $user_id );
}
function loopis_unsubscribe_user( $user_id ) {
    $GLOBALS['mail_settings_test_saved'] = array( 'unsubscribe', $user_id );
}
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function wp_safe_redirect( $url ) { throw new MailSettingsTestRedirect( $url ); }
function wp_die( $message ) { throw new RuntimeException( $message ); }

foreach ( glob( LOOPIS_SUBSITE_DIR . '/includes/filters/*.php' ) as $file ) {
    if ( in_array( basename( $file ), array( 'form-filters.php', 'privacy-filter.php' ), true ) ) {
        include_once $file;
    }
}

if (
    2 !== count( $GLOBALS['mail_settings_test_actions']['template_redirect'] )
    || 'loopis_handle_mail_settings_submission' !== $GLOBALS['mail_settings_test_actions']['template_redirect'][0]
) {
    throw new RuntimeException( 'The submission hook must be registered once, before the privacy hook.' );
}

$handler = $GLOBALS['mail_settings_test_actions']['template_redirect'][0];
$GLOBALS['mail_settings_test_saved'] = null;
$_SERVER['REQUEST_METHOD'] = 'GET';
$_POST = array();
$handler();

if ( null !== $GLOBALS['mail_settings_test_saved'] ) {
    throw new RuntimeException( 'A regular page request must not save mail settings.' );
}

$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = array(
    'action' => 'loopis_save_mail_settings',
    'tips'   => 'yes',
);

try {
    $handler();
    throw new RuntimeException( 'Expected a redirect after saving mail settings.' );
} catch ( MailSettingsTestRedirect $redirect ) {
    if ( 'https://example.test/activity/?view=settings-subsite&saved=1' !== $redirect->url ) {
        throw new RuntimeException( 'The form must return to the mail settings page.' );
    }
}

if ( array( 'subscribe', 42 ) !== $GLOBALS['mail_settings_test_saved'] ) {
    throw new RuntimeException( 'The current user mail preference must be saved.' );
}

if ( array( 'loopis_mail_settings', 'loopis_mail_settings_nonce' ) !== $GLOBALS['mail_settings_test_nonce_check'] ) {
    throw new RuntimeException( 'The mail settings nonce must be verified.' );
}

echo "Mail settings submission test passed.\n";
