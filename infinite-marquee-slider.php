<?php
/**
 * Plugin Name:       Infinite Marquee Slider
 * Plugin URI:        https://example.com/
 * Description:       A simple WordPress plugin to create image sliders with marquee effect using Swiper.js. Create sliders, add images, and use shortcodes to display them.
 * Version:           2.0.0
 * Author:            Your Name
 * License:           GPL2
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       infinite-marquee-slider
 * Requires at least: 5.0
 * Tested up to:      6.3
 * Requires PHP:      7.4
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'IMS_VERSION', '2.0.0' );
define( 'IMS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'IMS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin class
 */
class Infinite_Marquee_Slider {

    /**
     * Plugin instance
     *
     * @var Infinite_Marquee_Slider
     */
    private static $instance = null;

    /**
     * Get plugin instance
     *
     * @return Infinite_Marquee_Slider
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Load required files
     */
    private function load_dependencies() {
        require_once IMS_PLUGIN_DIR . 'includes/class-slider-post-type.php';
        require_once IMS_PLUGIN_DIR . 'includes/class-slider-admin.php';
        require_once IMS_PLUGIN_DIR . 'includes/class-slider-shortcode.php';
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action( 'plugins_loaded', array( $this, 'init' ) );
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }

    /**
     * Initialize plugin
     */
    public function init() {
        // Load text domain
        load_plugin_textdomain( 'infinite-marquee-slider', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

        // Initialize classes
        new IMS_Slider_Post_Type();
        new IMS_Slider_Admin();
        new IMS_Slider_Shortcode();
    }

    /**
     * Plugin activation
     */
    public function activate() {
        // Flush rewrite rules to register custom post type
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}

// Initialize the plugin
Infinite_Marquee_Slider::get_instance();
