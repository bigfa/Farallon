<?php

class farallonSetting
{
    public $config = [];
    private $settings = null;

    function __construct($config = [])
    {
        if (!empty($config)) {
            $this->config = $config;
        }
        add_action('init', [$this, 'init_config']);
        add_action('admin_menu', [$this, 'setting_menu']);
        add_action('admin_enqueue_scripts', [$this, 'setting_scripts']);
        add_action('wp_ajax_farallon_setting', array($this, 'setting_callback'));
    }

    public function init_config()
    {
        if (empty($this->config)) {
            $this->config = $this->build_config();
        }
    }

    public function get_config()
    {
        if (empty($this->config)) {
            $this->config = $this->build_config();
        }
        return $this->config;
    }

    private function build_config()
    {
        return [
            "header" => [
                [
                    'id' => 'basic',
                    'title' => __('Basic Setting', 'Farallon'),
                    'icon' => 'basic'
                ],
                [
                    'id' => 'feature',
                    'title' => __('Feature Setting', 'Farallon'),
                    'icon' => 'slider'
                ],
                [
                    'id' => 'singular',
                    'title' => __('Singular Setting', 'Farallon'),
                    'icon' => 'feature'
                ],
                [
                    'id' => 'meta',
                    'title' => __('SNS Setting', 'Farallon'),
                    'icon' => 'social-contact'
                ],
                [
                    'id' => 'custom',
                    'title' => __('Custom Setting', 'Farallon'),
                    'icon' => 'interface'
                ]
            ],
            "body" => [
                [
                    'id' => 'basic',
                    'content' => [
                        [
                            'type' => 'textarea',
                            'name' => 'description',
                            'sanitize' => 'textarea',
                            'label' => __('Description', 'Farallon'),
                            'description' => __('Site description', 'Farallon'),
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'headcode',
                            'sanitize' => 'raw_html',
                            'label' => __('Headcode', 'Farallon'),
                            'description' => __('You can add content to the head tag, such as site verification tags, and so on.', 'Farallon'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'logo',
                            'sanitize' => 'url',
                            'label' => __('Logo', 'Farallon'),
                            'description' => __('Logo address, preferably in a square shape.', 'Farallon'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'og_default_thumb',
                            'sanitize' => 'url',
                            'label' => __('Og default thumb', 'Farallon'),
                            'description' => __('Og meta default thumb address.', 'Farallon'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'favicon',
                            'sanitize' => 'url',
                            'label' => __('Favicon', 'Farallon'),
                            'description' => __('Favicon address', 'Farallon'),
                        ],
                        [
                            'type' => 'input',
                            'name' => 'title_sep',
                            'sanitize' => 'text',
                            'label' => __('Title sep', 'Farallon'),
                            'description' => __('Default is', 'Farallon') . ' <code>-</code>',
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'disable_block_css',
                            'label' => __('Disable block css', 'Farallon'),
                            'description' => __('Do not load block-style files.', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'gravatar_proxy',
                            'sanitize' => 'host',
                            'label' => __('Gravatar proxy', 'Farallon'),
                            'description' => __('Gravatar proxy domain,like <code>cravatar.cn</code>', 'Farallon'),
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'rss_tag',
                            'sanitize' => 'raw_html',
                            'label' => __('RSS Tag', 'Farallon'),
                            'description' => __('You can add tag in rss to verify follow.', 'Farallon'),
                        ],
                    ]
                ],
                [
                    'id' => 'feature',
                    'docs' => 'https://docs.wpista.com/config/feature.html',
                    'content' => [
                        [
                            'type' => 'switch',
                            'name' => 'auto_update',
                            'label' => __('Update notice', 'Farallon'),
                            'description' => __('Get theme update notice.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'clean_mode',
                            'label' => __('Clean Mode', 'Farallon'),
                            'description' => __('Disable gradient effect.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'upyun',
                            'label' => __('Upyun CDN', 'Farallon'),
                            'description' => __('Make sure all images are uploaded to Upyun, otherwise thumbnails may not display properly.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'oss',
                            'label' => __('Aliyun OSS CDN', 'Farallon'),
                            'description' => __('Make sure all images are uploaded to Aliyun OSS, otherwise thumbnails may not display properly.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'qiniu',
                            'label' => __('Qiniu OSS CDN', 'Farallon'),
                            'description' => __('Make sure all images are uploaded to Qiniu OSS, otherwise thumbnails may not display properly.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'darkmode',
                            'label' => __('Dark Mode', 'Farallon'),
                            'description' => __('Enable dark mode', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'default_thumbnail',
                            'sanitize' => 'url',
                            'label' => __('Default thumbnail', 'Farallon'),
                            'description' => __('Default thumbnail address', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'back2top',
                            'label' => __('Back to top', 'Farallon'),
                            'description' => __('Enable back to top', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'loadmore',
                            'label' => __('Load more', 'Farallon'),
                            'description' => __('Enable load more', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_author',
                            'label' => __('Author info', 'Farallon'),
                            'description' => __('Enable author info in homepage', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_cat',
                            'label' => __('Category info', 'Farallon'),
                            'description' => __('Enable category info in homepage', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_like',
                            'label' => __('Like info', 'Farallon'),
                            'description' => __('Enable like info in homepage', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_readtime',
                            'label' => __('Read time info', 'Farallon'),
                            'description' => __('Enable read time info in homepage', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'home_image_count',
                            'label' => __('Image count', 'Farallon'),
                            'description' => __('Show image count of the post', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'hide_home_cover',
                            'label' => __('Hide home cover', 'Farallon'),
                            'description' => __('Hide home cover', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'always_home_cover',
                            'label' => __('Always home cover', 'Farallon'),
                            'description' => __('Always show cover for a post.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'exclude_status',
                            'label' => __('Exclude status', 'Farallon'),
                            'description' => __('Exclude post type status in homepage', 'Farallon')
                        ],
                    ]
                ],
                [
                    'id' => 'singular',
                    'content' => [
                        [
                            'type' => 'switch',
                            'name' => 'bio',
                            'label' => __('Author bio', 'Farallon'),
                            'description' => __('Enable author bio', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'author_sns',
                            'label' => __('Author sns icons', 'Farallon'),
                            'description' => __('Show author sns icons, will not show when author bio is off.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'related',
                            'label' => __('Related posts', 'Farallon'),
                            'description' => __('Enable related posts', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'postlike',
                            'label' => __('Post like', 'Farallon'),
                            'description' => __('Enable post like', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'post_navigation',
                            'label' => __('Post navigation', 'Farallon'),
                            'description' => __('Enable post navigation', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'show_copylink',
                            'label' => __('Copy link', 'Farallon'),
                            'description' => __('Enable copy link', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'category_card',
                            'label' => __('Category card', 'Farallon'),
                            'description' => __('Show post category info after post.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'show_parent',
                            'label' => __('Show parent comment', 'Farallon'),
                            'description' => __('Enable show parent comment', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'toc',
                            'label' => __('Table of content', 'Farallon'),
                            'description' => __('Enable table of content', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'toc_start',
                            'sanitize' => 'heading_level',
                            'label' => __('Start heading', 'Farallon'),
                            'description' => __('Start heading,default h3', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'show_author',
                            'label' => __('Post Author', 'Farallon'),
                            'description' => __('Show post author tip in comment', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'disable_comment_link',
                            'label' => __('Disable comment link', 'Farallon'),
                            'description' => __('Disable comment author url', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'no_reply_text',
                            'sanitize' => 'text',
                            'label' => __('No reply text', 'Farallon'),
                            'description' => __('Text display when no comment in current post.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'friend_icon',
                            'label' => __('Friend icon', 'Farallon'),
                            'description' => __('Show icon when comment author url is in blogroll.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'image_zoom',
                            'label' => __('Post image zoom', 'Farallon'),
                            'description' => __('Zoom image when a tag link to image url.', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'update_time',
                            'label' => __('Post update time', 'Farallon'),
                            'description' => __('Show the last update time of post.', 'Farallon')
                        ],
                    ]
                ],
                [
                    'id' => 'meta',
                    'docs' => 'https://docs.wpista.com/config/sns.html',
                    'content' => [
                        [
                            'type' => 'switch',
                            'name' => 'footer_sns',
                            'label' => __('Footer SNS Icons', 'Farallon'),
                            'description' => __('Show sns icons in footer, if this setting is on, the footer menu won\'t be displayed.', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'telegram',
                            'sanitize' => 'url',
                            'label' => __('Telegram', 'Farallon'),
                            'description' => __('Telegram link', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'email',
                            'sanitize' => 'email',
                            'label' => __('Email', 'Farallon'),
                            'description' => __('Your email address', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'instagram',
                            'sanitize' => 'url',
                            'label' => __('Instagram', 'Farallon'),
                            'description' => __('Instagram link', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'twitter',
                            'sanitize' => 'url',
                            'label' => __('Twitter', 'Farallon'),
                            'description' => __('Twitter link', 'Farallon')
                        ],
                        [
                            'type' => 'switch',
                            'name' => 'rss',
                            'label' => __('RSS', 'Farallon'),
                            'description' => __('RSS link', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'github',
                            'sanitize' => 'url',
                            'label' => __('Github', 'Farallon'),
                            'description' => __('Github link', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'discord',
                            'sanitize' => 'url',
                            'label' => __('Discord', 'Farallon'),
                            'description' => __('Discord link', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'mastodon',
                            'sanitize' => 'url',
                            'label' => __('Mastodon', 'Farallon'),
                            'description' => __('Mastodon link', 'Farallon')
                        ],
                        [
                            'type' => 'input',
                            'name' => 'threads',
                            'sanitize' => 'url',
                            'label' => __('Threads', 'Farallon'),
                            'description' => __('Threads link', 'Farallon')
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'custom_sns',
                            'sanitize' => 'raw_html',
                            'label' => __('Custom', 'Farallon'),
                            'description' => __('Custom sns link,use html.', 'Farallon')
                        ],
                    ]
                ],
                [
                    'id' => 'custom',
                    'content' => [
                        [
                            'type' => 'textarea',
                            'name' => 'css',
                            'sanitize' => 'raw_code',
                            'label' => __('CSS', 'Farallon'),
                            'description' => __('Custom CSS', 'Farallon')
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'javascript',
                            'sanitize' => 'raw_code',
                            'label' => __('Javascript', 'Farallon'),
                            'description' => __('Custom Javascript', 'Farallon')
                        ],
                        [
                            'type' => 'textarea',
                            'name' => 'copyright',
                            'sanitize' => 'raw_html',
                            'label' => __('Copyright', 'Farallon'),
                            'description' => __('Custom footer content', 'Farallon')
                        ],
                    ]
                ],
            ]
        ];
    }

    private function sanitize_settings($raw)
    {
        $config = $this->get_config();
        $existing = $this->get_setting();
        if (!is_array($existing)) {
            $existing = [];
        }
        $sanitized = [];
        $can_unfiltered = current_user_can('unfiltered_html');

        foreach ($config['body'] as $section) {
            if (empty($section['content']) || !is_array($section['content'])) {
                continue;
            }
            foreach ($section['content'] as $field) {
                $name = $field['name'];
                $type = $field['type'];
                $mode = isset($field['sanitize']) ? $field['sanitize'] : 'text';

                if ($type === 'switch') {
                    $sanitized[$name] = (!empty($raw[$name]) && (string)$raw[$name] !== '0') ? 1 : 0;
                    continue;
                }

                $value = isset($raw[$name]) && is_scalar($raw[$name]) ? wp_unslash((string)$raw[$name]) : '';

                switch ($mode) {
                    case 'url':
                        $sanitized[$name] = esc_url_raw(trim($value));
                        break;
                    case 'email':
                        $sanitized[$name] = sanitize_email(trim($value));
                        break;
                    case 'host':
                        $host = trim($value);
                        $host = preg_replace('#^https?://#i', '', $host);
                        $host = trim($host, " \t\n\r\0\x0B/");
                        $sanitized[$name] = sanitize_text_field($host);
                        break;
                    case 'heading_level':
                        $digits = preg_replace('/[^0-9]/', '', $value);
                        if ($digits === '') {
                            $sanitized[$name] = '';
                        } else {
                            $sanitized[$name] = (string)max(1, min(6, (int)$digits));
                        }
                        break;
                    case 'textarea':
                        $sanitized[$name] = sanitize_textarea_field($value);
                        break;
                    case 'raw_html':
                        $sanitized[$name] = $can_unfiltered ? $value : wp_kses_post($value);
                        break;
                    case 'raw_code':
                        if ($can_unfiltered) {
                            $sanitized[$name] = $value;
                        } else {
                            $sanitized[$name] = isset($existing[$name]) ? $existing[$name] : '';
                        }
                        break;
                    case 'text':
                    default:
                        $sanitized[$name] = sanitize_text_field($value);
                        break;
                }
            }
        }

        return $sanitized;
    }

    function setting_callback()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json([
                'code' => 403,
                'message' => __('Unauthorized.', 'Farallon'),
            ], 403);
        }

        if (!check_ajax_referer('farallon_setting_save', '_wpnonce', false)) {
            wp_send_json([
                'code' => 403,
                'message' => __('Invalid security token. Please refresh the page and try again.', 'Farallon'),
            ], 403);
        }

        if (!isset($_POST[FARALLON_SETTING_KEY]) || !is_array($_POST[FARALLON_SETTING_KEY])) {
            wp_send_json([
                'code' => 400,
                'message' => __('Invalid settings payload.', 'Farallon'),
            ], 400);
        }

        $data = $this->sanitize_settings($_POST[FARALLON_SETTING_KEY]);
        $this->update_setting($data);

        wp_send_json([
            'code' => 200,
            'message' => __('Success', 'Farallon'),
            'data' => $this->get_setting()
        ]);
    }

    function setting_scripts($hook_suffix = '')
    {
        if ($hook_suffix === 'toplevel_page_farallon' || (isset($_GET['page']) && $_GET['page'] === 'farallon')) {
            wp_enqueue_style('farallon-setting', get_template_directory_uri() . '/build/css/setting.min.css', array(), FARALLON_VERSION, 'all');
            wp_enqueue_script('farallon-setting', get_template_directory_uri() . '/build/js/setting.min.js', [], FARALLON_VERSION, true);
            wp_localize_script(
                'farallon-setting',
                'obvInit',
                [
                    'is_single' => false,
                    'post_id' => 0,
                    'restfulBase' => esc_url_raw(rest_url()),
                    'nonce' => wp_create_nonce('farallon_setting_save'),
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'success_message' => __('Setting saved success!', 'Farallon'),
                    'error_message' => __('Failed to save settings.', 'Farallon'),
                    'upload_title' => __('Upload Image', 'Farallon'),
                    'upload_button' => __('Set Image', 'Farallon'),
                ]
            );
        }
    }

    function setting_menu()
    {
        add_menu_page(__('Theme Setting', 'Farallon'), __('Theme Setting', 'Farallon'), 'manage_options', 'farallon', [$this, 'setting_page'], '', 59);
    }

    function setting_page()
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'Farallon'));
        }
        $config = $this->get_config();
    ?>
        <div class="wrap">
            <h2><?php esc_html_e('Theme Setting', 'Farallon'); ?>
                <a href="https://docs.wpista.com/" target="_blank" rel="noopener noreferrer" class="page-title-action"><?php esc_html_e('Documentation', 'Farallon'); ?></a>
            </h2>
            <div class="fSetting--wrap">
                <div class="fSetting--menu">
                    <ul class="nav">
                        <?php foreach ($config['header'] as $val) {
                            $id = $val['id'];
                            $title = $val['title'];
                            $icon = $val['icon'];
                            $class = ($id === 'basic') ? 'active' : '';
                            printf(
                                '<li class="%s"><span id="tab-title-%s"><i class="dashicons-before dashicons-%s"></i>%s</span></li>',
                                esc_attr($class),
                                esc_attr($id),
                                esc_attr($icon),
                                esc_html($title)
                            );
                        } ?>
                    </ul>
                </div>
                <form id="pure-form" method="POST" action="options.php" class="fSetting--form">
                    <?php wp_nonce_field('farallon_setting_save', '_wpnonce'); ?>
                    <?php
                    foreach ($config['body'] as $val) {
                        $id = $val['id'];
                        $class = ($id === 'basic') ? 'div-tab' : 'div-tab hidden';
                    ?>
                        <div id="tab-<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($class); ?>">
                            <?php if (isset($val['docs'])) : ?>
                                <div class="pure-docs">
                                    <a href="<?php echo esc_url($val['docs']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Documentation', 'Farallon'); ?></a>
                                </div>
                            <?php endif; ?>
                            <table class="form-table">
                                <tbody>
                                    <?php
                                    $content = $val['content'];
                                    foreach ($content as $row) {
                                        switch ($row['type']) {
                                            case 'textarea':
                                                $this->setting_textarea($row);
                                                break;

                                            case 'switch':
                                                $this->setting_switch($row);
                                                break;

                                            case 'input':
                                                $this->setting_input($row);
                                                break;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                    <div class="pure-save"><button type="button" id="pure-save" class="button--save"><?php esc_html_e('Save', 'Farallon'); ?></button></div>
                </form>
            </div>
        </div>
    <?php }

    function get_setting($key = null)
    {
        if ($this->settings === null) {
            $setting = get_option(FARALLON_SETTING_KEY);
            $this->settings = is_array($setting) ? $setting : false;
        }

        if (!$this->settings) {
            return false;
        }

        if ($key !== null) {
            if (array_key_exists($key, $this->settings)) {
                return $this->settings[$key];
            } else {
                return false;
            }
        } else {
            return $this->settings;
        }
    }

    function update_setting($setting)
    {
        update_option(FARALLON_SETTING_KEY, $setting);
        $this->settings = is_array($setting) ? $setting : false;
    }

    function empty_setting()
    {
        delete_option(FARALLON_SETTING_KEY);
        $this->settings = false;
    }

    function setting_input($params)
    {
        $default = $this->get_setting($params['name']);
        $default = $default !== false ? (string)$default : '';
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <input type="text" id="pure-setting-<?php echo esc_attr($params['name']); ?>" name="<?php echo esc_attr(sprintf('%s[%s]', FARALLON_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr($default); ?>" class="regular-text">
                <?php printf('<br /><br />%s', wp_kses_post($params['description'])); ?>
            </td>
        </tr>
    <?php }

    function setting_textarea($params)
    {
        $value = $this->get_setting($params['name']);
        $value = $value !== false ? (string)$value : '';
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <textarea name="<?php echo esc_attr(sprintf('%s[%s]', FARALLON_SETTING_KEY, $params['name'])); ?>" id="pure-setting-<?php echo esc_attr($params['name']); ?>" class="large-text code" rows="5" cols="50"><?php echo esc_textarea($value); ?></textarea>
                <?php printf('<br />%s', wp_kses_post($params['description'])); ?>
            </td>
        </tr>
    <?php }

    function setting_switch($params)
    {
        $val = $this->get_setting($params['name']) ? 1 : 0;
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <button type="button" role="switch" aria-checked="<?php echo $val ? 'true' : 'false'; ?>" class="pure-setting-switch<?php if ($val) echo ' active'; ?>" data-id="pure-setting-<?php echo esc_attr($params['name']); ?>">
                    <i></i>
                </button>
                <br />
                <input type="hidden" id="pure-setting-<?php echo esc_attr($params['name']); ?>" name="<?php echo esc_attr(sprintf('%s[%s]', FARALLON_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr((string)$val); ?>" class="regular-text">
                <?php printf('<br />%s', wp_kses_post($params['description'])); ?>
            </td>
        </tr>
<?php }
}
global $farallonSetting;
$farallonSetting = new farallonSetting();
