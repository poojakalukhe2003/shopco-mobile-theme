<?php
$home_id = (int) get_option('page_on_front');
$term_id = 0;
if ( function_exists('get_field') && $home_id ) {
    $term_id = get_field('new_arrivals_category', $home_id); // expects term id
}

// fallback to slug 'new-arrivals'
if ( empty($term_id) ) {
    $term = get_term_by('slug','new-arrivals','product_cat');
    if ( $term ) $term_id = $term->term_id;
}

if ( ! $term_id ) return;
$args = [
    'post_type'=>'product',
    'posts_per_page'=>2,
    'tax_query'=>[ ['taxonomy'=>'product_cat','field'=>'term_id','terms'=>intval($term_id)] ]
];
$q = new WP_Query($args);
if ( $q->have_posts() ): ?>
  <section class="new-arrivals-section">
    <div class="container">
      <h2 class="section-title">New Arrivals</h2>
      <div class="cards">
        <?php while ( $q->have_posts() ): $q->the_post();
            $product = wc_get_product(get_the_ID());
            $img = get_the_post_thumbnail_url(get_the_ID(),'shopco-product');
            ?>
            <article class="product-card">
              <a href="<?php the_permalink(); ?>">
                <?php if ( $img ): ?><div class="product-img"><img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>"></div><?php endif; ?>
                <h3 class="product-title"><?php the_title(); ?></h3>
                <div class="product-price"><?php echo $product ? $product->get_price_html() : ''; ?></div>
              </a>
            </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>

      <a href="<?php echo esc_url(get_term_link(intval($term_id),'product_cat')); ?>" class="btn-viewall">View All</a>
    </div>
  </section>
<?php endif; ?>