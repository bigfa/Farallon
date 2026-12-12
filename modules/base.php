<?php
class farallonBase
{
    public function __construct()
    {
        global $farallonSetting;
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_filter('excerpt_length', array($this, 'excerpt_length'));
        add_filter('excerpt_more', array($this, 'excerpt_more'));
        add_filter('the_excerpt', array($this, 'custom_excerpt_length'), 999);
        add_filter('pre_option_link_manager_enabled', '__return_true');
        add_action('widgets_init', array($this, 'widgets_init'));
        add_action('wp_head', array($this, 'head_output'), 11);
        add_action('edit_category_form_fields', array($this, 'add_category_cover_form_item'));
        add_action('edited_category', array($this, 'update_my_category_fields'), 10, 2);
        add_filter('template_include', array($this, 'category_card_template'), 1);

        if ($farallonSetting->get_setting('toc')) {
            add_filter('the_content', array($this, 'farallon_toc'));
        }
        if ($farallonSetting->get_setting('gravatar_proxy')) {
            add_filter('get_avatar_url', array($this, 'gravatar_proxy'), 10, 3);
        }

        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));

        if ($farallonSetting->get_setting('exclude_status')) {
            add_action('pre_get_posts', array($this, 'exclude_post_format'));
        }
        if ($farallonSetting->get_setting('image_zoom')) {
            add_filter('the_content', array($this, 'image_zoom'));
        }
        if ($farallonSetting->get_setting('rss_tag')) {
            add_action('rss2_head', array($this, 'add_rss_tag'));
        }
        if ($farallonSetting->get_setting('title_sep')) {
            add_filter('document_title_separator', array($this, 'title_separator'));
        }

        add_filter('body_class', array($this, 'add_body_class'));
    }

    function title_separator($sep)
    {
        global $farallonSetting;
        $custom_sep = trim((string)$farallonSetting->get_setting('title_sep'));
        return $custom_sep !== '' ? $custom_sep : $sep;
    }

    function add_body_class($classes)
    {
        global $farallonSetting;
        if ($farallonSetting->get_setting('clean_mode')) {
            $classes[] = 'is-cleanMode';
        }
        return $classes;
    }

    function add_rss_tag()
    {
        global $farallonSetting;
        echo $farallonSetting->get_setting('rss_tag');
    }

    function image_zoom($content)
    {
        $pattern = '/<a([^>]*)href=(["\'])([^"\']+\.(?:bmp|gif|jpeg|jpg|png|webp|avif)(?:\?[^"\']*)?)\2([^>]*)>(.*?)<\/a>/is';
        $result = preg_replace_callback($pattern, function ($matches) {
            $before = $matches[1];
            $quote = $matches[2];
            $url = $matches[3];
            $after = $matches[4];
            $inner = $matches[5];

            if (stripos($before . $after, 'data-action=') !== false) {
                return $matches[0];
            }

            return '<a' . $before . 'href=' . $quote . $url . $quote . ' data-action="imageZoomIn"' . $after . '>' . $inner . '</a>';
        }, $content);

        return $result !== null ? $result : $content;
    }

    function exclude_post_format($query)
    {
        if (!is_admin() && $query->is_home() && $query->is_main_query()) {
            $tax_query = $query->get('tax_query');
            if (!is_array($tax_query)) {
                $tax_query = array();
            }
            $tax_query[] = array(
                'taxonomy' => 'post_format',
                'field' => 'slug',
                'terms' => array('post-format-status'),
                'operator' => 'NOT IN'
            );
            $query->set('tax_query', $tax_query);
        }
    }

    function update_my_category_fields($term_id)
    {
        if (!current_user_can('manage_categories')) {
            return;
        }

        if (
            !isset($_POST['farallon_category_meta_nonce']) ||
            !wp_verify_nonce(wp_unslash($_POST['farallon_category_meta_nonce']), 'farallon_category_meta')
        ) {
            return;
        }

        $cover = isset($_POST['_category_cover']) ? esc_url_raw(trim(wp_unslash($_POST['_category_cover']))) : '';
        if ($cover !== '') {
            update_term_meta($term_id, '_thumb', $cover);
        } else {
            delete_term_meta($term_id, '_thumb');
        }

        if (!empty($_POST['_category_card'])) {
            update_term_meta($term_id, '_card', 1);
        } else {
            delete_term_meta($term_id, '_card');
        }
    }

    function category_card_template($template_path)
    {
        if (is_category()) {
            $category_id = get_queried_object_id();
            $card = get_term_meta($category_id, '_card', true);
            if ($card) {
                $template_path = get_template_directory() . '/category-travel.php';
            }
        }
        return $template_path;
    }

    // Adds the custom cover and card template options to the category editor
    function add_category_cover_form_item($category)
    {
        $cover = (string)get_term_meta($category->term_id, '_thumb', true);
        $card = (bool)get_term_meta($category->term_id, '_card', true);
        wp_nonce_field('farallon_category_meta', 'farallon_category_meta_nonce');
    ?>
        <table class="form-table">
            <tr class="form-field">
                <th scope="row" valign="top"><label for="_category_cover"><?php esc_html_e('Cover', 'Farallon'); ?></label></th>
                <td>
                    <input name="_category_cover" id="_category_cover" type="text" size="40" aria-required="false" value="<?php echo esc_attr($cover); ?>" class="regular-text ltr" />
                    <p class="description"><button type="button" id="upload-categoryCover" class="button"><?php esc_html_e('Upload', 'Farallon'); ?></button></p>
                    <p class="description"><?php esc_html_e('Category cover url.', 'Farallon'); ?></p>
                </td>
            </tr>
            <tr class="form-field">
                <th scope="row"><?php esc_html_e('Card Template', 'Farallon'); ?></th>
                <td>
                    <fieldset>
                        <legend class="screen-reader-text"><span><?php esc_html_e('Card Template', 'Farallon'); ?></span></legend>
                        <label for="_category_card">
                            <input name="_category_card" type="checkbox" id="_category_card" value="1" <?php checked($card, true); ?>>
                            <?php esc_html_e('Use Card Template', 'Farallon'); ?>
                        </label>
                    </fieldset>
                </td>
            </tr>
        </table>
    <?php
    }

    function gravatar_proxy($url, $id_or_email, $args)
    {
        global $farallonSetting;
        $proxy = trim((string)$farallonSetting->get_setting('gravatar_proxy'));
        $proxy = preg_replace('#^https?://#i', '', $proxy);
        $proxy = trim($proxy, '/');
        if ($proxy === '') {
            return $url;
        }
        return str_replace(
            array('www.gravatar.com', 'cn.gravatar.com', '0.gravatar.com', '1.gravatar.com', '2.gravatar.com', 'secure.gravatar.com'),
            $proxy,
            $url
        );
    }

    function farallon_toc($content)
    {
        if (!is_singular() || !in_the_loop() || !is_main_query()) {
            return $content;
        }

        global $farallonSetting;
        $raw_start = (string)$farallonSetting->get_setting('toc_start');
        $digits = preg_replace('/[^0-9]/', '', $raw_start);
        $toc_start = $digits !== '' ? max(1, min(6, (int)$digits)) : 3;

        $items = array();
        $count = 1;
        $pattern = '/<h([' . $toc_start . '-6])(\b[^>]*)>(.*?)<\/h\1>/is';

        $updated_content = preg_replace_callback($pattern, function ($match) use (&$items, &$count) {
            $level = (int)$match[1];
            $attrs = $match[2];
            $inner = $match[3];
            $plain_title = trim(wp_strip_all_tags($inner));

            if ($plain_title === '') {
                return $match[0];
            }

            if (preg_match('/\bid=(["\'])([^"\']+)\1/i', $attrs, $id_match)) {
                $id = $id_match[2];
                $heading_html = $match[0];
            } else {
                $id = 'toc-' . $count;
                $heading_html = sprintf('<h%d%s id="%s">%s</h%d>', $level, $attrs, esc_attr($id), $inner, $level);
            }

            $items[] = array(
                'level' => $level,
                'id' => $id,
                'title' => $plain_title,
            );
            $count++;

            return $heading_html;
        }, $content);

        if (empty($items) || $updated_content === null) {
            return $content;
        }

        $min_level = min(array_column($items, 'level'));
        $toc = '<ul>';
        $prev_level = $min_level;
        $first = true;

        foreach ($items as $item) {
            $level = $item['level'];
            if ($first) {
                if ($level > $prev_level) {
                    $toc .= str_repeat('<li><ul>', $level - $prev_level);
                }
                $first = false;
            } else {
                if ($level > $prev_level) {
                    for ($i = $prev_level; $i < $level; $i++) {
                        $toc .= ($i === $prev_level) ? '<ul>' : '<li><ul>';
                    }
                } elseif ($level < $prev_level) {
                    $toc .= '</li>' . str_repeat('</ul></li>', $prev_level - $level);
                } else {
                    $toc .= '</li>';
                }
            }

            $toc .= sprintf('<li><a href="#%s">%s</a>', esc_attr($item['id']), esc_html($item['title']));
            $prev_level = $level;
        }

        $toc .= '</li>' . str_repeat('</ul></li>', max(0, $prev_level - $min_level)) . '</ul>';

        return '<details class="fArticle--toc" open><summary>' . esc_html__('Table of content', 'Farallon') . '</summary>' . $toc . '</details>' . $updated_content;
    }

    private function get_twitter_handle()
    {
        global $farallonSetting;
        $twitter = trim((string)$farallonSetting->get_setting('twitter'));
        if ($twitter === '') {
            return '';
        }
        if (preg_match('#(?:twitter\.com|x\.com)/@?([A-Za-z0-9_]{1,15})#i', $twitter, $m)) {
            return '@' . $m[1];
        }
        if (preg_match('/^@?([A-Za-z0-9_]{1,15})$/', $twitter, $m)) {
            return '@' . $m[1];
        }
        return '';
    }

    function head_output()
    {
        global $wp, $post, $farallonSetting;
        $current_url = home_url(add_query_arg(array(), $wp->request));
        $description = '';
        $ogmeta = '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
        $ogmeta .= '<meta property="og:url" content="' . esc_url($current_url) . '">' . "\n";

        if (is_singular() && $post instanceof WP_Post) {
            $ID = $post->ID;
            $author = $post->post_author;

            if (has_excerpt($ID)) {
                $description = get_the_excerpt($ID);
            } elseif (get_post_meta($ID, '_description', true)) {
                $description = (string)get_post_meta($ID, '_description', true);
            } else {
                $description = get_the_title($ID) . '，' . __('author', 'Farallon') . ':' . get_the_author_meta('nickname', $author) . '，' . __('published on', 'Farallon') . get_the_date('Y-m-d', $ID);
            }

            $description = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags((string)$description)));
            $og_image = farallon_get_background_image($ID);

            echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            if ($og_image) {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($og_image) . '">' . "\n";
            }
            $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:type" content="article">' . "\n";

            $twitter_meta = '<meta name="twitter:card" content="summary_large_image">' . "\n";
            if ($og_image) {
                $twitter_meta .= '<meta name="twitter:image:src" content="' . esc_url($og_image) . '">' . "\n";
            }
            $twitter_handle = $this->get_twitter_handle();
            if ($twitter_handle !== '') {
                $twitter_meta .= '<meta name="twitter:site" content="' . esc_attr($twitter_handle) . '">' . "\n";
            }
            $twitter_meta .= '<meta name="twitter:title" content="' . esc_attr(get_the_title($ID)) . '">' . "\n";
            $twitter_meta .= '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
            echo $twitter_meta;
        } else {
            if (is_home()) {
                $description = (string)$farallonSetting->get_setting('description');
            } elseif (is_category()) {
                $description = single_cat_title('', false) . ' - ' . trim(wp_strip_all_tags((string)category_description()));
            } elseif (is_tag()) {
                $description = trim(wp_strip_all_tags((string)tag_description()));
            } else {
                $description = (string)$farallonSetting->get_setting('description');
            }

            $description = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($description)));
            $description = mb_substr($description, 0, 220, 'utf-8');

            $default_thumb = $farallonSetting->get_setting('og_default_thumb');
            if ($default_thumb) {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($default_thumb) . '">' . "\n";
            }
            if ($description !== '') {
                $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
                echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            }
            $ogmeta .= '<meta property="og:type" content="website">' . "\n";
        }

        echo $ogmeta;

        $headcode = $farallonSetting->get_setting('headcode');
        if ($headcode) {
            echo $headcode . "\n";
        }
    }

    function widgets_init()
    {
        register_sidebar(array(
            'name'          => __('Homepage Top', 'Farallon'),
            'id'            => 'topbar',
            'description'   => __('Homepage Top', 'Farallon'),
            'before_widget' => '<aside id="%1$s" class="fWidget--item %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h3 class="fWidget--title">',
            'after_title'   => '</h3>',
        ));

        register_sidebar(array(
            'name'          => __('Homepage Bottom', 'Farallon'),
            'id'            => 'footerbar',
            'description'   => __('Homepage Bottom', 'Farallon'),
            'before_widget' => '<aside id="%1$s" class="fWidget--item %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h3 class="fWidget--title">',
            'after_title'   => '</h3>',
        ));

        register_sidebar(array(
            'name'          => __('Single Page Bottom', 'Farallon'),
            'id'            => 'singlefooterbar',
            'description'   => __('Single Page Bottom', 'Farallon'),
            'before_widget' => '<aside id="%1$s" class="fWidget--item %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h3 class="fWidget--title">',
            'after_title'   => '</h3>',
        ));
    }

    function custom_excerpt_length($excerpt)
    {
        if (has_excerpt()) {
            $excerpt = wp_trim_words(get_the_excerpt(), apply_filters('excerpt_length', 80));
        }
        return $excerpt;
    }

    function excerpt_more($more)
    {
        return '...';
    }

    function excerpt_length($length)
    {
        return 80;
    }

    function admin_enqueue_scripts($hook_suffix = '')
    {
        if (
            in_array($hook_suffix, array('term.php', 'edit-tags.php'), true) &&
            isset($_GET['taxonomy']) &&
            $_GET['taxonomy'] === 'category'
        ) {
            wp_enqueue_media();
            wp_enqueue_script('farallon-category-meta', get_template_directory_uri() . '/build/js/setting.min.js', [], FARALLON_VERSION, true);
            wp_localize_script(
                'farallon-category-meta',
                'obvInit',
                [
                    'is_single' => false,
                    'post_id' => 0,
                    'restfulBase' => esc_url_raw(rest_url()),
                    'nonce' => wp_create_nonce('wp_rest'),
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'success_message' => __('Setting saved success!', 'Farallon'),
                    'error_message' => __('Failed to save settings.', 'Farallon'),
                    'upload_title' => __('Upload Image', 'Farallon'),
                    'upload_button' => __('Set Category Image', 'Farallon'),
                ]
            );
        }
    }

    function enqueue_styles()
    {
        global $farallonSetting;
        wp_dequeue_style('global-styles');
        wp_enqueue_style('farallon-style', get_template_directory_uri() . '/build/css/app.min.css', array(), FARALLON_VERSION, 'all');
        if ($farallonSetting->get_setting('css')) {
            wp_add_inline_style('farallon-style', $farallonSetting->get_setting('css'));
        }
        if ($farallonSetting->get_setting('disable_block_css')) {
            wp_dequeue_style('wp-block-library');
            wp_dequeue_style('wp-block-library-theme');
            wp_dequeue_style('wc-blocks-style');
        }
    }

    function enqueue_scripts()
    {
        global $farallonSetting;
        wp_enqueue_script('farallon-script', get_template_directory_uri() . '/build/js/app.min.js', [], FARALLON_VERSION, true);
        wp_localize_script(
            'farallon-script',
            'obvInit',
            [
                'is_single' => is_singular(),
                'post_id' => (int)get_the_ID(),
                'restfulBase' => esc_url_raw(rest_url()),
                'nonce' => wp_create_nonce('wp_rest'),
                'darkmode' => (bool)$farallonSetting->get_setting('darkmode'),
                'version' => FARALLON_VERSION,
                'is_archive' => is_archive(),
                'archive_id' => (int)get_queried_object_id(),
                'post_view' => true,
                'hide_home_cover' => (bool)$farallonSetting->get_setting('hide_home_cover'),
                'always_home_cover' => (bool)$farallonSetting->get_setting('always_home_cover'),
                'home_author' => (bool)$farallonSetting->get_setting('home_author'),
                'home_cat' => (bool)$farallonSetting->get_setting('home_cat'),
                'home_like' => (bool)$farallonSetting->get_setting('home_like'),
                'home_readtime' => (bool)$farallonSetting->get_setting('home_readtime'),
                'home_image_count' => (bool)$farallonSetting->get_setting('home_image_count'),
                'image_zoom' => (bool)$farallonSetting->get_setting('image_zoom'),
                'success_message' => __('Loading successful!', 'Farallon'),
                'comment_submit_success_text' => __('Comment submitted successfully!', 'Farallon'),
                'no_more_posts_message' => __('No more posts available.', 'Farallon'),
                'copy_success_text' => __('Copy success.', 'Farallon'),
                'loading_text' => __('Loading...', 'Farallon'),
                'more_text' => __('Loadmore', 'Farallon'),
                'now_text' => __('Just now', 'Farallon'),
                'like_success_message' => __('You liked this post!', 'Farallon'),
                'already_liked_message' => __('You have already liked this post', 'Farallon'),
                'error_message' => __('Request failed, please try again.', 'Farallon'),
            ]
        );
        if ($farallonSetting->get_setting('javascript')) {
            wp_add_inline_script('farallon-script', $farallonSetting->get_setting('javascript'));
        }
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
}
global $farallonBase;
$farallonBase = new farallonBase();
