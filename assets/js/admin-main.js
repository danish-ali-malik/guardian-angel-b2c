jQuery(document).ready(function($) {
    var hash = window.location.hash;
    if (hash) {
        $('.nav-tab').removeClass('nav-tab-active');
        $('.tab-content').hide();
        $(hash).show();
        $('a[href="' + hash + '"]').addClass('nav-tab-active');
    }
    $('.nav-tab').click(function() {
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        var tab = $(this).attr('href');
        $('.tab-content').hide();
        $(tab).show();
    });
});

