<?php
/**
 * Output user account data
 *
 * $user_id has to be passed from context!
 */
 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
?>
<div class="wrapped" style="text-align: left;">
    <h5>⚙️ Användarkonto</h5>
    <hr>
    <p>👤 Användarnamn: <b><?php echo $user->user_login ?></b></p>
    <p>🆔 User-ID: <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-id.php'; ?></p>
    <p>📅 Skapad: <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-created.php'; ?></p>
    <p>⏱ Inloggad: <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-last-login.php'; ?></p>
</div><!--wrapped-->