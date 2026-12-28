<?php
/**
 * Output user summary for admin on author.php
 * 
 * $user and $user_id is passed from context
 */

if (!defined('ABSPATH')) {
    exit;
}

// Enqueue tabs script
wp_enqueue_script('loopis-tabs', LOOPIS_SUBSITE_URI . '/assets/js/tabs.js', array(), '1.0.0', true);
?>

<div class="admin-block">
<?php include LOOPIS_SUBSITE_DIR . '/templates/links/admin-link.php'; ?>

    <!-- Tab Navigation -->
    <div class="tab-nav">
        <nav class="tab-navbar">
            <a href="#" class="tab-link" data-tab="tab-info">👤</a>
            <a href="#" class="tab-link" data-tab="tab-activity">🧮</a>
            <a href="#" class="tab-link" data-tab="tab-ledger">📕</a>
            <a href="#" class="tab-link" data-tab="tab-areas">📍</a>
            <?php if (!is_main_site()) : ?>
            <a href="#" class="tab-link" data-tab="tab-posts">🎁</a>
            <a href="#" class="tab-link" data-tab="tab-support">🛟</a>
            <?php endif; ?>
        </nav>
    </div><!--tab-nav-->

    <div class="tab-content"> 

        <!-- Info Tab -->
        <div id="tab-info" class="tab-panel">
        <p class="small">💡 <?php echo $first_name;?>s användardata.</p>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-account.php'; ?>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-areas.php'; ?>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/member-registry.php'; ?>
            <?php if (!is_main_site()) : ?>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-stats.php'; ?>
            <?php endif; ?>
        </div><!--tab-panel-->

        <!-- Activity Tab -->
        <div id="tab-activity" class="tab-panel">
            <p class="small">💡 <?php echo $first_name;?>s aktivitet.</p>
            <h7>🧮 <?php echo $first_name;?>s aktivitet</h7>
            <hr>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-activity.php'; ?>
            <h7>📒 <?php echo $first_name;?>s betalningar</h7>
            <hr>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-payments.php'; ?>
        </div>

        <!-- Ledger Tab -->
        <div id="tab-ledger" class="tab-panel">
            <p class="small">💡 <?php echo $first_name;?>s bokföring.</p>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-ledger.php'; ?>
        </div>

        <!-- Areas Tab -->
        <div id="tab-areas" class="tab-panel">
            <p class="small">💡 <?php echo $first_name;?>s områden.</p>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-areas-posts.php'; ?>
        </div>

        <?php if (!is_main_site()) : ?>
            
        <!-- Posts Tab -->
        <div id="tab-posts" class="tab-panel">
            <p class="small">💡 <?php echo $first_name;?>s annonser och paxningar.</p>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-posts.php'; ?>
        </div>

        <!-- Support Tab -->
        <div id="tab-support" class="tab-panel">
            <p class="small">💡 <?php echo $first_name;?>s supportfrågor.</p>
            <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-posts-support.php'; ?>
        </div>

        <?php endif; ?>

    </div><!--tab-content-->

</div><!--admin-block-->