<?php
/**
 * The template for the homepage
 */

get_header(); ?>

<main id="primary" class="site-main site-content">
    <!-- Beautiful Swiper Slider Section -->
    <section class="hero-section homepage-slider-section">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide premium-slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/slider_pc_build_1776625417249.png');">
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <h1 class="slide-title">Next-Gen Tech For <br><span class="cyan-gradient">Next-Gen Creators</span></h1>
                        <p class="slide-subtitle">Sri Lanka's premium destination for high-performance laptops, custom PC builds, and elite gaming gear.</p>
                        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url( wc_get_page_permalink( 'shop' ) ) : '#'; ?>" class="button cyan-btn">Shop Now</a>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide premium-slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/slider_gaming_laptop_1776625447499.png');">
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <h1 class="slide-title">Unleash Ultimate <br><span class="cyan-gradient">Portability</span></h1>
                        <p class="slide-subtitle">Experience desktop-level performance wherever you go with our top-tier gaming laptop lineup.</p>
                        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url( wc_get_page_permalink( 'shop' ) ) : '#'; ?>" class="button cyan-btn">Explore Laptops</a>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide premium-slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/slider_gear_1776625560679.png');">
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <h1 class="slide-title">Elite Gear For <br><span class="cyan-gradient">Elite Gamers</span></h1>
                        <p class="slide-subtitle">Elevate your play with precision-engineered peripherals, mechanical keyboards, and immersive headsets.</p>
                        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url( wc_get_page_permalink( 'shop' ) ) : '#'; ?>" class="button cyan-btn">Browse Gear</a>
                    </div>
                </div>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Navigation -->
            <div class="swiper-button-prev circular-nav"></div>
            <div class="swiper-button-next circular-nav"></div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products section-spacing">
        <?php echo do_shortcode('[featured_products limit="4" columns="4"]'); ?>
    </section>

    <!-- Page Content (for Elementor/Gutenberg) -->
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            the_content();
        endwhile;
    endif;
    ?>


    <!-- Call to Action Section -->
    <section class="cta-section section-spacing glass-panel">
        <div class="cta-content" style="text-align: center;">
            <h2>Build Your Dream Setup</h2>
            <p>Explore our premium component collections carefully curated just for you.</p>
            <br>
            <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url( wc_get_page_permalink( 'shop' ) ) : home_url('/shop'); ?>" class="button">Shop Now</a>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var shopUrl = '<?php echo function_exists('wc_get_page_permalink') ? esc_url( wc_get_page_permalink( 'shop' ) ) : home_url('/shop'); ?>';
        var buttons = document.querySelectorAll('.elementor-button, a[href="#"], a.button');
        buttons.forEach(function(btn) {
            // Only replace if it does not already go somewhere specific (like another page)
            // But since they asked for ANY button, let's force all of them if they are an elementor button, or have href="#"
            if(btn.getAttribute('href') === '#' || btn.classList.contains('elementor-button')) {
                btn.href = shopUrl;
            }
        });
    });
    </script>
</main>

<?php get_footer(); ?>
