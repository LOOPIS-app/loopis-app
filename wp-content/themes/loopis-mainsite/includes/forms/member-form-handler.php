<?php
/**
 * Handle member details form submission.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Validate and save submitted member details, then redirect with the result.
 */
function loopis_mainsite_handle_member_form_post() {
    // Ignore requests that did not come from the member details form.
    if (!isset($_POST['loopis_member_nonce'])) {
        return;
    }

    // Return the user to the form so validation feedback can be displayed.
    $redirect_url = wp_get_referer();
    if (!$redirect_url) {
        $redirect_url = home_url('/user/?view=member-data');
    }

    // Only the logged-in user may update their own member details.
    if (!is_user_logged_in()) {
        wp_safe_redirect(add_query_arg(array(
            'member_form' => 'error',
            'member_form_fields' => 'general',
        ), $redirect_url));
        exit;
    }

    // Verify the form nonce before reading or saving submitted values.
    $nonce = sanitize_text_field(wp_unslash($_POST['loopis_member_nonce']));
    if (!wp_verify_nonce($nonce, 'loopis_member_form')) {
        wp_safe_redirect(add_query_arg(array(
            'member_form' => 'error',
            'member_form_fields' => 'general',
        ), $redirect_url));
        exit;
    }

    // Get current user ID
    $user_id = get_current_user_id();

    // Get the current postcode to check if it has changed
    $current_postcode = get_user_meta($user_id, 'wpum_postcode', true);

    // Sanitize raw form values before applying field-specific normalization.
    $postcode_raw = sanitize_text_field(wp_unslash($_POST['wpum_postcode'] ?? ''));
    $phone_raw = sanitize_text_field(wp_unslash($_POST['wpum_phone'] ?? ''));
    $birthyear_raw = sanitize_text_field(wp_unslash($_POST['wpum_birthyear'] ?? ''));
    $gender = sanitize_key(wp_unslash($_POST['wpum_gender'] ?? ''));
    $active = isset($_POST['wpum_active']) ? 'true' : 'false';

    // Normalize numeric fields so formatting characters do not affect validation.
    $postcode = preg_replace('/\D+/', '', $postcode_raw);
    $phone_digits = preg_replace('/\D+/', '', $phone_raw);
    $birthyear = preg_replace('/\D+/', '', $birthyear_raw);

    // Check if postcode has changed
    $postcode_changed = ($postcode !== $current_postcode);

    // Define allowed values for select fields.
    $allowed_genders = array('female', 'male', 'nonbinary', 'other', 'secret');

    $current_year = (int) wp_date('Y');

    // Validate every field independently so all invalid fields can be reported.
    $is_valid_postcode = (bool) preg_match('/^\d{5}$/', $postcode);
    $is_valid_phone = (bool) preg_match('/^\d{10}$/', $phone_digits);
    $is_valid_birthyear = (bool) preg_match('/^\d{4}$/', $birthyear)
        && (int) $birthyear >= 1900
        && (int) $birthyear <= $current_year;
    $is_valid_gender = in_array($gender, $allowed_genders, true);

    // Save valid fields, report invalid fields, and return to the form.
    if (!$is_valid_postcode || !$is_valid_phone || !$is_valid_birthyear || !$is_valid_gender) {
        $invalid_fields = array();

        if (!$is_valid_postcode) {
            $invalid_fields[] = 'wpum_postcode';
        }

        if (!$is_valid_phone) {
            $invalid_fields[] = 'wpum_phone';
        }

        if (!$is_valid_birthyear) {
            $invalid_fields[] = 'wpum_birthyear';
        }

        if (!$is_valid_gender) {
            $invalid_fields[] = 'wpum_gender';
        }
                
        // Persist fields that passed validation to avoid unnecessary refilling.
        if ($is_valid_postcode) {
            update_user_meta($user_id, 'wpum_postcode', $postcode);
            loopis_mainsite_update_postcode_if_changed($user_id, $postcode, $current_postcode);
        }

        if ($is_valid_phone) {
            $phone = substr($phone_digits, 0, 3) . '-' . substr($phone_digits, 3);
            update_user_meta($user_id, 'wpum_phone', $phone);
        }

        if ($is_valid_birthyear) {
            update_user_meta($user_id, 'wpum_birthyear', $birthyear);
        }

        if ($is_valid_gender) {
            update_user_meta($user_id, 'wpum_gender', $gender);
        }

        update_user_meta($user_id, 'wpum_active', $active);

        // Pass invalid field names through the redirect for field-level messages.
        wp_safe_redirect(add_query_arg(array(
            'member_form' => 'error',
            'member_form_fields' => implode(',', $invalid_fields),
        ), $redirect_url));
        exit;
    }

    // Store phone in canonical form XXX-XXXXXXX.
    $phone = substr($phone_digits, 0, 3) . '-' . substr($phone_digits, 3);

    // All fields are valid: save the complete member profile.
    update_user_meta($user_id, 'wpum_postcode', $postcode);
    update_user_meta($user_id, 'wpum_phone', $phone);
    update_user_meta($user_id, 'wpum_birthyear', $birthyear);
    update_user_meta($user_id, 'wpum_gender', $gender);
    update_user_meta($user_id, 'wpum_active', $active);
    
    // Update postarea and primary_blog if postcode has changed
    loopis_mainsite_update_postcode_if_changed($user_id, $postcode, $current_postcode);
    
    // Check if both member data and membership payment are complete.
    if(!function_exists('member_pending_check')) {
        include LOOPIS_MAINSITE_DIR . '/includes/functions/user-extra/member-pending-check.php';
    }
    
    // Recalculate member status after the profile has been completed.
    member_pending_check($user_id);

    // Return a success state for the form message.
    wp_safe_redirect(add_query_arg('member_form', 'success', $redirect_url));
    exit;
}

/**
 * Update postcode-related user meta if postcode has changed.
 * 
 * When a user changes their postcode, update their postarea (city) via loopis_get_city()
 */
function loopis_mainsite_update_postcode_if_changed( $user_id, $postcode, $current_postcode ) {
    if ( $postcode === $current_postcode ) {
        return;
    }

    include_once LOOPIS_USERS_DIR . '/includes/functions/loopis-get-city.php';
    update_user_meta( $user_id, 'wpum_postarea', loopis_get_city( $postcode ) );
}
