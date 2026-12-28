<?php
/**
 * New users page
 * 
 * List of pending user accounts + recently activated members
 */

if (!defined('ABSPATH')) {
    exit;
}

// Enqueue tabs script
wp_enqueue_script('loopis-tabs', LOOPIS_SUBSITE_URI . '/assets/js/tabs.js', array(), '1.0.0', true);
?>

<h1>👥 Nya användare</h1>
<hr>
<p class="small">💡 Här ser du nya användare och nyligen aktiverade medlemmar.</p>


<!-- Tab Navigation -->
<div class="tab-nav">
  <nav class="tab-navbar">
    <a href="#" class="tab-link" data-tab="tab-members">✅</a>
    <a href="#" class="tab-link" data-tab="tab-pending">📋</a>
    
  </nav>
</div><!--tab-nav-->

<!-- Tab Content -->
<div class="tab-content">

  <!-- Tab: New members -->
  <div id="tab-members" class="tab-panel">
    <?php include_once __DIR__ . '/tabs/users-members.php'; ?>
  </div>

  <!-- Tab: Pending users -->
  <div id="tab-pending" class="tab-panel">
    <?php include_once __DIR__ . '/tabs/users-pending.php'; ?>
  </div>

</div><!--tab-content-->  