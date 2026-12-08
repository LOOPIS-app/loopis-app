<?php
/**
 * Overview for admin pages
 *
 * Dynamic content of page-admin.php
 * Reached on /admin (this view is set as default)
 */

if (!defined('ABSPATH')) {
    exit;
}

// Enqueue tabs script
wp_enqueue_script('loopis-tabs', LOOPIS_SUBSITE_URI . '/assets/js/tabs.js', array(), '1.0.0', true);
?>

<div class="columns">
    <div class="column1"><h1>🦀 Admin</h1></div>
    <div class="column2"></div>
</div>
<hr>
<p class="small">💡 Information och verktyg för <span class="small-label">👤<?php echo wp_get_current_user()->user_login; ?></span></p>

<!-- Tab Navigation -->
<div class="tab-nav">
  <nav class="tab-navbar">
    <a href="#" class="tab-link" data-tab="tab-admin">📌</a>
    <a href="#" class="tab-link" data-tab="tab-statistics">📊</a>
    <a href="#" class="tab-link" data-tab="tab-tools">🛠️</a>
    <?php if (current_user_can('manage_options')) : ?>
    <a href="#" class="tab-link" data-tab="tab-webmaster">😈</a>
    <?php endif; ?>
  </nav>
</div><!--tab-nav-->

<!-- Tab Content -->
<div class="tab-content">

<!-- Tab: Admin -->
<div id="tab-admin" class="tab-panel">
    <p class="small">💡 Uppgifter för admin.</p>
  <?php include LOOPIS_SUBSITE_DIR . '/pages/admin/tabs/admin.php'; ?>
</div>

<!-- Tab: Statistics -->
<div id="tab-statistics" class="tab-panel">
    <p class="small">💡 Statistik för området.</p>
  <?php include LOOPIS_SUBSITE_DIR . '/pages/admin/tabs/statistics.php'; ?>
</div>

<!-- Tab: Tools -->
<div id="tab-tools" class="tab-panel">
    <p class="small">💡 Här hittar du verktyg.</p>
  <?php include LOOPIS_SUBSITE_DIR . '/pages/admin/tabs/tools.php'; ?>
</div>

<?php if (current_user_can('manage_options')) : ?>
<!-- Tab: Webmaster -->
<div id="tab-webmaster" class="tab-panel">
    <p class="small">💡 Här hittar du verktyg för webmaster.</p>
  <?php include LOOPIS_SUBSITE_DIR . '/pages/admin/tabs/webmaster.php'; ?>
</div>
<?php endif; ?>

</div><!--tab-content-->