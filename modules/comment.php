<?php

class farallonComment
{
    private $friend_hosts = null;

    public function __construct()
    {
        global $farallonSetting;
        add_action('rest_api_init', array($this, 'register_routes'));
        if ($farallonSetting->get_setting('show_author') && !is_admin()) {
            add_filter('get_comment_author', array($this, 'get_comment_author_hack'), 10, 3);
        }
        if ($farallonSetting->get_setting('show_parent')) {
            add_filter('get_comment_text', array($this, 'hack_get_comment_text'), 0, 2);
        }
        if ($farallonSetting->get_setting('disable_comment_link')) {
            add_filter('get_comment_author_link', array($this, 'get_comment_author_link_hack'), 10, 3);
        }
        if ($farallonSetting->get_setting('friend_icon') && !is_admin()) {
            add_filter('get_comment_author', array($this, 'show_friend_icon'), 10, 3);
        }
    }

    private function normalize_host($url_or_host)
    {
        if (!is_string($url_or_host)) {
            return '';
        }
        $value = trim($url_or_host);
        if ($value === '') {
            return '';
        }
        $host = wp_parse_url($value, PHP_URL_HOST);
        if (empty($host)) {
            $host = wp_parse_url('http://' . $value, PHP_URL_HOST);
        }
        if (empty($host)) {
            return '';
        }
        $host = strtolower($host);
        return preg_replace('/^www\./', '', $host);
    }

    private function get_friend_hosts()
    {
        if ($this->friend_hosts === null) {
            $this->friend_hosts = array();
            $bookmarks = get_bookmarks();
            if (is_array($bookmarks)) {
                foreach ($bookmarks as $bookmark) {
                    if (!empty($bookmark->link_url)) {
                        $host = $this->normalize_host($bookmark->link_url);
                        if ($host !== '') {
                            $this->friend_hosts[$host] = true;
                        }
                    }
                }
            }
        }
        return $this->friend_hosts;
    }

    function is_friend($url = '')
    {
        $host = $this->normalize_host($url);
        if ($host === '') {
            return false;
        }
        $hosts = $this->get_friend_hosts();
        return isset($hosts[$host]);
    }

    function show_friend_icon($comment_author, $comment_id, $comment)
    {
        $comment_author_url = isset($comment->comment_author_url) ? $comment->comment_author_url : '';
        $comment_author_host = $this->normalize_host($comment_author_url);

        $is_friend = $this->is_friend($comment_author_host);
        $is_friend = apply_filters('farallon_is_friend', $is_friend, $comment_author_host, $comment_author, $comment_id);

        if (!$is_friend) {
            return $comment_author;
        }

        return $comment_author . '<svg viewBox="0 0 64 64" fill="none" role="presentation" aria-hidden="true" focusable="false" class="friend--icon" title="' . esc_attr__('Friend of author.', 'Farallon') . '"><path fill-rule="evenodd" clip-rule="evenodd" d="M56.48 38.3C58.13 36.58 60 34.6 60 32c0-2.6-1.88-4.57-3.52-6.3-.95-.97-1.98-2.05-2.3-2.88-.33-.82-.35-2.17-.38-3.49-.02-2.43-.07-5.2-2-7.13-1.92-1.92-4.7-1.97-7.13-2h-.43c-1.17-.02-2.29-.04-3.07-.38-.87-.37-1.9-1.35-2.87-2.3C36.58 5.89 34.6 4 32 4c-2.6 0-4.57 1.88-6.3 3.53-.97.94-2.05 1.97-2.88 2.3-.82.32-2.17.34-3.49.37-2.43.03-5.2.08-7.13 2-1.92 1.93-1.97 4.7-2 7.13v.43c-.02 1.17-.04 2.29-.38 3.06-.37.88-1.35 1.9-2.3 2.88C5.89 27.43 4 29.4 4 32c0 2.6 1.88 4.58 3.53 6.3.94.98 1.97 2.05 2.3 2.88.32.82.34 2.17.37 3.49.03 2.43.08 5.2 2 7.13 1.93 1.93 4.7 1.98 7.13 2h.43c1.17.02 2.29.04 3.06.38.88.37 1.9 1.34 2.88 2.3C27.43 58.13 29.4 60 32 60c2.6 0 4.58-1.88 6.3-3.52.98-.95 2.05-1.98 2.88-2.3.82-.33 2.17-.35 3.49-.38 2.43-.02 5.2-.07 7.13-2 1.93-1.92 1.98-4.7 2-7.13v-.43c.02-1.17.04-2.29.38-3.07.37-.87 1.34-1.9 2.3-2.87zM33.1 45.15c-.66.47-1.55.47-2.22 0C27.57 42.8 18 35.76 18 28.9c0-6.85 6.5-10.25 13.26-4.45.43.37 1.05.37 1.48 0 6.76-5.8 13.27-2.4 13.26 4.45 0 6.56-9.57 13.9-12.89 16.24z" fill="#FFC017"></path></svg>';
    }

