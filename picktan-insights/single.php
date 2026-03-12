<?php get_header(); ?>

<?php get_template_part('insights-hero'); ?>

<main class="site-main" style="min-height:800px;">
    <div class="container"> 
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="post-header">
                        <div class="post-meta"><span class="post-date"><?php echo get_the_date(); ?></span></div>
                    </header>
                    <div class="post-content"><?php the_content(); ?></div>
                    <footer class="post-footer"><div class="post-categories"><?php the_category(', '); ?></div></footer>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
