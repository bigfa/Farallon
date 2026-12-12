<?php
global $farallonSetting;
global $wp_query;
if ($farallonSetting->get_setting('loadmore')) {
    if ($wp_query->max_num_pages <= 1) {
        return;
    } else {
        $data = '';
        if (is_category()) {
            $data .= ' data-category="' . esc_attr((string)get_queried_object_id()) . '"';
        }

        if (is_tag()) {
            $data .= ' data-tag="' . esc_attr((string)get_queried_object_id()) . '"';
        }

        if (is_author()) {
            $data .= ' data-author="' . esc_attr((string)get_queried_object_id()) . '"';
        }

        if (is_search()) {
            $data .= ' data-search="' . esc_attr(get_search_query(false)) . '"';
        }

        echo '<div class="nav-links"><button type="button" class="loadmore"' . $data . '>' . esc_html__('Loadmore', 'Farallon') . '</button></div>';
    }
} else {
    echo get_the_posts_pagination(
        array(
            'mid_size'  => 1,
            'class' => '',
            'prev_next' => false
        )
    );
}
