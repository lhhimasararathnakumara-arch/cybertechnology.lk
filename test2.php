<?php
require 'c:/wamp64/www/cybertechnology.lk/wordpress/wp-load.php';
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
);
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post();
    global $product;
    echo "ID: " . get_the_ID() . " | Title: " . get_the_title() . " | Price: " . $product->get_price() . " | Regular Price: " . $product->get_regular_price() . " | Stock: " . $product->get_stock_status() . " | Type: " . $product->get_type() . "\n";
endwhile;
wp_reset_query();
