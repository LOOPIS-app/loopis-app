<?php
/**
 * Tab showing links for webmasters
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php if ( current_user_can('manage_options') ) : ?>
<h3>😈 Webmaster</h3>
<hr>
<div class="span-list">
    <span class="mega-link"><a href="https://loopis.app/12845/?p=X">🎁 URL för post_id X</a></span>
    <span class="mega-link"><a href="https://loopis.app/12845/?author=X">👤 URL för user_id X</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( admin_url() )?>">👩‍💻 Gå till WP-admin</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'webmaster/test', $admin_url) ); ?>">💣 Testsida</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'webmaster/settings', $admin_url) ); ?>">⚙️ Inställningar</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/email-list', $admin_url) ); ?>">✉ Epost-adresser</a></span>
</div>
<?php endif; ?>