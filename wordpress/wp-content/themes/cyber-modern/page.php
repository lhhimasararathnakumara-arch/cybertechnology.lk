<?php
/**
 * The template for displaying all single pages (Privacy Policy, Terms of Service, etc)
 */

get_header(); ?>

<main id="primary" class="site-main site-content">
    <div class="page-header">
        <h1 class="page-title glass-text-gradient"><?php the_title(); ?></h1>
    </div>

    <section class="page-content glass-panel main-glass-pad section-spacing">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile; // End of the loop.
        ?>
    </section>
</main>

<?php get_footer(); ?>
