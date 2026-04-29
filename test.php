<?php
require 'c:/wamp64/www/cybertechnology.lk/wordpress/wp-load.php';
global $wpdb;
$query = "SELECT p.ID, p.post_title, p.post_type FROM wp_posts p JOIN wp_postmeta pm ON p.ID = pm.post_id WHERE pm.meta_key = '_elementor_data' AND pm.meta_value LIKE '%Contact Info%'";
$results = $wpdb->get_results($query);
print_r($results);
