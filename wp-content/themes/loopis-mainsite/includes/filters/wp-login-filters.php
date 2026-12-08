<?php
/**
 * Customized multisite user login on /wp-login.php
 * 
 * Created by CoPilot, prompted by Johan.
 */

// Skip loading login-only hooks on non-login requests.
$loopis_current_script = isset($_SERVER['SCRIPT_NAME']) ? (string) wp_unslash($_SERVER['SCRIPT_NAME']) : '';
$loopis_is_login_request = (isset($GLOBALS['pagenow']) && 'wp-login.php' === $GLOBALS['pagenow']) || false !== strpos($loopis_current_script, 'wp-login.php');
if (!$loopis_is_login_request) {
    return;
}

// Render a named slot from dedicated templates in templates/wp-login.
function loopis_login_render_template_slot($slot) {
    $slot_map = array(
        'message' => 'loopis-login-title.php',
        'custom_html_1' => 'loopis-login-custom-1.php',
        'custom_html_2' => 'loopis-login-custom-2.php',
    );

    $template_file = isset($slot_map[$slot]) ? $slot_map[$slot] : '';
    if ('' === $template_file) {
        return '';
    }

    $template = get_stylesheet_directory() . '/templates/wp-login/' . $template_file;
    if (!file_exists($template)) {
        return '';
    }

    ob_start();
    include $template;

    return trim((string) ob_get_clean());
}


