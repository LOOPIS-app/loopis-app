<?php
/**
 * Edit the profile user's primary blog.
 *
 * $user_id has to be passed from context.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$primary_blog_id = (string) get_user_meta( $user_id, 'primary_blog', true );
$can_edit_primary_blog = current_user_can( 'manage_options' ) && current_user_can( 'edit_user', $user_id );

if ( ! $can_edit_primary_blog ) {
    return;
}

$primary_blog_sites = get_sites( array(
    'network_id'   => get_current_network_id(),
    'archived'     => 0,
    'spam'         => 0,
    'deleted'      => 0,
    'site__not_in' => array( 1 ),
    'number'       => 0,
) );
$primary_blog_options = array();
foreach ( $primary_blog_sites as $primary_blog_site ) {
    $site_id = (int) $primary_blog_site->blog_id;
    if ( is_user_member_of_blog( $user_id, $site_id ) ) {
        $primary_blog_options[ $site_id ] = get_blog_option( $site_id, 'blogname' );
    }
}

?>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
    <input type="hidden" name="action" value="loopis_primary_blog_edit">
    <input type="hidden" name="user_id" value="<?php echo esc_attr( $user_id ); ?>">
    <label for="loopis-primary-blog">🎯 primary_blog:</label>
    <select name="loopis_primary_blog" id="loopis-primary-blog" onchange="this.form.submit()">
        <option value="" <?php selected( $primary_blog_id, '' ); ?>>Ej valt (empty)</option>
        <option value="1" <?php selected( $primary_blog_id, '1' ); ?>>Väntar... (1)</option>
        <?php if ( '' !== $primary_blog_id && '1' !== $primary_blog_id && ! array_key_exists( $primary_blog_id, $primary_blog_options ) ) : ?>
            <option value="<?php echo esc_attr( $primary_blog_id ); ?>" selected disabled>Ej tillgängligt (ID <?php echo esc_html( $primary_blog_id ); ?>)</option>
        <?php endif; ?>
        <?php foreach ( $primary_blog_options as $site_id => $site_name ) : ?>
            <option value="<?php echo esc_attr( $site_id ); ?>" <?php selected( $primary_blog_id, (string) $site_id ); ?>><?php echo esc_html( $site_name ); ?> (<?php echo esc_html( $site_id ); ?>)</option>
        <?php endforeach; ?>
    </select>
    <?php wp_nonce_field( 'loopis_primary_blog_' . $user_id, 'loopis_primary_blog_nonce' ); ?>
</form>
