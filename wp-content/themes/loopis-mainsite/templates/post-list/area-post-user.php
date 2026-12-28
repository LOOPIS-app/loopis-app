<?php
/**
 * Template for displaying area blog posts with current user data
 * 
 * The profile user ID is passed in $args.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get variables
$area_blog_id = get_post_meta(get_the_ID(), 'area_blog_id', true) ?: 0;
$area_subdirectory = get_post_meta(get_the_ID(), 'area_subdirectory', true) ?: '#';
$area_url = home_url('/' . trim($area_subdirectory, '/') . '/');

// Count user posts
$user_id = isset($args['user_id']) ? (int) $args['user_id'] : 0;
$area_site = (int) $area_blog_id > 0 ? get_site((int) $area_blog_id) : null;
$user_post_count = '0';
$user_post_fetched_count = '0';

if ($user_id > 0 && $area_site && !$area_site->archived && !$area_site->spam && !$area_site->deleted) {
    switch_to_blog((int) $area_blog_id);
    try {
        $user_post_count = (int) count_user_posts($user_id, 'post');
        $fetched_query = new WP_Query(array(
            'author' => $user_id,
            'post_type' => 'post',
            'category_name' => 'fetched',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'ignore_sticky_posts' => true,
        ));
        $user_post_fetched_count = (int) $fetched_query->found_posts;
    } finally {
        restore_current_blog();
    }
}

// Count subsite members
include_once LOOPIS_MAINSITE_DIR . '/includes/functions/visitor-extra/subsite-member-count.php';
$area_members_count = subsite_member_count($area_blog_id);

// Set post opacity style for private posts
$post_opacity_style = in_category('private') ? ' style="opacity: 0.6; filter: grayscale(100%);"' : '';
?>

<!-- Output -->
<div class="post-list-post-big"<?php echo $post_opacity_style; ?>
     onclick="window.location.href='<?php echo esc_js(esc_url($area_url)); ?>';">
    <div class="post-list-post-thumbnail-big"><?php the_post_thumbnail('thumbnail'); ?></div>
    <div class="post-list-post-title-big"><?php the_title(); ?></div>
    <div class="post-list-post-meta">
        <p>💚 <?php echo esc_html($user_post_count); ?> annonser skapade</p>
        <p>✅ <?php echo esc_html($user_post_fetched_count); ?> saker lämnade</p>
        <p>👥 <?php echo esc_html($area_members_count); ?> medlemmar</p>
     </div>
</div>
