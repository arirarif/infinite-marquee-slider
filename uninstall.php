<?php
/**
 * Uninstall script for Infinite Marquee Slider
 *
 * @package InfiniteMarqueeSlider
 */

// Exit if accessed directly or not called by WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * Clean up plugin data when uninstalled
 */
function ims_uninstall_cleanup() {
    global $wpdb;
    
    // Delete all slider posts and their meta data
    $slider_posts = get_posts( array(
        'post_type'      => 'ims_slider',
        'posts_per_page' => -1,
        'post_status'    => 'any',
        'fields'         => 'ids',
    ) );
    
    foreach ( $slider_posts as $post_id ) {
        // Delete all post meta
        delete_post_meta( $post_id, '_ims_slider_images' );
        
        // Delete the post
        wp_delete_post( $post_id, true );
    }
    
    // Clean up any remaining orphaned meta data
    $wpdb->query( 
        $wpdb->prepare(
            "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s",
            '_ims_slider_images'
        )
    );
    
    // Remove any transients or cached data (if we add any in the future)
    delete_transient( 'ims_slider_cache' );
    
    // Clear any rewrite rules
    flush_rewrite_rules();
}

// Run the cleanup
ims_uninstall_cleanup();
