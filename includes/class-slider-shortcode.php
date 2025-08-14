<?php
/**
 * Shortcode functionality for sliders
 *
 * @package InfiniteMarqueeSlider
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class IMS_Slider_Shortcode
 * 
 * Handles shortcode rendering and frontend assets
 */
class IMS_Slider_Shortcode {

    /**
     * Track if assets are already enqueued
     *
     * @var bool
     */
    private static $assets_enqueued = false;

    /**
     * Track if shortcode is used on current page
     *
     * @var bool
     */
    private static $shortcode_used = false;

    /**
     * Initialize shortcode functionality
     */
    public function __construct() {
        add_shortcode( 'infinite_marquee', array( $this, 'render_shortcode' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'conditional_enqueue_assets' ) );
    }

    /**
     * Check if shortcode is used and enqueue assets conditionally
     */
    public function conditional_enqueue_assets() {
        global $post;
        
        if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'infinite_marquee' ) ) {
            $this->enqueue_assets();
        }
    }

    /**
     * Render the marquee slider shortcode
     *
     * @param array $atts Shortcode attributes.
     * @return string HTML for the marquee slider.
     */
    public function render_shortcode( $atts = array() ) {
        $atts = shortcode_atts( array( 'id' => '' ), $atts, 'infinite_marquee' );
        
        // Mark that shortcode is used and enqueue assets if not already done
        self::$shortcode_used = true;
        if ( ! self::$assets_enqueued ) {
            $this->enqueue_assets();
        }
        
        ob_start();
        ?>
        <div class="swiper marquee-swiper">
            <div class="swiper-wrapper marquee-swiper">
                <?php
                $added_dynamic = false;
                
                // Try to load images from custom slider if ID provided
                if ( ! empty( $atts['id'] ) ) {
                    $slider_id = intval( $atts['id'] );
                    if ( 'ims_slider' === get_post_type( $slider_id ) ) {
                        $ids = get_post_meta( $slider_id, '_ims_slider_images', true );
                        if ( ! empty( $ids ) ) {
                            $id_array = array_filter( array_map( 'trim', explode( ',', $ids ) ) );
                            foreach ( $id_array as $img_id ) {
                                $url = wp_get_attachment_image_url( $img_id, 'full' );
                                if ( ! $url ) {
                                    continue;
                                }
                                $alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
                                $added_dynamic = true;
                                ?>
                                <div class="swiper-slide marquee-swiper">
                                    <img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" />
                                </div>
                                <?php
                            }
                        }
                    }
                }
                
                // Fallback sample slides if no dynamic content was added
                if ( ! $added_dynamic ) {
                    echo $this->get_default_slides();
                }
                ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Enqueue frontend assets
     */
    private function enqueue_assets() {
        if ( self::$assets_enqueued ) {
            return;
        }

        // Enqueue Swiper CSS
        wp_enqueue_style(
            'ims-swiper',
            plugin_dir_url( dirname( __FILE__ ) ) . 'assets/vendor/swiper-bundle.min.css',
            array(),
            '11.0.0'
        );

        // Enqueue Swiper JS
        wp_enqueue_script(
            'ims-swiper',
            plugin_dir_url( dirname( __FILE__ ) ) . 'assets/vendor/swiper-bundle.min.js',
            array(),
            '11.0.0',
            true
        );

        // Enqueue custom CSS
        wp_enqueue_style(
            'ims-frontend',
            plugin_dir_url( dirname( __FILE__ ) ) . 'assets/css/frontend.css',
            array( 'ims-swiper' ),
            IMS_VERSION
        );

        // Enqueue custom JS
        wp_enqueue_script(
            'ims-frontend',
            plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/frontend.js',
            array( 'ims-swiper' ),
            IMS_VERSION,
            true
        );
        
        self::$assets_enqueued = true;
    }

    /**
     * Get default slides when no images are configured
     *
     * @return string HTML for default slides
     */
    private function get_default_slides() {
        ob_start();
        ?>
        <div class="swiper-slide marquee-swiper">
            <svg xmlns="http://www.w3.org/2000/svg" width="71" height="55" fill="none" viewBox="0 0 71 55">
                <path fill="#113441" d="M62.883 50.1c.988 0 1.523.734 1.523 1.642v1.723h-.662v-1.616c0-.594-.293-1.115-.908-1.115-.594 0-.894.5-.894 1.102v1.629h-.661v-1.63c0-.6-.3-1.101-.909-1.101-.614 0-.888.52-.888 1.115v1.616h-.66v-1.716c0-.915.52-1.65 1.502-1.65.654 0 1.128.334 1.295.842.18-.508.641-.841 1.262-.841Z" />
                <path fill="#113441" d="M56.498 52.904c.607 0 .941-.528.941-1.135v-1.576h.661v1.656c0 .948-.574 1.696-1.602 1.696-1.015 0-1.59-.755-1.59-1.703v-1.649h.661v1.583c0 .6.328 1.128.929 1.128Z" />
                <path fill="#113441" d="M53.044 53.538c-.608 0-1.075-.24-1.33-.727l.508-.28c.167.326.434.447.795.447.374 0 .661-.154.661-.441 0-.688-1.876-.167-1.876-1.416 0-.574.507-.995 1.222-.995.607 0 1.021.28 1.228.661l-.507.288c-.14-.288-.407-.388-.708-.388-.307 0-.574.16-.574.42 0 .669 1.876.181 1.876 1.416 0 .621-.6 1.015-1.295 1.015Z" />
                <path fill="#113441" d="M48.505 54.967h-.662v-3.145c0-.975.755-1.71 1.743-1.71a1.71 1.71 0 0 1 1.736 1.71c0 .989-.714 1.723-1.71 1.723-.44 0-.84-.194-1.108-.487v1.91Zm1.081-2.043c.608 0 1.075-.5 1.075-1.095 0-.601-.467-1.088-1.075-1.088-.614 0-1.081.487-1.081 1.088 0 .594.467 1.095 1.081 1.095Z" />
                <path fill="#113441" d="M46.306 50.193h.66v3.272h-.66v-3.272Z" />
                <path fill="#113441" d="M55.223 47.207c-5.051 0-8.904-3.885-8.904-8.613 0-4.694 3.853-8.58 8.904-8.58 5.05 0 8.904 3.886 8.904 8.58 0 4.728-3.853 8.613-8.904 8.613Zm0-5.472c1.845 0 3.076-1.425 3.076-3.108 0-1.716-1.23-3.141-3.076-3.141s-3.076 1.425-3.076 3.14c0 1.684 1.23 3.11 3.076 3.11Z" />
            </svg>
        </div>
        <div class="swiper-slide marquee-swiper">
            <svg xmlns="http://www.w3.org/2000/svg" width="187" height="40" fill="none" viewBox="0 0 187 40">
                <path fill="#3A724F" fill-rule="evenodd" d="M19.87 4.567 22.507 0l7.476 4.317-2.636 4.566c-.463.801.23 1.775 1.138 1.6l5.052-.975 1.635 8.477-5.052.974c-8.172 1.576-14.411-7.184-10.25-14.392Z" clip-rule="evenodd" />
                <path fill="#DC8E43" fill-rule="evenodd" d="M15.302 35.433 12.665 40l-7.477-4.316 2.637-4.567c.463-.801-.23-1.775-1.139-1.6l-5.051.974L0 22.015l5.052-.974c8.172-1.576 14.41 7.184 10.25 14.392Z" clip-rule="evenodd" />
            </svg>
        </div>
        <?php
        return ob_get_clean();
    }
}
