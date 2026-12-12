<?php
/*
Template Name: Map
Template Post Type: page
*/
get_header(); ?>

<main class="site--main site--main__map">
    <?php while (have_posts()) : the_post(); ?>
        <article class="fArticle fArticle--full" itemscope="itemscope" itemtype="http://schema.org/Article">
            <header class="fArticle--header">
                <h1 class="fArticle--headline"><?php the_title(); ?></h1>
            </header>
            <div class="fArticle--content">
                <?php the_content(); ?>
            </div>
            <?php if (comments_open() || get_comments_number()) :
                comments_template();
            endif; ?>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
