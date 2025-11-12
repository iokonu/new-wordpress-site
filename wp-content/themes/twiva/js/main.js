$(document).ready(function() {
    $(".menu_toggle").click(function() {
        $("body").toggleClass("nav_open")
    })
    $(".menu_overlay, .close_menu_btn").click(function() {
        $("body").removeClass("nav_open")
    })

    $('.accordion_toggle').on('click', function() {
        const $content = $(this).next('.footer_acc_content');
        const isActive = $content.hasClass('active');

        // Close all accordions
        $('.footer_acc_content').removeClass('active');
        $('.accordion_toggle').removeClass('active');

        // Open clicked accordion if it wasn't active
        if (!isActive) {
            $content.addClass('active');
            $(this).addClass('active');
        }
    });
    // Footer Accordion on Mobile ends

});

