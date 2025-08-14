<?php
/**
 * Slider Post Type Handler
 *
 * @package InfiniteMarqueeSlider
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class IMS_Slider_Post_Type
 * 
 * Handles the custom post type registration for sliders
 */
class IMS_Slider_Post_Type {

    /**
     * Initialize the post type
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
        add_filter( 'manage_ims_slider_posts_columns', array( $this, 'add_shortcode_column' ) );
        add_action( 'manage_ims_slider_posts_custom_column', array( $this, 'display_shortcode_column' ), 10, 2 );
    }

    /**
     * Register the custom post type used to create individual marquee sliders.
     */
    public function register_post_type() {
        $labels = array(
            'name'               => __( 'Marquee Sliders', 'infinite-marquee-slider' ),
            'singular_name'      => __( 'Marquee Slider', 'infinite-marquee-slider' ),
            'add_new'            => __( 'Add New', 'infinite-marquee-slider' ),
            'add_new_item'       => __( 'Add New Slider', 'infinite-marquee-slider' ),
            'edit_item'          => __( 'Edit Slider', 'infinite-marquee-slider' ),
            'new_item'           => __( 'New Slider', 'infinite-marquee-slider' ),
            'view_item'          => __( 'View Slider', 'infinite-marquee-slider' ),
            'search_items'       => __( 'Search Sliders', 'infinite-marquee-slider' ),
            'not_found'          => __( 'No sliders found', 'infinite-marquee-slider' ),
            'not_found_in_trash' => __( 'No sliders found in Trash', 'infinite-marquee-slider' ),
            'menu_name'          => __( 'Marquee Sliders', 'infinite-marquee-slider' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'menu_position'      => 25,
            'menu_icon'          => 'dashicons-images-alt2',
            'supports'           => array( 'title' ),
            'has_archive'        => false,
            'rewrite'            => false,
        );

        register_post_type( 'ims_slider', $args );
    }

    /**
     * Add a "Shortcode" column to the sliders list table.
     *
     * @param array $columns Existing column definitions.
     * @return array Modified column definitions.
     */
    public function add_shortcode_column( $columns ) {
        $columns['shortcode'] = __( 'Shortcode', 'infinite-marquee-slider' );
        return $columns;
    }

    /**
     * Output the content of custom columns on the sliders list table.
     *
     * @param string $column  Column ID.
     * @param int    $post_id Post ID.
     */
    public function display_shortcode_column( $column, $post_id ) {
        if ( 'shortcode' === $column ) {
            echo '<code>[infinite_marquee id="' . esc_html( $post_id ) . '"]</code>';
        }
    }
}
