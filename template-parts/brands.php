<?php
// template-parts/brands.php
if ( ! defined( 'ABSPATH' ) ) exit;

$home_id = function_exists('shopco_homepage_id') ? shopco_homepage_id() : (int) get_option('page_on_front');

// Try ACF gallery or repeater named 'brand_logos'
$logos = false;
if ( function_exists('get_field') && $home_id ) {
    $logos = get_field('brand_logos', $home_id);
}

echo '<section class="brands-bar"><div class="container"><div class="brands-row">';

if ( $logos && is_array($logos) ) {
    foreach ( $logos as $item ) {
        if ( is_array($item) && isset($item['url']) ) {
            $src = $item['url'];
        } elseif ( is_numeric($item) ) {
            $src = wp_get_attachment_image_url($item, 'shopco-brand');
        } else {
            $src = '';
        }
        if ( $src ) {
            echo '<div class="brand-logo"><img src="'.esc_url($src).'" alt=""></div>';
        }
    }
} else {
    // fallback: try Brand CPT featured images
    $cpt = post_type_exists('brand') ? 'brand' : false;
    if ( $cpt ) {
        $q = new WP_Query( array('post_type'=>$cpt,'posts_per_page'=>-1,'orderby'=>'menu_order','order'=>'ASC') );
        if ( $q->have_posts() ) {
            while ( $q->have_posts() ) {
                $q->the_post();
                if ( has_post_thumbnail() ) {
                    $url = get_the_post_thumbnail_url( get_the_ID(), 'shopco-brand' );
                    echo '<div class="brand-logo"><img src="'.esc_url($url).'" alt="'.esc_attr(get_the_title()).'"></div>';
                }
            }
            wp_reset_postdata();
        }
    } else {
        // final fallback: use static images placed at /wp-content/themes/shopco-mobile/assets/brands/
        $static = [
            'versace.png','zara.png','gucci.png','prada.png','calvinklein.png'
        ];
        $theme_uri = get_stylesheet_directory_uri();
        foreach ( $static as $s ) {
            $path = $theme_uri . '/assets/brands/' . $s;
            echo '<div class="brand-logo"><img src="'.esc_url($path).'" alt=""></div>';
        }
    }
}

echo '</div></div></section>';