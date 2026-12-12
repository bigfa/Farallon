<?php
/*
Template Name: Tags
*/
get_header(); ?>

<main class="site--main">
    <?php while (have_posts()) : the_post(); ?>
        <article class="fArticle fArticle--wide" itemscope="itemscope" itemtype="http://schema.org/Article">
            <header class="fArticle--header">
                <h1 class="fArticle--headline"><?php the_title(); ?></h1>
            </header>
            <div class="tagCard">
                <?php
                $tags = get_terms([
                    'taxonomy' => 'post_tag',
                    'hide_empty' => false,
                    'order' => 'DESC',
                ]);
                if (!empty($tags) && !is_wp_error($tags)) {
                    foreach ($tags as $tag) {
                        $link = get_term_link($tag, 'post_tag');
                        if (is_wp_error($link)) {
                            continue;
                        }
                ?>
                        <a class="tagCard--item" title="<?php echo esc_attr($tag->name); ?>" aria-label="<?php echo esc_attr($tag->name); ?>" href="<?php echo esc_url($link); ?>" data-count="<?php echo esc_attr((string)(int)$tag->count); ?>">
                            <div class="tagCard--title"><?php echo esc_html($tag->name); ?></div>
                        </a>
                <?php
                    }
                }
                ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
