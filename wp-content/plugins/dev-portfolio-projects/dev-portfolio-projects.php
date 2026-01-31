<?php
/**
 * Plugin Name: Dev Portfolio Projects
 * Plugin URI: https://github.com/your-username/dev-portfolio-projects
 * Description: A custom post type plugin for developer portfolios with Projects CPT, meta fields, shortcode, and REST API.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: dev-portfolio-projects
 * Domain Path: /languages
 *
 * @package Dev_Portfolio_Projects
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main plugin class.
 *
 * @since 1.0.0
 */
class Dev_Portfolio_Projects {

    /**
     * Plugin version.
     *
     * @var string
     */
    const VERSION = '1.0.0';

    /**
     * Custom post type name.
     *
     * @var string
     */
    const POST_TYPE = 'project';

    /**
     * REST API namespace.
     *
     * @var string
     */
    const REST_NAMESPACE = 'devportfolio/v1';

    /**
     * Meta field keys.
     *
     * @var array
     */
    private $meta_fields = array(
        '_project_tech_stack' => 'Tech Stack',
        '_project_github_url' => 'GitHub URL',
        '_project_demo_url'   => 'Live Demo URL',
    );

    /**
     * Constructor.
     */
    public function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks and filters.
     *
     * @since 1.0.0
     */
    private function init_hooks() {
        // Register custom post type.
        add_action( 'init', array( $this, 'register_post_type' ) );

        // Add meta boxes.
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );

        // Save meta fields.
        add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_meta_fields' ), 10, 2 );

        // Register shortcode.
        add_shortcode( 'dev_projects', array( $this, 'render_shortcode' ) );

