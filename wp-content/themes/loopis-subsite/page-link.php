<?php
/**
 * Page for unsubscribing from tipsmail.
 * 
 * 
 * @package LOOPIS_Theme
 * @subpackage Frontend
 */

get_header();

// Get current user
$user_id = absint( $_GET['uid'] ?? $_POST['uid'] ?? 0 );

// Get blog location
$location = get_blog_details()->blogname ?? 'Sverige';

// Get activity URL
$activity_url = home_url('/activity/');

// Get token for unsubscribing
$token   = sanitize_text_field(
    wp_unslash( $_GET['token'] ?? $_POST['token'] ?? '' )
);

if (
    ! $user_id ||
    ! $token ||
    ! hash_equals( loopis_unsubscribe_token( $user_id ), $token )
) {
    return '<p>This link is invalid.</p>';
}

if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {
    $nonce = sanitize_text_field(
        wp_unslash( $_POST['_wpnonce'] ?? '' )
    );

    if ( ! wp_verify_nonce( $nonce, 'loopis_unsubscribe_' . $user_id ) ) {
        return false;
    }

    if ( ! get_userdata( $user_id ) ) {
        return false;
    }
    
    loopis_unsubscribe_user($user_id);
        $home_url = add_query_arg(
        'mail_unsubscribed',
        '1',
         wp_get_referer()
    );

    wp_safe_redirect( $home_url );
    exit;
}

$action_url = add_query_arg(
    [
        'uid'   => $user_id,
        'token' => $token,
    ],
    get_permalink()
);
?>

<div class="page-padding">
   <h1>✉️ Avprenumerera</h1>
   <hr>    
   <p class="small">💡 Inställningar för mailutskick</p>

        <?php 
        $unsubscribe_notice = isset( $_GET['mail_unsubscribed'] )
            ? sanitize_text_field( wp_unslash( $_GET['mail_unsubscribed'] ) )
            : '';
        if ( '1' === $unsubscribe_notice ) {
            echo '<div class="loopis-message success" role="status">';
            echo '<p>Du har tagits bort från maillistan.</p>';
            echo '</div>';
        }
        ?>
    <div class="loopis-form-wrapper">
        <form class="loopis-form" method="post" action="<?php echo esc_url( $action_url ); ?>">
        <input type="hidden" name="uid" value="<?php echo esc_attr( $user_id ); ?>">
        <input type="hidden" name="token" value="<?php echo esc_attr( $token ); ?>">
        <?php wp_nonce_field( 'loopis_unsubscribe_' . $user_id ); ?>
        <p>🎁 Tips på nya annonser (<?php echo esc_html( $location ); ?>)</p>
        <button type="submit" <?php 
        if( '1' === $unsubscribe_notice ){echo 'class="grey" disabled';}
        ?>>Avprenumerera</button>
    </form>

    <div class="clear"></div>
    </div>

    <p>Du kan ändra detta när som helst:<br>
    <span class="label">👤 Min aktivitet</span> → <span class="label">⚙️</span> →
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array([
            'view' => 'settings-subsite',
        ]), $activity_url) ); ?>">✉️ Mailutskick</a></span></p>

    </div><!--page-padding-->

<?php get_footer(); ?>

