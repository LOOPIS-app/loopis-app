<?php
/**
 * General mass-mail sending.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

require_once __DIR__ . '/loopis-mail-formatting.php';

function loopis_mass_mail_test(string $mail_content, string $mail_subject): bool {
    $user = wp_get_current_user();
    $mail = loopis_mass_mail_body($mail_content) . loopis_mail_footer();
    $sent = wp_mail(
        $user->user_email,
        $mail_subject,
        $mail,
        loopis_mail_headers()
    );

    if (!$sent) {
        error_log('WordPress could not send test email to user ID ' . $user->ID);
    }

    return $sent;
}

function loopis_mass_mail_send(string $mail_content, string $mail_subject, string $role): void {
    $mail = loopis_mass_mail_body($mail_content) . loopis_mail_footer();
    $batch_size = 50;
    $offset = 0;

    do {
        $users = get_users([
            'number'     => $batch_size,
            'blog_id'    => get_current_blog_id(),
            'role'       => $role,
            'offset'     => $offset,
            'orderby'    => 'ID',
            'order'      => 'ASC',
        ]);

        foreach ($users as $user) {
            $sent = wp_mail(
                $user->user_email,
                $mail_subject,
                $mail,
                loopis_mail_headers()
            );

            if (!$sent) {
                error_log('WordPress could not send to user ID ' . $user->ID);
            }
        }

        usleep(100000);

        $offset += $batch_size;
    } while (count($users) === $batch_size);
}

function loopis_mass_mail_body(string $mail_content): string {
    $safe_mail_content = loopis_mail_paragraphs($mail_content);
    $location = esc_html(get_blog_details()->blogname ?? 'Sverige');

    return '<div style="max-width: 500px; margin: 0 auto; padding: 5px; text-align: center; font-size: 16px;">
        <div style="line-height: 0;"><img src="https://loopis.app/wp-content/themes/loopis-subsite/assets/img/LOOPIS_mail_header.png" alt="LOOPIS logotyp" width="240" /></div>
        <p style="color: #777; font-size: 14px; margin-top: 0; padding-top: 0;">📍' . $location . '<span style="color: white;">. </span></p>
        <div id="message" style="white-space: pre-wrap;">' . $safe_mail_content . '</div>
    </div>';
}
