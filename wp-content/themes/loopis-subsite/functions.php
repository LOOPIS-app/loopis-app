<?php
/**
 * Theme bootstrap for LOOPIS Subsite
 */

// Prevent direct access
if (!defined('ABSPATH')) { exit; }

// Define theme version
define('LOOPIS_SUBSITE_VERSION', '1.10'); // Update version number here + in style.css

// Theme folder constants are provided by MU plugin "LOOPIS Constants".
// Use: LOOPIS_SUBSITE_DIR and LOOPIS_SUBSITE_URI

/** 
 * Enqueue theme CSS and JavaScript
 */

function loopis_subsite_assets() {
    // Enqueue LOOPIS Subsite styles
    wp_enqueue_style('loopis-subsite-style', LOOPIS_SUBSITE_URI . '/assets/css/base.css', array(), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/base.css'));
    wp_enqueue_style('loopis-subsite-forms', LOOPIS_SUBSITE_URI . '/assets/css/forms.css', array('loopis-subsite-style'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/forms.css'));
    wp_enqueue_style('loopis-subsite-responsive', LOOPIS_SUBSITE_URI . '/assets/css/responsive.css', array(), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/responsive.css'));
    
    // Enqueue jQuery (default Wordpress version) + theme scripts
    wp_enqueue_script('jquery');
    wp_enqueue_script('loopis-subsite-scripts', LOOPIS_SUBSITE_URI . '/assets/js/general.js', array('jquery'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/js/general.js'), true);

    // Enqueue CSS styles and JS for admin
    if (current_user_can('manage_options') || current_user_can('loopis_admin')) {
        wp_enqueue_style('loopis-subsite-admin', LOOPIS_SUBSITE_URI . '/assets/css/admin.css', array(), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/admin.css')); 
        wp_enqueue_script('loopis-subsite-admin', LOOPIS_SUBSITE_URI . '/assets/js/admin.js', array('jquery'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/js/admin.js'), true);
    }
}
add_action('wp_enqueue_scripts', 'loopis_subsite_assets');

/**
 * Include PHP files
 */

// Utility function to include all PHP files in a folder.
function loopis_subsite_include_folder($folder_name) {
    $folder_name = '/' . trim((string) $folder_name, '/');
    $absolute_path = LOOPIS_SUBSITE_DIR . '/includes' . $folder_name;
    if (is_dir($absolute_path)) {
        foreach (glob($absolute_path . '/*.php') as $file) {
            include_once $file;
        }
    } else {
        loopis_log_level1("LOOPIS Subsite failed to include folder: {$folder_name}");
    }
}

// Define folders to load
function loopis_subsite_load_files() {
    // For everyone
    loopis_subsite_include_folder('/filters');
    loopis_subsite_include_folder('/shortcodes');
    loopis_subsite_include_folder('/functions/everyone');

    // For webmaster
    if (current_user_can('manage_options')) {
        loopis_subsite_include_folder('/webmaster');
    }

    // For user
    if (is_user_logged_in()) { 
        loopis_subsite_include_folder('/functions/user');
    } else {
    // For visitor
        loopis_subsite_include_folder('/functions/visitor');
    }
}
add_action('after_setup_theme', 'loopis_subsite_load_files');