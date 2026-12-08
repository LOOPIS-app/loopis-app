<?php
/**
 * Plugin Name: LOOPIS Constants
 * Description: Definitions of shared path/URL constants for LOOPIS components.
 * Version:     0.04
 * Author:      The Develoopers
 * Author URI:  https://loopis.org
 * License:     GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

// Prevent direct access.
if (!defined('ABSPATH')) {
    exit;
}

// LOOPIS version constant (is this useful for the new monorepo?)
define('LOOPIS_VERSION', '1.0.0');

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
define('LOOPIS_SUBSITE_DIR', $loopis_themes_root . '/loopis-subsite');
define('LOOPIS_MAINSITE_DIR', $loopis_themes_root . '/loopis-mainsite');
define('LOOPIS_USERS_DIR', $loopis_plugins_root . '/loopis-users');

// Client-side URL definitions
define('LOOPIS_SUBSITE_URL', content_url('themes/loopis-subsite'));
define('LOOPIS_MAINSITE_URL', content_url('themes/loopis-mainsite'));
define('LOOPIS_USERS_URL', content_url('plugins/loopis-users'));

// URI-compability
define('LOOPIS_SUBSITE_URI', LOOPIS_SUBSITE_URL);
define('LOOPIS_MAINSITE_URI', LOOPIS_MAINSITE_URL);
define('LOOPIS_USERS_URI', LOOPIS_USERS_URL);