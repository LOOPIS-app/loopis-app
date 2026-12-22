<?php
/**
 * Send a mass mail to all users with the selected role in the current blog.
 * 
 * Functionality borrowed from loopis-subsite theme.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Include the mass-mail page from the loopis-subsite theme
include LOOPIS_SUBSITE_DIR . '/pages/admin/pages/mass-mail.php';