<?php
/**
 * Admin functionality for sliders
 *
 * @package InfiniteMarqueeSlider
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class IMS_Slider_Admin
 * 
 * Handles admin functionality for sliders
 */
class IMS_Slider_Admin {

    /**
     * Initialize admin functionality
     */
    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post', array( $this, 'save_slider_images' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
    }

    /**
     * Add meta boxes for slider images
     */
    public function add_meta_boxes() {
        add_meta_box(
            'ims_slider_images',
            __( 'Slider Images', 'infinite-marquee-slider' ),
            array( $this, 'render_images_meta_box' ),
            'ims_slider',
            'normal',
            'high'
        );
    }

    /**
     * Render the images meta box
     *
     * @param WP_Post $post Current post object.
     */
    public function render_images_meta_box( $post ) {
        // Add nonce for security
        wp_nonce_field( 'ims_save_slider_images', 'ims_slider_images_nonce' );
        
        // Retrieve existing image IDs
        $ids = get_post_meta( $post->ID, '_ims_slider_images', true );
        ?>
        <p>
            <input type="hidden" id="ims_slider_images_ids" name="ims_slider_images_ids" value="<?php echo esc_attr( $ids ); ?>" />
            <button type="button" class="button" id="ims-slider-add-images">
                <?php esc_html_e( 'Add Images', 'infinite-marquee-slider' ); ?>
            </button>
        </p>
        <ul id="ims-slider-image-list"></ul>
        <?php
    }

    /**
     * Save slider images meta data
     *
     * @param int $post_id The ID of the post being saved.
     */
    public function save_slider_images( $post_id ) {
        // Security checks
        if ( ! isset( $_POST['ims_slider_images_nonce'] ) ) {
            return;
        }
        
        if ( ! wp_verify_nonce( $_POST['ims_slider_images_nonce'], 'ims_save_slider_images' ) ) {
            return;
        }
        
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        
        if ( ! isset( $_POST['post_type'] ) || 'ims_slider' !== $_POST['post_type'] ) {
            return;
        }
        
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
        
        // Save the image IDs
        if ( isset( $_POST['ims_slider_images_ids'] ) ) {
            $ids = sanitize_text_field( wp_unslash( $_POST['ims_slider_images_ids'] ) );
            update_post_meta( $post_id, '_ims_slider_images', $ids );
        }
    }

    /**
     * Enqueue admin scripts and styles
     *
     * @param string $hook The current admin page hook.
     */
    public function enqueue_admin_scripts( $hook ) {
        global $post_type;
        
        if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && 'ims_slider' === $post_type ) {
            // Enqueue media uploader
            wp_enqueue_media();
            
            // Enqueue admin CSS
            wp_enqueue_style(
                'ims-admin-style',
                plugin_dir_url( dirname( __FILE__ ) ) . 'assets/css/admin.css',
                array(),
                IMS_VERSION
            );
            
            // Enqueue admin JS
            wp_enqueue_script(
                'ims-admin-script',
                plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/admin.js',
                array( 'jquery' ),
                IMS_VERSION,
                true
            );
        }
    }
}
