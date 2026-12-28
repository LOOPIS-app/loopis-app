<?php
/**
 * Theme bootstrap for LOOPIS Mainsite
 */

// Prevent direct access
if (!defined('ABSPATH')) { exit; }

// Maintenance?
if (defined('LOOPIS_MAINTENANCE') && LOOPIS_MAINTENANCE) { require_once __DIR__ . '/includes/maintenance/maintenance.php'; }

// Define theme version
define('LOOPIS_MAINSITE_VERSION', '1.10'); // Update version number here + in style.css

/**
 * Load theme translations.
 */
function loopis_mainsite_load_textdomain() {
    load_theme_textdomain('loopis-mainsite', LOOPIS_MAINSITE_DIR . '/languages');
}
add_action('after_setup_theme', 'loopis_mainsite_load_textdomain', 0);

/** 
 * Enqueue theme CSS and JavaScript
 */

function loopis_mainsite_assets() {
    // Enqueue shared CSS from "LOOPIS Subsite".
    wp_enqueue_style( 'loopis-mainsite-style', LOOPIS_SUBSITE_URI . '/assets/css/base.css', array(), filemtime( LOOPIS_SUBSITE_DIR . '/assets/css/base.css' ) );
    wp_enqueue_style( 'loopis-mainsite-forms', LOOPIS_SUBSITE_URI . '/assets/css/forms.css', array( 'loopis-mainsite-style' ), filemtime( LOOPIS_SUBSITE_DIR . '/assets/css/forms.css' ) );
    wp_enqueue_style( 'loopis-mainsite-responsive', LOOPIS_SUBSITE_URI . '/assets/css/responsive.css', array(), filemtime( LOOPIS_SUBSITE_DIR . '/assets/css/responsive.css' ) );
    
    // Enqueue extra CSS for "LOOPIS Mainsite".
    wp_enqueue_style( 'loopis-mainsite-extra', LOOPIS_MAINSITE_URI . '/assets/css/extra.css', array(), filemtime( LOOPIS_MAINSITE_DIR . '/assets/css/extra.css' ) );

    // Enqueue jQuery (default Wordpress version) + theme scripts
    wp_enqueue_script('jquery');
    wp_enqueue_script('loopis-mainsite-scripts', LOOPIS_SUBSITE_URI . '/assets/js/general.js', array('jquery'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/js/general.js'), true);

    // Enqueue CSS styles and JS for admin
    if (current_user_can('manage_options') || current_user_can('loopis_admin')) {
        wp_enqueue_style('loopis-mainsite-admin', LOOPIS_SUBSITE_URI . '/assets/css/admin.css', array(), filemtime( LOOPIS_SUBSITE_DIR . '/assets/css/admin.css' )); 
        wp_enqueue_script('loopis-mainsite-admin', LOOPIS_SUBSITE_URI . '/assets/js/admin.js', array('jquery'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/js/admin.js'), true);
    }
}
add_action('wp_enqueue_scripts', 'loopis_mainsite_assets');

/**
 * Include PHP files
 */

// Utility function to include all PHP files in a folder.
function loopis_mainsite_include_folder($folder_name, $base_theme_dir = LOOPIS_MAINSITE_DIR) {
    $folder_name = '/' . trim((string) $folder_name, '/'); // Avoid double slashes
    $absolute_path = $base_theme_dir . '/includes' . $folder_name;
    if (is_dir($absolute_path)) {
        foreach (glob($absolute_path . '/*.php') as $file) {
            include_once $file;
        }
    } else {
        loopis_log_level1("LOOPIS Mainsite failed to include folder: {$folder_name} ({$base_theme_dir})");
    }
}

// Define folders to load
function loopis_mainsite_load_files() {
    // For everyone
    loopis_mainsite_include_folder('/filters', LOOPIS_SUBSITE_DIR);
    loopis_mainsite_include_folder('/functions/everyone', LOOPIS_SUBSITE_DIR);

    // Mainsite-only additions
    loopis_mainsite_include_folder('/filters', LOOPIS_MAINSITE_DIR);
    loopis_mainsite_include_folder('/functions/payment', LOOPIS_MAINSITE_DIR);

    // For webmaster
    if (current_user_can('manage_options')) {
        loopis_mainsite_include_folder('/webmaster', LOOPIS_SUBSITE_DIR);
    }

    if (is_user_logged_in()) { 
        // For user
        loopis_mainsite_include_folder('/functions/user', LOOPIS_SUBSITE_DIR);
    } else {
        // For visitor
        loopis_mainsite_include_folder('/functions/visitor', LOOPIS_SUBSITE_DIR);
    }
}
add_action('after_setup_theme', 'loopis_mainsite_load_files');