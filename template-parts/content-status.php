<?php
$post_id = get_the_ID();
$title_attr = the_title_attribute(array('echo' => false));
?>
<article class="fStatus--item" itemtype="http://schema.org/Article" itemscope="itemscope">
    <header class="fStatus--header">
        <?php echo get_avatar(get_the_author_meta('ID'), 48); ?>
        <a itemprop="datePublished" datetime="<?php echo esc_attr(get_the_date('c')); ?>" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr($title_attr); ?>">
            <?php echo esc_html(human_time_diff(get_the_time('U'), current_time('timestamp')) . __(' ago', 'Farallon')); ?>
        </a>
    </header>
    <div class="fStatus--snippet" itemprop="about">
        <p><?php echo esc_html(farallon_get_post_excerpt($post_id, 150)); ?></p>
    </div>
</article>
