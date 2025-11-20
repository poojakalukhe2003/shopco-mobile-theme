<?php
// template-parts/announcement.php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Announcement bar — only show if ACF field (announcement_bar_text) is set on the homepage.
 * If you want a fallback default message, you can set it in the WP admin ACF field instead.
 */

// Get homepage ID (uses helper if available; fallback to option)
$home_id = 0;
if ( function_exists('shopco_homepage_id') ) {
    $home_id = (int) shopco_homepage_id();
} else {
    $home_id = (int) get_option('page_on_front');
}

$announcement = '';

// Try ACF first (safe check)
if ( function_exists('get_field') && $home_id ) {
    $announcement = trim( get_field( 'announcement_bar_text', $home_id ) );
}

// Also allow plain postmeta if someone saved that way (just in case)
if ( empty( $announcement ) && $home_id ) {
    $meta = get_post_meta( $home_id, 'announcement_bar_text', true );
    if ( ! empty( $meta ) ) {
        $announcement = trim( $meta );
    }
}

// If still empty, do nothing (no fallback printed)
if ( empty( $announcement ) ) {
    return;
}

// Output - allow basic HTML but sanitize
?>
<div class="announcement-bar" role="region" aria-label="Announcement">
  <div class="announcement-inner container">
    <?php echo wp_kses_post( $announcement ); ?>
  </div>
</div>