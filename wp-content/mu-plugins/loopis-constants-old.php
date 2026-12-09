<?php
/**
 * Plugin Name: LOOPIS Constants (old)
 * Description: Definitions of shared path/URL constants for LOOPIS components.
 * Version:     0.04
 * Author:      The Develoopers
 * Author URI:  https://loopis.org
 * License:     GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */


// This file is deprecated and used only for the transition from old theme names!

// Prevent direct access.
if (!defined('ABSPATH')) {
    exit;
}

// Canonical wp-content base path
if (defined('WP_CONTENT_DIR')) {
    $wp_content = untrailingslashit(WP_CONTENT_DIR);
} else {
    $wp_content = untrailingslashit(ABSPATH . 'wp-content');
}

// Canonical wp-content subdirectories
$loopis_themes_root = $wp_content . '/themes';
$loopis_plugins_root = $wp_content . '/plugins';


// Server-side filesystem path definitions
define('LOOPIS_THEME_DIR', $loopis_themes_root . '/loopis-theme');
define('LOOPIS_THEME_HQ_DIR', $loopis_themes_root . '/loopis-theme-hq');


// Client-side URL definitions
define('LOOPIS_THEME_URL', content_url('themes/loopis-theme'));
define('LOOPIS_THEME_HQ_URL', content_url('themes/loopis-theme-hq'));

// URI-compability
define('LOOPIS_THEME_URI', LOOPIS_THEME_URL);
define('LOOPIS_THEME_HQ_URI', LOOPIS_THEME_HQ_URL);