<?php
/**
 * Main Index Template — Luxe Beauty
 *
 * @package LuxeBeauty
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>

<div class="container" style="padding: 160px 2rem 80px;">

  <?php if ( is_home() || is_archive() ) : ?>
    <div class="text-center" style="margin-bottom:3rem;">
      <span class="section-label">Our Journal</span>
      <h1 class="section-title" style="text-align:center;">
        <?php is_search() ? printf( 'Search Results: <span class="text-gold">%s</span>', esc_html( get_search_query() ) ) : _e( 'Latest Stories' ); ?>
      </h1>
      <div class="divider-gold center"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:2rem;">
      <?php if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class('glass-card'); ?> style="padding:0;overflow:hidden;border-radius:12px;">
            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" style="display:block;aspect-ratio:16/9;overflow:hidden;">
                <?php the_post_thumbnail('large'); ?>
              </a>
            <?php endif; ?>
            <div style="padding:1.5rem;">
              <div style="font-size:.65rem;letter-spacing:.2em;text-transform:uppercase;color:var(--gold,#C9A96E);margin-bottom:.5rem;"><?php echo get_the_date(); ?></div>
              <h2 style="font-family:var(--font-display,'Playfair Display',serif);font-size:1.2rem;color:#fff;margin-bottom:.75rem;">
                <a href="<?php the_permalink(); ?>" style="color:inherit;"><?php the_title(); ?></a>
              </h2>
              <p style="font-size:.85rem;color:var(--grey-light,#ADADAD);margin-bottom:1rem;"><?php echo wp_trim_words(get_the_excerpt(),18,'…'); ?></p>
              <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="font-size:.7rem;padding:8px 20px;">Read More</a>
            </div>
          </article>
        <?php endwhile;
      else : ?>
        <div style="text-align:center;padding:4rem;grid-column:1/-1;">
          <div style="font-size:3rem;margin-bottom:1rem;opacity:.3;">✦</div>
          <h2 style="font-family:var(--font-display,'Playfair Display',serif);color:#fff;margin-bottom:.75rem;">Nothing here yet</h2>
          <p style="color:var(--grey-light,#ADADAD);">Our editorial team is crafting beautiful stories. Check back soon.</p>
          <a href="<?php echo esc_url( luxe_is_woo() ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/') ); ?>" class="btn btn-gold" style="margin-top:1.5rem;">Explore the Shop</a>
        </div>
      <?php endif; ?>
    </div>
    <div style="margin-top:3rem;text-align:center;">
      <?php the_posts_pagination(['prev_text'=>'← Previous','next_text'=>'Next →']); ?>
    </div>

  <?php elseif ( is_404() ) : ?>
    <div style="text-align:center;padding:6rem 0;">
      <div style="font-family:var(--font-display,'Playfair Display',serif);font-size:8rem;color:var(--gold,#C9A96E);opacity:.15;line-height:1;">404</div>
      <h1 style="font-family:var(--font-display,'Playfair Display',serif);color:#fff;margin-bottom:1rem;">Page Not Found</h1>
      <p style="color:var(--grey-light,#ADADAD);margin-bottom:2rem;">The page you're looking for has moved or does not exist.</p>
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="btn btn-gold">Go Home</a>
    </div>

  <?php else : ?>
    <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
  <?php endif; ?>

</div>

<?php get_footer(); ?>