        // Register REST API routes.
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );

        // Enqueue frontend styles.
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
    }

    /**
     * Register the Projects custom post type.
     *
     * @since 1.0.0
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Projects', 'Post type general name', 'dev-portfolio-projects' ),
            'singular_name'         => _x( 'Project', 'Post type singular name', 'dev-portfolio-projects' ),
            'menu_name'             => _x( 'Projects', 'Admin Menu text', 'dev-portfolio-projects' ),
            'name_admin_bar'        => _x( 'Project', 'Add New on Toolbar', 'dev-portfolio-projects' ),
            'add_new'               => __( 'Add New', 'dev-portfolio-projects' ),
            'add_new_item'          => __( 'Add New Project', 'dev-portfolio-projects' ),
            'new_item'              => __( 'New Project', 'dev-portfolio-projects' ),
            'edit_item'             => __( 'Edit Project', 'dev-portfolio-projects' ),
            'view_item'             => __( 'View Project', 'dev-portfolio-projects' ),
            'all_items'             => __( 'All Projects', 'dev-portfolio-projects' ),
            'search_items'          => __( 'Search Projects', 'dev-portfolio-projects' ),
            'parent_item_colon'     => __( 'Parent Projects:', 'dev-portfolio-projects' ),
            'not_found'             => __( 'No projects found.', 'dev-portfolio-projects' ),
            'not_found_in_trash'    => __( 'No projects found in Trash.', 'dev-portfolio-projects' ),
            'featured_image'        => _x( 'Project Cover Image', 'Overrides the "Featured Image" phrase', 'dev-portfolio-projects' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the "Set featured image" phrase', 'dev-portfolio-projects' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the "Remove featured image" phrase', 'dev-portfolio-projects' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the "Use as featured image" phrase', 'dev-portfolio-projects' ),
            'archives'              => _x( 'Project archives', 'The post type archive label', 'dev-portfolio-projects' ),
            'insert_into_item'      => _x( 'Insert into project', 'Overrides the "Insert into post" phrase', 'dev-portfolio-projects' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this project', 'Overrides the "Uploaded to this post" phrase', 'dev-portfolio-projects' ),
            'filter_items_list'     => _x( 'Filter projects list', 'Screen reader text', 'dev-portfolio-projects' ),
            'items_list_navigation' => _x( 'Projects list navigation', 'Screen reader text', 'dev-portfolio-projects' ),
            'items_list'            => _x( 'Projects list', 'Screen reader text', 'dev-portfolio-projects' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'projects' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-portfolio',
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
            'show_in_rest'       => true, // Enable Gutenberg editor and REST API.
        );

        register_post_type( self::POST_TYPE, $args );
    }

    /**
     * Add meta boxes for project fields.
     *
     * @since 1.0.0
     */
    public function add_meta_boxes() {
        add_meta_box(
            'dev_portfolio_project_details',
            __( 'Project Details', 'dev-portfolio-projects' ),
            array( $this, 'render_meta_box' ),
            self::POST_TYPE,
            'normal',
            'high'
        );
    }

    /**
     * Render the meta box content.
     *
     * @since 1.0.0
     * @param WP_Post $post The post object.
     */
    public function render_meta_box( $post ) {
        // Add nonce for security.
        wp_nonce_field( 'dev_portfolio_save_meta', 'dev_portfolio_meta_nonce' );

        // Get current values.
        $tech_stack = get_post_meta( $post->ID, '_project_tech_stack', true );
        $github_url = get_post_meta( $post->ID, '_project_github_url', true );
        $demo_url   = get_post_meta( $post->ID, '_project_demo_url', true );
        ?>
        <table class="form-table" role="presentation">
            <tbody>
                <tr>
                    <th scope="row">
                        <label for="project_tech_stack"><?php esc_html_e( 'Tech Stack', 'dev-portfolio-projects' ); ?></label>
                    </th>
                    <td>
                        <input 
                            type="text" 
                            id="project_tech_stack" 
                            name="project_tech_stack" 
                            value="<?php echo esc_attr( $tech_stack ); ?>" 
                            class="large-text"
                            placeholder="<?php esc_attr_e( 'e.g., React, Node.js, MongoDB', 'dev-portfolio-projects' ); ?>"
                        />
                        <p class="description"><?php esc_html_e( 'Comma-separated list of technologies used.', 'dev-portfolio-projects' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="project_github_url"><?php esc_html_e( 'GitHub URL', 'dev-portfolio-projects' ); ?></label>
                    </th>
                    <td>
                        <input 
                            type="url" 
                            id="project_github_url" 
                            name="project_github_url" 
                            value="<?php echo esc_url( $github_url ); ?>" 
                            class="large-text"
                            placeholder="<?php esc_attr_e( 'https://github.com/username/repo', 'dev-portfolio-projects' ); ?>"
                        />
                        <p class="description"><?php esc_html_e( 'Link to the project repository.', 'dev-portfolio-projects' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="project_demo_url"><?php esc_html_e( 'Live Demo URL', 'dev-portfolio-projects' ); ?></label>
                    </th>
                    <td>
                        <input 
                            type="url" 
                            id="project_demo_url" 
                            name="project_demo_url" 
                            value="<?php echo esc_url( $demo_url ); ?>" 
                            class="large-text"
                            placeholder="<?php esc_attr_e( 'https://your-demo-site.com', 'dev-portfolio-projects' ); ?>"
                        />
                        <p class="description"><?php esc_html_e( 'Link to the live demo or deployed application.', 'dev-portfolio-projects' ); ?></p>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php
    }

    /**
     * Save meta field values.
     *
     * @since 1.0.0
     * @param int     $post_id The post ID.
     * @param WP_Post $post    The post object.
     */
    public function save_meta_fields( $post_id, $post ) {
        // Verify nonce.
        if ( ! isset( $_POST['dev_portfolio_meta_nonce'] ) || 
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dev_portfolio_meta_nonce'] ) ), 'dev_portfolio_save_meta' ) ) {
            return;
        }

        // Check autosave.
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Check permissions.
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Save tech stack.
        if ( isset( $_POST['project_tech_stack'] ) ) {
            update_post_meta(
                $post_id,
                '_project_tech_stack',
                sanitize_text_field( wp_unslash( $_POST['project_tech_stack'] ) )
            );
        }

        // Save GitHub URL.
        if ( isset( $_POST['project_github_url'] ) ) {
            update_post_meta(
                $post_id,
                '_project_github_url',
                esc_url_raw( wp_unslash( $_POST['project_github_url'] ) )
            );
        }

        // Save Demo URL.
        if ( isset( $_POST['project_demo_url'] ) ) {
            update_post_meta(
                $post_id,
                '_project_demo_url',
                esc_url_raw( wp_unslash( $_POST['project_demo_url'] ) )
            );
        }
    }

    /**
     * Render the [dev_projects] shortcode.
     *
     * @since 1.0.0
     * @param array $atts Shortcode attributes.
     * @return string HTML output.
     */
    public function render_shortcode( $atts ) {
        $atts = shortcode_atts(
            array(
                'count'   => -1,
                'columns' => 3,
                'orderby' => 'date',
                'order'   => 'DESC',
            ),
            $atts,
            'dev_projects'
        );

        $args = array(
            'post_type'      => self::POST_TYPE,
            'posts_per_page' => intval( $atts['count'] ),
            'orderby'        => sanitize_key( $atts['orderby'] ),
            'order'          => strtoupper( sanitize_key( $atts['order'] ) ) === 'ASC' ? 'ASC' : 'DESC',
        );

        $projects = new WP_Query( $args );

        if ( ! $projects->have_posts() ) {
            return '<p class="dev-portfolio-no-projects">' . esc_html__( 'No projects found.', 'dev-portfolio-projects' ) . '</p>';
        }

        $columns = intval( $atts['columns'] );
        $columns = min( max( $columns, 1 ), 4 ); // Limit columns between 1 and 4.

        ob_start();
        ?>
        <div class="dev-portfolio-projects dev-portfolio-columns-<?php echo esc_attr( $columns ); ?>">
            <?php
            while ( $projects->have_posts() ) {
                $projects->the_post();
                $tech_stack = get_post_meta( get_the_ID(), '_project_tech_stack', true );
                $github_url = get_post_meta( get_the_ID(), '_project_github_url', true );
                $demo_url   = get_post_meta( get_the_ID(), '_project_demo_url', true );
                ?>
                <article class="dev-portfolio-project-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="dev-portfolio-project-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium_large' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="dev-portfolio-project-content">
                        <h3 class="dev-portfolio-project-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        
                        <?php if ( has_excerpt() ) : ?>
                            <p class="dev-portfolio-project-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                        <?php endif; ?>
                        
                        <?php if ( $tech_stack ) : ?>
                            <div class="dev-portfolio-tech-stack">
                                <?php
                                $technologies = array_map( 'trim', explode( ',', $tech_stack ) );
                                foreach ( $technologies as $tech ) :
                                    ?>
                                    <span class="dev-portfolio-tech-badge"><?php echo esc_html( $tech ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="dev-portfolio-project-links">
                            <?php if ( $github_url ) : ?>
                                <a href="<?php echo esc_url( $github_url ); ?>" class="dev-portfolio-link dev-portfolio-github" target="_blank" rel="noopener noreferrer">
                                    <span class="dashicons dashicons-github"></span>
                                    <?php esc_html_e( 'GitHub', 'dev-portfolio-projects' ); ?>
                                </a>
                            <?php endif; ?>
                            
                            <?php if ( $demo_url ) : ?>
                                <a href="<?php echo esc_url( $demo_url ); ?>" class="dev-portfolio-link dev-portfolio-demo" target="_blank" rel="noopener noreferrer">
                                    <span class="dashicons dashicons-external"></span>
                                    <?php esc_html_e( 'Live Demo', 'dev-portfolio-projects' ); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php
            }
            wp_reset_postdata();
            ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Enqueue frontend styles.
     *
     * @since 1.0.0
     */
    public function enqueue_styles() {
        // Only enqueue on pages with shortcode or project archives/singles.
        global $post;
        $should_enqueue = is_post_type_archive( self::POST_TYPE ) || 
                          is_singular( self::POST_TYPE ) || 
                          ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'dev_projects' ) );

        if ( $should_enqueue ) {
            wp_enqueue_style( 'dashicons' );
            wp_add_inline_style( 'dashicons', $this->get_inline_styles() );
        }
    }

    /**
     * Get inline CSS styles for the shortcode output.
     *
     * @since 1.0.0
     * @return string CSS styles.
     */
    private function get_inline_styles() {
        return '
            .dev-portfolio-projects {
                display: grid;
                gap: 2rem;
                padding: 1rem 0;
            }
            .dev-portfolio-columns-1 { grid-template-columns: 1fr; }
            .dev-portfolio-columns-2 { grid-template-columns: repeat(2, 1fr); }
            .dev-portfolio-columns-3 { grid-template-columns: repeat(3, 1fr); }
            .dev-portfolio-columns-4 { grid-template-columns: repeat(4, 1fr); }
            
            @media (max-width: 992px) {
                .dev-portfolio-columns-3,
                .dev-portfolio-columns-4 { grid-template-columns: repeat(2, 1fr); }
            }
            @media (max-width: 576px) {
                .dev-portfolio-columns-2,
                .dev-portfolio-columns-3,
                .dev-portfolio-columns-4 { grid-template-columns: 1fr; }
            }
            
            .dev-portfolio-project-card {
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .dev-portfolio-project-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
            }
            
            .dev-portfolio-project-thumbnail img {
                width: 100%;
                height: 200px;
                object-fit: cover;
                display: block;
            }
            
            .dev-portfolio-project-content {
                padding: 1.5rem;
            }
            
            .dev-portfolio-project-title {
                margin: 0 0 0.75rem;
                font-size: 1.25rem;
            }
            .dev-portfolio-project-title a {
                color: #1a1a1a;
                text-decoration: none;
            }
            .dev-portfolio-project-title a:hover {
                color: #0073aa;
            }
            
            .dev-portfolio-project-excerpt {
                color: #666;
                font-size: 0.9rem;
                line-height: 1.6;
                margin-bottom: 1rem;
            }
            
            .dev-portfolio-tech-stack {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
                margin-bottom: 1rem;
            }
            
            .dev-portfolio-tech-badge {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: #fff;
                padding: 0.25rem 0.75rem;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 500;
            }
            
            .dev-portfolio-project-links {
                display: flex;
                gap: 1rem;
            }
            
            .dev-portfolio-link {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                padding: 0.5rem 1rem;
                border-radius: 6px;
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                transition: background-color 0.2s ease;
            }
            
            .dev-portfolio-github {
                background: #24292e;
                color: #fff;
            }
            .dev-portfolio-github:hover {
                background: #444d56;
                color: #fff;
            }
            
            .dev-portfolio-demo {
                background: #0073aa;
                color: #fff;
            }
            .dev-portfolio-demo:hover {
                background: #005a87;
                color: #fff;
            }
            
            .dev-portfolio-no-projects {
                text-align: center;
                color: #666;
                padding: 2rem;
            }
        ';
    }

    /**
     * Register REST API routes.
     *
     * @since 1.0.0
     */
    public function register_rest_routes() {
        register_rest_route(
            self::REST_NAMESPACE,
            '/projects',
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => array( $this, 'get_projects_api' ),
                'permission_callback' => '__return_true', // Public endpoint.
                'args'                => array(
                    'per_page' => array(
                        'description'       => __( 'Maximum number of items to return.', 'dev-portfolio-projects' ),
                        'type'              => 'integer',
                        'default'           => 10,
                        'minimum'           => 1,
                        'maximum'           => 100,
                        'sanitize_callback' => 'absint',
                    ),
                    'page'     => array(
                        'description'       => __( 'Current page of the collection.', 'dev-portfolio-projects' ),
                        'type'              => 'integer',
                        'default'           => 1,
                        'minimum'           => 1,
                        'sanitize_callback' => 'absint',
                    ),
                    'orderby'  => array(
                        'description'       => __( 'Sort collection by attribute.', 'dev-portfolio-projects' ),
                        'type'              => 'string',
                        'default'           => 'date',
                        'enum'              => array( 'date', 'title', 'id', 'modified' ),
                        'sanitize_callback' => 'sanitize_key',
                    ),
                    'order'    => array(
                        'description'       => __( 'Order sort attribute ascending or descending.', 'dev-portfolio-projects' ),
                        'type'              => 'string',
                        'default'           => 'desc',
                        'enum'              => array( 'asc', 'desc' ),
                        'sanitize_callback' => 'sanitize_key',
                    ),
                ),
            )
        );

        // Single project endpoint.
        register_rest_route(
            self::REST_NAMESPACE,
            '/projects/(?P<id>\d+)',
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => array( $this, 'get_single_project_api' ),
                'permission_callback' => '__return_true',
                'args'                => array(
                    'id' => array(
                        'description'       => __( 'Unique identifier for the project.', 'dev-portfolio-projects' ),
                        'type'              => 'integer',
                        'required'          => true,
                        'sanitize_callback' => 'absint',
                    ),
                ),
            )
        );
    }

    /**
     * Handle GET request for projects list.
     *
     * @since 1.0.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response|WP_Error Response object.
     */
    public function get_projects_api( $request ) {
        $args = array(
            'post_type'      => self::POST_TYPE,
            'posts_per_page' => $request->get_param( 'per_page' ),
            'paged'          => $request->get_param( 'page' ),
            'orderby'        => $request->get_param( 'orderby' ),
            'order'          => strtoupper( $request->get_param( 'order' ) ),
        );

        $query    = new WP_Query( $args );
        $projects = array();

        foreach ( $query->posts as $post ) {
            $projects[] = $this->prepare_project_for_response( $post );
        }

        $response = rest_ensure_response( $projects );

        // Add pagination headers.
        $response->header( 'X-WP-Total', $query->found_posts );
        $response->header( 'X-WP-TotalPages', $query->max_num_pages );

        return $response;
    }

    /**
     * Handle GET request for a single project.
     *
     * @since 1.0.0
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response|WP_Error Response object.
     */
    public function get_single_project_api( $request ) {
        $project_id = $request->get_param( 'id' );
        $post       = get_post( $project_id );

        if ( ! $post || self::POST_TYPE !== $post->post_type ) {
            return new WP_Error(
                'project_not_found',
                __( 'Project not found.', 'dev-portfolio-projects' ),
                array( 'status' => 404 )
            );
        }

        return rest_ensure_response( $this->prepare_project_for_response( $post ) );
    }

    /**
     * Prepare a project for API response.
     *
     * @since 1.0.0
     * @param WP_Post $post Post object.
     * @return array Formatted project data.
     */
    private function prepare_project_for_response( $post ) {
        $tech_stack = get_post_meta( $post->ID, '_project_tech_stack', true );
        $thumbnail  = get_the_post_thumbnail_url( $post->ID, 'full' );

        return array(
            'id'           => $post->ID,
            'title'        => get_the_title( $post ),
            'slug'         => $post->post_name,
            'excerpt'      => get_the_excerpt( $post ),
            'content'      => apply_filters( 'the_content', $post->post_content ),
            'permalink'    => get_permalink( $post ),
            'date'         => get_the_date( 'c', $post ),
            'modified'     => get_the_modified_date( 'c', $post ),
            'featured_image' => $thumbnail ? $thumbnail : null,
            'meta'         => array(
                'tech_stack' => $tech_stack ? array_map( 'trim', explode( ',', $tech_stack ) ) : array(),
                'github_url' => get_post_meta( $post->ID, '_project_github_url', true ),
                'demo_url'   => get_post_meta( $post->ID, '_project_demo_url', true ),
            ),
        );
    }
}

// Initialize the plugin.
new Dev_Portfolio_Projects();

/**
 * Flush rewrite rules on activation.
 *
 * @since 1.0.0
 */
function dev_portfolio_projects_activate() {
    $plugin = new Dev_Portfolio_Projects();
    $plugin->register_post_type();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'dev_portfolio_projects_activate' );

/**
 * Flush rewrite rules on deactivation.
 *
 * @since 1.0.0
 */
function dev_portfolio_projects_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'dev_portfolio_projects_deactivate' );