// Enqueue LOOPIS styles for /wp-login.php
function loopis_login_enqueue_assets() {

    wp_enqueue_style('loopis-mainsite-style', LOOPIS_SUBSITE_URI . '/assets/css/base.css', array(), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/base.css'));
    wp_enqueue_style('loopis-mainsite-responsive', LOOPIS_SUBSITE_URI . '/assets/css/responsive.css', array('loopis-mainsite-style'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/responsive.css'));
    wp_enqueue_style('loopis-mainsite-fa', LOOPIS_MAINSITE_URI . '/assets/fonts/css/fontawesome.min.css', array(), LOOPIS_MAINSITE_VERSION);
    wp_enqueue_style('loopis-mainsite-fa-solid', LOOPIS_MAINSITE_URI . '/assets/fonts/css/solid.min.css', array('loopis-mainsite-fa'), LOOPIS_MAINSITE_VERSION);
    wp_enqueue_style('loopis-mainsite-forms', LOOPIS_SUBSITE_URI . '/assets/css/forms.css', array('loopis-mainsite-style'), filemtime(LOOPIS_SUBSITE_DIR . '/assets/css/forms.css'));
    wp_enqueue_style('loopis-mainsite-login', LOOPIS_MAINSITE_URI . '/assets/css/wp-login.css', array('loopis-mainsite-forms'), filemtime(LOOPIS_MAINSITE_DIR . '/assets/css/wp-login.css'));
    // Enqueue our font (because Safari needs it to be in the head and wp-login.php doesn't use wp_head).)
    wp_enqueue_style('loopis-mainsite-google-fonts', 'https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,300;0,400;0,600;1,300;1,400&subset=latin&display=swap', array(), null );

    }
add_action('login_enqueue_scripts', 'loopis_login_enqueue_assets');

// Set logo link target on login page.
function loopis_login_set_headerurl() {
    return home_url('/start/');
}
add_filter('login_headerurl', 'loopis_login_set_headerurl');

// Set logo link title text on login page.
function loopis_login_set_headertext() {
    return 'Logga in';
}
add_filter('login_headertext', 'loopis_login_set_headertext');

/**
 * Redirect all users after login unless an explicit redirect target is provided.
 */
function loopis_login_set_redirect($redirect_to, $requested_redirect_to, $user) {
    if (!($user instanceof WP_User)) {
        return $redirect_to;
    }

    if (!empty($requested_redirect_to)) {
        return $requested_redirect_to;
    }

    return home_url('/start/');
}
add_filter('login_redirect', 'loopis_login_set_redirect', 10, 3);

// Inject LOOPIS heading and helper text above the login form.
function loopis_login_inject_message($message) {
    $action = isset($_REQUEST['action']) ? sanitize_key($_REQUEST['action']) : 'login';
    $supported_actions = array('login', 'lostpassword', 'rp', 'resetpass', 'register');
    if (!in_array($action, $supported_actions, true)) {
        return $message;
    }

    $template_message = loopis_login_render_template_slot('message');

    if ('' === $template_message) {
        $template_message = '<h1>👤 Logga in</h1><hr><p class="small">💡 För medlemmar.</p>';
    }

    return $template_message . $message;
}
add_filter('login_message', 'loopis_login_inject_message');

// wp-login.php uses login_head/login_footer, so load Twemoji through login_head.
add_action('login_head', 'use_twemoji');

// Optional custom HTML block rendered between "Forgot password" and register link.
function loopis_login_render_custom_block_1() {
    $template_html = loopis_login_render_template_slot('custom_html_1');
    return $template_html;
}

// Optional custom HTML block rendered between register link and back-to-blog.
function loopis_login_render_custom_block_2() {
    $template_html = loopis_login_render_template_slot('custom_html_2');
    return $template_html;
}

// Post-process login page markup to add icons and improve nav/button structure.
function loopis_login_render_nav_icons() {
    ?>
    <script type="text/javascript">
    (function() {
        var customHtml1 = <?php echo wp_json_encode(loopis_login_render_custom_block_1()); ?>;
        var customHtml2 = <?php echo wp_json_encode(loopis_login_render_custom_block_2()); ?>;
        var nav = document.getElementById('nav');
        var registerLink = null;
        var lostPasswordLink = null;
        var backToBlogLink = document.querySelector('#backtoblog a');
        var linksContainer = document.getElementById('loopis-login-links');
        var customHtmlBlock1 = document.getElementById('loopis-login-custom-html-1');
        var customHtmlBlock2 = document.getElementById('loopis-login-custom-html-2');
        var registerParagraph = document.getElementById('loopis-login-register');
        var lostPasswordParagraph = document.getElementById('loopis-login-lostpassword');
        var backToBlog = document.getElementById('backtoblog');
        var rememberMe = document.getElementById('rememberme');
        var languageSubmit = document.querySelector('#language-switcher input.button[type="submit"]');
        var languageButton = document.querySelector('#language-switcher button.button[type="submit"]');

        function findNavLink(selectors) {
            var i;
            var link;

            for (i = 0; i < selectors.length; i++) {
                link = document.querySelector(selectors[i]);
                if (link) {
                    return link;
                }
            }

            return null;
        }

        registerLink = findNavLink([
            '#nav a.wp-login-register',
            '#nav a[href*="wp-signup.php"]',
            '#nav a[href*="action=register"]'
        ]);

        lostPasswordLink = findNavLink([
            '#nav a.wp-login-lost-password',
            '#nav a[href*="action=lostpassword"]',
            '#nav a[href*="action=retrievepassword"]'
        ]);

        function wrapInMegaLink(link) {
            if (!link || (link.parentElement && link.parentElement.classList.contains('mega-link'))) {
                return;
            }

            var wrapper = document.createElement('span');
            wrapper.className = 'mega-link';
            link.parentNode.insertBefore(wrapper, link);
            wrapper.appendChild(link);
        }

        function getMegaLinkNode(link) {
            if (link && link.parentElement && link.parentElement.classList.contains('mega-link')) {
                return link.parentElement;
            }

            return link;
        }

        // Keep "Remember me" checked by default on the login form.
        if (rememberMe && !rememberMe.checked) {
            rememberMe.checked = true;
        }

        // Prefix action links with icons once.
        if (registerLink && !registerLink.dataset.loopisEmojiApplied) {
            registerLink.prepend(document.createTextNode('📋 '));
            registerLink.dataset.loopisEmojiApplied = '1';
        }

        if (lostPasswordLink && !lostPasswordLink.dataset.loopisEmojiApplied) {
            lostPasswordLink.prepend(document.createTextNode('🤔 '));
            lostPasswordLink.dataset.loopisEmojiApplied = '1';
        }

        wrapInMegaLink(registerLink);
        wrapInMegaLink(lostPasswordLink);
        wrapInMegaLink(backToBlogLink);

        // Move register link into its own paragraph.
        if (registerLink && !registerParagraph) {
            registerParagraph = document.createElement('p');
            registerParagraph.id = 'loopis-login-register';
            registerParagraph.appendChild(getMegaLinkNode(registerLink));
        }

        // Move lost-password link into its own paragraph.
        if (lostPasswordLink && !lostPasswordParagraph) {
            lostPasswordParagraph = document.createElement('p');
            lostPasswordParagraph.id = 'loopis-login-lostpassword';
            lostPasswordParagraph.appendChild(getMegaLinkNode(lostPasswordLink));
        }

        // Build and order a dedicated block below the form.
        if ((registerParagraph || lostPasswordParagraph) && !linksContainer) {
            linksContainer = document.createElement('div');
            linksContainer.id = 'loopis-login-links';

            if (backToBlog) {
                backToBlog.insertAdjacentElement('beforebegin', linksContainer);
            } else if (nav) {
                nav.insertAdjacentElement('afterend', linksContainer);
            }
        }

        if (linksContainer) {
            if (lostPasswordParagraph) {
                linksContainer.appendChild(lostPasswordParagraph);
            }

            if (!customHtmlBlock1 && customHtml1) {
                customHtmlBlock1 = document.createElement('div');
                customHtmlBlock1.id = 'loopis-login-custom-html-1';
                customHtmlBlock1.className = 'loopis-login-custom-html';
            }

            if (customHtmlBlock1) {
                customHtmlBlock1.innerHTML = customHtml1;
                linksContainer.appendChild(customHtmlBlock1);
            }

            if (registerParagraph) {
                linksContainer.appendChild(registerParagraph);
            }

            if (!customHtmlBlock2 && customHtml2) {
                customHtmlBlock2 = document.createElement('div');
                customHtmlBlock2.id = 'loopis-login-custom-html-2';
                customHtmlBlock2.className = 'loopis-login-custom-html';
            }

            if (customHtmlBlock2) {
                customHtmlBlock2.innerHTML = customHtml2;
                linksContainer.appendChild(customHtmlBlock2);
            }
        }

        // Remove default nav paragraph to get rid of core separator formatting.
        if (nav && (registerParagraph || lostPasswordParagraph)) {
            nav.remove();
        }

        // Replace input submit with button so emoji becomes a parseable text node.
        if (languageSubmit && !languageButton) {
            var replacementButton = document.createElement('button');
            replacementButton.type = 'submit';
            replacementButton.className = languageSubmit.className;
            replacementButton.textContent = '🌍 ' + languageSubmit.value;
            languageSubmit.parentNode.replaceChild(replacementButton, languageSubmit);
            languageButton = replacementButton;
        }

        // Parse newly inserted/moved content so LOOPIS Twemoji rules apply.
        if (linksContainer && window.twemoji) {
            twemoji.parse(linksContainer, {
                folder: 'svg',
                ext: '.svg'
            });
        }

        if (languageButton && window.twemoji) {
            twemoji.parse(languageButton, {
                folder: 'svg',
                ext: '.svg'
            });
        }
    }());
    </script>
    <?php
}
add_action('login_footer', 'loopis_login_render_nav_icons');

// Translate "Register" link text to Swedish on the login page.
function loopis_login_translate_register_text($translated, $text, $domain) {
    if ('Register' === $text && 'default' === $domain) {
        return 'Bli medlem';
    }
    return $translated;
}
add_filter('gettext', 'loopis_login_translate_register_text', 10, 3);

/**
 * Style forgot-password email as LOOPIS HTML mail.
 */
function loopis_mainsite_style_password_reset_email($defaults, $key, $user_login, $user_data) {
    loopis_get_mail();

    $reset_url = add_query_arg(
        array(
            'action' => 'rp',
            'key' => $key,
            'login' => rawurlencode((string) $user_login),
        ),
        network_site_url('wp-login.php', 'login')
    );

    $first_name = '';
    if ($user_data instanceof WP_User) {
        $first_name = (string) get_user_meta((int) $user_data->ID, 'first_name', true);
    }

    $message = loopis_password_reset_mail($first_name, $reset_url);
    $message .= loopis_mail_footer();

    $defaults['subject'] = '🔑 Återställ ditt lösenord på LOOPIS';
    $defaults['message'] = $message;
    $defaults['headers'] = loopis_mail_headers();

    return $defaults;
}
add_filter('retrieve_password_notification_email', 'loopis_mainsite_style_password_reset_email', 10, 4);
