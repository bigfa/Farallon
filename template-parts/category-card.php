<?php
$categories = get_the_category();
?>
<?php if (!empty($categories)) : ?>
    <div class="fCategory--list">
        <?php
        foreach ($categories as $category) {
            $thumb = (string)get_term_meta($category->term_id, '_thumb', true);
            echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="fCategory--item">';
            if ($thumb !== '') {
                echo '<div class="fCategory--cover">';
                echo '<img src="' . esc_url($thumb) . '" alt="' . esc_attr($category->name) . '"/>';
                echo '</div>';
            }
            echo '<div class="fCategory--content">';
            echo '<div class="fCategory--title">' . esc_html($category->name) . '</div>';
            echo '<div class="fCategory--description">' . esc_html($category->description) . '</div>';
            echo '</div></a>';
        }
        ?>
    </div>
<?php endif; ?>
