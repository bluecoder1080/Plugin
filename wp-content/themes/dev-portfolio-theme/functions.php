<?php
/**
 * Dev Portfolio Theme functions and definitions.
 *
 * @package Dev_Portfolio_Theme
 * @since 1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define theme version.
 */
define( 'DEV_PORTFOLIO_THEME_VERSION', '1.0.0' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * @since 1.0.0
 */
function dev_portfolio_theme_setup() {
    /*
     * Make theme available for translation.
     */
    load_theme_textdomain( 'dev-portfolio-theme', get_template_directory() . '/languages' );

    /*
     * Let WordPress manage the document title.
     */
    add_theme_support( 'title-tag' );

    /*
     * Enable support for Post Thumbnails on posts and pages.
     */
    add_theme_support( 'post-thumbnails' );

    /*
     * Add custom image sizes.
     */
    add_image_size( 'project-thumbnail', 600, 400, true );
    add_image_size( 'project-featured', 1200, 675, true );

    /*
     * Register navigation menus.
     */
    register_nav_menus(
        array(
            'primary' => esc_html__( 'Primary Menu', 'dev-portfolio-theme' ),
            'footer'  => esc_html__( 'Footer Menu', 'dev-portfolio-theme' ),
        )
    );

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    /*
     * Add support for core custom logo.
     */
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 60,
            'width'       => 200,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );

    /*
     * Add support for wide alignment in block editor.
     */
    add_theme_support( 'align-wide' );

    /*
     * Add support for responsive embeds.
     */
    add_theme_support( 'responsive-embeds' );

    /*
     * Add support for custom background.
     */
    add_theme_support(
        'custom-background',
        array(
            'default-color' => '0f0f1a',
        )
    );
}
add_action( 'after_setup_theme', 'dev_portfolio_theme_setup' );

/**
 * Set the content width in pixels.
 *
 * @since 1.0.0
 * @global int $content_width
 */
function dev_portfolio_theme_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'dev_portfolio_theme_content_width', 1200 );
}
add_action( 'after_setup_theme', 'dev_portfolio_theme_content_width', 0 );

/**
 * Enqueue scripts and styles.
 *
 * @since 1.0.0
 */
function dev_portfolio_theme_scripts() {
    // Enqueue Google Fonts.
    wp_enqueue_style(
        'dev-portfolio-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fira+Code:wght@400;500&display=swap',
        array(),
        null
    );

    // Enqueue main stylesheet.
    wp_enqueue_style(
        'dev-portfolio-theme-style',
        get_stylesheet_uri(),
        array(),
        DEV_PORTFOLIO_THEME_VERSION
    );

    // Enqueue navigation script.
    wp_enqueue_script(
        'dev-portfolio-theme-navigation',
        get_template_directory_uri() . '/js/navigation.js',
        array(),
        DEV_PORTFOLIO_THEME_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'dev_portfolio_theme_scripts' );

/**
 * Add custom body classes.
 *
 * @since 1.0.0
 * @param array $classes Classes for the body element.
 * @return array Modified classes.
 */
function dev_portfolio_theme_body_classes( $classes ) {
    // Add class for singular pages.
    if ( is_singular() ) {
        $classes[] = 'singular';
    }

    // Add class for project pages.
    if ( is_singular( 'project' ) || is_post_type_archive( 'project' ) ) {
        $classes[] = 'has-projects';
    }

    return $classes;
}
add_filter( 'body_class', 'dev_portfolio_theme_body_classes' );

/**
 * Add custom excerpt length.
 *
 * @since 1.0.0
 * @param int $length Default excerpt length.
 * @return int Modified excerpt length.
 */
function dev_portfolio_theme_excerpt_length( $length ) {
    if ( is_post_type_archive( 'project' ) || is_tax() ) {
        return 20;
    }
    return $length;
}
add_filter( 'excerpt_length', 'dev_portfolio_theme_excerpt_length' );

/**
 * Customize excerpt more string.
 *
 * @since 1.0.0
 * @param string $more Default more string.
 * @return string Modified more string.
 */
function dev_portfolio_theme_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'dev_portfolio_theme_excerpt_more' );

