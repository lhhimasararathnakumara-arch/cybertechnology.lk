<?php
require 'c:/wamp64/www/cybertechnology.lk/wordpress/wp-load.php';
$data = get_post_meta(113, '_elementor_data', true);
file_put_contents('elementor_113.json', $data);
echo "JSON has been written to elementor_113.json";
