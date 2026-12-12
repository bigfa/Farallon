<?php
$previous_post = get_previous_post();
$next_post = get_next_post();
?>
<nav class="navigation post-navigation is-active" aria-label="<?php esc_attr_e('Post', 'Farallon'); ?>">
    <div class="nav-links">
        <?php if ($previous_post) :
            $prev_title = get_the_title($previous_post);
        ?>
            <div class="nav-previous">
                <a href="<?php echo esc_url(get_permalink($previous_post)); ?>" rel="prev" title="<?php echo esc_attr($prev_title); ?>">
                    <span class="meta-nav"><?php esc_html_e('Previous', 'Farallon'); ?></span>
                    <span class="post-title">
                        <?php echo esc_html($prev_title); ?>
                    </span>
                </a>
            </div>
        <?php endif; ?>
        <?php if ($next_post) :
            $next_title = get_the_title($next_post);
        ?>
            <div class="nav-next">
                <a href="<?php echo esc_url(get_permalink($next_post)); ?>" rel="next" title="<?php echo esc_attr($next_title); ?>">
                    <span class="meta-nav"><?php esc_html_e('Next', 'Farallon'); ?></span>
                    <span class="post-title">
                        <?php echo esc_html($next_title); ?>
                    </span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</nav>
