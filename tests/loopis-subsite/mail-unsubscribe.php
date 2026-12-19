<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'LOOPIS_SUBSITE_DIR', dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-subsite' );

class UnsubscribeTestRedirect extends RuntimeException {
    public $url;

    public function __construct( $url ) {
        $this->url = $url;
    }
}

class UnsubscribeTestDatabase {
    public $prefix = 'wp_2_';
    public $result = 1;
    public $updates = array();

    public function prepare( $query, ...$args ) { return $query; }
    public function get_var( $query ) { return 1; }
    public function update( $table, $values, $where ) {
        $this->updates[] = array( $table, $values, $where );
        return $this->result;
    }
}

function plugin_dir_path( $file ) { return dirname( $file ) . '/'; }
function plugin_dir_url( $file ) { return 'https://example.test/plugin/'; }
function add_action( $hook, $callback, ...$args ) { $GLOBALS['unsubscribe_test_hooks'][ $hook ][] = $callback; }
function is_page() { return true; }
function get_queried_object() {
    return (object) array( 'post_name' => $GLOBALS['unsubscribe_test_page'], 'post_parent' => $GLOBALS['unsubscribe_test_parent'] );
}
function get_queried_object_id() { return 5; }
function get_permalink( $id = null ) { return 'https://example.test/link/'; }
function get_blog_details() { return (object) array( 'blogname' => 'Test area' ); }
function home_url( $path ) { return 'https://example.test' . $path; }
function get_header() { throw new RuntimeException( 'header-rendered' ); }
function absint( $value ) { return abs( (int) $value ); }
function sanitize_text_field( $value ) { return $value; }
function wp_unslash( $value ) { return $value; }
function wp_salt( $scheme ) { return 'test-only-salt'; }
function wp_verify_nonce( $nonce, $action ) {
    return 'valid-nonce' === $nonce && in_array( $action, array( 'loopis_unsubscribe_42', 'loopis_unsubscribe_43' ), true );
}
function get_userdata( $user_id ) { return 42 === $user_id ? (object) array( 'ID' => 42 ) : false; }
function loopis_get_setting( $key, $default ) {
    return 'area_privacy' === $key ? true : array();
}
function maybe_serialize( $value ) { return serialize( $value ); }
function is_wp_error( $value ) { return false; }
function wp_die( $message, $title = '', $args = array() ) { throw new RuntimeException( $message, $args['response'] ); }
function wp_safe_redirect( $url ) { throw new UnsubscribeTestRedirect( $url ); }
function add_query_arg( $args, $url ) { return $url . '?' . http_build_query( $args ); }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function current_user_can( $capability ) { return false; }
function is_user_logged_in() { return $GLOBALS['unsubscribe_test_logged_in']; }
function wp_login_url() { return 'https://example.test/login/'; }
function wp_get_current_user() { return (object) array( 'ID' => 99 ); }
function is_user_member_of_blog( $user_id, $site_id ) { return false; }
function get_current_blog_id() { return 2; }
function get_home_url( $site_id, $path ) { return 'https://example.test/main/'; }

$GLOBALS['wpdb'] = new UnsubscribeTestDatabase();
$GLOBALS['unsubscribe_test_page'] = 'link';
$GLOBALS['unsubscribe_test_parent'] = 0;
$GLOBALS['unsubscribe_test_logged_in'] = false;

require dirname( __DIR__, 2 ) . '/wp-content/plugins/loopis-mailer/loopis-mailer.php';
foreach ( array( 'loopis_unsubscribe_token', 'loopis_unsubscribe_user', 'loopis_resubscribe_user' ) as $function ) {
    if ( ! function_exists( $function ) ) {
        throw new RuntimeException( 'Subscription functions must be available when the plugin loads.' );
    }
}
loopis_get_mail();
loopis_get_mail();
require LOOPIS_SUBSITE_DIR . '/includes/filters/private-filters.php';

if ( function_exists( 'loopis_unsubscribe_link_data' ) ) {
    throw new RuntimeException( 'Unsubscribe functions must not load before the unsubscribe page.' );
}

$privacy = $GLOBALS['unsubscribe_test_hooks']['template_redirect'][0];
$privacy();

$GLOBALS['unsubscribe_test_page'] = 'activity';
try {
    $privacy();
    throw new RuntimeException( 'A private page must redirect logged-out visitors.' );
} catch ( UnsubscribeTestRedirect $redirect ) {
    if ( 'https://example.test/login/' !== $redirect->url ) {
        throw new RuntimeException( 'The private page must redirect to login.' );
    }
}

