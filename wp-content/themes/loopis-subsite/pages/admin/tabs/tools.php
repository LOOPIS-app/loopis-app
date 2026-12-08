<?php
/**
 * Tab showing links for tools
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>


<h3>🔍 Sök</h3>
<hr>
<div class="span-list">
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/search-post', $admin_url) ); ?>">🎁 Sök annons</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/search-member', $admin_url) ); ?>">👤 Sök användare</a></span>
</div>

<h3>💌 Skicka tipsmail</h3>
<hr>
<div class="span-list">
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/tipsmail-posts', $admin_url) ); ?>">📌 Välj annonser</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/tipsmail', $admin_url) ); ?>">💌 Skicka tipsmail</a></span>
</div>

<h3>🛠 Mer verktyg</h3>
<hr>
<div class="span-list">
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/inventory', $admin_url) ); ?>">📋 Inventering</a></span> 
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/collage', $admin_url) ); ?>">🖼 Kollage</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/ledger', $admin_url) ); ?>">📕 Loggbok</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/access', $admin_url) ); ?>">🚧 Tillgång</a></span>
    <span class="mega-link"><a href="<?php echo esc_url( add_query_arg('view', 'pages/settings', $admin_url) ); ?>">⚙️ Inställningar</a></span>
</div>