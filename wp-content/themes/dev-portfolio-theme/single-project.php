<?php
/**
 * Template for displaying single project.
 *
 * @package Dev_Portfolio_Theme
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-content">
    <div class="container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-project' ); ?>>
                <header class="project-header">
                    <h1 class="project-title"><?php the_title(); ?></h1>
                    
                    <?php dev_portfolio_display_project_meta(); ?>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="project-featured-image">
                        <?php the_post_thumbnail( 'project-featured' ); ?>
                    </div>
                <?php endif; ?>

                <div class="project-body">
                    <?php the_content(); ?>
                </div>

                <footer class="project-footer">
                    <nav class="post-navigation">
                        <div class="nav-previous">
                            <?php
                            previous_post_link(
                                '<span class="nav-label">' . esc_html__( 'Previous Project', 'dev-portfolio-theme' ) . '</span>%link',
                                '<span class="nav-title">← %title</span>'
                            );
                            ?>
                        </div>
                        <div class="nav-next">
                            <?php
                            next_post_link(
                                '<span class="nav-label">' . esc_html__( 'Next Project', 'dev-portfolio-theme' ) . '</span>%link',
                                '<span class="nav-title">%title →</span>'
                            );
                            ?>
                        </div>
                    </nav>
                </footer>
            </article>
            <?php
        endwhile;
        ?>
    </div><!-- .container -->
</main><!-- #primary -->

<style>
    .single-project .project-header {
        text-align: center;
        margin-bottom: var(--spacing-2xl);
    }
    
    .single-project .project-title {
        font-size: clamp(2rem, 5vw, 3rem);
        margin-bottom: var(--spacing-lg);
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .single-project .project-meta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--spacing-md);
    }
    
    .single-project .project-featured-image {
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: var(--spacing-2xl);
        box-shadow: var(--shadow-lg);
    }
    
    .single-project .project-body {
        max-width: 800px;
        margin: 0 auto var(--spacing-2xl);
        font-size: 1.125rem;
        line-height: 1.8;
    }
    
    .single-project .project-body p {
        margin-bottom: var(--spacing-lg);
    }
    
    .single-project .project-body h2,
    .single-project .project-body h3 {
        margin-top: var(--spacing-2xl);
    }
    
    .single-project .project-body ul,
    .single-project .project-body ol {
        margin-bottom: var(--spacing-lg);
        padding-left: var(--spacing-xl);
    }
    
    .single-project .project-body li {
        margin-bottom: var(--spacing-sm);
    }
    
    .post-navigation {
        display: flex;
        justify-content: space-between;
        gap: var(--spacing-lg);
        padding-top: var(--spacing-2xl);
        border-top: 1px solid var(--color-border);
        margin-top: var(--spacing-2xl);
    }
    
    .post-navigation .nav-previous,
    .post-navigation .nav-next {
        flex: 1;
    }
    
    .post-navigation .nav-next {
        text-align: right;
    }
    
    .post-navigation .nav-label {
        display: block;
        font-size: 0.875rem;
        color: var(--color-text-muted);
        margin-bottom: var(--spacing-xs);
    }
    
    .post-navigation .nav-title {
        color: var(--color-primary);
        font-weight: 500;
    }
    
    .post-navigation a:hover .nav-title {
        color: var(--color-accent);
    }
    
    @media (max-width: 576px) {
        .post-navigation {
            flex-direction: column;
        }
        
        .post-navigation .nav-next {
            text-align: left;
        }
    }
</style>

<?php
get_footer();
