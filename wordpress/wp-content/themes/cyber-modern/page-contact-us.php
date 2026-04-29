<?php
/**
 * The template for displaying Contact Us page
 */

get_header(); ?>

<main id="primary" class="site-main site-content">
    <div class="page-header center-text">
        <h1 class="page-title glass-text-gradient"><?php the_title(); ?></h1>
        <p class="page-subtitle">We would love to hear from you.</p>
    </div>

    <section class="contact-section section-spacing">
        <div class="contact-grid">
            <div class="contact-info glass-panel">
                <h3>Get In Touch</h3>
                <p><strong>Address:</strong> 123 Cyber Street, Tech City, LK 10000</p>
                <p><strong>Email:</strong> support@cyber.lk</p>
                <p><strong>Phone:</strong> +94 11 234 5678</p>
                
                <!-- Social Links Placeholder -->
                <div class="social-links" style="margin-top: 2rem;">
                    <a href="#" class="button">Facebook</a>
                    <a href="#" class="button">Instagram</a>
                </div>
            </div>
            
            <div class="contact-form-container glass-panel">
                <h3>Send a Message</h3>
                <?php
                // Display the content which typically contains the shortcode for the contact form (e.g. Contact Form 7)
                while ( have_posts() ) :
                    the_post();
                    the_content();
                endwhile; // End of the loop.
                ?>
                
                <!-- Fallback Form if no plugin is used -->
                <?php if ( empty( get_the_content() ) ) : ?>
                    <form class="custom-contact-form">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required class="glass-input">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required class="glass-input">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" required class="glass-input"></textarea>
                        </div>
                        <button type="submit" class="button">Send Message</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
