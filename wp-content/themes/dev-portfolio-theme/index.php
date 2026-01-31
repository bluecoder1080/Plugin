<?php
/**
 * The main template file.
 *
 * @package Dev_Portfolio_Theme
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-content">
    <div class="container">
        <?php
        if ( have_posts() ) :

            if ( is_home() && ! is_front_page() ) :
                ?>
                <header class="archive-header">
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                </header>
                <?php
            endif;
            ?>

            <div class="posts-list">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-entry' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium_large' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <header class="entry-header">
                                <?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
                            </header>

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>

                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php esc_html_e( 'Read More', 'dev-portfolio-theme' ); ?> →
                                </a>
                            </footer>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <?php
            the_posts_pagination(
                array(
                    'prev_text' => '←',
                    'next_text' => '→',
                    'class'     => 'pagination',
                )
            );

        else :
            ?>
            <section class="no-results">
                <h1><?php esc_html_e( 'Nothing Found', 'dev-portfolio-theme' ); ?></h1>
                <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for.', 'dev-portfolio-theme' ); ?></p>
            </section>
            <?php
        endif;
        ?>
    </div><!-- .container -->
</main><!-- #primary -->

<?php
get_footer();
