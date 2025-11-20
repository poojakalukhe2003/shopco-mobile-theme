<?php
// template-parts/hero.php
if ( ! defined( 'ABSPATH' ) ) exit;

$home_id = function_exists('shopco_homepage_id') ? shopco_homepage_id() : (int) get_option('page_on_front');

// ACF first
$hero_image_id = 0;
if ( function_exists('get_field') && $home_id ) {
    $f = get_field('hero_image', $home_id);
    if ( is_array($f) && isset($f['ID']) ) $hero_image_id = (int) $f['ID'];
    elseif ( is_numeric($f) ) $hero_image_id = (int) $f;
    $hero_heading = get_field('hero_heading', $home_id) ?: '';
    $hero_sub     = get_field('hero_subheading', $home_id) ?: '';
    $hero_button_text = get_field('hero_button_text', $home_id) ?: '';
    $hero_button_link = get_field('hero_button_link', $home_id) ?: '';
} else {
    $hero_heading = '';
    $hero_sub = '';
    $hero_button_text = '';
    $hero_button_link = '';
}

// fallback meta
if ( ! $hero_image_id && $home_id ) {
    $m = get_post_meta($home_id, 'hero_image', true);
    if ( is_numeric($m) ) $hero_image_id = (int) $m;
    $hero_heading = $hero_heading ?: get_post_meta($home_id, 'hero_heading', true);
    $hero_sub = $hero_sub ?: get_post_meta($home_id, 'hero_subheading', true);
    $hero_button_text = $hero_button_text ?: get_post_meta($home_id, 'hero_button_text', true);
    $hero_button_link = $hero_button_link ?: get_post_meta($home_id, 'hero_button_link', true);
}

$hero_image_url = $hero_image_id ? wp_get_attachment_image_url( $hero_image_id, 'shopco-hero' ) : '';
?>

<section class="hero-section">

    <div class="hero-text">
      <?php if ( $hero_heading ): ?>
        <h1 class="hero-title"><?php echo wp_kses_post( $hero_heading ); ?></h1>
      <?php endif; ?>

      <?php if ( $hero_sub ): ?>
        <p class="hero-sub"><?php echo wp_kses_post( $hero_sub ); ?></p>
      <?php endif; ?>

      <?php if ( $hero_button_text ): ?>
        <a class="hero-cta hero-cta-wrapper" href="<?php echo esc_url( $hero_button_link ?: '#' ); ?>"><?php echo esc_html( $hero_button_text ); ?></a>
      <?php endif; ?>

      <div class="hero-stats">
        <div class="stat-col">
          <div class="stat-number">200+</div>
          <div class="stat-label">International Brands</div>
        </div>
        <div class="stat-col">
          <div class="stat-number">2,000+</div>
          <div class="stat-label">High-Quality Products</div>
        </div>
        <div class="stat-col full">
          <div class="stat-number">30,000+</div>
          <div class="stat-label">Happy Customers</div>
        </div>
      </div>
    </div>
  </div>
  <div class="container hero-inner">
    <?php if ( $hero_image_url ): ?>
      <div class="hero-media"><img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr( $hero_heading ?: 'Hero' ); ?>"></div>
    <?php endif; ?>
</section>