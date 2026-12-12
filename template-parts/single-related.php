<h3 class="fRelated--heroTitle"><?php esc_html_e('Related Posts', 'Farallon'); ?></h3>
<div class="fRelated--list">
    <?php
    global $farallonSetting;
    $current_id = get_the_ID();
    $current_format = get_post_format($current_id);
    // get same format related posts
    $the_query = new WP_Query(array(
        'post_type' => 'post',
        'post__not_in' => array($current_id),
        'posts_per_page' => apply_filters('farallon_related_posts_count', 4),
        'category__in' => wp_get_post_categories($current_id),
        'tax_query' => $current_format ? array(
            array(
                'taxonomy' => 'post_format',
                'field' => 'slug',
                'terms' => array('post-format-' . $current_format),
                'operator' => 'IN'
            )
        ) : array()
    ));
    while ($the_query->have_posts()) : $the_query->the_post();
        $related_id = get_the_ID();
        $title_attr = the_title_attribute(array('echo' => false));
    ?>
        <?php if (get_post_format($related_id) == 'status') : ?>
            <div class="fRelated--status">
                <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr($title_attr); ?>" class="fRelated--snippet">
                    <?php the_excerpt(); ?>
                </a>
                <div class="fRelated--meta">
                    <time itemprop="datePublished" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp')) . __(' ago', 'Farallon')); ?>
                    </time>
                    <span class="sep"></span>
                    <?php echo farallon_get_post_read_time_text($related_id); ?>
                </div>
            </div>
        <?php else : ?>
            <div class="fRelated--item">
                <?php if (farallon_is_has_image($related_id) || $farallonSetting->get_setting('always_home_cover')) : ?>
                    <a class="fRelated--cover" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr($title_attr); ?>">
                        <img src="<?php echo esc_url(farallon_get_background_image($related_id, 400, 200)); ?>" class="cover" alt="<?php echo esc_attr($title_attr); ?>" />
                    </a>
                <?php endif; ?>
                <div class="fRelated--title">
                    <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr($title_attr); ?>"><?php the_title(); ?></a>
                </div>
                <div class="fRelated--meta">
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp')) . __(' ago', 'Farallon')); ?>
                    </time>
                    <span class="sep"></span>
                    <?php echo farallon_get_post_read_time_text($related_id); ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endwhile;
    wp_reset_postdata(); ?>
</div>
