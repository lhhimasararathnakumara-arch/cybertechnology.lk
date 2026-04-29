<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></h1>
        <nav class="site-nav">
            <?php 
            wp_nav_menu( array( 
                'theme_location' => 'primary', 
                'fallback_cb' => false, 
                'container' => false, 
                'menu_id' => 'primary-menu',
                'menu_class' => 'nav-links' 
            ) ); 
            ?>
        </nav>
    </header>
