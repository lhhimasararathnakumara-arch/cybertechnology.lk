<?php
require 'c:/wamp64/www/cybertechnology.lk/wordpress/wp-load.php';
global $wpdb;
// Find the post IDs that have 'Contact Info' in their Elementor data
$query = "SELECT post_id, meta_value FROM wp_postmeta WHERE meta_key = '_elementor_data' AND meta_value LIKE '%Contact Info%'";
$results = $wpdb->get_results($query);
foreach ($results as $row) {
    if (strpos($row->meta_value, '"Contact Info"') !== false || strpos($row->meta_value, 'Contact Info') !== false) {
        $decoded = json_decode($row->meta_value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            // Traverse to find the second "Contact Info" and replace with "Follow Us"
            $jsonStr = $row->meta_value;
            // Let's do a simple regex or str_replace. If there are 2 occurrences of "Contact Info", replace the last one.
            $count = substr_count($jsonStr, '"title":"Contact Info"');
            if ($count >= 2) {
                // Find all positions
                $pos = strrpos($jsonStr, '"title":"Contact Info"');
                if ($pos !== false) {
                    $jsonStr = substr_replace($jsonStr, '"title":"Follow Us"', $pos, strlen('"title":"Contact Info"'));
                    update_post_meta($row->post_id, '_elementor_data', wp_slash($jsonStr));
                    echo "Updated post $row->post_id\n";
                }
            } else {
                // if it's stored differently
                $pos2 = strrpos($jsonStr, 'Contact Info');
                if($pos2 !== false && substr_count($jsonStr, 'Contact Info') >= 2) {
                     $jsonStr = substr_replace($jsonStr, 'Follow Us', $pos2, strlen('Contact Info'));
                     update_post_meta($row->post_id, '_elementor_data', wp_slash($jsonStr));
                     echo "Updated post $row->post_id based on plain search\n";
                }
            }
        }
    }
}
echo "Done";
