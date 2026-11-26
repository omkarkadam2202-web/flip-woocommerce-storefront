<?php
// Load parent Astra theme styles
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'astra-child-style', get_stylesheet_uri(), array( 'astra-theme-css' ), '1.0.0' );
});

// Show dynamic 3-day delivery estimate on every product page
add_action( 'woocommerce_single_product_summary', function() {
    $delivery_date = date( 'D, M j', strtotime( '+3 days' ) );
    echo '<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;font-size:14px;margin:12px 0;">';
    echo '<strong>Fast Dispatch:</strong> Order today for estimated delivery by <strong>' . esc_html( $delivery_date ) . '</strong>.';
    echo '</div>';
}, 25 );