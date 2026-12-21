<?php
/**
 * Post count for metadata 'location'
 * 
 * Used for overview, debugging and support.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<h1><i class="fas fa-walking"></i> Överlämningar</h1>
<hr>
<p class="small">💡 Statistik gällande plats för överlämning.</p>

<?php
// Get the selected start and end dates from the GET request
$start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : '';
$end_date = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : '';

// Render dropdown and get the selected year
include_once LOOPIS_SUBSITE_DIR . '/pages/admin/functions/stats_select_year.php';
$stats_selection = stats_select_year();
$selected_year = $stats_selection['selected_year'];
$days_passed = $stats_selection['days_passed'];

// Function to build date query
function build_date_query($selected_year) {
    if ($selected_year === 'all') {
        return array(); // No date query for all years
    }
    return array(
        array(
            'year' => $selected_year,
        ),
    );
}

// Number of posts
$locker_args = array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'date_query'     => build_date_query($selected_year),
);

$posts_query = new WP_Query($locker_args);
$posts_count = $posts_query->found_posts;

// Number of posts with location 'Skåpet'
$locker_args = array(
    'post_type'      => 'post',
    'meta_key'       => 'location',
    'meta_value'     => 'Skåpet',
    'posts_per_page' => -1,
    'date_query'     => build_date_query($selected_year),
);

$locker_query = new WP_Query($locker_args);
$locker_count = $locker_query->found_posts;

// Number of posts with location 'LOOPIS-bord'
$event_args = array(
    'post_type'      => 'post',
    'meta_key'       => 'location',
    'meta_value'     => 'LOOPIS-bord',
    'posts_per_page' => -1,
    'date_query'     => build_date_query($selected_year),
);
$event_query = new WP_Query($event_args);
$event_count = $event_query->found_posts;

// Calculate number of posts with other location
$other_count = $posts_count - $locker_count - $event_count;

// Calculate percentages
$locker_percentage = $posts_count > 0 ? round(($locker_count / $posts_count) * 100) : 0;
$event_percentage = $posts_count > 0 ? round(($event_count / $posts_count) * 100) : 0;
$other_percentage = $posts_count > 0 ? round(($other_count / $posts_count) * 100) : 0;
?>

<!-- Output the counts -->
<div class="columns"><div class="column1"><h3>📊 Platser</h3></div>
<div class="column2"><?php echo $selected_year; ?> (<?php echo $days_passed; ?> dagar)</div></div>
<hr>
<div class="span-list">
<span class="label">⬆ <?php echo $posts_count; ?> annonser skapade</span><br>
<span class="label">🌳 <?php echo $event_count; ?> med plats "LOOPIS-bord"</span> = <span class="label"><?php echo $event_percentage; ?>% av skapade</span><br>
<span class="mega-label">⏹️ <?php echo $locker_count; ?> med plats "Skåpet"</span> = <span class="label"><?php echo $locker_percentage; ?>% av skapade</span><br>
<span class="mega-label">📍 <?php echo $other_count; ?> med annan adress</span> = <span class="label"><?php echo $other_percentage; ?>% av skapade</span><br>
</div>


<?php
// Reset post data
wp_reset_postdata(); ?>

<!-- Recent 50 posts with "other" location -->
<h3>📍 Annan adress</h3>
<div class="columns"><div class="column1">↓ <?php echo $other_count; ?> annonser</div>
<div class="column2 small">💡 Senaste 50 visas</div></div>
<hr>

<?php
$other_query = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => 50,
    'no_found_rows'  => true,
    'date_query'     => build_date_query($selected_year),
    'orderby'        => array('date' => 'DESC', 'ID' => 'DESC'),
    'meta_query'     => array(
        'relation' => 'OR',
        array(
            'key'     => 'location',
            'value'   => array('Skåpet', 'LOOPIS-bord'),
            'compare' => 'NOT IN',
        ),
        array(
            'key'     => 'location',
            'compare' => 'NOT EXISTS',
        ),
    ),
));
?>
<div class="post-list">
    <?php if ($other_query->have_posts()) : ?>
        <?php while ($other_query->have_posts()) : $other_query->the_post(); ?>
            <?php $location = (string) get_post_meta(get_the_ID(), 'location', true); ?>
            <div class="post-list-post" onclick="location.href='<?php the_permalink(); ?>';">
                <div class="post-list-post-thumbnail">
                    <?php the_post_thumbnail('thumbnail'); ?>
                </div>
                <div class="post-list-post-title">
                    <?php echo esc_html(get_the_title()); ?>
                </div>
                <div class="post-list-post-meta">
                    <span>📍<?php echo esc_html($location !== '' ? $location : 'Plats saknas'); ?></span>
                    <span class="right"><?php the_category(' '); ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p>💢 Inga annonser med annan plats.</p>
    <?php endif; ?>
</div>
<?php wp_reset_postdata(); ?>