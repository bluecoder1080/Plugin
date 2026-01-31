    <footer id="colophon" class="site-footer">
        <div class="container">
            <?php if ( has_nav_menu( 'footer' ) ) : ?>
                <nav class="footer-navigation">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-links',
                            'depth'          => 1,
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </nav>
            <?php endif; ?>
            
            <p>
                &copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> 
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>. 
                <?php esc_html_e( 'All rights reserved.', 'dev-portfolio-theme' ); ?>
            </p>
        </div><!-- .container -->
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
