<?php
/**
 * Tab showing statistics
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="columns">
    <div class="column1"><h3>📊 Statistik</h3></div>
    <div class="column2"><a href='<?php echo esc_url( add_query_arg('view', 'pages/stats/overview', $admin_url) ); ?>'>→ Mer siffror</a></div>
</div>
<hr>

<!-- Week summary -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/stats/overview', $admin_url) ); ?>'">
    <h6>🗓️ Senaste veckan</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/stats.php'; ?></p>
</div>

<!-- Raffles -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/raffle', $admin_url) ); ?>'">
    <h6>🎲 Lottningar</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/raffle.php'; ?></p>
</div>

<!-- Transfers -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/transfers', $admin_url) ); ?>'">
    <h6><i class="fas fa-walking"></i> Överlämningar</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/transfers.php'; ?></p>
</div>

<!-- Locker traffic -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/stats/pages/traffic-locker', $admin_url) ); ?>'">
    <h6>🔐 Trafik i skåp</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/pages/stats/panels/traffic-locker.php'; ?></p>
</div>

<!-- App traffic -->
<div class="wrapped">
    <h6>📲 Trafik i app</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/pages/stats/panels/traffic-app.php'; ?></p>
</div>

<!-- Users -->
<div class="wrapped link" onclick="location.href='<?php echo esc_url( add_query_arg('view', 'pages/users', $admin_url) ); ?>'">
    <h6>👤 Användare</h6>
    <p><?php include LOOPIS_SUBSITE_DIR . '/pages/admin/panels/users.php'; ?></p>
</div>