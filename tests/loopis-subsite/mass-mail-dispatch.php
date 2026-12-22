<?php

define('ABSPATH', __DIR__ . '/');
define('LOOPIS_SUBSITE_DIR', dirname(__DIR__, 2) . '/wp-content/themes/loopis-subsite');
define('LOOPIS_SUBSITE_URI', 'https://example.test/wp-content/themes/loopis-subsite');

class MassMailTestRedirect extends RuntimeException {}

class WP_User_Query {
    private $total;

    public function __construct($args) {
        $this->total = count(mass_mail_test_filter_users($args));
    }

    public function get_total() { return $this->total; }
}

class MassMailTestRoles {
    public function get_names() {
        return array(
            'member' => 'Member',
            'administrator' => 'Administrator',
        );
    }
}

class MassMailTestWpdb {
    public $prefix = 'wp_';

    public function prepare($query, ...$args) { return $query; }
    public function get_var($query) { return 0; }
    public function insert($table, $data) {
        $GLOBALS['mass_mail_test_saved'][] = array($table, $data);
        return 1;
    }
    public function update($table, $data, $where) { return 1; }
}

function wp_roles() { return new MassMailTestRoles(); }
function get_current_blog_id() { return 9; }
function get_blog_details() { return (object) array('blogname' => 'Area <One>'); }
function wp_get_current_user() {
    return (object) array('ID' => 900, 'user_email' => 'current@example.test');
}
function home_url($path = '') { return 'https://example.test' . $path; }
function wp_get_referer() { return 'https://example.test/admin/'; }
function add_query_arg($key, $value, $url) { return $url . '?' . $key . '=' . $value; }
function wp_safe_redirect($url) { throw new MassMailTestRedirect($url); }
function add_option($name, $value, $deprecated = '', $autoload = null) { return true; }
function wp_verify_nonce($nonce, $action) { return true; }
function wp_unslash($value) { return $value; }
function sanitize_text_field($value) { return trim((string) $value); }
function sanitize_textarea_field($value) { return trim((string) $value); }
function sanitize_key($value) { return strtolower(preg_replace('/[^a-z0-9_\-]/', '', (string) $value)); }
function wp_die($message) { throw new RuntimeException($message); }
function wp_nonce_field($action, $name) {}
function wp_generate_uuid4() { return 'mail-test-token'; }
function esc_html($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_attr($value) { return esc_html($value); }
function esc_textarea($value) { return esc_html($value); }
function esc_url($value) { return esc_html($value); }
function esc_js($value) { return (string) $value; }
function maybe_serialize($value) { return $value; }
function is_wp_error($value) { return false; }
function loopis_get_setting($key, $default = '') {
    $GLOBALS['mass_mail_test_setting_reads'][] = $key;
    $settings = array(
        'mail_mass_message' => 'Saved message',
        'mail_mass_subject' => 'Saved subject',
        'unsubscribed_mail_ids' => array(1),
    );
    foreach (array_reverse($GLOBALS['mass_mail_test_saved'] ?? array()) as $saved_setting) {
        if ($saved_setting[1]['setting_key'] === $key) {
            return $saved_setting[1]['setting_value'];
        }
    }
    return $settings[$key] ?? $default;
}
function loopis_mail_footer($text = '') { return '<footer>Standard LOOPIS footer</footer>'; }
function loopis_mail_headers() { return array('Content-Type: text/html; charset=UTF-8'); }
function wp_mail($email, $subject, $message, $headers) {
    $GLOBALS['mass_mail_test_sent'][] = array(
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'headers' => $headers,
    );
    return true;
}
function mass_mail_test_filter_users($args) {
    return array_values(array_filter($GLOBALS['mass_mail_test_users'], function ($user) use ($args) {
        return $user['blog_id'] === $args['blog_id']
            && in_array($args['role'], $user['roles'], true);
    }));
}
function get_users($args) {
    $GLOBALS['mass_mail_test_batches'][] = $args;
    $users = mass_mail_test_filter_users($args);
    return array_map(function ($user) {
        return (object) array('ID' => $user['id'], 'user_email' => $user['email']);
    }, array_slice($users, $args['offset'], $args['number']));
}
function mass_mail_test_submit($post) {
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_POST = $post;
    ob_start();
    try {
        require LOOPIS_SUBSITE_DIR . '/pages/admin/pages/mass-mail.php';
    } catch (MassMailTestRedirect $redirect) {
        ob_end_clean();
        return $redirect;
    }

    ob_end_clean();
    throw new RuntimeException('The mass-mail form submission must redirect.');
}

$GLOBALS['wpdb'] = new MassMailTestWpdb();
$GLOBALS['mass_mail_test_setting_reads'] = array();
$GLOBALS['mass_mail_test_saved'] = array();
$GLOBALS['mass_mail_test_sent'] = array();
$GLOBALS['mass_mail_test_batches'] = array();
$GLOBALS['mass_mail_test_users'] = array();
for ($id = 1; $id <= 52; $id++) {
    $GLOBALS['mass_mail_test_users'][] = array(
        'id' => $id,
        'email' => $id . '@example.test',
        'blog_id' => 9,
        'roles' => array('member'),
    );
}
$GLOBALS['mass_mail_test_users'][] = array(
    'id' => 53,
    'email' => 'admin@example.test',
    'blog_id' => 9,
    'roles' => array('administrator'),
);
$GLOBALS['mass_mail_test_users'][] = array(
    'id' => 54,
    'email' => 'other-site@example.test',
    'blog_id' => 10,
    'roles' => array('member'),
);

require dirname(__DIR__, 2) . '/wp-content/plugins/loopis-mailer/includes/functions/loopis-mass-mail.php';

$_SERVER['REQUEST_METHOD'] = 'GET';
$_POST = array();
ob_start();
require LOOPIS_SUBSITE_DIR . '/pages/admin/pages/mass-mail.php';
$output = ob_get_clean();

if (strpos($output, '<option value="">current@example.test (test)</option>') === false
    || strpos($output, '<option value="member">') === false
    || strpos($output, 'Member (52 användare)') === false
    || strpos($output, 'Administrator (1 användare)') === false) {
    throw new RuntimeException('The page must list each current-site role and its user count.');
}
if (strpos($output, 'Saved subject') === false || strpos($output, 'Saved message') === false) {
    throw new RuntimeException('The page must load the general mass-mail settings.');
}
if (strpos($output, 'Tips på annonser') !== false
    || in_array('unsubscribed_mail_ids', $GLOBALS['mass_mail_test_setting_reads'], true)) {
    throw new RuntimeException('General mass mail must not include tips or unsubscribe filtering.');
}

mass_mail_test_submit(array(
    'mail-save' => '0',
    'send_mail_nonce' => 'nonce',
    'subject' => 'New subject',
    'message' => 'New message',
));

$saved_settings = array_column(array_column($GLOBALS['mass_mail_test_saved'], 1), 'setting_key');
if ($saved_settings !== array('mail_mass_subject', 'mail_mass_message')) {
    throw new RuntimeException('The general mass-mail form must save to its own settings.');
}

$GLOBALS['mass_mail_test_sent'] = array();
mass_mail_test_submit(array(
    'mail-test' => '1',
    'send_mail_nonce' => 'nonce',
    'mail_send_token' => 'test-token',
    'recipients' => '',
    'subject' => 'Test subject',
    'message' => 'Test <message>',
));
if (count($GLOBALS['mass_mail_test_sent']) !== 1
    || $GLOBALS['mass_mail_test_sent'][0]['email'] !== 'current@example.test'
    || $GLOBALS['mass_mail_test_sent'][0]['subject'] !== 'Test subject') {
    throw new RuntimeException('The test mail must be sent only to the current user.');
}
$test_message = $GLOBALS['mass_mail_test_sent'][0]['message'];
if (strpos($test_message, 'LOOPIS_mail_header.png') === false
    || strpos($test_message, '<p style="margin: 0 0 10px 0;">Test &lt;message&gt;</p>') === false
    || strpos($test_message, 'Standard LOOPIS footer') === false
    || strpos($test_message, 'Tips') !== false) {
    throw new RuntimeException('Test mail must use the general mail layout and footer without tips.');
}

$GLOBALS['mass_mail_test_sent'] = array();
$GLOBALS['mass_mail_test_batches'] = array();
mass_mail_test_submit(array(
    'mail-test' => '1',
    'send_mail_nonce' => 'nonce',
    'mail_send_token' => 'bulk-token',
    'recipients' => 'member',
    'subject' => 'Bulk subject',
    'message' => 'Bulk message',
));
$saved_settings = array_column(array_column($GLOBALS['mass_mail_test_saved'], 1), 'setting_key');
if (array_slice($saved_settings, -2) !== array('mail_mass_subject', 'mail_mass_message')) {
    throw new RuntimeException('Sending must persist the general mass-mail subject and message.');
}
$expected_recipients = array_map(function ($id) { return $id . '@example.test'; }, range(1, 52));
if (array_column($GLOBALS['mass_mail_test_sent'], 'email') !== $expected_recipients) {
    throw new RuntimeException('Bulk mail must target every current-site user with the selected role.');
}
if (array_column($GLOBALS['mass_mail_test_batches'], 'offset') !== array(0, 50)) {
    throw new RuntimeException('Bulk mail must remain batched.');
}
foreach ($GLOBALS['mass_mail_test_batches'] as $batch) {
    if ($batch['blog_id'] !== 9 || $batch['role'] !== 'member' || isset($batch['exclude'])) {
        throw new RuntimeException('Bulk mail must filter by current site and selected role only.');
    }
}

echo "General mass-mail page and dispatch test passed.\n";
