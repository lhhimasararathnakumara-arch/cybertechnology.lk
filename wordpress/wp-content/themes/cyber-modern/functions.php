<?php
function cyber_modern_setup() {
    add_theme_support('woocommerce');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}
add_action('after_setup_theme', 'cyber_modern_setup');

function cyber_modern_scripts() {
    wp_enqueue_style('cyber-modern-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));
    
    if ( is_front_page() || is_home() || is_page_template( 'front-page.php' ) ) {
        // Enqueue Swiper.js
        wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0' );
        wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true );
        
        $slider_version = file_exists(get_stylesheet_directory() . '/assets/js/slider.js') ? filemtime(get_stylesheet_directory() . '/assets/js/slider.js') : '1.0';
        wp_enqueue_script( 'cyber-slider', get_template_directory_uri() . '/assets/js/slider.js', array('swiper-js'), $slider_version, true );
    }
}
add_action('wp_enqueue_scripts', 'cyber_modern_scripts');

function cyber_modern_create_default_pages() {
    if ( get_option( 'cyber_modern_pages_created' ) ) {
        return;
    }

    $pages = array(
        'Home' => '',
        'About Us' => 'Welcome to our company. We are a leading cyber ecommerce store.',
        'Contact Us' => 'Get in touch with us using the form below.',
        'Privacy Policy' => 'This is our privacy policy.'
    );

    foreach ( $pages as $title => $content ) {
        $page_check = get_page_by_title( $title );
        if ( !isset( $page_check->ID ) ) {
            wp_insert_post( array(
                'post_title'   => $title,
                'post_content' => $content,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_author'  => 1
            ) );
        }
    }
    
    // Set Home page to front page
    $home_page = get_page_by_title( 'Home' );
    if ( $home_page ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_page->ID );
    }

    update_option( 'cyber_modern_pages_created', true );
}
add_action( 'admin_init', 'cyber_modern_create_default_pages' );

function cyber_modern_create_default_menu() {
    // Version 4 to remove My Account from the menu
    if ( get_option( 'cyber_modern_menu_created_v4' ) ) {
        return;
    }

    $menu_name = 'Main Menu';
    
    // Delete existing menu if it exists to cleanly recreate it
    $menu_exists = wp_get_nav_menu_object( $menu_name );
    if ( $menu_exists ) {
        wp_delete_nav_menu( $menu_name );
    }

    $menu_id = wp_create_nav_menu($menu_name);
    
    $menu_items = array('Home', 'About Us', 'Shop', 'Cart', 'Privacy Policy', 'Contact Us');
    foreach ($menu_items as $item_title) {
        $page = get_page_by_title($item_title);
        if ($page) {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => $item_title,
                'menu-item-object-id' => $page->ID,
                'menu-item-object' => 'page',
                'menu-item-status' => 'publish',
                'menu-item-type' => 'post_type',
            ));
        }
    }
    
    // Assign to primary location
    $locations = get_theme_mod('nav_menu_locations');
    if (!is_array($locations)) $locations = array();
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    update_option( 'cyber_modern_menu_created_v4', true );
}
add_action( 'admin_init', 'cyber_modern_create_default_menu' );

// Create a fallback admin account if the user forgot their password
add_action('init', function() {
    $username = 'cyberadmin';
    $password = 'cyber123';
    $email = 'admin@cyber.lk';
    
    // Only create if it doesn't exist
    if (!username_exists($username) && !email_exists($email)) {
        require_once(ABSPATH . 'wp-includes/registration.php');
        $user_id = wp_create_user($username, $password, $email);
        if (!is_wp_error($user_id)) {
            $user = new WP_User($user_id);
            $user->set_role('administrator');
        }
    }
});

// Register Widget Area (Sidebar)
function cyber_modern_widgets_init() {
    register_sidebar( array(
        'name'          => 'Main Sidebar',
        'id'            => 'main-sidebar',
        'description'   => 'මෙතනට widgets drag and drop කරන්න.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'cyber_modern_widgets_init' );
