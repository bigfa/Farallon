<!DOCTYPE html>
<?php global $farallonSetting; ?>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <?php
    $favicon = $farallonSetting->get_setting('favicon')
        ? (string)$farallonSetting->get_setting('favicon')
        : get_template_directory_uri() . '/build/images/favicon.png';
    ?>
    <link type="image/vnd.microsoft.icon" href="<?php echo esc_url($favicon); ?>" rel="shortcut icon">
</head>

<body <?php body_class(''); ?>>
    <?php wp_body_open(); ?>
    <?php if ($farallonSetting->get_setting('darkmode')) : ?>
        <script>
            window.DEFAULT_THEME = "auto";
            if (localStorage.getItem("theme") == null) {
                localStorage.setItem("theme", window.DEFAULT_THEME);
            }
            if (localStorage.getItem("theme") == "dark") {
                document.body.classList.add("dark");
            }
            if (localStorage.getItem("theme") == "auto") {
                document.body.classList.add("auto");
            }
        </script>
    <?php endif; ?>
    <div class="main">
        <header class="fHeader">
            <?php
            $site_name = get_bloginfo('name');
            $logo = $farallonSetting->get_setting('logo');
            ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site--url" aria-label="<?php echo esc_attr($site_name); ?>">
                <?php if ($logo) : ?>
                    <img src="<?php echo esc_url($logo); ?>" class="avatar" alt="<?php echo esc_attr($site_name); ?>" />
                    <span class="u-xs-show"><?php echo esc_html($site_name); ?></span>
                <?php else : ?>
                    <?php echo esc_html($site_name); ?>
                <?php endif; ?>
            </a>
            <div class="fHeader--content">
                <div class="inner">
                    <?php wp_nav_menu(array('theme_location' => 'farallon', 'menu_class' => 'fHeader--menu', 'container' => 'ul', 'fallback_cb' => 'farallon_link_to_menu_editor')); ?>
                    <div class="search--area">
                        <?php get_search_form(); ?>
                    </div>
                </div>
            </div>
            <button type="button" class="fHeader--icon" data-action="show-search" aria-label="<?php esc_attr_e('Search', 'Farallon'); ?>">
                <svg width="25" height="25" aria-hidden="true">
                    <path d="M20.067 18.933l-4.157-4.157a6 6 0 1 0-.884.884l4.157 4.157a.624.624 0 1 0 .884-.884zM6.5 11c0-2.62 2.13-4.75 4.75-4.75S16 8.38 16 11s-2.13 4.75-4.75 4.75S6.5 13.62 6.5 11z">
                    </path>
                </svg>
            </button>
        </header>
