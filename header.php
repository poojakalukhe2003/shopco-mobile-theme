<?php
// header.php
if ( ! defined( 'ABSPATH' ) ) exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
  <div class="header-inner container">
    <button class="hamburger" aria-label="Open menu">☰</button>

    <div class="logo-wrap">
      <a class="site-logo" href="<?php echo esc_url( home_url('/') ); ?>">
        <?php if ( function_exists('the_custom_logo') && has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<span class="site-logo-text">SHOP.CO</span>';
        } ?>
      </a>
    </div>

    <div class="header-actions" aria-hidden="false">
      <a class="icon search-icon" href="#" aria-label="Search">🔍</a>
      <a class="icon cart-icon" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Cart">🛒</a>
      <a class="icon account-icon" href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" aria-label="Account">👤</a>
    </div>
  </div>
</header>