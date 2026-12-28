<?php

define('ABSPATH', __DIR__ . '/');
define('LOOPIS_MAINSITE_DIR', dirname(__DIR__, 2) . '/wp-content/themes/loopis-mainsite');

class ResetPendingTestDenied extends RuntimeException {}

function current_user_can($capability) {
    return $capability === 'manage_options' && $GLOBALS['reset_pending_test_allowed'];
}
function wp_die($message) { throw new ResetPendingTestDenied($message); }
function check_admin_referer($action) {
    if ($action !== 'loopis_reset_primary_blog' || !$GLOBALS['reset_pending_test_nonce']) {
        throw new ResetPendingTestDenied('Invalid nonce.');
    }
}
function get_current_blog_id() { return 1; }
function get_users($args) {
    if (!isset($args['fields'])) {
        return [];
    }
    $GLOBALS['reset_pending_test_query'] = $args;
    return array_keys(array_filter($GLOBALS['reset_pending_test_users'], function ($user) use ($args) {
        return $user['blog_id'] === $args['blog_id'] && $user['role'] === $args['role'];
    }));
}
function metadata_exists($type, $user_id, $key) {
    return array_key_exists($key, $GLOBALS['reset_pending_test_users'][$user_id]['meta']);
}
function delete_user_meta($user_id, $key) {
    $GLOBALS['reset_pending_test_deleted'][] = $user_id;
    if ($user_id === 4) {
        return false;
    }
    unset($GLOBALS['reset_pending_test_users'][$user_id]['meta'][$key]);
    return true;
}
function esc_html($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function wp_nonce_field($action) {}
function render_pending_tab() {
    ob_start();
    try {
        require LOOPIS_MAINSITE_DIR . '/pages/admin/pages/tabs/users-pending.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

$GLOBALS['reset_pending_test_users'] = [
    1 => ['blog_id' => 1, 'role' => 'member_pending', 'meta' => ['primary_blog' => '9']],
    2 => ['blog_id' => 1, 'role' => 'member_pending', 'meta' => []],
    3 => ['blog_id' => 1, 'role' => 'member', 'meta' => ['primary_blog' => '9']],
    4 => ['blog_id' => 1, 'role' => 'member_pending', 'meta' => ['primary_blog' => '8']],
    5 => ['blog_id' => 2, 'role' => 'member_pending', 'meta' => ['primary_blog' => '7']],
];
$GLOBALS['reset_pending_test_deleted'] = [];
$GLOBALS['reset_pending_test_allowed'] = false;
$GLOBALS['reset_pending_test_nonce'] = true;

$_SERVER['REQUEST_METHOD'] = 'GET';
$_POST = [];
render_pending_tab();
if ($GLOBALS['reset_pending_test_deleted'] !== []) {
    throw new RuntimeException('A regular page request must not reset users.');
}

$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = ['loopis_reset_primary_blog' => '1'];
try {
    render_pending_tab();
    throw new RuntimeException('Unauthorized reset was not rejected.');
} catch (ResetPendingTestDenied $denied) {}

$GLOBALS['reset_pending_test_allowed'] = true;
$GLOBALS['reset_pending_test_nonce'] = false;
try {
    render_pending_tab();
    throw new RuntimeException('A reset without a valid nonce was not rejected.');
} catch (ResetPendingTestDenied $denied) {}

if ($GLOBALS['reset_pending_test_deleted'] !== []) {
    throw new RuntimeException('Rejected submissions must not reset users.');
}

$GLOBALS['reset_pending_test_nonce'] = true;
$output = render_pending_tab();

if ($GLOBALS['reset_pending_test_query'] !== [
    'role' => 'member_pending',
    'blog_id' => 1,
    'fields' => 'ID',
]) {
    throw new RuntimeException('The reset must select pending users on the current site.');
}
if ($GLOBALS['reset_pending_test_deleted'] !== [1, 4]
    || isset($GLOBALS['reset_pending_test_users'][1]['meta']['primary_blog'])
    || $GLOBALS['reset_pending_test_users'][3]['meta']['primary_blog'] !== '9'
    || $GLOBALS['reset_pending_test_users'][5]['meta']['primary_blog'] !== '7') {
    throw new RuntimeException('Only pending users with an area selection should be reset.');
}
if (strpos($output, 'Områdesval nollställda: 1.') === false
    || strpos($output, 'Kunde inte nollställa: 1.') === false) {
    throw new RuntimeException('The pending tab must report reset successes and failures.');
}

echo "Pending user area reset test passed.\n";
