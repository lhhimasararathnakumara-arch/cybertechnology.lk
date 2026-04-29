<?php
require 'c:/wamp64/www/cybertechnology.lk/wordpress/wp-load.php';

// Directly call the menu creator
include_once 'c:/wamp64/www/cybertechnology.lk/wordpress/wp-admin/includes/nav-menu.php';
cyber_modern_create_default_menu();

// Update prices for products to convert them from Read More to Add To Cart
// Monitors (ID: 85)
update_post_meta(85, '_regular_price', '45000');
update_post_meta(85, '_price', '45000');

// Laptops (ID: 83)
update_post_meta(83, '_regular_price', '150000');
update_post_meta(83, '_price', '150000');

// Desktop Computers (ID: 82)
update_post_meta(82, '_regular_price', '250000');
update_post_meta(82, '_price', '250000');

// Clear WooCommerce transients for pricing to reflect instantly
wc_delete_product_transients(85);
wc_delete_product_transients(83);
wc_delete_product_transients(82);

echo "WooCommerce and Menu fixed.\n";
