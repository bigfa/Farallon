<?php
global $farallonSetting;
$author_id = get_the_author_meta('ID');
$author_name = get_the_author();
?>
<div class="fAuthor">
    <?php echo get_avatar($author_id, 64); ?>
    <div class="fAuthor--name"><a href="<?php echo esc_url(get_author_posts_url($author_id)); ?>" title="<?php echo esc_attr($author_name); ?>"><?php echo esc_html($author_name); ?></a></div>
    <div class="fAuthor--description"><?php echo wp_kses_post(get_the_author_meta('description')); ?></div>
    <?php if ($farallonSetting->get_setting('author_sns')) : ?>
        <div class="fAuthor--icons">
            <?php get_template_part('template-parts/sns'); ?>
        </div>
    <?php endif; ?>
</div>
