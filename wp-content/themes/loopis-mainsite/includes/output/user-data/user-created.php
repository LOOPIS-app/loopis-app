<?php
/**
 * Output date for user creation
 *
 * $user_id has to be passed from context!
 */
 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Get date
$date = esc_html(get_userdata($user_id)->user_registered);

// Output
echo $date;