/**
 * Helper function to get project meta with proper escaping.
 *
 * @since 1.0.0
 * @param int    $post_id Post ID.
 * @param string $key Meta key.
 * @return string Escaped meta value.
 */
function dev_portfolio_get_project_meta( $post_id, $key ) {
    $value = get_post_meta( $post_id, $key, true );
    
    if ( strpos( $key, 'url' ) !== false ) {
        return esc_url( $value );
    }
    
    return esc_html( $value );
}

/**
 * Get tech stack as array.
 *
 * @since 1.0.0
 * @param int $post_id Post ID.
 * @return array Array of technologies.
 */
function dev_portfolio_get_tech_stack( $post_id ) {
    $tech_stack = get_post_meta( $post_id, '_project_tech_stack', true );
    
    if ( empty( $tech_stack ) ) {
        return array();
    }
    
    return array_map( 'trim', explode( ',', $tech_stack ) );
}

/**
 * Display project meta fields.
 *
 * @since 1.0.0
 * @param int $post_id Post ID (optional, defaults to current post).
 */
function dev_portfolio_display_project_meta( $post_id = null ) {
    if ( null === $post_id ) {
        $post_id = get_the_ID();
    }
    
    $github_url = dev_portfolio_get_project_meta( $post_id, '_project_github_url' );
    $demo_url   = dev_portfolio_get_project_meta( $post_id, '_project_demo_url' );
    $tech_stack = dev_portfolio_get_tech_stack( $post_id );
    
    if ( empty( $tech_stack ) && empty( $github_url ) && empty( $demo_url ) ) {
        return;
    }
    ?>
    <div class="project-meta">
        <?php if ( ! empty( $tech_stack ) ) : ?>
            <div class="tech-stack">
                <?php foreach ( $tech_stack as $tech ) : ?>
                    <span class="tech-badge"><?php echo esc_html( $tech ); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if ( $github_url || $demo_url ) : ?>
            <div class="project-links">
                <?php if ( $github_url ) : ?>
                    <a href="<?php echo esc_url( $github_url ); ?>" class="project-link project-link--github" target="_blank" rel="noopener noreferrer">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"/>
                        </svg>
                        <?php esc_html_e( 'GitHub', 'dev-portfolio-theme' ); ?>
                    </a>
                <?php endif; ?>
                
                <?php if ( $demo_url ) : ?>
                    <a href="<?php echo esc_url( $demo_url ); ?>" class="project-link project-link--demo" target="_blank" rel="noopener noreferrer">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.604 1h4.146a.25.25 0 01.25.25v4.146a.25.25 0 01-.427.177L13.03 4.03 9.28 7.78a.75.75 0 01-1.06-1.06l3.75-3.75-1.543-1.543A.25.25 0 0110.604 1zM3.75 2A1.75 1.75 0 002 3.75v8.5c0 .966.784 1.75 1.75 1.75h8.5A1.75 1.75 0 0014 12.25v-3.5a.75.75 0 00-1.5 0v3.5a.25.25 0 01-.25.25h-8.5a.25.25 0 01-.25-.25v-8.5a.25.25 0 01.25-.25h3.5a.75.75 0 000-1.5h-3.5z"/>
                        </svg>
                        <?php esc_html_e( 'Live Demo', 'dev-portfolio-theme' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Create navigation JS file on theme activation.
 *
 * @since 1.0.0
 */
function dev_portfolio_theme_activation() {
    $js_dir  = get_template_directory() . '/js';
    $js_file = $js_dir . '/navigation.js';
    
    // Create js directory if it doesn't exist.
    if ( ! file_exists( $js_dir ) ) {
        wp_mkdir_p( $js_dir );
    }
    
    // Create navigation.js if it doesn't exist.
    if ( ! file_exists( $js_file ) ) {
        $js_content = <<<'JS'
/**
 * Navigation handling for mobile menu toggle.
 */
(function() {
    'use strict';

    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-navigation');

    if (toggle && nav) {
        toggle.addEventListener('click', function() {
            nav.classList.toggle('toggled');
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', !expanded);
        });
    }
})();
JS;
        file_put_contents( $js_file, $js_content );
    }
}
add_action( 'after_switch_theme', 'dev_portfolio_theme_activation' );
