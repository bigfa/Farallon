<?php

function farallon_clear_post_caches($post_id)
{
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    delete_post_meta($post_id, '_farallon_image_count');
    delete_post_meta($post_id, '_farallon_read_time');
    delete_transient('farallon_archive_page_html');
}
add_action('save_post', 'farallon_clear_post_caches');
add_action('deleted_post', 'farallon_clear_post_caches');
add_action('trashed_post', 'farallon_clear_post_caches');
add_action('untrashed_post', 'farallon_clear_post_caches');

function farallon_get_post_excerpt($post_id = null, $length = 150)
{
    $post_id = $post_id ? (int)$post_id : (int)get_the_ID();
    if (has_excerpt($post_id)) {
        $text = get_the_excerpt($post_id);
    } else {
        $content = (string)get_post_field('post_content', $post_id);
        $content = strip_shortcodes($content);
        $text = wp_strip_all_tags($content);
    }
    $text = trim(preg_replace('/\s+/', ' ', (string)$text));
    return mb_strimwidth($text, 0, (int)$length, '...', 'UTF-8');
}

function farallon_get_post_image_count($post_id)
{
    static $cache = array();
    $post_id = (int)$post_id;
    if (isset($cache[$post_id])) {
        return $cache[$post_id];
    }

    $cached_meta = get_post_meta($post_id, '_farallon_image_count', true);
    if ($cached_meta !== '') {
        $cache[$post_id] = (int)$cached_meta;
        return $cache[$post_id];
    }

    $content = (string)get_post_field('post_content', $post_id);
    if (has_shortcode($content, 'gallery')) {
        $content = do_shortcode($content);
    }
    preg_match_all('/<img\b[^>]*\bsrc=[\'"]?([^\'"\s>]+)[\'"]?[^>]*>/i', $content, $matches);
    $count = isset($matches[1]) ? count($matches[1]) : 0;

    update_post_meta($post_id, '_farallon_image_count', $count);
    $cache[$post_id] = $count;
    return $count;
}

function farallon_get_background_image($post_id, $width = null, $height = null)
{
    global $farallonSetting;
    $thumbnail_src = '';
    $post_id = $post_id ? (int)$post_id : (int)get_the_ID();

    if (has_post_thumbnail($post_id)) {
        $timthumb_src = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'full');
        if (!empty($timthumb_src[0])) {
            $thumbnail_src = $timthumb_src[0];
        }
    }

    if ($thumbnail_src === '') {
        $content = (string)get_post_field('post_content', $post_id);
        $default_thumbnail = $farallonSetting->get_setting('default_thumbnail')
            ? (string)$farallonSetting->get_setting('default_thumbnail')
            : get_template_directory_uri() . '/build/images/default.jpg';

        preg_match('/<img\b[^>]*\bsrc=[\'"]?([^\'"\s>]+)[\'"]?[^>]*>/i', $content, $match);
        if (!empty($match[1])) {
            $thumbnail_src = $match[1];
        } else {
            $thumbnail_src = $default_thumbnail;
        }
    }

    $output = $thumbnail_src;

    if ($height && $width && $thumbnail_src !== '') {
        $width = absint($width);
        $height = absint($height);
        if ($farallonSetting->get_setting('upyun')) {
            $output = $thumbnail_src . "!/both/{$width}x{$height}";
        } elseif ($farallonSetting->get_setting('oss')) {
            $output = $thumbnail_src . "?x-oss-process=image/crop,w_{$width},h_{$height}";
        } elseif ($farallonSetting->get_setting('qiniu')) {
            $output = $thumbnail_src . "?imageView2/1/w/{$width}/h/{$height}";
        }
    }

    $output = apply_filters('farallon_get_background_image', $output, $post_id, $width, $height);

    return $output;
}

function farallon_is_has_image($post_id)
{
    static $cache = array();
    $post_id = (int)$post_id;
    if (isset($cache[$post_id])) {
        return $cache[$post_id];
    }

    if (has_post_thumbnail($post_id)) {
        $has_image = true;
    } elseif (get_post_meta($post_id, '_banner', true)) {
        $has_image = true;
    } else {
        $content = (string)get_post_field('post_content', $post_id);
        $has_image = (bool)preg_match('/<img\b[^>]*\bsrc=[\'"]?([^\'"\s>]+)[\'"]?[^>]*>/i', $content);
    }

    $cache[$post_id] = $has_image;
    return $has_image;
}