$GLOBALS['unsubscribe_test_page'] = 'link';
$GLOBALS['unsubscribe_test_parent'] = 10;
try {
    $privacy();
    throw new RuntimeException( 'A nested page named link must remain private.' );
} catch ( UnsubscribeTestRedirect $redirect ) {
    if ( 'https://example.test/login/' !== $redirect->url ) {
        throw new RuntimeException( 'The nested page must redirect to login.' );
    }
}

$GLOBALS['unsubscribe_test_parent'] = 0;
$GLOBALS['unsubscribe_test_logged_in'] = true;
$privacy();
$GLOBALS['unsubscribe_test_page'] = 'activity';
try {
    $privacy();
    throw new RuntimeException( 'A private page must redirect non-members.' );
} catch ( UnsubscribeTestRedirect $redirect ) {
    if ( 'https://example.test/main/' !== $redirect->url ) {
        throw new RuntimeException( 'The private page must redirect non-members to the mainsite.' );
    }
}
$GLOBALS['unsubscribe_test_page'] = 'link';
$GLOBALS['unsubscribe_test_logged_in'] = false;

$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET = array( 'uid' => '42', 'token' => 'invalid' );
$_POST = array();
try {
    require LOOPIS_SUBSITE_DIR . '/page-link.php';
    throw new RuntimeException( 'An invalid unsubscribe link must be rejected.' );
} catch ( RuntimeException $error ) {
    if ( 400 !== $error->getCode() ) {
        throw $error;
    }
}

$_GET['token'] = loopis_unsubscribe_token( 42 );
try {
    require LOOPIS_SUBSITE_DIR . '/page-link.php';
    throw new RuntimeException( 'A valid unsubscribe link must render the page.' );
} catch ( RuntimeException $error ) {
    if ( 'header-rendered' !== $error->getMessage() ) {
        throw $error;
    }
}

$_SERVER['REQUEST_METHOD'] = 'POST';
$_GET = array( 'uid' => '42', 'token' => loopis_unsubscribe_token( 42 ) );
$_POST = array( '_wpnonce' => 'valid-nonce' );

foreach ( array( 'token', 'nonce', 'missing-user', 'database' ) as $failure ) {
    $original_get = $_GET;
    $original_post = $_POST;
    $GLOBALS['wpdb']->result = 1;
    if ( 'token' === $failure ) {
        $_GET['token'] = 'invalid';
    } elseif ( 'nonce' === $failure ) {
        $_POST['_wpnonce'] = 'invalid';
    } elseif ( 'missing-user' === $failure ) {
        $_GET = array( 'uid' => '43', 'token' => loopis_unsubscribe_token( 43 ) );
        $_POST['_wpnonce'] = 'valid-nonce';
    } else {
        $GLOBALS['wpdb']->result = false;
    }

    try {
        require LOOPIS_SUBSITE_DIR . '/page-link.php';
        throw new RuntimeException( 'Invalid requests and failed saves must not redirect successfully.' );
    } catch ( RuntimeException $error ) {
        $expected = array( 'token' => 400, 'nonce' => 403, 'missing-user' => 400, 'database' => 500 );
        if ( $expected[ $failure ] !== $error->getCode() ) {
            throw $error;
        }
    }
    $_GET = $original_get;
    $_POST = $original_post;
}

$GLOBALS['wpdb']->result = 1;
try {
    require LOOPIS_SUBSITE_DIR . '/page-link.php';
    throw new RuntimeException( 'A valid unsubscribe request must redirect.' );
} catch ( UnsubscribeTestRedirect $redirect ) {
    $expected = add_query_arg(
        array( 'uid' => 42, 'token' => $_GET['token'], 'mail_unsubscribed' => '1' ),
        'https://example.test/link/'
    );
    if ( $expected !== $redirect->url ) {
        throw new RuntimeException( 'The redirect must return to the unsubscribe confirmation page.' );
    }
}

$last_update = end( $GLOBALS['wpdb']->updates );
if ( unserialize( $last_update[1]['setting_value'] ) !== array( 42 ) ) {
    throw new RuntimeException( 'The requested user must be unsubscribed.' );
}

echo "Mail unsubscribe tests passed.\n";
