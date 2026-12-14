<?php
/**
 * Statistics for members.
 * 
 * To get active/inactive on mainsite we need to use ledger.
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
$gender_labels = ['unspecified' => 'Uppgift saknas'];
$gender_translations = [
    'secret'    => 'Vill ej uppge',
    'female'    => 'Kvinna',
    'male'      => 'Man',
    'nonbinary' => 'Icke-binär',
];

// Initialize gender counts.
$gender_counts = ['unspecified' => 0];
$total_gender_counts = ['unspecified' => 0];

// Fetch all users with the selected role
$users_with_role = get_users([
    'role' => $selected_role,
]);

// Count total users by gender
foreach ($users_with_role as $user) {
    $gender = trim((string) get_user_meta($user->ID, 'wpum_gender', true));
    $gender_key = $gender !== '' ? strtolower($gender) : 'unspecified';
    $gender_labels[$gender_key] = $gender !== ''
        ? ($gender_translations[$gender_key] ?? $gender)
        : 'Uppgift saknas';
    $total_gender_counts[$gender_key] = ($total_gender_counts[$gender_key] ?? 0) + 1;
}

$count_all_users = count($users_with_role);

uksort($gender_labels, function ($first_key, $second_key) use ($total_gender_counts) {
    $total_comparison = ($total_gender_counts[$second_key] ?? 0) <=> ($total_gender_counts[$first_key] ?? 0);

    return $total_comparison !== 0 ? $total_comparison : strcasecmp($first_key, $second_key);
});
?>
	
<!-- Output-->

<div class="columns">
    <div class="column1"><h3>⚧ Kön</h3></div>
    <div class="column2"><?php echo $count_all_users; ?> medlemmar (<?php echo ($selected_year === 'all') ? 'Alla år' : $selected_year; ?>) - Roll: <span class="label"><?php echo esc_html($selected_role); ?></span></div>
</div>
<hr>

<table class="admin-table">
    <thead>
        <tr>
            <th>Kön</th>
            <th>Totalt</th>
            <th>Aktiva</th>
            <th>Inaktiva</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($gender_labels as $gender_key => $gender_label) : ?>
            <tr>
                <td><?php echo $gender_label; ?></td>
                <td><?php echo isset($total_gender_counts[$gender_key]) ? $total_gender_counts[$gender_key] : 0; ?></td>
                <td>-</td>
                <td>-</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
// Build area rows from the users' raw wpum_postarea values.
$area_labels = ['unspecified' => 'Uppgift saknas'];

// Initialize area counts.
$area_counts = ['unspecified' => 0];
$total_area_counts = ['unspecified' => 0];

// Count total users by area
foreach ($users_with_role as $user) {
    $area = trim((string) get_user_meta($user->ID, 'wpum_postarea', true));
    $area_key = $area !== '' ? $area : 'unspecified';
    $area_labels[$area_key] = $area !== '' ? $area : 'Uppgift saknas';
    $total_area_counts[$area_key] = ($total_area_counts[$area_key] ?? 0) + 1;
}

uksort($area_labels, function ($first_key, $second_key) use ($total_area_counts) {
    $total_comparison = ($total_area_counts[$second_key] ?? 0) <=> ($total_area_counts[$first_key] ?? 0);

    return $total_comparison !== 0 ? $total_comparison : strcasecmp($first_key, $second_key);
});
?>

<!-- Output the Area Counts -->
<div class="columns">
    <div class="column1"><h3>📍 Postområden</h3></div>
    <div class="column2"><?php echo $count_all_users; ?> medlemmar (<?php echo ($selected_year === 'all') ? 'Alla år' : $selected_year; ?>) - Roll: <span class="label"><?php echo esc_html($selected_role); ?></span></div>
</div>
<hr>

<table class="admin-table">
    <thead>
        <tr>
            <th>Postområde</th>
            <th>Totalt</th>
            <th>Aktiva</th>
            <th>Inaktiva</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($area_labels as $area_key => $area_label) : ?>
            <tr>
                <td><?php echo $area_label; ?></td>
                <td><?php echo isset($total_area_counts[$area_key]) ? $total_area_counts[$area_key] : 0; ?></td>
                <td>-</td>
                <td>-</td>
            </tr>
        <?php endforeach; ?>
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