function farallon_link_to_menu_editor($args)
{
    if (!current_user_can('manage_options')) {
        echo '<ul></ul>';
        return '';
    }

    $link_before = isset($args['link_before']) ? $args['link_before'] : '';
    $link_after = isset($args['link_after']) ? $args['link_after'] : '';
    $before = isset($args['before']) ? $args['before'] : '';
    $after = isset($args['after']) ? $args['after'] : '';
    $items_wrap = isset($args['items_wrap']) ? $args['items_wrap'] : '<ul id="%1$s" class="%2$s">%3$s</ul>';
    $menu_id = isset($args['menu_id']) ? $args['menu_id'] : '';
    $menu_class = isset($args['menu_class']) ? $args['menu_class'] : '';
    $echo = isset($args['echo']) ? $args['echo'] : true;

    $link = $link_before . '<a href="' . esc_url(admin_url('nav-menus.php')) . '">' . $before . esc_html__('Add a menu', 'Farallon') . $after . '</a>' . $link_after;

    if (false !== stripos($items_wrap, '<ul') || false !== stripos($items_wrap, '<ol')) {
        $link = "<li>$link</li>";
    }

    $output = sprintf($items_wrap, esc_attr($menu_id), esc_attr($menu_class), $link);

    if ($echo) {
        echo $output;
    }

    return $output;
}

if (!function_exists('link_to_menu_editor')) {
    function link_to_menu_editor($args)
    {
        return farallon_link_to_menu_editor($args);
    }
}

function farallon_post_view($post_id)
{
    $views_number = (int)get_post_meta($post_id, FARALLON_POST_VIEW_KEY, true);

    /**
     * Filters the returned views for a post.
     *
     * @since Farallon 0.8.6
     */
    return apply_filters('farallon_get_post_views', $views_number, $post_id);
}

/**
 * Get post views
 *
 * @since Farallon 0.8.6
 *
 * @param string|false $zero
 * @param string|false $one
 * @param string|false $more
 * @param int          $post
 * @param string       $before
 * @param string       $after
 * @return string
 */
function farallon_get_post_views_text($zero = false, $one = false, $more = false, $post = 0, $before = '', $after = '')
{
    $views = farallon_post_view($post);
    if ($views == 0) {
        return $before . ($zero ? $zero : esc_html__('No views yet', 'Farallon')) . $after;
    } elseif ($views == 1) {
        return $before . ($one ? $one : esc_html__('1 View', 'Farallon')) . $after;
    } else {
        return $before . ($more ? str_replace('%d', (string)$views, $more) : sprintf(esc_html__('%d Views', 'Farallon'), $views)) . $after;
    }
}

/**
 * Get link items by category id
 *
 * @since Farallon 0.1.0
 *
 * @param int|null $id
 * @return string
 */
function farallon_get_the_link_items($id = null)
{
    $args = array('orderby' => 'date');
    if ($id !== null) {
        $args['category'] = (int)$id;
    }
    $bookmarks = get_bookmarks($args);
    $output = '';
    if (!empty($bookmarks)) {
        $output .= '<ul class="link-items">';
        foreach ($bookmarks as $bookmark) {
            $output .= '<li class="link-item"><a class="link-item-inner effect-apollo" href="' . esc_url($bookmark->link_url) . '" title="' . esc_attr($bookmark->link_description) . '" target="_blank" rel="noopener noreferrer"><span class="sitename"><strong>' . esc_html($bookmark->link_name) . '</strong>' . esc_html($bookmark->link_description) . '</span></a></li>';
        }
        $output .= '</ul>';
    } else {
        $output = esc_html__('No links yet', 'Farallon');
    }
    return $output;
}

if (!function_exists('get_the_link_items')) {
    function get_the_link_items($id = null)
    {
        return farallon_get_the_link_items($id);
    }
}

/**
 * Get link items
 *
 * @since Farallon 0.1.0
 *
 * @return string
 */
function farallon_get_link_items()
{
    $linkcats = get_terms(array('taxonomy' => 'link_category'));
    $result = '';
    if (!empty($linkcats) && !is_wp_error($linkcats)) {
        foreach ($linkcats as $linkcat) {
            $result .= '<h3 class="link-title">' . esc_html($linkcat->name) . '</h3>';
            if ($linkcat->description) {
                $result .= '<div class="link-description">' . wp_kses_post($linkcat->description) . '</div>';
            }
            $result .= farallon_get_the_link_items($linkcat->term_id);
        }
    } else {
        $result = farallon_get_the_link_items();
    }
    return $result;
}

if (!function_exists('get_link_items')) {
    function get_link_items()
    {
        return farallon_get_link_items();
    }
}

function farallon_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;
    switch ($comment->comment_type):
        case 'pingback':
        case 'trackback':
