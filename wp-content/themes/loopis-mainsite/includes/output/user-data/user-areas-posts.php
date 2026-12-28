<?php
/**
 * List of areas (sites) where the current user is added.
 * 
 * $user_id has to be passed from context!
 */

if (!defined('ABSPATH')) {
    exit;
}

// Build the list of sites
global $wpdb;
$user_access_blog_ids = array();

if ( $user_id > 0 ) {
    if ( is_super_admin( $user_id ) ) {
        $sites = get_sites(array(
            'number' => 0,
            'archived' => 0,
            'spam' => 0,
            'deleted' => 0,
        ));
        foreach ( $sites as $site ) {
            $site_blog_id = (int) $site->blog_id;
            if ( ! is_main_site( $site_blog_id ) ) {
                $user_access_blog_ids[] = $site_blog_id;
            }
        }
    } else {
        $user_blogs = get_blogs_of_user( $user_id, true );
        foreach ( $user_blogs as $user_blog ) {
            $site_blog_id = isset( $user_blog->userblog_id ) ? (int) $user_blog->userblog_id : 0;
            if ( $site_blog_id > 0 && ! is_main_site( $site_blog_id ) ) {
                $capabilities_key = $wpdb->get_blog_prefix( $site_blog_id ) . 'capabilities';
                $site_capabilities = get_user_meta( $user_id, $capabilities_key, true );
                if ( is_array( $site_capabilities ) && ! empty( $site_capabilities['member'] ) ) {
                    $user_access_blog_ids[] = $site_blog_id;
                }
            }
        }
    }
}

$user_access_blog_ids = array_values( array_unique( array_map( 'intval', $user_access_blog_ids ) ) );

// Get posts with matching "area_blog_id" for the sites the current user can access.
$args = array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'ASC',
    'meta_query'     => array(
        array(
            'key'     => 'area_blog_id',
            'value'   => ! empty( $user_access_blog_ids ) ? $user_access_blog_ids : array( 0 ),
            'compare' => 'IN',
            'type'    => 'NUMERIC',
        ),
    ),
);

$switched_to_main_site = get_current_blog_id() !== get_main_site_id();
$post_global_names = array( 'post', 'id', 'authordata', 'currentday', 'currentmonth', 'page', 'pages', 'multipage', 'more', 'numpages' );
$saved_post_globals = array();
if ( $switched_to_main_site ) {
    foreach ( $post_global_names as $post_global ) {
        if ( array_key_exists( $post_global, $GLOBALS ) ) {
            $saved_post_globals[ $post_global ] = $GLOBALS[ $post_global ];
        }
    }
    switch_to_blog( get_main_site_id() );
}

try {
$the_query = new WP_Query( $args );

// Count total posts for the current user's accessible areas.
$count_total = 0;
if ( $the_query->have_posts() ) {
    foreach ( $the_query->posts as $area_post ) {
        $count_total++;
    }
}
?>

<!-- Output -->
<div class="columns">
    <?php if ( $count_total > 1 ) { ?>
    <div class="column1"><h3>📍 <?php echo $first_name;?>s områden</h3></div>    
    <?php } else { ?>
    <div class="column1"><h3>📍 <?php echo $first_name;?>s område</h3></div>
    <?php } ?>
    <div class="column2"></div>
</div>
<hr>

<!-- Area posts -->
<div class="post-list">
    <?php if ( $the_query->have_posts() ) { ?>
        <?php while ( $the_query->have_posts() ) { $the_query->the_post(); ?>
            <?php
            if ( $switched_to_main_site ) {
                load_template( LOOPIS_MAINSITE_DIR . '/templates/post-list/area-post-user.php', false, array( 'user_id' => $user_id ) );
            } else {
                get_template_part( 'templates/post-list/area-post-user', null, array( 'user_id' => $user_id ) );
            }
            ?>
        <?php } ?>
    <?php } else { ?>
    <p>💢 <?php echo $first_name;?> är inte ansluten till något område just nu.</p>
    <?php } ?>
</div><!--post-list-->

<?php
} finally {
    if ( $switched_to_main_site ) {
        restore_current_blog();
    }
    wp_reset_postdata();
    if ( $switched_to_main_site ) {
        foreach ( $post_global_names as $post_global ) {
            if ( array_key_exists( $post_global, $saved_post_globals ) ) {
                $GLOBALS[ $post_global ] = $saved_post_globals[ $post_global ];
            } else {
                unset( $GLOBALS[ $post_global ] );
            }
        }
    }
}