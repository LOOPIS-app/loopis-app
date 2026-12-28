<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'LOOPIS_MAINSITE_DIR', dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-mainsite' );

$GLOBALS['area_test_blog'] = 1;
$GLOBALS['area_test_stack'] = array();
$GLOBALS['area_test_post'] = 101;
$GLOBALS['area_test_count_calls'] = array();
$GLOBALS['area_test_fetched_calls'] = array();
$GLOBALS['area_test_sites'] = array(
    2 => (object) array( 'blog_id' => 2, 'archived' => 0, 'spam' => 0, 'deleted' => 0 ),
    3 => (object) array( 'blog_id' => 3, 'archived' => 0, 'spam' => 0, 'deleted' => 0 ),
    4 => (object) array( 'blog_id' => 4, 'archived' => 1, 'spam' => 0, 'deleted' => 0 ),
);
$GLOBALS['area_test_meta'] = array( 101 => 2, 102 => 3, 103 => 0, 104 => 4, 105 => 99 );

class WP_Query {
    public $posts = array();
    public $found_posts = 0;
    private $index = 0;
    public function __construct( $args ) {
        if ( isset( $args['category_name'] ) ) {
            $GLOBALS['area_test_fetched_calls'][] = array( $GLOBALS['area_test_blog'], $args );
            $fixtures = array(
                2 => array( array( 42, 'fetched' ), array( 42, 'fetched' ), array( 7, 'fetched' ), array( 42, 'other' ) ),
                3 => array( array( 7, 'fetched' ), array( 42, 'other' ) ),
            );
            foreach ( $fixtures[ $GLOBALS['area_test_blog'] ] as $post ) {
                if ( $post[0] === $args['author'] && $post[1] === $args['category_name'] ) {
                    $this->found_posts++;
                }
            }
        } else {
            $this->posts = array( 101, 102 );
        }
    }
    public function have_posts() { return $this->index < count( $this->posts ); }
    public function the_post() { $GLOBALS['area_test_post'] = $this->posts[ $this->index++ ]; }
}
function is_super_admin( $user_id ) { return 42 === $user_id; }
function get_sites( $args ) { return array( $GLOBALS['area_test_sites'][2], $GLOBALS['area_test_sites'][3] ); }
function is_main_site( $site_id ) { return 1 === $site_id; }
function get_template_part( $slug, $name = null, $args = array() ) {
    if ( 'templates/post-list/area-post-user' !== $slug ) {
        throw new RuntimeException( 'Unexpected template part.' );
    }
    include LOOPIS_MAINSITE_DIR . '/' . $slug . '.php';
}
function wp_reset_postdata() {}
function get_the_ID() { return $GLOBALS['area_test_post']; }
function get_post_meta( $post_id, $key, $single ) {
    return 'area_blog_id' === $key ? $GLOBALS['area_test_meta'][ $post_id ] : 'area';
}
function home_url( $path ) { return 'https://example.test' . $path; }
function get_site( $site_id ) { return $GLOBALS['area_test_sites'][ $site_id ] ?? null; }
function get_blog_details( $site_id, $all ) { return get_site( $site_id ); }
function switch_to_blog( $site_id ) {
    $GLOBALS['area_test_stack'][] = $GLOBALS['area_test_blog'];
    $GLOBALS['area_test_blog'] = $site_id;
}
function restore_current_blog() { $GLOBALS['area_test_blog'] = array_pop( $GLOBALS['area_test_stack'] ); }
function count_user_posts( $user_id, $post_type ) {
    $GLOBALS['area_test_count_calls'][] = array( $GLOBALS['area_test_blog'], $user_id, $post_type );
    if ( ! empty( $GLOBALS['area_test_throw'] ) ) {
        throw new RuntimeException( 'Count failed.' );
    }
    return array( 2 => 7, 3 => 4 )[ $GLOBALS['area_test_blog'] ];
}
function count_users() { return array( 'avail_roles' => array( 'member' => 5 ) ); }
function in_category( $category ) { return false; }
function esc_html( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $value ) { return $value; }
function esc_js( $value ) { return $value; }
function the_post_thumbnail( $size ) {}
function the_title() {}
function get_the_category() { return array(); }

function render_area_template( $post_id, $args ) {
    $GLOBALS['area_test_post'] = $post_id;
    ob_start();
    try {
        include LOOPIS_MAINSITE_DIR . '/templates/post-list/area-post-user.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}
function render_area_list() {
    $user_id = 42;
    $first_name = 'User';
    ob_start();
    try {
        include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-areas-posts.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

$output = render_area_list();
if ( strpos( $output, '💚 7 annonser' ) === false || strpos( $output, '💚 4 annonser' ) === false
    || strpos( $output, '✅ 2 saker lämnade' ) === false || strpos( $output, '✅ 0 saker lämnade' ) === false
    || $GLOBALS['area_test_count_calls'] !== array( array( 2, 42, 'post' ), array( 3, 42, 'post' ) ) ) {
    throw new RuntimeException( 'Each area must count posts for the profile user on that site.' );
}
$expected_fetched_args = array(
    'author' => 42,
    'post_type' => 'post',
    'category_name' => 'fetched',
    'posts_per_page' => 1,
    'fields' => 'ids',
    'ignore_sticky_posts' => true,
);
if ( $GLOBALS['area_test_fetched_calls'] !== array( array( 2, $expected_fetched_args ), array( 3, $expected_fetched_args ) ) ) {
    throw new RuntimeException( 'Fetched counts must query the profile user on each site.' );
}
if ( 1 !== $GLOBALS['area_test_blog'] || ! empty( $GLOBALS['area_test_stack'] ) ) {
    throw new RuntimeException( 'The original site context was not restored.' );
}

$GLOBALS['area_test_count_calls'] = array();
$GLOBALS['area_test_fetched_calls'] = array();
foreach ( array( 103, 104, 105 ) as $post_id ) {
    $unavailable = render_area_template( $post_id, array( 'user_id' => 42 ) );
    if ( strpos( $unavailable, '💚 –' ) === false || strpos( $unavailable, '✅ –' ) === false ) {
        throw new RuntimeException( 'Unavailable sites must not show a misleading count.' );
    }
}
$missing_user = render_area_template( 101, array() );
if ( strpos( $missing_user, '💚 –' ) === false || strpos( $missing_user, '✅ –' ) === false
    || $GLOBALS['area_test_count_calls'] !== array() || $GLOBALS['area_test_fetched_calls'] !== array() ) {
    throw new RuntimeException( 'Invalid site or user IDs must not trigger a count on the current site.' );
}

$GLOBALS['area_test_throw'] = true;
try {
    render_area_template( 101, array( 'user_id' => 42 ) );
    throw new RuntimeException( 'The count error was not propagated.' );
} catch ( RuntimeException $error ) {
    if ( 'Count failed.' !== $error->getMessage() ) {
        throw $error;
    }
}
if ( 1 !== $GLOBALS['area_test_blog'] || ! empty( $GLOBALS['area_test_stack'] ) ) {
    throw new RuntimeException( 'The site context must be restored even when counting fails.' );
}

echo "Area user post count test passed.\n";
