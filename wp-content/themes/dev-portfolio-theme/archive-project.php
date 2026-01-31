<?php
/**
 * Template for displaying project archive.
 *
 * @package Dev_Portfolio_Theme
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-content">
    <div class="container">
        <header class="archive-header">
            <h1><?php esc_html_e( 'Projects', 'dev-portfolio-theme' ); ?></h1>
            <p class="archive-description">
                <?php esc_html_e( 'Explore my portfolio of projects showcasing various technologies and solutions.', 'dev-portfolio-theme' ); ?>
            </p>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="projects-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    $tech_stack = dev_portfolio_get_tech_stack( get_the_ID() );
                    $github_url = dev_portfolio_get_project_meta( get_the_ID(), '_project_github_url' );
                    $demo_url   = dev_portfolio_get_project_meta( get_the_ID(), '_project_demo_url' );
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'project-card' ); ?>>
                        <div class="project-thumbnail">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'project-thumbnail' ); ?>
                                </a>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <div class="project-thumbnail-placeholder">
                                        <span>📁</span>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="project-content">
                            <h2 class="project-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <?php if ( has_excerpt() ) : ?>
                                <p class="project-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                            <?php endif; ?>

                            <?php if ( ! empty( $tech_stack ) ) : ?>
                                <div class="tech-stack">
                                    <?php
                                    // Show only first 4 technologies on archive.
                                    $display_techs = array_slice( $tech_stack, 0, 4 );
                                    foreach ( $display_techs as $tech ) :
                                        ?>
                                        <span class="tech-badge"><?php echo esc_html( $tech ); ?></span>
                                    <?php endforeach; ?>
                                    
                                    <?php if ( count( $tech_stack ) > 4 ) : ?>
                                        <span class="tech-badge">+<?php echo esc_html( count( $tech_stack ) - 4 ); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="project-links">
                                <?php if ( $github_url ) : ?>
                                    <a href="<?php echo esc_url( $github_url ); ?>" class="project-link project-link--github" target="_blank" rel="noopener noreferrer">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"/>
                                        </svg>
                                        <?php esc_html_e( 'Code', 'dev-portfolio-theme' ); ?>
                                    </a>
                                <?php endif; ?>

                                <?php if ( $demo_url ) : ?>
                                    <a href="<?php echo esc_url( $demo_url ); ?>" class="project-link project-link--demo" target="_blank" rel="noopener noreferrer">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10.604 1h4.146a.25.25 0 01.25.25v4.146a.25.25 0 01-.427.177L13.03 4.03 9.28 7.78a.75.75 0 01-1.06-1.06l3.75-3.75-1.543-1.543A.25.25 0 0110.604 1zM3.75 2A1.75 1.75 0 002 3.75v8.5c0 .966.784 1.75 1.75 1.75h8.5A1.75 1.75 0 0014 12.25v-3.5a.75.75 0 00-1.5 0v3.5a.25.25 0 01-.25.25h-8.5a.25.25 0 01-.25-.25v-8.5a.25.25 0 01.25-.25h3.5a.75.75 0 000-1.5h-3.5z"/>
                                        </svg>
                                        <?php esc_html_e( 'Demo', 'dev-portfolio-theme' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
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
            ?>

        <?php else : ?>
            <section class="no-results">
                <h2><?php esc_html_e( 'No Projects Found', 'dev-portfolio-theme' ); ?></h2>
                <p><?php esc_html_e( 'There are no projects to display yet. Check back soon!', 'dev-portfolio-theme' ); ?></p>
            </section>
        <?php endif; ?>
    </div><!-- .container -->
</main><!-- #primary -->

<?php
get_footer();
