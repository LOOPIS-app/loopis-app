<?php
/**
 * Statistics for members.
 * 
 * This is made for subsites; needs to use ledger for sorting members as active or not.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<h1>📊 Demografi</h1>
<hr>
<p class="small">💡 Statistik för medlemmar.</p>

<?php
// Check if the current user can update the database.
$can_populate_postarea = is_multisite()
    ? current_user_can('manage_network_users')
    : current_user_can('manage_options');

$postarea_update_output = '';

// Run the postarea population script only after an authorized form submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loopis_populate_postarea'])) {
    if (!$can_populate_postarea) {
        wp_die('Du saknar behörighet att uppdatera postområden.');
    }

    check_admin_referer('loopis_populate_postarea');

    ob_start();
    require LOOPIS_MAINSITE_DIR . '/pages/admin/functions/populate-postarea.php';
    $postarea_update_output = ob_get_clean();
}
?>

<?php
global $wpdb;

// Set the current year
$current_year = date('Y');

// Get all available roles
$wp_roles = wp_roles();
$available_roles = $wp_roles ? array_keys($wp_roles->roles) : [];

// Default selected role
$selected_role = 'member';

// Check if a role was selected via POST
if (isset($_POST['selected_role']) && is_scalar($_POST['selected_role'])) {
    $requested_role = sanitize_text_field(wp_unslash($_POST['selected_role']));
    if (in_array($requested_role, $available_roles, true)) {
        $selected_role = $requested_role;
    }
}

// Render dropdown and get the selected year
include_once LOOPIS_SUBSITE_DIR . '/pages/admin/functions/stats_select_year.php';
$stats_selection = stats_select_year();
$selected_year = $stats_selection['selected_year'];
?>

<h4>🗓 Välj period och roll</h4>
<hr>

<div class="loopis-form loopis-filter">
    <form method="post">
        <select name="selected_role" id="role" style="float:left; font-size:16px;">
            <?php foreach ($available_roles as $role) : ?>
                <option value="<?php echo esc_attr($role); ?>" <?php selected($selected_role, $role); ?>>
                    <?php echo esc_html($role); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="small" style="margin:3px 0 0 10px;">Välj roll</button>
    </form>
</div>

<?php
// Build gender rows from the users' raw wpum_gender values.
$gender_labels = ['unspecified' => 'Data saknas'];
$gender_translations = [
    'male'      => 'Man',
    'female'    => 'Kvinna',
    'nonbinary' => 'Icke-binär',
    'other'     => 'Annat',
    'secret'    => 'Vill ej ange',
    'unspecified' => 'Data saknas',
];

// Initialize gender counts.
$total_gender_counts = ['unspecified' => 0];

// Fetch all users with the selected role
$users_with_role = get_users([
    'role' => $selected_role,
]);

// Count total users by gender to build gender labels
foreach ($users_with_role as $user) {
    $gender = trim((string) get_user_meta($user->ID, 'wpum_gender', true));
    $gender_key = $gender !== '' ? strtolower($gender) : 'unspecified';
    $gender_labels[$gender_key] = $gender !== ''
        ? ($gender_translations[$gender_key] ?? $gender)
        : 'Data saknas';
    $total_gender_counts[$gender_key] = ($total_gender_counts[$gender_key] ?? 0) + 1;
}

$count_all_users = count($users_with_role);

uksort($gender_labels, function ($first_key, $second_key) use ($total_gender_counts) {
    $total_comparison = ($total_gender_counts[$second_key] ?? 0) <=> ($total_gender_counts[$first_key] ?? 0);

    return $total_comparison !== 0 ? $total_comparison : strcasecmp($first_key, $second_key);
});

// Build postarea rows with gender distribution
$area_labels = ['unspecified' => 'Data saknas'];
$area_gender_counts = []; // 2D array: [area_key][gender_key] = count

// Count users by area and gender
foreach ($users_with_role as $user) {
    $area = trim((string) get_user_meta($user->ID, 'wpum_postarea', true));
    $area_key = $area !== '' ? $area : 'unspecified';
    $area_labels[$area_key] = $area !== '' ? $area : 'Data saknas';

    $gender = trim((string) get_user_meta($user->ID, 'wpum_gender', true));
    $gender_key = $gender !== '' ? strtolower($gender) : 'unspecified';

    if (!isset($area_gender_counts[$area_key])) {
        $area_gender_counts[$area_key] = [];
    }
    $area_gender_counts[$area_key][$gender_key] = ($area_gender_counts[$area_key][$gender_key] ?? 0) + 1;
}

uksort($area_labels, function ($first_key, $second_key) use ($area_gender_counts) {
    $total_first = array_sum($area_gender_counts[$first_key] ?? []);
    $total_second = array_sum($area_gender_counts[$second_key] ?? []);
    return $total_second <=> $total_first;
});
?>
	
<!-- Output postarea table with gender distribution -->
<div class="columns">
    <div class="column1"><h3>📍 Postområden</h3></div>
    <div class="column2"><?php echo $count_all_users; ?> medlemmar (<?php echo ($selected_year === 'all') ? 'Alla år' : $selected_year; ?>) - Roll: <?php echo esc_html($selected_role); ?></div>
</div>
<hr>

<table class="admin-table">
    <thead>
        <tr>
            <th>Postområde</th>
            <?php foreach ($gender_labels as $gender_key => $gender_label) : ?>
                <th style="width: 100px; text-align: center;"><?php echo $gender_label; ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($area_labels as $area_key => $area_label) : ?>
            <tr>
                <td><?php echo $area_label; ?></td>
                <?php foreach ($gender_labels as $gender_key => $gender_label) : ?>
                    <td style="width: 80px; text-align: center;"><?php echo isset($area_gender_counts[$area_key][$gender_key]) ? $area_gender_counts[$area_key][$gender_key] : 0; ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        <!-- Total row -->
        <tr style="font-weight: bold; border-top: 2px solid #333;">
            <td>Totalt</td>
            <?php foreach ($gender_labels as $gender_key => $gender_label) : ?>
                <td style="width: 80px; text-align: center;"><?php echo isset($total_gender_counts[$gender_key]) ? $total_gender_counts[$gender_key] : 0; ?></td>
            <?php endforeach; ?>
        </tr>
    </tbody>
</table>

<?php if ($can_populate_postarea) : ?>

<div class="admin-block">
    <h5>😈 Uppdatera postområden</h5>
<hr>
<p class="small">💡 Endast for webmaster.</p>

    <form method="post">
        <?php wp_nonce_field('loopis_populate_postarea'); ?>
        <!-- This button fills only missing wpum_postarea values. -->
        <button type="submit" class="orange small" name="loopis_populate_postarea" value="1" onclick="return confirm('Detta kompletterar saknade postområden. Vill du fortsätta?');">
            Komplettera
        </button>
        <p class="info">Kompletterar saknade postområden.</p>
        <!-- This button recalculates and overwrites existing values. -->
        <button type="submit" class="red small" name="loopis_populate_postarea" value="force" onclick="return confirm('Detta skriver över befintliga postområden. Vill du fortsätta?');">
            Uppdatera
        </button>
        <p class="info">Uppdaterar alla postområden.</p>
    </form>
</div>
<?php endif; ?>

<?php if ($postarea_update_output !== '') : ?>
    <pre><?php echo esc_html($postarea_update_output); ?></pre>
<?php endif; ?>