/**
 * Frontend JavaScript for Infinite Marquee Slider
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
    // Find all marquee sliders on the page
    var marquees = document.querySelectorAll('.swiper.marquee-swiper');
    
    if (marquees.length === 0) {
        return;
    }
    
    // Initialize each marquee slider
    marquees.forEach(function(element) {
        // Check if Swiper is available
        if (typeof Swiper === 'undefined') {
            console.warn('Swiper library not loaded for Infinite Marquee Slider');
            return;
        }
        
        try {
            new Swiper(element, {
                slidesPerView: 'auto',
                spaceBetween: 80,
                loop: true,
                speed: 6000,
                allowTouchMove: false,
                autoplay: {
                    delay: 1,
                    disableOnInteraction: false
                }
            });
        } catch (error) {
            console.error('Error initializing Infinite Marquee Slider:', error);
        }
    });
});
