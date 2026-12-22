<?php

define('ABSPATH', __DIR__ . '/');
define('LOOPIS_SUBSITE_DIR', dirname(__DIR__, 2) . '/wp-content/themes/loopis-subsite');

function mail_tips_test_filter_users($args) {
    return array_values(array_filter($GLOBALS['mail_tips_test_users'], function ($user) use ($args) {
        return $user['blog'] === $args['blog_id']
            && (!isset($args['role']) || in_array($args['role'], $user['roles'], true))
            && empty(array_intersect($args['role__not_in'] ?? array(), $user['roles']))
            && !in_array($user['id'], $args['exclude'], true);
    }));
}

class WP_User_Query {
    private $total;

    public function __construct($args) {
        $GLOBALS['mail_tips_test_query'] = $args;
        $this->total = count(mail_tips_test_filter_users($args));
    }

    public function get_total() { return $this->total; }
}

function home_url($path) { return 'https://example.test' . $path; }
function get_blog_details() { return (object) array('blogname' => 'Area', 'siteurl' => 'https://example.test'); }
function loopis_get_setting($key, $default = '') {
    return $key === 'unsubscribed_mail_ids' ? array('2') : $default;
}
function absint($value) { return abs((int) $value); }
function get_current_blog_id() { return 9; }
function wp_get_current_user() { return (object) array('user_email' => 'test@example.test'); }
function esc_url($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_attr($value) { return esc_url($value); }
function esc_textarea($value) { return esc_url($value); }
function esc_html($value) { return esc_url($value); }
function esc_js($value) { return (string) $value; }
function add_query_arg($key, $value, $url) { return $url . '?' . $key . '=' . $value; }
function wp_generate_uuid4() { return 'test-uuid'; }
function wp_nonce_field($action, $name) {}
function get_term_by($field, $value, $taxonomy) { return false; }
function get_posts($args) { return array(); }
function get_users($args) {
    $GLOBALS['mail_tips_test_batches'][] = $args;
    $users = mail_tips_test_filter_users($args);
    return array_map(function ($user) {
        return (object) array('id' => $user['id'], 'user_email' => $user['id'] . '@example.test');
    }, array_slice($users, $args['offset'], $args['number']));
}
function wp_mail($email, $subject, $message, $headers) {
    $GLOBALS['mail_tips_test_recipients'][] = $email;
    return true;
}
function loopis_mail_tips_footer($user_id) { return ''; }
function loopis_mail_headers() { return array(); }

$GLOBALS['mail_tips_test_users'] = array();
for ($id = 1; $id <= 52; $id++) {
    $GLOBALS['mail_tips_test_users'][] = array('id' => $id, 'blog' => 9, 'roles' => array('member'));
}
$GLOBALS['mail_tips_test_users'][] = array('id' => 53, 'blog' => 9, 'roles' => array('manager'));
$GLOBALS['mail_tips_test_users'][] = array('id' => 54, 'blog' => 9, 'roles' => array('member', 'member_earlier'));
$GLOBALS['mail_tips_test_users'][] = array('id' => 55, 'blog' => 10, 'roles' => array('member'));
$_SERVER['REQUEST_METHOD'] = 'GET';
ob_start();
require LOOPIS_SUBSITE_DIR . '/pages/admin/pages/mass-mail-tips.php';
$output = ob_get_clean();

$args = $GLOBALS['mail_tips_test_query'];
if ($args['blog_id'] !== 9 || ($args['role'] ?? '') !== 'member' || $args['exclude'] !== array(2)) {
    throw new RuntimeException('The count must select subscribed members of the current site.');
}
if (strpos($output, '<option value="1">Alla användare (52)</option>') === false
    || strpos($output, 'Skicka till 52 användare?') === false) {
    throw new RuntimeException('The member count must appear in the existing option and confirmation.');
}

require dirname(__DIR__, 2) . '/wp-content/plugins/loopis-mailer/includes/functions/loopis-mass-mail-tips.php';
loopis_mass_mail_tips_send('Message', 'Subject');

$expected_ids = array_merge(array(1), range(3, 52), array(54));
$expected_recipients = array_map(function ($id) { return $id . '@example.test'; }, $expected_ids);
if ($GLOBALS['mail_tips_test_recipients'] !== $expected_recipients) {
    throw new RuntimeException('The mailer must send to exactly the subscribed members counted on the page.');
}
if (array_column($GLOBALS['mail_tips_test_batches'], 'offset') !== array(0, 50)) {
    throw new RuntimeException('Member recipients must remain correctly batched.');
}
foreach ($GLOBALS['mail_tips_test_batches'] as $batch) {
    if ($batch['blog_id'] !== $args['blog_id'] || $batch['role'] !== $args['role']
        || $batch['exclude'] !== $args['exclude'] || isset($batch['role__not_in'])) {
        throw new RuntimeException('Each mail batch must use the same recipient filters as the count.');
    }
}

echo "Tips mail member count and recipient test passed.\n";
