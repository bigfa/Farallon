<?php get_header(); ?>

<header class="fTerm--header">
    <?php
    $term_id = get_queried_object_id();
    $cover = get_term_meta($term_id, '_thumb', true);
    if ($cover) : ?>
        <img src="<?php echo esc_url($cover); ?>" alt="<?php echo esc_attr(single_term_title('', false)); ?>" class="fTerm--cover">
    <?php endif; ?>
    <div class="fTerm--content">
        <h1 class="fTerm--title"><?php single_term_title('', true); ?></h1>
        <?php the_archive_description('<div class="fTerm--description">', '</div>'); ?>
    </div>
</header>
<main class="site--main">
    <?php if (have_posts()) : ?>
        <div class="fCard--list js-post-list">
            <?php while (have_posts()) : the_post();
                get_template_part('template-parts/content', 'card');
            endwhile; ?>
        </div>
    <?php get_template_part('template-parts/pagination');
    endif; ?>
</main>

<?php get_footer(); ?>