    function get_comment_author_link_hack($comment_author_link, $comment_author, $comment_id)
    {
        return $comment_author;
    }

    private function get_client_fingerprint()
    {
        $remote_addr = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : 'unknown';
        return md5($remote_addr . wp_salt('auth'));
    }

    function register_routes()
    {
        register_rest_route('farallon/v1', '/comment', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_comment_post'),
            'permission_callback' => '__return_true',
        ));

        register_rest_route('farallon/v1', '/view', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_post_view'),
            'permission_callback' => '__return_true',
            'args' => array(
                'id' => array(
                    'required' => true,
                    'validate_callback' => function ($param) {
                        return is_numeric($param) && (int)$param > 0;
                    },
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        register_rest_route('farallon/v1', '/like', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_post_like'),
            'permission_callback' => '__return_true',
            'args' => array(
                'id' => array(
                    'required' => true,
                    'validate_callback' => function ($param) {
                        return is_numeric($param) && (int)$param > 0;
                    },
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        register_rest_route('farallon/v1', '/archive/(?P<id>\d+)', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_archive_view'),
            'permission_callback' => '__return_true',
            'args' => array(
                'id' => array(
                    'required' => true,
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        register_rest_route('farallon/v1', '/posts', array(
            'methods' => 'GET',
            'callback' => array($this, 'handle_posts_request'),
            'permission_callback' => '__return_true',
        ));
    }

    function get_comment_author_hack($comment_author, $comment_id, $comment)
    {
        $post = get_post($comment->comment_post_ID);
        if ($post && (int)$comment->user_id > 0 && (int)$comment->user_id === (int)$post->post_author) {
            $comment_author = $comment_author . '<span class="fComment--tag">' . esc_html__('Author', 'Farallon') . '</span>';
        }
        return $comment_author;
    }

    function handle_posts_request($request)
    {
        global $farallonSetting;

        $page = max(1, absint($request->get_param('page')));
        $query_args = array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
            'paged' => $page,
            'posts_per_page' => (int)get_option('posts_per_page'),
        );

        $has_filter = false;

        $category = $request->get_param('category');
        if (!empty($category)) {
            $cat_ids = array_values(array_filter(array_map('absint', explode(',', (string)$category))));
            if (!empty($cat_ids)) {
                $query_args['category__in'] = $cat_ids;
                $has_filter = true;
            }
        }

        $tag = $request->get_param('tag');
        if (!empty($tag)) {
            $tag_ids = array_values(array_filter(array_map('absint', explode(',', (string)$tag))));
            if (!empty($tag_ids)) {
                $query_args['tag__in'] = $tag_ids;
                $has_filter = true;
            }
        }

        $author = absint($request->get_param('author'));
        if ($author > 0) {
            $query_args['author'] = $author;
            $has_filter = true;
        }

        $search = sanitize_text_field((string)$request->get_param('search'));
        if ($search !== '') {
            $query_args['s'] = $search;
            $has_filter = true;
        }

        if (!$has_filter && $farallonSetting->get_setting('exclude_status')) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'post_format',
                    'field' => 'slug',
                    'terms' => array('post-format-status'),
                    'operator' => 'NOT IN',
                ),
            );
        }

        $the_query = new WP_Query($query_args);
        $data = array();
        $show_image_count = (bool)$farallonSetting->get_setting('home_image_count');

        while ($the_query->have_posts()) {
            $the_query->the_post();
            $post_id = get_the_ID();
            $data[] = [
                'id' => $post_id,
                'post_title' => get_the_title($post_id),
                'date' => human_time_diff(get_the_time('U'), current_time('timestamp')) . __(' ago', 'Farallon'),
                'datetime' => get_the_date('c', $post_id),
                'excerpt' => farallon_get_post_excerpt($post_id, 150),
                'author' => get_the_author(),
                'author_avatar_urls' => esc_url_raw(get_avatar_url(get_the_author_meta('ID'), array('size' => 64))),
                'author_posts_url' => esc_url_raw(get_author_posts_url(get_the_author_meta('ID'))),
                'comment_count' => (int)get_comments_number($post_id),
                'view_count' => (int)get_post_meta($post_id, FARALLON_POST_VIEW_KEY, true),
                'like_count' => (int)get_post_meta($post_id, FARALLON_POST_LIKE_KEY, true),
                'thumbnail' => esc_url_raw(farallon_get_background_image($post_id, 600, 360)),
                'permalink' => esc_url_raw(get_permalink($post_id)),
                'categories' => get_the_category_list(',', '', $post_id),
                'tags' => get_the_tags($post_id),
                'has_image' => farallon_is_has_image($post_id),
                'image_count' => $show_image_count ? farallon_get_post_image_count($post_id) : 0,
                'day' => get_the_date('d', $post_id),
                'post_format' => get_post_format($post_id),
                'read_time' => farallon_get_post_read_time_text($post_id),
            ];
        }
        wp_reset_postdata();

        return [
            'code' => 200,
            'message' => __('Success', 'Farallon'),
            'has_more' => $page < (int)$the_query->max_num_pages,
            'data' => $data,
        ];
    }

    function handle_archive_view($request)
    {
        $term_id = absint($request['id']);
        $term = get_term($term_id);
        if (!$term || is_wp_error($term)) {
            return new WP_REST_Response([
                'code' => 404,
                'message' => __('Term not found.', 'Farallon'),
            ], 404);
        }

        $views = (int)get_term_meta($term_id, FARALLON_ARCHIVE_VIEW_KEY, true);
        $lock_key = 'farallon_aview_' . $term_id . '_' . $this->get_client_fingerprint();
        if (!get_transient($lock_key)) {
            $views++;
            update_term_meta($term_id, FARALLON_ARCHIVE_VIEW_KEY, $views);
            set_transient($lock_key, 1, 30);
        }

        return [
            'code' => 200,
            'message' => __('Success', 'Farallon'),
            'data' => $views,
        ];
    }

    function hack_get_comment_text($comment_text, $comment)
    {
        if (!is_comment_feed() && !empty($comment->comment_parent)) {
            $parent = get_comment($comment->comment_parent);
            if ($parent) {
                $parent_link = esc_url(get_comment_link($parent));
                $name = esc_html($parent->comment_author);

                $comment_text =
                    '<a href="' . $parent_link . '" class="fComment--parent">@' . $name . '</a>'
                    . $comment_text;
            }
        }
        return $comment_text;
    }

    function handle_post_view($request)
    {
        $post_id = absint($request->get_param('id'));
        $post = get_post($post_id);
        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response([
                'code' => 404,
                'message' => __('Post not found.', 'Farallon'),
            ], 404);
        }

        $post_views = (int)get_post_meta($post_id, FARALLON_POST_VIEW_KEY, true);
        $lock_key = 'farallon_pview_' . $post_id . '_' . $this->get_client_fingerprint();
        if (!get_transient($lock_key)) {
            $post_views++;
            update_post_meta($post_id, FARALLON_POST_VIEW_KEY, $post_views);
            set_transient($lock_key, 1, 30);
        }

        return [
            'code' => 200,
            'message' => __('Success', 'Farallon'),
            'data' => $post_views,
        ];
    }

    function handle_post_like($request)
    {
        $post_id = absint($request->get_param('id'));
        $post = get_post($post_id);
        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response([
                'code' => 404,
                'message' => __('Post not found.', 'Farallon'),
            ], 404);
        }

        $post_likes = (int)get_post_meta($post_id, FARALLON_POST_LIKE_KEY, true);
        $lock_key = 'farallon_like_' . $post_id . '_' . $this->get_client_fingerprint();
        if (get_transient($lock_key)) {
            return [
                'code' => 429,
                'message' => __('You have already liked this post', 'Farallon'),
                'data' => $post_likes,
            ];
        }

        $post_likes++;
        update_post_meta($post_id, FARALLON_POST_LIKE_KEY, $post_likes);
        set_transient($lock_key, 1, DAY_IN_SECONDS);

        return [
            'code' => 200,
            'message' => __('Success', 'Farallon'),
            'data' => $post_likes,
        ];
    }

    function handle_comment_post($request)
    {
        $comment = wp_handle_comment_submission(wp_unslash($request->get_params()));
        if (is_wp_error($comment)) {
            $message = $comment->get_error_message();
            return [
                'code' => 400,
                'message' => $message !== '' ? wp_strip_all_tags($message) : __('Comment submission failed.', 'Farallon'),
            ];
        }

        $user = wp_get_current_user();
        do_action('set_comment_cookies', $comment, $user);
        $GLOBALS['comment'] = $comment;

        return [
            'code' => 200,
            'message' => __('Success', 'Farallon'),
            'data' => [
                'author_avatar_urls' => esc_url_raw(get_avatar_url($comment->comment_author_email, array('size' => 64))),
                'comment_author' => $comment->comment_author,
                'comment_content' => get_comment_text($comment->comment_ID),
                'comment_date' => mysql2date('Y-m-d', $comment->comment_date),
                'comment_date_gmt' => $comment->comment_date_gmt,
                'comment_ID' => (int)$comment->comment_ID,
            ],
        ];
    }
}

new farallonComment();
