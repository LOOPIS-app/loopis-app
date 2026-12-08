<?php
/**
 * Tab showing daily admin tasks
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<h3>📌 Daglig koll</h3>
<hr>

<!-- Reminders -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/reminders', $admin_url) ); ?>'">
    <h6>⏰ Påminnelser</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/reminders.php'; ?></p>
</div>

<!-- Support -->
<div class="wrapped link" style="min-width:250px; max-width: 500px;" onclick="location.href='<?php echo get_home_url( null, '/support' ); ?>'">
    <h6>🛟 Support</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/support.php'; ?></p>
</div>

<!-- Comments -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/comments', $admin_url) ); ?>'">
    <h6>🗨 Kommentarer</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/comments-count.php'; ?></p>
</div>

<!-- Comments output-->
<?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/comments-output.php'; ?>
<?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/comments-output-actions.php'; ?>