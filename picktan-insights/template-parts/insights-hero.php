<?php
$hero_url = '';
if (has_post_thumbnail()) {
    $hero_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
}
$hero_style = $hero_url ? " style="background-image:url('" . esc_url($hero_url) . "');"" : '';
?>
<section class="hero-insights"<?php echo $hero_style; ?>>
  <div class="hero-insights__overlay"></div>
  <div class="container hero-insights__content">
    <h1 class="hero-insights__title"><?php the_title(); ?></h1>
  </div>
</section>

<nav class="insights-nav" aria-label="Insights navigation">
  <?php
  wp_nav_menu([
    'theme_location' => 'insights_menu',
    'container'      => false,
    'menu_class'     => 'insights-menu',
    'fallback_cb'    => false,
  ]);
  ?>
</nav>
