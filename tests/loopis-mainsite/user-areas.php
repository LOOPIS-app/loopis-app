<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'LOOPIS_MAINSITE_DIR', dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-mainsite' );

$GLOBALS['test_blog_id'] = 1;
$GLOBALS['test_stack'] = array();
$GLOBALS['test_sites'] = array(
    1 => (object) array( 'userblog_id' => 1, 'blogname' => 'Main & Site' ),
    2 => (object) array( 'userblog_id' => 2, 'blogname' => '<Area>' ),
    3 => (object) array( 'userblog_id' => 3, 'blogname' => 'No role' ),
);
$GLOBALS['test_roles'] = array(
    1 => array( 'member' ),
    2 => array( 'member', 'manager' ),
    3 => array(),
);

function get_blogs_of_user( $user_id ) {
    return 42 === $user_id ? $GLOBALS['test_sites'] : array();
}
function switch_to_blog( $blog_id ) {
    $GLOBALS['test_stack'][] = $GLOBALS['test_blog_id'];
    $GLOBALS['test_blog_id'] = $blog_id;
}
function restore_current_blog() {
    $GLOBALS['test_blog_id'] = array_pop( $GLOBALS['test_stack'] );
}
class WP_User {
    public $roles;

    public function __construct( $user_id ) {
        if ( 42 !== $user_id ) {
            throw new RuntimeException( 'Unexpected profile user.' );
        }
        $this->roles = $GLOBALS['test_roles'][ $GLOBALS['test_blog_id'] ];
    }
}
function get_author_posts_url( $user_id ) {
    return 'https://site' . $GLOBALS['test_blog_id'] . '.example/author/profile-user/';
}
function esc_html( $value ) {
    return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}
function esc_url( $value ) {
    return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}
function render_user_areas( $user_id ) {
    ob_start();
    include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-areas.php';
    return ob_get_clean();
}

$output = render_user_areas( 42 );
foreach ( array(
    '<a href="https://site1.example/author/profile-user/">📍 Main &amp; Site</a></span> <span class="label">🧩 member</span>',
    '<a href="https://site2.example/author/profile-user/">📍 &lt;Area&gt;</a></span> <span class="label">🧩 member, manager</span>',
    '<a href="https://site3.example/author/profile-user/">📍 No role</a></span> <span class="label">🧩 –</span>',
) as $expected ) {
    if ( strpos( $output, $expected ) === false ) {
        throw new RuntimeException( 'A site, author link or site-specific role is missing.' );
    }
}
if ( 1 !== $GLOBALS['test_blog_id'] || ! empty( $GLOBALS['test_stack'] ) ) {
    throw new RuntimeException( 'The original site context was not restored.' );
}
if ( strpos( render_user_areas( 99 ), 'Användaren är inte ansluten' ) === false ) {
    throw new RuntimeException( 'The empty membership message is missing.' );
}

echo "User areas test passed.\n";
