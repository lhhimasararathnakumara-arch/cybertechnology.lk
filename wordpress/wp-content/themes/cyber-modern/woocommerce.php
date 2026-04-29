<?php
/**
 * The template for displaying all WooCommerce pages (Shop, Cart, Checkout, Single Product)
 */

get_header(); ?>

<main id="primary" class="site-main site-content">
    <div class="woocommerce-container glass-panel main-glass-pad">
        <?php woocommerce_content(); ?>
    </div>
</main>

<?php get_footer(); ?>
