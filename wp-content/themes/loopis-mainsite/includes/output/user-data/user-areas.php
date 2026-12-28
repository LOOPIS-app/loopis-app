<?php
/**
 * List of sites where the profile user is added.
 *
 * $user_id has to be passed from context!
 */

if (!defined('ABSPATH')) {
    exit;
}
// Get all blogs of the user
$user_blogs = get_blogs_of_user( $user_id );
?>

<div class="wrapped" style="text-align: left;">
    <h5>🗺️ Områden</h5>
    <hr>
<?php
if ( empty( $user_blogs ) ) {
    echo '<p>💢 Inga områden.</p>';
} else {
    foreach ( $user_blogs as $user_blog ) {
        switch_to_blog( (int) $user_blog->userblog_id );
        $site_user = new WP_User( $user_id );
        $author_url = get_author_posts_url( $user_id );
        $roles = ! empty( $site_user->roles ) ? implode( ', ', $site_user->roles ) : '–';
        restore_current_blog();
        ?>
        <a href="<?php echo esc_url( $author_url ); ?>">📍<?php echo esc_html( $user_blog->blogname ); ?></a>: 🧩 <?php echo esc_html( $roles ); ?><br>
        <?php
    }
}

?>
<?php if ( current_user_can('manage_options') ) : ?>
<?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-primary-blog-edit.php'; ?>
<?php else : ?>
<p>🎯 primary_blog: <b><?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-primary-blog.php'; ?></b></p>
<?php endif; ?>
</div>