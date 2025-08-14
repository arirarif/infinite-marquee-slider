# Infinite Marquee Slider

A simple WordPress plugin to create image sliders with marquee effect using Swiper.js.

## Features

- ✅ Custom post type for managing sliders
- ✅ Easy image selection from Media Library
- ✅ Simple shortcode implementation `[infinite_marquee id="123"]`
- ✅ Clean, maintainable code structure
- ✅ WordPress coding standards compliant
- ✅ Secure with proper nonce verification
- ✅ Performance optimized (assets load only when needed)
- ✅ Local Swiper.js library (no CDN dependency)

## Installation

1. Upload the `infinite-marquee-slider` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to 'Marquee Sliders' in your admin menu to create sliders

## Usage

### Creating a Slider

1. Go to **Marquee Sliders** > **Add New**
2. Enter a title for your slider
3. Click **Add Images** to select images from your Media Library
4. Save the slider
5. Copy the shortcode from the sliders list

### Displaying a Slider

Use the shortcode in any post or page:
```
[infinite_marquee id="123"]
```

Replace `123` with your actual slider ID.

## File Structure

```
infinite-marquee-slider/
├── infinite-marquee-slider.php    # Main plugin file
├── uninstall.php                  # Cleanup when uninstalled
├── includes/                      # Plugin classes
│   ├── class-slider-post-type.php # Custom post type handler
│   ├── class-slider-admin.php     # Admin functionality
│   └── class-slider-shortcode.php # Frontend shortcode
└── assets/                        # CSS, JS, and vendor files
    ├── css/
    │   ├── admin.css              # Admin styles
    │   └── frontend.css           # Frontend styles
    ├── js/
    │   ├── admin.js               # Admin JavaScript
    │   └── frontend.js            # Frontend JavaScript
    └── vendor/                    # Third-party libraries
        ├── swiper-bundle.min.css  # Swiper CSS
        └── swiper-bundle.min.js   # Swiper JavaScript
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Changelog

### Version 2.0.0
- Complete rewrite with class-based structure
- Added proper security (nonce verification)
- Local Swiper.js assets (removed CDN dependency)
- Performance optimization (conditional asset loading)
- WordPress coding standards compliance
- Added proper uninstall cleanup

### Version 1.1.0
- Initial version with basic functionality
