<?php get_header(); ?>

<?php get_template_part('insights-hero'); ?>

<main class="site-main" style="min-height:800px;">
    <div class="container"> 
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="entry-meta"><span class="post-date"><?php echo get_the_date(); ?></span></div>
                    <div class="entry-content"><?php the_excerpt(); ?></div>
                </article>
                <hr>
            <?php endwhile; ?>
            <div class="pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
            <p>No content found.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
