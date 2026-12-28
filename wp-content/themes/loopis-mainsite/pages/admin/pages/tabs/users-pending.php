<?php
/**
 * Pending members tab
 * 
 * Shows new user accounts awaiting activation
 */

if (!defined('ABSPATH')) {
    exit;
}

$reset_result = null;
if (isset($_SERVER['REQUEST_METHOD'], $_POST['loopis_reset_primary_blog']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once LOOPIS_MAINSITE_DIR . '/pages/admin/functions/reset-pending-primary-blog.php';
    $reset_result = loopis_reset_pending_primary_blog();
}

// Get pending users
$args = array(
    'role' => 'member_pending',
    'blog_id' => get_current_blog_id(),
    'orderby' => 'registered',
    'order' => 'DESC',
);
$pending_users = get_users($args);
$count = count($pending_users);
?>

<!-- Pending registrations -->
<h3>📋 Registreringar</h3>
<div class="columns">
    <div class="column1">
        ↓ <?php echo $count; ?> <?php echo ' ej aktiverad' . (($count != 1) ? 'e' : ''); ?>
    </div>
    <div class="column2 small">💡 Senaste överst</div>
</div>
<hr>

<div class="post-list">
    <?php if (!empty($pending_users)) : ?>
        <?php foreach ($pending_users as $user) : ?>
          
          <?php include LOOPIS_MAINSITE_DIR . '/includes/output/user-data/user-card.php'; ?>

        <?php endforeach; ?>
    <?php else : ?>
        <p>💢 Inga nya registreringar just nu.</p>
    <?php endif; ?>
</div>



<?php if (current_user_can('manage_options')) : ?>

<div class="admin-block">
    <h5>😈 Nollställ val av område</h5>
<hr>
<p class="small">💡 Endast for webmaster.</p>

    <?php if ($reset_result !== null) : ?>
        <p class="info">
            <?php
            $reset_count = $reset_result['reset'];
            $failed_count = $reset_result['failed'];
            echo esc_html("Områdesval nollställda: {$reset_count}.");
            if ($failed_count > 0) {
                echo ' ' . esc_html("Kunde inte nollställa: {$failed_count}. Se felloggen.");
            }
            ?>
        </p>
    <?php endif; ?>

    <form method="post">
        <?php wp_nonce_field('loopis_reset_primary_blog'); ?>
        <!-- This button will reset primary_blog of all pending users-->
        <button type="submit" class="orange small" name="loopis_reset_primary_blog" value="1" onclick="return confirm('Detta nollställer val av område. Vill du fortsätta?');">
            Nollställ
        </button>
        <p class="info">Nollställer val av område.</p>
    </form>
</div>

<?php endif; ?>