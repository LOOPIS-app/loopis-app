<?php

define('ABSPATH', __DIR__ . '/');
define('LOOPIS_SUBSITE_DIR', dirname(__DIR__, 2) . '/wp-content/themes/loopis-subsite');

$mode = $argv[1] ?? '';
if (!in_array($mode, array('year', 'all', 'empty'), true)) {
    throw new RuntimeException('Use year, all, or empty.');
}

class LocationStatsDatabase {
    public $blogs = 'wp_blogs';
    public function prepare($sql, ...$args) { return $sql; }
    public function get_var($sql) { return '2023-01-01 00:00:00'; }
}

class WP_Query {
    public $found_posts;
    private $posts;
    private $position = 0;

    public function __construct($args) {
        $GLOBALS['location_test_queries'][] = $args;
        $posts = array_filter($GLOBALS['location_test_posts'], function ($post) use ($args) {
            if (!empty($args['date_query']) && $post['year'] !== $args['date_query'][0]['year']) {
                return false;
            }
            if (isset($args['meta_key']) && ($post['location'] ?? null) !== $args['meta_value']) {
                return false;
            }
            if (isset($args['meta_query'])) {
                $match = false;
                foreach ($args['meta_query'] as $clause) {
                    if (!is_array($clause)) {
                        continue;
                    }
                    $exists = array_key_exists($clause['key'], $post);
                    if (($clause['compare'] === 'NOT EXISTS' && !$exists)
                        || ($clause['compare'] === 'NOT IN' && $exists
                            && !in_array($post[$clause['key']], $clause['value'], true))) {
                        $match = true;
                    }
                }
                if (!$match) {
                    return false;
                }
            }
            return true;
        });
        usort($posts, function ($a, $b) {
            return ($b['year'] <=> $a['year']) ?: ($b['id'] <=> $a['id']);
        });
        $this->found_posts = count($posts);
        $this->posts = $args['posts_per_page'] > 0
            ? array_slice($posts, 0, $args['posts_per_page'])
            : $posts;
    }

    public function have_posts() { return $this->position < count($this->posts); }
    public function the_post() {
        $GLOBALS['location_test_current'] = $this->posts[$this->position++];
        $GLOBALS['location_test_rendered'][] = $GLOBALS['location_test_current']['id'];
    }
}

function current_time($format) { return $format === 'Y' ? '2026' : '2026-12-21'; }
function get_current_blog_id() { return 1; }
function sanitize_text_field($value) { return $value; }
function wp_unslash($value) { return $value; }
function absint($value) { return abs((int) $value); }
function esc_html($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_attr($value) { return esc_html($value); }
function esc_url($value) { return esc_html($value); }
function selected($value, $expected) {}
function wp_reset_postdata() { $GLOBALS['location_test_resets']++; }
function get_the_ID() { return $GLOBALS['location_test_current']['id']; }
function get_post_meta($id, $key, $single) { return $GLOBALS['location_test_current'][$key] ?? ''; }
function get_permalink() { return 'https://example.test/post/' . get_the_ID(); }
function get_the_title() { return 'Annons ' . get_the_ID(); }
function the_post_thumbnail($size) { echo '<img alt="thumbnail">'; }
function the_category($separator) { echo 'Status'; }

$GLOBALS['wpdb'] = new LocationStatsDatabase();
$GLOBALS['location_test_queries'] = array();
$GLOBALS['location_test_rendered'] = array();
$GLOBALS['location_test_resets'] = 0;
$GLOBALS['location_test_posts'] = array();
for ($id = 1; $id <= 55; $id++) {
    $GLOBALS['location_test_posts'][] = array('id' => $id, 'year' => 2026, 'location' => 'Annan adress');
}
$GLOBALS['location_test_posts'][] = array('id' => 56, 'year' => 2026);
$GLOBALS['location_test_posts'][] = array('id' => 57, 'year' => 2026, 'location' => '');
$GLOBALS['location_test_posts'][] = array('id' => 58, 'year' => 2026, 'location' => 'Skåpet');
$GLOBALS['location_test_posts'][] = array('id' => 59, 'year' => 2026, 'location' => 'LOOPIS-bord');
$GLOBALS['location_test_posts'][] = array('id' => 60, 'year' => 2025, 'location' => 'Tidigare adress');
if ($mode === 'all') {
    $GLOBALS['location_test_posts'] = array_values(array_filter(
        $GLOBALS['location_test_posts'],
        function ($post) { return $post['id'] <= 3 || $post['id'] >= 56; }
    ));
}
$_POST['selected_year'] = $mode === 'all' ? 'all' : ($mode === 'empty' ? '2024' : '2026');

ob_start();
require LOOPIS_SUBSITE_DIR . '/pages/admin/pages/stats/pages/location.php';
$output = ob_get_clean();

$args = $GLOBALS['location_test_queries'][3];
if ($args['posts_per_page'] !== 50 || $args['orderby'] !== array('date' => 'DESC', 'ID' => 'DESC')
    || $args['meta_query']['relation'] !== 'OR'
    || $args['meta_query'][0] !== array('key' => 'location', 'value' => array('Skåpet', 'LOOPIS-bord'), 'compare' => 'NOT IN')
    || $args['meta_query'][1] !== array('key' => 'location', 'compare' => 'NOT EXISTS')) {
    throw new RuntimeException('The other-location query must select the 50 most recent matching posts.');
}
$expected_date = $mode === 'all' ? array() : array(array('year' => $mode === 'empty' ? 2024 : 2026));
if ($args['date_query'] !== $expected_date) {
    throw new RuntimeException('The post list must use the selected year.');
}

if ($mode === 'empty') {
    if ($GLOBALS['location_test_rendered'] !== array() || strpos($output, 'Inga annonser med annan plats.') === false) {
        throw new RuntimeException('An empty year must show the empty state.');
    }
} else {
    $expected_ids = $mode === 'all' ? array(57, 56, 3, 2, 1, 60) : array_merge(array(57, 56), range(55, 8));
    if ($GLOBALS['location_test_rendered'] !== $expected_ids
        || substr_count($output, 'class="post-list-post"') !== count($expected_ids)) {
        throw new RuntimeException('The output must show matching posts in newest-first order, limited to 50.');
    }
    if (substr_count($output, 'Plats saknas') !== 2 || strpos($output, 'Annan adress') === false
        || strpos($output, 'https://example.test/post/57') === false) {
        throw new RuntimeException('The list must show post links and locations, including missing locations.');
    }
}
if ($GLOBALS['location_test_resets'] !== 2) {
    throw new RuntimeException('Post data must be restored after the post list.');
}

echo "Location statistics test passed: $mode.\n";
