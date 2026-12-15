<?php
/**
 * Front page alerts for member.
 *
 * Included in front-page.php
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

$tags = array(
    'season' => 'God jul',
    'fest-hogtid' => 'Fest & högtid',
    'hobby-pyssel' => 'Hobby & pyssel',
    'leksaker' => 'Leksaker',
    'bocker' => 'Böcker',
    'klader' => 'Kläder',
    'kok' => 'Kök',
);

$available_tags = array();

foreach ($tags as $tag_slug => $tag_label) {
    $tag = get_term_by('slug', $tag_slug, 'post_tag');
    if ($tag && $tag->count > 0) {
        $available_tags[$tag_slug] = $tag_label;
    }
}

if (!empty($available_tags)) :
?>
<div class="columns"><div class="column1"><h5>🧑‍🎄 Juliga kategorier</h5></div>
<div class="column2"><a href="<?php echo esc_url(add_query_arg('view', 'categories', home_url('/discover/')) ); ?>">Visa alla →</a></div></div>
<hr>
<div class="span-list">
    <?php foreach ($available_tags as $tag_slug => $tag_label) : ?>
    <span class="big-link"><a href="<?php echo esc_url(home_url('tag/' . $tag_slug . '/')); ?>"><i class="fas fa-hashtag"></i><?php echo esc_html($tag_label); ?></a></span>
    <?php endforeach; ?>
</div>
<?php endif;