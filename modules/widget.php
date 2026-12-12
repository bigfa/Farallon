<?php
class Farallon_Widget extends WP_Widget
{
    function __construct()
    {
        $widget_ops = array('description' => __('Show author info', 'Farallon'));
        parent::__construct('about', __('About', 'Farallon'), $widget_ops);
    }

    function widget($args, $instance)
    {
        $user = get_user_by('ID', 1);
        if (!$user) {
            $admins = get_users(array(
                'role' => 'administrator',
                'number' => 1,
                'orderby' => 'ID',
                'order' => 'ASC',
            ));
            $user = !empty($admins) ? $admins[0] : false;
        }

        if (!$user) {
            return;
        }

        echo $args['before_widget'];
?>
        <div class="fWidgetAuthor">
            <div class="fWidgetAuthor--name"><?php echo esc_html($user->display_name); ?></div>
            <div class="fWidgetAuthor--description">
                <p><?php echo wp_kses_post($user->description); ?></p>
            </div>
        </div>
<?php
        echo $args['after_widget'];
    }
}

class Farallon_Widget_Category extends WP_Widget
{
    function __construct()
    {
        $widget_ops = array('description' => __('Show your category card', 'Farallon'));
        parent::__construct('category', __('Categories', 'Farallon'), $widget_ops);
    }

    function widget($args, $instance)
    {
        $categories = get_terms([
            'taxonomy' => 'category',
            'hide_empty' => false,
            'order' => 'DESC',
        ]);

        if (empty($categories) || is_wp_error($categories)) {
            return;
        }

        echo $args['before_widget'];
        echo '<div class="fWidgetCategory--list">';
        $default_img = get_template_directory_uri() . '/build/images/default.jpg';

        foreach ($categories as $category) {
            $link = get_term_link($category, 'category');
            if (is_wp_error($link)) {
                continue;
            }
            $thumb = (string)get_term_meta($category->term_id, '_thumb', true);
            $img_url = $thumb !== '' ? $thumb : $default_img;
?>
            <a class="fWidgetCategory--item" title="<?php echo esc_attr($category->name); ?>" aria-label="<?php echo esc_attr($category->name); ?>" href="<?php echo esc_url($link); ?>" data-count="<?php echo esc_attr((string)(int)$category->count); ?>">
                <img class="fWidgetCategory--image" alt="<?php echo esc_attr($category->name); ?>" aria-label="<?php echo esc_attr($category->name); ?>" src="<?php echo esc_url($img_url); ?>" />
                <div class="fWidgetCategory--meta">
                    <div class="fWidgetCategory--title"><?php echo esc_html($category->name); ?></div>
                </div>
            </a>
<?php
        }
        echo '</div>';
        echo $args['after_widget'];
    }
}

add_action('widgets_init', 'farallon_widget_init');
function farallon_widget_init()
{
    register_widget('Farallon_Widget');
    register_widget('Farallon_Widget_Category');
}
