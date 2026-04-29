<?php
/**
 * The template for displaying About Us page
 */

get_header(); ?>

<main id="primary" class="site-main site-content">
    <div class="page-header center-text">
        <h1 class="page-title glass-text-gradient"><?php the_title(); ?></h1>
    </div>

    <section class="about-content section-spacing">
        <div class="glass-panel main-glass-pad">
            <?php
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile; // End of the loop.
            ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
