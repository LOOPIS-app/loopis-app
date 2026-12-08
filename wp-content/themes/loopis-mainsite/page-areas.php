<?php
/**
 * Areas page
 * 
 * Outputs blog posts matching subsites available to the current user, linking to the blog post.
 */

get_header(); ?>

<div class="page-padding center">

    <h1>📍 Områden</h1>
    <hr>
    <p class="small">💡 Platser där LOOPIS finns idag.</p>
    
    <?php include LOOPIS_MAINSITE_DIR . '/includes/output/front-page/areas-all.php'; ?>

    <?php if ( current_user_can('manage_options') || current_user_can('loopis_admin') ) : ?>
        <div class="admin-block">
        <p class="info">💡 Privata områden visas bara för de som har tillgång.</p>
        </div>
    <?php endif; ?>
</div><!--page-padding-->

<?php get_footer(); ?>