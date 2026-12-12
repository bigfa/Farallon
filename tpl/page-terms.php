<?php
/*
Template Name: Terms
*/
get_header(); ?>

<main class="site--main">
    <?php while (have_posts()) : the_post(); ?>
        <article class="fArticle fArticle--wide" itemscope="itemscope" itemtype="http://schema.org/Article">
            <header class="fArticle--header">
                <h1 class="fArticle--headline"><?php the_title(); ?></h1>
            </header>
            <div class="collectionCard">
                <?php
                $categories = get_terms([
                    'taxonomy' => 'category',
                    'hide_empty' => false,
                    'order' => 'DESC',
                ]);
                if (!empty($categories) && !is_wp_error($categories)) {
                    foreach ($categories as $category) {
                        $link = get_term_link($category, 'category');
                        if (is_wp_error($link)) {
                            continue;
                        }
                        $thumb = (string)get_term_meta($category->term_id, '_thumb', true);
                ?>
                        <a class="collectionCard--item" title="<?php echo esc_attr($category->name); ?>" aria-label="<?php echo esc_attr($category->name); ?>" href="<?php echo esc_url($link); ?>" data-count="<?php echo esc_attr((string)(int)$category->count); ?>">
                            <?php if ($thumb !== '') : ?>
                                <img class="collectionCard--image" alt="<?php echo esc_attr($category->name); ?>" aria-label="<?php echo esc_attr($category->name); ?>" src="<?php echo esc_url($thumb); ?>">
                            <?php endif; ?>
                            <div class="collectionCard--meta">
                                <div class="collectionCard--title"><?php echo esc_html($category->name); ?></div>
                                <div class="collectionCard--description"><?php echo esc_html($category->description); ?></div>
                            </div>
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
