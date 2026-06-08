<?php
/**
 * Main Index Template
 *
 * @package LuxeBeauty
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) {
	get_template_part( 'woocommerce' );
	return;
}

get_header();
?>

<div class="container" style="padding:160px 2rem 80px;">

  <?php if ( is_home() ) : ?>

    <div class="text-center" style="margin-bottom:3rem;">
      <span class="section-label">Our Journal</span>
      <h1 class="section-title">Latest Stories</h1>
      <div class="divider-gold center"></div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:2rem;">
      <?php
      if ( have_posts() ) :
        while ( have_posts() ) : the_post();
      ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('glass-card'); ?> style="padding:0;overflow:hidden;">
          <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>" style="display:block;aspect-ratio:16/9;overflow:hidden;">
              <?php the_post_thumbnail( 'large', [ 'style' => 'width:100%;height:100%;object-fit:cover;' ] ); ?>
            </a>
          <?php endif; ?>
          <div style="padding:1.5rem;">
            <div style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--gold);margin-bottom:0.5rem;">
              <?php echo get_the_date(); ?>
            </div>
            <h2 style="font-family:var(--font-serif);font-size:1.2rem;color:var(--white);margin-bottom:0.75rem;">
              <a href="<?php the_permalink(); ?>" style="color:inherit;">
                <?php the_title(); ?>
              </a>
            </h2>
            <p style="font-size:0.85rem;color:var(--gray-mid);margin-bottom:1rem;">
              <?php echo wp_trim_words( get_the_excerpt(), 18, '…' ); ?>
            </p>
            <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="font-size:0.7rem;padding:8px 20px;">
              Read More
            </a>
          </div>
        </article>
      <?php
        endwhile;
      else :
      ?>
        <div style="text-align:center;padding:4rem;grid-column:1/-1;">
          <i class="fas fa-feather" style="font-size:3rem;color:var(--gold);opacity:0.4;margin-bottom:1rem;display:block;"></i>
          <h2 style="font-family:var(--font-serif);color:var(--white);margin-bottom:0.75rem;">No Posts Yet</h2>
          <p style="color:var(--gray-mid);">Our editorial team is crafting beautiful stories. Check back soon.</p>
          <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
             class="btn btn-gold" style="margin-top:1.5rem;">
            Explore the Shop
          </a>
        </div>
      <?php endif; ?>
    </div>

    <?php the_posts_pagination( [
      'prev_text' => '<i class="fas fa-arrow-left"></i>',
      'next_text' => '<i class="fas fa-arrow-right"></i>',
    ] ); ?>

  <?php elseif ( is_page() ) : ?>
    <?php
    while ( have_posts() ) : the_post();
      the_content();
    endwhile;
    ?>

  <?php else : ?>
    <div style="text-align:center;padding:4rem 0;">
      <h1 style="font-family:var(--font-serif);color:var(--white);margin-bottom:1rem;">
        <?php the_title(); ?>
      </h1>
      <?php the_content(); ?>
    </div>
  <?php endif; ?>

</div>

<?php get_footer(); ?>
