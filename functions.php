<?php
define('FARALLON_VERSION', wp_get_theme()->get('Version'));
define('FARALLON_SETTING_KEY', 'farallon_setting');
if (!defined('FARALLO_SETTING_KEY')) {
    define('FARALLO_SETTING_KEY', FARALLON_SETTING_KEY);
}
define('FARALLON_POST_LIKE_KEY', '_postlike');
define('FARALLON_POST_VIEW_KEY', 'views');
define('FARALLON_ARCHIVE_VIEW_KEY', 'views');

function farallon_setup()
{
    load_theme_textdomain('Farallon', get_template_directory() . '/languages');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));
    add_theme_support('title-tag');
    add_theme_support('post-formats', array('status'));
    add_theme_support('post-thumbnails');
    register_nav_menu('farallon', 'farallon');
    register_nav_menu('farallon_footer', 'farallon_footer');
}

add_action('after_setup_theme', 'farallon_setup');

require_once get_template_directory() . '/modules/setting.php';
require_once get_template_directory() . '/modules/base.php';
require_once get_template_directory() . '/modules/comment.php';
require_once get_template_directory() . '/modules/widget.php';
require_once get_template_directory() . '/modules/update.php';
require_once get_template_directory() . '/modules/scripts.php';
