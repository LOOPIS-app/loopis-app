<?php

define( 'ABSPATH', __DIR__ . '/' );
define( 'LOOPIS_MAINSITE_DIR', dirname( __DIR__, 2 ) . '/wp-content/themes/loopis-mainsite' );

$GLOBALS['area_test_blog'] = 1;
$GLOBALS['area_test_stack'] = array();
$GLOBALS['area_test_post'] = 101;
$GLOBALS['area_test_count_calls'] = array();
$GLOBALS['area_test_fetched_calls'] = array();
$GLOBALS['area_test_list_query_blogs'] = array();
$GLOBALS['area_test_reset_blogs'] = array();
$GLOBALS['area_test_template_paths'] = array();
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
            $GLOBALS['area_test_list_query_blogs'][] = $GLOBALS['area_test_blog'];
            $this->posts = 1 === $GLOBALS['area_test_blog'] ? array( 101, 102 ) : array();
        }
    }
    public function have_posts() { return $this->index < count( $this->posts ); }
    public function the_post() {
        $GLOBALS['area_test_post'] = $this->posts[ $this->index++ ];
        $GLOBALS['post'] = (object) array( 'ID' => $GLOBALS['area_test_post'] );
        $GLOBALS['id'] = $GLOBALS['area_test_post'];
        $GLOBALS['authordata'] = 'area author';
    }
}
function is_super_admin( $user_id ) { return 42 === $user_id; }
function get_sites( $args ) { return array( $GLOBALS['area_test_sites'][2], $GLOBALS['area_test_sites'][3] ); }
function is_main_site( $site_id ) { return 1 === $site_id; }
function get_current_blog_id() { return $GLOBALS['area_test_blog']; }
function get_main_site_id() { return 1; }
function get_template_part( $slug, $name = null, $args = array() ) {
    if ( 'templates/post-list/area-post-user' !== $slug ) {
        throw new RuntimeException( 'Unexpected template part.' );
    }
    include LOOPIS_MAINSITE_DIR . '/' . $slug . '.php';
}
function load_template( $_template_file, $load_once = true, $args = array() ) {
    $GLOBALS['area_test_template_paths'][] = $_template_file;
    include $_template_file;
}
function wp_reset_postdata() {
    $GLOBALS['area_test_reset_blogs'][] = $GLOBALS['area_test_blog'];
    $GLOBALS['area_test_post'] = $GLOBALS['area_test_original_post'];
}
function get_the_ID() { return $GLOBALS['area_test_post']; }
function get_post_meta( $post_id, $key, $single ) {
    return 'area_blog_id' === $key ? $GLOBALS['area_test_meta'][ $post_id ] : 'area';
}
function home_url( $path ) { return 'https://site' . $GLOBALS['area_test_blog'] . '.example.test' . $path; }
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
    $GLOBALS['area_test_original_post'] = $GLOBALS['area_test_post'];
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

$GLOBALS['area_test_blog'] = 7;
$GLOBALS['area_test_post'] = 999;
$GLOBALS['post'] = null;
$GLOBALS['id'] = 999;
unset( $GLOBALS['authordata'] );
$GLOBALS['area_test_count_calls'] = array();
$GLOBALS['area_test_fetched_calls'] = array();
$output = render_area_list();
if ( strpos( $output, '💚 7 annonser' ) === false || strpos( $output, '💚 4 annonser' ) === false
    || strpos( $output, 'https://site1.example.test/area/' ) === false
    || $GLOBALS['area_test_list_query_blogs'] !== array( 1, 1 )
    || $GLOBALS['area_test_count_calls'] !== array( array( 2, 42, 'post' ), array( 3, 42, 'post' ) )
    || $GLOBALS['area_test_template_paths'] !== array(
        LOOPIS_MAINSITE_DIR . '/templates/post-list/area-post-user.php',
        LOOPIS_MAINSITE_DIR . '/templates/post-list/area-post-user.php',
    ) ) {
    throw new RuntimeException( 'A subsite must render main-site area posts using the mainsite template.' );
}
if ( 7 !== $GLOBALS['area_test_blog'] || 999 !== $GLOBALS['area_test_post']
    || ! array_key_exists( 'post', $GLOBALS ) || null !== $GLOBALS['post'] || 999 !== $GLOBALS['id']
    || array_key_exists( 'authordata', $GLOBALS ) || ! empty( $GLOBALS['area_test_stack'] )
    || $GLOBALS['area_test_reset_blogs'] !== array( 1, 7 ) ) {
    throw new RuntimeException( 'The calling subsite and post data must be restored.' );
}

$GLOBALS['area_test_blog'] = 1;
$GLOBALS['area_test_count_calls'] = array();
$GLOBALS['area_test_fetched_calls'] = array();
foreach ( array( 103, 104, 105 ) as $post_id ) {
    $unavailable = render_area_template( $post_id, array( 'user_id' => 42 ) );
    if ( strpos( $unavailable, '💚 0' ) === false || strpos( $unavailable, '✅ 0' ) === false ) {
        throw new RuntimeException( 'Unavailable sites must show the default counts.' );
    }
}
$missing_user = render_area_template( 101, array() );
if ( strpos( $missing_user, '💚 0' ) === false || strpos( $missing_user, '✅ 0' ) === false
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

$GLOBALS['area_test_blog'] = 7;
$GLOBALS['area_test_post'] = 999;
try {
    render_area_list();
    throw new RuntimeException( 'The area list error was not propagated.' );
} catch ( RuntimeException $error ) {
    if ( 'Count failed.' !== $error->getMessage() ) {
        throw $error;
    }
}
if ( 7 !== $GLOBALS['area_test_blog'] || 999 !== $GLOBALS['area_test_post']
    || ! empty( $GLOBALS['area_test_stack'] ) || end( $GLOBALS['area_test_reset_blogs'] ) !== 7 ) {
    throw new RuntimeException( 'The calling context must be restored if rendering fails.' );
}

echo "Area user post count test passed.\n";
