<?php
require 'wp-load.php'; 
$meta = get_post_meta(31, '_elementor_data', true);
if ($meta) {
    echo "Post 31 has Elementor data. Length: " . strlen($meta) . "\n";
    // Check if the text is inside
    if (strpos($meta, 'Welcome to cyber') !== false) {
        echo "Found 'Welcome to cyber' in Post 31 Elementor data!\n";
    }
} else {
    echo "Post 31 has NO Elementor data.\n";
}

$meta26 = get_post_meta(26, '_elementor_data', true);
if ($meta26) {
    echo "Post 26 has Elementor data. Length: " . strlen($meta26) . "\n";
    if (strpos($meta26, 'Welcome to cyber') !== false) {
        echo "Found 'Welcome to cyber' in Post 26 Elementor data!\n";
    }
}
?>
