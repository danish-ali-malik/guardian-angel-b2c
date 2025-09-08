// This is the JS file for the All Products block.
// It handles the filtering, sorting, search, and load more functionality.
// This js file will not load as minified js ga-all-products.min.js is already loaded in the page
// https://www.toptal.com/developers/javascript-minifier

(function ($) {
    $(document).ready(function () {
        $('.ga-video-title').on('click', function (e) {
            e.preventDefault();
            
            // Remove active class from all titles
            $('.ga-video-title').removeClass('active-title');
            
            // Add active class to the clicked title
            $(this).addClass('active-title');
            
            // Update iframe source with the new video ID
            const videoId = $(this).data('video-id');
            $('#ga-video-iframe').attr('src', `https://player.vimeo.com/video/${videoId}`);
        });
    });
})(jQuery);

