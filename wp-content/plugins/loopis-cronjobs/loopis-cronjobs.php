<?php
/**
 * Plugin Name: LOOPIS Cronjobs
 * Plugin URI:  https://github.com/LOOPIS-app/loopis-cronjobs
 * Description: Plugin for configuring the cronjobs of LOOPIS.app
 * Version:     0.3
 * Author:      The Develoopers
 * Author URI:  https://loopis.org
 * License:     GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: loopis-cronjobs
 */

// Prevent direct access
if (!defined('ABSPATH')) { 
    exit; 
}

// Define plugin version
define('LOOPIS_CRONJOBS_VERSION', '0.3');
define('LOOPIS_CRONJOBS_DIR', plugin_dir_path(__FILE__));  

function loopis_cronjobs_include_files() {
    $functions = LOOPIS_CRONJOBS_DIR . 'functions';
    foreach (glob($functions . '/*.php') as $file) {
        include $file;
    }
}
