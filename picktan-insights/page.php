<?php get_header(); ?>

<?php get_template_part('insights-hero'); ?>

<main class="site-main" style="min-height:800px;">
    <div class="container"> 
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="page-content"><?php the_content(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
