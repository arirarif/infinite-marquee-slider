/**
 * Admin JavaScript for Infinite Marquee Slider
 */

jQuery(document).ready(function($) {
    'use strict';
    
    var idInput = $('#ims_slider_images_ids');
    var imageList = $('#ims-slider-image-list');
    
    // Parse existing IDs into an array
    var ids = idInput.val() ? idInput.val().split(',') : [];
    ids = ids.filter(function(item) { 
        return item !== ''; 
    });

    /**
     * Refresh the image preview list
     */
    function refreshPreview() {
        imageList.empty();
        
        if (ids.length) {
            ids.forEach(function(id) {
                var attachment = wp.media.attachment(id);
                attachment.fetch().then(function() {
                    var url = '';
                    if (attachment.attributes.sizes && attachment.attributes.sizes.thumbnail) {
                        url = attachment.attributes.sizes.thumbnail.url;
                    } else {
                        url = attachment.attributes.url;
                    }
                    
                    var li = $('<li>').attr('data-id', id);
                    var img = $('<img>').attr('src', url);
                    var removeBtn = $('<a href="#" class="ims-remove-image">×</a>');
                    
                    li.append(img).append(removeBtn);
                    imageList.append(li);
                });
            });
        }
    }
    
    // Initial preview load
    refreshPreview();

    /**
     * Add images button click handler
     */
    $('#ims-slider-add-images').on('click', function(e) {
        e.preventDefault();
        
        var frame = wp.media({
            title: 'Select Images',
            button: { 
                text: 'Add to Slider' 
            },
            multiple: true
        });
        
        frame.on('select', function() {
            var selection = frame.state().get('selection');
            selection.each(function(attachment) {
                var id = attachment.id.toString();
                if (ids.indexOf(id) === -1) {
                    ids.push(id);
                }
            });
            
            idInput.val(ids.join(','));
            refreshPreview();
        });
        
        frame.open();
    });
    
    /**
     * Remove image click handler
     */
    $(document).on('click', '.ims-remove-image', function(e) {
        e.preventDefault();
        
        var li = $(this).closest('li');
        var removeId = li.data('id').toString();
        
        ids = ids.filter(function(item) { 
            return item !== removeId; 
        });
        
        idInput.val(ids.join(','));
        li.remove();
    });
});