?>
            <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
                <div class="pingback-content"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.5 9.68l.6-.6a5 5 0 0 1 1.02 7.87l-2.83 2.83a5 5 0 0 1-7.07-7.07l2.38-2.38c0 .43.05.86.12 1.3l-1.8 1.79a4 4 0 0 0 5.67 5.65l2.82-2.83a4 4 0 0 0-1.04-6.4l.14-.16zm-1 4.64l-.6.6a5 5 0 0 1-1.02-7.87l2.83-2.83a5 5 0 0 1 7.07 7.07l-2.38 2.39c0-.43-.05-.87-.12-1.3l1.8-1.8a4 4 0 1 0-5.67-5.65L10.6 7.76a4 4 0 0 0 1.04 6.4l-.13.16z" fill="currentColor"></path>
                    </svg><?php comment_author_link(); ?></div>
            <?php
            break;
        default:
            global $post;
            $comment_id = (int)$comment->comment_ID;
            $post_id = $post instanceof WP_Post ? (int)$post->ID : (int)$comment->comment_post_ID;
            $author_name = (string)$comment->comment_author;
            ?>
            <li <?php comment_class('fComment--item'); ?> itemtype="http://schema.org/Comment" data-id="<?php echo esc_attr((string)$comment_id); ?>" itemscope="" itemprop="comment" id="comment-<?php echo esc_attr((string)$comment_id); ?>">
                <div class="fComment--body">
                    <header class="fComment--header" itemprop="author" itemscope="" itemtype="http://schema.org/Person">
                        <div class="fComment--avatar">
                            <img height="42" width="42" alt="<?php echo esc_attr($author_name); ?>" aria-label="<?php echo esc_attr($author_name); ?>" src="<?php echo esc_url(get_avatar_url($comment, array('size' => 96))); ?>" class="avatar" />
                        </div>
                        <div class="fComment--meta">
                            <?php echo get_comment_author_link(); ?>
                            <span class="dot"></span>
                            <time class="fComment--time" itemprop="datePublished" datetime="<?php echo esc_attr(get_comment_date('c')); ?>">
                                <?php echo esc_html(human_time_diff(get_comment_time('U'), current_time('timestamp')) . __(' ago', 'Farallon')); ?>
                            </time>
                            <?php
                            printf(
                                '<button type="button" class="comment-reply-link u-cursorPointer" aria-label="%s" onclick="return addComment.moveForm(\'comment-%d\', \'%d\', \'respond\', \'%d\')"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><g><path d="M12 3.786c-4.556 0-8.25 3.694-8.25 8.25s3.694 8.25 8.25 8.25c1.595 0 3.081-.451 4.341-1.233l1.054 1.7c-1.568.972-3.418 1.534-5.395 1.534-5.661 0-10.25-4.589-10.25-10.25S6.339 1.786 12 1.786s10.25 4.589 10.25 10.25c0 .901-.21 1.77-.452 2.477-.592 1.731-2.343 2.477-3.917 2.334-1.242-.113-2.307-.74-3.013-1.647-.961 1.253-2.45 2.011-4.092 1.78-2.581-.363-4.127-2.971-3.76-5.578.366-2.606 2.571-4.688 5.152-4.325 1.019.143 1.877.637 2.519 1.342l1.803.258-.507 3.549c-.187 1.31.761 2.509 2.079 2.629.915.083 1.627-.356 1.843-.99.2-.585.345-1.224.345-1.83 0-4.556-3.694-8.25-8.25-8.25zm-.111 5.274c-1.247-.175-2.645.854-2.893 2.623-.249 1.769.811 3.143 2.058 3.319 1.247.175 2.645-.854 2.893-2.623.249-1.769-.811-3.144-2.058-3.319z"></path></g></svg></button>',
                                esc_attr(sprintf(__('Reply to %s', 'Farallon'), $author_name)),
                                $comment_id,
                                $comment_id,
                                $post_id
                            );
                            ?>
                        </div>
                    </header>
                    <div class="fComment--content" itemprop="description">
                        <?php comment_text(); ?>
                    </div>
                </div>
    <?php
            break;
    endswitch;
}

function farallon_get_post_read_time($post_id)
{
    static $cache = array();
    $post_id = (int)$post_id;
    if (isset($cache[$post_id])) {
        return $cache[$post_id];
    }

    $cached_meta = get_post_meta($post_id, '_farallon_read_time', true);
    if ($cached_meta !== '') {
        $cache[$post_id] = (int)$cached_meta;
        return $cache[$post_id];
    }

    $content = (string)get_post_field('post_content', $post_id);
    $plain = wp_strip_all_tags(strip_shortcodes($content));

    preg_match_all('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', $plain, $cjk_matches);
    $cjk_count = isset($cjk_matches[0]) ? count($cjk_matches[0]) : 0;

    $non_cjk = preg_replace('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', ' ', $plain);
    $latin_words = str_word_count((string)$non_cjk);

    $reading_time = (int)ceil(($cjk_count / 300) + ($latin_words / 200));

    $image_count = farallon_get_post_image_count($post_id);
    if ($image_count > 0) {
        $reading_time += (int)ceil($image_count / 10);
    }

    $reading_time = max(1, $reading_time);
    update_post_meta($post_id, '_farallon_read_time', $reading_time);
    $cache[$post_id] = $reading_time;
    return $reading_time;
}

function farallon_get_post_read_time_text($post_id, $before = '', $after = '')
{
    $reading_time = farallon_get_post_read_time($post_id);
    if ($reading_time <= 1) {
        return $before . esc_html__('1 min read', 'Farallon') . $after;
    } else {
        return $before . sprintf(esc_html__('%d min read', 'Farallon'), $reading_time) . $after;
    }
}
