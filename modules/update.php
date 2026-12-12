<?php

function farallon_is_valid_version($version)
{
    return is_string($version) && (bool)preg_match('/^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?$/', $version);
}

function farallon_is_get_new()
{
    $cached = get_transient('farallon_latest');
    if ($cached === 'error') {
        return false;
    }

    if (farallon_is_valid_version($cached)) {
        $latest = $cached;
    } else {
        $response = wp_remote_get('https://v.wpista.com/latest?theme=farallon', array(
            'sslverify' => true,
            'timeout' => 5,
        ));
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            set_transient('farallon_latest', 'error', HOUR_IN_SECONDS);
            return false;
        }

        $decoded = json_decode(wp_remote_retrieve_body($response), true);
        if (!is_array($decoded) || empty($decoded['version']) || !farallon_is_valid_version($decoded['version'])) {
            set_transient('farallon_latest', 'error', HOUR_IN_SECONDS);
            return false;
        }

        $latest = $decoded['version'];
        set_transient('farallon_latest', $latest, DAY_IN_SECONDS);
    }

    return version_compare(FARALLON_VERSION, $latest, '<');
}

function farallon_update_notice()
{
    global $farallonSetting;

    if (!current_user_can('update_themes')) {
        return;
    }

    if (!$farallonSetting->get_setting('auto_update') || !farallon_is_get_new()) {
        return;
    }

    $latest = get_transient('farallon_latest');
    if (!farallon_is_valid_version($latest)) {
        return;
    }

    add_thickbox();
    $update_url = wp_nonce_url(
        admin_url('admin-ajax.php?action=farallon_theme_update&TB_iframe=true&width=772&height=312'),
        'farallon_theme_update'
    );

    printf(
        '<div class="notice notice-info"><p>%s <a class="thickbox" href="%s">%s</a></p></div>',
        sprintf(
            /* translators: 1: latest theme version, 2: current theme version */
            esc_html__('A new version of Farallon (%1$s) is available. Current version: %2$s. Please back up all files before upgrading, as existing theme files will be replaced.', 'Farallon'),
            esc_html($latest),
            esc_html(FARALLON_VERSION)
        ),
        esc_url($update_url),
        esc_html__('Confirm upgrade', 'Farallon')
    );
}
if (is_admin()) {
    add_action('admin_notices', 'farallon_update_notice');
}

add_action('wp_ajax_farallon_theme_update', 'farallon_theme_update_callback');
function farallon_theme_update_callback()
{
    if (!current_user_can('update_themes')) {
        wp_die(esc_html__('You do not have permission to update themes.', 'Farallon'), 403);
    }

    check_admin_referer('farallon_theme_update');

    $version = get_transient('farallon_latest');
    if (!farallon_is_valid_version($version)) {
        wp_die(esc_html__('Invalid theme version metadata.', 'Farallon'), 400);
    }

    include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

    $slug = 'Farallon';
    $theme = $slug;
    $download_link = 'https://github.com/bigfa/Farallon/archive/refs/tags/v' . rawurlencode($version) . '.zip';

    delete_site_transient('update_themes');

    $themes = wp_get_themes();
    $current = (object) array(
        'last_checked' => time(),
        'checked' => array(),
        'response' => array(),
        'translations' => array()
    );

    foreach ($themes as $installed_theme) {
        $current->checked[$installed_theme->get_stylesheet()] = $installed_theme->get('Version');
    }

    $current->response[$slug] = array(
        'theme' => $slug,
        'new_version' => $version,
        'url' => '',
        'package' => $download_link
    );

    set_site_transient('update_themes', $current);

    $title = __('Update Theme');
    $nonce = 'upgrade-theme_' . $slug;
    $url = 'update.php?action=upgrade-theme&theme=' . urlencode($slug);

    $upgrader = new Theme_Upgrader(new Theme_Upgrader_Skin(compact('title', 'nonce', 'url', 'theme')));
    $upgrader->upgrade($slug);

    exit;
}
