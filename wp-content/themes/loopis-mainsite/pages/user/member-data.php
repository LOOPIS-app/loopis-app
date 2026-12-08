<?php
/**
 * User page member form.
 * 
 * Dynamic content of page-user.php
 * Reached on /user/?view=member-form
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<h3>🖊 Medlemsregister</h3>
<hr>
<p class="small">💡 Ange dina aktuella uppgifter.</p>

<?php
// Include member form
include LOOPIS_MAINSITE_DIR . '/includes/forms/member-form.php'; ?>

<p>För att byta namn eller epost-adress: <span class="big-link"><a href="mailto:info@loopis.app">✉ admin@loopis.app</a></span></p>
<p>Läs hur vi hanterar personuppgifter: <span class="big-link"><a href="<?php echo esc_url(home_url('/privacy/')); ?>">🗄 Integritet</a></span></p>