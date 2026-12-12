<?php
/*
Template Name: Links
Template Post Type: page
*/
get_header();
?>

<main class="site--main">
    <article class="fArticle fArticle--wide" itemscope="itemscope" itemtype="http://schema.org/Article">
        <?php while (have_posts()) : the_post(); ?>
            <header class="fArticle--header">
                <h1 class="fArticle--headline" itemprop="headline"><?php the_title(); ?></h1>
            </header>
            <?php echo farallon_get_link_items(); ?>
        <?php endwhile; ?>
    </article>
</main>

<?php get_footer(); ?>
