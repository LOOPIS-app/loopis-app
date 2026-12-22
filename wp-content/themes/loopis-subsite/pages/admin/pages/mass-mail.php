<?php
/**
 * Send a mass mail to all users with the selected role in the current blog.
 * 
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

$admin_url = home_url('/admin/');
require_once LOOPIS_SUBSITE_DIR . '/includes/functions/admin-extra/update-setting.php';

if (!function_exists('loopis_mass_mail_send')) {
    loopis_get_mail();
}

$available_roles = wp_roles()->get_names();
$location = get_blog_details()->blogname ?? 'Sverige';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mail-test'])) {
    if (
        !isset($_POST['send_mail_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['send_mail_nonce'])), 'send_mail')
    ) {
        wp_die('You are not allowed to send this email.');
    }

    $token = isset($_POST['mail_send_token'])
        ? sanitize_text_field(wp_unslash($_POST['mail_send_token']))
        : '';

    if (!$token || !add_option('mail_send_' . $token, 'processing', '', false)) {
        wp_die('This email submission has already been processed.');
    }

    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $subject = sanitize_text_field(wp_unslash($_POST['subject'] ?? ''));
    $recipient_role = isset($_POST['recipients'])
        ? sanitize_key(wp_unslash($_POST['recipients']))
        : null;

    if ($recipient_role === null) {
        wp_die('Please select a recipient.');
    }

    if ($recipient_role === '') {
        $recipient_role = null;
    } elseif (!array_key_exists($recipient_role, $available_roles)) {
        wp_die('The selected user role is not available on this site.');
    }

    if (
        !loopis_update_setting('mail_mass_subject', $subject) ||
        !loopis_update_setting('mail_mass_message', $message)
    ) {
        wp_die('Could not save the mass-mail content.');
    }

    $subject = loopis_get_setting('mail_mass_subject');
    $message = loopis_get_setting('mail_mass_message');

    if ($recipient_role === null) {
        loopis_mass_mail_test($message, $subject);
    } else {
        loopis_mass_mail_send($message, $subject, $recipient_role);
    }

    // Redirect so refreshing the result page won't resubmit the form.
    wp_safe_redirect(add_query_arg('mail_sent', '1', wp_get_referer()));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mail-save'])) {
    if (
        !isset($_POST['send_mail_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['send_mail_nonce'])), 'send_mail')
    ) {
        wp_die('You are not allowed to save this email.');
    }
    
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $subject = sanitize_text_field(wp_unslash($_POST['subject'] ?? ''));

    loopis_update_setting('mail_mass_subject', $subject);

    loopis_update_setting('mail_mass_message', $message);
  
    // Redirect so refreshing the result page won't resubmit the form.
    wp_safe_redirect(add_query_arg('mail_sent', '0', wp_get_referer()));
    exit;
}

$role_counts = [];
foreach ($available_roles as $role => $label) {
    $query = new WP_User_Query([
        'blog_id'     => get_current_blog_id(),
        'role'        => $role,
        'count_total' => true,
        'fields'      => 'ID',
    ]);
    $role_counts[$role] = (int) $query->get_total();
}

$current_user_email = wp_get_current_user()->user_email;
$message = $_POST['message'] ?? loopis_get_setting('mail_mass_message');
$subject = $_POST['subject'] ?? loopis_get_setting('mail_mass_subject');
?>
    <h1>✉️ Skicka massmail</h1>
    <hr>
    <p class="small">💡 Här skriver och skickar du ett massmail till användare med vald roll.</p>

    <div class="loopis-form-wrapper">
    <form id="email-form" class="loopis-form" method="post">
        <input type="hidden" name="mail_send_token"value="<?php echo esc_attr(wp_generate_uuid4()); ?>">
        <?php wp_nonce_field('send_mail', 'send_mail_nonce'); ?>
        <label>Mottagare</label>
        <select id="recipients" name="recipients">
            <option value=""><?php echo esc_textarea($current_user_email); ?> (test)</option>
            <?php foreach ($available_roles as $role => $label) : ?>
                <option value="<?php echo esc_attr($role); ?>">
                    <?php echo esc_html($label . ' (' . $role_counts[$role] . ' användare)'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Ämnesrad</label>
        <input type="text" id="subject" name="subject" value="<?php echo esc_textarea($subject); ?>" required maxlength="150"> 

        <label>Meddelande</label>
        <textarea id="message" name="message" rows="5" value="" required><?php echo esc_textarea($message); ?></textarea>

        <div class="actions">
            <button type="submit" class="green" id="mail-save" name="mail-save" value="0">Spara</button>
            <button type="submit" class="red" id="mail-send" name="mail-test" value="1">Skicka</button>
        </div>

        <p class="status" id="status" role="status" aria-live="polite"></p>
    </form>
    </div>
    <section class="preview" id="preview" aria-labelledby="preview-heading">
        <h2 id="preview-heading">Förhandsvisning</h2>
        <p><strong>Till:</strong> <span id="preview-recipients"></span></p>
        <p><strong>Ämnesrad:</strong> <span id="preview-subject"></span></p>
        <hr>
        <div style="max-width: 500px; margin: 0 auto; padding: 5px; text-align: center; font-size: 16px;">
        <div style="line-height: 0;"><img src="https://loopis.app/wp-content/themes/loopis-subsite/assets/img/LOOPIS_mail_header.png" alt="LOOPIS logotyp" width="240" /></div>
        <p style="color: #777; font-size: 14px; margin-top: 0; padding-top: 0;">📍<?php echo esc_html($location); ?></p>
        <div id="preview-message" style="white-space: pre-wrap;"></div>
        </div>
        <?php echo loopis_mail_footer(); ?>
    </section>
    <script>
    const form = document.querySelector("#email-form");
    const preview = document.querySelector("#preview");
    const status = document.querySelector("#status");

    function updatePreview() {
        const recipientSelect = document.querySelector("#recipients");
        document.querySelector("#preview-recipients").textContent =
            recipientSelect.options[recipientSelect.selectedIndex].text;
        document.querySelector("#preview-subject").textContent =
            document.querySelector("#subject").value;
        
        const message = document.querySelector("#message").value;
        const paragraphs = message.split('\n')
            .map(line => line.trim())
            .filter(Boolean)
            .map(line => {
                const paragraph = document.createElement('p');
                paragraph.style.margin = '0 0 10px 0';
                paragraph.textContent = line;
                return paragraph;
            });
        document.querySelector("#preview-message").replaceChildren(...paragraphs);
    }

    updatePreview();

    document.querySelector("#mail-save").addEventListener("click", (event) => {
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }
        updatePreview();
        status.textContent = "Förhandsvisning uppdaterad.";
    });

document.getElementById('email-form').addEventListener('submit', function (event) {
    const recipients = document.getElementById('recipients');
    const button = event.submitter;
    if (button?.value === "1") {
        const message = recipients.value === ''
            ? 'Skicka testmail till dig själv?'
            : `Skicka till ${recipients.options[recipients.selectedIndex].text}?`;

        if (!confirm(message)) {
            event.preventDefault();
        }
    }
});
  </script>