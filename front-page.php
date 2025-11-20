<?php
// front-page.php
if ( ! defined( 'ABSPATH' ) ) exit;

get_template_part( 'template-parts/announcement' );
get_header();
get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/brands' );
get_template_part( 'template-parts/new-arrivals' );
get_footer();